@extends('layouts.public')

@section('content')
<style>
    .gallery-font-override, .gallery-font-override * {
        font-family: 'Poppins', 'Segoe UI', Roboto, Helvetica, Arial, sans-serif !important;
    }
</style>

<div class="container gallery-font-override" style="padding:60px 0;">

    <div class="text-center mb-5">
        <h2 style="font-weight:bold;">Work Gallery</h2>
        <p>Our memorable event moments.</p>
    </div>

    <div class="row">
        <div class="col-md-4 col-sm-6 mb-4">
            <a href="{{ route('gallery.event', 'wedding') }}" class="gallery-link">
                <div class="gallery-card">
                    <div class="gallery-card-img-wrapper">
                        <img src="{{ asset('images/w1.jpg') }}" alt="Weddings">
                        <div class="view-overlay"><div class="view-btn-circle">View</div></div>
                    </div>
                    <div class="gallery-content">
                        <h4>Weddings</h4>
                        <p>Weddings</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-sm-6 mb-4">
           <a href="{{ route('gallery.event', 'conference') }}" class="gallery-link">
                <div class="gallery-card">
                    <div class="gallery-card-img-wrapper">
                        <img src="{{ asset('images/conference.jpg') }}" alt="Conferences">
                        <div class="view-overlay"><div class="view-btn-circle">View</div></div>
                    </div>
                    <div class="gallery-content">
                        <h4>Conferences</h4>
                        <p>Conference</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-sm-6 mb-4">
            <a href="{{ route('gallery.event', 'birthday') }}" class="gallery-link">
                <div class="gallery-card">
                    <div class="gallery-card-img-wrapper">
                        <img src="{{ asset('images/birthday.jpg') }}" alt="Birthday">
                        <div class="view-overlay"><div class="view-btn-circle">View</div></div>
                    </div>
                    <div class="gallery-content">
                        <h4>Birthday Parties</h4>
                        <p>Birthday</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-sm-6 mb-4">
            <a href="{{ route('gallery.event', 'product') }}" class="gallery-link">
                <div class="gallery-card">
                    <div class="gallery-card-img-wrapper">
                        <img src="{{ asset('images/product.jpg') }}" alt="Product Launch">
                        <div class="view-overlay"><div class="view-btn-circle">View</div></div>
                    </div>
                    <div class="gallery-content">
                        <h4>Product Launch Events</h4>
                        <p>Product</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-sm-6 mb-4">
            <a href="{{ route('gallery.event', 'award') }}" class="gallery-link">
                <div class="gallery-card">
                    <div class="gallery-card-img-wrapper">
                        <img src="{{ asset('images/award.jpg') }}" alt="Awards">
                        <div class="view-overlay"><div class="view-btn-circle">View</div></div>
                    </div>
                    <div class="gallery-content">
                        <h4>Award Functions</h4>
                        <p>Award Events</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-sm-6 mb-4">
            <a href="{{ route('gallery.event', 'happy') }}" class="gallery-link">
                <div class="gallery-card">
                    <div class="gallery-card-img-wrapper">
                        <img src="{{ asset('images/Happy.jpg') }}" alt="Happy Client">
                        <div class="view-overlay"><div class="view-btn-circle">View</div></div>
                    </div>
                    <div class="gallery-content">
                        <h4>Our Happy Clients</h4>
                        <p>Happy Clients</p>
                    </div>
                </div>
            </a>
        </div>
    </div> 
</div>
@endsection