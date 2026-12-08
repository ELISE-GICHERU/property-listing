<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'property_id',
        'guest_name',
        'guest_phone',
        'guest_email',
        'check_in',
        'check_out',
        'guests',
        'total_price',
        'status',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}