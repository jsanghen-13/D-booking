<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffRegisterController extends Controller
{
    public function showRegistrationForm(): View
    {
        return view('auth.register-staff');
    }

    public function register(Request $request): RedirectResponse
    {
        // No role field is accepted: staff can only ever register as "staff".
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // forceFill: the approval fields are deliberately not mass-assignable on the model.
        $user = (new User)->forceFill([
            'name'                => $data['name'],
            'email'               => $data['email'],
            'password'            => $data['password'],   // hashed by the model's cast
            'registration_status' => 'pending',
            'is_active'           => true,
        ]);
        $user->save();

        $user->assignRole('staff');

        // Staff do not verify their email (admin approval only), so no verification email is sent.
        return redirect()->route('login')->with(
            'status',
            'Registration submitted. An administrator must approve your account before you can use staff features.'
        );
    }
}
