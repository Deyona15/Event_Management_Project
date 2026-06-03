<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    use HasFactory;

    // These must match your PHPMyAdmin column names exactly
    protected $fillable = [
        'venue_id',
        'offer_name',
        'discount_type',
        'discount_value',
        'start_date',
        'end_date',
        'is_active'
    ];

    // Relationship to link back to the Venue
    public function venue()
    {
        return $this->belongsTo(Venue::class);
    }
}


