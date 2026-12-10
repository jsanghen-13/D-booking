<?php

namespace App\Services;

use App\Models\Report;
use App\Models\User;
use App\Notifications\CirmsNotification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification;

class NotificationService
{
    /** @param User|Collection|array $users */
    public function toUsers(User|Collection|array $users, string $message, ?Report $report = null): void
    {
        $users = $users instanceof User ? collect([$users]) : collect($users);
        $users = $users->filter(fn ($user) => $user && $user->is_active)->unique('id');

        if ($users->isEmpty()) {
            return;
        }

        Notification::send($users, new CirmsNotification($message, $report?->id));
    }

    public function toAdmins(string $message, ?Report $report = null): void
    {
        $this->toUsers(User::role('admin')->where('is_active', true)->get(), $message, $report);
    }

    /** Called by ReportStatusService after every status change. */
    public function statusChanged(Report $report, string $from, string $to, User $actor): void
    {
        $label  = ReportStatusService::LABELS[$to];
        $number = $report->tracking_number;

        // The reporter hears about every change they did not make themselves.
        if ($report->reporter_id !== $actor->id) {
            $this->toUsers($report->reporter, "Your report {$number} is now {$label}.", $report);
        }

        // Admins hear about work done by staff.
        if ($actor->hasRole('staff')) {
            $this->toAdmins("{$actor->name} changed {$number} to {$label}.", $report);
        }

        // The assigned staff member hears about changes made by an admin
        // (the assignment itself is announced separately).
        if ($actor->hasRole('admin') && $to !== 'assigned') {
            $assignee = $report->currentAssignment?->staff;

            if ($assignee && $assignee->id !== $actor->id) {
                $this->toUsers($assignee, "Report {$number} is now {$label}.", $report);
            }
        }
    }
}
