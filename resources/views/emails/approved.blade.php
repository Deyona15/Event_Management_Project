<div style="font-family: Arial; padding: 20px;">
    <h2>Hello, {{ $user->name }}!</h2>

    @if($user->role == 'client')
        {{-- Use ?? 'Event' to prevent errors if event_type is null --}}
        <p>Your request for a <strong>{{ $user->event_type ?? 'Event' }}</strong> has been approved!</p>
        <p>Location: {{ $user->city ?? 'Not specified' }}</p>
    @elseif($user->role == 'venue_owner')
        <p>Your venue is now active on our platform.</p>
    @endif

    <p>Your account status is now <strong>Approved</strong>. You can log in and start using the platform.</p>
    
    <br>
    <a href="{{ url('/login') }}" style="background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Login Now</a>
</div>