<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Flight extends Model
{
    use HasFactory;

    protected $fillable = [
        'flight_number', 'origin', 'destination',
        'departure_time', 'arrival_time', 'price',
        'total_seats', 'available_seats', 'airline', 'status'
    ];

    protected $casts = [
        'departure_time' => 'datetime',
        'arrival_time'   => 'datetime',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function getDurationAttribute()
    {
        return $this->departure_time->diff($this->arrival_time)->format('%hh %im');
    }
}
