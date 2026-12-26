<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class MenuController extends Controller
{
    private function rules(): array
    {
        return [
            'nama_menu' => 'required|string|max:100',
            'deskripsi' => 'nullable|string|max:255',
            'harga'     => 'required|integer|min:0',
            'stok'      => 'required|integer|min:0',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    private function simpanFoto(UploadedFile $file): string
    {
        $nama = Str::random(20) . '.' . $file->extension();
        $file->move(public_path('uploads/menu'), $nama);
        return $nama;
    }

    private function hapusFoto(?string $nama): void
    {
        if ($nama && is_file($p = public_path('uploads/menu/' . $nama))) {
            @unlink($p);
        }
    }

    public function index()
    {
        return view('staff.menu', ['menus' => Menu::orderBy('id')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        unset($data['foto']);
        if ($request->hasFile('foto')) {
            $data['foto'] = $this->simpanFoto($request->file('foto'));
        }
        Menu::create($data);
        return back()->with('ok', 'Menu ditambahkan.');
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $request->validate($this->rules());
        unset($data['foto']);
        if ($request->hasFile('foto')) {            // ganti foto
            $this->hapusFoto($menu->foto);
            $data['foto'] = $this->simpanFoto($request->file('foto'));
        } elseif ($request->boolean('hapus_foto')) { // hapus foto saja
            $this->hapusFoto($menu->foto);
            $data['foto'] = null;
        }
        $menu->update($data);
        return back()->with('ok', 'Menu diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        $this->hapusFoto($menu->foto);
        $menu->delete(); // riwayat transaksi tetap aman (nama & harga disimpan di detail transaksi)
        return back()->with('ok', 'Menu dihapus.');
    }
}
