@extends('layouts.app')
@section('title', 'Booking Confirmed')

@section('content')
<div class="section" style="padding-top:2.5rem">

  <div style="text-align:center;margin-bottom:2rem">
    <div style="font-size:3rem;margin-bottom:0.5rem">🎉</div>
    <h1 style="font-family:'Playfair Display',serif;font-size:2rem;color:var(--gold)">Booking Confirmed!</h1>
    <p style="color:var(--muted);margin-top:0.5rem">Your boarding pass is ready. Safe travels!</p>
  </div>

  <div class="ticket">
    <div class="ticket-header">
      <div style="display:flex;justify-content:space-between;align-items:flex-start">
        <div>
          <h2>SkyWave Airlines</h2>
          <div style="font-size:0.8rem;opacity:0.8;margin-top:0.2rem">Boarding Pass</div>
        </div>
        <span class="badge badge-confirmed" style="background:rgba(10,22,40,0.2);color:var(--navy)">✓ Confirmed</span>
      </div>
      <div class="ticket-ref">{{ $booking->booking_ref }}</div>
    </div>

    <div class="ticket-body">
      {{-- ROUTE --}}
      <div style="display:flex;justify-content:space-between;align-items:center;padding:1rem 0;border-bottom:2px dashed rgba(201,168,76,0.2);margin-bottom:1rem">
        <div>
          <div style="font-family:'Playfair Display',serif;font-size:2.2rem;">{{ strtoupper(substr($booking->flight->origin, 0, 3)) }}</div>
          <div style="font-size:0.78rem;color:var(--muted)">{{ $booking->flight->origin }}</div>
          <div style="font-size:1rem;font-weight:600;color:var(--sky);margin-top:0.25rem">
            {{ $booking->flight->departure_time->format('H:i') }}
          </div>
        </div>
        <div style="text-align:center;color:var(--gold);font-size:1.5rem">✈</div>
        <div style="text-align:right">
          <div style="font-family:'Playfair Display',serif;font-size:2.2rem;">{{ strtoupper(substr($booking->flight->destination, 0, 3)) }}</div>
          <div style="font-size:0.78rem;color:var(--muted)">{{ $booking->flight->destination }}</div>
          <div style="font-size:1rem;font-weight:600;color:var(--sky);margin-top:0.25rem">
            {{ $booking->flight->arrival_time->format('H:i') }}
          </div>
        </div>
      </div>

      <div class="ticket-row">
        <span class="ticket-key">Passenger</span>
        <span class="ticket-val">{{ $booking->passenger_name }}</span>
      </div>
      <div class="ticket-row">
        <span class="ticket-key">Flight</span>
        <span class="ticket-val">{{ $booking->flight->flight_number }}</span>
      </div>
      <div class="ticket-row">
        <span class="ticket-key">Date</span>
        <span class="ticket-val">{{ $booking->flight->departure_time->format('d M Y') }}</span>
      </div>
      <div class="ticket-row">
        <span class="ticket-key">Seat</span>
        <span class="ticket-val">{{ $booking->seat_number }} — {{ ucfirst($booking->seat_class) }}</span>
      </div>
      <div class="ticket-row">
        <span class="ticket-key">Airline</span>
        <span class="ticket-val">{{ $booking->flight->airline }}</span>
      </div>
      <div class="ticket-row">
        <span class="ticket-key">Total Paid</span>
        <span class="ticket-val" style="color:var(--gold);font-family:'Playfair Display',serif;font-size:1.2rem">৳{{ number_format($booking->total_price) }}</span>
      </div>
    </div>
  </div>

  <div style="text-align:center;margin-top:2rem;display:flex;gap:1rem;justify-content:center;flex-wrap:wrap">
    <a href="/" class="btn btn-outline">Search More Flights</a>
    <a href="/my-bookings?email={{ $booking->passenger_email }}" class="btn btn-gold">View All My Bookings</a>
  </div>

</div>
@endsection
