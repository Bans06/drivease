<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Vehicle;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VehicleAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_overlapping_active_booking_hides_vehicle_but_adjacent_and_cancelled_dates_do_not(): void
    {
        $customer = User::create(['name' => 'Test Customer', 'email' => 'customer@example.test', 'password' => 'secret', 'role' => 'customer']);
        $category = Category::create(['name' => 'Cars', 'slug' => 'cars']);
        $vehicle = Vehicle::create([
            'category_id' => $category->id,
            'name' => 'Test Car',
            'slug' => 'test-car',
            'description' => 'Vehicle used to verify reservation boundaries.',
            'daily_rate' => 5000,
            'deposit' => 10000,
            'seats' => 5,
            'transmission' => 'Automatic',
            'fuel' => 'Petrol',
            'image_url' => 'https://example.test/car.jpg',
        ]);
        Booking::create([
            'user_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'booking_number' => 'DE-TEST0001',
            'confirmation_code' => 'CONFIRM001',
            'starts_at' => '2030-07-10 10:00:00',
            'ends_at' => '2030-07-12 10:00:00',
            'pickup_location' => 'Kathmandu',
            'dropoff_location' => 'Pokhara',
            'passengers' => 2,
            'status' => 'confirmed',
            'rental_days' => 2,
            'vehicle_rate' => 10000,
            'deposit' => 10000,
            'total_price' => 10000,
        ]);

        $this->assertSame(
            [$vehicle->id],
            Vehicle::availableDuring('2030-07-12 10:00:00', '2030-07-13 10:00:00')->pluck('id')->all(),
        );
        $this->assertFalse(
            Vehicle::availableDuring('2030-07-11 12:00:00', '2030-07-12 12:00:00')->whereKey($vehicle)->exists(),
        );

        Booking::query()->update(['status' => 'cancelled']);
        $this->assertSame(
            [$vehicle->id],
            Vehicle::availableDuring('2030-07-11 12:00:00', '2030-07-12 12:00:00')->pluck('id')->all(),
        );
    }
}
