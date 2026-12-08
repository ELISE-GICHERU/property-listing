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

@php
    $mappableProperties = $properties->filter(fn($p) => $p->latitude && $p->longitude)->map(fn($p) => [
        'title'    => $p->title,
        'price'    => 'KES ' . number_format($p->price),
        'location' => $p->location,
        'lat'      => (float) $p->latitude,
        'lng'      => (float) $p->longitude,
        'url'      => route('properties.show', $p),
    ])->values();
@endphp

@if($mappableProperties->count() > 0)
    <div style="margin-bottom: 32px;">
        <h2 style="font-size: 1.15rem; font-weight: 700; margin-bottom: 10px; color: #0f172a;">Explore Properties on Map ({{ $mappableProperties->count() }} pinned)</h2>
        <div id="all-properties-map" style="height: 320px; border-radius: 12px; border: 1px solid #cbd5e1; box-shadow: 0 1px 3px rgba(0,0,0,0.06);"></div>
    </div>

    <script>
        const listings = {!! json_encode($mappableProperties) !!};

        const allMap = L.map('all-properties-map').setView([listings[0].lat, listings[0].lng], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(allMap);

        const bounds = [];
        listings.forEach(item => {
            const marker = L.marker([item.lat, item.lng]).addTo(allMap);
            marker.bindPopup(`
                <div style="font-family:system-ui,sans-serif; min-width:150px;">
                    <strong style="display:block; margin-bottom:2px;">${item.title}</strong>
                    <span style="color:#047857; font-weight:700;">${item.price}</span><br>
                    <small style="color:#64748b;">${item.location}</small><br>
                    <a href="${item.url}" style="display:inline-block; margin-top:6px; color:#059669; font-weight:600;">View Details →</a>
                </div>
            `);
            bounds.push([item.lat, item.lng]);
        });

        if (bounds.length > 1) {
            allMap.fitBounds(bounds, { padding: [40, 40] });
        }
    </script>
@endif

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