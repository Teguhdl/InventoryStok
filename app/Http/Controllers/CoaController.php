<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CoaModel;

class CoaController extends Controller
{
    public function index(){
        $coa = CoaModel::all();
        return view('main.coa.index', compact('coa'));
    }

    public function create(){
        return view('main.coa.create');
    }

    public function store(Request $request){
        $request->validate([
            'no_coa' => 'required',
            'nama_coa' => 'required',
            'jenis_coa' => 'required',
        ]);

        CoaModel::create([
            'no_coa' => $request->no_coa,
            'nama_coa' => $request->nama_coa,
            'jenis_coa' => $request->jenis_coa,
        ]);

        return redirect()->route('coa.index')->with('success', 'COA successfully added!');
    }

    public function edit($id){
        $coa = CoaModel::findOrFail($id);
        return view('main.coa.edit', compact('coa'));
    }

    public function update(Request $request, $id){
        $request->validate([
            'no_coa' => 'required',
            'nama_coa' => 'required',
            'jenis_coa' => 'required',
        ]);

        $coa = CoaModel::findOrFail($id);
        $coa->update([
            'no_coa' => $request->no_coa,
            'nama_coa' => $request->nama_coa,
            'jenis_coa' => $request->jenis_coa,
        ]);

        return redirect()->route('coa.index')->with('success', 'COA updated successfully!');
    }

    public function destroy($id){
        $coa = CoaModel::findOrFail($id);
        $coa->delete();

        return redirect()->route('coa.index')->with('success', 'COA deleted successfully!');
    }
}
