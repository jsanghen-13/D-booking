<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CIRMS report {{ $from->format('Y-m-d') }} to {{ $to->format('Y-m-d') }}</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-white">
    <div class="container py-3">
        <div class="d-print-none mb-3">
            <button type="button" class="btn btn-gradient px-3" onclick="window.print()">Print / Save as PDF</button>
            <a href="{{ route('admin.exports.index') }}" class="btn btn-link">Back</a>
        </div>

        <h1 class="h4 fw-bold mb-0">Campus Issue Reporter and Management System</h1>
        <p class="text-muted">
            {{ $periods[$period] ?? 'Report' }}: {{ $from->format('M j, Y') }} to {{ $to->format('M j, Y') }}
            &middot; generated {{ now()->format('M j, Y g:i A') }}
        </p>

        @include('admin.exports._summary', ['summary' => $summary])

        <h2 class="h6 fw-bold mt-4">Reports ({{ $reports->count() }}{{ $reports->count() === 500 ? ', first 500 shown' : '' }})</h2>
        <div class="table-responsive">
            <table class="table table-sm table-bordered small">
                <thead>
                    <tr><th>Tracking no.</th><th>Title</th><th>Category</th><th>Location</th><th>Priority</th><th>Status</th><th>Reporter</th><th>Assigned to</th><th>Created</th></tr>
                </thead>
                <tbody>
                    @foreach ($reports as $report)
                        <tr>
                            <td class="text-nowrap">{{ $report->tracking_number }}</td>
                            <td>{{ $report->title }}</td>
                            <td>{{ $report->category->name }}</td>
                            <td>{{ $report->location->fullName() }}</td>
                            <td>{{ ucfirst($report->priority) }}</td>
                            <td>{{ \App\Services\ReportStatusService::LABELS[$report->status] ?? $report->status }}</td>
                            <td>{{ $report->is_anonymous ? 'Anonymous' : $report->reporter->name }}</td>
                            <td>{{ $report->currentAssignment?->staff?->name ?? '' }}</td>
                            <td class="text-nowrap">{{ $report->created_at->format('M j, Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
