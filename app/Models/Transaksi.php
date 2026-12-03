<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksis';
    protected $fillable = ['user_id', 'customer_id', 'total', 'status', 'catatan',
        'catatan_status', 'status_updated_at', 'poin_diberikan'];
    protected $casts = ['total' => 'integer', 'status_updated_at' => 'datetime', 'poin_diberikan' => 'integer'];

    public function kasir() { return $this->belongsTo(User::class, 'user_id'); }
    public function customer() { return $this->belongsTo(Customer::class); }
    public function details() { return $this->hasMany(DetailTransaksi::class); }
    public function pembayaran() { return $this->hasOne(Pembayaran::class); }

    public function getKodeAttribute(): string { return 'TRX-' . $this->id; }

    /** Transaksi yang pembayarannya sudah lunas dan tidak dibatalkan (dihitung sebagai pendapatan). */
    public function scopePendapatan($q)
    {
        return $q->where('status', '!=', 'Dibatalkan')
                 ->whereHas('pembayaran', fn ($p) => $p->where('status', 'Lunas'));
    }

    /** Status yang boleh dipilih berikutnya (alur: Lunas > Diproses > Siap > Selesai). */
    public function statusBerikutnya(): array
    {
        return match ($this->status) {
            'Belum Dibayar' => ['Dibatalkan'],
            'Lunas'         => ['Diproses'],
            'Diproses'      => ['Siap'],
            'Siap'          => ['Selesai'],
            default         => [],
        };
    }
}
