<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gallery; 

class GalleryController extends Controller
{
    /**
     * This handles: Route::get('/gallery')
     * It fixes the "Call to undefined method" error.
     */
    public function index()
    {
        // Fetch all images to show on the main gallery page
        $images = Gallery::all(); 

        // Make sure this view exists at resources/views/public/gallery.blade.php
        return view('public.gallery', compact('images'));
    }

    /**
     * This handles: Route::get('/gallery/{event}')
     */
    public function show($event)
    {
        // trim() helps if there are accidental spaces in the URL
        $images = Gallery::where('category', 'LIKE', trim($event))->get();

        return view('public.gallery-event', [
            'event' => $event,
            'images' => $images
        ]);
    }
}