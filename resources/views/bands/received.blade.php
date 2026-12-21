@extends('layouts.site')

@section('title', 'Booking status — D_Booking')

@section('content')
    <main class="wrap">
        <section class="thanks booking-status-card">
            <div class="eyebrow">Booking request #{{ str_pad((string) $booking->id, 2, '0', STR_PAD_LEFT) }}</div>
            <p class="booking-number-reminder">Save this booking number. You will need it and your booking email to check your status later.</p>
            @if ($booking->status === 'confirmed')
                <h1>Booking <span style="color:var(--lime)">accepted.</span></h1>
                <p class="muted">D-MILLENNIALS accepted your event on {{ $booking->event_date->format('F j, Y') }}. Your printable receipt is ready below.</p>
            @elseif ($booking->status === 'declined')
                <h1>Booking <span style="color:var(--pink)">declined.</span></h1>
                <p class="muted">The band can’t take this booking for {{ $booking->event_date->format('F j, Y') }}. Contact the band if you’d like to discuss another date.</p>
            @else
                <h1>Booking <span style="color:var(--pink)">pending.</span></h1>
                <p class="muted">Your request for <strong>{{ $booking->band->name }}</strong> on {{ $booking->event_date->format('F j, Y') }} has been sent. The band has not made a decision yet.</p>
            @endif

            <ol class="booking-progress" aria-label="Booking status">
                <li class="is-done"><span>01</span><div><strong>Request sent</strong><small>Your event details are saved.</small></div></li>
                <li class="{{ $booking->status === 'pending' ? 'is-current' : ($booking->status === 'confirmed' ? 'is-done' : 'is-declined') }}">
                    <span>02</span><div><strong>{{ $booking->status === 'pending' ? 'Waiting for the band' : ($booking->status === 'confirmed' ? 'Booking accepted' : 'Booking declined') }}</strong>
                        <small>{{ $booking->status === 'pending' ? 'Refresh this page to check for an update.' : ($booking->status === 'confirmed' ? 'Your booking is confirmed.' : 'The band declined this request.') }}</small>
                    </div>
                </li>
            </ol>

            <section class="booking-summary" aria-label="Booking details">
                <div><span>Event</span><strong>{{ $booking->event_type }}</strong></div>
                <div><span>Date</span><strong>{{ $booking->event_date->format('F j, Y') }}</strong></div>
                <div><span>Venue</span><strong>{{ $booking->venue }}</strong></div>
                <div><span>Band</span><strong>{{ $booking->band->name }}</strong></div>
            </section>

            <div class="hero-actions status-actions">
                @if ($receiptUrl)<a class="button" href="{{ $receiptUrl }}">Open receipt / Save as PDF</a>@endif
                @if ($booking->status === 'pending')<button class="button secondary" type="button" onclick="window.location.reload()">Refresh status</button>@endif
                <a class="button secondary" href="{{ route('bands.index') }}">Back to the lineup</a>
            </div>
        </section>
    </main>
@endsection
