<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Venue;

class EventController extends Controller
{
    /**
     * Display the list of events and the dropdown for venues.
     */
    public function venues()
    {
        // Fetch events with their linked venue data
        $events = Event::with('venue')->get();
        
        // Fetch all venues for the "Select Venue" dropdown in the modal
        $venues = Venue::all(); 
        
        return view('admin.events', compact('events', 'venues'));
    }

    /**
     * Store a newly created event in the database.
     */
    public function store(Request $request)
    {
        // 1. Validate the input
        $request->validate([
            'event_name' => 'required|string|max:255',
            'client_name' => 'required|string|max:255',
            'event_date' => 'required|date',
            'venue_id' => 'required|exists:venues,id', // Ensures the venue actually exists
        ]);

        // 2. Create the Event
        Event::create([
            'event_name' => $request->event_name,
            'client_name' => $request->client_name,
            'event_date' => $request->event_date,
            'venue_id' => $request->venue_id,
            'status' => 'Pending', // Default status for new events
        ]);

        // 3. Redirect back with success message
        return redirect()->back()->with('success', 'New event has been scheduled!');
    }

    /**
     * Remove the specified event from the database.
     */
    public function destroy($id)
    {
        $event = Event::findOrFail($id);
        $event->delete();

        return redirect()->back()->with('success', 'Event deleted successfully!');
    }
}