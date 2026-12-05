@props(['vehicle'])
<article class="vehicle-card">
    <a class="vehicle-card-image" href="{{ route('vehicles.show', $vehicle) }}">
        <img src="{{ $vehicle->image_url ?: 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=1000&q=80' }}" alt="{{ $vehicle->name }}" loading="lazy">
        @if ($vehicle->is_featured)<span class="vehicle-ribbon">Guest favourite</span>@endif
    </a>
    @auth
        @if (auth()->user()->role === 'customer')
            <form class="favorite-toggle" method="POST" action="{{ route('vehicles.favorite', $vehicle) }}">@csrf
                @php($isFavorite = auth()->user()->favorites()->whereKey($vehicle->id)->exists())
                <button type="submit" class="favorite-button" aria-label="{{ $isFavorite ? 'Remove '.$vehicle->name.' from saved vehicles' : 'Save '.$vehicle->name }}" title="{{ $isFavorite ? 'Remove from saved vehicles' : 'Save vehicle' }}"><i class="bi {{ $isFavorite ? 'bi-heart-fill' : 'bi-heart' }}"></i></button>
            </form>
        @endif
    @endauth
    <div class="vehicle-card-content">
        <div class="d-flex justify-content-between align-items-start gap-3">
            <div><p class="vehicle-category">{{ $vehicle->category->name }} @if($vehicle->year) · {{ $vehicle->year }} @endif</p><h3><a href="{{ route('vehicles.show', $vehicle) }}">{{ $vehicle->name }}</a></h3></div>
            <div class="vehicle-rating"><i class="bi bi-star-fill"></i> {{ $vehicle->reviews_avg_rating ? number_format($vehicle->reviews_avg_rating, 1) : 'New' }}</div>
        </div>
        <div class="vehicle-specs"><span><i class="bi bi-people"></i> {{ $vehicle->seats }} seats</span><span><i class="bi bi-gear"></i> {{ $vehicle->transmission }}</span><span><i class="bi bi-fuel-pump"></i> {{ $vehicle->fuel }}</span></div>
        <div class="vehicle-card-bottom"><div><strong>{{ number_format($vehicle->daily_rate) }} <small>NPR</small></strong><span class="per-day">per day</span></div><a class="card-arrow" href="{{ route('vehicles.show', $vehicle) }}" aria-label="View {{ $vehicle->name }}"><i class="bi bi-arrow-up-right"></i></a></div>
    </div>
</article>
