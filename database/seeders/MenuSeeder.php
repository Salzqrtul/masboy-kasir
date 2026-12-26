<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // [rasa, jenis, harga]
        $menus = [
            ['Coklat', 'Rasa', 2000],
            ['Keju', 'Rasa', 2000],
            ['Kacang', 'Rasa', 2000],
            ['Strawberry', 'Rasa', 2000],
            ['Blueberry', 'Rasa', 2000],
            ['Ketan', 'Rasa', 2000],
            ['Jagung', 'Rasa', 2000],
            ['Srikaya', 'Rasa', 2000],
            ['Fla Pandan', 'Rasa', 2000],
            ['Ubee (Ubi Ungu)', 'Rasa', 2000],
            ['Pisang', 'Rasa', 2000],
            ['Oreo', 'Rasa', 2000],
            ['Creamcheese', 'Rasa', 2000],
            ['Vanilla Cream', 'Rasa', 2000],
            ['Butter Caramel', 'Rasa', 2000],
            ['Coklat Keju', 'Kombinasi', 2500],
            ['Coklat Kacang', 'Kombinasi', 2500],
            ['Jagung Keju', 'Kombinasi', 2500],
            ['Ketan Keju', 'Kombinasi', 2500],
            ['Strawberry Keju', 'Kombinasi', 2500],
            ['Blueberry Keju', 'Kombinasi', 2500],
            ['Matcha', 'Rasa', 2500],
            ['Tiramisu', 'Rasa', 2500],
            ['Pisang Coklat', 'Kombinasi', 2500],
            ['Coklat Lumer', 'Rasa', 2500],
            ['Coklat Lumer Keju', 'Kombinasi', 2500],
            ['Creamcheese Coklat', 'Kombinasi', 2500],
            ['Creamcheese Oreo', 'Kombinasi', 2500],
            ['Oreo Keju', 'Kombinasi', 2500],
            ['Pandan Keju', 'Kombinasi', 2500],
            ['Srikaya Keju', 'Kombinasi', 2500],
            ['Coklat Vanilla', 'Kombinasi', 2500],
            ['Coklat Caramel', 'Kombinasi', 2500],
            ['Vanilla Keju', 'Kombinasi', 2500],
            ['Caramel Keju', 'Kombinasi', 2500],
            ['Vanilla Kacang', 'Kombinasi', 2500],
            ['Ubee Keju', 'Kombinasi', 2500],
            ['Vanilla Oreo', 'Kombinasi', 2500],
            ['Caramel Oreo', 'Kombinasi', 2500],
            ['Matcha Oreo', 'Kombinasi', 2500],
            ['Tiramisu Oreo', 'Kombinasi', 2500],
            ['Caramel Kacang', 'Kombinasi', 2500],
            ['Ubee Coklat', 'Kombinasi', 2500],
            ['Original Susu', 'Rasa', 1500],
        ];

        foreach ($menus as [$rasa, $jenis, $harga]) {
            Menu::create([
                'nama_menu' => "Martabak Mini $rasa",
                'deskripsi' => $jenis,
                'harga'     => $harga,
                'stok'      => 40,
            ]);
        }
    }
}