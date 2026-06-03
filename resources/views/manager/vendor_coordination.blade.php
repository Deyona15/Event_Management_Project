@extends('layouts.manager')

@section('manager_content')

<div class="container-fluid py-4">

    <h1 class="h3 mb-4">
        Vendor Coordination
    </h1>

    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

    @foreach($bookings as $booking)

    @php

    $dj = \App\Models\Vendor::where(
        'name',
        $booking->assigned_dj
    )->first();

    $caterer = \App\Models\Vendor::where(
        'name',
        $booking->assigned_caterer
    )->first();

    $decorator = \App\Models\Vendor::where(
        'name',
        $booking->assigned_decorator
    )->first();

    @endphp

    <div class="card shadow mb-4">

        <div class="card-header bg-dark text-white">

            {{ $booking->user?->name ?? 'N/A (User Deleted)' }}
            -
            {{ $booking->event_type }}

        </div>

        <div class="card-body">

            <form action="{{ route('manager.updateVendorCoordination', $booking->id) }}"
                  method="POST">

                @csrf

                <div class="row">

                    {{-- DJ --}}
                    <div class="col-md-4">

                        <h5>DJ</h5>

                        <strong>
                            {{ $booking->assigned_dj }}
                        </strong>

                        <br>

                        📞 {{ $dj->contact ?? 'N/A' }}

                        <br>

                        ✉ @if($dj && $dj->email)

    <a href="mailto:{{ $dj->email }}">

        {{ $dj->email }}

    </a>

@else

    N/A

@endif

                        <select name="dj_status"
                                class="form-control mt-2">

                            <option value="Pending"
{{ $booking->dj_status == 'Pending' ? 'selected' : '' }}>
    Pending
</option>

<option value="Confirmed"
{{ $booking->dj_status == 'Confirmed' ? 'selected' : '' }}>
    Confirmed
</option>

<option value="Arrived"
{{ $booking->dj_status == 'Arrived' ? 'selected' : '' }}>
    Arrived
</option>

                        </select>

                    </div>

                    {{-- Caterer --}}
                    <div class="col-md-4">

                        <h5>Caterer</h5>

                        <strong>
                            {{ $booking->assigned_caterer }}
                        </strong>

                        <br>

                        📞 {{ $caterer->contact?? 'N/A' }}

                        <br>

                        ✉

@if($caterer && $caterer->email)

    <a href="mailto:{{ $caterer->email }}">

        {{ $caterer->email }}

    </a>

@else

    N/A

@endif

                        <select name="caterer_status"
                                class="form-control mt-2">

                          <option value="Pending"
{{ $booking->caterer_status == 'Pending' ? 'selected' : '' }}>
    Pending
</option>

<option value="Confirmed"
{{ $booking->caterer_status == 'Confirmed' ? 'selected' : '' }}>
    Confirmed
</option>

<option value="Arrived"
{{ $booking->caterer_status == 'Arrived' ? 'selected' : '' }}>
    Arrived
</option>

                        </select>

                    </div>

                    {{-- Decorator --}}
                    <div class="col-md-4">

                        <h5>Decorator</h5>

                        <strong>
                            {{ $booking->assigned_decorator }}
                        </strong>

                        <br>

                        📞 {{ $decorator->contact ?? 'N/A' }}

                        <br>

                             ✉

@if($decorator && $decorator->email)

    <a href="mailto:{{ $decorator->email }}">

        {{ $decorator->email }}

    </a>

@else

    N/A

@endif

                        <select name="decorator_status"
                                class="form-control mt-2">

                           <option value="Pending"
{{ $booking->decorator_status == 'Pending' ? 'selected' : '' }}>
    Pending
</option>

<option value="Confirmed"
{{ $booking->decorator_status == 'Confirmed' ? 'selected' : '' }}>
    Confirmed
</option>

<option value="Arrived"
{{ $booking->decorator_status == 'Arrived' ? 'selected' : '' }}>
    Arrived
</option>

                        </select>

                    </div>

                </div>

                <hr>

                <div class="row mt-3">

                    {{-- Staff 1 --}}
                    <div class="col-md-6">

                        <h5>Main Supervisor</h5>

                        <strong>
                            {{ optional($booking->staff1)->name }}
                        </strong>

                        <br>

                        📞 {{ optional($booking->staff1)->phone }}

                        <br>

                       ✉

@if(optional($booking->staff1)->email)

    <a href="mailto:{{ optional($booking->staff1)->email }}">

        {{ optional($booking->staff1)->email }}

    </a>

@else

    N/A

@endif
                        <select name="staff1_status"
                                class="form-control mt-2">

                            <option value="Pending"
{{ $booking->staff1_status == 'Pending' ? 'selected' : '' }}>
    Pending
</option>

<option value="Confirmed"
{{ $booking->staff1_status == 'Confirmed' ? 'selected' : '' }}>
    Confirmed
</option>

<option value="Arrived"
{{ $booking->staff1_status == 'Arrived' ? 'selected' : '' }}>
    Arrived
</option>

                        </select>

                    </div>

                    {{-- Staff 2 --}}
                    <div class="col-md-6">

                        <h5>Support Staff</h5>

                        <strong>
                            {{ optional($booking->staff2)->name }}
                        </strong>

                        <br>

                        📞 {{ optional($booking->staff2)->phone }}

                        <br>

                    ✉

@if(optional($booking->staff2)->email)

    <a href="mailto:{{ optional($booking->staff2)->email }}">

        {{ optional($booking->staff2)->email }}

    </a>

@else

    N/A

@endif

                        <select name="staff2_status"
                                class="form-control mt-2">

                           <option value="Pending"
{{ $booking->staff2_status == 'Pending' ? 'selected' : '' }}>
    Pending
</option>

<option value="Confirmed"
{{ $booking->staff2_status == 'Confirmed' ? 'selected' : '' }}>
    Confirmed
</option>

<option value="Arrived"
{{ $booking->staff2_status == 'Arrived' ? 'selected' : '' }}>
    Arrived
</option>

                        </select>

                    </div>

                </div>

                <hr>

                <div class="form-group">

                    <label>
                        Event Notes
                    </label>

                    <textarea name="event_notes"
                              class="form-control"
                              rows="4">

{{ $booking->event_notes }}

                    </textarea>

                </div>

                <button class="btn btn-success">

                    Update Coordination

                </button>

            </form>

        </div>

    </div>

    @endforeach

</div>

@endsection