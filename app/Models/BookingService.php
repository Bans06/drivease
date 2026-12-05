<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingService extends Model
{
    protected $fillable = ['booking_id', 'name', 'quantity', 'unit_price'];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
