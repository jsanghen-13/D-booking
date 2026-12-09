<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Report;
use App\Models\SlaConfiguration;
use App\Models\User;
use App\Services\ReportStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use InvalidArgumentException;

class ReportController extends Controller
{
    private const PRIORITIES = ['low', 'medium', 'high', 'critical'];

    public function __construct(private ReportStatusService $workflow)
    {
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status'      => ['nullable', Rule::in(array_merge(['open'], array_keys(ReportStatusService::LABELS)))],
            'priority'    => ['nullable', Rule::in(self::PRIORITIES)],
            'category_id' => ['nullable', 'integer'],
            'q'           => ['nullable', 'string', 'max:100'],
            'overdue'     => ['nullable', 'boolean'],
        ]);

        $query = Report::query()
            ->with(['category', 'location.parent.parent', 'reporter', 'currentAssignment.staff'])
            ->latest();

        if (! empty($filters['status'])) {
            $filters['status'] === 'open'
                ? $query->whereNotIn('status', Report::CLOSED_STATUSES)
                : $query->where('status', $filters['status']);
        }

        if (! empty($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }

        if (! empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (! empty($filters['q'])) {
            $like = '%'.addcslashes($filters['q'], '%_\\').'%';
            $query->where(fn ($q) => $q->where('tracking_number', 'like', $like)->orWhere('title', 'like', $like));
        }

        if ($request->boolean('overdue')) {
            $query->whereNotIn('status', Report::CLOSED_STATUSES)
                ->whereNotNull('due_at')
                ->where('due_at', '<', now());
        }

        return view('admin.reports.index', [
            'role'         => 'admin',
            'reports'      => $query->paginate(15)->withQueryString(),
            'filters'      => $filters,
            'categories'   => Category::orderBy('name')->get(),
            'statusLabels' => ReportStatusService::LABELS,
        ]);
    }

    public function show(Request $request, Report $report): View
    {
        $report->load([
            'category', 'location.parent.parent', 'reporter', 'attachments',
            'statusHistories.changer', 'comments.author',
            'currentAssignment.staff', 'assignments.staff',
        ]);

        return view('admin.reports.show', [
            'role'      => 'admin',
            'report'    => $report,
            // Assigning has its own form, so "assigned" is not offered in the status list.
            'targets'   => Arr::except($this->workflow->allowedTargets($report, $request->user()), ['assigned']),
            'canAssign' => in_array($report->status, ReportStatusService::ASSIGNABLE_FROM, true),
            'staff'     => User::role('staff')
                ->where('registration_status', 'approved')
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function updatePriority(Request $request, Report $report): RedirectResponse
    {
        $data = $request->validate(['priority' => ['required', Rule::in(self::PRIORITIES)]]);

        if (! $report->isOpen()) {
            return back()->withErrors(['priority' => 'The priority of a finished report cannot be changed.']);
        }

        $old = $report->priority;

        if ($old === $data['priority']) {
            return back()->with('status', 'The priority was not changed.');
        }

        // The deadline counts from when the report was created.
        $hours = SlaConfiguration::where('priority', $data['priority'])->value('target_hours');

        $report->forceFill([
            'priority' => $data['priority'],
            'due_at'   => $hours ? $report->created_at->copy()->addHours($hours) : null,
        ])->save();

        ActivityLog::record('report.priority_changed', $report, ['from' => $old, 'to' => $data['priority']]);

        return back()->with('status', 'Priority changed to '.ucfirst($data['priority']).'. The deadline was recalculated.');
    }

    public function updateStatus(Request $request, Report $report): RedirectResponse
    {
        $data = $request->validate([
            'status'  => ['required', Rule::in(array_keys(ReportStatusService::LABELS))],
            'comment' => ['nullable', 'string', 'max:1000', 'required_if:status,rejected'],
        ], [
            'comment.required_if' => 'Please explain why the report is rejected.',
        ]);

        try {
            $this->workflow->transition($report, $data['status'], $request->user(), $data['comment'] ?? null);
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['status' => $e->getMessage()]);
        }

        return back()->with('status', 'Status changed to '.ReportStatusService::LABELS[$data['status']].'.');
    }

    public function assign(Request $request, Report $report): RedirectResponse
    {
        $data = $request->validate([
            'staff_id' => ['required', Rule::exists('users', 'id')],
            'note'     => ['nullable', 'string', 'max:500'],
        ], [
            'staff_id.required' => 'Please choose a staff member.',
        ]);

        try {
            $this->workflow->assign($report, User::findOrFail($data['staff_id']), $request->user(), $data['note'] ?? null);
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['staff_id' => $e->getMessage()]);
        }

        return back()->with('status', 'The report was assigned.');
    }

    public function comment(Request $request, Report $report): RedirectResponse
    {
        $data = $request->validate([
            'body'        => ['required', 'string', 'max:2000'],
            'is_internal' => ['nullable', 'boolean'],
        ]);

        Comment::create([
            'report_id'   => $report->id,
            'user_id'     => $request->user()->id,
            'body'        => $data['body'],
            'is_internal' => $request->boolean('is_internal'),
        ]);

        return back()->with('status', 'Comment added.');
    }
}
