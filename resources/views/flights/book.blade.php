@extends('layouts.app')
@section('title', 'Book Flight')

@section('content')
<div class="section" style="padding-top:2.5rem">

  <div style="max-width:620px;margin:0 auto 1.5rem">
    <a href="/" class="btn btn-outline" style="font-size:0.82rem">← Back to Flights</a>
  </div>

  {{-- FLIGHT SUMMARY --}}
  <div class="search-card" style="max-width:620px;margin-bottom:1.5rem">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem">
      <div>
        <div style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.08em;color:var(--muted);margin-bottom:0.3rem">Flight</div>
        <div style="font-size:1.1rem;font-weight:600">{{ $flight->flight_number }} — {{ $flight->airline }}</div>
      </div>
      <div style="text-align:center">
        <div style="font-size:1.5rem;font-family:'Playfair Display',serif;color:var(--white)">
          {{ $flight->origin }} → {{ $flight->destination }}
        </div>
        <div style="font-size:0.82rem;color:var(--muted);margin-top:0.2rem">
          {{ $flight->departure_time->format('d M Y, H:i') }}
        </div>
      </div>
      <div style="text-align:right">
        <div style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.06em;color:var(--muted)">From</div>
        <div style="font-family:'Playfair Display',serif;font-size:1.6rem;color:var(--gold)">৳{{ number_format($flight->price) }}</div>
      </div>
    </div>
  </div>

  {{-- BOOKING FORM --}}
  <div class="form-card">
    <h2 class="section-title" style="font-size:1.2rem;margin-bottom:1.5rem">Passenger Details</h2>

    @if($errors->any())
      <div class="alert">
        @foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
      </div>
    @endif

    <form method="POST" action="{{ route('flights.book.store', $flight) }}">
      @csrf

      <div class="form-row">
        <label>Full Name</label>
        <input type="text" name="passenger_name" value="{{ old('passenger_name') }}" placeholder="John Doe" required>
        @error('passenger_name')<div class="error">{{ $message }}</div>@enderror
      </div>

      <div class="form-row">
        <label>Email Address</label>
        <input type="email" name="passenger_email" value="{{ old('passenger_email') }}" placeholder="john@example.com" required>
        @error('passenger_email')<div class="error">{{ $message }}</div>@enderror
      </div>

      <div class="form-row">
        <label>Phone Number</label>
        <input type="text" name="passenger_phone" value="{{ old('passenger_phone') }}" placeholder="+880 1XXXXXXXXX" required>
        @error('passenger_phone')<div class="error">{{ $message }}</div>@enderror
      </div>

      <div class="form-row">
        <label>Seat Class</label>
        <select name="seat_class">
          <option value="economy">Economy — ৳{{ number_format($flight->price) }}</option>
          <option value="business">Business — ৳{{ number_format($flight->price * 2) }}</option>
          <option value="first">First Class — ৳{{ number_format($flight->price * 3.5) }}</option>
        </select>
      </div>

      <button type="submit" class="btn btn-gold" style="width:100%;justify-content:center;padding:1rem;font-size:1rem;margin-top:0.5rem">
        Confirm Booking ✈
      </button>
    </form>
  </div>

</div>
@endsection
