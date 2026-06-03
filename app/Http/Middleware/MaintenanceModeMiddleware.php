<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class MaintenanceModeMiddleware
{
    public function handle($request, Closure $next)
    {
        $isMaintenance = \App\Models\Setting::where('key', 'maintenance_mode')->value('value');

        if ($isMaintenance == 'on') {
            // Updated Logic: All restricted roles (Clients, Managers, Owners) can browse but not save
            $restrictedRoles = ['client', 'event_manager', 'venue_owner'];

            if (Auth::check() && in_array(Auth::user()->role, $restrictedRoles)) {
                // If they try to submit a form (POST, PUT, DELETE), block it
                if (!$request->isMethod('get')) {
                    return back()->with('error', 'The system is in Read-Only mode. Please wait until maintenance is complete.');
                }
            }
        }

        // Admin always has full access
        return $next($request);
    }
}