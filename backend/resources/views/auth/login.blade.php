@extends('layouts.app')

@section('content')
<div class="form-box">
    <h1>Landlord Login</h1>
    <p class="subtitle">Sign in to post and manage your properties.</p>
    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        @error('email') <p class="error-text" style="margin-bottom:12px;">{{ $message }}</p> @enderror
        <button type="submit" class="btn-primary" style="width:100%;">Login</button>
    </form>
</div>
@endsection