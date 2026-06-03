<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333333; }
        .wrapper { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 5px; }
        .header { background-color: #007bff; color: white; padding: 15px; text-align: center; border-radius: 5px 5px 0 0; }
        .content { padding: 20px; }
        .time-box { background-color: #f8f9fa; border-left: 4px solid #28a745; padding: 15px; margin: 15px 0; font-size: 18px; }
        .footer { font-size: 12px; color: #777777; margin-top: 20px; text-align: center; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="header">
            <h2>Event Booking Confirmation Notice</h2>
        </div>
        <div class="content">
            <p>Hello Team,</p>
            <p>You have been officially <strong>Confirmed</strong> for an upcoming event deployment assignment.</p>
            
            <h3>Assignment Details:</h3>
            <ul>
                <li><strong>Role / Segment:</strong> {{ $vendorRole }}</li>
                <li><strong>Event Type:</strong> {{ $booking->event_type }}</li>
                <li><strong>Scheduled Date:</strong> {{ \Carbon\Carbon::parse($booking->event_date)->format('d M, Y') }}</li>
            </ul>

            <div class="time-box">
                <strong>Your Scheduled Operational Target Time:</strong><br>
                <span style="color: #28a745; font-weight: bold;">
                    {{ $vendorTime ? \Carbon\Carbon::parse($vendorTime)->format('h:i A') : 'TBD' }}
                </span>
            </div>

            {{-- CLIENT SPECIAL FOOD REQUIREMENTS --}}
@if($booking->catering_requirements)

    <h3>Client Catering Requirements:</h3>

    <div style="
        background:#fff8e1;
        padding:15px;
        border-left:4px solid orange;
        margin-bottom:15px;
    ">

        {{ $booking->catering_requirements }}

    </div>

@endif


{{-- CLIENT DECORATION REQUIREMENTS --}}
@if($booking->decoration_requirements)

    <h3>Decoration Instructions:</h3>

    <div style="
        background:#e8f5e9;
        padding:15px;
        border-left:4px solid green;
        margin-bottom:15px;
    ">

        {{ $booking->decoration_requirements }}

    </div>

@endif


{{-- CLIENT SELECTED ADDONS --}}
@if(!empty($booking->selected_addons))

    @php

        $addonIds = json_decode($booking->selected_addons, true);

        $addons = \App\Models\CateringMenu::whereIn(
            'id',
            $addonIds
        )->get();

    @endphp

    @if($addons->count() > 0)

        <h3>Confirmed Add-ons:</h3>

        <ul>

            @foreach($addons as $addon)

                <li>

                    {{ $addon->item_name }}

                    (+₹{{ number_format($addon->extra_price) }})

                </li>

            @endforeach

        </ul>

    @endif

@endif


{{-- DECOR REFERENCE IMAGE --}}
@if($booking->decoration_reference)

    <h3>Decoration Reference Image:</h3>

    <p>

        <a href="{{ asset('storage/'.$booking->decoration_reference) }}"
           target="_blank">

            View Decoration Reference

        </a>

    </p>

@endif

            @if($timeline && $timeline->manager_notes)
                <p><strong>Manager Coordination Operational Notes:</strong><br>
                <em>"{{ $timeline->manager_notes }}"</em></p>
            @endif

            <p>Please ensure your team arrives on site ahead of your operational target window setup timeline.</p>
        </div>
        <div class="footer">
            <p>Automated via Event MS Platform | Please reach out to your assigned coordinator for immediate support assistance.</p>
        </div>
    </div>
</body>
</html>