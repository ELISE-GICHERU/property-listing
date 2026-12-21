<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'facebook',
        'instagram',
        'tiktok',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function properties()
    {
        return $this->hasMany(Property::class);
    }

    public function getWhatsappNumberAttribute()
    {
        if (!$this->phone) {
            return null;
        }
        $digits = preg_replace('/\D/', '', $this->phone);
        if (str_starts_with($digits, '0')) {
            return '254' . substr($digits, 1);
        }
        return $digits;
    }

    public function savedProperties()
    {
       return $this->belongsToMany(Property::class)->withTimestamps();
    }
}