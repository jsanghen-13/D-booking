<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Category;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const PENDING     = ['submitted', 'under_review', 'reopened'];
    private const IN_PROGRESS = ['assigned', 'in_progress', 'on_hold'];
    private const DONE        = ['resolved', 'closed'];

    public function admin(): View
    {
        $counts = Report::selectRaw('status, COUNT(*) AS total')->groupBy('status')->pluck('total', 'status')->all();

        return view('dashboards.admin', [
            'role'         => 'admin',
            'total'        => array_sum($counts),
            'pending'      => $this->sum($counts, self::PENDING),
            'inProgress'   => $this->sum($counts, self::IN_PROGRESS),
            'resolved'     => $this->sum($counts, self::DONE),
            'overdue'      => Report::open()->whereNotNull('due_at')->where('due_at', '<', now())->count(),
            'counts'       => $counts,
            'byCategory'   => Category::withCount('reports')->orderByDesc('reports_count')->limit(6)->get(),
            'recent'       => Report::with(['category', 'location.parent.parent'])->latest()->limit(5)->get(),
            'pendingStaff' => User::role('staff')->where('registration_status', 'pending')->count(),
        ]);
    }

    public function staff(Request $request): View
    {
        $id = $request->user()->id;

        $counts = Report::whereHas('currentAssignment', fn ($q) => $q->where('staff_id', $id))
            ->selectRaw('status, COUNT(*) AS total')->groupBy('status')->pluck('total', 'status')->all();

        return view('dashboards.staff', [
            'role'       => 'staff',
            'assigned'   => array_sum($counts),
            'pending'    => $counts['assigned'] ?? 0,
            'inProgress' => ($counts['in_progress'] ?? 0) + ($counts['on_hold'] ?? 0),
            'completed'  => $this->sum($counts, self::DONE),
            'recent'     => Assignment::where('staff_id', $id)->where('is_current', true)
                ->with(['report.category', 'report.location.parent.parent'])
                ->latest('assigned_at')->limit(5)->get(),
        ]);
    }

    public function reporter(Request $request): View
    {
        $user = $request->user();

        $counts = Report::where('reporter_id', $user->id)
            ->selectRaw('status, COUNT(*) AS total')->groupBy('status')->pluck('total', 'status')->all();

        return view('dashboards.reporter', [
            'role'          => 'reporter',
            'submitted'     => array_sum($counts),
            'pending'       => $this->sum($counts, self::PENDING),
            'inProgress'    => $this->sum($counts, self::IN_PROGRESS),
            'resolved'      => $this->sum($counts, self::DONE),
            'recent'        => Report::where('reporter_id', $user->id)->with('category')->latest()->limit(5)->get(),
            'notifications' => $user->notifications()->limit(5)->get(),
        ]);
    }

    private function sum(array $counts, array $statuses): int
    {
        return (int) array_sum(array_intersect_key($counts, array_flip($statuses)));
    }
}
