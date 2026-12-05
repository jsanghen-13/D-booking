<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


// TEMPORARY: layout preview only. Remove when the real role routes exist (Phase 6).
Route::get('/preview/{role}', function (string $role) {
    abort_unless(in_array($role, ['reporter', 'staff', 'admin'], true), 404);

    return view('preview.shell', ['role' => $role]);
});
