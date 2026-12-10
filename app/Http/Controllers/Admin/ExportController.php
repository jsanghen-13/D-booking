<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Assignment;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    private const PERIODS = [
        'daily'   => 'Daily (today)',
        'weekly'  => 'Weekly (last 7 days)',
        'monthly' => 'Monthly (this month)',
        'annual'  => 'Annual (this year)',
        'custom'  => 'Custom range',
    ];

    public function index(Request $request): View
    {
        [$period, $from, $to] = $this->range($request);

        return view('admin.exports.index', [
            'role'    => 'admin',
            'periods' => self::PERIODS,
            'period'  => $period,
            'from'    => $from,
            'to'      => $to,
            'summary' => $this->summary($from, $to),
        ]);
    }

    /** A clean page for printing, or for "Save as PDF" in the browser's print dialog. */
    public function printable(Request $request): View
    {
        [$period, $from, $to] = $this->range($request);

        return view('admin.exports.print', [
            'periods' => self::PERIODS,
            'period'  => $period,
            'from'    => $from,
            'to'      => $to,
            'summary' => $this->summary($from, $to),
            'reports' => Report::with(['category', 'location.parent.parent', 'reporter', 'currentAssignment.staff'])
                ->whereBetween('created_at', [$from, $to])
                ->orderBy('id')
                ->limit(500)
                ->get(),
        ]);
    }

    public function csv(Request $request): StreamedResponse
    {
        [, $from, $to] = $this->range($request);

        ActivityLog::record('reports.exported', null, ['from' => $from->toDateString(), 'to' => $to->toDateString()]);

        $name = 'cirms-reports-'.$from->format('Ymd').'-'.$to->format('Ymd').'.csv';

        return response()->streamDownload(function () use ($from, $to) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // lets Excel read UTF-8 correctly

            fputcsv($out, [
                'Tracking number', 'Title', 'Category', 'Location', 'Priority', 'Status', 'Reporter',
                'Assigned to', 'Created', 'Due', 'Resolved', 'Closed', 'Overdue',
            ], ',', '"', '');

            Report::with(['category', 'location.parent.parent', 'reporter', 'currentAssignment.staff'])
                ->whereBetween('created_at', [$from, $to])
                ->chunkById(200, function ($reports) use ($out) {
                    foreach ($reports as $report) {
                        $row = [
                            $report->tracking_number,
                            $report->title,
                            $report->category->name,
                            $report->location->fullName(),
                            $report->priority,
                            $report->status,
                            // Exported files leave the system, so anonymous reporters stay anonymous here.
                            $report->is_anonymous ? 'Anonymous' : $report->reporter->name,
                            $report->currentAssignment?->staff?->name ?? '',
                            $report->created_at->format('Y-m-d H:i'),
                            $report->due_at?->format('Y-m-d H:i') ?? '',
                            $report->resolved_at?->format('Y-m-d H:i') ?? '',
                            $report->closed_at?->format('Y-m-d H:i') ?? '',
                            $report->isOverdue() ? 'Yes' : 'No',
                        ];

                        fputcsv($out, array_map(fn ($value) => self::safe($value), $row), ',', '"', '');
                    }
                });

            fclose($out);
        }, $name, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Stops spreadsheet programs from running text such as "=1+1" as a formula. */
    private static function safe(mixed $value): string
    {
        $text = (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $text) ? "'".$text : $text;
    }

    private function range(Request $request): array
    {
        $data = $request->validate([
            'period' => ['nullable', Rule::in(array_keys(self::PERIODS))],
            'from'   => ['nullable', 'date'],
            'to'     => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $period = $data['period'] ?? 'monthly';

        if ($period === 'custom' && ! empty($data['from']) && ! empty($data['to'])) {
            return [$period, Carbon::parse($data['from'])->startOfDay(), Carbon::parse($data['to'])->endOfDay()];
        }

        if ($period === 'custom') {
            $period = 'monthly'; // dates missing: fall back
        }

        [$from, $to] = match ($period) {
            'daily'  => [now()->startOfDay(), now()->endOfDay()],
            'weekly' => [now()->subDays(6)->startOfDay(), now()->endOfDay()],
            'annual' => [now()->startOfYear(), now()->endOfYear()],
            default  => [now()->startOfMonth(), now()->endOfMonth()],
        };

        return [$period, $from, $to];
    }

    private function summary(Carbon $from, Carbon $to): array
    {
        $range = fn () => Report::whereBetween('reports.created_at', [$from, $to]);

        $byStatus   = $range()->selectRaw('status, COUNT(*) AS total')->groupBy('status')->pluck('total', 'status')->all();
        $byPriority = $range()->selectRaw('priority, COUNT(*) AS total')->groupBy('priority')->pluck('total', 'priority')->all();

        $byCategory = $range()
            ->join('categories', 'categories.id', '=', 'reports.category_id')
            ->selectRaw('categories.name AS name, COUNT(*) AS total')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total')
            ->get();

        $staff = Assignment::join('users', 'users.id', '=', 'assignments.staff_id')
            ->join('reports', 'reports.id', '=', 'assignments.report_id')
            ->whereBetween('reports.created_at', [$from, $to])
            ->selectRaw('users.name AS name, COUNT(*) AS assigned, SUM(assignments.completed_at IS NOT NULL) AS completed')
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('assigned')
            ->get();

        $resolution = $range()->whereNotNull('resolved_at')
            ->selectRaw('priority, COUNT(*) AS total, AVG(TIMESTAMPDIFF(MINUTE, reports.created_at, reports.resolved_at)) AS minutes')
            ->groupBy('priority')
            ->get()
            ->keyBy('priority');

        $overall = $range()->whereNotNull('resolved_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(MINUTE, reports.created_at, reports.resolved_at)) AS minutes')
            ->value('minutes');

        $overdue = $range()->whereNotIn('status', Report::CLOSED_STATUSES)
            ->whereNotNull('due_at')->where('due_at', '<', now())->count();

        return [
            'total'      => array_sum($byStatus),
            'overdue'    => $overdue,
            'byStatus'   => $byStatus,
            'byPriority' => $byPriority,
            'byCategory' => $byCategory,
            'staff'      => $staff,
            'resolution' => $resolution,
            'overall'    => $overall,
        ];
    }
}
