<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loyalty extends Model
{
    protected $table = 'loyalties';
    protected $fillable = ['customer_id', 'total_poin'];
    protected $casts = ['total_poin' => 'integer'];

    public function customer() { return $this->belongsTo(Customer::class); }
    public function penukaran() { return $this->hasMany(PenukaranReward::class); }
}
