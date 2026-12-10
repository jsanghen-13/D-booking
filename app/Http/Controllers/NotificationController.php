<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('notifications.index', [
            'role'          => $this->roleOf($user),
            'notifications' => $user->notifications()->paginate(15),
        ]);
    }

    /** Marks one notification as read and opens the page it is about. */
    public function open(Request $request, string $id): RedirectResponse
    {
        $notification = $request->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        return redirect($this->targetFor($request->user(), $notification->data['report_id'] ?? null));
    }

    public function readAll(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return back();
    }

    private function roleOf(User $user): string
    {
        return $user->hasRole('admin') ? 'admin' : ($user->hasRole('staff') ? 'staff' : 'reporter');
    }

    private function targetFor(User $user, ?int $reportId): string
    {
        if (! $reportId) {
            return route('notifications.index');
        }

        if ($user->hasRole('admin')) {
            return route('admin.reports.show', $reportId);
        }

        if ($user->hasRole('staff')) {
            $mine = Assignment::where('report_id', $reportId)->where('staff_id', $user->id)->where('is_current', true)->exists();

            return $mine ? route('staff.tasks.show', $reportId) : route('staff.tasks.index');
        }

        $own = Report::whereKey($reportId)->where('reporter_id', $user->id)->exists();

        return $own ? route('reporter.reports.show', $reportId) : route('reporter.reports.index');
    }
}
