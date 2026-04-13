<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_ref', 'flight_id', 'passenger_name',
        'passenger_email', 'passenger_phone',
        'seat_class', 'seat_number', 'total_price', 'status'
    ];

    public function flight()
    {
        return $this->belongsTo(Flight::class);
    }
}
