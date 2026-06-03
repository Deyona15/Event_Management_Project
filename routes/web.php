<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    ProfileController,
    AdminController,
    VenueOwnerController,
    EventController,
    GalleryController,
    ClientController,
    OfferController,
    EventManagerController,
  PublicController,
  ReportController,
  StaffController

};
use App\Http\Controllers\Auth\{
    ForgotPasswordController,
    ResetPasswordController
};

// --- 1. PUBLIC ROUTES ---
Route::get('/', function () { return view('public.home'); });
Route::get('/about', function () { return view('public.about'); });
Route::get('/services', function () { return view('public.services'); });
Route::get('/contact', function(){ return view('public.contact'); });

Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
Route::get('/gallery/{event}', [GalleryController::class, 'show'])->name('gallery.event');

Route::post('/contact/store', [PublicController::class, 'storeContact'])->name('contact.store');

// --- 2. AUTHENTICATED SHARED ROUTES ---
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
   Route::get('/dashboard', function () {

    $user = auth()->user();

    if ($user->role == 'admin') {
        return redirect('/admin/dashboard');
    } 
    elseif ($user->role == 'event_manager') {
        return redirect('/manager/dashboard');
    } 
    elseif ($user->role == 'venue_owner') {
        return redirect('/venue/dashboard');
    } 
    elseif ($user->role == 'staff') {
        return redirect('/staff/dashboard');
    } 
    else {
        return redirect('/client/dashboard');
    }

})->middleware(['auth', 'verified'])->name('dashboard');
});

// --- 3. ADMIN ONLY ROUTES ---
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Core Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // User & Request Management
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/managers/store', [AdminController::class, 'storeManager'])->name('managers.store');
    

    // Legacy/General Requests route (if you still need the combined view)
    Route::get('/requests', [AdminController::class, 'requests'])->name('requests');
    
    // Approval Actions
    Route::get('/approve/{id}', [AdminController::class, 'approve'])->name('approve');
    Route::post('/reject/{id}', [AdminController::class, 'reject'])->name('reject');
  Route::get('/user/delete/{id}', [AdminController::class, 'deleteUser'])->name('user.delete');
    // Event Management
    Route::get('/events', [EventController::class, 'venues'])->name('events');
    Route::post('/events/store', [EventController::class, 'store'])->name('events.store');
    Route::delete('/events/{id}', [EventController::class, 'destroy'])->name('events.destroy');
Route::get( '/events',[AdminController::class, 'events'])->name('events');
Route::post('/events/reassign/{id}', [AdminController::class, 'reassignManager'])->name('events.reassign');


    // Venue Management
    Route::get('/venues', [AdminController::class, 'venues'])->name('venues');
    Route::post('/venue/update/{id}', [AdminController::class, 'updateVenueStatus'])->name('venue.update');
    Route::delete('/venue/destroy/{id}', [AdminController::class, 'destroy'])->name('venues.destroy');
    
    // Note: ensure VenueController is imported if using this resource route
 Route::resource('venues', VenueController::class)->only(['store', 'destroy', 'show']);

    // Reports & Settings
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');

    Route::get('/reports/bookings', [App\Http\Controllers\AdminController::class, 'bookingReport'])
    ->name('reports.bookings');
Route::post('/reassign-manager/{id}', [App\Http\Controllers\AdminController::class, 'reassignManager'])
    ->name('reassign.manager');

    
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::post('/settings/update', [AdminController::class, 'updateSettings'])->name('settings.update');
});

// --- 5. EVENT MANAGER & STAFF ---
Route::middleware(['auth', 'role:event_manager', 'maintenance_mode'])->prefix('manager')->name('manager.')->group(function () {
Route::get('/dashboard', [EventManagerController::class, 'index'])->name('dashboard');
Route::post('/convert-client', [EventManagerController::class, 'convertToClient'])->name('convert.client');
Route::post('/inquiry/reply', [EventManagerController::class, 'sendReply'])->name('reply');

Route::get('/inquiry/{id}/resolve', [EventManagerController::class, 'resolveInquiry'])->name('resolve');
Route::get('/inquiry/{id}/convert-booking', [EventManagerController::class, 'convertToBooking'])->name('convertToBooking');

Route::post('/accept/{id}', [EventManagerController::class, 'accept'])->name('accept');
Route::post('/reject/{id}', [EventManagerController::class, 'reject'])->name('reject');


Route::get('/planning', [EventManagerController::class, 'planning'])->name('planning');
Route::get('/bookings', [EventManagerController::class, 'viewBookings'])->name('bookings.index');
Route::post('/booking/store', [EventManagerController::class, 'storeBooking'])->name('booking.store');

Route::post('/claim/{id}', [EventManagerController::class, 'claimInquiry'])->name('claim');

Route::get('/clients/{id}/workspace', [EventManagerController::class, 'showWorkspace'])
     ->name('clients.workspace');

     // Check if the name inside quotes is EXACTLY 'manager.save_timeline'
Route::post('/save-timeline/{id}', [EventManagerController::class, 'saveTimeline'])
    ->name('save_timeline');

     Route::post('/workspace/update/{id}', [EventManagerController::class, 'updateWorkspace'])->name('workspace.update');
Route::post('/booking/assign/{id}', [EventManagerController::class, 'assignVenueToBooking'])->name('booking.assign');

Route::get('/clients', [EventManagerController::class, 'viewClients'])->name('clients.index');
Route::post('/clients/{id}/toggle', [EventManagerController::class, 'toggleClientStatus'])->name('clients.toggle');
Route::post('/clients/{id}/reset', [EventManagerController::class, 'resetClientPassword'])->name('clients.reset');


// Add this line inside your Manager Route Group
Route::get('/event-workspace/{id}', [EventManagerController::class, 'openWorkspace'])->name('event.workspace');
// Add this line to your manager routes
Route::post('/save-assignments/{id}', [EventManagerController::class, 'saveAssignments'])->name('saveAssignments');
Route::get('/bookings',[EventManagerController::class, 'bookings'])->name('bookings');


Route::get('/quotation/{id}', [EventManagerController::class, 'quotation'])->name('quotation');

Route::post('/save-quotation/{id}',[EventManagerController::class, 'saveQuotation'])->name('saveQuotation');
Route::get('/quotations', [EventManagerController::class, 'quotations'])->name('quotations');
 Route::post('/send-quotation/{id}',[EventManagerController::class, 'sendQuotation'])->name('sendQuotation');
 Route::get('/contract/{id}',[EventManagerController::class, 'viewContract'])->name('viewContract');

 Route::get('/vendor-coordination',[EventManagerController::class, 'vendorCoordination'])->name('vendorCoordination');

Route::post('/vendor-coordination/update/{id}',[EventManagerController::class, 'updateVendorCoordination']) ->name('updateVendorCoordination');


Route::post('/send-contract/{id}',[EventManagerController::class, 'sendContract'])->name('sendContract');

Route::get('/billing', [EventManagerController::class, 'billing'])->name('billing');

Route::get('/invoice/{id}', [EventManagerController::class, 'viewInvoice'])->name('viewInvoice');

    Route::get('/attendance',[EventManagerController::class, 'attendance'])->name('attendance');

Route::post('/update-payment/{id}',[EventManagerController::class, 'updatePayment'])->name('updatePayment');
Route::post('/approve-payment/{id}', [EventManagerController::class, 'approvePayment'])->name('approvePayment');
Route::post('/payment/reject/{id}', [ManagerController::class, 'rejectPayment'])->name('rejectPayment');
Route::post( '/cash-payment',[EventManagerController::class, 'cashPayment'])->name('cashPayment');
Route::post('/record-manual-payment/{id}', [App\Http\Controllers\EventManagerController::class, 'recordManualPayment'])->name('record.manual.payment');
});


// --- 4. VENUE OWNER ROUTES ---
Route::middleware(['auth', 'role:venue_owner', 'maintenance_mode'])->prefix('venue')->name('venue.')->group(function () {
   
    Route::get('/dashboard', [VenueOwnerController::class, 'index'])->name('dashboard');
    
    Route::get('/my-venues', [VenueOwnerController::class, 'myVenues'])->name('my_venues');
    Route::get('/bookings', [VenueOwnerController::class, 'bookings'])->name('bookings');
    Route::post('/bookings/{id}/status', [VenueOwnerController::class, 'updateBookingStatus'])->name('bookings.status');
    
    // --- CALENDAR & AVAILABILITY SECTION ---
    // Main View
    Route::get('/availability/{id?}', [VenueOwnerController::class, 'availability'])->name('availability');
    
    // The API that feeds the "Red", "Yellow", and "Gray" dates to the calendar
    Route::get('/availability-data/{id}', [VenueOwnerController::class, 'getAvailabilityData'])->name('availability.data');
    
    
    // Manual Blocking Actions (Maintenance)
    Route::post('/availability/store', [VenueOwnerController::class, 'storeAvailability'])->name('availability.store');
    Route::delete('/availability/delete/{id}', [VenueOwnerController::class, 'destroyAvailability'])->name('availability.destroy');
    // ---------------------------------------

    // FIXED SECTION: Added {id?} parameter and changed route name to 'offers.index'
    Route::get('/pricing/{id?}', [OfferController::class, 'index'])->name('offers.index');
    Route::post('/offers/store', [OfferController::class, 'store'])->name('offers.store');
    Route::delete('/offers/{id}', [OfferController::class, 'destroy'])->name('offers.destroy');

    Route::get('/invoices', [VenueOwnerController::class, 'invoices'])->name('invoices');

    Route::post('/invoices/mark-as-paid/{id}', [VenueOwnerController::class, 'markAsPaid'])
        ->name('invoices.markAsPaid');
        
    Route::get('/profile', [VenueOwnerController::class, 'profile'])->name('profile');

    Route::post('/profile/update', [VenueOwnerController::class, 'updateProfile'])->name('profile.update');
    
    Route::post('/store', [VenueOwnerController::class, 'store'])->name('store');
    Route::delete('/delete/{id}', [VenueOwnerController::class, 'destroy'])->name('destroy');
    Route::get('/edit/{id}', [VenueOwnerController::class, 'edit'])->name('edit');
    Route::put('/update/{id}', [VenueOwnerController::class, 'update'])->name('update');
    // In routes/web.php inside the 'venue' middleware group:

Route::post('/bookings/{id}/approve', [VenueOwnerController::class, 'approveBooking'])
    ->name('bookings.approve'); // Changed from 'approve_booking'

Route::post('/bookings/{id}/reject', [VenueOwnerController::class, 'updateBookingStatus'])
    ->name('bookings.reject');  // Changed from 'reject_booking'
    Route::post('/submit/{id}', [VenueOwnerController::class, 'submitForApproval'])->name('submit');
    // --- Added Settings Routes ---
    Route::get('/settings', [VenueOwnerController::class, 'settings'])->name('settings');
    Route::post('/settings/update-email', [VenueOwnerController::class, 'updateEmail'])->name('settings.updateEmail');
    Route::post('/settings/update-password', [VenueOwnerController::class, 'updatePassword'])->name('settings.updatePassword');
}); 
// --- 5. STAFF ---
// Change this:
Route::middleware(['auth', 'role:staff'])->prefix('staff')->name('staff.')->group(function () {
    // This line is the problem: it returns the view with NO data
    Route::get('/dashboard', [App\Http\Controllers\StaffController::class, 'dashboard'])->name('dashboard');
Route::get('/events', [App\Http\Controllers\StaffController::class, 'events'])->name('events');
    Route::get('/tasks', [App\Http\Controllers\StaffController::class, 'tasks'])->name('tasks');
        Route::get('/execution/{eventId}', [App\Http\Controllers\StaffController::class, 'execution'])->name('execution');
        Route::post('/tasks/update/{id}', [App\Http\Controllers\StaffController::class, 'updateStatus'])->name('updateStatus');
            Route::post('/checkin', [StaffController::class, 'checkIn'])->name('checkin');
        Route::get('/profile', [StaffController::class, 'profile'])->name('profile');    // Existing route (Keep this)

    // ADD THIS NEW ROUTE (The fix)
    Route::post('/profile', [StaffController::class, 'updateProfile'])->name('profile.update');


});

// --- 6. PASSWORD RECOVERY ---
Route::controller(ForgotPasswordController::class)->group(function() {
    Route::get('forgot-password', 'showLinkRequestForm')->name('password.request');
    Route::post('forgot-password', 'sendResetLinkEmail')->name('password.email');
});

Route::controller(ResetPasswordController::class)->group(function() {
    Route::get('reset-password/{token}', 'showResetForm')->name('password.reset');
    Route::post('reset-password', 'reset')->name('password.update');
});
//ROUTE TO CLIENT
Route::middleware(['auth', 'role:client', 'maintenance_mode'])->prefix('client')->name('client.')->group(function () {
    Route::get('/dashboard', [ClientController::class, 'dashboard'])->name('dashboard');
    Route::get('/venues', [ClientController::class, 'venues'])->name('venues');

    Route::get('/book/{id}', [ClientController::class, 'showBookingForm'])->name('book');
    Route::post('/book/store', [ClientController::class, 'storeBooking'])->name('book.store');

    Route::get('/my_bookings', [ClientController::class, 'myBookings'])->name('my_bookings');

    Route::get('/planning/{id}', [ClientController::class, 'planning'])->name('planning');
    Route::post('/planning/{id}', [ClientController::class, 'savePlanning'])->name('save.planning');
    Route::get('/check-price/{venue_id}/{date}', [ClientController::class, 'checkPrice'])->name('check_price');

    Route::post('/update-preferences', [ClientController::class, 'updatePreferences'])->name('update_preferences');

    // Make sure it is a POST route because the form uses method="POST"

    Route::get('/my-bookings', [ClientController::class, 'myBookings'])->name('my_bookings');
    Route::get('/quotations',[ClientController::class, 'quotations'])->name('quotations');
Route::get('/view-quotation/{id}',[ClientController::class, 'viewQuotation'])->name('viewQuotation');
Route::post( '/save-addons/{id}', [ClientController::class, 'saveAddons'])->name('saveAddons');
Route::post('/quotation/{id}/accept',[ClientController::class, 'acceptQuotation'])->name('acceptQuotation');
Route::post('/quotation/{id}/reject', [ClientController::class, 'rejectQuotation']) ->name('rejectQuotation');
Route::get('/contracts',[ClientController::class, 'contracts'])->name('contracts');

Route::get('/view-contract/{id}', [ClientController::class, 'viewContract'])->name('viewContract');
  
Route::get('/invoices', function () { return view('client.invoices'); })->name('invoices');
Route::get('/profile', [ClientController::class, 'profile'])->name('profile');
Route::post('/profile/update-email', [ClientController::class, 'updateEmail'])->name('profile.email');
Route::post('/profile/update-password', [ClientController::class, 'updatePassword'])->name('profile.password');
    // Client Invoices Routes
Route::get('/invoices', [App\Http\Controllers\ClientController::class, 'invoices'])->name('invoices');
Route::post('/submit-payment/{id}', [App\Http\Controllers\ClientController::class, 'submitPayment'])->name('submitPayment');
});
Route::get('/run-storage-link', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('storage:link');
        return "<h1>Success!</h1><p>The storage link has been created. Your logo should now appear.</p>";
    } catch (\Exception $e) {
        return "Error: " . $e->getMessage();
    }
});
require __DIR__.'/auth.php';