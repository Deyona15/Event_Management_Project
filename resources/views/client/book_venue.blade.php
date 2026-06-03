@extends('layouts.client')

@section('client_content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-5">
            <div class="card shadow-sm border-0">
                <img src="{{ asset('storage/' . $venue->image) }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <h4 class="font-weight-bold">{{ $venue->name }}</h4>
                    <p class="text-muted"><i class="fas fa-map-marker-alt"></i> {{ $venue->city }}</p>
                    <div class="alert alert-primary text-center">
                        <small class="d-block">Base Price</small>
                        <h3 class="font-weight-bold mb-0">₹{{ number_format($venue->price) }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card shadow-sm border-0 p-4">
                <h5 class="font-weight-bold mb-3">Complete Your Request</h5>
                <form action="{{ route('client.book.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="venue_id" value="{{ $venue->id }}">

                    <div class="mb-3">
                        <label class="form-label">Event Date</label>
                        <input type="date" name="booking_date" id="event_date" class="form-control" required min="{{ date('Y-m-d') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Event Time Slot</label>
                        <select name="event_time_slot" id="event_time_slot" class="form-control @error('event_time_slot') is-invalid @enderror" required>
                            <option value="">Select Session/Time Slot</option>
                            <option value="Morning" {{ old('event_time_slot') == 'Morning' ? 'selected' : '' }}>Morning Session</option>
                            <option value="Afternoon" {{ old('event_time_slot') == 'Afternoon' ? 'selected' : '' }}>Afternoon Session</option>
                            <option value="Evening" {{ old('event_time_slot') == 'Evening' ? 'selected' : '' }}>Evening Session</option>
                        </select>
                        @error('event_time_slot')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Number of Guests</label>
                        <input type="number" 
                               name="guest_count" 
                               id="guest_count" 
                               class="form-control @error('guest_count') is-invalid @enderror" 
                               placeholder="Max capacity: {{ $venue->capacity }}" 
                               data-max-capacity="{{ $venue->capacity }}" 
                               required>
                        
                        <div id="capacity_warning" class="text-danger small font-weight-bold mt-1" style="display: none;"></div>
                        
                        @error('guest_count')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Event Type</label>
                        <select name="event_type" id="event_type" class="form-control" required onchange="toggleOtherInput()">
                            <option value="">Select Category</option>
                            <option value="Wedding">Wedding</option>
                            <option value="Birthday">Birthday</option>
                            <option value="Conference">Conference</option>
                            <option value="Award Function">Award Function</option>
                            <option value="Product Launch">Product Launch</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="mb-4" id="other_event_div" style="display: none;">
                        <label class="form-label"><b>Please specify the Event:</b></label>
                        <input type="text" name="other_event_name" id="other_event_name" class="form-control" placeholder="e.g. Engagement, Reunion, etc.">
                    </div>

                    <div class="bg-light p-3 rounded mb-4 border">
                        <h6 class="font-weight-bold mb-3"><i class="fas fa-file-invoice-dollar mr-1"></i> Price Breakdown</h6>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Venue Base Price:</span>
                            <span id="breakdown_venue_price" class="font-weight-bold">₹{{ number_format($venue->price) }}</span>
                        </div>

                        <div id="offer_row" class="d-flex justify-content-between mb-2">
                            <span id="offer_label" class="font-weight-bold text-muted">Special Offer:</span>
                            <span id="offer_discount_display" class="font-weight-bold text-muted">No special offer available</span>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Service Fee ({{ $commissionRate }}%):</span>
                            @php $serviceFee = ($venue->price * $commissionRate) / 100; @endphp
                            <span id="breakdown_service_fee">+ ₹{{ number_format($serviceFee) }}</span>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Tax/GST ({{ $taxRate }}%):</span>
                            @php $taxAmount = (($venue->price + $serviceFee) * $taxRate) / 100; @endphp
                            <span id="breakdown_tax">+ ₹{{ number_format($taxAmount) }}</span>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="h6 mb-0 font-weight-bold">Total Payable:</span>
                            @php $finalTotal = $venue->price + $serviceFee + $taxAmount; @endphp
                            <span id="breakdown_total" class="h5 mb-0 font-weight-bold text-primary">₹{{ number_format($finalTotal) }}</span>
                        </div>

                        <input type="hidden" name="total_amount" id="hidden_total_amount" value="{{ $finalTotal }}">
                    </div>
                    <button type="submit" id="submit_btn" class="btn btn-primary btn-block py-2">Confirm & Send to Owner</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function toggleOtherInput() {
    var selectBox = document.getElementById("event_type");
    var otherDiv = document.getElementById("other_event_div");
    var otherInput = document.getElementById("other_event_name");

    if (selectBox.value === "Other") {
        otherDiv.style.display = "block";
        otherInput.setAttribute('required', 'required');
    } else {
        otherDiv.style.display = "none";
        otherInput.removeAttribute('required');
        otherInput.value = "";
    }
}

// REAL-TIME GUEST CAPACITY COUPLING VALIDATION
document.getElementById('guest_count').addEventListener('input', function() {
    const maxCapacity = parseInt(this.getAttribute('data-max-capacity'), 10);
    const enteredGuests = parseInt(this.value, 10);
    const warningDiv = document.getElementById('capacity_warning');
    const submitBtn = document.getElementById('submit_btn');

    if (enteredGuests > maxCapacity) {
        warningDiv.textContent = `⚠️ The selected venue has a maximum capacity of ${maxCapacity} guests. You cannot invite more than this limit.`;
        warningDiv.style.display = 'block';
        this.classList.add('is-invalid');
        submitBtn.disabled = true;
    } else {
        warningDiv.style.display = 'none';
        warningDiv.textContent = '';
        this.classList.remove('is-invalid');
        submitBtn.disabled = false;
    }
});

document.getElementById('event_date').addEventListener('change', function() {
    const selectedDate = this.value;
    const venueId = "{{ $venue->id }}";
    const commissionRate = {{ $commissionRate }};
    const taxRate = {{ $taxRate }};
    const originalPrice = {{ $venue->price }};

    fetch(`/client/check-price/${venueId}/${selectedDate}`)
        .then(response => response.json())
        .then(data => {
            const isOfferValid = data.discount_applied && (originalPrice - data.new_price) > 0;
            const activeBasePrice = isOfferValid ? data.new_price : originalPrice;
            const discountAmount = originalPrice - activeBasePrice;

            document.getElementById('breakdown_venue_price').innerText = `₹${originalPrice.toLocaleString()}`;

            const offerLabel = document.getElementById('offer_label');
            const offerDisplay = document.getElementById('offer_discount_display');

            if (isOfferValid) {
                offerLabel.innerText = data.offer_name + ':';
                offerLabel.className = 'font-weight-bold text-success';
                offerDisplay.innerText = `- ₹${discountAmount.toLocaleString()}`;
                offerDisplay.className = 'font-weight-bold text-success';
            } else {
                offerLabel.innerText = 'Special Offer:';
                offerLabel.className = 'font-weight-bold text-muted';
                offerDisplay.innerText = 'No special offer available';
                offerDisplay.className = 'font-weight-bold text-muted';
            }

            const serviceFee = (activeBasePrice * commissionRate) / 100;
            const tax = ((activeBasePrice + serviceFee) * taxRate) / 100;
            const finalTotal = activeBasePrice + serviceFee + tax;

            document.getElementById('breakdown_service_fee').innerText = `+ ₹${Math.round(serviceFee).toLocaleString()}`;
            document.getElementById('breakdown_tax').innerText = `+ ₹${Math.round(tax).toLocaleString()}`;
            
            const totalDisplay = document.getElementById('breakdown_total');
            if (!isNaN(finalTotal)) {
                totalDisplay.innerText = `₹${Math.round(finalTotal).toLocaleString()}`;
                document.getElementById('hidden_total_amount').value = Math.round(finalTotal);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            resetToDefault(originalPrice, commissionRate, taxRate);
        });
});

function resetToDefault(originalPrice, commissionRate, taxRate) {
    const serviceFee = (originalPrice * commissionRate) / 100;
    const tax = ((originalPrice + serviceFee) * taxRate) / 100;
    const total = originalPrice + serviceFee + tax;

    document.getElementById('offer_label').innerText = 'Special Offer:';
    document.getElementById('offer_discount_display').innerText = 'No special offer available';
    document.getElementById('breakdown_total').innerText = `₹${Math.round(total).toLocaleString()}`;
    document.getElementById('hidden_total_amount').value = Math.round(total);
}
</script>
@endsection