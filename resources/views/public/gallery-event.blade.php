@extends('layouts.public')

@section('content')
<style>
    .gallery-font-override, .gallery-font-override * {
        font-family: 'Poppins', 'Segoe UI', Roboto, Helvetica, Arial, sans-serif !important;
    }
</style>

<div class="container gallery-font-override" style="padding:50px 0;">
    <div class="text-center">
        <h2 style="font-weight:bold;">{{ ucfirst($event) }} Gallery</h2>
        <hr style="width: 60px; border: 2px solid #5e35b1;">
    </div>

    <div class="row gallery-row" style="margin-top:30px;">
        @forelse($images as $key => $image)
            <div class="col-xs-6">
                <div class="thumbnail-wrapper" data-toggle="modal" data-target="#photoModal" onclick="setCarouselTo({{ $key }})">
                    <img src="{{ asset('images/' . $image->image_path) }}" class="img-responsive gallery-grid-img">
                </div>
            </div>
        @empty
            <div class="col-md-12 text-center"><h3>No photos found.</h3></div>
        @endforelse
    </div>
</div>

<div class="modal fade gallery-font-override" id="photoModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-full" role="document">
        <div class="modal-content">
            <button type="button" class="close-view" data-dismiss="modal">&times;</button>
            <div class="modal-body">
                <div id="eventCarousel" class="carousel slide" data-ride="carousel" data-interval="false">
                   <div class="carousel-inner">
    @foreach($images as $key => $image)
        <div class="item {{ $key == 0 ? 'active' : '' }}">
            <img src="{{ asset('images/' . $image->image_path) }}" class="full-view-img">
        </div>
    @endforeach
</div>
                    <a class="left carousel-control" href="#eventCarousel" data-slide="prev">
                        <span class="glyphicon glyphicon-chevron-left"></span>
                    </a>
                    <a class="right carousel-control" href="#eventCarousel" data-slide="next">
                        <span class="glyphicon glyphicon-chevron-right"></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* 1. GRID STYLING */
    .row.gallery-row {
        margin-left: -15px;
        margin-right: -15px;
        display: flex; /* Added flex to ensure equal height behavior */
        flex-wrap: wrap;
    }
    
    /* This creates the gap between the images */
    .gallery-row .col-xs-6 {
        padding: 15px !important; 
    }

    .thumbnail-wrapper {
        width: 100%;
        height: 400px; 
        overflow: hidden;
        background-color: #000; 
        border: none;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .gallery-grid-img {
        width: 100% !important;
        height: 100% !important;
        object-fit: cover; 
        object-position: top; 
        cursor: pointer;
        transition: transform 0.4s ease, opacity 0.3s;
    }

    .gallery-grid-img:hover {
        transform: scale(1.08);
        opacity: 0.9;
    }

    @media (min-width: 768px) {
        .col-xs-6:nth-child(2n+1) { clear: left; }
    }

    /* 2. FULL-SCREEN POPUP STYLING */
    .modal-dialog.modal-full {
        width: 100% !important;
        height: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .modal-content {
        height: 100vh;
        border-radius: 0;
        background-color: rgba(0, 0, 0, 0.95) !important;
        border: none;
        display: flex;
        flex-direction: column;
    }

    .modal-body {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        position: relative;
    }

    .full-view-img {
        max-height: 85vh; 
        max-width: 75vw;   
        width: auto;
        height: auto;
        object-fit: contain;
        z-index: 1;
    }

    .close-view {
        position: absolute;
        top: 20px;
        right: 30px;
        color: white;
        font-size: 50px;
        z-index: 9999;
        background: none;
        border: none;
        opacity: 0.7;
        line-height: 1;
    }
    
    .close-view:hover { opacity: 1; color: #ff3333; }

    .carousel-control.left, 
    .carousel-control.right {
        width: 12% !important; 
        background-image: none !important;
        opacity: 0.6;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10;
    }

    .carousel-control:hover { 
        opacity: 1;
 }
    

    .carousel-control .glyphicon-chevron-left, 
    .carousel-control .glyphicon-chevron-right {
        font-size: 50px !important;
        color: #ffffff !important;
        position: static;
        margin-top: 0;
    }
    

    @media (max-width: 767px) {
        .thumbnail-wrapper { height: 250px; }
        .full-view-img { max-width: 85vw; }
        .carousel-control { width: 15% !important; }
        .gallery-row .col-xs-6 { padding: 8px !important; } /* Smaller gap for mobile */
    }
</style>

<script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

<script>
function setCarouselTo(index) {
    // 1. Find all items in the carousel and remove the 'active' class
    $('#eventCarousel .item').removeClass('active');

    // 2. Find the specific item by its index and make it the only active one
    // eq(index) picks the correct photo from the list (0, 1, 2...)
    $('#eventCarousel .item').eq(index).addClass('active');

    // 3. Now open the modal and tell the carousel to initialize at that index
    $('#eventCarousel').carousel(index);
}
</script>
@endsection