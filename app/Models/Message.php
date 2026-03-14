<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = ['sender_id', 'receiver_id', 'vehicle_id', 'message', 'is_read'];

    // message belongs to sender (user)
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    // message belongs to receiver (user)
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    // message belongs to vehicle
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}
