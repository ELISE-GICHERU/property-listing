@extends('layouts.app')

@section('content')
<a href="{{ route('home') }}" class="details-link" style="display:inline-block; margin-bottom:16px;">← Back to Listings</a>

<div class="card" style="padding:24px;">
    @if($property->images->count() > 0)
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 12px; margin-bottom: 20px;">
            @foreach($property->images as $img)
                <img src="{{ $img->image_url }}"
                     alt="{{ $property->title }}"
                     style="width: 100%; height: 220px; object-fit: cover; border-radius: 10px; border: 1px solid #e2e8f0;">
            @endforeach
        </div>
    @else
        <div style="width: 100%; height: 220px; background: #f1f5f9; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #64748b; margin-bottom: 1px dashed #cbd5e1;">
            No photos uploaded for this listing yet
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
    
    @if(!empty($property->amenities))
        <div style="margin:18px 0;">
            <h3 style="margin-bottom:10px; color:#0f172a;">Amenities & Utilities</h3>
            <div style="display:flex; flex-wrap:wrap; gap:8px;">
                @foreach($property->amenities as $amenity)
                    <span style="background:#eff6ff; color:#1d4ed8; border:1px solid #bfdbfe; padding:5px 12px; border-radius:999px; font-size:0.85rem; font-weight:600;">
                           {{ $amenity }}
                    </span>
                @endforeach
            </div>
        </div>
    @endif


    @if($property->status === 'available')
        @if($property->type === 'airbnb')
            <div style="background:#ecfdf5; padding:20px; border-radius:10px; border:1.5px solid #10b981; margin-bottom:22px;">
                <h3 style="font-size:1.15rem; font-weight:800; color:#065f46; margin-bottom:4px;">Book This Airbnb Stay Online</h3>
                <p style="font-size:0.9rem; color:#047857; margin-bottom:14px;">Choose your check-in and check-out dates below to see your stay duration and total cost.</p>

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
                            <label>Duration of Stay</label>
                            <input type="text" id="stay_duration" value="Select check-in & check-out dates" readonly style="background:#f1f5f9; font-weight:700; color:#065f46;">
                        </div>
                        <div>
                            <label>Estimated Total Cost</label>
                            <input type="text" id="stay_total" value="KES 0" readonly style="background:#f1f5f9; font-weight:700; color:#047857;">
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

                    <button type="submit" class="btn-primary" style="width:100%;">Confirm Online Booking</button>
                </form>

                <script>
                    const ratePerNight = {{ (float) $property->price }};
                    const checkInEl = document.getElementById('check_in');
                    const checkOutEl = document.getElementById('check_out');
                    const durationEl = document.getElementById('stay_duration');
                    const totalEl = document.getElementById('stay_total');

                    function updateBookingTotal() {
                        if (!checkInEl.value || !checkOutEl.value) return;
                        const d1 = new Date(checkInEl.value);
                        const d2 = new Date(checkOutEl.value);
                        const nights = Math.round((d2 - d1) / (1000 * 60 * 60 * 24));
                        if (nights > 0) {
                            durationEl.value = nights === 1 ? '1 Night' : `${nights} Nights`;
                            totalEl.value = 'KES ' + (nights * ratePerNight).toLocaleString();
                        } else {
                            durationEl.value = 'Invalid dates';
                            totalEl.value = 'Check-out must be after check-in';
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
                 @php
                     $rawCall =$property->contact_number ?: $property->user->phone?? null;
                     $rawWa = $property->whatsapp_number ?: $property->user->whatsapp_number ?? $rawCall;

                     $cleanWa = $rawWa ? preg_replace('/[^0-9]/', '', $rawWa) : null;
                     if ($cleanWa && str_starts_with($cleanWa, '0')) {
                         $cleanWa = '254' . substr($cleanWa, 1);
                     }

                     $waText = urlencode("Hello, I saw your property " . $property->title . " in " . $property->location . " on KejaFinder.");
                @endphp

                @if($rawCall || $cleanWa)
                    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:10px;">
                        @if($rawCall)
                            <a href="tel:{{ $rawCall }}" class="btn-primary">Call Landlord ({{ $rawCall }})</a>
                        @endif
                        @if($cleanWa)
                            <a href="https://wa.me/{{ $cleanWa }}?text={{  $waText }}" target="_blank" rel="noopener noreferrer" class="btn" style="background:#16a34a; color:ffffff;">WhatsApp</a>
                        @endif
                    </div>
                @endif
            </div>

            @if($property->user->facebook || $property->user->instagram || $property->user->tiktok)
                <div style="margin-top:14px; padding-top:12px; border-top:1px solid #e2e8f0; display:flex; gap:14px; flex-wrap:wrap; font-size:0.88rem;">
                    <span style="color:#64748b; font-weight:600;">Landlord Socials:</span>

                    @if($property->user->facebook)
                        <a href="{{ $property->user->facebook }}" target="_blank" rel="noopener norefferer" style="color:#2563eb; text-decoration: none; font-weight: 500;">Facebook</a>
                    @endif

                    @if($property->user->instagram)
                        <a href="{{ $property->user->instagram }}" target="_blank" rel="noopener noreferrer" style="color:#db2777; text-decoration: none; font-weight: 500;">instagram</a>
                    @endif
                    
                    @if($property->user->tiktok)
                        <a href="{{ $property->user->tiktok }}" target="_blank" rel="noopener noreferrer" style="color:#0f172a; text-decoration: none; font-weight: 500;">TikTok</a>
                    @endif
                </div>
@endif
@endif

<div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:20px; margin-top:24px;">
    <h3 style="margi:0 0 10px; color:#0f172a;">Schedule a Viewing</h3>

    @if(session('success'))
        <div classs="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif
    <form action="{{ route('inquiries.store', $property) }}" method="POST">
        @csrf
        <div class="form-row form-group">
            <div>
                <label>Your Name</label>
                <input type="text" name="tenant_name" value="{{ old('tenant_name') }}" required>
            </div>

            <div class="form-group">
                <label>Phone Number (e.g. 0712345678)</label>
                <input type="text" name="tenant_phone" value="{{ old('tenant_phone') }}" required>
            </div>

        <div class="form-group">
            <label>Preferred Viewing Date</label>
            <input type="date" name="preferred_date" value="{{ old('preferred_date') }}">
        </div>
        <div class="form-group">
            <label>Message (Optional)</label>
            <textarea name="message" rows="3" placeholder="Any questions about water, security, or move-in dates?">{{ old('message') }}</textarea>
        </div>
        <button type="submit" class="btn-primary"> Request Viewing</button>

    </form>
</div>
</div
@endsection

