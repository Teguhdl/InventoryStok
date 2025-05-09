<?php

namespace App\Http\Controllers;

use App\Models\MenuModel;
use App\Models\BahanBakuModel;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = MenuModel::with('bahanBaku')->get();
        return view('main.menu.index', compact('menus'));
    }

    public function create()
    {
        $bahanBaku = BahanBakuModel::all();
        return view('main.menu.create', compact('bahanBaku'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_menu' => 'required|string|max:255',
            'harga_menu' => 'required|numeric',
            'deskripsi_menu' => 'nullable|string',
            'bahan_baku.*.id' => 'required|exists:bahan_baku,id_bahan_baku',
            'bahan_baku.*.kuantitas' => 'required|numeric|min:0',
        ]);

        // Create the menu
        $menu = MenuModel::create($request->only(['nama_menu', 'harga_menu', 'deskripsi_menu']));

        // Attach bahan baku to the menu
        foreach ($request->bahan_baku as $bahan) {
            $menu->bahanBaku()->attach($bahan['id'], ['kuantitas_bahan_baku' => $bahan['kuantitas']]);
        }

        return redirect()->route('menu.index')->with('success', 'Menu created successfully!');
    }

    public function edit($id)
    {
        // Retrieve the menu and its related bahan baku
        $menu = MenuModel::with('bahanBaku')->findOrFail($id);

        // Retrieve all bahan baku for the dropdown list
        $allBahanBaku = BahanBakuModel::all();

        // Return the edit view with the menu data and bahan baku
        return view('main.menu.edit', compact('menu', 'allBahanBaku'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_menu' => 'required|string|max:255',
            'harga_menu' => 'required|numeric',
            'deskripsi_menu' => 'nullable|string',
            'bahan_baku.*.id' => 'required|exists:bahan_baku,id_bahan_baku',
            'bahan_baku.*.kuantitas' => 'required|numeric|min:0',
        ]);

        // Find the menu to update
        $menu = MenuModel::findOrFail($id);

        // Update the menu details
        $menu->update($request->only(['nama_menu', 'harga_menu', 'deskripsi_menu']));

        // Sync bahan baku with new kuantitas
        $menu->bahanBaku()->detach(); // Remove old relations
        foreach ($request->bahan_baku as $bahan) {
            $menu->bahanBaku()->attach($bahan['id'], ['kuantitas_bahan_baku' => $bahan['kuantitas']]);
        }

        return redirect()->route('menu.index')->with('success', 'Menu updated successfully!');
    }

    public function destroy($id)
    {
        $menu = MenuModel::findOrFail($id);
    
        $menu->bahanBaku()->detach();
        $menu->delete();
    
        return redirect()->route('menu.index')->with('success', 'Menu deleted successfully!');
    }
    
}
