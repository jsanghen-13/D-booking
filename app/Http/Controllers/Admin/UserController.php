<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->query('role', 'all');
        abort_unless(in_array($filter, ['all', 'reporter', 'staff', 'admin'], true), 404);

        $query = User::query()->with('roles')->latest();

        if ($filter !== 'all') {
            $query->role($filter);
        }

        return view('admin.users.index', [
            'role'   => 'admin',
            'users'  => $query->paginate(15)->withQueryString(),
            'filter' => $filter,
            'counts' => [
                'all'      => User::count(),
                'reporter' => User::role('reporter')->count(),
                'staff'    => User::role('staff')->count(),
                'admin'    => User::role('admin')->count(),
            ],
        ]);
    }

    /** Deactivate or reactivate a reporter or staff account. */
    public function toggleActive(Request $request, User $user): RedirectResponse
    {
        // Administrators are never changed here, so the last admin can never be locked out.
        if ($user->hasRole('admin')) {
            return back()->withErrors(['user' => 'Administrator accounts cannot be changed here.']);
        }

        // forceFill: is_active is deliberately not mass-assignable on the model.
        $user->forceFill(['is_active' => ! $user->is_active])->save();

        ActivityLog::record($user->is_active ? 'user.reactivated' : 'user.deactivated', $user);

        return back()->with('status', $user->name.' was '.($user->is_active ? 'reactivated.' : 'deactivated.'));
    }
}
