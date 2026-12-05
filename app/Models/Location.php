<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    protected $fillable = [
        'parent_id',
        'type',          // building, floor or room
        'name',
        'latitude',
        'longitude',
        'qr_token',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'latitude'  => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    /** A floor's parent is a building; a room's parent is a floor. */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Location::class, 'parent_id');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /** Full path for display, e.g. "Main Building > 2nd Floor > Room 204". */
    public function fullName(): string
    {
        $names = [$this->name];
        $location = $this->parent;

        while ($location) {
            array_unshift($names, $location->name);
            $location = $location->parent;
        }

        return implode(' > ', $names);
    }
}
