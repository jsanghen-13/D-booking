<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Assignment;
use App\Models\Comment;
use App\Models\Report;
use App\Services\ReportPhotoService;
use App\Services\ReportStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use InvalidArgumentException;

class TaskController extends Controller
{
    private const ACTIVE = ['assigned', 'in_progress', 'on_hold'];
    private const DONE   = ['resolved', 'closed'];

    public function __construct(private ReportStatusService $workflow, private ReportPhotoService $photos)
    {
    }

    public function index(Request $request): View
    {
        $view = $request->query('view', 'active');
        abort_unless(in_array($view, ['active', 'completed'], true), 404);

        $userId = $request->user()->id;

        $query = Report::query()
            ->whereHas('currentAssignment', fn ($q) => $q->where('staff_id', $userId))
            ->whereIn('status', $view === 'active' ? self::ACTIVE : self::DONE)
            ->with(['category', 'location.parent.parent', 'currentAssignment']);

        $view === 'active'
            ? $query->orderByRaw("FIELD(priority, 'critical', 'high', 'medium', 'low')")->orderBy('due_at')
            : $query->latest('updated_at');

        return view('staff.tasks.index', [
            'role'    => 'staff',
            'view'    => $view,
            'reports' => $query->paginate(10)->withQueryString(),
        ]);
    }

    public function show(Request $request, Report $report): View
    {
        $assignment = $this->assignmentFor($request, $report);

        $report->load(['category', 'location.parent.parent', 'attachments', 'statusHistories.changer', 'comments.author']);

        $targets = array_intersect_key(
            $this->workflow->allowedTargets($report, $request->user()),
            array_flip(['in_progress', 'on_hold', 'resolved'])
        );

        return view('staff.tasks.show', [
            'role'       => 'staff',
            'report'     => $report,
            'assignment' => $assignment,
            'targets'    => $targets,
        ]);
    }

    public function acknowledge(Request $request, Report $report): RedirectResponse
    {
        $assignment = $this->assignmentFor($request, $report);

        if ($assignment->acknowledged_at) {
            return back()->with('status', 'You already acknowledged this task.');
        }

        $assignment->update(['acknowledged_at' => now()]);
        ActivityLog::record('assignment.acknowledged', $report, ['staff_id' => $request->user()->id]);

        return back()->with('status', 'Task acknowledged.');
    }

    public function updateStatus(Request $request, Report $report): RedirectResponse
    {
        $assignment = $this->assignmentFor($request, $report);

        $data = $request->validate([
            'status'  => ['required', Rule::in(['in_progress', 'on_hold', 'resolved'])],
            'comment' => ['nullable', 'string', 'max:1000', 'required_if:status,resolved'],
        ] + ReportPhotoService::rules(), ['comment.required_if' => 'Please describe the work that was done.'] + ReportPhotoService::messages());

        try {
            $this->workflow->transition($report, $data['status'], $request->user(), $data['comment'] ?? null);
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['status' => $e->getMessage()]);
        }

        $changes = [];
        if ($data['status'] === 'in_progress' && ! $assignment->acknowledged_at) {
            $changes['acknowledged_at'] = now();   // starting work counts as acknowledging
        }
        if ($data['status'] === 'resolved') {
            $changes['completed_at'] = now();
        }
        if ($changes) {
            $assignment->update($changes);
        }

        $this->photos->store(
            $report,
            $request->file('photos'),
            $request->user(),
            $data['status'] === 'resolved' ? 'completion' : 'progress'
        );

        return back()->with('status', 'Status changed to '.ReportStatusService::LABELS[$data['status']].'.');
    }

    /** A progress note, optionally with photos. */
    public function comment(Request $request, Report $report): RedirectResponse
    {
        $this->assignmentFor($request, $report);

        if (! $report->isOpen()) {
            return back()->withErrors(['body' => 'This task is finished, so notes can no longer be added.']);
        }

        $data = $request->validate([
            'body'        => ['required', 'string', 'max:2000'],
            'is_internal' => ['nullable', 'boolean'],
        ] + ReportPhotoService::rules(), ReportPhotoService::messages());

        Comment::create([
            'report_id'   => $report->id,
            'user_id'     => $request->user()->id,
            'body'        => $data['body'],
            'is_internal' => $request->boolean('is_internal'),
        ]);

        $this->photos->store($report, $request->file('photos'), $request->user(), 'progress');

        return back()->with('status', 'Update posted.');
    }

    /** Staff only ever reach reports where they hold the CURRENT assignment. Anyone else gets a 404. */
    private function assignmentFor(Request $request, Report $report): Assignment
    {
        return Assignment::where('report_id', $report->id)
            ->where('staff_id', $request->user()->id)
            ->where('is_current', true)
            ->firstOrFail();
    }
}
