<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // 1. Validate credentials and authenticate the user
        $request->authenticate();

        $user = Auth::user();

        /**
         * 2. STATUS CHECK
         * Admins bypass this. Others (Venue Owners/Clients/Managers) must have status == 1.
         * Note: Since you approve managers in the Admin panel, they should have status 1.
         */
        if ($user->role !== 'admin' && $user->status != 1) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $message = ($user->status == 2) 
                ? 'Your account has been rejected.' 
                : 'Your account is pending admin approval.';

            return redirect('/login')->with('error', $message);
        }

        // 3. SUCCESSFUL LOGIN: Regenerate session
        $request->session()->regenerate();

        /**
         * 4. ROLE-BASED REDIRECTS
         */
        if ($user->role == 'admin') {
            return redirect('/admin/dashboard');
        }

        // Updated to match your Event Management Module path
        if ($user->role == 'event_manager') {
            return redirect('/manager/dashboard');
        }

        if ($user->role == 'venue_owner') {
            return redirect('/venue/dashboard');
        }

        if ($user->role == 'staff') {
            return redirect('/staff/dashboard');
        }

        // Default redirect for 'client'
        return redirect('/client/dashboard');
    }

    /**
     * Destroy an authenticated session (Logout).
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}