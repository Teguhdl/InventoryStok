<?php

namespace App\Http\Controllers;

use App\Models\StokKeluarModel;
use App\Models\MenuModel;
use App\Models\StokKeluarDetailModel;
use App\Models\EventModel;
use App\Models\EventTargetModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\JurnalModel;

class StokKeluarController extends Controller
{
    public function index(Request $request)
    {
        $filterTanggal = $request->get('tanggal', now()->format('Y-m-d'));

        $stokKeluar = StokKeluarModel::with(['detail.menu', 'event'])
            ->whereDate('tanggal', $filterTanggal)
            ->orderBy('created_at', 'desc')
            ->get();

        foreach ($stokKeluar as $item) {
            $item->total_harga = $item->detail->sum(function ($detail) {
                return $detail->menu->harga_menu * $detail->jumlah_keluar;
            });
            $item->jumlah_menu = $item->detail->count();
            $item->jumlah_keluar = $item->detail->sum('jumlah_keluar');
        }

        return view('main.stokkeluar.index', compact('stokKeluar', 'filterTanggal'));
    }

    public function show($id)
    {
        $stok = StokKeluarModel::with(['detail.menu.bahanBaku', 'event'])->findOrFail($id);
        return view('main.stokkeluar.show', compact('stok'));
    }

    public function create()
    {
        $menu = MenuModel::all();
        $events = EventModel::where('status', 'aktif')->orderByDesc('tanggal_event')->get();
        return view('main.stokkeluar.create', compact('menu', 'events'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
            'jenis_pemakaian' => 'required|in:rutin,event',
            'id_event' => 'nullable|required_if:jenis_pemakaian,event|exists:events,id_event',
            'menu.*.id_menu' => 'required|exists:menu,id_menu',
            'menu.*.jumlah_keluar' => 'required|integer|min:1',
        ], [
            'id_event.required_if' => 'Pilih event terlebih dahulu jika jenis pemakaian Event.',
        ]);

        DB::beginTransaction();
        try {
            $stokKeluar = StokKeluarModel::create([
                'tanggal'         => $request->tanggal,
                'keterangan'      => $request->keterangan,
                'jenis_pemakaian' => $request->jenis_pemakaian,
                'id_event'        => $request->jenis_pemakaian === 'event' ? $request->id_event : null,
            ]);

            $totalPenjualan = 0;

            foreach ($request->menu as $item) {
                $idMenu = $item['id_menu'];
                $jumlahKeluar = (int) $item['jumlah_keluar'];

                $menu = MenuModel::with('bahanBaku')->findOrFail($idMenu);

                // Validasi stok bahan baku
                foreach ($menu->bahanBaku as $bahan) {
                    $totalDikurangi = $jumlahKeluar * $bahan->pivot->kuantitas_bahan_baku;
                    if ($bahan->stok_bahan_baku < $totalDikurangi) {
                        DB::rollBack();
                        return back()->with('error', "Stok bahan baku '{$bahan->nama_bahan_baku}' tidak mencukupi. Sisa: {$bahan->stok_bahan_baku}")->withInput();
                    }
                }

                $stokKeluar->detail()->create([
                    'id_menu' => $idMenu,
                    'jumlah_keluar' => $jumlahKeluar,
                    'keterangan' => $item['keterangan'] ?? null,
                ]);

                foreach ($menu->bahanBaku as $bahan) {
                    $totalDikurangi = $jumlahKeluar * $bahan->pivot->kuantitas_bahan_baku;
                    $bahan->decrement('stok_bahan_baku', $totalDikurangi);
                }

                $totalPenjualan += $menu->harga_menu * $jumlahKeluar;

                // Update realisasi event target (jika ada)
                if ($request->jenis_pemakaian === 'event' && $request->id_event) {
                    $target = EventTargetModel::where('id_event', $request->id_event)
                        ->where('id_menu', $idMenu)
                        ->first();
                    if ($target) {
                        $target->increment('realisasi_qty', $jumlahKeluar);
                    }
                }
            }

            $transaksiLabel = $request->jenis_pemakaian === 'event'
                ? 'Pemakaian Event'
                : 'Penjualan menu';

            JurnalModel::create([
                'kode_akun'  => '103',
                'nama_akun'  => 'Barang dalam proses-biaya bahan baku',
                'tgl_jurnal' => $request->tanggal,
                'posisi_d_c' => 'Debit',
                'nominal'    => $totalPenjualan,
                'transaksi'  => $transaksiLabel,
            ]);

            JurnalModel::create([
                'kode_akun'  => '102',
                'nama_akun'  => 'Persediaan bahan baku ',
                'tgl_jurnal' => $request->tanggal,
                'posisi_d_c' => 'Credit',
                'nominal'    => $totalPenjualan,
                'transaksi'  => $transaksiLabel,
            ]);

            DB::commit();
            return redirect()->route('stok-keluar.index')->with('success', 'Stok keluar dan jurnal pemakaian bahan baku berhasil dicatat.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }
}
