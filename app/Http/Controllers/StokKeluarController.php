<?php 

namespace App\Http\Controllers;

use App\Models\StokKeluarModel;
use App\Models\MenuModel;
use App\Models\BahanBakuModel;
use Illuminate\Http\Request;
use Carbon\Carbon;

class StokKeluarController extends Controller
{
    public function index()
    {
        $stokKeluar = StokKeluarModel::with('menu')->orderBy('tanggal', 'desc')->get();
        return view('main.stokkeluar.index', compact('stokKeluar'));
    }

    public function create()
    {
        $menu = MenuModel::all();
        return view('main.stokkeluar.create', compact('menu'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_menu' => 'required|exists:menu,id_menu',
            'tanggal' => 'required|date',
            'jumlah_keluar' => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
        ]);

        $stokKeluar = StokKeluarModel::create($request->only(['id_menu', 'tanggal', 'jumlah_keluar', 'keterangan']));

        $menu = MenuModel::with('bahanBaku')->findOrFail($request->id_menu);

        foreach ($menu->bahanBaku as $bahan) {
            $bahan->stok -= $bahan->pivot->kuantitas_bahan_baku * $request->jumlah_keluar;
            $bahan->save();
        }

        return redirect()->route('stok-keluar.index')->with('success', 'Stok keluar berhasil dicatat.');
    }
}


?>