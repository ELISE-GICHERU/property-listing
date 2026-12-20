<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Inquiry;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\User;
use Carbon\Carbon;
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

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('furnishing')) {
            $query->where('furnishing', $request->furnishing);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        switch ($request->input('sort')) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            default:
                 $query->latest();
                 break;
        }

        $properties = $query->get();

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

    public function book(Request $request, Property $property)
    {
        abort_if($property->type !== 'airbnb' || $property->status !== 'available', 403);

        $validated = $request->validate([
            'guest_name'  => 'required|string|max:255',
            'guest_phone' => 'required|string|max:20',
            'guest_email' => 'nullable|email|max:255',
            'check_in'    => 'required|date|after_or_equal:today',
            'check_out'   => 'required|date|after:check_in',
            'guests'      => 'required|integer|min:1|max:20',
        ]);

        $nights = Carbon::parse($validated['check_in'])->diffInDays(Carbon::parse($validated['check_out']));
        $totalPrice = $nights * $property->price;

        $property->bookings()->create([
            'guest_name'  => $validated['guest_name'],
            'guest_phone' => $validated['guest_phone'],
            'guest_email' => $validated['guest_email'] ?? null,
            'check_in'    => $validated['check_in'],
            'check_out'   => $validated['check_out'],
            'guests'      => $validated['guests'],
            'total_price' => $totalPrice,
            'status'      => 'pending',
        ]);

        return back()->with('success', "Booking request sent for {$nights} night(s) (Total: KES " . number_format($totalPrice) . "). The host will contact you shortly!");
    }

    public function myBookings(Request $request)
    {
        $bookings = Booking::whereHas('property', function ($q) use ($request) {
            $q->where('user_id', $request->user()->id);
        })->with('property')->latest()->get();

        return view('bookings.mine', compact('bookings'));
    }

    public function updateBookingStatus(Request $request, Booking $booking)
    {
        abort_if($booking->property->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled',
        ]);

        $booking->update(['status' => $validated['status']]);

        return back()->with('success', 'Booking status updated to ' . $validated['status'] . '.');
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
            'type'        => 'required|in:rent,sale,airbnb',
            'category'    => 'required|string|max:100',
            'furnishing'  => 'required|in:furnished,unfurnished',
            'bedrooms'    => 'required|integer|min:0',
            'bathrooms'   => 'required|integer|min:0',
            'images'      => 'nullable|array',
            'images.*'    => 'image|mimes:jpeg,png,jpg,webp|max:4096',
            'amenities'   => 'nullable|array',
            'amenities.*' => 'string',
        ]);

        $validated['amenities'] = $request->input('amenities', []);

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
            'type'        => 'required|in:rent,sale,airbnb',
            'category'    => 'required|string|max:100',
            'furnishing'  => 'required|in:furnished,unfurnished',
            'bedrooms'    => 'required|integer|min:0',
            'bathrooms'   => 'required|integer|min:0',
            'status'      => 'required|in:available,occupied,sold',
            'images'      => 'nullable|array',
            'images.*'    => 'image|mimes:jpeg,png,jpg,webp|max:4096',
            'amenities'   => 'nullable|array',
            'amenities.*' => 'string'
        ]);

        $validated['amenities'] = $request->input('amenities', []);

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
    public function toggleStatus(Request $request, Property $property)
    {
        if ($property->user_id !== $request->user()->id) {
            abort(403);
        }
        $nextStatus = ($property->status ?? 'available') === 'available' ? 'occupied' : 'available';
        $property->update(['status' => $nextStatus]);

        return back()->with('success', 'Property marked as ' . ucfirst($nextStatus) . '.');
    }
    public function editProfile(Request $request)
    {
        return view('profile.edit', ['user' => $request->user()]);
    }
    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'phone'     => 'required|string|max:20',
            'whatsapp_number' => 'nullable|string|max:20',
            'facebook'  => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'tiktok'    => 'nullable|url|max:255',
        ]);

        $request->user()->update($validated);

        return back()->with('success', ' Contact profile updated successfully');  
    } 

    public function storeInquiry(Request $request, Property $property)
    {
        $validated = $request->validate([
            'tenant_name'    => 'required|string|max:255',
            'tenant_phone'    => 'required|string|max:20',
            'preferred_date' => 'nullable|date',
            'message'        => 'nullable|string|max:1000',
        ]);
        Inquiry::create([
            'property_id'    =>$property->id,
            'user_id'        =>$property->user_id,
            'tenant_name'    =>$validated['tenant_name'],
            'tenant_phone'   =>$validated['tenant_phone'],
            'preferred_date' =>$validated['preferred_date'] ?? null,
            'message'        =>$validated['message'] ?? null,
            'status'         =>'pending',
        ]);
        return back()->with('success','Viewing request sent! The landlord will contact you shortly.');

    }
    public function inquiries(Request $request)
    {
        $inquiries = Inquiry::with('property')
        ->where('user_id', $request->user()->id)
        ->latest()
        ->get();

        return view('inquiries.index', compact('inquiries'));

    }
    public function updateInquiryStatus(Request $request, Inquiry $inquiry)
    {
        if ($inquiry->user_id !== $request->user()->id){
            abort(403);
        }

        $next = $inquiry->status === 'pending' ? 'contacted' : 'pending';
        inquiry->update(['status' => $next]);

        return back()->with('success', 'Inquiry marked as' . ucfirst($next) . '.');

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
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users',
            'phone'     => 'required|string|max:20',
            'facebook'  => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'tiktok'    => 'nullable|url|max:255',
            'password'  => 'required|min:8|confirmed',
            'contact_number' => 'nullable|string|max:20',
            'whatsapp_number' => 'nullable|string|max:20',
        ]);

        $user = User::create([
            'name'      => $validated['name'],
            'email'     => $validated['email'],
            'phone'     => $validated['phone'],
            'facebook'  => $validated['facebook'] ?? null,
            'instagram' => $validated['instagram'] ?? null,
            'tiktok'    => $validated['tiktok'] ?? null,
            'password'  => Hash::make($validated['password']),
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