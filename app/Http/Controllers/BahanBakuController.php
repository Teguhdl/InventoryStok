<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BahanBakuModel;
use App\Models\KategoriBahanBakuModel;

class BahanBakuController extends Controller
{
    /**
     * Menampilkan daftar bahan baku.
     */
    public function index()
    {
        $bahanbaku = BahanBakuModel::with('kategori')->get();
        return view('main.bahanbaku.index', compact('bahanbaku'));
    }

    /**
     * Menampilkan form untuk menambahkan bahan baku baru.
     */
    public function create()
    {
        $kategoribahanbaku = KategoriBahanBakuModel::all();
        return view('main.bahanbaku.create', compact('kategoribahanbaku'));
    }

    /**
     * Menyimpan bahan baku baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_kategori_bahan_baku' => 'required|exists:kategori_bahanbaku,id_kategori_bahan_baku',
            'nama_bahan_baku' => 'required|string|max:255',
            'stok_bahan_baku' => 'required|integer|min:0',
            'tipe_bahan_baku' => 'required|string|max:50',
        ]);

        BahanBakuModel::create([
            'id_kategori_bahan_baku' => $request->id_kategori_bahan_baku,
            'nama_bahan_baku' => $request->nama_bahan_baku,
            'stok_bahan_baku' => $request->stok_bahan_baku,
            'tipe_bahan_baku' => $request->tipe_bahan_baku,
        ]);

        return redirect()->route('bahan-baku.index')->with('success', 'Bahan baku created successfully!');
    }

    /**
     * Menampilkan form untuk mengedit bahan baku.
     */
    public function edit($id)
    {
        $bahanbaku = BahanBakuModel::findOrFail($id);
        $kategoribahanbaku = KategoriBahanBakuModel::all();
        return view('main.bahanbaku.edit', compact('bahanbaku', 'kategoribahanbaku'));
    }

    /**
     * Memperbarui data bahan baku.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'id_kategori_bahan_baku' => 'required|exists:kategori_bahanbaku,id_kategori_bahan_baku',
            'nama_bahan_baku' => 'required|string|max:255',
            'stok_bahan_baku' => 'required|integer|min:0',
            'tipe_bahan_baku' => 'required|string|max:50',
        ]);

        $bahanbaku = BahanBakuModel::findOrFail($id);
        $bahanbaku->update([
            'id_kategori_bahan_baku' => $request->id_kategori_bahan_baku,
            'nama_bahan_baku' => $request->nama_bahan_baku,
            'stok_bahan_baku' => $request->stok_bahan_baku,
            'tipe_bahan_baku' => $request->tipe_bahan_baku,
        ]);

        return redirect()->route('bahan-baku.index')->with('success', 'Bahan baku updated successfully!');
    }

    /**
     * Menghapus bahan baku.
     */
    public function destroy($id)
    {
        $bahanbaku = BahanBakuModel::findOrFail($id);
        $bahanbaku->delete();

        return redirect()->route('bahan-baku.index')->with('success', 'Bahan baku deleted successfully!');
    }
}
