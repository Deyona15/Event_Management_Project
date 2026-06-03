@extends('layouts.public')

@section('content')
<style>
    .about-header h2, 
    .about-section h3, 
    .about-section h4 {
        font-family: 'Poppins', Arial, sans-serif !important;
        font-weight: 700 !important;
        color: #2D3748;
    }

    .about-header p, 
    .about-section p {
        font-family: 'Poppins', Arial, sans-serif !important;
        font-weight: 400 !important;
        font-size: 15px !important;
        line-height: 1.7 !important;
        color: #4A5568 !important;
    }

    .text-purple {
        color: #7b2ff7 !important;
    }

    .about-img {
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }
</style>

<div class="about-header text-center" style="padding: 40px 0 20px 0;">
    <div class="container">
        <h2>About Us</h2>
        <p style="max-width: 700px; margin: 0 auto;">
            We are a professional event management company dedicated to planning and organizing memorable events for our clients.
        </p>
    </div>
</div>

<div class="container about-section" style="padding-bottom: 60px;">
    <div class="row">
        <div class="col-md-6">
            <img src="{{ asset('images/about1.png') }}" class="img-responsive about-img" alt="about">
        </div>
        <div class="col-md-6">
            <h3 class="text-purple"><center>Who We Are</center></h3>
            <p>
                Our Event Management CRM platform is designed to simplify the process of planning and managing events. 
                It brings together clients, venue owners, and event managers on a single platform, making communication and coordination much easier.
            </p>
            <p>
                Through this system, clients can explore available venues, book suitable locations, plan their events, and manage different services efficiently. 
                By providing a centralized and organized platform, we aim to make event planning smooth, convenient, and stress-free for everyone involved.
            </p>
        </div>
    </div>

    <hr style="margin: 40px 0; border-color: #e2e8f0;">

    <div class="row text-center">
        <div class="col-md-12">
            <h3 style="margin-bottom: 30px;">Why Choose Us</h3>
        </div>
        
        <div class="col-md-4">
            <div class="feature-box" style="padding: 15px;">
                <h4 class="text-purple">Professional Team</h4>
                <p>Our team consists of experienced event managers and trained staff who work together to ensure that every event is organized professionally.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-box" style="padding: 15px;">
                <h4 class="text-purple">Multiple Venues</h4>
                <p>We collaborate with various venue owners to provide a wide range of venue options suitable for weddings, corporate events, and parties.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-box" style="padding: 15px;">
                <h4 class="text-purple">Easy Booking</h4>
                <p>Our system allows clients to easily browse venues, plan their events, and manage bookings through a simple and user-friendly platform.</p>
            </div>
        </div>
    </div>
</div>
@endsection
