@extends('layouts.shell')

@section('title', 'My Reports')
@section('subtitle', 'Everything you have reported, and where it stands.')
@section('nav', 'reports')

@section('content')
    @if (session('status'))
        <div class="alert alert-success" role="alert">{{ session('status') }}</div>
    @endif

    @forelse ($reports as $report)
        <a href="{{ route('reporter.reports.show', $report) }}" class="card text-decoration-none text-reset mb-2">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div class="min-w-0">
                        <div class="small text-muted">{{ $report->tracking_number }}</div>
                        <div class="fw-bold">{{ $report->title }}</div>
                    </div>
                    @include('partials.status-badge', ['status' => $report->status])
                </div>
                <div class="small text-muted mt-2">
                    {{ $report->category->name }} &middot; {{ $report->location->fullName() }}
                    &middot; {{ $report->created_at->format('M j, Y g:i A') }}
                </div>
            </div>
        </a>
    @empty
        <div class="card">
            <div class="card-body text-center py-5">
                <p class="text-muted mb-3">You haven't submitted any reports yet.</p>
                <a href="{{ route('reporter.reports.create') }}" class="btn btn-gradient px-4">Report an issue</a>
            </div>
        </div>
    @endforelse

    <div class="mt-3">{{ $reports->links('pagination::bootstrap-5') }}</div>
@endsection
