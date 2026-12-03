<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    private function rules(): array
    {
        return [
            'nama_menu' => 'required|string|max:100',
            'deskripsi' => 'nullable|string|max:255',
            'harga'     => 'required|integer|min:0',
            'stok'      => 'required|integer|min:0',
        ];
    }

    public function index()
    {
        return view('staff.menu', ['menus' => Menu::orderBy('id')->get()]);
    }

    public function store(Request $request)
    {
        Menu::create($request->validate($this->rules()));
        return back()->with('ok', 'Menu ditambahkan.');
    }

    public function update(Request $request, Menu $menu)
    {
        $menu->update($request->validate($this->rules()));
        return back()->with('ok', 'Menu diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete(); // riwayat transaksi tetap aman (nama & harga disimpan di detail transaksi)
        return back()->with('ok', 'Menu dihapus.');
    }
}
