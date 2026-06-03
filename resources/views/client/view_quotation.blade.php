@extends('layouts.client')

@section('client_content')

<div class="container py-4">

    <h2 class="mb-4">Quotation Details</h2>

    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            Detailed Price Breakdown
        </div>
        <div class="card-body">

        <form
    action="{{ route('client.saveAddons', $booking->id) }}"
    method="POST"
>

@csrf

            <table class="table table-bordered">
                <tr>
                    <th width="35%">Event Type</th>
                    <td>{{ $booking->event_type }}</td>
                </tr>
                <tr>
                    <th>Event Date</th>
                    <td>{{ $booking->booking_date }}</td>
                </tr>
                <tr>
                    <th>Venue</th>
                    <td>{{ $booking->venue->name ?? 'Not Assigned' }}</td>
                </tr>
                <tr>
                    <th>Venue Cost <small class="text-muted d-block">(Incl. Offers, 8% Service Fee & 5% GST)</small></th>
                    <td>₹{{ number_format($venueCost) }}</td>
                </tr>
                <tr>
                    <th>Total Guest Count</th>
                    <td>{{ $guestCount }} Guests</td>
                </tr>
                <tr>
                    <th>DJ Fee <small class="text-muted d-block">({{ $booking->assigned_dj ?? 'None' }})</small></th>
                    <td>₹{{ number_format($djCost) }}</td>
                </tr>
                <tr>
                    <th>Catering Fee <small class="text-muted d-block">({{ $booking->assigned_caterer ?? 'None' }})</small></th>
                    <td>₹{{ number_format($cateringCost) }}</td>
                </tr>

                <tr>

    <th>Included Menu</th>

    <td>

        <div class="row">

            @foreach($menus->where('is_extra', 0) as $menu)

                <div class="col-md-6 mb-2">

                    <div class="card border-0 shadow-sm">

                        <div class="card-body p-2">

                            ✅ {{ $menu->item_name }}

                            <small class="text-muted d-block">
                                {{ $menu->category }}
                            </small>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </td>

</tr>

<tr>

    <th>Optional Add-ons</th>

    <td>

        @foreach($menus->where('is_extra', 1) as $menu)

            <div class="form-check mb-2">

@php
    $selectedAddons = json_decode($booking->selected_addons ?? '[]', true);
@endphp

<input
    type="checkbox"
    class="form-check-input addon-checkbox"
    name="addons[]"
    value="{{ $menu->id }}"
    data-price="{{ $menu->extra_price }}"

    {{ in_array($menu->id, $selectedAddonIds ?? [])
        ? 'checked'
        : '' }}
>

                <label class="form-check-label">

                    {{ $menu->item_name }}

                    (+₹{{ number_format($menu->extra_price) }})

                </label>

            </div>

        @endforeach

    </td>

</tr>
                <tr>
                    <th>Decoration Fee <small class="text-muted d-block">({{ $booking->assigned_decorator ?? 'None' }})</small></th>
                    <td>₹{{ number_format($decorCost) }}</td>
                </tr>
                
                <tr>
                    <th>Event Management Charge</th>
                    <td>₹{{ number_format($serviceCharge) }}</td>
                </tr>
                <tr class="table-light">
                    <th><strong class="text-success">Total Amount Payable</strong></th>
                    <td>
                        <strong class="text-success" style="font-size: 1.2rem;">

   ₹<span id="quotationTotal">
    {{ number_format(
        $venueCost +
        $djCost +
        $cateringCost +
        $decorCost +
        $serviceCharge +
        $addonTotal
    ) }}
</span>

</strong>
                    </td>
                </tr>
               
            </table>

            <input
    type="hidden"
    name="final_total"
    id="finalTotalInput"
value="{{
    $venueCost +
    $djCost +
    $cateringCost +
    $decorCost +
    $serviceCharge +
    $addonTotal
}}">

<div class="mt-3">

    <button class="btn btn-success">
       Send Add-on Request
    </button>

    <a href="{{ route('client.quotations') }}"
       class="btn btn-secondary">

       Back to Quotations

    </a>

</div>

</form>


        </div>
    </div>
</div>

@endsection
<script>

document.addEventListener("DOMContentLoaded", function () {

    // Correct base total WITHOUT add-ons
    let baseTotal =
        {{
            $venueCost +
            $djCost +
            $cateringCost +
            $decorCost +
            $serviceCharge
        }};

    let total = baseTotal;

    let checkboxes =
        document.querySelectorAll('.addon-checkbox');

    // Add already selected add-ons initially
    checkboxes.forEach((checkbox) => {

        if (checkbox.checked) {
            total += parseInt(checkbox.dataset.price);
        }

    });

    // Initial display
    document.getElementById('quotationTotal')
        .innerText = total.toLocaleString();

    document.getElementById('finalTotalInput')
        .value = total;

    // Checkbox change handling
    checkboxes.forEach((checkbox) => {

        checkbox.addEventListener('change', function () {

            let price =
                parseInt(this.dataset.price);

            if (this.checked) {
                total += price;
            } else {
                total -= price;
            }

            document.getElementById('quotationTotal')
                .innerText = total.toLocaleString();

            document.getElementById('finalTotalInput')
                .value = total;
        });

    });

});

</script>