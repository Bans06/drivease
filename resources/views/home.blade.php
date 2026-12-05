@extends('layouts.app')
@section('title', 'Find your next ride')

@section('content')
<!--
THESIS: Lead with a real availability search rather than a rental-company brochure.
OWN-WORLD: Light fleet-paper surfaces, deep navy ink, clear blue controls, compact vehicle facts, and photography that carries the color.
STORY: Choose a trip, compare suitable vehicles, understand the estimate, and send a reservation request.
FIRST VIEWPORT: A trip-led headline and visible “Start your search” action occupy the left; one cropped vehicle photograph anchors the right; the full-width search form follows immediately below.
FORM: Grounded candidate 5, an availability-led product finder with a sample fleet preview; search-first staging with the fleet as proof. Surface seed fe88bece.
-->
<section class="home-hero">
    <div class="container">
        <div class="hero-grid">
            <div class="hero-copy">
                <h1>Find the ride<br>that <span>takes you there.</span></h1>
                <p class="hero-description">A weekend away, a mountain road, a bigger crew. Pick your vehicle, see the price, and make the journey yours.</p>
                <a class="btn btn-primary hero-search-cta" href="#trip-search">Start your search <i class="bi bi-arrow-down-right"></i></a>
                <div class="hero-trust"><div class="avatar-stack"><span>✓</span><span>24</span><span>7d</span></div><p>Clear rental terms <span>·</span> Up-front estimates <span>·</span> Staff confirmed</p></div>
            </div>
            <div class="hero-image-wrap">
                <img class="hero-image" src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1400&q=85" alt="A sports car parked on a mountain road" fetchpriority="high">
                <div class="image-note"><span class="note-pin"><i class="bi bi-geo-alt-fill"></i></span><div><strong>Every road, your way</strong><small>Choose the pace. We’ll find the keys.</small></div></div>
                <div class="image-index"><span>ROAD READY</span><span>01 — 04</span></div>
            </div>
            <div class="hero-mark" aria-hidden="true"><span>DE</span><i class="bi bi-arrow-up-right"></i></div>
        </div>
        <div class="hero-search" id="trip-search"><x-search-form :categories="$categories" /></div>
    </div>
</section>

<section class="section-shell category-section">
    <div class="container">
        <div class="section-heading"><div><h2>Choose your kind of drive.</h2><p class="section-subtitle">A vehicle for every kind of day.</p></div><a class="text-link" href="{{ route('vehicles.index') }}">Explore all vehicles <i class="bi bi-arrow-up-right"></i></a></div>
        <div class="category-row">
            @foreach($categories as $index => $category)
                <a class="category-link" href="{{ route('vehicles.index', ['category' => $category->slug]) }}"><span class="category-number">0{{ $index + 1 }}</span><span>{{ $category->name }}</span><i class="bi bi-arrow-up-right"></i></a>
            @endforeach
        </div>
    </div>
</section>

<section class="section-shell featured-section">
    <div class="container">
        <div class="section-heading"><div><h2>Ready when you are.</h2><p class="section-subtitle">A good place to start.</p></div><span class="demo-data-note"><i class="bi bi-info-circle"></i> Sample fleet and rates</span><a class="text-link" href="{{ route('vehicles.index') }}">See the full fleet <i class="bi bi-arrow-up-right"></i></a></div>
        <div class="row g-4">@forelse($vehicles as $vehicle)<div class="col-md-6 col-lg-4"><x-vehicle-card :vehicle="$vehicle" /></div>@empty<div class="col-12"><div class="empty-state"><i class="bi bi-car-front"></i><h3>The fleet is being prepared.</h3><p>Browse all vehicles to see the latest availability.</p><a class="btn btn-outline-primary" href="{{ route('vehicles.index') }}">Browse vehicles</a></div></div>@endforelse</div>
    </div>
</section>

<section class="journey-section">
    <div class="container journey-grid">
        <div><h2>From “where to?”<br>to “we’re here.”</h2><p>Good trips start with a clear plan. Compare the details, know what the rental includes, and send a booking request in a few steps.</p><a class="btn btn-light" href="{{ route('how-it-works') }}">How it works <i class="bi bi-arrow-right ms-2"></i></a></div>
        <div class="journey-list"><div><span>01</span><section><h3>Find your fit</h3><p>Filter by vehicle type, dates, seats, and the way you want to travel.</p></section><i class="bi bi-search"></i></div><div><span>02</span><section><h3>See the full picture</h3><p>Review the rental rate, included kilometres, deposit, and driver options.</p></section><i class="bi bi-receipt"></i></div><div><span>03</span><section><h3>Plan with confidence</h3><p>Send a reservation request and get a clear confirmation from our team.</p></section><i class="bi bi-check2-circle"></i></div></div>
    </div>
</section>
@endsection
