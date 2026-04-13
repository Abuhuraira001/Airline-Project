<?php

namespace App\Http\Controllers;

use App\Models\Flight;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FlightController extends Controller
{
    public function index(Request $request)
    {
        $query = Flight::query();

        if ($request->filled('from')) {
            $query->where('origin', 'like', '%' . $request->from . '%');
        }
        if ($request->filled('to')) {
            $query->where('destination', 'like', '%' . $request->to . '%');
        }
        if ($request->filled('date')) {
            $query->whereDate('departure_time', $request->date);
        }

        $flights = $query->where('available_seats', '>', 0)
                         ->where('status', '!=', 'cancelled')
                         ->orderBy('departure_time')
                         ->get();

        return view('flights.index', compact('flights'));
    }

    public function bookForm(Flight $flight)
    {
        return view('flights.book', compact('flight'));
    }

    public function bookStore(Request $request, Flight $flight)
    {
        $request->validate([
            'passenger_name'  => 'required|string|max:255',
            'passenger_email' => 'required|email',
            'passenger_phone' => 'required|string|max:20',
            'seat_class'      => 'required|in:economy,business,first',
        ]);

        $multiplier = match($request->seat_class) {
            'business' => 2.0,
            'first'    => 3.5,
            default    => 1.0,
        };

        $booking = Booking::create([
            'booking_ref'     => 'BK' . strtoupper(Str::random(6)),
            'flight_id'       => $flight->id,
            'passenger_name'  => $request->passenger_name,
            'passenger_email' => $request->passenger_email,
            'passenger_phone' => $request->passenger_phone,
            'seat_class'      => $request->seat_class,
            'seat_number'     => strtoupper(Str::random(1)) . rand(1, 30),
            'total_price'     => $flight->price * $multiplier,
            'status'          => 'confirmed',
        ]);

        $flight->decrement('available_seats');

        return redirect()->route('booking.confirm', $booking->booking_ref);
    }

    public function confirm($ref)
    {
        $booking = Booking::where('booking_ref', $ref)->with('flight')->firstOrFail();
        return view('flights.confirm', compact('booking'));
    }

    public function myBookings(Request $request)
    {
        $bookings = collect();
        if ($request->filled('email')) {
            $bookings = Booking::where('passenger_email', $request->email)
                               ->with('flight')
                               ->latest()
                               ->get();
        }
        return view('flights.my-bookings', compact('bookings'));
    }
}
