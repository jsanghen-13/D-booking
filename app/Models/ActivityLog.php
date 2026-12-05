<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ActivityLog extends Model
{
    // This table has created_at only. Log entries are never edited.
    const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'action',
        'subject_type',
        'subject_id',
        'properties',
        'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'properties' => 'array',     // JSON column <-> PHP array
            'created_at' => 'datetime',
        ];
    }

    /** Who did it. Empty for actions done by the system itself. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** The record that was affected (a report, a user, a category...). */
    public function subject(): MorphTo
    {
        return $this->morphTo();
    }
}
