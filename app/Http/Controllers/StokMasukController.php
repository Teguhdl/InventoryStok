<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StokMasukModel;
use App\Models\BahanBakuModel;
use App\Models\PemasokModel;
use Illuminate\Support\Facades\DB;

class StokMasukController extends Controller
{
    public function index()
    {
        $stokMasuk = StokMasukModel::with(['bahanBaku', 'pemasok'])->orderBy('tanggal', 'desc')->get();
        return view('main.stokmasuk.index', compact('stokMasuk'));
    }

    public function create()
    {
        $pemasok = PemasokModel::all();
        $bahanBaku = BahanBakuModel::all(); 
        return view('main.stokmasuk.create', compact('pemasok', 'bahanBaku'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'id_pemasok' => 'required|exists:pemasok,id_pemasok',
            'tanggal' => 'required|date',
            'bahan_baku' => 'required|array|min:1',
            'bahan_baku.*.id_bahan_baku' => 'required|exists:bahan_baku,id_bahan_baku',
            'bahan_baku.*.jumlah_masuk' => 'required|integer|min:1',
            'bahan_baku.*.keterangan' => 'nullable|string|max:255',
        ]);
    
        DB::transaction(function () use ($request) {
            foreach ($request->bahan_baku as $item) {
                // Simpan ke tabel stok masuk
                StokMasukModel::create([
                    'id_pemasok' => $request->id_pemasok,
                    'tanggal' => $request->tanggal,
                    'id_bahan_baku' => $item['id_bahan_baku'],
                    'jumlah_masuk' => $item['jumlah_masuk'],
                    'keterangan' => $item['keterangan'] ?? null,
                ]);
    
                // Update stok bahan baku
                $bahan = BahanBakuModel::findOrFail($item['id_bahan_baku']);
                $bahan->increment('stok_bahan_baku', $item['jumlah_masuk']);
            }
        });
    
        return redirect()->route('stok-masuk.index')->with('success', 'Transaksi stok masuk berhasil!');
    }
    
}
