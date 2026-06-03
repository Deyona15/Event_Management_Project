@extends('layouts.public')

@section('content')

<style>
    .contact-section, .contact-section * {
        font-family: 'Poppins', 'Segoe UI', Roboto, Helvetica, Arial, sans-serif !important;
    }
</style>

<div class="container contact-section">
    <div class="row">

        <div class="col-md-4 contact-info">
            <h3>Get In Touch</h3>
            <p><strong>Address:</strong> {{ $siteSettings['site_name'] ?? 'Event MS' }}</p>
            <p><strong>Phone:</strong> +91 XXXXXXXXXX</p>
            <p><strong>Email:</strong> 
                <a href="mailto:{{ $siteSettings['contact_email'] ?? 'info@eventms.com' }}">
                    {{ $siteSettings['contact_email'] ?? 'info@eventms.com' }}
                </a>
            </p>
            <p><strong>Working Hours:</strong> Mon - Sat (9AM - 7PM)</p>
        </div>

        <div class="col-md-6 col-md-offset-1">
            <div class="contact-form">
                <h3>Send Us a Message</h3>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf 
                    <div class="form-group">
                        <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                    </div>

                    <div class="form-group">
                        <input type="email" name="email" class="form-control" placeholder="Email Address" required>
                    </div>

                   <div class="form-group">
    <input type="tel"
           name="phone"
           class="form-control"
           placeholder="Phone Number"
           required
           pattern="[6-9]{1}[0-9]{9}"
           maxlength="10"
           minlength="10"
           title="Enter a valid 10-digit mobile number starting with 6, 7, 8, or 9">
</div>

                    <div class="form-group">
                        <select name="event_type" id="event_type" class="form-control" required onchange="checkOther(this)">
                            <option value="">Select Event Type</option>
                            <option value="Wedding">Wedding</option>
                            <option value="Birthday">Birthday</option>
                            <option value="Corporate Event">Corporate Event</option>
                            <option value="Conference">Conference</option>
                            <option value="Award Function">Award Function</option>
                            <option value="Product Launch">Product Launch</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="mb-4" id="other_event_div" style="display: none;">
                        <label class="form-label"><b>Please specify the Event:</b></label>
                        <input type="text" name="other_event_name" id="other_event_name" class="form-control" placeholder="e.g. Engagement, Reunion, etc.">
                    </div>

                    <div class="form-group">
                        <input type="date" name="event_date" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <textarea name="message" class="form-control" rows="4" placeholder="Your Message" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function checkOther(select) {
        var otherDiv = document.getElementById('other_event_div');
        if (select.value === 'Other') {
            otherDiv.style.display = 'block';
            document.getElementById('other_event_name').setAttribute('required', 'required');
        } else {
            otherDiv.style.display = 'none';
            document.getElementById('other_event_name').removeAttribute('required');
        }
    }
</script>

@endsection