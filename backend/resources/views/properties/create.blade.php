@extends('layouts.app')

@section('content')
<div class="form-box">
    <h1>Post a New Property</h1>
    <p class="subtitle">Fill in the listing details and upload photos.</p>
    <form action="{{ route('properties.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label>Property Title</label>
            <input type="text" name="title" required placeholder="e.g. Spacious 2-Bedroom Apartment">
        </div>
        <div class="form-row form-group">
            <div>
                <label>Price (KES)</label>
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
                </select>
            </div>
            <div>
                <label>Category</label>
                <select name="category">
                    <option value="apartment">Apartment</option>
                    <option value="bedsitter">Bedsitter</option>
                    <option value="1-bedroom">1-Bedroom</option>
                    <option value="house">House</option>
                    <option value="land">Land</option>
                </select>
            </div>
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
            <textarea name="description" rows="3" placeholder="Describe amenities, water, security, etc."></textarea>
        </div>
        <div class="form-group">
            <label>Property Photos (Multiple allowed)</label>
            <input type="file" name="images[]" multiple accept="image/*">
        </div>
        <button type="submit" class="btn-primary" style="width:100%;">Publish Listing</button>
    </form>
</div>
@endsection