@extends('layouts.app')

@section('content')
<div style="max-width:900px; margin:30px auto;">
    <h2>Tenant Viewing Requests</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @forelse($inquiries as $inquiry)
        <div class="form-card" style="margin-bottom:16px;">
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <strong>{{ $inquiry->property->title ?? 'Property' }}</strong>
                    <span style="padding:3px 10px; border-radius:999px; font-size:0.8rem; font-weight:600; background:{{ $inquiry->status === 'pending' ? '#fef3c7' : '#dcfce7' }}; color:{{ $inquiry->status === 'pending' ? '#92400e' : '#166534' }};">
                        {{ ucfirst($inquiry->status) }}
                    </span>
                </div>

                <p style="margin:8px 0 4px;"><strong>Preferred Date:</strong> {{ $inquiry->preferred_date }}</p>
                @if($inquiry->preferred_date)
                    <p style="margin:4px 0;"><strong>Preferred Date:</strong> {{ $inquiry->preferred_date }}</p>
                    @endif

                    <form action="{{ route('inquiries.status', $inquiry) }}" method="POST" style="margin-top:10px;">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn" style="background:#f1f5f9; color:#0f17a;">
                            Mark as {{ $inquiry->status === 'pending' ? 'Contacted' : 'Pending' }}
                        </button>
                    </form>
                </div>
                @empty
                    <p style="color:#64748b;">No viewing requests received yet.</p>
                @endforelse
            </div>
            @endsection
