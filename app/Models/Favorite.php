<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    protected $fillable = ['user_id', 'vehicle_id'];

    // favorite belongs to user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // favorite belongs to vehicle
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}
