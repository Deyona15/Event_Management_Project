<div style="font-family: Arial, sans-serif; padding: 20px; border: 1px solid #ddd;">
    <h2 style="color: #3498db;">Welcome to EventMS, {{ $user->name }}!</h2>
    <p>Your inquiry has been approved by our Event Manager. We have created a client account for you.</p>
    
    <p><strong>Login Email:</strong> {{ $user->email }}</p>
    <p><strong>Temporary Password:</strong> <span style="background: #eee; padding: 5px;">{{ $password }}</span></p>
    
    <p>You can now log in to track your event planning and payments.</p>
    <a href="http://127.0.0.1:8000/login" style="background: #3498db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Log In Now</a>
</div>