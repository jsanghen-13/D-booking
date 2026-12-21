<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Band extends Model
{
    protected $fillable = ['name', 'genre', 'description', 'location', 'starting_price', 'is_available'];

    protected function casts(): array
    {
        return ['starting_price' => 'decimal:2', 'is_available' => 'boolean'];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
