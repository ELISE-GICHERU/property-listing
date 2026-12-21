@extends('layouts.app')

@section('content')
<hi style="margin-bottom:8px; color:#0f173a;">Saved Homes</hi>
<p style="color:#64748b; margin-bottom:24px;">Compare properties you bookmarked before scheduling a viewing.</p>

<div class="grid-cards">
    @forelse($properties as $properties as $property)

    <div class="grid-cards">
        @forelse($properties as $property)
            <div class="card">
                @if($proprty->images->count() >0)
                     <img src="{{ asset('storage/' . $property->images->first()->image_path)
                @else
                     <div style="width:100%; height:190px; background:#e2e8f0; display:flex; align-items:center; justify-content:center; color:#64748b;">No Photo</div>
                @endif

                <div class="card-body">
                    <h3 style="margin-bottom:6px;">{{ $property->title }}</h3>
                    <p  style="color:#0284c7; font-weight:700; margin-bottom:6px;">KES {{ number_format($property->price) }}</p>
                    <p  style="color:#475569; font-size:0.9rem; margin-bottom:14px;">{{ $property->location }}</p>

                    <div style="display:flex; gap:8px; align-items:center;">
                        <a href="{{ route('properties.show', $property) }}" class="btn-primary" style="flex:1; text-align:center; text-decoration:none;">View Details</a>
                        <form method="POST" action="{{ route('properties.toggSave', $property) }}">
                            @csrf
                            <button type="submit style="background:#fee2e2; color:#b91c1c; border:1px solid #fecaca; padding:8px 12px; border-radius:6px; cursor:pointer; font-weight:600;">Remove</button>
                        </form>
                    </div>
                </div> 
            </div>
        @empty
            <p style="color:#64748b;">You haven't saved any homes yet. Browse listings and click <strong>Save</strong> to bookmark properties here.</p>
        @endforelse
</div>
@endsection