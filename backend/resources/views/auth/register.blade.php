@extends('layouts.app')

@section('content')
<div class="form-box">
    <h1>Create Landlord Account</h1>
    <p class="subtitle">Register to start listing rentals and properties for sale.</p>
    <form action="{{ route('register') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Password (min 8 characters)</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" required>
        </div>
        @if($errors->any())
            <p class="error-text" style="margin-bottom:12px;">{{ $errors->first() }}</p>
        @endif
        <button type="submit" class="btn-primary" style="width:100%;">Register</button>
    </form>
</div>
@endsection