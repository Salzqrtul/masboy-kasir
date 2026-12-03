<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayarans';
    protected $fillable = ['transaksi_id', 'metode', 'jumlah_bayar', 'kembalian', 'status',
        'midtrans_order_id', 'qr_url', 'expired_at', 'paid_at'];
    protected $casts = ['jumlah_bayar' => 'integer', 'kembalian' => 'integer',
        'expired_at' => 'datetime', 'paid_at' => 'datetime'];

    public function transaksi() { return $this->belongsTo(Transaksi::class); }
}
