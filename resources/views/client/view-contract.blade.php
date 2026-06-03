@extends('layouts.client')

@section('client_content')

<div class="container py-4">

    <div class="card shadow">

        <div class="card-header bg-dark text-white">
            Event Contract Agreement
        </div>

        <div class="card-body">

            <h4 class="mb-3">Client Details</h4>

            <p>
                <strong>Name:</strong>
                {{ $booking->user->name }}
            </p>

            <p>
                <strong>Email:</strong>
                {{ $booking->user->email }}
            </p>

            <hr>

            <h4 class="mb-3">Event Details</h4>

            <p>
                <strong>Event:</strong>
                {{ $booking->event_type }}
            </p>

            <p>
                <strong>Date:</strong>
                {{ $booking->booking_date }}
            </p>

            <p>
                <strong>Venue:</strong>
                {{ $booking->venue->name ?? 'N/A' }}
            </p>

            <hr>

            <h4 class="mb-3">Assigned Vendors</h4>

            <ul>
                <li>DJ: {{ $booking->assigned_dj }}</li>
                <li>Caterer: {{ $booking->assigned_caterer }}</li>
                <li>Decorator: {{ $booking->assigned_decorator }}</li>
            </ul>

            <hr>

            <h4 class="mb-3">Assigned Staff</h4>

            <ul>
                <li>
    Main Supervisor:
    {{ $booking->staff1->name ?? 'Not Assigned' }}
</li>

<li>
    Support Staff:
    {{ $booking->staff2->name ?? 'Not Assigned' }}
</li>
            </ul>

            <hr>

            <h4 class="mb-3 text-primary">Financial Agreement</h4>

<div class="row">
    <div class="col-md-6">
        <p>
            <strong>Total Event Amount:</strong> 
            <span class="text-dark font-weight-bold">₹{{ number_format($booking->total_amount ?? 0) }}</span>
        </p>
        
        <p class="text-danger">
            <strong>Advance Payment Required (60%):</strong> 
            <strong>₹{{ number_format($booking->advance_required ?? 0) }}</strong>
        </p>

        <p class="text-muted">
            <strong>Remaining Balance Due (40%):</strong> 
            <strong>₹{{ number_format($booking->remaining_amount ?? 0) }}</strong>
        </p>
    </div>
</div>
            <div class="alert alert-info mt-2">
                <i class="fas fa-info-circle"></i> 
                Event booking will be officially confirmed only after the 60% advance payment is received. The remaining 40% payment must be completed after successful event completion.
            </div>

            <hr>    
            <hr>

            <h4 class="mb-3">Cancellation Policy</h4>

            <p>
                Cancellation within 7 days is non-refundable.
            </p>

            <hr>

            <div class="alert alert-success">
                Agreement Active
            </div>

        </div>
    </div>
</div>

@endsection