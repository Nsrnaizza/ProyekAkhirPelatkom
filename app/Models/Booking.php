<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model Booking (tabel: bookings)
 * Menyimpan data reservasi jadwal perawatan milik pelanggan.
 */
class Booking extends Model
{
    /** Daftar pilihan jam layanan yang tersedia */
    public const SLOTS = ['09:00', '11:00', '13:00', '15:00', '17:00'];

    /** Daftar status reservasi yang valid */
    public const STATUSES = ['menunggu', 'dikonfirmasi', 'selesai', 'batal'];

    /** Kolom yang boleh diisi melalui mass-assignment */
    protected $fillable = [
        'user_id',
        'service_id',
        'date',
        'time',
        'total',
        'status',
        'customer_name',
        'phone',
        'note',
    ];

    /** Konversi tipe data otomatis */
    protected $casts = [
        'date' => 'date',
        'total' => 'integer',
    ];

    /** Relasi ke pelanggan (User) yang membuat reservasi */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Relasi ke layanan (Service) yang dipesan */
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
