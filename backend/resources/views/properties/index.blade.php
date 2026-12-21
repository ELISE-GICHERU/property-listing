@extends('layouts.app')

@section('content')
<h1>Find Your Next Home</h1>
<p class="subtitle">Browse verified rentals, properties for sale, and Airbnbs across Kenya.</p>

<form method="GET" action="{{ route('home') }}" class="search-bar">
    <input type="text" name="location" value="{{ request('location') }}" placeholder="Location (e.g. Milimani, Nakuru)">
    <select name="type">
        <option value="">All Types (Rent, Sale & Airbnb)</option>
        <option value="rent" {{ request('type') == 'rent' ? 'selected' : '' }}>For Rent</option>
        <option value="sale" {{ request('type') == 'sale' ? 'selected' : '' }}>For Sale</option>
        <option value="airbnb" {{ request('type') == 'airbnb' ? 'selected' : '' }}>Airbnb / Short Stay</option>
    </select>
    <select name="category">
        <option value="">All House Sizes</option>
        <option value="studio" {{ request('category') == 'studio' ? 'selected' : '' }}>Studio / Bedsitter</option>
        <option value="1-bedroom" {{ request('category') == '1-bedroom' ? 'selected' : '' }}>1-Bedroom</option>
        <option value="2-bedroom" {{ request('category') == '2-bedroom' ? 'selected' : '' }}>2-Bedroom</option>
        <option value="3-bedroom" {{ request('category') == '3-bedroom' ? 'selected' : '' }}>3-Bedroom</option>
        <option value="house" {{ request('category') == 'house' ? 'selected' : '' }}>House / Villa</option>
    </select>
    <select name="furnishing">
        <option value="">Furnished & Unfurnished</option>
        <option value="furnished" {{ request('furnishing') == 'furnished' ? 'selected' : '' }}>Furnished</option>
        <option value="unfurnished" {{ request('furnishing') == 'unfurnished' ? 'selected' : '' }}>Unfurnished</option>
    </select>
    <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max Price (KES)">
    <select name="sort" onchange="this.form.submit()">
        <option value="newest" {{ request('sort') === 'newest' ? 'select' :'' }}>Newest First</option>
        <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : ''}}>Price:Low to High</option>
        <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price:High to Low</option>
    </select>
    <button type="submit" class="btn-primary">Search</button>
</form>
<div style="display:flex; flex-wrap:wrap; gap:8px; margin-bottom:22px;">
    <a href="{{ route('home') }}" style="padding:6px 14px; border-radius:999px; font-size:0.85rem; font-weight:600; text-decoration:none; {{ !request('location') && !request('category') && !request('type') ? 'background:#0f172a; color:#fff;' : 'background:#e2ef0; color:#334155;' }}">ALL Homes</a>
    <a href="{{ route('home', ['category' => 'studio']) }}" style="padding:6px 14px; border-radius:999px; font-size:0.85rem; font-weight:600; text-decoration:none; {{ request('category') === 'studio' ? 'background:#0f172a; color:#fff;': 'background:e2e8f0; color:#334155;' }}">Bedsitters / Studios</a>
    <a href="{{ route('home', ['category' => '1-bedroom']) }}" style="padding:6px 14px; border-radius:999px; font-size:0.85rem; font-weight:600; text-decoration:none; {{ request('category') === '1-bedroom' ? 'background:0f172a; color:#fff;' : 'background:#e2e8f0; color:#334155;' }}">1-Bedroom</a>
    <a href="{{ route('home', ['category' => '2-bedroom']) }}" style="padding:6px  14px; border-radius:99px; font-size:0.85rem; font-weight:600; text-decoration:none; {{request('category') === '2-bedroom' ? 'background:#0f172a; color:#fff;' : 'background:e2e8f0; color:#334155;' }}">2-Bedroom</a>
    <a href="{{ route('home', ['type'     => 'airbnb']) }}" style="padding:6px 14px; border-radius:999px; font-size:0.85rem; font-weight:600; text-decoration:none; {{ request('type') === 'airnb' ? 'background:#0f172a; color:#fff;' : background:#e2e8f0; color:#334155;' }}">Airbnbs</a>
    <a href="{{ route('home', ['location' => 'Shabab']) }}" style="padding:6px 14px; border-radius:999px; font-size:0.85rem; font-weight:600; text-decoration:none; {{ request('location) === 'Shabab' ? 'background:#0f172a; color:#fff;' :background:#e2e8f0; color:#334155;' }}">Shabab</a>
    <a href="{{ route('home', ['location' => 'Milimani']) }}" style="padding:6px 14px; border-radius:999px; font-size 0.85em; font-weight:600; text-decoration:none; {{ request('location') === 'Milimani' ? 'background:#0f172a; color:#fff;' : 'background:#e2e8f0; color:334155;' }}">Milimani</a>
    <a href="{{ route('home', ['location' => 'Pipeline']) }}" style="padding:6px 14px; border-radius:999px; font-size 0.85rem; font-weight:600; text-decoration:none; {{ request('location') === 'Pipeline' ? 'background:#0f172a; color:#fff;' : background:#e2e8f0; color:#334155;' }}">Pipeline</a>


<div class="grid-cards">
    @forelse($properties as $property)
        <div class="card" style="{{ $property->status === 'available' ? 'border: 1.5px solid #10b981;' : 'opacity: 0.85;' }}">
            @if($property->images->count() > 0)
                <img src="{{ $property->images->first()->image_url }}" alt="{{ $property->title }}" style="width:100%; height:220px; object-fit:cover; display:block;">

            @else
                <div class="no-photo" style="width:100%; height:220px; display:flex; align-items:center; justify-content:center;">No Photo Uploaded</div>
            @endif

            <div class="card-body">
                <div class="card-top" style="flex-wrap:wrap; gap:6px;">
                    <div style="display:flex; flex-wrap:wrap; gap:4px;">
                        <span class="badge">{{ $property->type }} · {{ $property->category }}</span>
                        @if(in_array($property->category, ['1-bedroom', '2-bedroom', '3-bedroom', 'studio', 'house']))
                            <span class="badge" style="{{ $property->furnishing === 'furnished' ? 'background:#fef3c7; color:#92400e;' : 'background:#e2e8f0; color:#334155;' }}">
                                {{ ucfirst($property->furnishing ?? 'unfurnished') }}
                            </span>
                        @endif
                        @if($property->status === 'available')
                            <span class="badge" style="background:#d1fae5; color:#065f46;">Available</span>
                        @else
                            <span class="badge" style="background:#fee2e2; color:#991b1b;">{{ $property->status }}</span>
                        @endif
                    </div>
                    <span class="price">KES {{ number_format($property->price) }}{{ $property->type === 'airbnb' ? '/night' : '' }}</span>
                </div>
                <div class="card-title">{{ $property->title }}</div>
                <div class="card-loc">{{ $property->location }}</div>
                <div class="card-footer">
                    <span>{{ $property->bedrooms }} Beds · {{ $property->bathrooms }} Baths</span>
                    <a href="{{ route('properties.show', $property) }}" class="details-link">
                        {{ $property->type === 'airbnb' && $property->status === 'available' ? 'Book Stay →' : 'View Details →' }}
                    </a>

                    @auth
                        <form method="POST" action="{{ route('properties.toggleSave', $property) }}" style="display:inline;">
                            @csrf
                            <button type="submit" style="{{ route('properties.toggleSave', $property) }}" style="display:inline;">
                                {{ auth()->user()->savedProperties->contains($property->id) ? '* Saved' : '*Save' }}
                            </button>
                        </form>
                        @endauth
                </div>
            </div>
        </div>
    @empty
        <p class="subtitle">No properties match your search yet.</p>
    @endforelse
</div>
@endsection