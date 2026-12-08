<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class WebPropertyController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::with(['user', 'images']);

        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $properties = $query->latest()->get();

        return view('properties.index', compact('properties'));
    }

    public function myProperties(Request $request)
    {
        $properties = $request->user()->properties()->with('images')->latest()->get();
        return view('properties.mine', compact('properties'));
    }

    public function show(Property $property)
    {
        $property->load(['user', 'images']);
        return view('properties.show', compact('property'));
    }

    public function create()
    {
        return view('properties.create');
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
            'type'        => 'required|in:rent,sale',
            'category'    => 'required|string|max:100',
            'bedrooms'    => 'required|integer|min:0',
            'bathrooms'   => 'required|integer|min:0',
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

        return redirect()->route('properties.mine')->with('success', 'Property listed successfully!');
    }

    public function edit(Request $request, Property $property)
    {
        abort_if($property->user_id !== $request->user()->id, 403);
        $property->load('images');
        return view('properties.edit', compact('property'));
    }

    public function update(Request $request, Property $property)
    {
        abort_if($property->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'location'    => 'required|string|max:255',
            'latitude'    => 'nullable|numeric',
            'longitude'   => 'nullable|numeric',
            'type'        => 'required|in:rent,sale',
            'category'    => 'required|string|max:100',
            'bedrooms'    => 'required|integer|min:0',
            'bathrooms'   => 'required|integer|min:0',
            'status'      => 'required|in:available,occupied,sold',
            'images'      => 'nullable|array',
            'images.*'    => 'image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $property->update($validated);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('properties', 'public');
                $property->images()->create(['image_path' => $path]);
            }
        }

        return redirect()->route('properties.mine')->with('success', 'Property updated successfully!');
    }

    public function destroy(Request $request, Property $property)
    {
        abort_if($property->user_id !== $request->user()->id, 403);
        $property->delete();

        return redirect()->route('properties.mine')->with('success', 'Property deleted.');
    }

    public function destroyImage(Request $request, PropertyImage $image)
    {
        abort_if($image->property->user_id !== $request->user()->id, 403);

        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return back()->with('success', 'Photo removed.');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('properties.mine');
        }

        return back()->withErrors(['email' => 'Invalid email or password.']);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);

        return redirect()->route('properties.mine');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}