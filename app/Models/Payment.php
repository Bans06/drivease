<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'booking_id', 'recorded_by', 'amount', 'method', 'status', 'reference',
        'paid_at', 'notes', 'pidx', 'gateway_payment_url', 'gateway_status',
    ];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'paid_at' => 'datetime'];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
