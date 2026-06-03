@extends('layouts.auth')

<div style="position: fixed; top: 0; left: 0; width: 100%; z-index: 9999;">
    @include('layouts.navigation')
</div>

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    /* 1. OVERRIDES GLOBAL AUTH CONTAINER INLAY DEFAULTS TO MAKE ROOM FOR LONGER ARTIFACTS */
    html, body {
        background-color: #f4f6f9 !important;
        height: auto !important;
        min-height: 100% !important;
        overflow-y: auto !important;
    }

    /* FORCES THE MASTER STRUCTURAL ELEMENT WRAPPER FROM THE AUTH LAYOUT FILE TO ALLOW SCROLLING */
    main, .min-vh-100, .vh-100, [class*="auth-container"] {
        height: auto !important;
        min-height: 100vh !important;
        display: block !important; /* Disables flex layout locks causing the clipping */
        padding-top: 0 !important;
        padding-bottom: 0 !important;
    }

    /* 2. OUR CLEAN CONTAINER FOR DISPLAY CENTERING AND NAVBAR GAP */
    .register-viewport-container {
        display: flex !important;
        flex-direction: column !important;
        justify-content: flex-start !important;
        align-items: center !important;
        width: 100% !important;
        min-height: 100vh !important;
        padding-top: 120px !important; /* Safe clearance margin below the navbar */
        padding-bottom: 60px !important;
        box-sizing: border-box !important;
    }

    /* 3. THE FREESTANDING CARD PANEL SETUP */
    .registration-card-wrapper { 
        width: 100% !important;
        max-width: 540px !important; 
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 16px !important;
        padding: 40px 35px !important; 
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05) !important;
        box-sizing: border-box !important;
    }
    
    .fade-in { animation: fadeIn 0.4s ease-in-out; }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Role Option Cards Selection */
    .role-option {
        border: 2px solid #f0f0f0;
        border-radius: 15px;
        padding: 25px 20px;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        cursor: pointer;
        background: #fff;
        margin-bottom: 20px;
    }
    .role-option:hover {
        border-color: #6f42c1;
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(111, 66, 193, 0.08);
    }
    .role-option i { font-size: 2.8rem; color: #6f42c1; margin-bottom: 12px; }
    .role-option h5 { font-weight: 700; color: #333; margin-bottom: 5px; }

    #registration-form-section { display: none; }
    
    .btn-register {
        background: #6f42c1;
        color: #ffffff;
        border: 2px solid #5634a1;
        border-radius: 8px;
        padding: 14px;
        font-weight: 700;
        width: 100%;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 15px;
    }
    .btn-register:hover {
        background: #ffffff;
        color: #6f42c1;
        border: 2px solid #6f42c1;
    }

    .back-link-container { margin-top: 20px; text-align: center; }
    .back-to-selection {
        color: #666;
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }
    .back-to-selection:hover { color: #6f42c1; }

    .form-control { border-radius: 8px; padding: 12px; border: 1px solid #dee2e6; background-color: #fff; }
    .form-label { font-size: 0.8rem; font-weight: 700; color: #444; margin-bottom: 5px; }
    
    .verification-box {
        background: #f8f9fa;
        border: 1px dashed #6f42c1;
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 15px;
    }
</style>

<div class="register-viewport-container">
    
    <div class="registration-card-wrapper">
        
        <div class="text-center mb-4">
            <h4 class="fw-bold text-dark m-0">EventMS</h4>
        </div>

        <div id="role-selection-section" class="fade-in">
            <div class="text-center mb-4">
                <h5 class="fw-bold">Create your account</h5>
                <p class="text-muted">How would you like to use EventMS?</p>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="role-option text-center" onclick="startRegistration('client')">
                        <i class="fas fa-calendar-check"></i>
                        <h5>Client</h5>
                        <p class="text-muted small m-0">I want to book an event</p>
                    </div>
                </div>
                <div class="col-12">
                    <div class="role-option text-center" onclick="startRegistration('venue_owner')">
                        <i class="fas fa-hotel"></i>
                        <h5>Venue Owner</h5>
                        <p class="text-muted small m-0">I want to list a venue</p>
                    </div>
                </div>
            </div>
        </div>

        <div id="registration-form-section" class="fade-in">
            <div class="text-center mb-4">
                <h5 class="fw-bold">Registering as <span id="display-role-name" class="text-primary"></span></h5>
                <p class="text-muted small" id="safety-note" style="display:none;">Admin will verify your documents before approval.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger py-2 border-0 shadow-sm mb-4">
                    <ul class="mb-0 small" style="color:red;">
                        @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" autocomplete="new-password">
                @csrf
                <input type="hidden" name="role" id="role_hidden_input">

                <div class="mb-3">
    <label class="form-label text-uppercase">Full Name</label>

    <input type="text" 
           name="name" 
           value="{{ old('name') }}" 
           class="form-control" 
           placeholder="Enter Name"
           pattern="[A-Za-z\s]{3,25}"
           minlength="3"
           maxlength="25"
           title="Name should contain only letters and spaces"
           oninput="this.value=this.value.replace(/[^A-Za-z\s]/g,'')"
           required 
           autofocus>
</div>

<div class="mb-3">
    <label class="form-label text-uppercase">Email Address</label>

    <input type="email" 
           name="email" 
           id="user_email_field"
           value="{{ old('email') }}" 
           class="form-control" 
           placeholder="Enter Email"
           pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.com$"
           title="Email must end with .com"
           maxlength="50"
           required 
           autocomplete="one-time-code"
           readonly
           onfocus="this.removeAttribute('readonly');"
           oninput="this.value=this.value.toLowerCase()">
</div>
               <div class="mb-3">
    <label class="form-label text-uppercase">Phone Number</label>
    <input type="tel" 
           name="phone" 
           value="{{ old('phone') }}" 
           class="form-control" 
           placeholder="Phone Number"
           pattern="[0-9]{10}"
           maxlength="10"
           title="Phone number must be exactly 10 digits"
           oninput="this.value=this.value.replace(/[^0-9]/g,'')"
           required>
</div>

                <div id="client_fields" style="display:none;">
                    <div class="mb-3">
                        <label class="form-label text-uppercase">Event Type</label>
                        <select name="event_type" class="form-control client-input">
                            <option value="">Select Event</option>
                            <option>Wedding</option><option>Conference</option>
                            <option>Birthday Party</option><option>Product Launch</option>
                            <option>Corporate Event</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-uppercase">Event Date</label>
                        <input type="date" name="event_date" id="event_date" class="form-control client-input">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-uppercase">Budget Range</label>
                        <select name="budget" class="form-control client-input">
                            <option value="">Select Budget</option>
                            <option>₹50,000 - ₹1,00,000</option>
                            <option>₹1,00,000 - ₹5,00,000</option>
                            <option>₹5,00,000 - ₹10,00,000</option>
                            <option>Above ₹10,00,000</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-uppercase">Purpose / Message</label>
                        <textarea name="message" rows="2" class="form-control client-input">{{ old('message') }}</textarea>
                    </div>
                </div>

                <div id="venue_fields" style="display:none;">
                    <div class="mb-3">
                        <label class="form-label text-uppercase">Business / Venue Name</label>
                        <input type="text" name="venue_name" value="{{ old('venue_name') }}" class="form-control venue-input" placeholder="e.g. Amrith Garden">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-uppercase">Venue Address</label>
                        <textarea name="venue_address" rows="2" class="form-control venue-input" placeholder="Full address of the venue"></textarea>
                    </div>

                    <div class="verification-box">
                        <label class="form-label text-uppercase">ID Verification (Safety Proof)</label>
                        <p class="text-muted extra-small mb-2" style="font-size: 0.75rem;">Upload ID card or Business license (JPG/PDF)</p>
                        <input type="file" name="verification_doc" class="form-control venue-input" style="font-size: 0.8rem;">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label text-uppercase">City</label>
                    <input type="text" name="city" value="{{ old('city') }}" class="form-control" required>
                </div>

                <div class="row">
    <div class="col-6 mb-3">
        <label class="form-label text-uppercase">Password</label>
        <input type="password" 
               name="password" 
               id="password"
               class="form-control" 
               required
               minlength="8"
               maxlength="15"
               pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,15}$"
               title="Password must contain uppercase, lowercase, number and special character"
               autocomplete="new-password">
    </div>

    <div class="col-6 mb-3">
        <label class="form-label text-uppercase">Confirm</label>
        <input type="password" 
               name="password_confirmation" 
               id="confirm_password"
               class="form-control" 
               required
               minlength="8"
               maxlength="15"
               autocomplete="new-password"
               oninput="checkPasswordMatch()">
    </div>
</div>

                <button type="submit" class="btn-register">
                    Register <i class="fas fa-arrow-right ms-2"></i>
                </button>
            </form>

            <div class="back-link-container">
                <span class="back-to-selection" onclick="showRoles()">
                    <i class="fas fa-chevron-left me-1"></i> Changed your mind? Back to Selection
                </span>
            </div>
        </div>

        <div class="text-center mt-4">
            Already have an account? <a href="{{ route('login') }}" class="text-decoration-none fw-bold" style="color: #6f42c1;">Login</a>
        </div>
    </div>
</div>

<script>
    function startRegistration(role) {
        document.getElementById('role-selection-section').style.display = 'none';
        document.getElementById('registration-form-section').style.display = 'block';
        document.getElementById('role_hidden_input').value = role;
        document.getElementById('display-role-name').innerText = role === 'client' ? 'Client' : 'Venue Owner';

        const clientDiv = document.getElementById("client_fields");
        const venueDiv = document.getElementById("venue_fields");
        const safetyNote = document.getElementById("safety-note");
        const clientInputs = document.querySelectorAll(".client-input");
        const venueInputs = document.querySelectorAll(".venue-input");

        if (role === "venue_owner") {
            clientDiv.style.display = "none";
            venueDiv.style.display = "block";
            safetyNote.style.display = "block";
            venueInputs.forEach(i => i.required = true);
            clientInputs.forEach(i => i.required = false);
        } else {
            clientDiv.style.display = "block";
            venueDiv.style.display = "none";
            safetyNote.style.display = "none";
            clientInputs.forEach(i => i.required = true);
            venueInputs.forEach(i => i.required = false);
        }
    }

    function showRoles() {
        document.getElementById('role-selection-section').style.display = 'block';
        document.getElementById('registration-form-section').style.display = 'none';
    }

    let today = new Date();
    today.setDate(today.getDate() + 1);
    let minDate = today.toISOString().split('T')[0];
    document.getElementById("event_date").setAttribute("min", minDate);

    window.onload = function() {
        @if($errors->any())
            startRegistration("{{ old('role', 'client') }}");
        @endif

        const emailField = document.getElementById('user_email_field');
        setTimeout(() => {
            if (emailField && !emailField.getAttribute('value')) {
                emailField.value = '';
            }
        }, 50);
    };
    function checkPasswordMatch() {
    let password = document.getElementById("password").value;
    let confirmPassword = document.getElementById("confirm_password");

    if (password !== confirmPassword.value) {
        confirmPassword.setCustomValidity("Passwords do not match");
    } else {
        confirmPassword.setCustomValidity("");
    }
}
</script>
@endsection