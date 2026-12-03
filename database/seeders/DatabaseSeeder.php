<?php

namespace Database\Seeders;

use App\Models\{Customer, DetailTransaksi, Loyalty, Menu, Pembayaran, Reward, Transaksi, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Password demo: 123456 (ganti sebelum dipakai sungguhan)
        $admin = User::create(['name' => 'Masboy', 'email' => 'masboy@mail.com', 'password' => '123456', 'role' => 'admin']);
        $kasir = User::create(['name' => 'Rani', 'email' => 'rani@mail.com', 'password' => '123456', 'role' => 'kasir']);
        $budiU = User::create(['name' => 'Budi', 'email' => 'budi@mail.com', 'password' => '123456', 'role' => 'customer']);

        $budi = Customer::create(['user_id' => $budiU->id, 'nama' => 'Budi', 'no_telepon' => '0812-1111-2222', 'no_member' => 'M001']);
        $sari = Customer::create(['nama' => 'Sari', 'no_telepon' => '0813-3333-4444', 'no_member' => 'M002']);
        Loyalty::create(['customer_id' => $budi->id, 'total_poin' => 120]);
        Loyalty::create(['customer_id' => $sari->id, 'total_poin' => 45]);

        $coklat = Menu::create(['nama_menu' => 'Martabak Mini Coklat', 'deskripsi' => 'Coklat + kacang', 'harga' => 8000, 'stok' => 40]);
        Menu::create(['nama_menu' => 'Martabak Mini Keju', 'deskripsi' => 'Keju parut', 'harga' => 9000, 'stok' => 35]);
        $ck = Menu::create(['nama_menu' => 'Martabak Mini Coklat Keju', 'deskripsi' => 'Kombinasi', 'harga' => 11000, 'stok' => 30]);
        Menu::create(['nama_menu' => 'Martabak Mini Kacang', 'deskripsi' => 'Kacang + gula', 'harga' => 7000, 'stok' => 25]);

        Reward::create(['nama_reward' => 'Gratis 1 Martabak Mini', 'poin_dibutuhkan' => 50, 'stok' => 20]);
        Reward::create(['nama_reward' => 'Diskon Rp 5.000', 'poin_dibutuhkan' => 30, 'stok' => 50]);

        // Contoh transaksi TRX-1 (stok di atas sudah mencerminkan hasil penjualan ini)
        $at = now()->setTime(10, 15);
        $trx = Transaksi::create([
            'user_id' => $kasir->id, 'customer_id' => $budi->id, 'total' => 27000, 'status' => 'Lunas',
            'status_updated_at' => $at, 'created_at' => $at, 'updated_at' => $at,
        ]);
        DetailTransaksi::create(['transaksi_id' => $trx->id, 'menu_id' => $coklat->id, 'nama_menu' => $coklat->nama_menu, 'harga' => 8000, 'qty' => 2, 'subtotal' => 16000]);
        DetailTransaksi::create(['transaksi_id' => $trx->id, 'menu_id' => $ck->id, 'nama_menu' => $ck->nama_menu, 'harga' => 11000, 'qty' => 1, 'subtotal' => 11000]);
        Pembayaran::create(['transaksi_id' => $trx->id, 'metode' => 'Tunai', 'jumlah_bayar' => 30000, 'kembalian' => 3000, 'status' => 'Lunas', 'paid_at' => $at]);
    }
}
