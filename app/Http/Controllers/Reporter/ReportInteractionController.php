<?php

namespace App\Http\Controllers\Reporter;

use App\Services\NotificationService;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Comment;
use App\Models\Feedback;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReportInteractionController extends Controller
{
    public function comment(Request $request, Report $report): RedirectResponse
    {
        abort_unless($report->reporter_id === $request->user()->id, 404);

        $data = $request->validate(['body' => ['required', 'string', 'max:2000']]);

        Comment::create([
            'report_id'   => $report->id,
            'user_id'     => $request->user()->id,
            'body'        => $data['body'],
            'is_internal' => false,   // reporters can never write internal notes
        ]);

        return back()->with('status', 'Comment added.');
    }

    public function feedback(Request $request, Report $report): RedirectResponse
    {
        abort_unless($report->reporter_id === $request->user()->id, 404);

        if (! $report->awaitingFeedback()) {
            return back()->withErrors(['rating' => 'Feedback is not available for this report right now.']);
        }

        $data = $request->validate([
            'rating'           => ['required', 'integer', 'between:1,5'],
            'is_resolved'      => ['required', 'boolean'],
            'comment'          => ['nullable', 'string', 'max:1000'],
            'reopen_requested' => ['nullable', 'boolean'],
        ], [
            'rating.required'      => 'Please choose a star rating.',
            'is_resolved.required' => 'Please tell us whether the problem is fixed.',
        ]);

        $reopen = $request->boolean('reopen_requested');

        if ($reopen && (bool) $data['is_resolved']) {
            return back()->withInput()->withErrors([
                'reopen_requested' => 'You can only request reopening if the problem is not fixed.',
            ]);
        }

        $feedback = Feedback::create([
            'report_id'        => $report->id,
            'user_id'          => $request->user()->id,
            'rating'           => $data['rating'],
            'is_resolved'      => (bool) $data['is_resolved'],
            'comment'          => $data['comment'] ?? null,
            'reopen_requested' => $reopen,
        ]);

        ActivityLog::record('feedback.created', $feedback, [
            'report_id' => $report->id, 'rating' => $feedback->rating, 'reopen_requested' => $reopen,
        ]);

        if ($reopen) {
            app(NotificationService::class)->toAdmins("Reopen requested for {$report->tracking_number}.", $report);
        }

        return back()->with('status', $reopen
            ? 'Thank you. Your reopen request was sent to the administrator.'
            : 'Thank you for your feedback.');
    }
}
