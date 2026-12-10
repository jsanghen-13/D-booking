<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();

        return view('profile.edit', ['role' => $this->roleOf($user), 'user' => $user]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:255']]);

        $request->user()->update(['name' => $data['name']]);
        ActivityLog::record('profile.updated', $request->user());

        return back()->with('status', 'Profile updated.');
    }

    public function password(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.current_password' => 'The current password is incorrect.',
        ]);

        // The model's "hashed" cast encrypts the new password.
        $request->user()->update(['password' => $data['password']]);
        ActivityLog::record('password.changed', $request->user());

        return back()->with('status', 'Password changed.');
    }

    private function roleOf(User $user): string
    {
        return $user->hasRole('admin') ? 'admin' : ($user->hasRole('staff') ? 'staff' : 'reporter');
    }
}
