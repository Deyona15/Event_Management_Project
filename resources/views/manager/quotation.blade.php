@extends('layouts.manager')

@section('manager_content')

<div class="container py-4">

    <h2 class="mb-4">Quotation & Contracts</h2>

    <div class="card shadow">

        <div class="card-header bg-dark text-white">
            Event Quotation
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th>Client</th>
                    <td>{{ $booking->user->name }}</td>
                </tr>

                <tr>
                    <th>Venue</th>
                    <td>{{ $booking->venue->name ?? 'Not Assigned' }}</td>
                </tr>

                <tr>
                    <th>Venue Cost</th>
                    <td>
                        ₹{{ number_format($venueCost) }}
                        @if($booking->venue && $booking->venue->price != $venueCost)
                            <small class="text-success d-block">(Promotional Seasonal Offer Applied! Base: ₹{{ number_format($booking->venue->price) }})</small>
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>Total Guest Count</th>
                    <td>
                        <span class="badge bg-secondary p-2">{{ $guestCount }} Guests</span>
                    </td>
                </tr>

                <tr>
                    <th>DJ Cost</th>
                    <td>₹{{ number_format($djCost) }}</td>
                </tr>

                <tr>
                    <th>Catering Cost</th>
                    <td>
                        ₹{{ number_format($cateringCost) }}
                        @if($cateringCost > 0)
                            <small class="text-muted d-block">(Calculated dynamic rate: ₹{{ number_format($cateringCost / $guestCount) }} per plate × {{ $guestCount }} guests)</small>
                        @endif
                    </td>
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

        <div class="alert alert-info">

            Client can select these add-ons later after quotation is sent.

        </div>

        <div class="row">

            @foreach($menus->where('is_extra', 1) as $menu)

                <div class="col-md-6 mb-2">

                    <div class="card border-warning shadow-sm">

                        <div class="card-body p-2">

                            <strong>

                                {{ $menu->item_name }}

                            </strong>

                            <span class="badge bg-warning text-dark float-end">

                                +₹{{ number_format($menu->extra_price) }}

                            </span>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </td>

</tr>

                <tr>
                    <th>Decoration Cost</th>
                    <td>₹{{ number_format($decorCost) }}</td>
                </tr>

                <tr>
                    <th>Event Management Charge</th>
                    <td>₹{{ number_format($serviceCharge) }}</td>
                </tr>

               @if(isset($selectedAddons) && count($selectedAddons) > 0)
<tr>

    <th>Selected Add-ons</th>

    <td>

        <ul class="mb-0">

            @foreach($selectedAddons as $addon)

                <li>

                    {{ $addon->item_name }}

                    (+₹{{ number_format($addon->extra_price) }})

                </li>

            @endforeach

        </ul>

    </td>

</tr>

<tr>

    <th>Add-ons Total</th>

    <td>

        ₹{{ number_format($addonTotal) }}

    </td>

</tr>

@endif



              <tr>
    <th>Total Estimate</th>

    <td>

        <strong
            class="text-success"
            style="font-size: 1.2rem;"
        >

            ₹<span id="quotationTotal">

                {{ number_format($totalAmount) }}

            </span>

        </strong>

    </td>
</tr>

            </table>

            <div class="d-flex mt-3">

                {{-- Generate Final Quotation --}}
                <form method="POST"
                      action="{{ route('manager.saveQuotation', $booking->id) }}">
                    @csrf

                    <button class="btn btn-success">
                        Generate Final Quotation
                    </button>
                </form>

                {{-- Send Quotation To Client --}}
                <form action="{{ route('manager.sendQuotation', $booking->id) }}"
                      method="POST"
                      class="ml-2">

                    @csrf

                    <button class="btn btn-primary">
                        Send To Client
                    </button>

                </form>

            </div>

        </div>
    </div>
</div>

@endsection