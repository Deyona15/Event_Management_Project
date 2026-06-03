<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OfferController extends Controller
{
    /**
     * Display the pricing page or a venue selection list.
     */
    public function index($id = null)
    {
        $user_id = Auth::id();

        // 1. If NO ID is provided, show a selection page listing all owner's venues
        if (!$id) {
            $venues = Venue::where('user_id', $user_id)->get();
            
            // FIXED: Removed the loop redirect. Returning the view directly 
            // allows your Blade template to show a clean 'No Venues Found' message.
            return view('venue.select_for_offers', compact('venues'));
        }

        // 2. If an ID is provided, show the specific pricing page for that venue
        $venue = Venue::where('user_id', $user_id)->where('id', $id)->firstOrFail();

        $offers = Offer::where('venue_id', $venue->id)
                      ->orderBy('created_at', 'desc')
                      ->get();

        return view('venue.pricing', compact('venue', 'offers'));
    }

    /**
     * Store a newly created offer in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'venue_id'       => 'required|exists:venues,id', 
            'offer_name'     => 'required|string|max:255',
            'discount_type'  => 'required|in:percentage,flat',
            'discount_value' => 'required|numeric|min:1',
            'start_date'     => 'required|date',
            'end_date'       => 'required|date|after_or_equal:start_date',
        ]);

        Offer::create([
            'venue_id'       => $validated['venue_id'], 
            'offer_name'     => $validated['offer_name'],
            'discount_type'  => $validated['discount_type'],
            'discount_value' => $validated['discount_value'],
            'start_date'     => $validated['start_date'],
            'end_date'       => $validated['end_date'],
            'is_active'      => 1,
        ]);

        return back()->with('success', 'New offer has been published successfully!');
    }

    /**
     * Remove the specified offer from storage.
     */
    public function destroy($id)
    {
        $offer = Offer::findOrFail($id);
        
        $venue = Venue::where('user_id', Auth::id())->where('id', $offer->venue_id)->first();
        
        if (!$venue) {
            return back()->with('error', 'Unauthorized action.');
        }

        $offer->forceDelete(); 

        return back()->with('success', 'Offer permanently removed!');
    }
}