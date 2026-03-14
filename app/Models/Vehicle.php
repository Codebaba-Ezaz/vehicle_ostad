<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'user_id', 'title', 'brand', 'model', 'year',
        'price', 'mileage', 'fuel_type', 'condition', 'description', 'is_active',
    ];

    // vehicle belongs to a user (seller)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // vehicle has many images
    public function images()
    {
        return $this->hasMany(VehicleImage::class);
    }

    // get primary image
    public function primaryImage()
    {
        return $this->hasOne(VehicleImage::class)->where('is_primary', true);
    }

    // vehicle has many favorites
    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    // vehicle has many messages
    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    // check if a user favorited this vehicle
    public function isFavoritedBy($userId)
    {
        return $this->favorites()->where('user_id', $userId)->exists();
    }
}
