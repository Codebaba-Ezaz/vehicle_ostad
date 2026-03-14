<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'address',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // one user has many vehicles
    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }

    // one user has many favorites
    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    // messages sent by user
    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    // messages received by user
    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }
}
