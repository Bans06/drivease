<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Driver;
use App\Models\Location;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $kathmandu = Location::firstOrCreate(['name' => 'Kathmandu'], ['region' => 'Bagmati']);
        $pokhara = Location::firstOrCreate(['name' => 'Pokhara'], ['region' => 'Gandaki']);
        $categories = collect([
            ['name' => 'Cars', 'slug' => 'cars', 'description' => 'Comfortable cars for daily journeys and weekend escapes.'],
            ['name' => 'SUVs', 'slug' => 'suvs', 'description' => 'More room and capability for the longer road.'],
            ['name' => 'Vans', 'slug' => 'vans', 'description' => 'Space for the whole group and the things you bring.'],
            ['name' => 'Buses', 'slug' => 'buses', 'description' => 'Group transport for events, tours, and shared trips.'],
        ])->mapWithKeys(fn (array $category) => [$category['slug'] => Category::firstOrCreate(['slug' => $category['slug']], $category)]);

        $accounts = [
            ['DriveEase Admin', 'admin@driveease.test', 'administrator'],
            ['Fleet Manager', 'manager@driveease.test', 'vehicle_manager'],
            ['Demo Driver', 'driver@driveease.test', 'driver'],
            ['Sample Customer', 'customer@driveease.test', 'customer'],
        ];
        foreach ($accounts as [$name, $email, $role]) {
            User::firstOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => Hash::make('password'), 'role' => $role, 'is_active' => true],
            );
        }

        $driverUser = User::where('email', 'driver@driveease.test')->firstOrFail();
        Driver::firstOrCreate(
            ['user_id' => $driverUser->id],
            ['license_number' => 'DEMO-LICENSE-001', 'is_available' => true, 'daily_fee' => 1800],
        );

        $vehicles = [
            ['name' => 'Summit Touring', 'slug' => 'summit-touring', 'make' => 'DriveEase', 'model' => 'Touring', 'year' => 2024, 'category_id' => $categories['cars']->id, 'location_id' => $kathmandu->id, 'description' => 'A comfortable, composed car for city errands and longer drives. Plenty of room for four passengers and their bags.', 'daily_rate' => 6200, 'deposit' => 12000, 'included_km_per_day' => 180, 'extra_km_rate' => 25, 'seats' => 5, 'transmission' => 'Automatic', 'fuel' => 'Petrol', 'self_drive' => true, 'chauffeur_available' => true, 'chauffeur_daily_fee' => 1800, 'image_url' => 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=1000&q=80', 'is_featured' => true, 'popularity_count' => 16],
            ['name' => 'Alpine Explorer', 'slug' => 'alpine-explorer', 'make' => 'DriveEase', 'model' => 'Explorer', 'year' => 2023, 'category_id' => $categories['suvs']->id, 'location_id' => $kathmandu->id, 'description' => 'A roomy SUV for winding roads, overnight bags, and a little extra space to settle in.', 'daily_rate' => 8900, 'deposit' => 18000, 'included_km_per_day' => 180, 'extra_km_rate' => 30, 'seats' => 7, 'transmission' => 'Automatic', 'fuel' => 'Diesel', 'self_drive' => true, 'chauffeur_available' => true, 'chauffeur_daily_fee' => 2000, 'image_url' => 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?auto=format&fit=crop&w=1000&q=80', 'is_featured' => true, 'popularity_count' => 23],
            ['name' => 'Cityline Compact', 'slug' => 'cityline-compact', 'make' => 'DriveEase', 'model' => 'Compact', 'year' => 2022, 'category_id' => $categories['cars']->id, 'location_id' => $pokhara->id, 'description' => 'Easy to park and simple to drive, this compact option is a practical match for everyday city travel.', 'daily_rate' => 4200, 'deposit' => 8000, 'included_km_per_day' => 150, 'extra_km_rate' => 20, 'seats' => 5, 'transmission' => 'Manual', 'fuel' => 'Petrol', 'self_drive' => true, 'chauffeur_available' => false, 'chauffeur_daily_fee' => 0, 'image_url' => 'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=1000&q=80', 'is_featured' => true, 'popularity_count' => 18],
            ['name' => 'Highland Family SUV', 'slug' => 'highland-family-suv', 'make' => 'DriveEase', 'model' => 'Family SUV', 'year' => 2024, 'category_id' => $categories['suvs']->id, 'location_id' => $pokhara->id, 'description' => 'A versatile family-sized SUV with space for a relaxed trip and the essentials that come with it.', 'daily_rate' => 9500, 'deposit' => 20000, 'included_km_per_day' => 200, 'extra_km_rate' => 30, 'seats' => 7, 'transmission' => 'Automatic', 'fuel' => 'Diesel', 'self_drive' => true, 'chauffeur_available' => true, 'chauffeur_daily_fee' => 2200, 'image_url' => 'https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=1000&q=80', 'is_featured' => false, 'popularity_count' => 11],
            ['name' => 'Gathering Van', 'slug' => 'gathering-van', 'make' => 'DriveEase', 'model' => 'Passenger Van', 'year' => 2023, 'category_id' => $categories['vans']->id, 'location_id' => $kathmandu->id, 'description' => 'A practical people mover for friends, family, and small group journeys with room for luggage.', 'daily_rate' => 11500, 'deposit' => 25000, 'included_km_per_day' => 180, 'extra_km_rate' => 35, 'seats' => 12, 'transmission' => 'Manual', 'fuel' => 'Diesel', 'self_drive' => false, 'chauffeur_available' => true, 'chauffeur_daily_fee' => 2500, 'image_url' => 'https://images.unsplash.com/photo-1570125909232-eb263c188f7e?auto=format&fit=crop&w=1000&q=80', 'is_featured' => false, 'popularity_count' => 8],
            ['name' => 'Open Road Minibus', 'slug' => 'open-road-minibus', 'make' => 'DriveEase', 'model' => 'Minibus', 'year' => 2022, 'category_id' => $categories['buses']->id, 'location_id' => $kathmandu->id, 'description' => 'Group transport for shared outings and organized trips. A professional driver is included.', 'daily_rate' => 18500, 'deposit' => 30000, 'included_km_per_day' => 160, 'extra_km_rate' => 40, 'seats' => 24, 'transmission' => 'Manual', 'fuel' => 'Diesel', 'self_drive' => false, 'chauffeur_available' => true, 'chauffeur_daily_fee' => 0, 'image_url' => 'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?auto=format&fit=crop&w=1000&q=80', 'is_featured' => false, 'popularity_count' => 6],
        ];

        foreach ($vehicles as $vehicle) {
            Vehicle::firstOrCreate(['slug' => $vehicle['slug']], $vehicle);
        }
    }
}
