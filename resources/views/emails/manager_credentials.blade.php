<div style="font-family: Arial; padding: 20px;">
    <h2>Welcome to the Team, {{ $user->name }}!</h2>
    <p>Your Event Manager account has been created. Use the following credentials to log in:</p>
    
    <div style="background: #f4f4f4; padding: 15px; margin: 15px 0;">
        <p><strong>Email ID:</strong> {{ $user->email }}</p>
        <p><strong>Temporary Password:</strong> <span style="color: #e83e8c;">{{ $password }}</span></p>
    </div>

    <p><strong>Note:</strong> For security purposes, please log in and change your password immediately by using the <strong>"Forgot Password"</strong> link on the login page.</p>
    <br>
    <a href="{{ url('/login') }}" style="background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Go to Login Page</a>
</div>