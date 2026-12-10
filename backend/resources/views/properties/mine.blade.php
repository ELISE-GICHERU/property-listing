@extends('layouts.app')

@section('content')
<h1>Airbnb Reservations</h1>
<p class="subtitle">Manage guest bookings for your short-stay listings.</p>

<div style="display:flex; flex-direction:column; gap:16px;">
    @forelse($bookings as $booking)
        <div class="card" style="padding:20px;">
            <div class="card-top">
                <div>
                    <strong style="font-size:1.1rem;">{{ $booking->property->title }}</strong>
                    <span class="badge" style="margin-left:8px;">{{ $booking->status }}</span>
                </div>
                <span class="price">KES {{ number_format($booking->total_price) }}</span>
            </div>

            <p style="font-size:0.92rem; color:#334155; margin-bottom:8px;">
                <strong>Guest:</strong> {{ $booking->guest_name }} · <strong>Phone:</strong> {{ $booking->guest_phone }}
                @if($booking->guest_email) · {{ $booking->guest_email }} @endif
            </p>
            <p style="font-size:0.9rem; color:#64748b; margin-bottom:14px;">
                Check-In: <strong>{{ $booking->check_in }}</strong> → Check-Out: <strong>{{ $booking->check_out }}</strong>
                (<strong>{{ \Carbon\Carbon::parse($booking->check_in)->diffInDays($booking->check_out) }} night(s)</strong> · {{ $booking->guests }} guest(s))
            </p>

            <form action="{{ route('bookings.status', $booking) }}" method="POST" style="display:flex; gap:10px; align-items:center;">
                @csrf
                @method('PATCH')
                <select name="status" style="max-width:180px;">
                    <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                <button type="submit" class="btn-primary">Update Status</button>
            </form>
        </div>
    @empty
        <p class="subtitle">No Airbnb bookings received yet.</p>
    @endforelse
</div>
@endsection