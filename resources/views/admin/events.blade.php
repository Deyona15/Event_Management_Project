@extends('layouts.admin')

@section('admin_content')

<div class="container-fluid py-4">

    <h2 class="mb-4">
        Admin Event Control Center
    </h2>

    <div class="row mb-4">
        <div class="col-md-2">
            <div class="card shadow border-left-primary">
                <div class="card-body text-center">
                    <h6>Total Events</h6>
                    <h3>{{ $totalEvents }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card shadow border-left-success">
                <div class="card-body text-center">
                    <h6>Scheduled</h6>
                    <h3>{{ $scheduledEvents }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card shadow border-left-info">
                <div class="card-body text-center">
                    <h6>Completed</h6>
                    <h3>{{ $completedEvents }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card shadow border-left-warning">
                <div class="card-body text-center">
                    <h6>Pending</h6>
                    <h3>{{ $pendingEvents }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow border-left-dark">
                <div class="card-body text-center">
                    <h6>Total Revenue</h6>
                    <h3>
                        ₹{{ number_format($totalRevenue) }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header text-white" style="background-color: #495057; border-bottom: 1px solid #343a40;">
            Manager Assignment Control
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Manager</th>
                        <th>Assigned Events</th>
                        <th>Active Events</th>
                        <th>Rejected Events</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($managers as $manager)
                    <tr>
                        <td>
                            {{ $manager->name }}
                        </td>
                        <td>
                            {{ \App\Models\Booking::where('assigned_manager_id', $manager->id)->count() }}
                        </td>
                        <td>
                            {{ \App\Models\Booking::where('assigned_manager_id', $manager->id)->where('status', 'Scheduled')->count() }}
                        </td>
                        <td>
    {{ \App\Models\Booking::where('assigned_manager_id', $manager->id)
        ->where('manager_status', 'rejected')
        ->whereDate('booking_date', '>=', now()->toDateString())
        ->count() }}
</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

   {{-- ================= EVENT OPERATIONS TABLE ================= --}}

<div class="card shadow mb-4">

    <div class="card-header text-white d-flex justify-content-between align-items-center flex-wrap gap-2"
         style="background-color: #343a40;">

        <span class="font-weight-bold">
            Event Operations Monitoring
        </span>

        <div style="width: 100%; max-width: 320px;">
            <div class="input-group input-group-sm"
                 style="border-radius: 20px; overflow: hidden;">

                <span class="input-group-text bg-white border-end-0"
                      style="color: #8898aa; padding-left: 12px; border: 1px solid #ced4da;">

                    <i class="fas fa-filter fa-sm"></i>

                </span>

                <input type="text"
                       id="adminEventSearchInput"
                       class="form-control border-start-0 text-dark"
                       placeholder="Filter by name, type, venue, manager...">

            </div>
        </div>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead style="background-color: #f8f9fa;">

                <tr>
                    <th>Client</th>
                    <th>Event</th>
                    <th>Date</th>
                    <th>Venue</th>
                    <th>Manager</th>
                    <th>Planning Status</th>
                    <th>Event Status</th>
                    <th>Manager Status</th>
                    <th>Quick Reassign</th>
                </tr>

                </thead>

                <tbody id="globalEventTableBody">

                @foreach($events as $event)

                <tr class="js-event-table-row">

                    <td class="js-search-client">
                        {{ $event->user->name ?? 'N/A' }}
                    </td>

                    <td class="js-search-type">
                        {{ $event->event_type }}
                    </td>

                    <td>
                        {{ $event->booking_date }}
                    </td>

                    <td class="js-search-venue">
                        {{ $event->venue->name ?? 'N/A' }}
                    </td>

                    <td class="js-search-manager">
                        {{ $event->manager->name ?? 'Not Assigned' }}
                    </td>

                    {{-- PLANNING STATUS --}}

                  <td>

    @if($event->advance_paid > 0)

        <span class="badge badge-success">
            Advance Paid
        </span>

    @elseif($event->contract_status == 'Sent')

        <span class="badge badge-warning">
            Contract Sent
        </span>

    @elseif($event->quotation_status == 'Accepted')

        <span class="badge badge-primary">
            Quotation Approved
        </span>

    @elseif($event->quotation_status == 'Sent')

        <span class="badge badge-info">
            Quotation Sent
        </span>

    @elseif($event->manager_status == 'accepted')

        <span class="badge badge-secondary">
            Planning Started
        </span>

    @else

        <span class="badge badge-danger">
            Pending
        </span>

    @endif

</td>
                    {{-- EVENT STATUS --}}

                    <td>

                        @if(strtotime($event->booking_date) < strtotime(date('Y-m-d')))

                            <span class="badge badge-success">
                                Completed
                            </span>

                        @elseif($event->status == 'Scheduled')

                            <span class="badge badge-info">
                                Scheduled
                            </span>

                        @elseif($event->status == 'Pending')

                            <span class="badge badge-warning">
                                Pending
                            </span>

                        @else

                            <span class="badge badge-secondary">
                                {{ $event->status }}
                            </span>

                        @endif

                    </td>

                    {{-- MANAGER STATUS --}}

                    <td>

                        @if($event->manager_status == 'accepted')

                            <span class="badge badge-success">
                                Accepted
                            </span>

                        @elseif($event->manager_status == 'rejected')

                            <span class="badge badge-danger">
                                Rejected
                            </span>

                        @else

                            <span class="badge badge-warning">
                                Pending
                            </span>

                        @endif

                    </td>

                    {{-- REASSIGN --}}

                    <td>

                        <form method="POST"
                              action="{{ route('admin.events.reassign', $event->id) }}">

                            @csrf

                            <div class="input-group">

                                <select name="manager_id"
                                        class="form-control form-control-sm"
                                        required>

                                    @foreach($managers as $m)

                                        <option value="{{ $m->id }}"
                                            {{ $event->assigned_manager_id == $m->id ? 'selected' : '' }}>

                                            {{ $m->name }}

                                        </option>

                                    @endforeach

                                </select>

                                <div class="input-group-append">

                                    <button type="submit"
                                            class="btn btn-sm btn-primary">

                                        Update

                                    </button>

                                </div>

                            </div>

                        </form>

                    </td>

                </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>



{{-- ================= BILLING TABLE ================= --}}

<div class="card shadow">

    <div class="card-header text-white"
         style="background-color: #495057;">

        Billing & Payment Monitoring

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead style="background-color: #f8f9fa;">

                <tr>
                    <th>Client</th>
                    <th>Total Amount</th>
                    <th>Advance Paid</th>
                    <th>Remaining</th>
                    <th>Payment Status</th>
                </tr>

                </thead>

                <tbody>

                @foreach($events as $event)

                <tr>

                    <td>
                        {{ $event->user->name ?? 'N/A' }}
                    </td>

                    <td>
                        ₹{{ number_format($event->total_amount) }}
                    </td>

                    <td>
                        ₹{{ number_format($event->advance_paid ?? 0) }}
                    </td>

                    <td>
                        ₹{{ number_format(($event->total_amount ?? 0) - ($event->advance_paid ?? 0)) }}
                    </td>

                    <td>

                        @if($event->payment_status == 'Paid')

                            <span class="badge badge-success">
                                Paid
                            </span>

                        @elseif($event->payment_status == 'Partial')

                            <span class="badge badge-warning">
                                Partial
                            </span>

                        @else

                            <span class="badge badge-danger">
                                Unpaid
                            </span>

                        @endif

                    </td>

                </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>
           
</div>

<script type="text/javascript">
document.addEventListener('DOMContentLoaded', function () {
    var filterBox = document.getElementById('adminEventSearchInput');
    
    if (filterBox) {
        filterBox.addEventListener('input', function () {
            var searchString = this.value.toLowerCase().trim();
            var eventRows = document.querySelectorAll('.js-event-table-row');
            var recordsFound = 0;
            
            eventRows.forEach(function (row) {
                var clientText = row.querySelector('.js-search-client') ? row.querySelector('.js-search-client').textContent.toLowerCase() : '';
                var typeText = row.querySelector('.js-search-type') ? row.querySelector('.js-search-type').textContent.toLowerCase() : '';
                var venueText = row.querySelector('.js-search-venue') ? row.querySelector('.js-search-venue').textContent.toLowerCase() : '';
                var managerText = row.querySelector('.js-search-manager') ? row.querySelector('.js-search-manager').textContent.toLowerCase() : '';
                
                if (clientText.includes(searchString) || typeText.includes(searchString) || venueText.includes(searchString) || managerText.includes(searchString)) {
                    row.style.display = "";
                    recordsFound++;
                } else {
                    row.style.display = "none";
                }
            });
            
            var fallbackRow = document.getElementById('adminNoMatchesRow');
            if (fallbackRow) {
                fallbackRow.style.display = (recordsFound === 0 && eventRows.length > 0) ? "" : "none";
            }
        });
    }
});
</script>

@endsection