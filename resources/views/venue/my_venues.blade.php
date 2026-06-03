@extends('layouts.venue_owner')

@section('owner_content')
<div class="container-fluid p-4">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow border-0 mb-4">
                <div class="card-header bg-dark text-white font-weight-bold">List a New Venue</div>
                <div class="card-body bg-white">
                    <form action="{{ route('venue.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3 text-dark">
                            <label class="form-label font-weight-bold">Venue Name</label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. Royal Ballroom" required>
                        </div>
                        <div class="mb-3 text-dark">
                            <label class="form-label font-weight-bold">City / Location</label>
                            <input type="text" name="city" class="form-control" placeholder="e.g. Mumbai" required>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3 text-dark">
                                <label class="form-label font-weight-bold">Capacity</label>
                                <input type="number" name="capacity" class="form-control" required>
                            </div>
                            <div class="col-6 mb-3 text-dark">
                                <label class="form-label font-weight-bold">Price (₹)</label>
                                <input type="number" name="price" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3 text-dark">
                            <label class="form-label font-weight-bold">Venue Image</label>
                            <input type="file" name="image" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary w-100 font-weight-bold">Submit for Approval</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow border-0">
                <div class="card-header bg-white border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Your Registered Venues</h6>
                    
                    <div style="width: 100%; max-width: 320px;">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" id="venueSearchInput" class="form-control border-start-0 shadow-none" placeholder="Filter by name or location...">
                        </div>
                    </div>
                </div>
                
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-center">
                                <tr>
                                    <th>Image</th>
                                    <th>Venue Details</th>
                                    <th>Capacity</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="venueTableBody">
                                @forelse($venues as $venue)
                                <tr class="text-center js-venue-row">
                                    <td>
                                        @if($venue->image)
                                            <img src="{{ asset('storage/' . $venue->image) }}" 
                                                 style="width:80px; height:60px; object-fit:cover; border-radius:5px; border: 1px solid #ddd;">
                                        @else
                                            <div class="bg-light text-muted d-flex align-items-center justify-content-center mx-auto" 
                                                 style="width:80px; height:60px; border-radius:5px; font-size: 10px;">
                                                 No Image
                                            </div>
                                        @endif
                                    </td>
                                    
                                    <td class="text-start">
                                        <div class="font-weight-bold text-dark js-venue-name">{{ $venue->name }}</div>
                                        <small class="text-muted"><i class="fas fa-map-marker-alt mr-1"></i><span class="js-venue-city">{{ $venue->city }}</span></small>
                                    </td>
                                    
                                    <td class="text-dark">{{ $venue->capacity }}</td>
                                    
                                    <td>
                                        <span class="badge rounded-pill {{ $venue->status == 'approved' ? 'bg-success text-white' : ($venue->status == 'rejected' ? 'bg-danger text-white' : 'bg-warning text-dark') }}">
                                            {{ ucfirst($venue->status) }}
                                        </span>
                                        
                                        @if($venue->status == 'rejected' && $venue->admin_note)
                                            <div class="mt-1" style="max-width: 150px; margin: 0 auto;">
                                                <small class="text-danger font-italic d-block text-wrap" style="font-size: 0.75rem; line-height: 1.1;">
                                                    <i class="fas fa-info-circle"></i> Reason: {{ $venue->admin_note }}
                                                </small>
                                            </div>
                                        @endif
                                    </td>
                                    
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('venue.offers.index', ['id' => $venue->id]) }}" class="btn btn-sm btn-outline-info mr-1" title="Manage Pricing">
                                                <i class="fas fa-tag"></i> Pricing
                                            </a>

                                            <a href="{{ route('venue.edit', $venue->id) }}" class="btn btn-sm btn-outline-primary mr-1" title="Edit Venue">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <form action="{{ route('venue.destroy', $venue->id) }}" method="POST" onsubmit="return confirm('Delete this venue?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Venue">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        No venues registered yet. Start by filling the form on the left!
                                    </td>
                                </tr>
                                @endforelse
                                
                                <tr id="noMatchesRow" style="display: none;">
                                    <td colspan="5" class="text-center py-4 text-muted bg-light">
                                        <i class="fas fa-search mb-2 d-block fa-lg text-muted"></i>
                                        No matching registered venues found.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
document.addEventListener('DOMContentLoaded', function () {
    var searchBox = document.getElementById('venueSearchInput');
    
    if (searchBox) {
        searchBox.addEventListener('input', function () {
            var inputStr = this.value.toLowerCase().trim();
            var targetRows = document.querySelectorAll('.js-venue-row');
            var recordsFoundCount = 0;
            
            targetRows.forEach(function (row) {
                var vName = row.querySelector('.js-venue-name') ? row.querySelector('.js-venue-name').textContent.toLowerCase() : '';
                var vCity = row.querySelector('.js-venue-city') ? row.querySelector('.js-venue-city').textContent.toLowerCase() : '';
                
                // Keep visible if search matches name string or city string
                if (vName.includes(inputStr) || vCity.includes(inputStr)) {
                    row.removeAttribute('style');
                    recordsFoundCount++;
                } else {
                    row.style.setProperty('display', 'none', 'important');
                }
            });
            
            // Handle fallback block conditional render state
            var emptyState = document.getElementById('noMatchesRow');
            if (emptyState) {
                if (recordsFoundCount === 0 && targetRows.length > 0) {
                    emptyState.style.display = "";
                } else {
                    emptyState.style.display = "none";
                }
            }
        });
    }
});
</script>
@endsection