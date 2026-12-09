@extends('layouts.shell')

@section('title', $view === 'active' ? 'My Tasks' : 'Completed Tasks')
@section('subtitle', $view === 'active' ? 'Reports assigned to you, most urgent first.' : 'Reports you have finished.')
@section('nav', $view === 'active' ? 'tasks' : 'completed')

@section('content')
    @if (session('status'))
        <div class="alert alert-success" role="alert">{{ session('status') }}</div>
    @endif

    @forelse ($reports as $report)
        <a href="{{ route('staff.tasks.show', $report) }}" class="card text-decoration-none text-reset mb-2">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <div class="small text-muted">{{ $report->tracking_number }}</div>
                        <div class="fw-bold">{{ $report->title }}</div>
                    </div>
                    <div class="text-end">
                        @include('partials.priority-badge', ['priority' => $report->priority])
                        @include('partials.status-badge', ['status' => $report->status])
                    </div>
                </div>
                <div class="small text-muted mt-2">
                    {{ $report->category->name }} &middot; {{ $report->location->fullName() }}
                </div>
                @if ($view === 'active')
                    <div class="small mt-1">
                        @if ($report->due_at) Due {{ $report->due_at->format('M j, g:i A') }} @endif
                        @if ($report->isOverdue()) <span class="badge text-bg-danger">Overdue</span> @endif
                        @unless ($report->currentAssignment?->acknowledged_at)
                            <span class="badge text-bg-warning">Not acknowledged</span>
                        @endunless
                    </div>
                @endif
            </div>
        </a>
    @empty
        <div class="card">
            <div class="card-body text-center text-muted py-5">
                {{ $view === 'active' ? 'No tasks are assigned to you right now.' : 'No completed tasks yet.' }}
            </div>
        </div>
    @endforelse

    <div class="mt-3">{{ $reports->links('pagination::bootstrap-5') }}</div>
@endsection
