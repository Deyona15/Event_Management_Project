<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactMessage; // This is the model for your new table

class PublicController extends Controller
{
    public function storeContact(Request $request)
    {
        // 1. Validate the input from your public form
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'event_type' => 'required',
            'event_date' => 'required|date',
            'message' => 'required',
        ]);

        // 2. Save it to the database
        ContactMessage::create($request->all());

        // 3. Go back with a success alert
        return back()->with('success', 'Inquiry sent successfully!');
    }
}