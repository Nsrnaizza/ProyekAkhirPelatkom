<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Model layanan salon */
class Service extends Model
{
    protected $fillable = ['name', 'description', 'price', 'duration', 'is_active'];
    protected $casts = ['price' => 'integer', 'duration' => 'integer', 'is_active' => 'boolean'];

    public function bookings() { return $this->hasMany(Booking::class); }
}
