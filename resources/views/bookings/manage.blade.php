@extends('layouts.site')

@section('title', 'Booking desk — D_Booking')

@section('content')
    <main class="section"><div class="wrap">
        <div class="section-head"><div><div class="eyebrow">Administrator view</div><h2>Booking desk</h2><p class="muted">Review requests and accept or decline each pending booking.</p></div><a class="button secondary" href="{{ route('bands.index') }}#rates">View rates</a></div>
        @if (session('status'))<div class="flash">{{ session('status') }}</div>@endif
        <div class="manage-list">
            @forelse ($bookings as $booking)
                <article class="booking-row">
                    <div>
                        <h3>Request #{{ str_pad((string) $booking->id, 2, '0', STR_PAD_LEFT) }} · {{ $booking->event_type }} with {{ $booking->band->name }}</h3>
                        <p>{{ $booking->customer_name }} · {{ $booking->email }} · {{ $booking->phone }}</p>
                        <p>{{ $booking->event_date->format('F j, Y') }} · {{ $booking->venue }} @if ($booking->guest_count) · {{ number_format($booking->guest_count) }} guests @endif</p>
                        @if ($booking->offer)<p><strong>Selected rate / offer:</strong><br>{{ $booking->offer }}</p>@endif
                        @if ($booking->message)<p>{{ $booking->message }}</p>@endif
                    </div>
                    <div class="booking-actions">
                        <strong class="muted">{{ ['pending' => 'Pending', 'confirmed' => 'Accepted', 'declined' => 'Declined'][$booking->status] ?? ucfirst($booking->status) }}</strong>
                        @if ($booking->status === 'pending')
                            <form method="post" action="{{ route('bookings.update', $booking) }}">@csrf @method('patch')<input type="hidden" name="status" value="confirmed"><button type="submit">Accept booking</button></form>
                            <form method="post" action="{{ route('bookings.update', $booking) }}">@csrf @method('patch')<input type="hidden" name="status" value="declined"><button class="button secondary" type="submit">Decline booking</button></form>
                        @endif
                    </div>
                </article>
            @empty
                <div class="empty">No booking requests yet. New requests will appear here.</div>
            @endforelse
        </div>
    </div></main>
@endsection
