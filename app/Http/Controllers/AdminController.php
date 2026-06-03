<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Event;
use App\Models\Venue;
use App\Models\Booking;
use App\Models\Setting;
use App\Mail\AccountApprovedMail;
use App\Mail\ManagerCreatedMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
{
     

    $totalUsers = User::where('role', '!=', 'admin')->count();
    $totalClients = User::where('role', 'client')->count();
    $totalVenueOwners = User::where('role', 'venue_owner')->count();
    $totalEventManagers = User::where('role', 'event_manager')->count();


    $scheduledCount = Booking::whereIn('status', [
    'Scheduled',
    'scheduled'
])->count();

$completedCount = Booking::whereIn('status', [
    'Completed',
    'completed'
])->count();

$pendingCount = Booking::whereIn('status', [
    'Pending',
    'pending'
])->count();

$cancelledCount = Booking::whereIn('status', [
    'Cancelled',
    'cancelled',
    'Rejected',
    'rejected'
])->count();


// PAYMENT STATUS COUNTS

$paidCount = Booking::where('payment_status', 'Paid')->count();

$partialCount = Booking::where('payment_status', 'Partial')->count();

$unpaidCount = Booking::where('payment_status', 'Unpaid')->count();


// MONTHLY REVENUE

$revenueRaw = Booking::whereYear('created_at', now()->year)
        ->selectRaw('MONTH(created_at) as month, SUM(total_amount) as total')
        ->groupBy('month')
        ->pluck('total', 'month');
    
    $monthlyRevenue = [];
    for ($i = 1; $i <= 12; $i++) {
        $monthlyRevenue[] = $revenueRaw->get($i, 0);
    }

    // MANAGER WORKLOAD
    $managerWorkload = User::where('role', 'event_manager')
        ->withCount('managedBookings')
        ->get();

        $now = Carbon::now();

$currentMonthDate = Carbon::now();
$nextMonthDate = Carbon::now()->addMonth();

$currentMonthEvents = Booking::whereYear('booking_date', $currentMonthDate->year)
    ->whereMonth('booking_date', $currentMonthDate->month)
    ->count();

$nextMonthEvents = Booking::whereYear('booking_date', $nextMonthDate->year)
    ->whereMonth('booking_date', $nextMonthDate->month)
    ->count();

// Pass these to the compact() function:


    
// Get the last 6 months
$months = collect(range(5, 0))->map(function($i) {
    return now()->subMonths($i)->startOfMonth();
});

$chartLabels = $months->map(fn($date) => $date->format('M Y'))->toArray();

// Get the cumulative count of clients up to the end of each month
$chartData = $months->map(function($date) {
    return User::where('role', 'client')
               ->where('created_at', '<=', $date->endOfMonth())
               ->count();
})->toArray();

    $pendingClientsCount = User::where('role', 'client')->where('status', 0)->count();
    $pendingVenuesCount = User::where('role', 'venue_owner')->where('status', 0)->count();
    
  $totalEvents = Booking::whereIn('status', ['Scheduled', 'scheduled'])->count();
   $totalVenues = Venue::where('status', 'approved')->count();
    $totalBookings = Booking::count();

    // CHANGE: Filter by 'pending' instead of 0
    // This assumes you set status to 'pending' when the owner clicks "Submit for Approval"
    $pendingListings = Venue::where('status', 'pending') 
                            ->where('price', '>', 0) 
                            ->with('owner')
                            ->get();
                            
    
    return view('admin.dashboard', compact(
        'totalUsers', 'totalClients', 'pendingClientsCount', 'pendingVenuesCount',
        'chartLabels', 
        'chartData',
        'totalVenueOwners', 'totalEventManagers', 'totalEvents', 'totalVenues',
        'totalBookings', 'pendingListings','scheduledCount',
    'completedCount',
    'pendingCount',
    'cancelledCount',
    'paidCount',
    'partialCount',
    'unpaidCount',
    'monthlyRevenue',
    'managerWorkload',
    'currentMonthEvents', 
'nextMonthEvents',
'currentMonthDate',
'nextMonthDate'

    ));
}
 public function users(Request $request)
{
    $status = $request->status;
    $search = $request->search;
    $type = $request->type ?? 'client'; 

    $query = User::where('role', '!=', 'admin')->with('venue');

   $type = request('type');
$role = request('role');

$query = User::query();

if ($type == 'event_manager') {

    if ($role == 'staff') {
        $query->where('role', 'staff');
    } else {
        $query->where('role', 'event_manager'); // default = managers
    }

} else {
    $query->where('role', $type);
}

    // CHANGE: If status isn't explicitly 'pending' or 'rejected' via request,
    // show Approved users (status 1) by default.
    if ($status !== null) {
        $query->where('status', $status);
    } else {
        $query->where('status', 1); 
    }

    if ($search) {
        $search = trim($search);
        $query->where(function($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
              ->orWhere('email', 'LIKE', "%{$search}%")
              ->orWhere('phone', 'LIKE', "%{$search}%")
              ->orWhere('city', 'LIKE', "%{$search}%");
        });
    }

    $users = $query->orderBy('created_at', 'desc')->get();

    // Make sure to include 'type' in compact so the Blade knows which tab is active
    return view('admin.users', compact('users', 'type'));
}

    public function ownerManagement()
    {
        $owners = User::where('role', 'venue_owner')->with('venue')->get();
        return view('admin.owners', compact('owners'));
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        if($user->role === 'admin') {
            return back()->with('error', 'Cannot delete admin accounts.');
        }
        $user->delete();
        return back()->with('success', 'Record deleted successfully.');
    }

    public function approve($id)
    {
        $user = User::findOrFail($id);
        $user->status = 1;
        $user->email_verified_at = now();
        
        $user->save();
        return redirect()->back()->with('success', 'User has been approved successfully.');
    }

public function events()
{
    // ALL EVENTS
     Booking::whereIn('status', ['Scheduled', 'scheduled'])
        ->whereDate('booking_date', '<', now()->format('Y-m-d'))
        ->update([
            'status' => 'Completed'
        ]);

    $events = Booking::with([
        'user',
        'venue',
        'manager'
    ])
    ->latest()
    ->get();

    // TOP CARDS

    $totalEvents =
        Booking::count();

   $scheduledEvents = Booking::whereIn('status', [
    'Scheduled',
    'scheduled'
])->count();

   $completedEvents = Booking::where('status', 'Completed')
    ->count();

    $pendingEvents =
        Booking::where('manager_status', 'pending')
        ->count();

  $totalRevenue = \App\Models\Booking::sum('advance_paid');

    // MANAGER WORKLOAD

    $managers = User::where('role', 'event_manager')
        ->get();

    return view(
        'admin.events',
        compact(
            'events',
            'totalEvents',
            'scheduledEvents',
            'completedEvents',
            'pendingEvents',
            'totalRevenue',
            'managers'
        )
    );
}

    public function venues() 
{ 
    // FIX: Show venues that are processed AND have real data
    $venues = Venue::where('price', '>', 0)
                   ->whereIn('status', [1, 2, 'approved', 'rejected', 'pending'])
                   ->orderBy('created_at', 'desc')  
                   ->get(); 

    return view('admin.venues', compact('venues')); 
}


public function reports(Request $request) 
{ 
    $query = Booking::with(['user', 'venue', 'manager']);

    // Apply Filter logic (Optional: add end_date for better range filtering)
    if ($request->filled('start_date') && $request->filled('end_date')) {
        $query->whereBetween('booking_date', [$request->start_date, $request->end_date]);
    }

    $bookings = $query->latest()->get();

    // DYNAMIC STATS: Instead of hardcoded months, we fetch relative to current date
   $currentMonth = Carbon::now();
$nextMonth = Carbon::now()->addMonth();

$currentMonthStats = Booking::whereYear('booking_date', $currentMonth->year)
    ->whereMonth('booking_date', $currentMonth->month)
    ->selectRaw('event_type, COUNT(*) as count')
    ->groupBy('event_type')
    ->get();

$nextMonthStats = Booking::whereYear('booking_date', $nextMonth->year)
    ->whereMonth('booking_date', $nextMonth->month)
    ->selectRaw('event_type, COUNT(*) as count')
    ->groupBy('event_type')
    ->get();

    $totalBookings = $bookings->count();
    $totalRevenue = $bookings->sum('advance_paid');

   return view('admin.reports', compact(
    'bookings',
    'currentMonthStats',
    'nextMonthStats',
    'currentMonth',
    'nextMonth',
    'totalBookings',
    'totalRevenue'
));
}



public function reassignManager(Request $request, $id)
{
    $request->validate(['manager_id' => 'required|exists:users,id']);

    $booking = \App\Models\Booking::findOrFail($id);
    $booking->update([
        'assigned_manager_id' => $request->manager_id,
        'manager_status' => 'pending'
    ]);

    return redirect()->route('admin.events')->with('success', 'Manager reassigned successfully!');
}


    public function settings() { 
        $settings = Setting::pluck('value', 'key')->toArray();
       return view('admin.settings', compact('settings')); 
    }

   public function updateVenueStatus(Request $request, $id)
{
    $venue = Venue::findOrFail($id);
    
    // Ensure your form is passing a non-zero value (1 for Approved, 2 for Rejected)
    $venue->update([
        'status' => $request->status, 
        'admin_note' => $request->admin_note ?? null
    ]);

    // This logic ensures the success message matches the action taken
    $statusText = ($request->status == 'approved') ? 'Approved' : 'Rejected';
    
    return back()->with('success', "Venue has been {$statusText} successfully!");
}

   public function updateSettings(Request $request)
    {
        // 1. Validate the input for security
        $request->validate([
            'admin_email' => 'nullable|email|unique:users,email,' . auth()->id(),
            'password' => 'nullable|min:6|confirmed', // 'confirmed' requires password_confirmation field
            'site_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // 2. Update Admin Login Credentials (User Model)
        $admin = auth()->user();
        
        if ($request->filled('admin_email')) {
            $admin->email = $request->admin_email;
        }

        if ($request->filled('password')) {
            $admin->password = Hash::make($request->password);
        }
        
        $admin->save();

        // 3. Handle the Logo Upload (Setting Model)
        if ($request->hasFile('site_logo')) {
            $file = $request->file('site_logo');
            $filename = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('logos', $filename, 'public');
            
            Setting::updateOrCreate(
                ['key' => 'site_logo'],
                ['value' => $path]
            );
        }

        // --- MAINTENANCE MODE ADDITION ---
        // Manually handle the checkbox state before the generic loop
        $maintenanceStatus = $request->has('maintenance_mode') ? 'on' : 'off';
        Setting::updateOrCreate(
            ['key' => 'maintenance_mode'],
            ['value' => $maintenanceStatus]
        );

        // 4. Handle all other Global Settings (Except specific auth fields)
        $settings = $request->except([
            '_token', 'site_logo', 'admin_email', 'password', 'password_confirmation', 'maintenance_mode'
        ]);

        foreach ($settings as $key => $value) {
            // Only save if value is not null to prevent overwriting with blanks
            if ($value !== null) {
                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value]
                );
            }
        }

        return redirect()->back()->with('success', 'Profile and System Settings updated successfully!');
    }

    public function storeManager(Request $request)
{
   
   $request->validate([
        'name'  => 'required|string|max:25',
        'email' => 'required|email|unique:users,email',
        // Phone must be exactly 10 digits
        'phone' => 'required|digits:10', 
        'role'  => 'required|in:event_manager,staff',
        'city'  => 'required|string|max:30',
        'password' => [
            'required',
            'string',
            'min:6',             // Min 6
            'max:12',            // Max 12
            'regex:/[a-z]/',      // 1 small letter
            'regex:/[A-Z]/',      // 1 capital letter
            'regex:/[0-9]/',      // 1 number
            'regex:/[@$!%*#?&]/', // 1 special character
        ],
    ], [
        'phone.digits'   => 'The phone number must be exactly 10 digits.',
        'password.min'   => 'Password must be at least 6 characters.',
        'password.max'   => 'Password cannot exceed 12 characters.',
        'password.regex' => 'Password must include: 1 Uppercase, 1 Lowercase, 1 Number, and 1 Special character.',
    ]);

    $tempPass = $request->password;

    // 2. Create user ONLY ONCE and assign to $manager
   $manager = \App\Models\User::create([
    'name'     => $request->name,
    'email'    => $request->email,
    'phone'    => $request->phone,
    'password' => \Hash::make($tempPass),
    'role'     => $request->role, // ⭐ THIS IS THE FIX
    'status'   => 1,
]);

Mail::to($manager->email)->send(new ManagerCreatedMail($manager, $tempPass));
    return back()->with('success', 'Manager account created and credentials emailed!!');
}

    public function reject(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->status = 2;
        $user->save();
        return redirect()->back()->with('success', 'User has been rejected.');
    }

    public function destroy($id)
    {
        $venue = Venue::findOrFail($id);
        $venue->delete();
        return back()->with('success', 'Venue deleted successfully');
    }

   public function approveUser($id)
{
    $user = User::findOrFail($id);
    
    // Add 'email_verified_at' => now() here
    $user->update([
        'status' => 1,
        'email_verified_at' => now() 
    ]); 

    \Log::info("Attempting to send approval email to role: " . $user->role);

    try {
        Mail::to($user->email)->send(new AccountApprovedMail($user));
        return back()->with('success', 'Client approved and email sent!');
    } catch (\Exception $e) {
        \Log::error("Mail failed for Client: " . $e->getMessage());
        return back()->with('error', 'Mail Error: ' . $e->getMessage());
    }
}

}