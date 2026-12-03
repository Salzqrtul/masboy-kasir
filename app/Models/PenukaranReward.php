<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenukaranReward extends Model
{
    protected $table = 'penukaran_rewards';
    protected $fillable = ['loyalty_id', 'reward_id', 'nama_reward', 'poin_digunakan', 'status'];

    public function loyalty() { return $this->belongsTo(Loyalty::class); }
    public function reward() { return $this->belongsTo(Reward::class); }
}
