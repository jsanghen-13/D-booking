<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


// TEMPORARY: layout preview only. Remove when the real reporter routes exist (Phase 6).
Route::view('/preview/reporter', 'reporter.home');
