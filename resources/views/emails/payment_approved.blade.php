<h2>Payment Approved</h2>

<p>Hello {{ $booking->user->name }},</p>

<p>Your payment has been verified successfully.</p>

<p>
    <strong>Event:</strong>
    {{ $booking->event_type }}
</p>

<p>
    <strong>Amount Paid:</strong>
    ₹{{ number_format($payment->amount) }}
</p>

<p>
    <strong>Remaining Amount:</strong>
    ₹{{ number_format($booking->remaining_amount) }}
</p>

<p>
    <strong>Status:</strong>
    {{ $booking->payment_status }}
</p>

<p>
    Thank you for choosing Event MS.
</p>