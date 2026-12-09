<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Feedback extends Model
{
    // "feedback" has no plural, so we name the table explicitly instead of guessing.
    protected $table = 'feedback';

    protected $fillable = [
        'report_id',
        'user_id',
        'rating',
        'is_resolved',
        'comment',
        'reopen_requested',
    ];

    protected function casts(): array
    {
        return [
            'rating'           => 'integer',
            'is_resolved'      => 'boolean',
            'reopen_requested' => 'boolean',
        ];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
