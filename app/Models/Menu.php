<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menus';
    protected $fillable = ['nama_menu', 'deskripsi', 'harga', 'stok'];
    protected $casts = ['harga' => 'integer', 'stok' => 'integer'];
}
