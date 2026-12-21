@extends('layouts.site')

@section('title', 'D_Booking — book live music for your night')

@section('content')
    <main>
        <section class="hero photo-hero" data-hero-slides="{{ asset('images/band-stage-full.jfif') }}|{{ asset('images/band-guitarist-purple.jfif') }}|{{ asset('images/band-bassist.jfif') }}|{{ asset('images/band-keyboardist.jfif') }}|{{ asset('images/band-live-singer.jfif') }}|{{ asset('images/band-portrait.jfif') }}|{{ asset('images/band-audience.jfif') }}|{{ asset('images/band-bass-live.jfif') }}">
            <div class="hero-photo is-visible" aria-hidden="true" style="background-image: url('{{ asset('images/band-stage-full.jfif') }}')"></div>
            <div class="hero-photo" aria-hidden="true"></div>
            <div class="wrap">
            <div class="eyebrow">Live music for your next event</div>
            <h1>D-MILLENNIALS<br><em>Bring the night to life.</em></h1>
            <p>Book our 8-member full band or a 4-piece acoustic set for bars, private events, and celebrations. Tell us about your event and send an offer.</p>
            <div class="hero-signature" aria-label="Band booking options"><span><strong>08</strong> full band</span><span><strong>04</strong> acoustic set</span><span><strong>01</strong> unforgettable night</span></div>
            <div class="hero-actions"><a class="button" href="#rates">See our rates <span aria-hidden="true">↘</span></a><a class="button secondary" href="#booking">Send a booking inquiry</a></div>
            <div class="hero-note">Good music.<br>Better memories. ♫</div>
        </div></section>

        <section class="section" id="gallery"><div class="wrap">
            <div class="section-head"><div><div class="eyebrow">On stage and together</div><h2>Life with D-MILLENNIALS</h2></div><span class="muted">A few moments from the band</span></div>
            @php($galleryImages = [
                ['path' => 'images/band-live-singer.jfif', 'alt' => 'D-MILLENNIALS performing live on stage'],
                ['path' => 'images/band-portrait.jfif', 'alt' => 'D-MILLENNIALS together after a performance'],
                ['path' => 'images/band-guitarist-purple.jfif', 'alt' => 'Guitarist playing under purple stage lights'],
                ['path' => 'images/band-keyboardist.jfif', 'alt' => 'Keyboard player performing with the band'],
                ['path' => 'images/band-bassist.jfif', 'alt' => 'Bassist playing live'],
                ['path' => 'images/band-bass-live.jfif', 'alt' => 'Band members playing on stage'],
                ['path' => 'images/band-audience.jfif', 'alt' => 'View across a live music event'],
                ['path' => 'images/band-stage-full.jfif', 'alt' => 'Full band performing together'],
            ])
            <div class="photo-carousel" data-photo-carousel>
                <div class="carousel-stage" tabindex="0" aria-label="D-MILLENNIALS photo carousel">
                    @foreach ($galleryImages as $image)
                        <figure class="carousel-slide {{ $loop->first ? 'is-active' : ($loop->index === 1 ? 'is-next' : ($loop->last ? 'is-prev' : 'is-away')) }}" data-carousel-slide data-index="{{ $loop->index }}" aria-hidden="{{ $loop->first ? 'false' : 'true' }}">
                            <img src="{{ asset($image['path']) }}" alt="{{ $image['alt'] }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                        </figure>
                    @endforeach
                </div>
                <div class="carousel-controls">
                    <button class="carousel-arrow" type="button" data-carousel-prev aria-label="Previous photo">&#8592;</button>
                    <div class="carousel-dots" role="group" aria-label="Choose a photo">
                        @foreach ($galleryImages as $image)
                            <button type="button" class="carousel-dot {{ $loop->first ? 'is-active' : '' }}" data-carousel-go="{{ $loop->index }}" aria-label="Show photo {{ $loop->iteration }} of {{ $loop->count }}" aria-current="{{ $loop->first ? 'true' : 'false' }}"></button>
                        @endforeach
                    </div>
                    <span class="carousel-count" data-carousel-count aria-live="polite">01 / {{ count($galleryImages) }}</span>
                    <button class="carousel-arrow" type="button" data-carousel-next aria-label="Next photo">&#8594;</button>
                </div>
            </div>
            <p class="gallery-caption">From soundcheck to the final song, every set is made to bring people together.</p>
        </div></section>

        <section class="section" id="rates"><div class="wrap">
            <div class="section-head"><div><div class="eyebrow">Choose your setup</div><h2>Rates for every kind of event</h2></div><span class="muted">Final quote depends on event and location.</span></div>
            <div class="rate-grid">
                <article class="rate-card"><h3>Full band</h3><div class="rate-price">₱15,000–₱35,000</div><p>8-member full band. Final rate depends on event and location.</p></article>
                <article class="rate-card"><h3>Local full band</h3><div class="rate-price">₱15,000</div><p>Local event rate for the full 8-member band.</p></article>
                <article class="rate-card"><h3>Bar set</h3><div class="rate-price">₱500 / member</div><p>8-member full band · ₱4,000 total at the per-member rate.</p></article>
                <article class="rate-card"><h3>Acoustic set</h3><div class="rate-price">₱5,000–₱7,000</div><p>4-piece acoustic setup.</p></article>
            </div>
            <div class="offer-note"><strong>Minimum offer reference: ₱700 per head.</strong> Share your proposed offer in the booking form and the band can discuss the final price with you.</div>
        </div></section>

        <section class="section booking-section" id="booking"><div class="wrap booking-layout">
            <div class="booking-copy"><div class="eyebrow">Make it happen</div><h2>Tell us about your event.</h2><p>Share the basics and your proposed offer. Your request will be saved on this computer for D-MILLENNIALS to review.</p><p>Requests are not confirmed until the band has accepted them. Final rates depend on event and location.</p></div>
            <form class="form-card" method="post" action="{{ route('bookings.store') }}">
                @csrf
                <input id="rate" name="rate" type="hidden" value="{{ old('rate') }}">
                <div class="selected-rate-panel"><strong>Your selected rate</strong><p id="selected-rate-summary" aria-live="polite">Choose a rate above to continue.</p></div>
                @if ($errors->any())<ul class="errors">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
                <div class="form-grid">
                <input id="band_id" name="band_id" type="hidden" value="{{ old('band_id', $bands->first()?->id) }}">
                    <div class="field"><label for="customer_name">Your name</label><input id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required maxlength="160" autocomplete="name"></div>
                    <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"></div>
                    <div class="field"><label for="phone">Phone</label><input id="phone" name="phone" value="{{ old('phone') }}" required maxlength="40" autocomplete="tel"></div>
                    <div class="field"><label for="event_type">Event type</label><input id="event_type" name="event_type" value="{{ old('event_type') }}" placeholder="Wedding, birthday…" required maxlength="100"></div>
                    <div class="field"><label for="event_date">Event date</label><input id="event_date" name="event_date" type="date" value="{{ old('event_date') }}" min="{{ now()->toDateString() }}" required></div>
                    <div class="field"><label for="guest_count">Expected guests</label><input id="guest_count" name="guest_count" type="number" min="1" value="{{ old('guest_count') }}" placeholder="Optional"></div>
                    <div class="field full"><label for="venue">Venue / city</label><input id="venue" name="venue" value="{{ old('venue') }}" required maxlength="255" placeholder="Venue name and city"></div>
                    <div class="field full"><label for="message">Anything else? <span class="muted">(optional)</span></label><textarea id="message" name="message" maxlength="2000" placeholder="Set length, favorite songs, or other details…">{{ old('message') }}</textarea></div>
                    <div class="field full"><label for="offer">Your offer / budget <span class="muted">(optional)</span></label><textarea id="offer" name="offer" maxlength="1200" placeholder="Tell us your proposed price or budget per head…">{{ old('offer') }}</textarea></div>
                    <div class="field full"><button type="submit">Send booking request <span aria-hidden="true">→</span></button></div>
                </div>
                <dialog class="booking-review-dialog" data-booking-review>
                    <div class="eyebrow">Final check</div>
                    <h2>Review your booking</h2>
                    <p class="muted">Check these details before sending your request.</p>
                    <dl class="booking-review-details" data-review-details></dl>
                    <p class="booking-number-reminder">After sending, save your booking number. You will need it with your email to check the booking status.</p>
                    <div class="booking-review-actions">
                        <button class="button secondary" type="button" data-review-edit>Edit details</button>
                        <button class="button" type="button" data-review-confirm>Confirm and send</button>
                    </div>
                </dialog>
            </form>
        </div></section>
    </main>
@endsection
