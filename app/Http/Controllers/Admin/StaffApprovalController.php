<?php

namespace App\Http\Controllers\Admin;

use App\Services\NotificationService;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffApprovalController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'pending');
        abort_unless(in_array($status, ['pending', 'approved', 'rejected'], true), 404);

        $staff = User::role('staff')
            ->where('registration_status', $status)
            ->with('reviewer')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totals = User::role('staff')
            ->selectRaw('registration_status, COUNT(*) AS total')
            ->groupBy('registration_status')
            ->pluck('total', 'registration_status')
            ->all();

        $counts = array_merge(['pending' => 0, 'approved' => 0, 'rejected' => 0], $totals);

        return view('admin.staff-approvals.index', [
            'role'   => 'admin',
            'staff'  => $staff,
            'status' => $status,
            'counts' => $counts,
        ]);
    }

    public function approve(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->hasRole('staff'), 404);

        if ($user->registration_status === 'approved') {
            return back()->with('status', "{$user->name} is already approved.");
        }

        // forceFill: the approval fields are not mass-assignable on the model.
        $user->forceFill([
            'registration_status' => 'approved',
            'reviewed_by'         => $request->user()->id,
            'reviewed_at'         => now(),
            'rejection_reason'    => null,
        ])->save();

        $this->log($request, 'staff.approved', $user);
        app(NotificationService::class)->toUsers($user, 'Your staff registration was approved. You can now use staff features.');

        return back()->with('status', "{$user->name} was approved.");
    }

    public function reject(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->hasRole('staff'), 404);

        // Only pending registrations can be rejected here.
        // Approved staff are deactivated from the Users screen instead.
        if ($user->registration_status !== 'pending') {
            return back()->withErrors(['rejection_reason' => 'Only pending registrations can be rejected.']);
        }

        $data = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:3', 'max:500'],
        ]);

        $user->forceFill([
            'registration_status' => 'rejected',
            'reviewed_by'         => $request->user()->id,
            'reviewed_at'         => now(),
            'rejection_reason'    => $data['rejection_reason'],
        ])->save();

        $this->log($request, 'staff.rejected', $user, ['reason' => $data['rejection_reason']]);
        app(NotificationService::class)->toUsers($user, 'Your staff registration was not approved.');

        return back()->with('status', "{$user->name} was rejected.");
    }

    /** Writes an entry to the activity log. */
    private function log(Request $request, string $action, User $subject, array $properties = []): void
    {
        ActivityLog::create([
            'user_id'      => $request->user()->id,
            'action'       => $action,
            'subject_type' => User::class,
            'subject_id'   => $subject->id,
            'properties'   => $properties ?: null,
            'ip_address'   => $request->ip(),
        ]);
    }
}
