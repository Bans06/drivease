@extends('layouts.app')
@section('title', 'Browse vehicles')
@section('content')
<section class="page-hero compact-hero"><div class="container"><h1>Make room for the road.</h1><p>Find a vehicle that fits your route, your crew, and your plans.</p></div></section>
<div class="container pt-3"><p class="demo-data-note"><i class="bi bi-info-circle"></i> Demo inventory and NPR rates are illustrative sample data.</p></div>
<section class="section-shell pt-4"><div class="container">
    <div class="catalog-toolbar"><span>{{ $vehicles->total() }} vehicles to explore</span><form method="GET" action="{{ route('vehicles.index') }}" class="sort-form">@foreach(request()->except('sort','page') as $key => $value)<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endforeach<label for="sort">Sort by</label><select class="form-select form-select-sm" id="sort" name="sort" onchange="this.form.submit()"><option value="popular" @selected(($filters['sort'] ?? 'popular') === 'popular')>Most popular</option><option value="price" @selected(($filters['sort'] ?? '') === 'price')>Price: low to high</option></select></form></div>
    <div class="catalog-grid">
        <aside class="filter-panel"><h2>Filter vehicles</h2><form method="GET" action="{{ route('vehicles.index') }}">
            <label class="form-label" for="filter-category">Vehicle type</label><select class="form-select mb-3" id="filter-category" name="category"><option value="">All types</option>@foreach($categories as $category)<option value="{{ $category->slug }}" @selected(($filters['category'] ?? '') === $category->slug)>{{ $category->name }}</option>@endforeach</select>
            <label class="form-label" for="min-price">Daily price (NPR)</label><div class="row g-2 mb-3"><div class="col"><input class="form-control" type="number" min="0" name="min_price" id="min-price" placeholder="Min" value="{{ $filters['min_price'] ?? '' }}"></div><div class="col"><input class="form-control" type="number" min="0" name="max_price" placeholder="Max" value="{{ $filters['max_price'] ?? '' }}"></div></div>
            <label class="form-label" for="filter-passengers">Seats at least</label><select class="form-select mb-3" id="filter-passengers" name="passengers"><option value="">Any</option>@foreach([2,4,5,7,12,20] as $count)<option value="{{ $count }}" @selected(($filters['passengers'] ?? '') == $count)>{{ $count }}+</option>@endforeach</select>
            <label class="form-label" for="filter-transmission">Transmission</label><select class="form-select mb-3" id="filter-transmission" name="transmission"><option value="">Any</option><option @selected(($filters['transmission'] ?? '') === 'Automatic')>Automatic</option><option @selected(($filters['transmission'] ?? '') === 'Manual')>Manual</option></select>
            <label class="form-label" for="filter-fuel">Fuel</label><select class="form-select mb-3" id="filter-fuel" name="fuel"><option value="">Any</option>@foreach(['Petrol','Diesel','Electric','Hybrid'] as $fuel)<option @selected(($filters['fuel'] ?? '') === $fuel)>{{ $fuel }}</option>@endforeach</select>
            @foreach(['pickup','dropoff','starts_at','ends_at','driver'] as $key)<input type="hidden" name="{{ $key }}" value="{{ $filters[$key] ?? '' }}">@endforeach
            <button class="btn btn-primary w-100" type="submit">Apply filters <i class="bi bi-arrow-right ms-1"></i></button>
            <a class="filter-reset" href="{{ route('vehicles.index') }}">Clear all filters</a>
        </form></aside>
        <div class="catalog-results">
            @if($vehicles->count())<div class="row g-4">@foreach($vehicles as $vehicle)<div class="col-md-6"><x-vehicle-card :vehicle="$vehicle" /></div>@endforeach</div><div class="mt-5">{{ $vehicles->links() }}</div>
            @else<div class="empty-state"><i class="bi bi-car-front"></i><h2>No vehicles match just yet.</h2><p>Try widening your dates or clearing one of the filters.</p><a href="{{ route('vehicles.index') }}" class="btn btn-outline-primary">Clear filters</a></div>@endif
        </div>
    </div>
</div></section>
@endsection
