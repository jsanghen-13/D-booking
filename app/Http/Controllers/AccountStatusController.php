<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountStatusController extends Controller
{
    /** Shows "waiting for approval" or the rejection reason. */
    public function show(Request $request): View|\Illuminate\Http\RedirectResponse
    {
        $user = $request->user();

        // Approved accounts have no business on this page.
        if ($user->registration_status === 'approved') {
            return redirect()->route('home');
        }

        return view('auth.account-status', ['user' => $user]);
    }
}
