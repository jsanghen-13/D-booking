<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Assignment;
use App\Models\Report;
use App\Models\StatusHistory;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * The ONE place that changes a report's status.
 * Every change is checked against the workflow, then saved together with its
 * history entry and activity-log entry, inside one database transaction.
 */
class ReportStatusService
{
    public function __construct(private NotificationService $notifications)
    {
    }

    public const LABELS = [
        'submitted'    => 'Submitted',
        'under_review' => 'Under Review',
        'assigned'     => 'Assigned',
        'in_progress'  => 'In Progress',
        'on_hold'      => 'On Hold',
        'resolved'     => 'Resolved',
        'closed'       => 'Closed',
        'rejected'     => 'Rejected',
        'reopened'     => 'Reopened',
    ];

    /** Statuses a report can be (re)assigned from. */
    public const ASSIGNABLE_FROM = ['submitted', 'under_review', 'assigned', 'on_hold', 'reopened'];

    /** from => [to => roles allowed to make that move] */
    private const TRANSITIONS = [
        'submitted'    => ['under_review' => ['admin'], 'assigned' => ['admin'], 'rejected' => ['admin']],
        'under_review' => ['assigned' => ['admin'], 'on_hold' => ['admin'], 'rejected' => ['admin']],
        'assigned'     => ['in_progress' => ['admin', 'staff'], 'on_hold' => ['admin', 'staff'], 'under_review' => ['admin']],
        'in_progress'  => ['on_hold' => ['admin', 'staff'], 'resolved' => ['admin', 'staff']],
        'on_hold'      => ['in_progress' => ['admin', 'staff'], 'under_review' => ['admin'], 'assigned' => ['admin']],
        'resolved'     => ['closed' => ['admin'], 'reopened' => ['admin']],
        'closed'       => ['reopened' => ['admin']],
        'rejected'     => ['reopened' => ['admin']],
        'reopened'     => ['under_review' => ['admin'], 'assigned' => ['admin']],
    ];

    public function roleOf(User $user): ?string
    {
        return $user->hasRole('admin') ? 'admin' : ($user->hasRole('staff') ? 'staff' : null);
    }

    /** Moves this user may make right now: ['on_hold' => 'On Hold', ...]. */
    public function allowedTargets(Report $report, User $user): array
    {
        $role    = $this->roleOf($user);
        $targets = [];

        foreach (self::TRANSITIONS[$report->status] ?? [] as $to => $roles) {
            if ($role && in_array($role, $roles, true)) {
                $targets[$to] = self::LABELS[$to];
            }
        }

        return $targets;
    }

    public function transition(Report $report, string $to, User $user, ?string $comment = null): Report
    {
        return DB::transaction(function () use ($report, $to, $user, $comment) {
            // Re-read with a lock so two quick clicks cannot both succeed.
            $locked = Report::whereKey($report->id)->lockForUpdate()->firstOrFail();

            if ($to === 'assigned') {
                throw new InvalidArgumentException('Use the Assign form to assign a report to staff.');
            }

            if (! array_key_exists($to, $this->allowedTargets($locked, $user))) {
                throw new InvalidArgumentException(
                    'That status change is not allowed from "'.self::LABELS[$locked->status].'".'
                );
            }

            if ($to === 'rejected' && blank($comment)) {
                throw new InvalidArgumentException('Please explain why the report is rejected.');
            }

            return $this->apply($locked, $to, $user, $comment);
        });
    }

    /** Assigns (or reassigns) a report to an approved, active staff member. */
    public function assign(Report $report, User $staff, User $admin, ?string $note = null): Report
    {
        return DB::transaction(function () use ($report, $staff, $admin, $note) {
            $locked = Report::whereKey($report->id)->lockForUpdate()->firstOrFail();

            if (! in_array($locked->status, self::ASSIGNABLE_FROM, true)) {
                throw new InvalidArgumentException(
                    'A report that is "'.self::LABELS[$locked->status].'" cannot be assigned. Put it On Hold first.'
                );
            }

            if (! $staff->hasRole('staff') || $staff->registration_status !== 'approved' || ! $staff->is_active) {
                throw new InvalidArgumentException('Choose an approved, active staff member.');
            }

            // Only one current assignment per report: close the old one, keep it as history.
            Assignment::where('report_id', $locked->id)->where('is_current', true)->update(['is_current' => false]);

            Assignment::create([
                'report_id'   => $locked->id,
                'staff_id'    => $staff->id,
                'assigned_by' => $admin->id,
                'assigned_at' => now(),
                'is_current'  => true,
            ]);

            ActivityLog::record('report.assigned', $locked, ['staff_id' => $staff->id, 'staff' => $staff->name]);
            $this->notifications->toUsers($staff, "You were assigned report {$locked->tracking_number}: {$locked->title}", $locked);

            $comment = 'Assigned to '.$staff->name.($note ? ': '.$note : '');

            return $this->apply($locked, 'assigned', $admin, $comment);
        });
    }

    /** Saves the new status, its history entry and the log entry. Callers have already checked the rules. */
    private function apply(Report $report, string $to, User $user, ?string $comment): Report
    {
        $from       = $report->status;
        $attributes = ['status' => $to];

        if ($to === 'resolved') {
            $attributes['resolved_at'] = now();
        }
        if ($to === 'closed') {
            $attributes['closed_at'] = now();
        }
        if ($to === 'reopened') {
            $attributes['resolved_at'] = null;
            $attributes['closed_at']   = null;
        }

        // forceFill: status and dates are not mass-assignable on the model.
        $report->forceFill($attributes)->save();

        StatusHistory::create([
            'report_id'   => $report->id,
            'from_status' => $from,
            'to_status'   => $to,
            'changed_by'  => $user->id,
            'comment'     => filled($comment) ? $comment : null,
        ]);

        ActivityLog::record('report.status_changed', $report, ['from' => $from, 'to' => $to]);

        $this->notifications->statusChanged($report, $from, $to, $user);

        return $report;
    }
}
