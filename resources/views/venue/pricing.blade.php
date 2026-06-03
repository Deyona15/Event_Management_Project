@extends('layouts.venue_owner')

@section('owner_content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <h1 class="h3 mb-0 text-gray-800">Pricing & Special Offers</h1>
        <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addOfferModal">
            <i class="fas fa-plus fa-sm text-white-50"></i> Create New Offer
        </button>
    </div>

    <div class="row">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Standard Base Price</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">₹{{ number_format($venue->price, 2) }} / Day</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tag fa-2x text-gray-300"></i>
                        </div>
                    </div>
                    <small class="text-muted">Approved by Admin on {{ $venue->updated_at->format('d M Y') }}</small>
                </div>
            </div>
        </div>

        <div class="col-xl-8 col-md-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-white">
                    <h6 class="m-0 font-weight-bold text-primary">Active & Scheduled Offers</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Offer Name</th>
                                    <th>Discount</th>
                                    <th>Validity Period</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($offers as $offer)
                                <tr>
                                    <td>{{ $offer->offer_name }}</td>
                                    <td>
                                        <span class="badge bg-info text-white">
                                            {{ $offer->discount_type == 'percentage' ? $offer->discount_value.'%' : '₹'.$offer->discount_value }} OFF
                                        </span>
                                    </td>
                                    <td>{{ date('d M', strtotime($offer->start_date)) }} - {{ date('d M', strtotime($offer->end_date)) }}</td>
                                    <td>
                                        @php
                                            $today = date('Y-m-d');
                                        @endphp
                                        @if($today >= $offer->start_date && $today <= $offer->end_date)
                                            <span class="text-success font-weight-bold"><i class="fas fa-circle fa-sm"></i> Live</span>
                                        @else
                                            <span class="text-muted italic">Scheduled</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form action="{{ route('venue.offers.destroy', $offer->id) }}" method="POST" onsubmit="return confirm('Delete this offer?')">
                                            @csrf 
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No offers created yet.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addOfferModal" tabindex="-1" aria-labelledby="offerModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('venue.offers.store') }}" method="POST">
                @csrf
                
                <input type="hidden" name="venue_id" value="{{ $venue->id }}">

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="offerModalLabel">Create Seasonal Offer</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Offer Name</label>
                        <input type="text" name="offer_name" class="form-control" placeholder="e.g. Wedding Season Sale" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">Discount Type</label>
                            <select name="discount_type" class="form-select">
                                <option value="percentage">Percentage (%)</option>
                                <option value="flat">Flat Amount (₹)</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">Value</label>
                            <input type="number" name="discount_value" class="form-control" required min="1">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">Start Date</label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">End Date</label>
                            <input type="date" name="end_date" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Publish Offer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection