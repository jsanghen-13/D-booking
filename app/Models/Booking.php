<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'band_id', 'customer_name', 'email', 'phone', 'event_type', 'event_date',
        'venue', 'guest_count', 'message', 'offer', 'status',
    ];

    protected function casts(): array
    {
        return ['event_date' => 'date', 'guest_count' => 'integer'];
    }

    public function band(): BelongsTo
    {
        return $this->belongsTo(Band::class);
    }
}
