@extends('layouts.app')

@section('content')
<a href="{{ route('home') }}" class="details-link" style="display:inline-block; margin-bottom:16px;">← Back to Listings</a>

<div class="card" style="padding:24px;">
    @if($property->images->count() > 0)
        <div class="grid-cards" style="margin-bottom:20px;">
            @foreach($property->images as $img)
                <img src="{{ $img->image_url }}" alt="{{ $property->title }}" style="border-radius:8px;">
            @endforeach
        </div>
    @endif

    <div class="card-top">
        <span class="badge">{{ $property->type }} · {{ $property->category }}</span>
        <span class="price" style="font-size:1.4rem;">KES {{ number_format($property->price) }}</span>
    </div>

    <h1 style="margin-top:8px;">{{ $property->title }}</h1>
    <p class="card-loc">{{ $property->location }}</p>

    <div class="card-footer" style="margin:16px 0; padding:12px 0; border-bottom:1px solid #f1f5f9;">
        <span><strong>{{ $property->bedrooms }}</strong> Bedrooms · <strong>{{ $property->bathrooms }}</strong> Bathrooms</span>
        <span>Status: <strong style="text-transform:capitalize;">{{ $property->status }}</strong></span>
    </div>

    <p style="margin-bottom:20px; color:#334155;">{{ $property->description ?? 'No description provided.' }}</p>

    @if($property->latitude && $property->longitude)
        <div style="margin-bottom:20px;">
            <h3 style="font-size:1rem; font-weight:700; margin-bottom:8px;">Property Location</h3>
            <div id="property-map" style="height:280px; border-radius:8px; border:1px solid #cbd5e1;"></div>
        </div>
        <script>
            const propMap = L.map('property-map').setView([{{ $property->latitude }}, {{ $property->longitude }}], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(propMap);
            L.marker([{{ $property->latitude }}, {{ $property->longitude }}])
                .addTo(propMap)
                .bindPopup("{{ addslashes($property->title) }}")
                .openPopup();
        </script>
    @endif

    <div style="background:#f8fafc; padding:16px; border-radius:8px; border:1px solid #e2e8f0;">
        <strong>Listed by:</strong> {{ $property->user->name }}<br>
        <span style="color:#64748b; font-size:0.9rem;">Contact: {{ $property->user->email }}</span>
    </div>
</div>
@endsection