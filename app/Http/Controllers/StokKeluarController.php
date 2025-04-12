<?php

namespace App\Http\Controllers;

use App\Models\StokKeluarModel;
use App\Models\MenuModel;
use App\Models\StokKeluarDetailModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class StokKeluarController extends Controller
{
    public function index()
    {
        $stokKeluar = StokKeluarModel::with('detail.menu')->orderBy('tanggal', 'desc')->get();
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

            foreach ($request->menu as $item) {
                $idMenu = $item['id_menu'];
                $jumlahKeluar = $item['jumlah_keluar'];

                $menu = MenuModel::with('bahanBaku')->findOrFail($idMenu);

                foreach ($menu->bahanBaku as $bahan) {
                    $totalDikurangi = $jumlahKeluar * $bahan->pivot->kuantitas_bahan_baku;

                    if ($bahan->stok_bahan_baku < $totalDikurangi) {
                        DB::rollBack();
                        return back()->with('error', "Stok bahan baku '{$bahan->nama_bahan_baku}' tidak mencukupi. Sisa: {$bahan->stok_bahan_baku}");
                    }
                }

                $stokKeluar->detail()->create([
                    'id_menu' => $idMenu,
                    'jumlah_keluar' => $jumlahKeluar,
                    'keterangan' => $item['keterangan'] ?? null,
                ]);

                // 🔽 Update stok bahan baku setelah lolos pengecekan
                foreach ($menu->bahanBaku as $bahan) {
                    $totalDikurangi = $jumlahKeluar * $bahan->pivot->kuantitas_bahan_baku;
                    $bahan->decrement('stok_bahan_baku', $totalDikurangi);
                }
            }

            DB::commit();
            return redirect()->route('stok-keluar.index')->with('success', 'Stok keluar berhasil disimpan');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
