<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Mail\InquiryReplyMail;
use Illuminate\Support\Facades\Mail;
use App\Mail\QuotationMail;
use App\Mail\PaymentApprovedMail;
use App\Mail\VendorAssignmentMail;
use App\Models\User;
use App\Models\Booking;
use App\Models\Vendor;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use App\Models\CateringMenu;
use App\Models\StaffAttendance;

use Carbon\Carbon;


class EventManagerController extends Controller
{
    public function index() 
    {
        $managerId = auth()->id(); // Get the ID of the logged-in manager 

            $bookings = Booking::with('user')
        ->where('assigned_manager_id', $managerId)
        ->latest()
        ->get();


       $activeClients = \App\Models\Booking::where('assigned_manager_id', $managerId)
    ->distinct('user_id')
    ->count('user_id'); 

        // 2. Count events assigned to THIS manager
      $totalEvents = \App\Models\Booking::where('assigned_manager_id', $managerId)
    ->where('manager_status', 'accepted')
    ->whereIn('status', ['Scheduled', 'Completed'])
    ->count();
        $recentInquiries = \App\Models\ContactMessage::where('status', 'Pending')
                                    ->whereNull('manager_id') // Only show leads that haven't been picked
                                    ->latest()
                                    ->take(5)
                                    ->get();
        $bookings = \App\Models\Booking::with('user')
        ->where('assigned_manager_id', $managerId)
        ->latest()
        ->get();

        $reminders = [];

$upcomingEvents = Booking::where(
        'assigned_manager_id',
        auth()->id()
    )

    /*
    EVENT SHOULD BE WITHIN NEXT 2 DAYS
    */
    ->where('booking_date', '>=', Carbon::today())
    ->where('booking_date', '<=', Carbon::today()->addDays(2))

    /*
    EVENT MUST BE FULLY PLANNED
    */
    ->whereIn('status', ['Scheduled', 'scheduled'])

    /*
    CLIENT MUST ACCEPT QUOTATION
    */
    ->where('quotation_status', 'Accepted')

    /*
    CLIENT MUST PAY ADVANCE
    */
    ->where('advance_paid', '>', 0)

    /*
    CONTRACT MUST BE SENT
    */
    ->where('contract_status', 'Sent')

    /*
    STAFF MUST BE ASSIGNED
    */
    ->whereNotNull('staff1_id')
    ->whereNotNull('staff2_id')

    ->with(['venue', 'staff1', 'staff2'])

    ->get();

foreach($upcomingEvents as $event){

    $eventDate = Carbon::parse(
        $event->booking_date
    );

    $daysLeft = Carbon::today()->diffInDays(
        $eventDate,
        false
    );

    $reminders[] = [

        'event_type' => $event->event_type,

        'venue' => $event->venue->name ?? 'N/A',

        'location' => $event->venue->city ?? 'N/A',

        'date' => $event->booking_date,

        'time' => $event->event_time_slot,

        'arrive_time' => '1 Hour Earlier',

        'supervisor' => $event->staff1->name ?? 'Not Assigned',

        'support_staff' => $event->staff2->name ?? 'Not Assigned',

        'days_left' => $daysLeft
    ];
}

        return view('manager.dashboard', compact('bookings','totalEvents', 'activeClients', 'recentInquiries','reminders'));
    }

    // Add this new function so they can "Claim" a lead from the dashboard
    public function claimInquiry($id)
    {
        $inquiry = \App\Models\ContactMessage::findOrFail($id);
        $inquiry->update(['manager_id' => auth()->id()]);

        return back()->with('success', 'You have claimed this inquiry!');
    }

   public function convertToClient(Request $request) 
{
    // 1. Find the inquiry
    $inquiry = \App\Models\ContactMessage::findOrFail($request->inquiry_id);

    // 2. Check if they exist
    $exists = \App\Models\User::where('email', $inquiry->email)->exists();

    if ($exists) {
        $inquiry->update(['status' => 'Converted']);
        return back()->with('info', 'This person was already a client. Task cleared from dashboard.');
    }

    // 3. Create the User (Password set for demo)
    $password = 'Welcome@2026'; 
    $user = \App\Models\User::create([
        'name' => $inquiry->name,
        'email' => $inquiry->email,
        'phone' => $inquiry->phone,
        'password' => \Illuminate\Support\Facades\Hash::make($password), 
        'role' => 'client',
        'status' => 1, 
        'email_verified_at' => now(),
        'event_type' => $inquiry->event_type, 
        'event_date' => $inquiry->event_date,
        'budget'            => $inquiry->budget,
    ]);

    // 4. Update the status to clear dashboard
    $inquiry->update(['status' => 'Converted']);

    // 5. NEW: Send the Welcome Email
    try {
        \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\WelcomeClientMail($user, $password));
        $msg = "New client registered and welcome email sent!";
    } catch (\Exception $e) {
        // If email fails, we still show the password so the demo doesn't stop
        $msg = "Client registered! (Email skipped). Temporary Password: " . $password;
    }

    return back()->with('success', $msg);
}
    // ACTION: Mark a Complaint as Resolved
    public function resolveInquiry($id) 
    {
        $inquiry = \App\Models\ContactMessage::findOrFail($id);
        $inquiry->update(['status' => 'Resolved']);
        
        return back()->with('success', 'The issue has been marked as resolved.');
    }

    // ACTION: Move a Lead directly into the Bookings Table
   public function convertToBooking($id) 
{
    $inquiry = \App\Models\ContactMessage::findOrFail($id);
    $user = \App\Models\User::where('email', $inquiry->email)->first();
    
    if (!$user) {
        return back()->with('error', 'You must convert this person to a Client first!');
    }

    // 1. Find the Venue associated with this event type or the first available approved venue
    // This satisfies the database requirement shown in your error
    $venue = \App\Models\Venue::where('status', 'approved')->first();

    $existingBooking = \App\Models\Booking::where('user_id', $user->id)
    ->where('event_type', $inquiry->event_type)
    ->where('booking_date', $inquiry->event_date)
    ->first();

if ($existingBooking) {

    $inquiry->update(['status' => 'Converted']);

    return back()->with(
        'warning',
        'Booking already exists for this client.'
    );
}

    // 2. Create the booking with all required fields
    \App\Models\Booking::create([
        'user_id'    => $user->id,
        'venue_id'   => $venue->id ?? 1, // Uses the found venue or a default ID to prevent crash
        'status'     => 'Pending',
        'event_type' => $inquiry->event_type, 
        'booking_date' => $inquiry->event_date ?? now(), // Uses inquiry date or today
        
    ]);

    // 3. Mark it as Converted so it leaves the dashboard
    $inquiry->update(['status' => 'Converted']); 

return redirect()->route('manager.bookings.index')->with('success', 'Booking created!');
}
public function sendReply(Request $request) 
{
    // 1. Find the inquiry
    $inquiry = \App\Models\ContactMessage::findOrFail($request->inquiry_id);

    // 2. Get the actual message typed in the reply form
    $replyContent = $request->message; 

    // 3. Send the Email
    try {
        Mail::to($inquiry->email)->send(new InquiryReplyMail($inquiry->name, $replyContent));
        
        // 4. Mark it as Resolved so it leaves the "Recent Inquiries" table
        $inquiry->update(['status' => 'Resolved']);

        return redirect()->route('manager.dashboard')->with('success', 'Reply sent to ' . $inquiry->email . ' and inquiry cleared!');
    } catch (\Exception $e) {
        // If email fails, still allow the manager to resolve the task but show a warning
        $inquiry->update(['status' => 'Resolved']);
        return redirect()->route('manager.dashboard')->with('success', 'Inquiry resolved (Email failed to send).');
    }
}
public function viewBookings()
{
    $managerId = auth()->id();

    // Only bookings assigned to logged-in manager
    $bookings = \App\Models\Booking::with('user')
        ->where('assigned_manager_id', $managerId)
        ->latest()
        ->get();

    // Only clients related to this manager
    $clients = \App\Models\User::where('role', 'client')
        ->whereIn('id', $bookings->pluck('user_id'))
        ->latest()
        ->get();

    // Optional: only inquiries assigned to this manager
    $inquiries = \App\Models\ContactMessage::where('manager_id', $managerId)
        ->latest()
        ->get();

    return view('manager.booking', compact('bookings', 'clients', 'inquiries'));
}

public function viewClients()
{
    $managerId = auth()->id();

    // Only bookings assigned to this manager
    $bookings = \App\Models\Booking::where('assigned_manager_id', $managerId)
                ->with('user')
                ->latest()
                ->get();

    // Get only those client IDs
    $clientIds = $bookings->pluck('user_id');

    // Only clients assigned to this manager
    $clients = \App\Models\User::whereIn('id', $clientIds)
                ->where('role', 'client')
                ->latest()
                ->get();

    return view('manager.clients', compact('clients', 'bookings'));
}
  public function toggleClientStatus($id)
{
    $client = User::findOrFail($id);

    if ($client->status == 1) {
        // If deactivating, we just change status
        $client->status = 0;
    } else {
        // If approving/activating
        $client->status = 1;
        // This is the line that makes the "Pending" go away
        $client->email_verified_at = now(); 
    }

    $client->save();
    return back()->with('success', 'Client status updated successfully.');
}
    public function resetClientPassword($id)
    {
        $client = \App\Models\User::findOrFail($id);
        $newPassword = 'Reset@' . rand(1000, 9999);
        $client->password = \Illuminate\Support\Facades\Hash::make($newPassword);
        $client->save();

        return back()->with('success', "Password reset successfully. New Password: " . $newPassword);
    }

   public function showWorkspace($id)
{
    $client = User::where('role', 'client')->findOrFail($id);

    // CONCEPT: If the user profile is empty, try to find the latest inquiry for this email
    if (!$client->event_type) {
        $latestInquiry = \App\Models\ContactMessage::where('email', $client->email)->latest()->first();
        if ($latestInquiry) {
            $client->event_type = $latestInquiry->event_type;
            $client->event_date = $latestInquiry->event_date;
            // Optionally save it back to the user record
            $client->save();
        }
    }
    

    $bookings = Booking::where('user_id', $id)->with('venue')->latest()->get();

    return view('manager.client_workspace', compact('client', 'bookings'));
}
// Add these two functions to your controller
public function updateWorkspace(Request $request, $id)
{
    $client = User::findOrFail($id);
    // Update the budget in the users table
    $client->update([
        'budget' => $request->budget
    ]);

    return back()->with('success', 'Budget updated successfully!');
}

public function assignVenueToBooking(Request $request, $booking_id)
{
    $booking = Booking::findOrFail($booking_id);
    // Link the booking to the selected venue
    $booking->update([
        'venue_id' => $request->venue_id,
        'status' => 'Approved'
    ]);

    return back()->with('success', 'Venue assigned to the event!');
}
public function planning()
{
    $managerId = auth()->id();

    // Only accepted events for THIS manager
    $events = \App\Models\Booking::where('assigned_manager_id', $managerId)
                ->where('manager_status', 'accepted')
                ->whereIn('status', ['Approved', 'scheduled'])
                ->with(['user', 'venue'])
                ->latest()
                ->get();

    return view('manager.planning', compact('events'));
}
public function saveTimeline(Request $request, $id)
{
    $booking = Booking::findOrFail($id);
    
    $booking->update([
        'decor_setup_time' => $request->decor_setup_time,
        'catering_start_time' => $request->catering_start_time,
        'dj_start_time' => $request->dj_start_time,
        'planning_notes' => $request->planning_notes,
        'status' => 'scheduled', // Change status to scheduled automatically
    ]);

    return back()->with('success', 'Timeline and Vendors have been assigned!');
}

public function accept($id)
{
    $booking = Booking::findOrFail($id);

    if ($booking->assigned_manager_id != auth()->id()) {
        abort(403);
    }

    $booking->update([
        'manager_status' => 'accepted'
    ]);

    return back()->with('success', 'You accepted the booking.');
}

// ❌ MANAGER REJECT BOOKING
public function reject($id)
{
    $booking = Booking::findOrFail($id);

    if ($booking->assigned_manager_id != auth()->id()) {
        abort(403);
    }

    $oldManager = $booking->assigned_manager_id;

    // ⚠️ IMPORTANT: use SAME role as your system
    $newManager = User::where('role', 'event_manager')
                    ->where('id', '!=', $oldManager)
                    ->inRandomOrder()
                    ->first();

    if ($newManager) {
        $booking->update([
            'assigned_manager_id' => $newManager->id,
            'manager_status' => 'pending'
        ]);
    } else {
        $booking->update([
            'assigned_manager_id' => null,
            'manager_status' => 'rejected'
        ]);
    }

    return back()->with('success', 'Booking reassigned to another manager.');
}

public function openWorkspace($id)
{
    $booking = Booking::findOrFail($id);

    // 1. Get busy vendor IDs (if any)
    $busyVendorIds = \DB::table('vendor_bookings')
        ->where('event_date', $booking->booking_date)
        ->where('time_slot', $booking->event_time_slot)
        ->pluck('vendor_id');

    // 2. Fetch Vendors (Ensure category names 'DJ', 'Catering', 'Decoration' match your DB)
   $availableDjs = Vendor::where('category', 'DJ')
    ->where('specialty', 'LIKE', '%' . $booking->music_type . '%')
    ->get();

$availableCaterers = Vendor::where('category', 'Catering')
    ->where('specialty', 'LIKE', '%' . $booking->catering_type . '%')
    ->get();

$availableDecorators = Vendor::where('category', 'Decoration')
    ->where('specialty', 'LIKE', '%' . $booking->decoration_style . '%')
    ->get();

    // 3. Fetch Staff
    $staffs = \App\Models\User::where('role', 'staff')->get();

    // 4. Return view with all variables
    return view('manager.event_workspace', compact(
        'booking', 
        'availableDjs', 
        'availableCaterers', 
        'availableDecorators', 
        'staffs'
    ));
}
public function saveAssignments(Request $request, $id)
{
    $booking = Booking::findOrFail($id);

    // 1. Logic to Reset Status if Vendor changes
    if ($booking->assigned_dj != $request->assigned_dj) {
        $booking->dj_status = 'Pending';
    }
    if ($booking->assigned_caterer != $request->assigned_caterer) {
        $booking->caterer_status = 'Pending';
    }
    if ($booking->assigned_decorator != $request->assigned_decorator) {
        $booking->decorator_status = 'Pending';
    }
    if ($booking->staff1_id != $request->staff1_id) {
        $booking->staff1_status = 'Pending';
    }
    if ($booking->staff2_id != $request->staff2_id) {
        $booking->staff2_status = 'Pending';
    }

    // 2. Update Booking Fields
    $booking->update([
        'assigned_dj'        => $request->assigned_dj,
        'assigned_caterer'   => $request->assigned_caterer,
        'assigned_decorator' => $request->assigned_decorator,
        'staff1_id'          => $request->staff1_id,
        'staff2_id'          => $request->staff2_id,
        'supervisor_task'    => $request->supervisor_task,
        'support_staff_task' => $request->support_staff_task,
        'status'             => 'scheduled',
    ]);

    // 3. Prevent duplicate vendor records
   // Correct these lines in saveAssignments:
$this->syncVendor($booking, $request->assigned_dj);
$this->syncVendor($booking, $request->assigned_caterer);
$this->syncVendor($booking, $request->assigned_decorator);

    return redirect()->route('manager.bookings')
        ->with('success', 'Assignments confirmed! Statuses have been reset to Pending where changes were detected.');
}

/**
 * Helper to prevent duplicate entries in vendor_bookings
 */
private function syncVendor($booking, $vendorName)
{
    if (!$vendorName) return;

    $vendor = Vendor::where('name', $vendorName)->first();
    if ($vendor) {
        \DB::table('vendor_bookings')->updateOrInsert(
            [
                'booking_id' => $booking->id, 
                'vendor_id' => $vendor->id
            ],
            [
                'event_date' => $booking->booking_date,
                'time_slot' => $booking->event_time_slot,
                'updated_at' => now(),
                'created_at' => now()
            ]
        );
    }
}
public function bookings()
{
    $managerId = auth()->id();

    $bookings = \App\Models\Booking::with('user')
        ->where('assigned_manager_id', $managerId)
        ->where('manager_status', 'accepted')
        ->latest()
        ->get();

    return view('manager.booking', compact('bookings'));
}
public function quotation($id)
{
    $booking = Booking::with(['user', 'venue'])->findOrFail($id);

    // DJ COST
    $dj = Vendor::where('name', $booking->assigned_dj)->first();
    $djCost = $dj->base_price ?? 0;

    // CATERER COST
    $caterer = Vendor::where('name', $booking->assigned_caterer)->first();
    $guestCount = $booking->guest_count ?? 1;
    $cateringCost = ($caterer->price ?? 0) * $guestCount;

    $menus = collect();

    if($caterer){

        $menus = CateringMenu::where(
            'vendor_id',
            $caterer->id
        )->get();
    }

    // DECOR COST
    $decor = Vendor::where('name', $booking->assigned_decorator)->first();
    $decorCost = $decor->base_price ?? 0;

    // VENUE COST
    $venueCost = $booking->getClientBookedVenuePrice();

    $serviceCharge = 15000;

    // ADDONS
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

    $selectedAddons = CateringMenu::whereIn(
        'id',
        $selectedAddonIds
    )->get();

    // FINAL TOTAL
    $totalAmount =
        $venueCost +
        $djCost +
        $cateringCost +
        $decorCost +
        $serviceCharge +
        $addonTotal;

    return view('manager.quotation', compact(
        'booking',
        'djCost',
        'cateringCost',
        'decorCost',
        'venueCost',
        'totalAmount',
        'serviceCharge',
        'guestCount',
        'menus',
        'selectedAddons',
        'addonTotal',
        'selectedAddonIds'
    ));
}
public function saveQuotation($id)
{
    $booking = Booking::with('venue')->findOrFail($id);

    $dj = Vendor::where('name', $booking->assigned_dj)->first();
    $caterer = Vendor::where('name', $booking->assigned_caterer)->first();
    $decor = Vendor::where('name', $booking->assigned_decorator)->first();

    $guestCount = $booking->guest_count ?? 1;
    $serviceCharge = 15000;

    // DYNAMIC FIXED: Applies the unified booking rate calculation formula
    $venueCost = $booking->getClientBookedVenuePrice();

    $total = $venueCost + ($dj->base_price ?? 0) + (($caterer->price ?? 0) * $guestCount) + ($decor->base_price ?? 0) + $serviceCharge;

    $booking->update([
        'total_amount' => $total,
        'remaining_amount' => $total, // Automatically populates your remaining balance column
        'quotation_status' => 'Sent'
    ]);

    return back()->with('success', 'Quotation Generated and Saved with the exact client-booked venue rates!');
}
public function quotations()
{
    $managerId = auth()->id();

    $bookings = Booking::where('assigned_manager_id', $managerId)
        ->whereNotNull('total_amount')
        ->latest()
        ->get();

    // Dynamically align the summary records with the true live calculated rates
    foreach ($bookings as $booking) {
        // Use the exact venue price calculation function from your client dashboard
        $venueCost = $booking->getClientBookedVenuePrice();
        
        if ($venueCost > 0) {
            $dj = Vendor::where('name', $booking->assigned_dj)->first();
            $djCost = $dj->base_price ?? 0;

            $caterer = Vendor::where('name', $booking->assigned_caterer)->first();
            $guestCount = $booking->guest_count ?? 1;
            $cateringCost = ($caterer->price ?? 0) * $guestCount;

            $decor = Vendor::where('name', $booking->assigned_decorator)->first();
            $decorCost = $decor->base_price ?? 0;

            $serviceCharge = 15000;

            // This evaluates exactly to the ₹450,927 matching Anjali's Invoice view
           
           $addonTotal = 0;

if(!empty($booking->selected_addons)){

    $addonIds = json_decode(
        $booking->selected_addons,
        true
    );

    if(is_array($addonIds) && count($addonIds) > 0){

        $addonTotal = CateringMenu::whereIn(
            'id',
            $addonIds
        )->sum('extra_price');
    }
}
$calculatedTotal =
    $venueCost +
    $djCost +
    $cateringCost +
    $decorCost +
    $serviceCharge +
    $addonTotal;

$trueTotal =
    $booking->dynamic_total
    ?? $calculatedTotal;
            
            // Force save the calculation to clean out the old ₹305,000 data
            $booking->update([
                'total_amount'     => $trueTotal,
                 'dynamic_total'    => $trueTotal,
                'advance_required' => round($trueTotal * 0.60),
                'remaining_amount' => round($trueTotal * 0.40)
            ]);
        }
    }

$selectedAddons = collect();

    return view('manager.quotations', compact('bookings', 'selectedAddons'));
}
public function sendQuotation($id)
{
    $booking = Booking::with('user')->findOrFail($id);

    // Reset status to Sent
    $booking->quotation_status = 'Sent';
    $booking->save();

    // Send email to client
    Mail::to($booking->user->email)
        ->send(new QuotationMail($booking));

    return back()->with(
        'success',
        'Quotation sent to client successfully!'
    );
}
public function viewContract($id)
{
    $booking = Booking::with([
        'user',
        'venue',
        'staff1',
        'staff2'
    ])->findOrFail($id);

    // FIXED: Bypass the stale database value completely and always calculate the true math live!
    
    // 1. Get the dynamic compounded venue price (₹45,927)
    $venueCost = $booking->getClientBookedVenuePrice();

    // 2. Fetch DJ Cost (₹20,000)
    $dj = \App\Models\Vendor::where('name', $booking->assigned_dj)->first();
    $djCost = $dj->base_price ?? 0;

    // 3. Fetch Catering Cost (₹300,000)
    $caterer = \App\Models\Vendor::where('name', $booking->assigned_caterer)->first();
    $guestCount = $booking->guest_count ?? 1;
    $cateringCost = ($caterer->price ?? 0) * $guestCount;

    // 4. Fetch Decoration Cost (₹70,000)
    $decor = \App\Models\Vendor::where('name', $booking->assigned_decorator)->first();
    $decorCost = $decor->base_price ?? 0;

    // 5. Fixed Event Management Charge (₹15,000)
    $serviceCharge = 15000;

    // Absolute True Package Total: ₹450,927
   $calculatedTotal =
    $venueCost +
    $djCost +
    $cateringCost +
    $decorCost +
    $serviceCharge;

$totalAmount =
    $booking->dynamic_total
    ?? $calculatedTotal;

    // Calculate precision financial agreement milestones using the new total
    $advanceRequired = round($totalAmount * 0.60);  // ₹270,556
    $remainingAmount = round($totalAmount * 0.40);  // ₹180,371

    return view('manager.contract', compact(
        'booking', 
        'totalAmount', 
        'advanceRequired', 
        'remainingAmount'
    ));
}
public function vendorCoordination()
{
    $managerId = auth()->id();

    $bookings = Booking::with([
        'user',
        'staff1',
        'staff2'
    ])
    ->where('assigned_manager_id', $managerId)
    ->where('quotation_status', 'Accepted')
    ->latest()
    ->get();

    return view(
        'manager.vendor_coordination',
        compact('bookings')
    );
}
public function updateVendorCoordination(Request $request, $id)
{
    $booking = Booking::findOrFail($id);

    // 1. Update the record
    $booking->update([
        'dj_status'        => $request->dj_status,
        'caterer_status'   => $request->caterer_status,
        'decorator_status' => $request->decorator_status,
        'staff1_status'    => $request->staff1_status,
        'staff2_status'    => $request->staff2_status,
        'event_notes'      => $request->event_notes,
    ]);

    // 2. FORCED DISPATCH ENGINE (Always sends if status is Confirmed)
    
    // DJ
    if ($booking->dj_status === 'Confirmed') {
        $djVendor = Vendor::where('name', $booking->assigned_dj)->first();
        if ($djVendor && $djVendor->email) {
            Mail::to($djVendor->email)->send(
                new VendorAssignmentMail($booking, null, 'DJ / Entertainment', $booking->dj_start_time)
            );
        }
    }

    // CATERING
    if ($booking->caterer_status === 'Confirmed') {
        $catererVendor = Vendor::where('name', $booking->assigned_caterer)->first();
        if ($catererVendor && $catererVendor->email) {
            Mail::to($catererVendor->email)->send(
                new VendorAssignmentMail($booking, null, 'Catering Service', $booking->catering_start_time)
            );
        }
    }

    // DECORATOR
    if ($booking->decorator_status === 'Confirmed') {
        $decorVendor = Vendor::where('name', $booking->assigned_decorator)->first();
        if ($decorVendor && $decorVendor->email) {
            Mail::to($decorVendor->email)->send(
                new VendorAssignmentMail($booking, null, 'Decor Setup Management', $booking->decor_setup_time)
            );
        }
    }

    return back()->with('success', 'Vendor Coordination Updated and Emails Dispatched!');
}
public function billing()
{
    $managerId = auth()->id();

    $bookings = Booking::with('user')
        ->where('assigned_manager_id', $managerId)
        ->where('quotation_status', 'Accepted')
        ->latest()
        ->get();

    $payments = Payment::with('booking.user')
        ->where('status', 'Pending')
        ->latest()
        ->get();

    return view(
        'manager.billing',
        compact('bookings', 'payments')
    );
}
public function viewInvoice($id)
{
    // Ensure you use with('payments') so the data is available in the view
    $booking = Booking::with(['user', 'venue', 'payments'])->findOrFail($id);

    $remaining = $booking->total_amount - $booking->advance_paid;
    
    return view('manager.invoice', compact('booking'));
}
public function updatePayment(Request $request, $id)
{
    $booking = Booking::findOrFail($id);

    $advance = $request->advance_paid;

    $newAdvance =
        ($booking->advance_paid ?? 0) + $advance;

    $remaining =
        $booking->total_amount - $newAdvance;

    $status = 'Partial';

    if ($remaining <= 0) {

        $remaining = 0;

        $status = 'Paid';
    }

    $booking->update([

        'advance_paid' => $newAdvance,

        'remaining_amount' => $remaining,

        'payment_status' => $status

    ]);

    return back()->with(
        'success',
        'Payment Updated Successfully!'
    );
}
public function sendContract($id)
{
    $booking = Booking::findOrFail($id);

    $totalAmount = $booking->total_amount;

    // 60% advance
    $advanceRequired = round($totalAmount * 0.60);

    // Remaining 40%
    $finalBalance = round($totalAmount * 0.40);

    // Initially client should ONLY see/pay 60%
    $booking->update([

        'contract_status'  => 'Sent',

        'advance_required' => $advanceRequired,

        // FIRST PAYMENT TO PAY
        'remaining_amount' => $advanceRequired,

        // SAVE FINAL 40%
        'final_balance'    => $finalBalance,

        // CURRENT STAGE
        'payment_stage'    => 'advance',

        // RESET VALUES
        'advance_paid'     => 0,

        'payment_status'   => 'Unpaid'
    ]);

    return back()->with(
        'success',
        'Contract sent with 60% advance payment setup!'
    );
}
public function approvePayment($paymentId)
{
    $payment = Payment::findOrFail($paymentId);
    $booking = $payment->booking;

    if ($payment->status !== 'Pending') {
        return back()->with('error', 'This payment has already been processed.');
    }

    
        // Mark payment record verified
        $payment->update(['status' => 'Approved']);

        // Update total advance paid historical tracking sum
        $newAdvancePaid = ($booking->advance_paid ?? 0) + $payment->amount;
        
        // DYNAMIC DEDUCTION: Remaining balance is Total Package minus everything paid so far!
        $newRemainingBalance = $booking->total_amount - $newAdvancePaid;

        // Determine booking invoice status flag
        $paymentStatus = ($newRemainingBalance <= 0) ? 'Paid' : 'Partial';

        $booking->update([
            'advance_paid'     => $newAdvancePaid,
            'remaining_amount' => $newRemainingBalance,
            'payment_status'   => $paymentStatus
        ]);
        Mail::to($booking->user->email)
    ->send(new PaymentApprovedMail($booking, $payment));
    

    return back()->with('success', 'Payment verified successfully!');
}
public function rejectPayment(Request $request, $paymentId)
{
    $payment = Payment::findOrFail($paymentId);

    // Only reject pending payments
    if ($payment->status === 'Pending') {

        $payment->update([

            'status' => 'Rejected',

            'rejection_note' =>
                $request->rejection_note

        ]);

        return back()->with(
            'error',
            'Payment has been rejected and marked as invalid.'
        );
    }

    return back()->with(
        'warning',
        'This payment cannot be rejected.'
    );
}
// Add this to your EventManagerController.php
public function recordManualPayment(Request $request, $bookingId) 
{
    $booking = \App\Models\Booking::findOrFail($bookingId);

    // 1. Create the payment record with status 'Approved' immediately
    $payment = \App\Models\Payment::create([
        'booking_id'     => $bookingId,
        'amount'         => $request->amount,
        'payment_method' => 'Cash',
        'transaction_id' => 'CASH-' . time(), // Generates a unique ID for cash
        'status'         => 'Approved' 
    ]);

    // 2. Perform the exact same financial math as your 'approvePayment' function
    $newAdvancePaid = ($booking->advance_paid ?? 0) + $payment->amount;
    $newRemainingBalance = $booking->total_amount - $newAdvancePaid;
    $paymentStatus = ($newRemainingBalance <= 0) ? 'Paid' : 'Partial';

    // 3. Update the booking
    $booking->update([
        'advance_paid'     => $newAdvancePaid,
        'remaining_amount' => $newRemainingBalance,
        'payment_status'   => $paymentStatus
    ]);

    return back()->with('success', 'Manual payment recorded successfully!');
}
// In your ManagerController.php
public function invoice($bookingId)
{
    // Ensure you use ->with('payments') to load the data
    $booking = Booking::with('payments')->findOrFail($bookingId);
    
    return view('manager.invoice', compact('booking'));
}
public function cashPayment(Request $request)
{
    $booking = Booking::findOrFail(
        $request->booking_id
    );

    $amount = intval($request->amount);

    /*
    INSERT PAYMENT HISTORY
    */

    Payment::create([

        'booking_id' => $booking->id,

        'amount' => $amount,

        'payment_method' => 'Cash',

        'transaction_id' => 'CASH-' . rand(1000,9999),

        'status' => 'Approved',

        'verified_by_manager' => auth()->id()

    ]);

    /*
    UPDATE BOOKING TOTALS
    */

    $newAdvance =
        intval($booking->advance_paid ?? 0)
        + $amount;

    $remaining =
        intval($booking->total_amount)
        - $newAdvance;

    $status = 'Partial';

    if ($remaining <= 0) {

        $remaining = 0;

        $status = 'Paid';
    }

    $booking->update([

        'advance_paid' => $newAdvance,

        'remaining_amount' => $remaining,

        'payment_status' => $status

    ]);

    return back()->with(
        'success',
        'Cash payment added successfully!'
    );
}
public function attendance()
{
    $attendance = StaffAttendance::with([
        'staff',
        'booking'
    ])->latest()->get();

    return view(
        'manager.attendance',
        compact('attendance')
    );
}

}