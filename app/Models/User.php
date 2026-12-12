<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password', 'role'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    /** Halaman tujuan setelah login, sesuai role. */
    public function halamanAwal(): string
    {
        return match ($this->role) {
            'customer' => 'customer.poin',
            default    => 'beranda',   // admin & kasir
        };
    }

    public function customer() { return $this->hasOne(Customer::class); }
    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isKasir(): bool { return $this->role === 'kasir'; }
    public function isCustomer(): bool { return $this->role === 'customer'; }
}
