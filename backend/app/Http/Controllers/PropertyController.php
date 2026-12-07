<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::with(['user:id,name,email', 'images']);

        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        return response()->json($query->latest()->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'location'    => 'required|string|max:255',
            'latitude'    => 'nullable|numeric',
            'longitude'   => 'nullable|numeric',
            'type'        => 'in:rent,sale',
            'category'    => 'string|max:100',
            'bedrooms'    => 'integer|min:0',
            'bathrooms'   => 'integer|min:0',
            'status'      => 'in:available,occupied,sold',
            'images'      => 'nullable|array',
            'images.*'    => 'image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $property = $request->user()->properties()->create($validated);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('properties', 'public');
                $property->images()->create(['image_path' => $path]);
            }
        }

        return response()->json([
            'message'  => 'Property created successfully',
            'property' => $property->load('images'),
        ], 201);
    }

    public function show(Property $property)
    {
        return response()->json($property->load(['user:id,name,email', 'images']));
    }

    public function update(Request $request, Property $property)
    {
        if ($property->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'title'       => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'sometimes|required|numeric|min:0',
            'location'    => 'sometimes|required|string|max:255',
            'latitude'    => 'nullable|numeric',
            'longitude'   => 'nullable|numeric',
            'type'        => 'in:rent,sale',
            'category'    => 'string|max:100',
            'bedrooms'    => 'integer|min:0',
            'bathrooms'   => 'integer|min:0',
            'status'      => 'in:available,occupied,sold',
        ]);

        $property->update($validated);

        return response()->json([
            'message'  => 'Property updated successfully',
            'property' => $property->load('images'),
        ]);
    }

    public function destroy(Request $request, Property $property)
    {
        if ($property->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $property->delete();

        return response()->json([
            'message' => 'Property deleted successfully',
        ]);
    }
}