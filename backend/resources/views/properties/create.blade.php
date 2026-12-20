@extends('layouts.app')

@section('content')
<div class="form-box">
    <h1>Post a New Property</h1>
    <p class="subtitle">Fill in the listing details, drop a pin on the map, and upload photos.</p>
    <form action="{{ route('properties.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label>Property Title</label>
            <input type="text" name="title" required placeholder="e.g. Furnished 2-Bedroom Apartment in Milimani">
        </div>
        <div class="form-row form-group">
            <div>
                <label>Price (KES / month or / night)</label>
                <input type="number" name="price" required placeholder="25000">
            </div>
            <div>
                <label>Location</label>
                <input type="text" name="location" required placeholder="Milimani, Nakuru">
            </div>
        </div>
        <div class="form-row form-group">
            <div>
                <label>Listing Type</label>
                <select name="type">
                    <option value="rent">For Rent</option>
                    <option value="sale">For Sale</option>
                    <option value="airbnb">Airbnb / Short Stay</option>
                </select>
            </div>
            <div>
                <label>House Size / Category</label>
                <select name="category">
                    <option value="studio">Studio / Bedsitter</option>
                    <option value="1-bedroom">1-Bedroom</option>
                    <option value="2-bedroom">2-Bedroom</option>
                    <option value="3-bedroom">3-Bedroom</option>
                    <option value="house">House / Villa</option>
                    <option value="land">Land</option>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label>Furnishing Status (For 1-Bedroom, 2-Bedroom, 3-Bedroom, etc.)</label>
            <select name="furnishing">
                <option value="unfurnished">Unfurnished</option>
                <option value="furnished">Furnished</option>
            </select>
        </div>
        <div class="form-row form-group">
            <div>
                <label>Bedrooms</label>
                <input type="number" name="bedrooms" value="1" min="0">
            </div>
            <div>
                <label>Bathrooms</label>
                <input type="number" name="bathrooms" value="1" min="0">
            </div>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="3" placeholder="Describe amenities, Wi-Fi, water, security, etc."></textarea>
        </div>
        <div class="form-group">
            <label>Pin Exact Location on Map (Click to drop pin)</label>
            <div id="picker-map" style="height:260px; border-radius:8px; border:1px solid #cbd5e1; margin-bottom:8px;"></div>
            <div class="form-row">
                <input type="text" id="latitude" name="latitude" placeholder="Latitude (e.g. -0.3031)">
                <input type="text" id="longitude" name="longitude" placeholder="Longitude (e.g. 36.0800)">
            </div>
        </div>
        <div class="form-group">
            <label>Property Amenities</label>
            <div style="display:grid; grid-template-columns:repeat(autofit, minmax(180px, 1fr)); gap:8px; margin-top:6px;">
                @foreach(['24/7 Water', 'Prepaid KPLC Token', '24/7 Security', 'Parking', 'Wi-Fi Ready', 'Titled Floor'] as $amenity)
                    <label style="display:flex; align-items:center; gap:8px; font-weight:normal; cursor:pointer;">
                        <input type="checkbox" name="amenities[]" value="{{ $amenity }}" style="width:auto;"
                             {{ in_array($amenity, old('amenities', [])) ? 'checked' : '' }}>
                            {{ $amenity }}
                        </label>
                    @endforeach
                </div>
            </div>

        <div class="form-group">
            <label>Property Photos (Multiple allowed)</label>
            <input type="file" name="images[]" multiple accept="image/*">
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Contact Phone (e.g., +254712445678)</label>
            <input type="text" name="contact_number" value="{{ old('contact_number', auth()->user()->phone) }}" placeholder="+254712445678">
            </div> 
            <div class="form-group">
                <label>WhatsApp Number (e.g., 254712445678)</label>
                <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', auth()->user()->phone) }}" placeholder="254712445678">       
            </div>
        </div>
        <button type="submit" class="btn-primary" style="width:100%;">Publish Listing</button>
        
    </form>
</div>

<script>
    const defaultLat = -0.3031, defaultLng = 36.0800;
    const map = L.map('picker-map').setView([defaultLat, defaultLng], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker;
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
    function syncMapFromInputs() {
        const lat = parseFloat(document.getElementById('latitude').value);
        const lng = parseFloat(document.getElementById('longitude').value);
        if (!isNaN(lat) && !isNaN(lng)) {
            if (marker) {
                marker.setLatLng([lat, lng]);
            } else {
                marker = L.marker([lat, lng]).addTo(map);
            }
            map.setView([lat, lng], 15);
        }

    }
    document.getElementById('latitude').addEventListener('change', syncMapFromInputs);
    document.getElementById('longitude').addEventListener('change', syncMapFromInput);

</script>
@endsection