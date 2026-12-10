@extends('layouts.shell')

@section('title', 'Dashboard')
@section('subtitle', 'Overview of all campus reports.')
@section('nav', 'dashboard')

@section('content')
    @if ($pendingStaff > 0)
        <div class="alert alert-warning d-flex justify-content-between align-items-center" role="alert">
            <span><i class="bi bi-person-check me-1"></i>{{ $pendingStaff }} staff registration(s) waiting for approval.</span>
            <a href="{{ route('admin.staff-approvals.index') }}" class="btn btn-sm btn-outline-dark">Review</a>
        </div>
    @endif

    <div class="row row-cols-2 row-cols-lg-5 g-3 mb-3">
        <div class="col">@include('partials.stat-card', ['label' => 'Total reports', 'value' => $total, 'hero' => true])</div>
        <div class="col">@include('partials.stat-card', ['label' => 'Pending', 'value' => $pending])</div>
        <div class="col">@include('partials.stat-card', ['label' => 'In progress', 'value' => $inProgress])</div>
        <div class="col">@include('partials.stat-card', ['label' => 'Resolved', 'value' => $resolved])</div>
        <div class="col">@include('partials.stat-card', ['label' => 'Overdue', 'value' => $overdue, 'valueClass' => $overdue > 0 ? 'text-danger' : ''])</div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-xl-8">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h2 class="h6 fw-bold mb-0">Recent reports</h2>
                        <div>
                            <a href="{{ route('admin.reports.index') }}" class="btn btn-sm btn-outline-primary">View all</a>
                            <a href="{{ route('admin.reports.index', ['overdue' => 1]) }}" class="btn btn-sm btn-outline-danger">Overdue only</a>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <tbody>
                                @forelse ($recent as $report)
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.reports.show', $report) }}" class="fw-semibold">{{ $report->tracking_number }}</a>
                                            <div class="small">{{ $report->title }}</div>
                                        </td>
                                        <td class="small text-muted">{{ $report->category->name }}</td>
                                        <td>@include('partials.priority-badge', ['priority' => $report->priority])</td>
                                        <td>@include('partials.status-badge', ['status' => $report->status])</td>
                                        <td class="small text-muted text-nowrap">{{ $report->created_at->format('M j, g:i A') }}</td>
                                    </tr>
                                @empty
                                    <tr><td class="text-muted">No reports yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="card mb-3">
                <div class="card-body">
                    <h2 class="h6 fw-bold">Status overview</h2>
                    <ul class="list-unstyled mb-2">
                        @foreach (\App\Services\ReportStatusService::LABELS as $key => $label)
                            <li class="d-flex justify-content-between py-1">
                                @include('partials.status-badge', ['status' => $key])
                                <span class="fw-semibold">{{ $counts[$key] ?? 0 }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="small text-muted">
                        Pending: submitted, under review, reopened. In progress: assigned, in progress, on hold. Resolved includes closed.
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h2 class="h6 fw-bold">Reports by category</h2>
                    @php $max = max($byCategory->max('reports_count') ?? 0, 1); @endphp
                    @forelse ($byCategory as $category)
                        <div class="mb-2">
                            <div class="d-flex justify-content-between small">
                                <span>{{ $category->name }}</span><span class="fw-semibold">{{ $category->reports_count }}</span>
                            </div>
                            <div class="progress" style="height: 0.5rem;" role="progressbar" aria-label="{{ $category->name }}">
                                <div class="progress-bar" style="width: {{ round($category->reports_count / $max * 100) }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">No data yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection 
