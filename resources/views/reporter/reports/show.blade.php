@extends('layouts.shell')

@section('title', 'Report details')
@section('nav', 'reports')

@section('content')
    @php
        $me          = auth()->user();
        $comments    = $report->comments()->visibleToReporter()->with('author')->oldest()->get();
        $feedback    = $report->latestFeedback();
        $stageLabels = ['report' => 'Your photo', 'progress' => 'Progress photo', 'completion' => 'Completed work'];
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
                    @if ($report->is_anonymous) <span class="badge text-bg-light border ms-1">Anonymous</span> @endif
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
                            <div class="small text-muted">{{ $stageLabels[$photo->stage] ?? $photo->stage }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    @if ($report->awaitingFeedback())
        <div class="card mb-3 border-primary">
            <div class="card-body">
                <h3 class="h6 fw-bold">How did we do?</h3>
                <form method="POST" action="{{ route('reporter.reports.feedback', $report) }}">
                    @csrf

                    <div class="mb-3">
                        <div class="small mb-1">Rate the resolution</div>
                        <div class="btn-group flex-wrap" role="group" aria-label="Rating">
                            @for ($i = 1; $i <= 5; $i++)
                                <input type="radio" class="btn-check" name="rating" id="rating-{{ $i }}" value="{{ $i }}"
                                       @checked((string) old('rating') === (string) $i) required>
                                <label class="btn btn-outline-primary" for="rating-{{ $i }}">{{ $i }} <i class="bi bi-star-fill"></i></label>
                            @endfor
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="small mb-1">Is the problem fixed?</div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="is_resolved" id="fixed-yes" value="1"
                                   @checked(old('is_resolved') === '1') required>
                            <label class="form-check-label" for="fixed-yes">Yes, it is fixed</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="is_resolved" id="fixed-no" value="0"
                                   @checked(old('is_resolved') === '0')>
                            <label class="form-check-label" for="fixed-no">No, the problem is still there</label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="fb-comment" class="form-label small mb-1">Comments (optional)</label>
                        <textarea id="fb-comment" name="comment" rows="2" maxlength="1000" class="form-control">{{ old('comment') }}</textarea>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="reopen_requested" id="reopen" value="1"
                               {{ old('reopen_requested') ? 'checked' : '' }}>
                        <label class="form-check-label" for="reopen">Please reopen this report (only if the problem is not fixed)</label>
                    </div>

                    <button type="submit" class="btn btn-gradient px-4">Send feedback</button>
                </form>
            </div>
        </div>
    @elseif ($feedback)
        <div class="card mb-3">
            <div class="card-body">
                <h3 class="h6 fw-bold">Your feedback</h3>
                <div aria-label="Rating: {{ $feedback->rating }} out of 5">
                    @for ($i = 1; $i <= 5; $i++)
                        <i class="bi {{ $i <= $feedback->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                    @endfor
                </div>
                <div class="small mt-1">Problem fixed: {{ $feedback->is_resolved ? 'Yes' : 'No' }}</div>
                @if ($feedback->comment) <div class="small mt-1">{{ $feedback->comment }}</div> @endif
                @if ($feedback->reopen_requested)
                    <div class="mt-2"><span class="badge text-bg-warning">Reopen requested</span></div>
                @endif
            </div>
        </div>
    @endif

    <div class="card mb-3">
        <div class="card-body">
            <h3 class="h6 fw-bold">Comments</h3>

            @forelse ($comments as $comment)
                <div class="py-2 border-bottom">
                    <div class="small">
                        <strong>{{ $report->personLabel($comment->author, $me) }}</strong>
                        <span class="text-muted ms-1">{{ $comment->created_at->format('M j, Y g:i A') }}</span>
                    </div>
                    <div style="white-space: pre-line;">{{ $comment->body }}</div>
                </div>
            @empty
                <p class="text-muted small">No comments yet.</p>
            @endforelse

            <form method="POST" action="{{ route('reporter.reports.comments', $report) }}" class="mt-3">
                @csrf
                <label for="body" class="form-label small mb-1">Add a comment</label>
                <textarea id="body" name="body" rows="2" maxlength="2000" required class="form-control mb-2"></textarea>
                <button type="submit" class="btn btn-sm btn-outline-primary px-3">Post comment</button>
            </form>
        </div>
    </div>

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
