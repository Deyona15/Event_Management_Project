@extends('layouts.client')

@section('client_content')
<div class="container-fluid">
    {{-- Display the error message from the middleware if a booking is blocked --}}
    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm mb-4">
            <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="font-weight-bold">Browse Venues</h3>
        <span class="badge badge-primary">{{ $venues->count() }} Venues Available</span>
    </div>

    {{-- CRITICAL FIX: Define the variable ABOVE the loop --}}
    @php
        $isMaintenance = \App\Models\Setting::where('key', 'maintenance_mode')->value('value') == 'on';
    @endphp

    <div class="row">
        @forelse($venues as $venue)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    
                    <div class="text-center bg-light" style="height: 180px; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                        @if($venue->image)
                            <img src="{{ asset('storage/' . $venue->image) }}" 
                                 alt="{{ $venue->name }}" 
                                 class="w-100 h-100" 
                                 style="object-fit: cover;"
                                 onerror="this.onerror=null;this.src='https://placehold.co/600x400?text=Image+Not+Found';">
                        @else
                            <div>
                                <i class="fas fa-image fa-3x text-muted"></i>
                                <p class="small text-muted mb-0">No Image</p>
                            </div>
                        @endif
                    </div>

                    <div class="card-body">
                        <h5 class="card-title font-weight-bold mb-1">{{ $venue->name }}</h5>
                        <p class="text-muted small"><i class="fas fa-map-marker-alt mr-1"></i> {{ $venue->city }}</p>
                        
                        <div class="mb-3">
                            <span class="h5 font-weight-bold text-primary">₹{{ number_format($venue->price) }}</span>
                            <small class="text-muted">/ Day</small>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="h6 mb-0 font-weight-bold">Approved</span>
                            
                            {{-- Now $isMaintenance is defined and will work here --}}
                            @if($isMaintenance)
                                <button class="btn btn-secondary btn-sm px-3" disabled title="Maintenance in progress">
                                    Maintenance
                                </button>
                            @else
                                <a href="{{ route('client.book', $venue->id) }}" class="btn btn-primary btn-sm px-3">Book Now</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    No approved venues found. Please check back later.
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection