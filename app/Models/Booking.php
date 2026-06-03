<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;

class Booking extends Model
{
    use HasFactory;

    // Add these columns to the fillable array
    protected $fillable = [
        'user_id',
        'event_id', // Include this if you are still using it
        'venue_id',
        'total_amount',
        'dynamic_total',
'selected_addons',
        'booking_date',
        'guest_count',
        'event_type',
        'status',
        'payment_status',
        'decor_setup_time',
    'catering_start_time',
    'dj_start_time',
    'planning_notes',
    'assigned_manager_id',
    'manager_status',
    'catering_type',
  'decoration_style',
      'music_type',
    'planning_notes',
    'dj_status',
'caterer_status',
'decorator_status',
'staff1_status',
'staff2_status',
'event_notes',
'advance_required',
'advance_paid',
'remaining_amount',
'contract_status',
'supervisor_task',
'support_staff_task',
 'event_time_slot',
 'catering_requirements',   
    'decoration_requirements', 
    'decoration_image',
     'assigned_dj',
    'assigned_caterer',
    'assigned_decorator',
    'staff1_id',
    'staff2_id',
    

    ];

    /**
     * Relationships
     */
   public function venue()
{
    return $this->belongsTo(Venue::class, 'venue_id', 'id');
}
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function manager()
{
    return $this->belongsTo(User::class, 'assigned_manager_id');
}
     public function invoice()
{
    return $this->hasOne(Invoice::class);
}
public function staff1()
{
    return $this->belongsTo(User::class, 'staff1_id');
}

public function staff2()
{
    return $this->belongsTo(User::class, 'staff2_id');
}
/**
     * Fetch the venue price after factoring in active promotions or discounts
     */
    public function getCalculatedVenuePrice()
    {
        $venue = $this->venue;
        if (!$venue) {
            return 0;
        }

        $basePrice = $venue->price ?? 0;

        $offer = DB::table('offers')
            ->where('venue_id', $this->venue_id)
            ->where('start_date', '<=', $this->booking_date)
            ->where('end_date', '>=', $this->booking_date)
            ->first();

        if ($offer) {
            return $basePrice - ($basePrice * ($offer->discount_value / 100));
        }

        return $basePrice;
    }

    /**
     * DYNAMIC FIXED: Calculates the definitive total venue cost matching the client's checkout breakdown
     * Formula: (Base - Offer Discount) + 8% Service Fee + 5% Tax/GST
     */
   public function getClientBookedVenuePrice()
    {
        // 1. Get venue price after promotional/seasonal discount (e.g., 40,500)
        $discountedPrice = $this->getCalculatedVenuePrice();

        if ($discountedPrice <= 0) {
            return 0;
        }

        // 2. Service Fee (8% of Discounted Price) (e.g., 3,240)
        $serviceFee = $discountedPrice * 0.08;

        // 3. CORRECT FIXED: Tax/GST calculated at 5% of the compounded subtotal (e.g., 43,740 * 0.05 = 2,187)
        $subtotalWithServiceFee = $discountedPrice + $serviceFee;
        $taxGst = $subtotalWithServiceFee * 0.05;

        // 4. Return total calculated cost matching the client preview screen perfectly (e.g., 45,927)
        return round($subtotalWithServiceFee + $taxGst);
    }
    public function payments()
    {
        // This tells Laravel that a Booking has many Payment records
        // It assumes the 'payments' table has a 'booking_id' column
        return $this->hasMany(Payment::class, 'booking_id');
    }


}