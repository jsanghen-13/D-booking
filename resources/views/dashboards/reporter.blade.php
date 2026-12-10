@extends('layouts.shell')

@section('title', 'Dashboard')
@section('subtitle', 'Your reports and their progress.')
@section('nav', 'dashboard')

@section('content')
    <div class="row row-cols-2 row-cols-lg-4 g-3 mb-3">
        <div class="col">@include('partials.stat-card', ['label' => 'My reports', 'value' => $submitted, 'hero' => true])</div>
        <div class="col">@include('partials.stat-card', ['label' => 'Pending', 'value' => $pending])</div>
        <div class="col">@include('partials.stat-card', ['label' => 'In progress', 'value' => $inProgress])</div>
        <div class="col">@include('partials.stat-card', ['label' => 'Resolved', 'value' => $resolved])</div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-xl-7">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h2 class="h6 fw-bold mb-0">Recent reports</h2>
                        <a href="{{ route('reporter.reports.create') }}" class="btn btn-sm btn-gradient px-3">Report an issue</a>
                    </div>

                    @forelse ($recent as $report)
                        <a href="{{ route('reporter.reports.show', $report) }}"
                           class="d-flex justify-content-between align-items-start gap-2 py-2 border-top text-decoration-none text-reset">
                            <div>
                                <div class="small text-muted">{{ $report->tracking_number }}</div>
                                <div class="fw-semibold">{{ $report->title }}</div>
                            </div>
                            @include('partials.status-badge', ['status' => $report->status])
                        </a>
                    @empty
                        <p class="text-muted mb-0">You haven't reported anything yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-5">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h2 class="h6 fw-bold mb-0">Recent notifications</h2>
                        <a href="{{ route('notifications.index') }}" class="btn btn-sm btn-outline-primary">View all</a>
                    </div>

                    @forelse ($notifications as $notification)
                        <a href="{{ route('notifications.open', $notification->id) }}"
                           class="d-block py-2 border-top text-decoration-none text-reset">
                            <div class="{{ $notification->read_at ? '' : 'fw-bold' }}">{{ $notification->data['message'] ?? 'Notification' }}</div>
                            <div class="small text-muted">{{ $notification->created_at->diffForHumans() }}</div>
                        </a>
                    @empty
                        <p class="text-muted mb-0">No notifications yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
