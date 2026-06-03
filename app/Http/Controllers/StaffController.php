<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Booking;
use App\Models\User;
use App\Models\StaffAttendance;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

use Carbon\Carbon;

class StaffController extends Controller
{
    // 1. Dashboard: Overview of work
 public function dashboard()
{
    $staffId = Auth::id();

    $today = Carbon::today()->toDateString();

    // STAFF EVENT CONDITION
    $matchStaffColumns = function($query) use ($staffId) {

        $query->where('staff1_id', $staffId)
              ->orWhere('staff2_id', $staffId);

    };

    /*
    ASSIGNED EVENTS COUNT
    */

    $assignedEventsCount = Booking::where($matchStaffColumns)

        ->where('status', 'scheduled')

        ->where('booking_date', '>=', $today)

        ->count();

    /*
    PENDING TASKS
    */

    $pendingTasks = Booking::where($matchStaffColumns)

        ->where('status', 'scheduled')

        ->where('booking_date', '>=', $today)

        ->count();

    /*
    COMPLETED TASKS
    */

    $completedTasks = Booking::where($matchStaffColumns)

        ->where(function($query) use ($today) {

            $query->where('status', 'completed')

                  ->orWhere('booking_date', '<', $today);

        })

        ->count();

          /*
    TODAY TASKS
    */

    $todayTasks = Booking::where($matchStaffColumns)

        ->whereDate('booking_date', $today)

        ->where('status', 'scheduled')

        ->where('quotation_status', 'Accepted')

        ->whereIn('payment_status', ['Partial', 'Paid'])

        ->with(['venue', 'user'])

        ->get();
    /*
UPCOMING EVENT REMINDERS
*/

$events = Booking::where($matchStaffColumns)

    ->whereIn('status', ['scheduled', 'Approved'])

    ->where('quotation_status', 'Accepted')

    ->whereIn('payment_status', ['Partial', 'Paid'])

    ->with('venue')

    ->get();

$reminders = [];


foreach ($events as $event) {

    $eventDate = Carbon::parse($event->booking_date);

    $todayDate = Carbon::today();

    $daysLeft = $todayDate->diffInDays(
        $eventDate,
        false
    );

    if (
        $daysLeft == 2 ||
        $daysLeft == 1 ||
        $daysLeft == 0
    ) {

        $reminders[] = [

            'event_type' => $event->event_type,

            'venue' => $event->venue->name ?? 'N/A',

            'location' => $event->venue->city ?? 'N/A',

            'date' => $event->booking_date,

            'time' => $event->event_time_slot ?? 'Not Assigned',

            'arrive_time' =>
                $event->decor_setup_time
                ?? '1 Hour Before Event',

            'days_left' => $daysLeft

        ];
    }
}
// Define the same base query logic used for the cards
    $baseQuery = Booking::where($matchStaffColumns)
        ->whereYear('booking_date', Carbon::now()->year);

    // Fetch grouped counts
    $monthlyData = (clone $baseQuery)
        ->select(
            DB::raw('MONTH(booking_date) as month'),
            'status',
            DB::raw('COUNT(*) as count')
        )
        ->groupBy('month', 'status')
        ->get();

    $assignedData = array_fill(0, 12, 0);
    $pendingData = array_fill(0, 12, 0);
    $completedData = array_fill(0, 12, 0);

    foreach ($monthlyData as $item) {

    $index = $item->month - 1;

    // TOTAL ASSIGNED EVENTS
    $assignedData[$index] += $item->count;

    // PENDING EVENTS
    if (strtolower($item->status) == 'scheduled') {

        $pendingData[$index] += $item->count;

    }

    // COMPLETED EVENTS
    elseif (strtolower($item->status) == 'completed') {

        $completedData[$index] += $item->count;

    }
}

    return view(
        'staff.dashboard',
        compact(
            'assignedEventsCount',
            'pendingTasks',
            'completedTasks',
            'todayTasks',
            'reminders',
            'assignedData', 'pendingData', 'completedData'
        )
    );
}
    // 2. Event Execution Support: Details for a specific event [cite: 13]
// 2. Event Execution Support: Details for a specific event
   public function execution($eventId)
{
    $staffId = Auth::id();

    // Pure Laravel Eager Loading: Load the venue relationship model cleanly!
    $event = Booking::with('venue')->findOrFail($eventId);

    $assignedTask = '';

    // Supervisor staff
    if ($event->staff1_id == $staffId) {
        $assignedTask = $event->supervisor_task;
    }
    // Support staff
    elseif ($event->staff2_id == $staffId) {
        $assignedTask = $event->support_staff_task;
    }
    else {
        abort(403);
    }

    return view('staff.execution', compact('event', 'assignedTask'));
}
    // 3. Events List Method
    public function events()
    {
        $staffId = Auth::id();

        // Query directly without relationship models
        $events = Booking::where(function($query) use ($staffId) {
                $query->where('staff1_id', $staffId)
                      ->orWhere('staff2_id', $staffId);
            })
            ->latest()
            ->get();

        return view('staff.events', compact('events'));
    }
    // 3. Task Management: Global list of all tasks [cite: 12]
 public function tasks()
{
    $staffId = Auth::id();

    // Pure Laravel Eager Loading: Load the assigned bookings along with their venue details automatically
    $tasks = Booking::where(function($query) use ($staffId) {
            $query->where('staff1_id', $staffId)
                  ->orWhere('staff2_id', $staffId);
        })
        ->with(['venue', 'user']) // Automatically binds the venue model properties cleanly
        ->latest()
        ->get();

    return view('staff.tasks', compact('tasks'));
}
    // This method is missing and causing the error
  
    public function profile()
{
    $user = Auth::user(); // Gets the logged-in staff data
    return view('staff.profile', compact('user'));
}

public function updateProfile(Request $request)
{
    $user = Auth::user();

    // 1. Basic Information Update
    $user->name = $request->name;
    $user->email = $request->email;

    // 2. Password Change Logic (Only if they filled out the new password)
    if ($request->filled('new_password')) {
        // Check if old password is correct
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'The old password does not match our records.']);
        }

        // Validate and save new password
        $request->validate([
            'new_password' => 'required|min:8|confirmed',
        ]);

        $user->password = Hash::make($request->new_password);
    }

    $user->save();

    return back()->with('success', 'Profile and security settings updated!');
}
    // 4. Update Status: Action to mark tasks done [cite: 12]
    public function updateStatus(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        $task->update(['status' => $request->status]);
        
        return back()->with('success', 'Status updated to ' . $request->status);
    }
    public function checkIn(Request $request)
{
    $booking = Booking::findOrFail($request->booking_id);

    /*
    SAVE ATTENDANCE
    */

    StaffAttendance::updateOrCreate(

        [
            'booking_id' => $booking->id,
            'staff_id'   => auth()->id()
        ],

        [
            'latitude'      => $request->latitude,
            'longitude'     => $request->longitude,
            'check_in_time' => now(),
            'status'        => 'Present'
        ]
    );

    /*
    FIND ASSIGNED MANAGER
    */

    $manager = User::find($booking->assigned_manager_id);

    /*
    SEND EMAIL TO MANAGER
    */

    if ($manager && $manager->email) {

        Mail::raw(

            auth()->user()->name .
            ' has checked in at the venue for Event ID #' .
            $booking->id .
            ' on ' .
            now()->format('d M Y') .
            ' at ' .
            now()->format('h:i A'),

            function ($message) use ($manager) {

                $message->to($manager->email)
                        ->subject('Staff Arrival Notification');

            }
        );
    }

    return back()->with(
        'success',
        'Checked in successfully! Manager notified.'
    );
}
}