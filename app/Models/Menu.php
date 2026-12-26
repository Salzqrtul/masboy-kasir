<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menus';
    protected $fillable = ['nama_menu', 'deskripsi', 'harga', 'stok', 'foto'];
    protected $casts = ['harga' => 'integer', 'stok' => 'integer'];

    /** Alamat gambar menu, atau null jika belum ada foto. */
    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset('uploads/menu/' . $this->foto) : null;
    }
}
