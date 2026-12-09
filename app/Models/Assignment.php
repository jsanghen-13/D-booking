<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Assignment extends Model
{
    protected $fillable = [
        'report_id',
        'staff_id',
        'assigned_by',
        'assigned_at',
        'acknowledged_at',
        'completed_at',
        'is_current',
    ];

    protected function casts(): array
    {
        return [
            'assigned_at'     => 'datetime',
            'acknowledged_at' => 'datetime',
            'completed_at'    => 'datetime',
            'is_current'      => 'boolean',
        ];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    /** The maintenance staff member doing the work. */
    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    /** The administrator who made the assignment. */
    public function assigner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    /** Assignment::current()->get() returns only active assignments. */
    public function scopeCurrent(Builder $query): Builder
    {
        return $query->where('is_current', true);
    }
}
