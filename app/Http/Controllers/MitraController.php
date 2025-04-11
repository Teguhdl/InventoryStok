<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MitraModel;

class MitraController extends Controller
{
    public function index()
    {
        $mitra = MitraModel::all();
        return view('main.mitra.index', compact('mitra'));
    }

    public function create()
    {
        return view('main.mitra.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_mitra' => 'required|string|max:255',
            'alamat_mitra' => 'required|string',
            'no_hp_mitra' => 'required|string|max:15',
        ]);

       MitraModel::create($request->all());

        return redirect()->route('mitra.index')->with('success', 'Mitra created successfully!');
    }

    public function edit($id)
    {
        $mitra = MitraModel::findOrFail($id);
        return view('main.mitra.edit', compact('mitra'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_mitra' => 'required|string|max:255',
            'alamat_mitra' => 'required|string',
            'no_hp_mitra' => 'required|string|max:15',
        ]);

        $mitra =MitraModel::findOrFail($id);
        $mitra->update($request->all());

        return redirect()->route('mitra.index')->with('success', 'Mitra updated successfully!');
    }

    public function destroy($id)
    {
        $mitra =MitraModel::findOrFail($id);
        $mitra->delete();

        return redirect()->route('mitra.index')->with('success', 'Mitra deleted successfully!');
    }
}
