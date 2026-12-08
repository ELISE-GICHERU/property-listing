@extends('layouts.app')

@section('content')
<div style="max-width: 780px; margin: 0 auto;">
    <h1>Frequently Asked Questions</h1>
    <p class="subtitle">Everything you need to know about renting, buying, booking Airbnbs, and listing properties on KejaFinder.</p>

    <div style="display: flex; flex-direction: column; gap: 14px;">
        <details open style="background:#fff; padding:18px 20px; border-radius:10px; border:1px solid #e2e8f0;">
            <summary style="font-weight:700; font-size:1.02rem; cursor:pointer; color:#0f172a;">How do I contact a landlord or caretaker for an available house?</summary>
            <p style="margin-top:10px; color:#475569;">Open any listing marked <strong>Available</strong> and click <strong>View Details</strong>. You will see the exact map pin along with direct <strong>Call Landlord</strong>, <strong>Chat on WhatsApp</strong>, Email, and social media links.</p>
        </details>

        <details style="background:#fff; padding:18px 20px; border-radius:10px; border:1px solid #e2e8f0;">
            <summary style="font-weight:700; font-size:1.02rem; cursor:pointer; color:#0f172a;">Why is the map or phone number hidden on some properties?</summary>
            <p style="margin-top:10px; color:#475569;">To protect landlord privacy and save you wasted trips, KejaFinder only displays exact map locations and direct landlord contacts for properties currently marked as <strong>Available</strong>.</p>
        </details>

        <details style="background:#fff; padding:18px 20px; border-radius:10px; border:1px solid #e2e8f0;">
            <summary style="font-weight:700; font-size:1.02rem; cursor:pointer; color:#0f172a;">How do I book an Airbnb or short-stay apartment online?</summary>
            <p style="margin-top:10px; color:#475569;">Filter by <strong>Airbnb / Short Stay</strong> on the homepage, open an available stay, select your check-in and check-out dates, and submit your booking request. The host receives your dates and phone number immediately to confirm.</p>
        </details>

        <details style="background:#fff; padding:18px 20px; border-radius:10px; border:1px solid #e2e8f0;">
            <summary style="font-weight:700; font-size:1.02rem; cursor:pointer; color:#0f172a;">How can I list my rental, land, or Airbnb on KejaFinder?</summary>
            <p style="margin-top:10px; color:#475569;">Click <strong>Register</strong> at the top right, enter your name, email, and WhatsApp phone number, then click <strong>+ Post Property</strong> to upload photos and pin your property's location on the map.</p>
        </details>

        <details style="background:#fff; padding:18px 20px; border-radius:10px; border:1px solid #e2e8f0;">
            <summary style="font-weight:700; font-size:1.02rem; cursor:pointer; color:#0f172a;">Should I pay a deposit before viewing a house?</summary>
            <p style="margin-top:10px; color:#475569;"><strong>Never pay any viewing fee or rent deposit before physically visiting the property</strong> and verifying the landlord or authorized agent in person.</p>
        </details>
    </div>
</div>
@endsection