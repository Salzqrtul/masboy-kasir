<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'customers';
    protected $fillable = ['user_id', 'nama', 'no_telepon', 'no_member'];

    public function user() { return $this->belongsTo(User::class); }
    public function loyalty() { return $this->hasOne(Loyalty::class); }
    public function transaksis() { return $this->hasMany(Transaksi::class); }

    public function getPoinAttribute(): int
    {
        return (int) ($this->loyalty->total_poin ?? 0);
    }

    public static function nomorMemberBaru(): string
    {
        $n = (int) static::max('id') + 1;
        do {
            $no = 'M' . str_pad((string) $n, 3, '0', STR_PAD_LEFT);
            $n++;
        } while (static::where('no_member', $no)->exists());
        return $no;
    }
}
