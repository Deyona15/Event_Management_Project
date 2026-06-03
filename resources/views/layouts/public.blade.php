<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Management System</title>

    <link href="{{ asset('bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
        }

        /* 1. NAVBAR: Logo Left, Links Right */
        .navbar-custom {
            background: linear-gradient(90deg, #1e3c72, #7b2ff7);
            padding: 15px 40px;
            position: sticky;
            top: 0;
            z-index: 1000;
            display: flex;
            justify-content: space-between; 
            align-items: center;
        }

        .navbar-custom .logo {
            color: white;
            text-decoration: none;
            font-size: 24px;
            font-weight: bold;
        }

        .navbar-custom .nav-links a {
            color: white;
            text-decoration: none;
            margin-left: 25px;
            font-weight: 500;
            font-size: 17px;
            transition: 0.3s;
        }

        .navbar-custom .nav-links a:hover {
            color: #ffd700;
        }

        /* 2. HERO SECTION */
        .hero {
            height: 90vh;
            background: url("{{ asset('images/event-bg.jpg') }}") center/cover no-repeat;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
        }

        .hero-overlay {
            background: rgba(0, 0, 0, 0.5); 
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .hero h1 {
            font-size: 55px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .hero p {
            font-size: 20px;
            margin-bottom: 30px;
        }

        /* 3. CENTERED BUTTONS */
        .btn-container {
            display: flex;
            gap: 20px;
        }

        .hero-btn {
            padding: 12px 30px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            font-size: 16px;
            transition: 0.3s;
        }

        .btn-learn, .btn-contact {
            background-color: #7b2ff7;
            color: white;
            border: 2px solid white;
        }

        .hero-btn:hover {
            transform: scale(1.05);
            color: #ffd700;
            border-color: #ffd700;
        }

        .services-overlay{
            background: rgba(0,0,0,0.5);
            width:100%;
            height:100%;
            display:flex;
            justify-content:center;
            align-items:center;
            flex-direction:column;
        }

        .services-overlay h1{
            font-size:50px;
            font-weight:bold;
        }

        .services-overlay p{
            font-size:18px;
        }

        /* Services Cards */
        .services-section{
            padding:70px 50px;
            background: #ffffff;
        }

        .service-card{
            background:#fff;
            border-radius:12px;
            overflow:hidden;
            box-shadow:0 5px 15px rgba(0,0,0,0.08);
            transition:0.3s;
            margin-bottom:30px;
        }

        .service-card img{
            width:100%;
            height:220px;
            object-fit:cover;
        }

        .service-card-body{
            padding:20px;
            text-align:center;
        }

        .service-card-body h4{
            font-weight:bold;
            margin-bottom:10px;
        }

        .service-card-body p{
            color:#777;
            font-size:14px;
        }

        .service-card:hover{
            transform:translateY(-8px);
            box-shadow:0 10px 30px rgba(0,0,0,0.15);
        }

        .contact-section{
             padding:70px 0;
             background: #ffffff;
        }

        .contact-info h3{
            margin-bottom:20px;
            font-weight:bold;
        }

        .contact-info p{
            margin-bottom:12px;
            font-size:15px;
        }

        .contact-form{
            background:white;
            padding:30px;
            border-radius:8px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
        }
        
        .gallery-link { text-decoration: none !important; color: inherit; display: block; }

        .gallery-card {
            background: #ffffff;
            border-radius: 15px;
            padding: 15px; 
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05); 
            transition: all 0.4s ease;
            position: relative;
            border: 1px solid #f0f0f0;
            margin-bottom: 30px;
        }

        /* Decorative Three Dots */
        .gallery-card::before {
            content: '...';
            position: absolute;
            top: 2px;
            left: 15px;
            font-size: 24px;
            color: #e0e0e0;
            letter-spacing: 2px;
            line-height: 1;
        }

        /* Fixed Image Wrapper - Ensures 3 in a row look the same */
        .gallery-card-img-wrapper {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            height: 240px; 
            width: 100%;
            background: #f8f8f8;
        }

        .gallery-card img { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
            transition: transform 0.5s ease; 
            display: block; 
        }

        .view-overlay {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(255, 255, 255, 0.25);
            display: flex; justify-content: center; align-items: center;
            opacity: 0; transition: opacity 0.3s ease;
        }

        .view-btn-circle {
            background: white; color: #333; width: 70px; height: 70px; border-radius: 50%;
            display: flex; justify-content: center; align-items: center;
            font-weight: bold; font-size: 14px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .gallery-card:hover { transform: translateY(-8px); box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1); }
        .gallery-card:hover .view-overlay { opacity: 1; }
        .gallery-card:hover img { transform: scale(1.08); }

        .gallery-content { padding: 20px 5px 10px 5px; }
        .gallery-content h4 { font-size: 18px; font-weight: 700; color: #222; margin-bottom: 4px; }
        .gallery-content p { color: #888; font-size: 14px; margin: 0; }

        
        /* NEW LIGHT FOOTER CUSTOM STYLES */
        .footer {
            background-color: #f4f9f5; 
            color: #1a202c;
            padding: 50px 60px 20px 60px;
            border-top: 1px solid #e2e8f0;
        }

        .footer-container {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-column {
            margin-bottom: 25px;
            min-width: 200px;
        }

        .footer-column h5 { 
            margin-bottom: 18px; 
            font-weight: bold; 
            font-size: 16px;
            color: #1a202c;
        }

        .footer-column ul { 
            list-style: none; 
            padding: 0; 
            margin: 0;
        }

        .footer-column ul li { 
            margin-bottom: 10px; 
        }

        .footer-column ul li a { 
            color: #4a5568; 
            text-decoration: none; 
            font-size: 14px;
            transition: color 0.2s ease;
        }

        .footer-column ul li a:hover { 
            color: #7b2ff7; 
        }

        /* Circular social icon rules mimicking reference theme */
        .social-icons-wrapper {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }

        .social-circle-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            background-color: #2d3748; 
            color: #ffffff !important;
            border-radius: 50%;
            text-decoration: none;
            font-size: 14px;
            transition: transform 0.2s, background-color 0.2s;
        }

        .social-circle-btn:hover {
            background-color: #7b2ff7;
            transform: translateY(-2px);
        }

        .footer-bottom { 
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            border-top: 1px solid #cbd5e1; 
            margin-top: 30px; 
            padding-top: 20px; 
            color: #4a5568; 
            font-size: 14px;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
            text-align: left;
        }

        .footer-disclaimer {
            font-size: 12px;
            color: #718096;
            max-width: 550px;
            text-align: right;
            line-height: 1.4;
        }

        @media (max-width: 768px) {
            .footer-bottom {
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }
            .footer-disclaimer {
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="navbar-custom">
    <a href="{{ url('/') }}" class="logo">EventMS</a>
    
    <div class="nav-links">
        <a href="{{ url('/') }}">Home</a>
        <a href="{{ url('/about') }}">About</a>
        <a href="{{ url('/gallery') }}">Gallery</a>
        <a href="{{ url('/services') }}">Services</a>
        <a href="{{ url('/contact') }}">Contact</a>
        <a href="{{ route('login') }}">Login</a>
        <a href="{{ route('register') }}">Register</a>
    </div>
</div>

{{-- This block ensures the Hero image ONLY shows on the homepage --}}
@if(Request::is('/') || Request::is('home'))
<div class="hero">
    <div class="hero-overlay">
        <h1>We Plan Your Event</h1>
        <p>Make Your Events Memorable With Us</p>
        
        <div class="btn-container">
            <a href="{{ url('/about') }}" class="hero-btn btn-learn">Learn More</a>
            <a href="{{ url('/contact') }}" class="hero-btn btn-contact">Contact Us</a>
        </div>
    </div>
</div>
@endif

<div class="container-fluid p-0">
    @yield('content')
</div>

<style>
    /* Force Poppins/modern font styling for the footer area specifically */
    .custom-footer-font, 
    .custom-footer-font * {
        font-family: 'Poppins', 'Segoe UI', Roboto, Helvetica, Arial, sans-serif !important;
    }
</style>

<div class="footer custom-footer-font">
    <div class="footer-container">
        <div class="footer-column">
            <h5>Services</h5>
            <ul>
                <li><a href="#">Wedding Decor</a></li>
                <li><a href="#">Wedding Management</a></li>
                <li><a href="#">Product Launch</a></li>
            </ul>
        </div>
        <div class="footer-column">
            <h5>Pages</h5>
            <ul>
                <li><a href="{{ url('/about') }}">About</a></li>
                <li><a href="{{ url('/gallery') }}">Gallery</a></li>
                <li><a href="{{ url('/contact') }}">Contact</a></li>
            </ul>
        </div>
        <div class="footer-column">
            <h5>Company</h5>
            <ul>
                <li><a href="#">Terms & Conditions</a></li>
                <li><a href="#">Privacy Policy</a></li>
            </ul>
        </div>
        <div class="footer-column">
            <h5>Social Links</h5>
            <div class="social-icons-wrapper">
    <a href="#" class="social-circle-btn" style="display: inline-flex; align-items: center; justify-content: center;">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-instagram" viewBox="0 0 16 16">
            <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.9 3.9 0 0 0-1.417.923A3.9 3.9 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.9 3.9 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.444-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.9 3.9 0 0 0-.923-1.417A3.9 3.9 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599s.453.546.598.92c.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.5 2.5 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.5 2.5 0 0 1-.92-.598 2.5 2.5 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233s.008-2.388.046-3.231c.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92s.546-.453.92-.598c.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92m-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217m0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334"/>
        </svg>
    </a>
    
    <a href="#" class="social-circle-btn" style="display: inline-flex; align-items: center; justify-content: center;">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-whatsapp" viewBox="0 0 16 16">
            <path d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.56 6.56 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592m3.618-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.73.73.007 0 0 0-.529.247c-.182.198-.691.677-.691 1.654s.71 1.916.81 2.049c.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232"/>
        </svg>
    </a>
    
    <a href="#" class="social-circle-btn" style="display: inline-flex; align-items: center; justify-content: center;">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-facebook" viewBox="0 0 16 16">
            <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951"/>
        </svg>
    </a>
</div>
            <div class="app-download-badges">
                <a href="#" class="d-inline-block me-1 mb-2">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Get it on Google Play" height="32">
                </a>
                <a href="#" class="d-inline-block mb-2">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/3/3c/Download_on_the_App_Store_Badge.svg" alt="Download on the App Store" height="32">
                </a>
            </div>
        </div>
    </div>
    
    <div class="footer-bottom">
        <div>
            2026 EventMS | All rights reserved
        </div>
        <div class="footer-disclaimer">
            By continuing past this page, you agree to our Terms of Service, Cookie Policy, and Privacy Policy. All trademarks are properties of their respective owners.
        </div>
    </div>
</div>
<script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</body>
</html>
