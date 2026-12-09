@extends('layouts.shell')

@section('title', 'Reports')
@section('subtitle', 'Review, assign and track every report.')
@section('nav', 'reports')

@section('content')
    @if (session('status'))
        <div class="alert alert-success" role="alert">{{ session('status') }}</div>
    @endif

    <form method="GET" action="{{ route('admin.reports.index') }}" class="card mb-3">
        <div class="card-body">
            <div class="row g-2 align-items-end">
                <div class="col-12 col-lg-3">
                    <label for="q" class="form-label small mb-1">Search</label>
                    <input id="q" type="search" name="q" maxlength="100" placeholder="Tracking number or title"
                           class="form-control" value="{{ $filters['q'] ?? '' }}">
                </div>
                <div class="col-6 col-lg-2">
                    <label for="status" class="form-label small mb-1">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">All</option>
                        <option value="open" @selected(($filters['status'] ?? '') === 'open')>Open (not finished)</option>
                        @foreach ($statusLabels as $key => $label)
                            <option value="{{ $key }}" @selected(($filters['status'] ?? '') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label for="priority" class="form-label small mb-1">Priority</label>
                    <select id="priority" name="priority" class="form-select">
                        <option value="">All</option>
                        @foreach (['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'critical' => 'Critical'] as $key => $label)
                            <option value="{{ $key }}" @selected(($filters['priority'] ?? '') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-lg-3">
                    <label for="category_id" class="form-label small mb-1">Category</label>
                    <select id="category_id" name="category_id" class="form-select">
                        <option value="">All</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) ($filters['category_id'] ?? '') === (string) $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-lg-2">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="overdue" id="overdue" value="1"
                               {{ ! empty($filters['overdue']) ? 'checked' : '' }}>
                        <label class="form-check-label" for="overdue">Overdue only</label>
                    </div>
                    <button type="submit" class="btn btn-gradient btn-sm px-3">Filter</button>
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-link btn-sm">Reset</a>
                </div>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Report</th>
                        <th>Issue</th>
                        <th>Location</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Assigned to</th>
                        <th>Due</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reports as $report)
                        <tr>
                            <td class="text-nowrap">
                                <a href="{{ route('admin.reports.show', $report) }}" class="fw-semibold">{{ $report->tracking_number }}</a>
                                <div class="small text-muted">{{ $report->created_at->format('M j, Y g:i A') }}</div>
                            </td>
                            <td style="min-width: 14rem;">
                                <div class="fw-semibold">{{ $report->title }}</div>
                                <div class="small text-muted">{{ $report->category->name }}</div>
                            </td>
                            <td class="small">{{ $report->location->fullName() }}</td>
                            <td>@include('partials.priority-badge', ['priority' => $report->priority])</td>
                            <td>@include('partials.status-badge', ['status' => $report->status])</td>
                            <td class="small">{{ $report->currentAssignment?->staff?->name ?? 'Unassigned' }}</td>
                            <td class="small text-nowrap">
                                @if ($report->due_at)
                                    {{ $report->due_at->format('M j, g:i A') }}
                                    @if ($report->isOverdue())
                                        <div><span class="badge text-bg-danger">Overdue</span></div>
                                    @endif
                                @else
                                    &mdash;
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-muted">No reports match these filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $reports->links('pagination::bootstrap-5') }}</div>
@endsection
