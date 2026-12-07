@extends('layouts.app')

@section('content')
<h1>Find Your Next Home</h1>
<p class="subtitle">Browse verified rentals and properties for sale across Kenya.</p>

<form method="GET" action="{{ route('home') }}" class="search-bar">
    <input type="text" name="location" value="{{ request('location') }}" placeholder="Location (e.g. Milimani, Nakuru)">
    <select name="type">
        <option value="">All Types (Rent & Sale)</option>
        <option value="rent" {{ request('type') == 'rent' ? 'selected' : '' }}>For Rent</option>
        <option value="sale" {{ request('type') == 'sale' ? 'selected' : '' }}>For Sale</option>
    </select>
    <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max Price (KES)">
    <button type="submit" class="btn-primary">Search</button>
</form>

<div class="grid-cards">
    @forelse($properties as $property)
        <div class="card">
            @if($property->images->count() > 0)
                <img src="{{ $property->images->first()->image_url }}" alt="{{ $property->title }}">
            @else
                <div class="no-photo">No Photo Uploaded</div>
            @endif

            <div class="card-body">
                <div class="card-top">
                    <span class="badge">{{ $property->type }}</span>
                    <span class="price">KES {{ number_format($property->price) }}</span>
                </div>
                <div class="card-title">{{ $property->title }}</div>
                <div class="card-loc">{{ $property->location }}</div>
                <div class="card-footer">
                    <span>{{ $property->bedrooms }} Beds · {{ $property->bathrooms }} Baths</span>
                    <a href="{{ route('properties.show', $property) }}" class="details-link">View Details →</a>
                </div>
            </div>
        </div>
    @empty
        <p class="subtitle">No properties match your search yet.</p>
    @endforelse
</div>
@endsection