<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KategoriBahanBakuModel;

class KategoriBahanBakuController extends Controller
{
    public function index()
    {
        $kategoriBahanbaku = KategoriBahanBakuModel::all();
        return view('main.kategori_bahanbaku.index', compact('kategoriBahanbaku'));
    }

    public function create()
    {
        return view('main.kategori_bahanbaku.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori_bahan_baku' => 'required|string|max:255',
        ]);

        KategoriBahanBakuModel::create([
            'nama_kategori_bahan_baku' => $request->nama_kategori_bahan_baku,
        ]);

        return redirect()->route('kat-bahan-baku.index')->with('success', 'Kategori Bahan Baku created successfully!');
    }

    public function edit($id)
    {
        $kategoriBahanbaku = KategoriBahanBakuModel::findOrFail($id);
        return view('main.kategori_bahanbaku.edit', compact('kategoriBahanbaku'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori_bahan_baku' => 'required|string|max:255',
        ]);

        $kategoriBahanbaku = KategoriBahanBakuModel::findOrFail($id);
        $kategoriBahanbaku->update([
            'nama_kategori_bahan_baku' => $request->nama_kategori_bahan_baku,
        ]);

        return redirect()->route('kat-bahan-baku.index')->with('success', 'Kategori Bahan Baku updated successfully!');
    }

   public function destroy($id)
    {
        $data = KategoriBahanBakuModel::findOrFail($id);
        $data->is_active = !$data->is_active;
        $data->save();

        return redirect()->route('kat-bahan-baku.index')->with('success', 'Status berhasil diperbarui.');
    }

}
