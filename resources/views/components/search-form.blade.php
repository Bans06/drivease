@props(['categories' => collect()])
<form action="{{ route('vehicles.index') }}" method="GET" class="search-panel" aria-label="Find a vehicle">
    <div class="search-panel-heading"><div><span class="search-icon"><i class="bi bi-search"></i></span><h2>Find your ride</h2></div><span class="search-steps">01 / 04</span></div>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="search-category">Vehicle type</label>
            <select class="form-select" name="category" id="search-category"><option value="">All vehicle types</option>@foreach($categories as $category)<option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>@endforeach</select>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="search-passengers">Passengers</label>
            <select class="form-select" name="passengers" id="search-passengers"><option value="">Any group size</option>@foreach([1,2,4,5,7,12,20] as $count)<option value="{{ $count }}" @selected(request('passengers') == $count)>{{ $count }}{{ $count === 1 ? ' passenger' : '+' }}</option>@endforeach</select>
        </div>
        <div class="col-md-6"><label class="form-label" for="pickup">Pick-up location</label><div class="field-with-icon"><i class="bi bi-geo-alt"></i><input class="form-control" id="pickup" name="pickup" placeholder="City or airport" value="{{ request('pickup') }}"></div></div>
        <div class="col-md-6"><label class="form-label" for="dropoff">Drop-off location</label><div class="field-with-icon"><i class="bi bi-geo"></i><input class="form-control" id="dropoff" name="dropoff" placeholder="Same as pick-up" value="{{ request('dropoff') }}"></div></div>
        <div class="col-md-6"><label class="form-label" for="starts_at">Pick-up date & time</label><input class="form-control" type="datetime-local" id="starts_at" name="starts_at" value="{{ request('starts_at') }}" min="{{ now()->addHour()->format('Y-m-d\TH:i') }}"></div>
        <div class="col-md-6"><label class="form-label" for="ends_at">Return date & time</label><input class="form-control" type="datetime-local" id="ends_at" name="ends_at" value="{{ request('ends_at') }}"></div>
    </div>
    <div class="search-panel-footer">
        <fieldset class="drive-choice"><legend>How would you like to travel?</legend><label><input type="radio" name="driver" value="self" @checked(request('driver') === 'self')><span><i class="bi bi-steering-wheel"></i> Self-drive</span></label><label><input type="radio" name="driver" value="chauffeur" @checked(request('driver') === 'chauffeur')><span><i class="bi bi-person-badge"></i> With driver</span></label></fieldset>
        <button class="btn btn-primary btn-lg search-submit" type="submit">Search vehicles <i class="bi bi-arrow-right"></i></button>
    </div>
</form>
