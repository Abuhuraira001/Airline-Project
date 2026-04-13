@extends('layouts.app')
@section('title', 'My Bookings')

@section('content')
<div class="section" style="padding-top:2.5rem">

  <h1 style="font-family:'Playfair Display',serif;font-size:2rem;color:var(--gold);margin-bottom:0.5rem">My Bookings</h1>
  <p style="color:var(--muted);margin-bottom:2rem">Enter your email to retrieve all your bookings.</p>

  <div class="search-card" style="margin-bottom:2rem">
    <form method="GET" action="/my-bookings">
      <div style="display:flex;gap:1rem;align-items:flex-end">
        <div class="field" style="flex:1">
          <label>Email Address</label>
          <input type="email" name="email" placeholder="your@email.com" value="{{ request('email') }}" required>
        </div>
        <button type="submit" class="btn btn-gold">Find Bookings</button>
      </div>
    </form>
  </div>

  @if(request()->filled('email'))
    <h2 class="section-title">{{ $bookings->count() }} Booking(s) for {{ request('email') }}</h2>

    @forelse($bookings as $booking)
      <div class="flight-card" style="grid-template-columns:1fr 1fr 1fr auto;gap:1rem">
        <div>
          <div style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.07em;color:var(--muted);margin-bottom:0.2rem">Booking Ref</div>
          <div style="font-family:'Playfair Display',serif;font-size:1.3rem;color:var(--gold)">{{ $booking->booking_ref }}</div>
          <span class="badge badge-{{ $booking->status }}" style="margin-top:0.4rem">{{ ucfirst($booking->status) }}</span>
        </div>
        <div>
          <div style="font-size:1.1rem;font-weight:600">{{ $booking->flight->origin }} → {{ $booking->flight->destination }}</div>
          <div style="font-size:0.82rem;color:var(--muted);margin-top:0.3rem">{{ $booking->flight->departure_time->format('d M Y, H:i') }}</div>
          <div style="font-size:0.82rem;color:var(--muted)">{{ $booking->flight->flight_number }} · {{ $booking->flight->airline }}</div>
        </div>
        <div>
          <div style="font-size:0.78rem;color:var(--muted)">Seat</div>
          <div style="font-weight:600">{{ $booking->seat_number }}</div>
          <div style="font-size:0.82rem;color:var(--muted)">{{ ucfirst($booking->seat_class) }} Class</div>
        </div>
        <div style="text-align:right">
          <div style="font-family:'Playfair Display',serif;font-size:1.5rem;color:var(--gold)">৳{{ number_format($booking->total_price) }}</div>
          <a href="{{ route('booking.confirm', $booking->booking_ref) }}" class="btn btn-outline" style="margin-top:0.5rem;font-size:0.8rem;padding:0.5rem 1rem">View Ticket</a>
        </div>
      </div>
    @empty
      <div class="empty-state">
        <div class="icon">📭</div>
        <p>No bookings found for this email address.</p>
      </div>
    @endforelse
  @endif

</div>
@endsection
