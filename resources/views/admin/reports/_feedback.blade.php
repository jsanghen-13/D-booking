@php $feedback = $report->latestFeedback(); @endphp

@if ($feedback)
    <div class="card mb-3">
        <div class="card-body">
            <h3 class="h6 fw-bold">Reporter feedback</h3>
            <div aria-label="Rating: {{ $feedback->rating }} out of 5">
                @for ($i = 1; $i <= 5; $i++)
                    <i class="bi {{ $i <= $feedback->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                @endfor
            </div>
            <div class="small mt-1">Problem fixed: {{ $feedback->is_resolved ? 'Yes' : 'No' }}</div>
            @if ($feedback->comment) <div class="small mt-1">{{ $feedback->comment }}</div> @endif
            <div class="small text-muted mt-1">{{ $feedback->created_at->format('M j, Y g:i A') }}</div>

            @if ($feedback->reopen_requested)
                <div class="mt-2"><span class="badge text-bg-warning">Reopen requested</span></div>
                @if (in_array($report->status, ['resolved', 'closed'], true))
                    <div class="small mt-1">
                        To reopen: set the status to <strong>Reopened</strong>, then assign it again.
                    </div>
                @endif
            @endif
        </div>
    </div>
@endif
