<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Builder;

class Report extends Model
{
    /**
     * Only what the REPORTER supplies on the form may be mass-assigned.
     * tracking_number, reporter_id, status, due_at, resolved_at and closed_at are
     * set by the server in code, so no form field can ever overwrite them.
     */
    protected $fillable = [
        'category_id',
        'location_id',
        'title',
        'description',
        'priority',
        'is_anonymous',
    ];

    protected function casts(): array
    {
        return [
            'is_anonymous' => 'boolean',
            'due_at'       => 'datetime',
            'resolved_at'  => 'datetime',
            'closed_at'    => 'datetime',
        ];
    }

    /** Statuses that mean the work is finished. */
    public const CLOSED_STATUSES = ['resolved', 'closed', 'rejected'];

    public function isOpen(): bool
    {
        return ! in_array($this->status, self::CLOSED_STATUSES, true);
    }

    /** Open and past its SLA deadline. */
    public function isOverdue(): bool
    {
        return $this->isOpen() && $this->due_at !== null && $this->due_at->isPast();
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereNotIn('status', self::CLOSED_STATUSES);
    }

    /** Name to show for a person on this report. Anonymous reporters stay hidden from everyone except admins. */
    public function personLabel(User $person, User $viewer): string
    {
        if ($person->id === $viewer->id) {
            return 'You';
        }

        if ($this->is_anonymous && $person->id === $this->reporter_id && ! $viewer->hasRole('admin')) {
            return 'Anonymous reporter';
        }

        return $person->name;
    }

    public function latestFeedback(): ?Feedback
    {
        return $this->feedback()->latest()->first();
    }

    /** Resolved or closed, and the reporter has not yet rated this resolution. */
    public function awaitingFeedback(): bool
    {
        if (! in_array($this->status, ['resolved', 'closed'], true) || $this->resolved_at === null) {
            return false;
        }

        return ! $this->feedback()->where('created_at', '>=', $this->resolved_at)->exists();
    }
    
    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(ReportAttachment::class);
    }

    /** Every assignment ever made, including past ones. */
    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    /** The staff member currently responsible (is_current = true). */
    public function currentAssignment(): HasOne
    {
        return $this->hasOne(Assignment::class)->where('is_current', true);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(StatusHistory::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function feedback(): HasMany
    {
        return $this->hasMany(Feedback::class);
    }
}
