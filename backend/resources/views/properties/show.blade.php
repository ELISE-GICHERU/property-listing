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
        <div>
            <span class="badge">{{ $property->type === 'airbnb' ? 'Airbnb / Short Stay' : $property->type }} · {{ $property->category }}</span>
            <span class="badge" style="{{ $property->furnishing === 'furnished' ? 'background:#fef3c7; color:#92400e; margin-left:4px;' : 'background:#e2e8f0; color:#334155; margin-left:4px;' }}">
                {{ ucfirst($property->furnishing ?? 'unfurnished') }}
            </span>
        </div>
        <span class="price" style="font-size:1.4rem;">KES {{ number_format($property->price) }}{{ $property->type === 'airbnb' ? ' / night' : '' }}</span>
    </div>

    <h1 style="margin-top:8px;">{{ $property->title }}</h1>
    <p class="card-loc">{{ $property->location }}</p>

    <div class="card-footer" style="margin:16px 0; padding:12px 0; border-bottom:1px solid #f1f5f9;">
        <span><strong>{{ $property->bedrooms }}</strong> Bedrooms · <strong>{{ $property->bathrooms }}</strong> Bathrooms</span>
        <span>Status: <strong style="text-transform:capitalize;">{{ $property->status }}</strong></span>
    </div>

    <p style="margin-bottom:20px; color:#334155;">{{ $property->description ?? 'No description provided.' }}</p>

    @if($property->status === 'available')
        @if($property->type === 'airbnb')
            <div style="background:#ecfdf5; padding:20px; border-radius:10px; border:1.5px solid #10b981; margin-bottom:22px;">
                <h3 style="font-size:1.15rem; font-weight:800; color:#065f46; margin-bottom:4px;">Book This Airbnb Stay Online</h3>
                <p style="font-size:0.9rem; color:#047857; margin-bottom:14px;">Select your check-in and check-out dates to reserve instantly.</p>

                @if($errors->any())
                    <p class="error-text" style="margin-bottom:12px;">{{ $errors->first() }}</p>
                @endif

                <form action="{{ route('properties.book', $property) }}" method="POST">
                    @csrf
                    <div class="form-row form-group">
                        <div>
                            <label>Check-In Date</label>
                            <input type="date" id="check_in" name="check_in" min="{{ date('Y-m-d') }}" required>
                        </div>
                        <div>
                            <label>Check-Out Date</label>
                            <input type="date" id="check_out" name="check_out" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                        </div>
                    </div>
                    <div class="form-row form-group">
                        <div>
                            <label>Your Full Name</label>
                            <input type="text" name="guest_name" required placeholder="e.g. Jane Wanjiku">
                        </div>
                        <div>
                            <label>Phone / WhatsApp Number</label>
                            <input type="text" name="guest_phone" required placeholder="0712345678">
                        </div>
                    </div>
                    <div class="form-row form-group">
                        <div>
                            <label>Email (Optional)</label>
                            <input type="email" name="guest_email" placeholder="jane@example.com">
                        </div>
                        <div>
                            <label>Number of Guests</label>
                            <input type="number" name="guests" value="1" min="1" max="20" required>
                        </div>
                    </div>

                    <div id="booking-summary" style="background:#ffffff; padding:12px 14px; border-radius:8px; border:1px solid #a7f3d0; margin-bottom:14px; font-size:0.92rem; color:#065f46; display:none;"></div>

                    <button type="submit" class="btn-primary" style="width:100%;">Confirm Online Booking</button>
                </form>

                <script>
                    const ratePerNight = {{ (float) $property->price }};
                    const checkInEl = document.getElementById('check_in');
                    const checkOutEl = document.getElementById('check_out');
                    const summaryEl = document.getElementById('booking-summary');

                    function updateBookingTotal() {
                        if (!checkInEl.value || !checkOutEl.value) return;
                        const d1 = new Date(checkInEl.value);
                        const d2 = new Date(checkOutEl.value);
                        const nights = Math.round((d2 - d1) / (1000 * 60 * 60 * 24));
                        if (nights > 0) {
                            const total = (nights * ratePerNight).toLocaleString();
                            summaryEl.style.display = 'block';
                            summaryEl.innerHTML = `<strong>${nights} night(s)</strong> × KES ${ratePerNight.toLocaleString()} = <strong>KES ${total}</strong>`;
                        } else {
                            summaryEl.style.display = 'block';
                            summaryEl.innerHTML = `<span style="color:#dc2626;">Check-out date must be after check-in date.</span>`;
                        }
                    }

                    checkInEl.addEventListener('change', updateBookingTotal);
                    checkOutEl.addEventListener('change', updateBookingTotal);
                </script>
            </div>
        @endif

        @if($property->latitude && $property->longitude)
            <div style="margin-bottom:20px;">
                <h3 style="font-size:1rem; font-weight:700; margin-bottom:8px;">Property Location (Available)</h3>
                <div id="property-map" style="height:280px; border-radius:8px; border:1.5px solid #10b981;"></div>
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

        <div style="background:#f8fafc; padding:18px; border-radius:8px; border:1.5px solid #10b981;">
            <div style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:12px;">
                <div>
                    <span class="badge" style="background:#d1fae5; color:#065f46; margin-bottom:6px; display:inline-block;">Available — Direct Landlord / Host Contact</span><br>
                    <strong>Listed by:</strong> {{ $property->user->name }}<br>
                    <span style="color:#64748b; font-size:0.9rem;">Email: {{ $property->user->email }}</span>
                    @if($property->user->phone)
                        <br><span style="color:#334155; font-size:0.9rem;">Phone: <strong>{{ $property->user->phone }}</strong></span>
                    @endif
                </div>

                @if($property->user->whatsapp_number)
                    <div style="display:flex; gap:10px; flex-wrap:wrap;">
                        <a href="tel:{{ $property->user->phone }}" class="btn-link" style="padding:9px 14px; border:1px solid #cbd5e1; border-radius:8px; background:#fff;">Call Landlord</a>
                        <a href="https://wa.me{{ $property->user->whatsapp_number }}?text={{ urlencode('Hi ' . $property->user->name . ', I am interested in your available property "' . $property->title . '" on KejaFinder.') }}" target="_blank" class="btn-primary" style="background:#16a34a;">Chat on WhatsApp</a>
                    </div>
                @endif
            </div>

            @if($property->user->facebook || $property->user->instagram || $property->user->tiktok)
                <div style="margin-top:14px; padding-top:12px; border-top:1px solid #e2e8f0; display:flex; gap:14px; flex-wrap:wrap; font-size:0.88rem;">
                    <span style="color:#64748b; font-weight:600;">Landlord Socials:</span>
                    @if($property->user->facebook)
                        <a href="{{ $property->user->facebook }}" target="_blank" class="details-link">Facebook</a>
                    @endif
                    @if($property->user->instagram)
                        <a href="{{ $property->user->instagram }}" target="_blank" class="details-link">Instagram</a>
                    @endif
                    @if($property->user->tiktok)
                        <a href="{{ $property->user->tiktok }}" target="_blank" class="details-link">TikTok</a>
                    @endif
                </div>
            @endif
        </div>
    @else
        <div style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:14px 16px; border-radius:8px; font-size:0.92rem;">
            This property is currently marked as <strong>{{ $property->status }}</strong>. Location map and direct landlord contact details are only shown for available houses.
        </div>
    @endif
</div>
@endsection