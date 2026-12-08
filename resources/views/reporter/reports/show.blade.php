@extends('layouts.shell')

@section('title', 'Report details')
@section('nav', 'reports')

@section('content')
    @if (session('status'))
        <div class="alert alert-success" role="alert">{{ session('status') }}</div>
    @endif

    <div class="card mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                <div>
                    <div class="small text-muted">{{ $report->tracking_number }}</div>
                    <h2 class="h5 fw-bold mb-0">{{ $report->title }}</h2>
                </div>
                @include('partials.status-badge', ['status' => $report->status])
            </div>

            <dl class="row small mb-3">
                <dt class="col-4 col-md-3 text-muted">Category</dt>
                <dd class="col-8 col-md-9">{{ $report->category->name }}</dd>

                <dt class="col-4 col-md-3 text-muted">Location</dt>
                <dd class="col-8 col-md-9">{{ $report->location->fullName() }}</dd>

                <dt class="col-4 col-md-3 text-muted">Priority</dt>
                <dd class="col-8 col-md-9">@include('partials.priority-badge', ['priority' => $report->priority])</dd>

                <dt class="col-4 col-md-3 text-muted">Submitted</dt>
                <dd class="col-8 col-md-9">
                    {{ $report->created_at->format('M j, Y g:i A') }}
                    @if ($report->is_anonymous)
                        <span class="badge text-bg-light border ms-1">Anonymous</span>
                    @endif
                </dd>
            </dl>

            <h3 class="h6 fw-bold">Description</h3>
            <p class="mb-0" style="white-space: pre-line;">{{ $report->description }}</p>
        </div>
    </div>

    @if ($report->attachments->isNotEmpty())
        <div class="card mb-3">
            <div class="card-body">
                <h3 class="h6 fw-bold">Photos</h3>
                <div class="row g-2">
                    @foreach ($report->attachments as $photo)
                        <div class="col-6 col-md-3">
                            <a href="{{ asset('storage/'.$photo->file_path) }}" target="_blank" rel="noopener">
                                <img src="{{ asset('storage/'.$photo->file_path) }}" alt="{{ $photo->original_name }}"
                                     class="img-fluid rounded border w-100" style="aspect-ratio: 1 / 1; object-fit: cover;">
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <h3 class="h6 fw-bold">Status history</h3>
            <ul class="list-unstyled mb-0">
                @foreach ($report->statusHistories->sortByDesc('created_at') as $entry)
                    <li class="py-2 border-bottom">
                        @include('partials.status-badge', ['status' => $entry->to_status])
                        <span class="small text-muted ms-1">{{ $entry->created_at->format('M j, Y g:i A') }}</span>
                        @if ($entry->comment)
                            <div class="small mt-1">{{ $entry->comment }}</div>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('reporter.reports.index') }}" class="btn btn-link px-0">&larr; Back to My Reports</a>
    </div>
@endsection
