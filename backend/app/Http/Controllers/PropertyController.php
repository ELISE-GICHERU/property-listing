<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    // GET /api/properties (list all + optional filters)
    public function index(Request $request)
    {
        $query = Property::query();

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

    // POST /api/properties (create a new listing)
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
        ]);

        $property = Property::create($validated);

        return response()->json([
            'message'  => 'Property created successfully',
            'property' => $property,
        ], 201);
    }

    // GET /api/properties/{id} (view single property)
    public function show(Property $property)
    {
        return response()->json($property);
    }

    // PUT/PATCH /api/properties/{id} (update property)
    public function update(Request $request, Property $property)
    {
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
            'property' => $property,
        ]);
    }
    // DELETE /api/properties/{id} (delete property)
    public function destroy(Property $property)
    {
        $property->delete();

        return response()->json([
            'message' => 'Property deleted successfully',
        ]);
    }
}