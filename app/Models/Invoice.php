<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'booking_id', 
        'amount', 
        'status', 
        'due_date'
    ];

    /**
     * Get the booking that the invoice belongs to.
     */
    public function booking()
{
    return $this->belongsTo(\App\Models\Booking::class, 'booking_id');
}
}