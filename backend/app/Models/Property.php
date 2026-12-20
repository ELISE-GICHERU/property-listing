<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'price',
        'location',
        'latitude',
        'longitude',
        'type',
        'category',
        'furnishing',
        'bedrooms',
        'bathrooms',
        'status',
        'contact_number',
        'whatsapp_number',
        'amenities'
    
    ];
    protected $casts = [
        'amenities'  => 'array',

    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function images()
    {
        return $this->hasMany(PropertyImage::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}