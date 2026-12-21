<?php

namespace App\Http\Controllers;

use App\Models\Band;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class BandBookingController extends Controller
{
    public function index(): View
    {
        return view('bands.index', [
            'bands' => Band::query()->where('is_available', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'band_id' => ['required', 'integer', 'exists:bands,id'],
            'rate' => ['required', 'in:full_band,local_full_band,bar_set,acoustic_set'],
            'customer_name' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:40'],
            'event_type' => ['required', 'string', 'max:100'],
            'event_date' => ['required', 'date', 'after_or_equal:today'],
            'venue' => ['required', 'string', 'max:255'],
            'guest_count' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'message' => ['nullable', 'string', 'max:2000'],
            'offer' => ['nullable', 'string', 'max:1000'],
        ]);

        $rateLabels = [
            'full_band' => 'Full band (₱15,000–₱35,000)',
            'local_full_band' => 'Local full band (₱15,000)',
            'bar_set' => 'Bar set (₱500 per member, ₱4,000 total)',
            'acoustic_set' => 'Acoustic set (₱5,000–₱7,000)',
        ];
        $selectedRate = $rateLabels[$validated['rate']];
        $offerDetails = trim($validated['offer'] ?? '');
        $validated['offer'] = 'Selected rate: '.$selectedRate;

        if ($offerDetails !== '') {
            $validated['offer'] .= "\n\nOffer / budget details: {$offerDetails}";
        }

        unset($validated['rate']);

        $band = Band::query()->whereKey($validated['band_id'])->where('is_available', true)->first();

        if (! $band) {
            return back()->withInput()->withErrors(['band_id' => 'That band is currently unavailable. Please choose another band.']);
        }

        $booking = $band->bookings()->create($validated);

        return redirect(URL::temporarySignedRoute('bookings.received', now()->addDays(30), ['booking' => $booking]));
    }

    public function statusLookup(): View
    {
        return view('bands.status-lookup');
    }

    public function statusSearch(Request $request): View|RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $bookings = Booking::query()
            ->with('band')
            ->whereRaw('LOWER(email) = ?', [strtolower($validated['email'])])
            ->latest()
            ->get();

        if ($bookings->isEmpty()) {
            return back()->withInput()->withErrors([
                'email' => 'We could not find any bookings for that email address.',
            ]);
        }

        $statusUrls = $bookings->mapWithKeys(fn (Booking $booking): array => [
            $booking->id => URL::temporarySignedRoute('bookings.received', now()->addDays(30), ['booking' => $booking]),
        ]);

        return view('bands.status-lookup', [
            'bookings' => $bookings,
            'statusUrls' => $statusUrls,
            'searchedEmail' => $validated['email'],
        ]);
    }

    public function received(Booking $booking): View
    {
        $booking->load('band');

        return view('bands.received', [
            'booking' => $booking,
            'receiptUrl' => $booking->status === 'confirmed'
                ? URL::temporarySignedRoute('bookings.receipt', now()->addDays(30), ['booking' => $booking])
                : null,
        ]);
    }

    public function receipt(Booking $booking): View|RedirectResponse
    {
        if ($booking->status !== 'confirmed') {
            return redirect(URL::temporarySignedRoute('bookings.received', now()->addDays(30), ['booking' => $booking]));
        }

        return view('bands.receipt', ['booking' => $booking->load('band')]);
    }

    public function manage(): View
    {
        return view('bookings.manage', [
            'bookings' => Booking::query()->with('band')->latest()->get(),
        ]);
    }

    public function update(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:confirmed,declined'],
        ]);

        $booking->update($validated);

        $message = $validated['status'] === 'confirmed' ? 'Booking accepted.' : 'Booking cancelled.';

        return redirect()->route('bookings.manage')->with('status', $message);
    }
}
