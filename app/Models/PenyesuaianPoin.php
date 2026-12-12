<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenyesuaianPoin extends Model
{
    protected $table = 'penyesuaian_poins';
    protected $fillable = ['customer_id', 'user_id', 'jumlah', 'alasan'];
    protected $casts = ['jumlah' => 'integer'];

    public function customer() { return $this->belongsTo(Customer::class); }
    public function user() { return $this->belongsTo(User::class); }
}
