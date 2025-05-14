<?php

namespace App\Http\Controllers;

use App\Models\StokKeluarModel;
use App\Models\MenuModel;
use App\Models\StokKeluarDetailModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\JurnalModel;

class StokKeluarController extends Controller
{
    public function index()
    {
        $stokKeluar = StokKeluarModel::with('detail.menu')->orderBy('tanggal', 'asc')->get();

        foreach ($stokKeluar as $item) {
            $item->total_harga = $item->detail->sum(function ($detail) {
                return $detail->menu->harga_menu * $detail->jumlah_keluar; 
            });
            $item->jumlah_menu = $item->detail->count();
            $item->jumlah_keluar = $item->detail->sum('jumlah_keluar');
        }
        
        return view('main.stokkeluar.index', compact('stokKeluar'));
    }

    public function show($id)
    {
        $stok = StokKeluarModel::with('detail.menu.bahanBaku')->findOrFail($id);
        return view('main.stokkeluar.show', compact('stok'));
    }


    public function create()
    {
        $menu = MenuModel::all();
        return view('main.stokkeluar.create', compact('menu'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
            'menu.*.id_menu' => 'required|exists:menu,id_menu',
            'menu.*.jumlah_keluar' => 'required|integer|min:1',
        ]);
    
        DB::beginTransaction();
        try {
            $stokKeluar = StokKeluarModel::create([
                'tanggal' => $request->tanggal,
                'keterangan' => $request->keterangan,
            ]);
    
            $totalPenjualan = 0;
    
            foreach ($request->menu as $item) {
                $idMenu = $item['id_menu'];
                $jumlahKeluar = $item['jumlah_keluar'];
    
                $menu = MenuModel::with('bahanBaku')->findOrFail($idMenu);
    
                // Cek stok bahan baku cukup atau tidak
                foreach ($menu->bahanBaku as $bahan) {
                    $totalDikurangi = $jumlahKeluar * $bahan->pivot->kuantitas_bahan_baku;
    
                    if ($bahan->stok_bahan_baku < $totalDikurangi) {
                        DB::rollBack();
                        return back()->with('error', "Stok bahan baku '{$bahan->nama_bahan_baku}' tidak mencukupi. Sisa: {$bahan->stok_bahan_baku}");
                    }
                }
    
                // Simpan detail stok keluar
                $stokKeluar->detail()->create([
                    'id_menu' => $idMenu,
                    'jumlah_keluar' => $jumlahKeluar,
                    'keterangan' => $item['keterangan'] ?? null,
                ]);
    
                // Update stok bahan baku
                foreach ($menu->bahanBaku as $bahan) {
                    $totalDikurangi = $jumlahKeluar * $bahan->pivot->kuantitas_bahan_baku;
                    $bahan->decrement('stok_bahan_baku', $totalDikurangi);
                }
    
                // Hitung total penjualan berdasarkan harga menu
                $subtotal = $menu->harga_menu * $jumlahKeluar;
                $totalPenjualan += $subtotal;
            }
    
            // Jurnal: Debet ke Kas
            JurnalModel::create([
                'kode_akun' => '103', // Kas
                'nama_akun' => 'Barang dalam proses-biaya bahan baku',
                'tgl_jurnal' => $request->tanggal,
                'posisi_d_c' => 'Debit',
                'nominal' => $totalPenjualan,
                'transaksi' => 'Penjualan menu',
            ]);
    
            // Jurnal: Kredit ke Penjualan
            JurnalModel::create([
                'kode_akun' => '102', // Pendapatan Penjualan
                'nama_akun' => 'Persediaan bahan baku ',
                'tgl_jurnal' => $request->tanggal,
                'posisi_d_c' => 'Credit',
                'nominal' => $totalPenjualan,
                'transaksi' => 'Penjualan menu',
            ]);
    
            DB::commit();
            return redirect()->route('stok-keluar.index')->with('success', 'Stok keluar dan jurnal pemakaian bahan baku berhasil dicatat.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
}
