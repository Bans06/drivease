<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    protected $fillable = [
        'category_id', 'location_id', 'name', 'slug', 'make', 'model', 'year',
        'description', 'daily_rate', 'deposit', 'included_km_per_day', 'extra_km_rate',
        'seats', 'transmission', 'fuel', 'self_drive', 'chauffeur_available',
        'chauffeur_daily_fee', 'owner_name', 'image_url', 'is_featured', 'status',
    ];

    protected function casts(): array
    {
        return [
            'daily_rate' => 'decimal:2',
            'deposit' => 'decimal:2',
            'extra_km_rate' => 'decimal:2',
            'chauffeur_daily_fee' => 'decimal:2',
            'self_drive' => 'boolean',
            'chauffeur_available' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(VehicleImage::class)->orderBy('sort_order');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('is_approved', true);
    }

    public function scopeAvailableDuring(Builder $query, $startsAt, $endsAt): Builder
    {
        return $query->whereDoesntHave('bookings', function (Builder $bookings) use ($startsAt, $endsAt): void {
            $bookings->whereIn('status', ['pending', 'confirmed'])
                ->where('starts_at', '<', $endsAt)
                ->where('ends_at', '>', $startsAt);
        });
    }
}
