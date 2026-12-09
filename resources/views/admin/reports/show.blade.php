@extends('layouts.shell')

@section('title', 'Report '.$report->tracking_number)
@section('nav', 'reports')

@section('content')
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
        {{-- ---------------- Left: the report ---------------- --}}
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
                            @if ($report->isOverdue())
                                <span class="badge text-bg-danger">Overdue</span>
                            @endif
                        </div>
                    </div>

                    <dl class="row small mb-3">
                        <dt class="col-4 col-md-3 text-muted">Category</dt>
                        <dd class="col-8 col-md-9">{{ $report->category->name }}</dd>

                        <dt class="col-4 col-md-3 text-muted">Location</dt>
                        <dd class="col-8 col-md-9">{{ $report->location->fullName() }}</dd>

                        <dt class="col-4 col-md-3 text-muted">Priority</dt>
                        <dd class="col-8 col-md-9">@include('partials.priority-badge', ['priority' => $report->priority])</dd>

                        <dt class="col-4 col-md-3 text-muted">Submitted</dt>
                        <dd class="col-8 col-md-9">{{ $report->created_at->format('M j, Y g:i A') }}</dd>

                        <dt class="col-4 col-md-3 text-muted">Deadline</dt>
                        <dd class="col-8 col-md-9">{{ $report->due_at ? $report->due_at->format('M j, Y g:i A') : 'Not set' }}</dd>

                        @if ($report->resolved_at)
                            <dt class="col-4 col-md-3 text-muted">Resolved</dt>
                            <dd class="col-8 col-md-9">{{ $report->resolved_at->format('M j, Y g:i A') }}</dd>
                        @endif
                        @if ($report->closed_at)
                            <dt class="col-4 col-md-3 text-muted">Closed</dt>
                            <dd class="col-8 col-md-9">{{ $report->closed_at->format('M j, Y g:i A') }}</dd>
                        @endif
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
                                    <div class="small text-muted">{{ ucfirst($photo->stage) }} photo</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <div class="card mb-3">
                <div class="card-body">
                    <h3 class="h6 fw-bold">Comments</h3>

                    @forelse ($report->comments->sortBy('created_at') as $comment)
                        <div class="py-2 border-bottom">
                            <div class="small">
                                <strong>{{ $comment->author->name }}</strong>
                                @if ($comment->is_internal)
                                    <span class="badge text-bg-warning">Internal</span>
                                @endif
                                <span class="text-muted ms-1">{{ $comment->created_at->format('M j, Y g:i A') }}</span>
                            </div>
                            <div style="white-space: pre-line;">{{ $comment->body }}</div>
                        </div>
                    @empty
                        <p class="text-muted small mb-3">No comments yet.</p>
                    @endforelse

                    <form method="POST" action="{{ route('admin.reports.comments', $report) }}" class="mt-3">
                        @csrf
                        <label for="body" class="form-label small mb-1">Add a comment</label>
                        <textarea id="body" name="body" rows="3" maxlength="2000" required class="form-control mb-2">{{ old('body') }}</textarea>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="is_internal" id="is_internal" value="1">
                            <label class="form-check-label small" for="is_internal">Internal note (hidden from the reporter)</label>
                        </div>
                        <button type="submit" class="btn btn-sm btn-gradient px-3">Post comment</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h3 class="h6 fw-bold">Status history</h3>
                    <ul class="list-unstyled mb-0">
                        @foreach ($report->statusHistories->sortByDesc('created_at') as $entry)
                            <li class="py-2 border-bottom">
                                @if ($entry->from_status)
                                    @include('partials.status-badge', ['status' => $entry->from_status])
                                    <i class="bi bi-arrow-right small"></i>
                                @endif
                                @include('partials.status-badge', ['status' => $entry->to_status])
                                <span class="small text-muted ms-1">
                                    {{ $entry->created_at->format('M j, Y g:i A') }} &middot; {{ $entry->changer->name }}
                                </span>
                                @if ($entry->comment)
                                    <div class="small mt-1">{{ $entry->comment }}</div>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        {{-- ---------------- Right: people and actions ---------------- --}}
        <div class="col-12 col-xl-4">

        @include('admin.reports._feedback', ['report' => $report])

            <div class="card mb-3">
                <div class="card-body">
                    <h3 class="h6 fw-bold">Reporter</h3>
                    <div class="fw-semibold">{{ $report->reporter->name }}</div>
                    <div class="small text-muted">{{ $report->reporter->email }}</div>
                    @if ($report->is_anonymous)
                        <div class="mt-2"><span class="badge text-bg-warning">Anonymous report</span></div>
                        <div class="small text-muted mt-1">
                            Hidden from everyone except administrators. Do not share this identity.
                        </div>
                    @endif
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <h3 class="h6 fw-bold">Change status</h3>

                    @if (empty($targets))
                        <p class="small text-muted mb-0">No further status changes are possible from here.</p>
                    @else
                        <form method="POST" action="{{ route('admin.reports.status', $report) }}">
                            @csrf
                            <select name="status" class="form-select mb-2" required aria-label="New status">
                                <option value="">Choose new status...</option>
                                @foreach ($targets as $key => $label)
                                    <option value="{{ $key }}" @selected(old('status') === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <textarea name="comment" rows="2" maxlength="1000" class="form-control mb-2"
                                      placeholder="Note (required when rejecting)">{{ old('comment') }}</textarea>
                            <button type="submit" class="btn btn-sm btn-gradient px-3">Update status</button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <h3 class="h6 fw-bold">Priority</h3>

                    @if ($report->isOpen())
                        <form method="POST" action="{{ route('admin.reports.priority', $report) }}">
                            @csrf
                            <select name="priority" class="form-select mb-2" aria-label="Priority">
                                @foreach (['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'critical' => 'Critical'] as $key => $label)
                                    <option value="{{ $key }}" @selected($report->priority === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-sm btn-outline-primary px-3">Change priority</button>
                            <div class="form-text">The deadline is recalculated from the time the report was created.</div>
                        </form>
                    @else
                        <p class="small text-muted mb-0">A finished report's priority cannot be changed.</p>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h3 class="h6 fw-bold">Assignment</h3>

                    @if ($report->currentAssignment)
                        <div class="fw-semibold">{{ $report->currentAssignment->staff->name }}</div>
                        <div class="small text-muted mb-2">
                            Assigned {{ $report->currentAssignment->assigned_at->format('M j, Y g:i A') }}
                            @if ($report->currentAssignment->acknowledged_at)
                                &middot; acknowledged {{ $report->currentAssignment->acknowledged_at->format('M j, g:i A') }}
                            @else
                                &middot; not yet acknowledged
                            @endif
                        </div>
                    @else
                        <p class="small text-muted">Not assigned yet.</p>
                    @endif

                    @if ($canAssign)
                        @if ($staff->isEmpty())
                            <div class="alert alert-warning small mb-0">There is no approved, active staff member to assign to.</div>
                        @else
                            <form method="POST" action="{{ route('admin.reports.assign', $report) }}">
                                @csrf
                                <select name="staff_id" class="form-select mb-2" required aria-label="Staff member">
                                    <option value="">{{ $report->currentAssignment ? 'Reassign to...' : 'Assign to...' }}</option>
                                    @foreach ($staff as $member)
                                        <option value="{{ $member->id }}" @selected(old('staff_id') == $member->id)>{{ $member->name }}</option>
                                    @endforeach
                                </select>
                                <input type="text" name="note" maxlength="500" class="form-control mb-2"
                                       placeholder="Note for the staff member (optional)" value="{{ old('note') }}">
                                <button type="submit" class="btn btn-sm btn-gradient px-3">Assign</button>
                            </form>
                        @endif
                    @else
                        <p class="small text-muted mb-0">This report can't be assigned in its current status.</p>
                    @endif

                    @if ($report->assignments->count() > 1)
                        <hr>
                        <div class="small fw-bold mb-1">Assignment history</div>
                        <ul class="list-unstyled small mb-0">
                            @foreach ($report->assignments->sortByDesc('assigned_at') as $assignment)
                                <li>
                                    {{ $assignment->staff->name }}
                                    <span class="text-muted">{{ $assignment->assigned_at->format('M j, g:i A') }}</span>
                                    @if ($assignment->is_current) <span class="badge text-bg-success">Current</span> @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('admin.reports.index') }}" class="btn btn-link px-0">&larr; Back to Reports</a>
    </div>
@endsection
