@extends('layouts.admin')

@section('admin_content')
<style>
    /* Modern Dashboard Styling */
    .venue-card {
        background: #fff;
        border-radius: 15px;
        border: 1px solid #e3e6f0;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    .venue-card:hover {
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        border-color: #4e73df;
    }
    
    /* Improved Image Scaling */
    .venue-img-container img {
        width: 100%; 
        height: 140px; 
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #eee;
    }
    
    .no-image-placeholder {
        width: 100%;
        height: 110px;
        background: #f8f9fc;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px dashed #d1d3e2;
    }

    /* Pinned Utilities */
    .utility-float {
        position: absolute;
        top: 12px;
        right: 15px;
        display: flex;
        gap: 8px;
        z-index: 10;
    }
    .btn-circle-light {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #f8f9fc;
        border: 1px solid #d1d3e2;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: 0.2s;
        cursor: pointer;
    }
    .btn-circle-light:hover {
        background: #fff;
        transform: translateY(-2px);
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    
    /* Soft Status Pill Styling */
    .status-pill {
        font-size: 0.7rem;
        font-weight: 800;
        text-transform: uppercase;
        padding: 5px 12px;
        border-radius: 50px;
        display: inline-block;
    }
    .bg-warning-soft { background-color: #fff4e5; color: #ff9800; }
    .bg-success-soft { background-color: #e8f5e9; color: #2e7d32; }
    .bg-danger-soft { background-color: #ffebee; color: #c62828; }
</style>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <h1 class="h3 font-weight-bold text-gray-800 m-0">Venue Management Portal</h1>
        
        <div class="d-flex align-items-center flex-wrap gap-2">
            {{-- Search Field Container with Internal Filter Icon --}}
            <div style="width: 280px; margin-right: 10px;">
                <div class="input-group shadow-sm" style="border-radius: 20px; overflow: hidden;">
                    <span class="input-group-text bg-white border-end-0" style="color: #8898aa; padding-left: 14px; border: 1px solid #ced4da; border-top-left-radius: 20px; border-bottom-left-radius: 20px;">
                        <i class="fas fa-filter"></i>
                    </span>
                    <input type="text" id="venuePortalSearchInput" class="form-control border-start-0" placeholder="Search name, city, or owner..." style="font-size: 0.9rem; padding: 8px 14px 8px 4px; border: 1px solid #ced4da; border-top-right-radius: 20px; border-bottom-right-radius: 20px; box-shadow: none;">
                </div>
            </div>
            
            {{-- Total Venues Counter Badge --}}
            <span class="badge badge-light border px-3 py-2 text-dark shadow-sm" style="border-radius: 20px; font-size: 0.85rem; background-color: #f8f9fa;">
                Total Venues: {{ $venues->count() }}
            </span>
        </div>
    </div>

    {{-- Restored Success Alert from Table Code --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div id="venueCardsGridWrapper">
        @foreach($venues as $venue)
        <div class="venue-card p-3 mb-3 shadow-sm js-venue-card">
            
            <div class="utility-float">
                <button type="button" class="btn-circle-light text-info" data-toggle="modal" data-target="#viewVenue{{ $venue->id }}" title="View Details">
                    <i class="fas fa-eye fa-sm"></i>
                </button>
                <form action="{{ route('admin.venues.destroy', $venue->id) }}" method="POST" onsubmit="return confirm('Delete permanently?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-circle-light text-danger" title="Delete Venue">
                        <i class="fas fa-trash-alt fa-sm"></i>
                    </button>
                </form>
            </div>

            <div class="row align-items-center">
                {{-- Image Section --}}
                <div class="col-md-3 text-center border-right">
                    <div class="venue-img-container mb-2">
                        @if($venue->image)
                            <img src="{{ asset('storage/' . $venue->image) }}" alt="Venue">
                        @else
                            <div class="no-image-placeholder">
                                <i class="fas fa-image text-gray-400 fa-2x"></i>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-md-4 px-4">
                    <h5 class="font-weight-bold text-gray-900 mb-1 js-search-name">{{ $venue->name }}</h5>
                    <div class="text-muted small mb-1">
                        <i class="fas fa-map-marker-alt text-danger mr-1"></i> <span class="js-search-city">{{ $venue->city ?? 'Location N/A' }}</span>
                    </div>
                    <div class="text-muted small">
                        <i class="fas fa-user-circle text-gray-500 mr-1"></i> Owner: <span class="js-search-owner">{{ $venue->owner->name ?? 'Unknown' }}</span>
                    </div>
                    <div class="mt-2">
                        @if($venue->status == 'pending')
                            <span class="status-pill bg-warning-soft border border-warning">Pending Review</span>
                        @elseif($venue->status == 'approved')
                            <span class="status-pill bg-success-soft border border-success">Approved</span>
                        @else
                            <span class="status-pill bg-danger-soft border border-danger">Rejected</span>
                        @endif
                    </div>
                </div>

                <div class="col-md-2 text-center border-left border-right">
                    <div class="h4 font-weight-bold text-primary mb-0">₹{{ number_format($venue->price) }}</div>
                    <div class="text-xs text-uppercase font-weight-bold text-gray-500">Daily Rate</div>
                    <div class="mt-2 small font-weight-bold text-dark">
                        <i class="fas fa-users mr-1"></i> {{ $venue->capacity }} Pax
                    </div>
                </div>

                <div class="col-md-3 text-center pr-4">
                    @if($venue->status == 'pending')
                        <div class="d-flex flex-column">
                            <form action="{{ route('admin.venue.update', $venue->id) }}" method="POST" class="mb-2">
                                @csrf <input type="hidden" name="status" value="approved">
                                <button class="btn btn-success btn-block rounded-pill font-weight-bold shadow-sm">Approve</button>
                            </form>
                            <button class="btn btn-outline-danger btn-block rounded-pill" data-toggle="modal" data-target="#rejectVenue{{ $venue->id }}">Reject</button>
                        </div>
                    @elseif($venue->status == 'approved')
                        <form action="{{ route('admin.venue.update', $venue->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="status" value="rejected">
                            <input type="hidden" name="admin_note" value="Status revoked by Admin.">
                            <button class="btn btn-outline-danger px-4 rounded-pill font-weight-bold btn-block">
                                <i class="fas fa-undo-alt mr-1"></i> Revoke Access
                            </button>
                        </form>
                    @else
                        <form action="{{ route('admin.venue.update', $venue->id) }}" method="POST">
                            @csrf <input type="hidden" name="status" value="approved">
                            <button class="btn btn-outline-success px-4 rounded-pill font-weight-bold btn-block">
                                <i class="fas fa-check mr-1"></i> Re-Approve
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        {{-- View Modal --}}
        <div class="modal fade" id="viewVenue{{ $venue->id }}" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content shadow-lg border-0">
                    <div class="modal-header text-white" style="background-color: #343a40;">
                        <h5 class="modal-title font-weight-bold">{{ $venue->name }} Details</h5>
                        <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body text-dark">
                        <div class="row">
                            <div class="col-md-6">
                                @if($venue->image)
                                    <img src="{{ asset('storage/' . $venue->image) }}" class="img-fluid rounded shadow" alt="Venue large view">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center rounded" style="height: 250px;">
                                        <i class="fas fa-image fa-4x text-gray-300"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <h6 class="font-weight-bold text-uppercase small" style="color: #343a40;">Full Information</h6>
                                <hr class="mt-1">
                                <p><strong>Owner:</strong> {{ $venue->owner->name ?? 'N/A' }}</p>
                                <p><strong>Location:</strong> {{ $venue->city ?? 'N/A' }}</p>
                                <p><strong>Capacity:</strong> {{ $venue->capacity }} Pax</p>
                                <p><strong>Price:</strong> ₹{{ number_format($venue->price) }} / Day</p>
                                <p><strong>Current Status:</strong> {{ ucfirst($venue->status) }}</p>
                                @if($venue->admin_note)
                                    <div class="alert alert-danger py-2 small"><strong>Admin Note:</strong> {{ $venue->admin_note }}</div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary px-4 rounded-pill" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Reject Modal --}}
        <div class="modal fade" id="rejectVenue{{ $venue->id }}" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <form action="{{ route('admin.venue.update', $venue->id) }}" method="POST">
                    @csrf
                    <div class="modal-content border-0">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title font-weight-bold">Reject Venue</h5>
                            <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="status" value="rejected">
                            <label class="font-weight-bold text-dark">Reason for Rejection</label>
                            <textarea name="admin_note" class="form-control" rows="3" required placeholder="Type the reason for the owner..."></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger px-4">Confirm Rejection</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    <div id="venueNoMatchesRow" class="card p-5 shadow-sm text-center text-muted bg-white" style="display: none; border-radius: 15px; border: 1px dashed #ced4da;">
        <div>
            <i class="fas fa-search-minus fa-3x text-gray-400 mb-3"></i>
            <h5 class="font-weight-bold">No Venues Found</h5>
            <p class="small m-0">We couldn't find any venues matching your current search parameters.</p>
        </div>
    </div>
</div>

<script type="text/javascript">
document.addEventListener('DOMContentLoaded', function () {
    var filterBox = document.getElementById('venuePortalSearchInput');
    
    if (filterBox) {
        filterBox.addEventListener('input', function () {
            var searchString = this.value.toLowerCase().trim();
            var venueCards = document.querySelectorAll('.js-venue-card');
            var recordsFound = 0;
            
            venueCards.forEach(function (card) {
                var nameText = card.querySelector('.js-search-name') ? card.querySelector('.js-search-name').textContent.toLowerCase() : '';
                var cityText = card.querySelector('.js-search-city') ? card.querySelector('.js-search-city').textContent.toLowerCase() : '';
                var ownerText = card.querySelector('.js-search-owner') ? card.querySelector('.js-search-owner').textContent.toLowerCase() : '';
                
                if (nameText.includes(searchString) || cityText.includes(searchString) || ownerText.includes(searchString)) {
                    card.style.setProperty('display', '', 'important');
                    recordsFound++;
                } else {
                    card.style.setProperty('display', 'none', 'important');
                }
            });
            
            var fallbackBox = document.getElementById('venueNoMatchesRow');
            if (fallbackBox) {
                fallbackBox.style.display = (recordsFound === 0 && venueCards.length > 0) ? "block" : "none";
            }
        });
    }
});
</script>
@endsection