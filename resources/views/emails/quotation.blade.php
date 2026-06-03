<h2>Event Quotation</h2>

<p>Hello {{ $booking->user->name }},</p>

<p>Your quotation has been updated.</p>

<p><strong>Event:</strong> {{ $booking->event_type }}</p>

<p><strong>Date:</strong> {{ $booking->booking_date }}</p>

<p><strong>Total Amount:</strong>
₹{{ number_format($booking->total_amount) }}
</p>

<p>Please login to your dashboard to review the quotation.</p>

<p>Thank you.</p>