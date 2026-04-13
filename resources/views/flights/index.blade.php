@extends('layouts.app')
@section('title', 'Search Flights')

@section('content')

<div class="hero">
  <h1>✈ Find Your Flight</h1>
  <p>Search thousands of routes across Bangladesh and beyond</p>
</div>

<div class="section">

  {{-- SEARCH FORM --}}
  <div class="search-card">
    <form method="GET" action="/">
      <div class="search-grid">
        <div class="field">
          <label>From</label>
          <input type="text" name="from" placeholder="Dhaka" value="{{ request('from') }}">
        </div>
        <div class="field">
          <label>To</label>
          <input type="text" name="to" placeholder="Chittagong" value="{{ request('to') }}">
        </div>
        <div class="field">
          <label>Date</label>
          <input type="date" name="date" value="{{ request('date') }}">
        </div>
        <div class="field">
          <label>&nbsp;</label>
          <button type="submit" class="btn btn-gold" style="width:100%;justify-content:center;">
            Search
          </button>
        </div>
      </div>
    </form>
  </div>

  {{-- RESULTS --}}
  <h2 class="section-title">
    @if(request()->hasAny(['from','to','date']))
      {{ $flights->count() }} Flight(s) Found
    @else
      Available Flights
    @endif
  </h2>

  @forelse($flights as $flight)
    <div class="flight-card">

      {{-- ORIGIN --}}
      <div>
        <div class="city-code">{{ strtoupper(substr($flight->origin, 0, 3)) }}</div>
        <div class="city-name">{{ $flight->origin }}</div>
        <div class="flight-time">{{ $flight->departure_time->format('H:i') }}</div>
        <div style="font-size:0.75rem;color:var(--muted)">{{ $flight->departure_time->format('d M Y') }}</div>
      </div>

      {{-- LINE --}}
      <div class="flight-line">
        <div class="duration">{{ $flight->duration }}</div>
        <div class="line-bar"></div>
        <div class="airline-name">{{ $flight->airline }}</div>
      </div>

      {{-- DESTINATION --}}
      <div>
        <div class="city-code">{{ strtoupper(substr($flight->destination, 0, 3)) }}</div>
        <div class="city-name">{{ $flight->destination }}</div>
        <div class="flight-time">{{ $flight->arrival_time->format('H:i') }}</div>
        <div style="font-size:0.75rem;color:var(--muted)">{{ $flight->arrival_time->format('d M Y') }}</div>
      </div>

      {{-- INFO --}}
      <div>
        <div class="flight-num">{{ $flight->flight_number }}</div>
        <span class="badge badge-{{ $flight->status }}">{{ ucfirst($flight->status) }}</span>
        <div class="seats-left" style="margin-top:0.4rem">{{ $flight->available_seats }} seats left</div>
      </div>

      {{-- PRICE + ACTION --}}
      <div class="price-block">
        <div class="price-tag">৳{{ number_format($flight->price) }}</div>
        <div class="price-label">per person</div>
        <div style="margin-top:0.75rem">
          <a href="{{ route('flights.book', $flight) }}" class="btn btn-gold">Book Now</a>
        </div>
      </div>

    </div>
  @empty
    <div class="empty-state">
      <div class="icon">🔍</div>
      <p>No flights found. Try adjusting your search.</p>
    </div>
  @endforelse

</div>
@endsection
