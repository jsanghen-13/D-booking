@php
    $labels   = \App\Services\ReportStatusService::LABELS;
    $byStatus = $summary['byStatus'];
    $fmt = function ($minutes) {
        if ($minutes === null) {
            return '—';
        }
        $minutes = (int) round($minutes);

        return intdiv($minutes, 60).' h '.($minutes % 60).' min';
    };
@endphp

<div class="row row-cols-2 row-cols-lg-4 g-3 mb-3">
    <div class="col">@include('partials.stat-card', ['label' => 'Reports in period', 'value' => $summary['total'], 'hero' => true])</div>
    <div class="col">@include('partials.stat-card', ['label' => 'Resolved (incl. closed)', 'value' => ($byStatus['resolved'] ?? 0) + ($byStatus['closed'] ?? 0)])</div>
    <div class="col">@include('partials.stat-card', ['label' => 'Overdue now', 'value' => $summary['overdue']])</div>
    <div class="col">@include('partials.stat-card', ['label' => 'Average resolution time', 'value' => $fmt($summary['overall']), 'valueClass' => 'fs-4'])</div>
</div>

<div class="row g-3">
    <div class="col-12 col-md-6 col-xl-4">
        <div class="card h-100"><div class="card-body">
            <h2 class="h6 fw-bold">By status</h2>
            <table class="table table-sm mb-0">
                @foreach ($labels as $key => $label)
                    <tr><td>{{ $label }}</td><td class="text-end fw-semibold">{{ $byStatus[$key] ?? 0 }}</td></tr>
                @endforeach
            </table>
        </div></div>
    </div>

    <div class="col-12 col-md-6 col-xl-4">
        <div class="card h-100"><div class="card-body">
            <h2 class="h6 fw-bold">By priority</h2>
            <table class="table table-sm mb-0">
                @foreach (['critical', 'high', 'medium', 'low'] as $priority)
                    <tr><td>{{ ucfirst($priority) }}</td><td class="text-end fw-semibold">{{ $summary['byPriority'][$priority] ?? 0 }}</td></tr>
                @endforeach
            </table>
        </div></div>
    </div>

    <div class="col-12 col-md-6 col-xl-4">
        <div class="card h-100"><div class="card-body">
            <h2 class="h6 fw-bold">By category</h2>
            <table class="table table-sm mb-0">
                @forelse ($summary['byCategory'] as $row)
                    <tr><td>{{ $row->name }}</td><td class="text-end fw-semibold">{{ $row->total }}</td></tr>
                @empty
                    <tr><td class="text-muted">No reports in this period.</td></tr>
                @endforelse
            </table>
        </div></div>
    </div>

    <div class="col-12 col-md-6 col-xl-6">
        <div class="card h-100"><div class="card-body">
            <h2 class="h6 fw-bold">Staff assignments</h2>
            <table class="table table-sm mb-0">
                <thead><tr><th>Staff</th><th class="text-end">Assigned</th><th class="text-end">Completed</th></tr></thead>
                @forelse ($summary['staff'] as $row)
                    <tr><td>{{ $row->name }}</td><td class="text-end">{{ $row->assigned }}</td><td class="text-end">{{ (int) $row->completed }}</td></tr>
                @empty
                    <tr><td colspan="3" class="text-muted">No assignments in this period.</td></tr>
                @endforelse
            </table>
        </div></div>
    </div>

    <div class="col-12 col-md-6 col-xl-6">
        <div class="card h-100"><div class="card-body">
            <h2 class="h6 fw-bold">Resolution time by priority</h2>
            <table class="table table-sm mb-0">
                <thead><tr><th>Priority</th><th class="text-end">Resolved</th><th class="text-end">Average</th></tr></thead>
                @foreach (['critical', 'high', 'medium', 'low'] as $priority)
                    @php $row = $summary['resolution']->get($priority); @endphp
                    <tr>
                        <td>{{ ucfirst($priority) }}</td>
                        <td class="text-end">{{ $row->total ?? 0 }}</td>
                        <td class="text-end">{{ $fmt($row->minutes ?? null) }}</td>
                    </tr>
                @endforeach
            </table>
        </div></div>
    </div>
</div>
