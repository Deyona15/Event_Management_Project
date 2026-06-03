<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venue;
use App\Models\Booking; 
use App\Models\Invoice; 
use App\Models\User; 
use Illuminate\Support\Facades\Auth;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
 
class VenueOwnerController extends Controller
{
    /**
     * Show the Venue Owner's Dashboard with THEIR specific venues.
     */
    public function index() 
    {
        $ownerId = Auth::id(); 
        
        $venues = Venue::where('user_id', $ownerId)->get(); 
        $totalVenues = $venues->count(); 
        $venueIds = $venues->pluck('id'); 

        // Restored to match standard string value checks
        $pendingCount = Booking::whereIn('venue_id', $venueIds)
                               ->whereIn('status', ['Pending', 'pending', '0'])
                               ->count(); 
                               
        $approvedCount = Booking::whereIn('venue_id', $venueIds)
                                ->whereIn('status', ['Approved', 'approved', 'confirmed', '1'])
                                ->count(); 
        
        $recentRequests = Booking::whereIn('venue_id', $venueIds)
                                 ->with('user')
                                 ->latest()
                                 ->take(5)
                                 ->get(); 
        
        $upcomingEvents = Booking::whereIn('venue_id', $venueIds)
                                 ->whereIn('status', ['Approved', 'approved', 'confirmed', '1'])
                                 ->where('booking_date', '>=', now()->toDateString())
                                 ->orderBy('booking_date', 'asc')
                                 ->get();
        
        return view('venue.dashboard', compact('venues', 'totalVenues', 'pendingCount', 'approvedCount', 'recentRequests', 'upcomingEvents')); 
    }

    /**
     * Store a new venue submission for Admin review.
     */
    public function store(Request $request) 
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'capacity' => 'required|integer',
            'city' => 'required|string',
            'description' => 'nullable|string', 
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('venues', 'public');
        }

        Venue::create([
            'user_id'     => auth()->id(),
            'name'        => $request->name,
            'price'       => $request->price,
            'city'        => $request->city,
            'capacity'    => $request->capacity,
            'description' => $request->description,
            'status'      => 'pending',
            'image'       => $imagePath ?? null,
            'admin_note'  => null,
        ]);

        return back()->with('success', 'Venue submitted for approval!');
    }

    public function myVenues()
    {
        $venues = Venue::where('user_id', auth()->id())
                       ->where('price', '>', 0) 
                       ->get();

        return view('venue.my_venues', compact('venues'));
    }

    public function edit($id)
    {
        $venue = Venue::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        return view('venue.edit_venue', compact('venue'));
    }

    public function update(Request $request, $id)
    {
        $venue = Venue::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'name'     => 'required|string|max:255',
            'location' => 'required|string', 
            'price'    => 'required|numeric',
            'capacity' => 'required|integer',
        ]);

       $venue->update([
    'name'        => $request->name,
    'city'        => $request->location,
    'price'       => $request->price,
    'capacity'    => $request->capacity,
    'description' => $request->description,
    'status'      => 'pending'
]);

        return redirect()->route('venue.my_venues')->with('success', 'Venue updated successfully!');
    }

    public function updateVenueStatus(Request $request, $id) 
    {
        $venue = Venue::findOrFail($id);
        $venue->update([
            'status' => $request->status,
            'admin_note' => $request->admin_note 
        ]);
        return back()->with('success', 'Status updated.');
    }
    
    public function bookings() 
    { 
        $ownerId = Auth::id();
        $bookings = Booking::whereHas('venue', function($query) use ($ownerId) {
            $query->where('user_id', $ownerId);
        })->with(['user', 'venue'])->latest()->get();

        return view('venue.bookings', compact('bookings')); 
    }

    public function settings() { return view('venue.settings'); }

    public function updateEmail(Request $request)
    {
        $request->validate(['email' => 'required|email|unique:users,email,' . auth()->id()]);
        auth()->user()->update(['email' => $request->email]);
        return back()->with('success', 'Email updated successfully!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate(['current_password' => 'required', 'password' => 'required|min:8|confirmed']);
        if (!\Hash::check($request->current_password, auth()->user()->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }
        auth()->user()->update(['password' => \Hash::make($request->password)]);
        return back()->with('success', 'Password updated successfully!');
    }

    public function approveBooking($id)
    {
        $booking = Booking::with('venue')->findOrFail($id);
        
        if ($booking->venue->user_id !== Auth::id()) { 
            return back()->with('error', 'Unauthorized.'); 
        }

        // Standard string mapping to prevent ENUM alignment corruption
        $booking->status = 'Approved';
        $booking->manager_status = 'pending';

        $existingBooking = Booking::where('user_id', $booking->user_id)
            ->whereNotNull('assigned_manager_id')
            ->latest()
            ->first();

        if ($existingBooking && $existingBooking->assigned_manager_id) {
            $booking->assigned_manager_id = $existingBooking->assigned_manager_id;
        } else {
            $manager = User::where('role', 'event_manager')->inRandomOrder()->first();

            if (!$manager) {
                return back()->with('error', 'No event manager found!');
            }

            $booking->assigned_manager_id = $manager->id;
        }

        $booking->save();

        $price = $booking->venue->price ?? 0;

        Invoice::firstOrCreate(
            ['booking_id' => $booking->id],
            [
                'amount'   => $price, 
                'status'   => 'pending',
                'due_date' => now()->addDays(7), 
            ]
        );

        return back()->with('success', 'Booking approved, manager assigned & invoice generated!');
    }

    public function rejectBooking($id)
    {
        $booking = Booking::with('venue')->findOrFail($id);
        
        if ($booking->venue->user_id !== Auth::id()) { 
            return back()->with('error', 'Unauthorized.'); 
        }

        // Updated back to exact clean matching string data string format
        $booking->status = 'Rejected'; 
        $booking->save();

        return back()->with('success', 'Booking has been rejected successfully!');
    }

    public function updateBookingStatus(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);
        $booking->update(['status' => $request->status]);
        return back()->with('success', 'Booking status updated!');
    }

   public function availability($id = null) 
{ 
    $ownerId = Auth::id();

    $venues = Venue::where('user_id', $ownerId)
                    ->where('status', 'approved')
                    ->get();

    $selectedVenue = $id 
        ? Venue::where('id', $id)
                ->where('user_id', $ownerId)
                ->where('status', 'approved')
                ->firstOrFail()
        : $venues->first();

    return view('venue.availability', compact('venues', 'selectedVenue')); 
}
    public function getAvailabilityData($id)
    {
        $approved = DB::table('bookings')
    ->where('venue_id', $id)
    ->whereIn('status', [
        1,
        'Approved',
        'approved',
        'confirmed',
        'Scheduled',
        'scheduled'
    ])
    ->select('booking_date as start', 'event_type as title')
    ->get()
    ->map(function ($b) {
        return [
            'title' => 'RESERVED',
            'start' => $b->start,
            'backgroundColor' => '#dc3545',
            'borderColor' => '#dc3545',
            'allDay' => true
        ];
    });

        $pending = DB::table('bookings')
            ->where('venue_id', $id)
            ->whereIn('status', [0, 'Pending', 'pending'])
            ->select('booking_date as start', 'event_type as title')
            ->get()
            ->map(fn($b) => ['title' => 'PENDING', 'start' => $b->start, 'backgroundColor' => '#ffc107', 'textColor' => '#000', 'allDay' => true]);
        
        return response()->json($approved->merge($pending));
    }

    public function storeAvailability(Request $request) 
    {
        DB::table('availabilities')->insert([
            'venue_id'   => $request->venue_id,
            'event_date' => $request->date,
            'type'       => 'maintenance',
            'created_at' => now(), 'updated_at' => now()
        ]);
        return response()->json(['success' => true]);
    }

    public function destroyAvailability($id) 
    {
        DB::table('availabilities')->where('id', $id)->delete();
        return response()->json(['success' => true]);
    }

    public function blockDate(Request $request)
    {
        $request->validate(['venue_id' => 'required|exists:venues,id', 'booking_date' => 'required|date']);
        Booking::create([
            'venue_id' => $request->venue_id,
            'user_id' => Auth::id(), 
            'booking_date' => $request->booking_date,
            'status' => 'Blocked', 
            'event_type' => 'Maintenance',
        ]);
        return back()->with('success', 'Date blocked.');
    }

    public function pricing($id = null) 
    {
        $ownerId = auth()->id();
        if (!$id) {
            $venues = Venue::where('user_id', $ownerId)->get(); 
            return view('venue.select_for_offers', compact('venues')); 
        }
        $venue = Venue::where('id', $id)->where('user_id', $ownerId)->firstOrFail();
        $offers = \App\Models\Offer::where('venue_id', $venue->id)->get();
        return view('venue.pricing', compact('venue', 'offers'));
    }

    public function submitForApproval($id)
    {
        $venue = Venue::findOrFail($id);
        $venue->status = 'pending';
        $venue->save();
        return back()->with('success', 'Submitted for approval!');
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . auth()->id(),
            'phone' => 'nullable|string|max:20',
        ]);

        $user = auth()->user();
        $user->user_id = auth()->id(); // fallback logic mapping check
        $user->update($request->only(['name', 'email', 'phone']));

        return back()->with('success', 'Profile updated successfully!');
    }

    public function invoices() 
    {
        $invoices = \App\Models\Invoice::whereHas('booking.venue', function($query) {
            $query->where('user_id', auth()->id());
        })
        ->with('booking') 
        ->latest()
        ->get();

        return view('venue.invoices', compact('invoices'));
    }

    public function markAsPaid($id)
    {
        $invoice = Invoice::findOrFail($id);
        
        if ($invoice->booking->venue->user_id !== auth()->id()) {
            return back()->with('error', 'Unauthorized.');
        }

        $invoice->update(['status' => 'paid']);
        
        return back()->with('success', 'Invoice marked as paid!');
    }

    public function profile() 
    {
        $venues = Venue::where('user_id', auth()->id())->get();
        return view('venue.profile', compact('venues'));
    }

    public function destroy($id)
    {
        $venue = Venue::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $venue->delete();
        return redirect()->back()->with('success', 'Venue removed.');
    }                 
}