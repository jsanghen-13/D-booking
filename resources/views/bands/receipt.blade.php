@extends('layouts.site')

@section('title', 'Booking receipt — D_Booking')

@section('content')
    <main class="wrap">
        <section class="thanks receipt-card">
            <div class="eyebrow">D_Booking · Booking receipt</div>
            <h1>Booking request<br><span style="color:var(--pink)">#{{ str_pad((string) $booking->id, 2, '0', STR_PAD_LEFT) }}</span></h1>
            <p class="muted">Status: <strong>{{ ucfirst($booking->status) }}</strong></p>
            <dl class="receipt-details">
                <div><dt>Band</dt><dd>{{ $booking->band->name }}</dd></div>
                <div><dt>Customer</dt><dd>{{ $booking->customer_name }}</dd></div>
                <div><dt>Email</dt><dd>{{ $booking->email }}</dd></div>
                <div><dt>Phone</dt><dd>{{ $booking->phone }}</dd></div>
                <div><dt>Event</dt><dd>{{ $booking->event_type }}</dd></div>
                <div><dt>Date</dt><dd>{{ $booking->event_date->format('F j, Y') }}</dd></div>
                <div><dt>Venue</dt><dd>{{ $booking->venue }}</dd></div>
                @if ($booking->guest_count)<div><dt>Guests</dt><dd>{{ number_format($booking->guest_count) }}</dd></div>@endif
                @if ($booking->offer)<div><dt>Selected rate / offer</dt><dd>{{ $booking->offer }}</dd></div>@endif
                @if ($booking->message)<div><dt>Message</dt><dd>{{ $booking->message }}</dd></div>@endif
            </dl>
            <p class="muted">This receipt confirms that the request was submitted. Check the status above for the band’s decision.</p>
            <div class="hero-actions receipt-actions"><button type="button" onclick="window.print()">Print / Save as PDF</button><a class="button secondary" href="{{ route('bands.index') }}">Back to the lineup</a></div>
        </section>
    </main>
@endsection
