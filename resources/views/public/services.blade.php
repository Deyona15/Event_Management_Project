@extends('layouts.public')

@section('content')
<style>
    .services-font-override, .services-font-override * {
        font-family: 'Poppins', 'Segoe UI', Roboto, Helvetica, Arial, sans-serif !important;
    }
</style>

<div class="container services-font-override" style="padding:60px 0;">
    <div class="text-center mb-5">
        <h2 style="font-weight:bold;">Our Service Catalog</h2>
        <p class="text-muted">Explore our professional event services and transparent pricing.</p>
    </div>

    <div class="services-section">
        <div class="container">
            <div class="row g-4"> 

                <div class="col-md-4">
                    <div class="service-card shadow-sm border-0 rounded-3 overflow-hidden h-100">
                        <div class="position-relative">
                            <img src="{{ asset('images/event.jpg') }}" class="img-fluid w-100">
                            <span class="badge bg-primary position-absolute top-0 end-0 m-2 px-3 py-2">Starts at ₹15,000</span>
                        </div>
                        <div class="service-card-body p-3">
                            <h5 class="fw-bold">Event Management</h5>
                            <p class="small text-muted mb-3">Organized, efficient, creative, professional</p>
                            <hr>
                            <ul class="list-unstyled small mb-3">
                                 <li><span class="text-success me-2">&#10003;</span>Full Planning</li>
                                <li><span class="text-success me-2">&#10003;</span>Vendor Coordination</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="service-card shadow-sm border-0 rounded-3 overflow-hidden h-100">
                        <div class="position-relative">
                            <img src="{{ asset('images/catering.jpg') }}" class="img-fluid w-100">
                            <span class="badge bg-primary position-absolute top-0 end-0 m-2 px-3 py-2">₹500 / Plate</span>
                        </div>
                        <div class="service-card-body p-3">
                            <h5 class="fw-bold">Catering Services</h5>
                            <p class="small text-muted mb-3">Delicious, customizable, fresh, reliable</p>
                            <hr>
                            <ul class="list-unstyled small mb-3">
                                <li><span class="text-success me-2">&#10003;</span>Veg & Non-Veg</li>
                                <li><span class="text-success me-2">&#10003;</span>Custom Menu</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="service-card shadow-sm border-0 rounded-3 overflow-hidden h-100">
                        <div class="position-relative">
                            <img src="{{ asset('images/photograpy.jpg') }}" class="img-fluid w-100">
                            <span class="badge bg-primary position-absolute top-0 end-0 m-2 px-3 py-2">Starts at ₹25,000</span>
                        </div>
                        <div class="service-card-body p-3">
                            <h5 class="fw-bold">Event Photographer</h5>
                            <p class="small text-muted mb-3">Creative, candid, reliable, professional</p>
                            <hr>
                            <ul class="list-unstyled small mb-3">
                                <li><span class="text-success me-2">&#10003;</span>Candid Shots</li>
                                <li><span class="text-success me-2">&#10003;</span>Digital Album</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="service-card shadow-sm border-0 rounded-3 overflow-hidden h-100">
                        <div class="position-relative">
                            <img src="{{ asset('images/party.jpg') }}" class="img-fluid w-100">
                            <span class="badge bg-primary position-absolute top-0 end-0 m-2 px-3 py-2">Starts at ₹10,000</span>
                        </div>
                        <div class="service-card-body p-3">
                            <h5 class="fw-bold">Party Decoration</h5>
                            <p class="small text-muted mb-3">Transform your space and celebrate in style</p>
                            <hr>
                            <ul class="list-unstyled small mb-3">
                                <li><span class="text-success me-2">&#10003;</span>Floral Themes</li>
                                <li><span class="text-success me-2">&#10003;</span>Lighting Decor</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="service-card shadow-sm border-0 rounded-3 overflow-hidden h-100">
                        <div class="position-relative">
                            <img src="{{ asset('images/cake.jpg') }}" class="img-fluid w-100">
                            <span class="badge bg-primary position-absolute top-0 end-0 m-2 px-3 py-2">Starts at ₹800</span>
                        </div>
                        <div class="service-card-body p-3">
                            <h5 class="fw-bold">Cakes & Desserts</h5>
                            <p class="small text-muted mb-3">Where every slice is happiness, crafted with love</p>
                            <hr>
                            <ul class="list-unstyled small mb-3">
                                <li><span class="text-success me-2">&#10003;</span>Custom Flavors</li>
                                <li><span class="text-success me-2">&#10003;</span>Eggless Available</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="service-card shadow-sm border-0 rounded-3 overflow-hidden h-100">
                        <div class="position-relative">
                            <img src="{{ asset('images/Hall.jpg') }}" class="img-fluid w-100">
                            <span class="badge bg-primary position-absolute top-0 end-0 m-2 px-3 py-2">Starts at ₹50,000</span>
                        </div>
                        <div class="service-card-body p-3">
                            <h5 class="fw-bold">Hall Booking</h5>
                            <p class="small text-muted mb-3">Versatile, convenient, affordable, spacious</p>
                            <hr>
                            <ul class="list-unstyled small mb-3">
                                <li><span class="text-success me-2">&#10003;</span>500+ Capacity</li>
                                <li><span class="text-success me-2">&#10003;</span>Full A/C</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

{{-- Custom style rules --}}
<style>
    .service-card { transition: transform 0.3s; background: #fff; border: none !important; }
    .service-card:hover { transform: translateY(-10px); }
    .service-card img { height: 220px; object-fit: cover; }
    .badge { font-weight: 500; }
</style>

@endsection