# Sistem Kasir Martabak Mini Masboy (Laravel)

Implementasi wireframe laman kasir (Admin/Kasir) dan laman customer. Isi folder ini adalah
**lapisan aplikasi** (migrasi, model, controller, route, view, CSS/JS) yang ditumpuk di atas proyek
Laravel 11 atau 12 yang baru.

## 1. Instalasi

```bash
composer create-project laravel/laravel masboy
cd masboy
# salin SELURUH isi folder ini ke dalam folder proyek (timpa file yang sama):
#   bootstrap/app.php, database/migrations/0001_01_01_000000_create_users_table.php, dst.
```

Buka `env.tambahan.txt`, lalu salin isinya ke `.env` (database, zona waktu, kunci Midtrans).

```bash
# buat database "masboy" di MySQL/MariaDB terlebih dahulu
php artisan migrate:fresh --seed
php artisan serve          # buka http://127.0.0.1:8000
```

Kebutuhan: PHP 8.2+, Composer, MySQL/MariaDB (atau ubah `DB_CONNECTION=sqlite`).

## 2. Akun demo (password semua: `123456`, ganti sebelum dipakai sungguhan)

| Role     | Email            | Setelah login          |
|----------|------------------|------------------------|
| Admin    | masboy@mail.com  | Beranda (semua menu)   |
| Kasir    | rani@mail.com    | Beranda (tanpa Data Master & Penjualan) |
| Customer | budi@mail.com    | Poin Saya / Katalog Menu |

Pilih **Role** yang sama dengan akun pada form login.

## 3. Peta layar wireframe ke halaman

| Wireframe | URL | Controller |
|---|---|---|
| Masuk | `/login` | AuthController |
| Beranda | `/beranda` | BerandaController |
| Kasir (keranjang, Tunai/QRIS, Bayar & Simpan) | `/kasir` | KasirController |
| Riwayat Transaksi + modal Detail / Ubah Status / Hapus | `/transaksi` | TransaksiController |
| Penjualan Hari Ini | `/penjualan` | PenjualanController |
| Kelola Menu + modal Tambah/Edit/Hapus | `/menus` | MenuController |
| Kelola Customer + modal | `/customers` | CustomerController |
| Kelola User + modal | `/users` | UserController |
| Reward & Loyalty + modal Tambah/Edit/Hapus/Tukar | `/loyalty` | RewardController |
| Poin Saya (customer) | `/customer/poin-saya` | CustomerAreaController |
| Katalog Menu (customer) | `/customer/katalog-menu` | CustomerAreaController |

Hak akses: Admin semua halaman; Kasir hanya Beranda, Kasir, Transaksi (hari ini), dan Loyalty
(lihat + tukar reward); Customer hanya Poin Saya dan Katalog Menu.

## 4. Aturan bisnis yang diterapkan

- Harga dan nama menu disalin ke detail transaksi, sehingga mengubah/menghapus menu tidak merusak riwayat.
- Stok berkurang saat pesanan disimpan; stok dikembalikan jika transaksi dibatalkan / QRIS kedaluwarsa / transaksi dihapus.
- Tunai: jumlah bayar harus >= total, kembalian dihitung otomatis, status langsung **Lunas**.
- QRIS (Midtrans): QR dinamis berlaku 15 menit, status diperiksa otomatis (polling + webhook), lalu menjadi **Lunas**.
- Poin loyalty: 1 poin per Rp 1.000 pada transaksi lunas yang memilih customer (atur di `config/masboy.php` / `.env`). Poin hanya diberikan sekali.
- Alur status: Belum Dibayar > Dibatalkan, atau Lunas > Diproses > Siap > Selesai.
- Penukaran reward memvalidasi kecukupan poin dan stok reward, lalu mengurangi keduanya.
- Login dibatasi 5 percobaan gagal per 5 menit.

## 5. Midtrans

1. Isi `MIDTRANS_SERVER_KEY` (Sandbox) di `.env`.
2. Pembayaran QRIS langsung bisa dipantau lewat polling tanpa pengaturan tambahan.
3. Agar status juga diperbarui lewat webhook, isi **Payment Notification URL** di dashboard Midtrans dengan
   `https://DOMAIN-ANDA/midtrans/notification` (untuk lokal gunakan ngrok/cloudflared). Tanda tangan notifikasi diverifikasi otomatis.
4. Uji QRIS sandbox dengan simulator: https://simulator.sandbox.midtrans.com/qris/index

## 6. Perbedaan kecil dari wireframe (dibutuhkan agar fungsi SRS berjalan)

- Pilihan role pada login ditambah **Customer** (wireframe hanya menampilkan "Admin").
- Menu **Penjualan** tampil di navbar untuk Admin pada semua halaman (di wireframe hanya terlihat di satu layar).
- Pop-up tambahan: pembayaran **QRIS** dan **Transaksi berhasil** (dengan tombol cetak struk), serta halaman struk.
- Halaman Penjualan memiliki tombol kecil **Lihat bulan ini** dan **Ekspor CSV** (laporan bulanan dan ekspor sesuai SRS KSR-008).
- Logo diambil dari PDF wireframe (`public/images/logo.png`); ganti dengan file asli beresolusi tinggi.
- Foto menu memakai kotak placeholder seperti di wireframe (belum ada fitur unggah foto).
- Pada Kelola User, user ber-role Customer otomatis dibuatkan data customer + No Member (lalu bisa diedit di Kelola Customer).

## 7. Daftar uji manual singkat

1. Login Admin, lalu buka semua menu di navbar.
2. Kelola Menu: tambah, edit, hapus; coba kolom pencarian.
3. Kasir: klik menu, ubah jumlah, pilih customer "Budi", metode Tunai, bayar kurang dari total (harus ditolak), lalu bayar pas dan cetak struk.
4. Cek Reward & Loyalty: poin Budi bertambah; tukar reward lalu cek poin dan stok reward berkurang.
5. Kasir: transaksi QRIS, bayar via simulator Midtrans, status berubah Lunas otomatis.
6. Riwayat Transaksi: Detail, Ubah Status (Lunas > Diproses > Siap > Selesai), Hapus (stok kembali).
7. Login Customer (Budi): Poin Saya dan Katalog Menu; coba akses `/kasir` (harus 403).
8. Penjualan: total hari ini sesuai, Ekspor CSV terunduh.

## 8. Catatan

- Kode ini belum diuji jalan di lingkungan penyusun (tidak ada Laravel/Composer di sana). Sintaks PHP sudah diperiksa, tampilan CSS dibandingkan dengan wireframe, tetapi lakukan uji manual di atas lebih dulu.
- Test bawaan Laravel (`tests/Feature/ExampleTest`) akan gagal karena `/` kini mengalihkan ke login; hapus atau sesuaikan.
- Login tidak menyediakan "lupa password"/daftar karena di luar 7 fitur sprint dan tidak ada di wireframe.
