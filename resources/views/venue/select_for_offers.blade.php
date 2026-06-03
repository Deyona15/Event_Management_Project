@extends('layouts.venue_owner')

@section('owner_content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Select Venue to Manage Pricing</h1>
    </div>

    <div class="row">
        @foreach($venues as $v)
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card shadow h-100 border-bottom-primary">
                <div class="card-body">
                    <div class="text-center mb-3">
                        <img src="{{ asset('storage/' . $v->image) }}" class="rounded" style="width: 100%; height: 150px; object-fit: cover;" onerror="this.src='https://via.placeholder.com/150'">
                    </div>
                    <div class="text-center">
                        <h5 class="font-weight-bold text-primary mb-1">{{ $v->name }}</h5>
                        <p class="text-muted small mb-3">Base Price: ₹{{ number_format($v->price, 2) }}</p>
                        
                        <a href="{{ route('venue.offers.index', ['id' => $v->id]) }}" class="btn btn-primary btn-sm btn-block">
                            Manage Pricing & Offers
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection