<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SlaConfiguration extends Model
{
    protected $fillable = [
        'priority',
        'target_hours',
    ];

    protected function casts(): array
    {
        return [
            'target_hours' => 'integer',
        ];
    }
}
