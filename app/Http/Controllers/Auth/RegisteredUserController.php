<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Venue; // Added to support Venue creation
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle registration request
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validation
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'required',
            'role' => 'required|in:client,venue_owner',
            'city' => 'required',
            'password' => ['required', 'string', 'min:8', 'max:15', 'confirmed'],
        ];

        if ($request->role == 'client') {
            $rules['event_type'] = 'required';
            $rules['event_date'] = 'required|date';
            $rules['budget'] = 'required';
            $rules['message'] = 'required';
        } else {
            $rules['venue_name'] = 'required|string|max:255';
            $rules['venue_address'] = 'required|string';
            $rules['verification_doc'] = 'required|file|mimes:jpg,jpeg,png,pdf|max:2048';
        }

        $request->validate($rules);

        // 2. Logic for auto-flagging
        $flag = 0;
        if ($request->role == 'client') {
            if ($request->budget == '₹50,000 - ₹1,00,000' && $request->event_type == 'Wedding') {
                $flag = 1;
            }
            if (strlen($request->message) < 10 || str_contains($request->email, 'test')) {
                $flag = 1;
            }
        }

        // 3. Handle File Upload
        $docPath = null;
        if ($request->hasFile('verification_doc')) {
            $docPath = $request->file('verification_doc')->store('verifications', 'public');
        }

        // 4. Create User (Status 0 = Pending)
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'city' => $request->city,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => 0, 
            'auto_flag' => $flag,
            'event_type' => $request->event_type,
            'event_date' => $request->event_date,
            'budget' => $request->budget,
            'verification_doc' => $docPath,
            'message' => ($request->role == 'venue_owner') 
                        ? "Venue: " . $request->venue_name . " | Address: " . $request->venue_address 
                        : $request->message,
        ]);

        // --- NEW ADDITION: Create Venue record for Owners ---
    /*    if ($request->role == 'venue_owner') {
            Venue::create([
                'user_id' => $user->id,
                'name'    => $request->venue_name, // Fixes "Not Registered"
                'city'    => $request->city,       // Fixes "No City"
               'price'   => $request->budget ?? 0,
             'status'  => 'pending',
            ]);
        }
        // ----------------------------------------------------*/

        // 5. THE FIX: Fire event, then IMMEDIATELY log out and redirect
        event(new Registered($user));

        Auth::logout(); 
        $request->session()->invalidate(); 
        $request->session()->regenerateToken(); 

        return redirect('/login')->with('success', 'Registration successful! Please wait for admin approval.');
    }
}