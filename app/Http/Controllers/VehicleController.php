<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'category' => ['nullable', 'string'],
            'pickup' => ['nullable', 'string', 'max:120'],
            'dropoff' => ['nullable', 'string', 'max:120'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'passengers' => ['nullable', 'integer', 'min:1', 'max:99'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0', 'gte:min_price'],
            'transmission' => ['nullable', 'in:Automatic,Manual'],
            'fuel' => ['nullable', 'in:Petrol,Diesel,Electric,Hybrid'],
            'driver' => ['nullable', 'in:self,chauffeur'],
            'sort' => ['nullable', 'in:price,popular'],
        ]);

        $vehicles = Vehicle::query()
            ->where('status', 'available')
            ->with(['category', 'location'])
            ->withAvg('reviews', 'rating')
            ->withCount(['bookings as completed_bookings_count' => fn (Builder $query) => $query->where('status', 'completed')])
            ->when($filters['category'] ?? null, fn (Builder $query, string $category) => $query->whereHas('category', fn (Builder $categories) => $categories->where('slug', $category)))
            ->when($filters['pickup'] ?? null, fn (Builder $query, string $pickup) => $query->whereHas('location', fn (Builder $locations) => $locations->where('name', 'like', '%'.$pickup.'%')))
            ->when($filters['passengers'] ?? null, fn (Builder $query, int $passengers) => $query->where('seats', '>=', $passengers))
            ->when($filters['min_price'] ?? null, fn (Builder $query, float $price) => $query->where('daily_rate', '>=', $price))
            ->when($filters['max_price'] ?? null, fn (Builder $query, float $price) => $query->where('daily_rate', '<=', $price))
            ->when($filters['transmission'] ?? null, fn (Builder $query, string $type) => $query->where('transmission', $type))
            ->when($filters['fuel'] ?? null, fn (Builder $query, string $fuel) => $query->where('fuel', $fuel))
            ->when(($filters['driver'] ?? null) === 'self', fn (Builder $query) => $query->where('self_drive', true))
            ->when(($filters['driver'] ?? null) === 'chauffeur', fn (Builder $query) => $query->where('chauffeur_available', true))
            ->when(isset($filters['starts_at'], $filters['ends_at']), fn (Builder $query) => $query->availableDuring($filters['starts_at'], $filters['ends_at']))
            ->when(($filters['sort'] ?? 'popular') === 'price', fn (Builder $query) => $query->orderBy('daily_rate'), fn (Builder $query) => $query->orderByDesc('popularity_count'))
            ->paginate(9)
            ->withQueryString();

        return view('vehicles.index', [
            'vehicles' => $vehicles,
            'categories' => Category::query()->orderBy('name')->get(),
            'filters' => $filters,
        ]);
    }

    public function show(Vehicle $vehicle): View
    {
        abort_unless($vehicle->status === 'available', 404);

        $vehicle->load(['category', 'location', 'images', 'reviews.user']);
        $recommendations = Vehicle::query()
            ->where('status', 'available')
            ->where('category_id', $vehicle->category_id)
            ->whereKeyNot($vehicle->id)
            ->with(['category', 'location'])
            ->limit(3)
            ->get();

        return view('vehicles.show', compact('vehicle', 'recommendations'));
    }
}
