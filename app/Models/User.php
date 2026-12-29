<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

/** Model pengguna (admin dan pelanggan) */
class User extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password']; // role sengaja tidak bisa diisi dari form
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['password' => 'hashed'];

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function bookings() { return $this->hasMany(Booking::class); }
}
