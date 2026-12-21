<?php

use App\Http\Controllers\BandBookingController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Auth::routes(['register' => false]);

Route::get('/', [BandBookingController::class, 'index'])->name('bands.index');
Route::post('/bookings', [BandBookingController::class, 'store'])->name('bookings.store');
Route::get('/booking-status', [BandBookingController::class, 'statusLookup'])->name('bookings.status.lookup');
Route::post('/booking-status', [BandBookingController::class, 'statusSearch'])->middleware('throttle:10,1')->name('bookings.status.search');
Route::get('/bookings/received/{booking}', [BandBookingController::class, 'received'])->middleware('signed')->name('bookings.received');
Route::get('/bookings/received/{booking}/receipt', [BandBookingController::class, 'receipt'])->middleware('signed')->name('bookings.receipt');

Route::middleware(['auth', 'account.usable', 'role:admin'])->group(function (): void {
    Route::get('/manage/bookings', [BandBookingController::class, 'manage'])->name('bookings.manage');
    Route::patch('/manage/bookings/{booking}', [BandBookingController::class, 'update'])->name('bookings.update');
});
