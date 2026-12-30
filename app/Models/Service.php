<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model Service (tabel: services)
 * Menyimpan daftar layanan perawatan salon beserta harga, durasi, dan status aktif.
 */
class Service extends Model
{
    /** Kolom yang boleh diisi melalui mass-assignment */
    protected $fillable = ['name', 'description', 'price', 'duration', 'is_active'];

    /** Konversi tipe data otomatis */
    protected $casts = [
        'price' => 'integer',
        'duration' => 'integer',
        'is_active' => 'boolean',
    ];

    /** Relasi satu-ke-banyak: satu layanan dapat dipesan pada banyak reservasi */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
