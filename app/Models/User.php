<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'event_type',
        'event_date',
        'budget',
        'city',
        'message',
        'status',
        'reject_reason',
        'admin_note',
        'auto_flag',   
        'role',
        'verification_doc',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function venue()
    {
        return $this->hasOne(Venue::class, 'user_id');
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            
        ];
    }
   public function managedBookings()
{
    return $this->hasMany(
        \App\Models\Booking::class,
        'assigned_manager_id'
    );
}
}