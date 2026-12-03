<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $t->string('nama', 100);
            $t->string('no_telepon', 20)->nullable();
            $t->string('no_member', 20)->unique();
            $t->timestamps();
        });

        Schema::create('menus', function (Blueprint $t) {
            $t->id();
            $t->string('nama_menu', 100);
            $t->text('deskripsi')->nullable();
            $t->decimal('harga', 12, 2);
            $t->unsignedInteger('stok')->default(0);
            $t->timestamps();
        });

        Schema::create('transaksis', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // kasir
            $t->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $t->decimal('total', 12, 2)->default(0);
            // Belum Dibayar | Lunas | Diproses | Siap | Selesai | Dibatalkan
            $t->string('status', 20)->default('Belum Dibayar');
            $t->text('catatan')->nullable();
            $t->text('catatan_status')->nullable();
            $t->timestamp('status_updated_at')->nullable();
            $t->unsignedInteger('poin_diberikan')->default(0);
            $t->timestamps();
        });

        Schema::create('detail_transaksis', function (Blueprint $t) {
            $t->id();
            $t->foreignId('transaksi_id')->constrained('transaksis')->cascadeOnDelete();
            $t->foreignId('menu_id')->nullable()->constrained('menus')->nullOnDelete();
            $t->string('nama_menu', 100);          // snapshot nama saat transaksi
            $t->decimal('harga', 12, 2);           // snapshot harga saat transaksi
            $t->unsignedInteger('qty');
            $t->decimal('subtotal', 12, 2);
            $t->timestamps();
        });

        Schema::create('pembayarans', function (Blueprint $t) {
            $t->id();
            $t->foreignId('transaksi_id')->unique()->constrained('transaksis')->cascadeOnDelete();
            $t->string('metode', 10);              // Tunai | QRIS
            $t->decimal('jumlah_bayar', 12, 2)->default(0);
            $t->decimal('kembalian', 12, 2)->default(0);
            // Belum Dibayar | Lunas | Gagal | Kedaluwarsa
            $t->string('status', 20)->default('Belum Dibayar');
            $t->string('midtrans_order_id', 60)->nullable()->unique();
            $t->text('qr_url')->nullable();
            $t->timestamp('expired_at')->nullable();
            $t->timestamp('paid_at')->nullable();
            $t->timestamps();
        });

        Schema::create('loyalties', function (Blueprint $t) {
            $t->id();
            $t->foreignId('customer_id')->unique()->constrained('customers')->cascadeOnDelete();
            $t->unsignedInteger('total_poin')->default(0);
            $t->timestamps();
        });

        Schema::create('rewards', function (Blueprint $t) {
            $t->id();
            $t->string('nama_reward', 100);
            $t->unsignedInteger('poin_dibutuhkan');
            $t->unsignedInteger('stok')->default(0);
            $t->timestamps();
        });

        Schema::create('penukaran_rewards', function (Blueprint $t) {
            $t->id();
            $t->foreignId('loyalty_id')->constrained('loyalties')->cascadeOnDelete();
            $t->foreignId('reward_id')->nullable()->constrained('rewards')->nullOnDelete();
            $t->string('nama_reward', 100);        // snapshot
            $t->unsignedInteger('poin_digunakan');
            $t->string('status', 20)->default('Berhasil');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['penukaran_rewards','rewards','loyalties','pembayarans','detail_transaksis','transaksis','menus','customers'] as $tb) {
            Schema::dropIfExists($tb);
        }
    }
};
