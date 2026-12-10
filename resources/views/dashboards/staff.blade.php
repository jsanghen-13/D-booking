@extends('layouts.shell')

@section('title', 'Dashboard')
@section('subtitle', 'Your assigned work at a glance.')
@section('nav', 'dashboard')

@section('content')
    <div class="row row-cols-2 row-cols-lg-4 g-3 mb-3">
        <div class="col">@include('partials.stat-card', ['label' => 'Assigned to me', 'value' => $assigned, 'hero' => true])</div>
        <div class="col">@include('partials.stat-card', ['label' => 'Pending (not started)', 'value' => $pending])</div>
        <div class="col">@include('partials.stat-card', ['label' => 'In progress', 'value' => $inProgress])</div>
        <div class="col">@include('partials.stat-card', ['label' => 'Completed', 'value' => $completed])</div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h2 class="h6 fw-bold mb-0">Recent assignments</h2>
                <a href="{{ route('staff.tasks.index') }}" class="btn btn-sm btn-outline-primary">My Tasks</a>
            </div>

            @forelse ($recent as $assignment)
                <a href="{{ route('staff.tasks.show', $assignment->report) }}"
                   class="d-flex justify-content-between align-items-start gap-2 py-2 border-top text-decoration-none text-reset">
                    <div>
                        <div class="small text-muted">{{ $assignment->report->tracking_number }}</div>
                        <div class="fw-semibold">{{ $assignment->report->title }}</div>
                        <div class="small text-muted">{{ $assignment->report->location->fullName() }}</div>
                    </div>
                    <div class="text-end">
                        @include('partials.status-badge', ['status' => $assignment->report->status])
                        <div class="small text-muted">{{ $assignment->assigned_at->format('M j, g:i A') }}</div>
                    </div>
                </a>
            @empty
                <p class="text-muted mb-0">Nothing has been assigned to you yet.</p>
            @endforelse
        </div>
    </div>
@endsection
