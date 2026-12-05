<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    protected $fillable = [
        'user_id', 'vehicle_id', 'driver_id', 'booking_number', 'confirmation_code',
        'starts_at', 'ends_at', 'pickup_location', 'dropoff_location', 'passengers',
        'with_driver', 'status', 'rental_days', 'vehicle_rate', 'driver_fee',
        'deposit', 'total_price', 'payment_status', 'cancellation_reason',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'with_driver' => 'boolean',
            'vehicle_rate' => 'decimal:2',
            'driver_fee' => 'decimal:2',
            'deposit' => 'decimal:2',
            'total_price' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(BookingService::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }
}
