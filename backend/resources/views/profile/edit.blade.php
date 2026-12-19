@extends('layouts.app')

@section('content')
<div style="form-card" style="max-width:650px; margin:30px auto;">
    <h2>Landlord Contact Settings</h2>

    @if(session('success'))
        <div class="alert  alert-success">{{ session('success') }}</d>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
        </div>
    @endif

    <form action="{{ route('profile.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Full Name / Agency</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="form-row form-group">
            <div>
            <label>Default Call Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}">
            </div>
            <div>
            <label>Default WhatsApp</label>
            <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $user->whatsapp_number) }}">
            </div>
        </div>
              <div class="form-group">
            <label>Facebook URL</label>
            <input type="url" name="facebook" value="{{ old('facebook', $user->facebook) }}">
          </div>

        <div class="form-group">
            <label>Instagram URL</label>
            <input type="url" name="instagram" value="{{ old('instagram', $user->instagram) }}">
          </div>
               <div class="form-group">
            <label>Tiktok URL</label>
            <input type="url" name="tiktok" value="{{ old('tiktok', $user->tiktok) }}">
          </div>    

          <button type="submit" class="btn btn-primary">Save Contact Settings</button>
    </form>
</div>
@endsection
