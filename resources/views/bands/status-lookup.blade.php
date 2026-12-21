@extends('layouts.site')

@section('title', 'Check booking status — D_Booking')

@section('content')
    <main class="wrap">
        <section class="thanks booking-status-card">
            <div class="eyebrow">Your D_Booking request</div>
            <h1>Check your<br><span style="color:var(--pink)">booking status.</span></h1>
            <p class="muted">Enter the email address you used when booking to find your requests and their latest status.</p>

            @if ($errors->any())
                <ul class="errors">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <form class="form-card status-lookup-form" method="post" action="{{ route('bookings.status.search') }}">
                @csrf
                <div class="form-grid">
                    <div class="field full">
                        <label for="email">Booking email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $searchedEmail ?? '') }}" autocomplete="email" required autofocus>
                    </div>
                    <div class="field full"><button type="submit">Find my booking</button></div>
                </div>
            </form>

            @isset($bookings)
                <div class="status-results" aria-live="polite">
                    <h2>Bookings for {{ $searchedEmail }}</h2>
                    @foreach ($bookings as $booking)
                        <article class="booking-row">
                            <div>
                                <h3>Request #{{ str_pad((string) $booking->id, 2, '0', STR_PAD_LEFT) }} · {{ $booking->event_type }}</h3>
                                <p>{{ $booking->band->name }} · {{ $booking->event_date->format('F j, Y') }} · {{ $booking->venue }}</p>
                                <p><strong class="booking-status-label status-{{ $booking->status }}">{{ ucfirst($booking->status) }}</strong></p>
                            </div>
                            <a class="button" href="{{ $statusUrls[$booking->id] }}">View status</a>
                        </article>
                    @endforeach
                </div>
            @endisset
        </section>
    </main>
@endsection
