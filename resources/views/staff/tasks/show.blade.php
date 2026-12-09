@extends('layouts.shell')

@section('title', $report->tracking_number)
@section('nav', 'tasks')

@section('content')
    @php
        $me = auth()->user();
        $stageLabels = ['report' => 'Reported photo', 'progress' => 'Progress photo', 'completion' => 'Completed work'];
    @endphp

    @if (session('status'))
        <div class="alert alert-success" role="alert">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="row g-3">
        <div class="col-12 col-xl-8">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div>
                            <div class="small text-muted">{{ $report->tracking_number }}</div>
                            <h2 class="h5 fw-bold mb-0">{{ $report->title }}</h2>
                        </div>
                        <div class="text-end">
                            @include('partials.status-badge', ['status' => $report->status])
                            @if ($report->isOverdue()) <span class="badge text-bg-danger">Overdue</span> @endif
                        </div>
                    </div>

                    <dl class="row small mb-3">
                        <dt class="col-4 col-md-3 text-muted">Category</dt>
                        <dd class="col-8 col-md-9">{{ $report->category->name }}</dd>
                        <dt class="col-4 col-md-3 text-muted">Location</dt>
                        <dd class="col-8 col-md-9">{{ $report->location->fullName() }}</dd>
                        <dt class="col-4 col-md-3 text-muted">Priority</dt>
                        <dd class="col-8 col-md-9">@include('partials.priority-badge', ['priority' => $report->priority])</dd>
                        <dt class="col-4 col-md-3 text-muted">Deadline</dt>
                        <dd class="col-8 col-md-9">{{ $report->due_at ? $report->due_at->format('M j, Y g:i A') : 'Not set' }}</dd>
                        <dt class="col-4 col-md-3 text-muted">Assigned</dt>
                        <dd class="col-8 col-md-9">{{ $assignment->assigned_at->format('M j, Y g:i A') }}</dd>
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
                                    <div class="small text-muted">{{ $stageLabels[$photo->stage] ?? $photo->stage }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <div class="card mb-3">
                <div class="card-body">
                    <h3 class="h6 fw-bold">Notes</h3>
                    @forelse ($report->comments->sortBy('created_at') as $comment)
                        <div class="py-2 border-bottom">
                            <div class="small">
                                <strong>{{ $report->personLabel($comment->author, $me) }}</strong>
                                @if ($comment->is_internal) <span class="badge text-bg-warning">Internal</span> @endif
                                <span class="text-muted ms-1">{{ $comment->created_at->format('M j, Y g:i A') }}</span>
                            </div>
                            <div style="white-space: pre-line;">{{ $comment->body }}</div>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">No notes yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h3 class="h6 fw-bold">Status history</h3>
                    <ul class="list-unstyled mb-0">
                        @foreach ($report->statusHistories->sortByDesc('created_at') as $entry)
                            <li class="py-2 border-bottom">
                                @include('partials.status-badge', ['status' => $entry->to_status])
                                <span class="small text-muted ms-1">
                                    {{ $entry->created_at->format('M j, Y g:i A') }} &middot; {{ $report->personLabel($entry->changer, $me) }}
                                </span>
                                @if ($entry->comment) <div class="small mt-1">{{ $entry->comment }}</div> @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="card mb-3">
                <div class="card-body">
                    <h3 class="h6 fw-bold">Your task</h3>
                    @if ($assignment->acknowledged_at)
                        <p class="small mb-0"><i class="bi bi-check-circle text-success"></i>
                            Acknowledged {{ $assignment->acknowledged_at->format('M j, g:i A') }}</p>
                    @else
                        <form method="POST" action="{{ route('staff.tasks.acknowledge', $report) }}">
                            @csrf
                            <p class="small text-muted">Let the administrator know you have seen this task.</p>
                            <button type="submit" class="btn btn-sm btn-gradient px-3">Acknowledge task</button>
                        </form>
                    @endif
                </div>
            </div>

            @if (! empty($targets))
                <div class="card mb-3">
                    <div class="card-body">
                        <h3 class="h6 fw-bold">Update status</h3>
                        <form method="POST" action="{{ route('staff.tasks.status', $report) }}" enctype="multipart/form-data">
                            @csrf
                            <select name="status" class="form-select mb-2" required aria-label="New status">
                                <option value="">Choose...</option>
                                @foreach ($targets as $key => $label)
                                    <option value="{{ $key }}" @selected(old('status') === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <textarea name="comment" rows="3" maxlength="1000" class="form-control mb-2"
                                      placeholder="Note (required when resolving)">{{ old('comment') }}</textarea>
                            <input type="file" name="photos[]" accept="image/*" multiple class="form-control mb-1" aria-label="Photos">
                            <div class="form-text mb-2">Optional photos: up to 5, JPG, PNG or WebP, 5 MB each.</div>
                            <button type="submit" class="btn btn-sm btn-gradient px-3">Update status</button>
                        </form>
                    </div>
                </div>
            @endif

            @if ($report->isOpen())
                <div class="card">
                    <div class="card-body">
                        <h3 class="h6 fw-bold">Add a progress note</h3>
                        <form method="POST" action="{{ route('staff.tasks.comments', $report) }}" enctype="multipart/form-data">
                            @csrf
                            <textarea name="body" rows="3" maxlength="2000" required class="form-control mb-2"
                                      placeholder="What is happening?">{{ old('body') }}</textarea>
                            <input type="file" name="photos[]" accept="image/*" multiple class="form-control mb-2" aria-label="Photos">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="is_internal" id="is_internal" value="1">
                                <label class="form-check-label small" for="is_internal">Internal (visible to admin and staff only)</label>
                            </div>
                            <button type="submit" class="btn btn-sm btn-outline-primary px-3">Post note</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('staff.tasks.index') }}" class="btn btn-link px-0">&larr; Back to My Tasks</a>
    </div>
@endsection
