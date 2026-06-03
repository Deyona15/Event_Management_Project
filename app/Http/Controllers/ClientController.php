<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venue;
use App\Models\Booking;
use App\Models\Vendor;
use App\Models\CateringMenu;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash; 

class ClientController extends Controller
{
    /**
     * ==========================================
     * CLIENT ACCOUNT PROFILE SETTINGS
     * ==========================================
     */
    
    // Render the Settings/Profile View canvas for the Client
    public function profile()
    {
        $user = Auth::user();
        return view('client.profile', compact('user'));
    }

    // Handle updating client account Email Address
    public function updateEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email,' . Auth::id(),
        ]);

        $user = Auth::user();
        $user->email = $request->email;
        $user->save();

        return redirect()->back()->with('success', 'Email address updated successfully!');
    }

    // Handle verifying current password and replacing it with encrypted new password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Current password does not match your records.']);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->back()->with('success', 'Password updated successfully!');
    }

    /**
     * ==========================================
     * SYSTEM WORKFLOWS (UPDATED WITH SAFEGUARDS)
     * ==========================================
     */
    public function dashboard()
    {
        $approvedVenues = Venue::where('status', 'approved')
                               ->latest()
                               ->take(3)
                               ->get();

        $bookingCount = Booking::where('user_id', Auth::id())->count();

        return view('client.dashboard', compact('approvedVenues', 'bookingCount'));
    }

    public function venues()
    {
        $venues = Venue::where('status', 'approved')->get();
        return view('client.venues', compact('venues'));
    }

    public function showBookingForm($id) {
        $venue = Venue::findOrFail($id);
        $commissionRate = \App\Models\Setting::where('key', 'service_commission')->value('value') ?? 10;
        $taxRate = \App\Models\Setting::where('key', 'tax_percentage')->value('value') ?? 5;

        return view('client.book_venue', compact('venue', 'commissionRate', 'taxRate'));
    }

   public function storeBooking(Request $request) 
{
    // 1. Core Request Structural Validation
    $request->validate([
        'venue_id' => 'required|exists:venues,id',
        'booking_date' => 'required|date|after_or_equal:today',
        'event_time_slot' => 'required|string|in:Morning,Afternoon,Evening', // Validated entry constraint
        'guest_count' => 'required|integer|min:1',
        'event_type' => 'required|string',
    ]);

    // 2. Load Venue and Confirm Maximum Capacity Constraints
    $venue = Venue::findOrFail($request->venue_id);
    
    if ($request->guest_count > $venue->capacity) {
        return back()
            ->withInput()
            ->withErrors([
                'guest_count' => 'The selected guest count (' . number_format($request->guest_count) . ') exceeds the structural capacity limit of ' . number_format($venue->capacity) . ' allowed for ' . $venue->name . '.'
            ]);
    }

    // 3. Verify Schedule Availability (Updated to match Date AND Time Slot if required by your setup)
    $isBooked = Booking::where('venue_id', $request->venue_id)
        ->where('booking_date', $request->booking_date)
        ->where('event_time_slot', $request->event_time_slot) // Checks specific blockages
        ->where('status', 'Approved') 
        ->exists();

    $isBlocked = DB::table('availabilities')
        ->where('venue_id', $request->venue_id)
        ->where('event_date', $request->booking_date)
        ->exists();

    if ($isBooked || $isBlocked) {
        return back()->with('error', 'Sorry, this date and session slot is already reserved or locked by the owner.');
    }

    // Calculation logic stays standard...
    $basePrice = $venue->price;
    $commissionRate = \App\Models\Setting::where('key', 'service_commission')->value('value') ?? 10;
    $taxRate = \App\Models\Setting::where('key', 'tax_percentage')->value('value') ?? 5;

    $serviceFee = ($basePrice * $commissionRate) / 100;
    $taxAmount = (($basePrice + $serviceFee) * $taxRate) / 100;
    $finalTotal = $basePrice + $serviceFee + $taxAmount;

    $finalEventType = ($request->event_type === 'Other') ? $request->other_event_name : $request->event_type;

    // 5. Build Persistent Booking Database Record
    Booking::create([
        'user_id'         => Auth::id(),
        'venue_id'        => $request->venue_id,
        'total_amount'    => $request->total_amount ?? $finalTotal,
        'booking_date'    => $request->booking_date,
        'event_time_slot' => $request->event_time_slot, // Stores to your bookings table column
        'guest_count'     => $request->guest_count,
        'event_type'      => $finalEventType,
        'status'          => 'pending',
    ]);

    return redirect()->route('client.dashboard')->with('success', 'Booking Request Sent!');
}

    public function checkPrice($venue_id, $date)
    {
        $venue = \App\Models\Venue::findOrFail($venue_id);
        $price = $venue->price;

        $offer = \App\Models\Offer::where('venue_id', $venue_id)
            ->where('start_date', '<=', $date)
            ->where('end_date', '>=', $date)
            ->first();

        $newPrice = $price;
        if ($offer) {
            $newPrice = $price - ($price * ($offer->discount_value / 100));
        }

        return response()->json([
            'original_price' => $price,
            'new_price' => $newPrice,
            'discount_applied' => !!$offer,
            'offer_name' => $offer ? $offer->offer_name : null
        ]);
    }

    public function updatePreferences(Request $request)
    {
        $booking = \App\Models\Booking::where('user_id', auth()->id())->latest()->first();

        if ($booking) {
            \Log::info('Saving tastes: ' . $request->dj_taste); 

            $booking->dj_taste = $request->dj_taste;
            $booking->catering_taste = $request->catering_taste;
            $booking->decor_taste = $request->decor_taste;
            $booking->event_time_slot = $request->event_time_slot;

            $booking->save(); 

            return back()->with('success', 'Preferences updated successfully!');
        }

        return back()->with('error', 'No booking found to update.');
    }

    public function myBookings()
    {
        $bookings = \App\Models\Booking::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('client.my_bookings', compact('bookings'));
    }

    public function planning($id)
    {
        $booking = \App\Models\Booking::findOrFail($id);
        return view('client.planning', compact('booking'));
    }

 public function savePlanning(Request $request, $id)
{
    $booking = Booking::findOrFail($id);
    
    // Handle File Upload
    $imagePath = $booking->decoration_image; // keep existing
    if ($request->hasFile('decoration_image')) {
        $imagePath = $request->file('decoration_image')->store('decorations', 'public');
    }

    $booking->update([
        'music_type' => $request->music_type,
        'catering_type' => $request->catering_type,
        'decoration_style' => $request->decoration_style,
        'event_time_slot' => $request->event_time_slot,
        'guest_count' => $request->guest_count,
        'catering_requirements' => $request->catering_requirements,
        'decoration_requirements' => $request->decoration_requirements,
        'decoration_image' => $imagePath,
        'planning_notes' => $request->planning_notes,
    ]);

    // 3. Optional: Notify Manager via Email
    // If you have a 'manager' relationship or can find the admin email
    $managerEmail = \App\Models\User::where('role', 'admin')->value('email'); 
    if ($managerEmail) {
        \Illuminate\Support\Facades\Mail::raw("Client has updated planning requirements for Booking #{$booking->id}. Please review the dashboard.", function($message) use ($managerEmail) {
            $message->to($managerEmail)->subject('New Client Planning Requirements');
        });
    }

    return back()->with('success', 'Requirements saved and sent to the manager!');
}
    public function quotations()
    {
        $bookings = Booking::with(['venue'])
            ->where('user_id', auth()->id())
            ->get();

        foreach ($bookings as $booking) {
            $venueCost = $booking->getClientBookedVenuePrice();

            $dj = Vendor::where('name', $booking->assigned_dj)->first();
            $djCost = $dj->base_price ?? 0;

            $caterer = Vendor::where('name', $booking->assigned_caterer)->first();
            $guestCount = $booking->guest_count ?? 1;
            $cateringCost = ($caterer->price ?? 0) * $guestCount;

            $decor = Vendor::where('name', $booking->assigned_decorator)->first();
            $decorCost = $decor->base_price ?? 0;

            $serviceCharge = 15000;

            $booking->dynamic_total = $venueCost + $djCost + $cateringCost + $decorCost + $serviceCharge;
        }

        return view('client.quotations', compact('bookings'));
    }

    public function viewQuotation($id)
    {
        $booking = Booking::with(['venue'])->where('user_id', auth()->id())->findOrFail($id);

        $venueCost = $booking->getClientBookedVenuePrice();

        $dj = Vendor::where('name', $booking->assigned_dj)->first();
        $djCost = $dj->base_price ?? 0;

        $caterer = Vendor::where('name', $booking->assigned_caterer)->first();
        $guestCount = $booking->guest_count ?? 1;
        $cateringCost = ($caterer->price ?? 0) * $guestCount;

        $caterer = Vendor::where(
    'name',
    $booking->assigned_caterer
)->first();

$menus = collect();

if($caterer){

    $menus = CateringMenu::where(
        'vendor_id',
        $caterer->id
    )->get();
}

        $decor = Vendor::where('name', $booking->assigned_decorator)->first();
        $decorCost = $decor->base_price ?? 0;

        $serviceCharge = 15000;

        $addonTotal = 0;

$selectedAddonIds = [];

if ($booking->selected_addons) {

    $selectedAddonIds =
        json_decode($booking->selected_addons, true);

    $addonTotal = CateringMenu::whereIn(
        'id',
        $selectedAddonIds
    )->sum('extra_price');
}
      // In ClientController.php -> viewQuotation()
$totalAmount = $venueCost + $djCost + $cateringCost + $decorCost + $serviceCharge + $addonTotal;

// Return this exact $totalAmount to the view
return view('client.view_quotation', compact(
    'booking', 'venueCost', 'djCost', 'cateringCost', 'decorCost', 
    'serviceCharge', 'totalAmount', 'guestCount', 'menus', 
    'selectedAddonIds', 'addonTotal'
));
    }

    public function acceptQuotation($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->quotation_status = 'Accepted';
        $booking->save();

        return back()->with('success', 'Quotation Accepted Successfully');
    }

    public function rejectQuotation($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->quotation_status = 'Rejected';
        $booking->save();

        return back()->with('success', 'Quotation Rejected');
    }

    public function contracts()
    {
        $bookings = Booking::where('user_id', auth()->id())
            ->where('contract_status', 'Sent')
            ->latest()
            ->get();

        return view('client.contracts', compact('bookings'));
    }

    public function viewContract($id)
    {
        $booking = Booking::with(['user', 'venue'])->findOrFail($id);

        if ($booking->advance_required <= 0 || is_null($booking->advance_required)) {
            $booking->advance_required = ($booking->total_amount ?? 0) * 0.60;
        }
        
        if ($booking->remaining_amount <= 0 || is_null($booking->remaining_amount)) {
            $booking->remaining_amount = ($booking->total_amount ?? 0) * 0.40;
        }

        return view('client.view-contract', compact('booking'));
    }

    public function invoices()
    {
        $clientId = auth()->id();
        $bookings = Booking::where('user_id', $clientId)
            ->where('quotation_status', 'Accepted')
            ->latest()
            ->get();

        return view('client.invoices', compact('bookings'));
    }

    public function payForm($id)
    {
        $booking = Booking::findOrFail($id);

        if (is_null($booking->advance_required) || $booking->advance_required <= 0) {
            $booking->advance_required = ($booking->total_amount ?? 0) * 0.60;
        }

        if (is_null($booking->remaining_amount) || $booking->remaining_amount <= 0) {
            $booking->remaining_amount = ($booking->total_amount ?? 0) * 0.40;
        }

        return view('client.pay_form', compact('booking'));
    }

    public function submitPayment(Request $request, $id)
{
    $booking = Booking::findOrFail($id);
    $paidSoFar = $booking->advance_paid ?? 0;
    $maxAllowed = $booking->total_amount - $paidSoFar;
    $minRequired = ($paidSoFar == 0) ? ($booking->advance_required ?? 1) : 1;
    
    if ($minRequired > $maxAllowed) {
        $minRequired = $maxAllowed;
    }

    $request->validate([
        'amount' => 'required|numeric|min:' . $minRequired . '|max:' . $maxAllowed,
        'payment_method' => 'required|string',
        
        
    'transaction_id' => [
        'required',
        'regex:/^[A-Za-z0-9]{12,22}$/',
        'unique:payments,transaction_id'
    ],
    ], [
          'amount.max' => 'The payment amount cannot exceed your actual outstanding balance of ₹' . number_format($maxAllowed, 2) . '.',

    'transaction_id.regex' => 'Transaction Reference ID must be 12 to 22 alphanumeric characters only.',
    ]);

    $existingPending = \App\Models\Payment::where('booking_id', $id)
        ->where('status', 'Pending')
        ->exists();

    if ($existingPending) {
        return back()->with('error', 'A payment verification request is already pending approval.');
    }

    \App\Models\Payment::create([
        'booking_id' => $id,
        'amount' => $request->amount,
        'payment_method' => $request->payment_method,
        'transaction_id' => $request->transaction_id,
        'status' => 'Pending', 
    ]);

    return redirect()->route('client.invoices')->with('success', 'Payment proof submitted! Awaiting Manager approval.');
}

public function saveAddons(Request $request, $id)
{
    
    $booking = Booking::findOrFail($id);

    $addons = $request->addons;

    $booking->update([

        'selected_addons' => !empty($addons)
            ? json_encode($addons)
            : null,

        'dynamic_total' => $request->final_total,

        'total_amount' => $request->final_total

    ]);

    return back()->with(
        'success',
        'Add-ons saved successfully!'
    );
}
}