@extends('layouts.app')

@section('content')
<a href="{{ route('properties.mine') }}" class="details-link" style="display:inline-block; margin-bottom:16px;">← Back to My Properties</a>

<div class="form-box">
    <h1>Edit Property</h1>
    <p class="subtitle">Update your listing details, furnishing, map pin, status, or manage photos.</p>

    @if($property->images->count() > 0)
        <div class="form-group">
            <label>Current Photos (Click × to remove)</label>
            <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(110px, 1fr)); gap:10px;">
                @foreach($property->images as $img)
                    <div style="position:relative; border-radius:8px; overflow:hidden; border:1px solid #cbd5e1;">
                        <img src="{{ $img->image_url }}" alt="Property photo" style="width:100%; height:90px; object-fit:cover; display:block;">
                        <form action="{{ route('property-images.destroy', $img) }}" method="POST" style="position:absolute; top:4px; right:4px;" onsubmit="return confirm('Remove this photo?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background:#dc2626; color:#fff; border:none; border-radius:999px; width:24px; height:24px; font-weight:bold; cursor:pointer; line-height:1;">×</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <form action="{{ route('properties.update', $property) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Property Title</label>
            <input type="text" name="title" value="{{ old('title', $property->title) }}" required>
        </div>
        <div class="form-row form-group">
            <div>
                <label>Price (KES / month or / night)</label>
                <input type="number" name="price" value="{{ old('price', $property->price) }}" required>
            </div>
            <div>
                <label>Location</label>
                <input type="text" name="location" value="{{ old('location', $property->location) }}" required>
            </div>
        </div>
        <div class="form-row form-group">
            <div>
                <label>Listing Type</label>
                <select name="type">
                    <option value="rent" {{ $property->type == 'rent' ? 'selected' : '' }}>For Rent</option>
                    <option value="sale" {{ $property->type == 'sale' ? 'selected' : '' }}>For Sale</option>
                    <option value="airbnb" {{ $property->type == 'airbnb' ? 'selected' : '' }}>Airbnb / Short Stay</option>
                </select>
            </div>
            <div>
                <label>Status</label>
                <select name="status">
                    <option value="available" {{ $property->status == 'available' ? 'selected' : '' }}>Available</option>
                    <option value="occupied" {{ $property->status == 'occupied' ? 'selected' : '' }}>Occupied</option>
                    <option value="sold" {{ $property->status == 'sold' ? 'selected' : '' }}>Sold</option>
                </select>
            </div>
        </div>
        <div class="form-row form-group">
            <div>
                <label>House Size / Category</label>
                <select name="category">
                    <option value="studio" {{ $property->category == 'studio' ? 'selected' : '' }}>Studio / Bedsitter</option>
                    <option value="1-bedroom" {{ $property->category == '1-bedroom' ? 'selected' : '' }}>1-Bedroom</option>
                    <option value="2-bedroom" {{ $property->category == '2-bedroom' ? 'selected' : '' }}>2-Bedroom</option>
                    <option value="3-bedroom" {{ $property->category == '3-bedroom' ? 'selected' : '' }}>3-Bedroom</option>
                    <option value="house" {{ $property->category == 'house' ? 'selected' : '' }}>House / Villa</option>
                    <option value="land" {{ $property->category == 'land' ? 'selected' : '' }}>Land</option>
                </select>
            </div>
            <div>
                <label>Furnishing Status</label>
                <select name="furnishing">
                    <option value="unfurnished" {{ ($property->furnishing ?? 'unfurnished') == 'unfurnished' ? 'selected' : '' }}>Unfurnished</option>
                    <option value="furnished" {{ ($property->furnishing ?? '') == 'furnished' ? 'selected' : '' }}>Furnished</option>
                </select>
            </div>
        </div>
        <div class="form-row form-group">
            <div>
                <label>Bedrooms</label>
                <input type="number" name="bedrooms" value="{{ old('bedrooms', $property->bedrooms) }}" min="0">
            </div>
            <div>
                <label>Bathrooms</label>
                <input type="number" name="bathrooms" value="{{ old('bathrooms', $property->bathrooms) }}" min="0">
            </div>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="3">{{ old('description', $property->description) }}</textarea>
        </div>
        <div class="form-group">
            <label>Pin Exact Location on Map (Click to move pin)</label>
            <div id="picker-map" style="height:260px; border-radius:8px; border:1px solid #cbd5e1; margin-bottom:8px;"></div>
            <div class="form-row">
                <input type="text" id="latitude" name="latitude" value="{{ old('latitude', $property->latitude) }}" placeholder="Latitude" readonly>
                <input type="text" id="longitude" name="longitude" value="{{ old('longitude', $property->longitude) }}" placeholder="Longitude" readonly>
            </div>
        </div>
        <div class="form-group">
            <label>Property Amenities</label>
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minimax(180px, 1fr))
                 @foreach(['24/7 Water', 'Prepaid KPLC Token', '24/7 Security', 'Parking', 'Wi-Fi Ready', 'Tiled Floor'] as $amenity)
                    <label style="display:flex; align-items:center; gap:8px; font-weight:normal; cursor:pointer;">
                        <input type="checkbox" name="amenities[]" value="{{ $amenity }}" style="width:auto;"
                             {{ in_array($amenity, old('amenities', $property->amenities ?? [])) ? 'checked' : ''}}>
                            {{ $amenity }}
                        </label>
                    @endforeach
                </div>
            </div>
                
        <div class="form-group">
            <label>Add More Photos (Optional)</label>
            <input type="file" name="images[]" multiple accept="image/*">
        </div>
        <div class="form-row form-group">
        <div>
            <label>Contact Phone (e.g., +254712345678)</label>
            <input type="text" name="contact_number" value="{{ old('contact_number', $property->contact_number) }}" placeholder="=25412345678">
</div>
<div>
            <label>WhatsApp Number (e.g., 25412345678)</label>
            <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $property->whatsapp_number) }}" placeholder="254712345678">
</div>
</div>
        <button type="submit" class="btn-primary" style="width:100%;">Save Changes</button>
    </form>
</div>

<script>
    const savedLat = {{ $property->latitude ?? -0.3031 }};
    const savedLng = {{ $property->longitude ?? 36.0800 }};
    const hasCoords = {{ ($property->latitude && $property->longitude) ? 'true' : 'false' }};

    const map = L.map('picker-map').setView([savedLat, savedLng], 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker = hasCoords ? L.marker([savedLat, savedLng]).addTo(map) : null;
    map.on('click', function (e) {
        const { lat, lng } = e.latlng;
        document.getElementById('latitude').value = lat.toFixed(6);
        document.getElementById('longitude').value = lng.toFixed(6);
        if (marker) {
            marker.setLatLng([lat, lng]);
        } else {
            marker = L.marker([lat, lng]).addTo(map);
        }
    });
</script>
@endsection