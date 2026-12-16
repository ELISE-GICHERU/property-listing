@extends('layouts.app')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:24px;">
    <div>
        <h1>My Properties</h1>
        <p class="subtitle" style="margin-bottom:0;">Manage, edit, or delete the listings you have posted.</p>
    </div>
    <a href="{{ route('properties.create') }}" class="btn-primary">+ Post New Property</a>
</div>

<div class="grid-cards">
    @forelse($properties as $property)
        <div class="card">
            @if($property->images->count() > 0)
                <img src="{{ $property->images->first()->image_url }}"
                        alt="{{ $property->title }}"
                        style="width:100%; height:220px; object-fit:cover; display:block;">
            @else
                <div class="no-photo">No Photo Uploaded</div>
            @endif

            <div class="card-body">
                <div class="card-top">
                    <span class="badge">{{ $property->type }} · {{ $property->status }}</span>
                    <span class="price">KES {{ number_format($property->price) }}</span>
                </div>
                <div class="card-title">{{ $property->title }}</div>
                <div class="card-loc">{{ $property->location }}</div>

                <div class="card-footer">
                    <a href="{{ route('properties.edit', $property) }}" class="details-link">Edit</a>
                    <form action="{{ route('properties.toggleStatus', $property) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('Patch')
                        <button type="submit" class="btn" style="background:#f1f5f9; color:#0f172a; font-size:0.85rem; padding:6px 10px;">
                            Mark as {{ ($property->status ?? 'available') === 'available' ? 'Occupied' : 'Available' }}
                    </button>
                    
                    </form>

                    <form action="{{ route('properties.destroy', $property) }}" method="POST" onsubmit="return confirm('Delete this property permanently?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <p class="subtitle">You haven't posted any properties yet. Click "+ Post New Property" above to add your first listing!</p>
    @endforelse
</div>
@endsection