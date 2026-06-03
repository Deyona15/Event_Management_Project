<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [

        'booking_id',

        'amount',

        'payment_method',

        'transaction_id',

        'status',

        'client_id',

        'verified_by_manager'

    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}