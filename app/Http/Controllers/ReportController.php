<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\User;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::query();

        // Filter by Date Range if provided
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('booking_date', [$request->start_date, $request->end_date]);
        }

        // Filter by Event Type if provided
        if ($request->filled('event_type')) {
            $query->where('event_type', $request->event_type);
        }

        // Fetch with relationships to avoid N+1 issues
        $bookings = $query->with(['user', 'venue'])->orderBy('booking_date', 'desc')->get();
        
        // Totals for the summary header
        $totalRevenue = $bookings->sum('total_amount');
        $totalBookings = $bookings->count();

        return view('admin.reports.index', compact('bookings', 'totalRevenue', 'totalBookings'));
    }
}