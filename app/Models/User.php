<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Model User (tabel: users)
 * Menyimpan data akun pengguna dengan peran 'admin' atau 'user' (pelanggan).
 */
class User extends Authenticatable
{
    /** Kolom yang boleh diisi dari form (kolom 'role' sengaja tidak dimasukkan demi keamanan) */
    protected $fillable = ['name', 'email', 'password'];

    /** Kolom sensitif yang disembunyikan saat serialisasi */
    protected $hidden = ['password', 'remember_token'];

    /** Konversi tipe data otomatis: password otomatis di-hash */
    protected $casts = ['password' => 'hashed'];

    /** Mengecek apakah akun memiliki peran admin */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** Relasi satu-ke-banyak: satu pengguna dapat memiliki banyak reservasi */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
