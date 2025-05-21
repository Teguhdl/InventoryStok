<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PemasokModel;

class PemasokController extends Controller
{
    public function index()
    {
        $pemasok = PemasokModel::all();
        return view('main.pemasok.index', compact('pemasok'));
    }

    public function create()
    {
        return view('main.pemasok.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pemasok' => 'required|string|max:255',
            'alamat_pemasok' => 'required|string',
            'no_hp_pemasok' => 'required|string|max:15',
        ]);

        PemasokModel::create($request->all());

        return redirect()->route('pemasok.index')->with('success', 'Pemasok created successfully!');
    }

    public function edit($id)
    {
        $pemasok = PemasokModel::findOrFail($id);
        return view('main.pemasok.edit', compact('pemasok'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pemasok' => 'required|string|max:255',
            'alamat_pemasok' => 'required|string',
            'no_hp_pemasok' => 'required|string|max:15',
        ]);

        $pemasok = PemasokModel::findOrFail($id);
        $pemasok->update($request->all());

        return redirect()->route('pemasok.index')->with('success', 'Pemasok updated successfully!');
    }

   public function destroy($id)
    {
        $data = PemasokModel::findOrFail($id);
        $data->is_active = !$data->is_active;
        $data->save();

        return redirect()->route('pemasok.index')->with('success', 'Status berhasil diperbarui.');
    }

}
