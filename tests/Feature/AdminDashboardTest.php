<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_groups_completed_revenue_by_month(): void
    {
        $admin = User::create([
            'name' => 'Test Admin',
            'email' => 'admin@example.test',
            'password' => 'secret',
            'role' => 'administrator',
        ]);
        $customer = User::create([
            'name' => 'Test Customer',
            'email' => 'customer@example.test',
            'password' => 'secret',
            'role' => 'customer',
        ]);
        $category = Category::create(['name' => 'Cars', 'slug' => 'cars']);
        $vehicle = Vehicle::create([
            'category_id' => $category->id,
            'name' => 'Test Car',
            'slug' => 'test-car',
            'description' => 'Vehicle used to verify monthly revenue reporting.',
            'daily_rate' => 6200,
            'deposit' => 12000,
            'seats' => 5,
            'transmission' => 'Automatic',
            'fuel' => 'Petrol',
        ]);

        Booking::create([
            'user_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'booking_number' => 'DE-COMPLETED01',
            'confirmation_code' => 'CONFIRM001',
            'starts_at' => now()->subMonths(2),
            'ends_at' => now()->subMonths(2)->addDay(),
            'pickup_location' => 'Kathmandu',
            'dropoff_location' => 'Pokhara',
            'passengers' => 2,
            'status' => 'completed',
            'rental_days' => 1,
            'vehicle_rate' => 6200,
            'deposit' => 12000,
            'total_price' => 6200,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('NPR 6,200')
            ->assertSee('DE-COMPLETED01');
    }
}
