@extends('layouts.staff')

@section('staff_content')

@if(count($reminders) > 0)

    @foreach($reminders as $reminder)

    <div class="modal fade"
         id="eventReminder{{ $loop->index }}"
         tabindex="-1">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content border-0 shadow-lg rounded-4">

                <div class="modal-header bg-warning text-dark rounded-top-4">
                    <h5 class="modal-title fw-bold">

                        Upcoming Event Reminder

                    </h5>

                </div>

                <div class="modal-body">

                    <h4 class="mb-3">

                        {{ $reminder['event_type'] }}

                    </h4>

                    <p>
                        <strong>Venue:</strong>
                        {{ $reminder['venue'] }}
                    </p>

                    <p>
                        <strong>Location:</strong>
                        {{ $reminder['location'] }}
                    </p>

                    <p>
                        <strong>Date:</strong>
                        {{ $reminder['date'] }}
                    </p>

                    <p>
                        <strong>Event Time:</strong>
                        {{ $reminder['time'] }}
                    </p>

                    <p>
                        <strong>Arriving Time:</strong>
                        {{ $reminder['arrive_time'] }}
                    </p>

                    <div class="alert alert-danger text-center fw-bold">

                        @if($reminder['days_left'] == 2)

                            Event starts in 2 days!

                        @elseif($reminder['days_left'] == 1)

                            Event is tomorrow!

                        @else

                            Event is today!

                        @endif

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-dark"
                            data-bs-dismiss="modal">

                        OK

                    </button>

                </div>

            </div>

        </div>

    </div>

    @endforeach

@endif

<div class="row">
    <div class="col-md-3">
        <div class="card bg-primary text-white mb-4 shadow-sm">
            <div class="card-body">
                <h5>Assigned Events</h5>
                <h2>{{ $assignedEventsCount }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-warning text-dark mb-4 shadow-sm">
            <div class="card-body">
                <h5>Pending Tasks</h5>
                <h2>{{ $pendingTasks }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-success text-white mb-4 shadow-sm">
            <div class="card-body">
                <h5>Completed Tasks</h5>
                <h2>{{ $completedTasks }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-info text-white mb-4 shadow-sm">
            <div class="card-body">
                <h5>Today's Workload</h5>
                <h2>{{ $todayTasks->count() }} Tasks</h2>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0 text-dark">Today's Specific Tasks</h5>
            </div>
            <div class="card-body">
                @if($todayTasks->isEmpty())
                    <p class="text-muted mb-0">No tasks scheduled for today.</p>
                @else
                    <ul class="list-group">
                        @foreach($todayTasks as $event)
                            <li class="list-group-item d-flex justify-content-between align-items-center">

    <div>
                                    <strong>{{ $event->event_type }}</strong> 
                                    <span class="text-muted ml-2">({{ $event->venue->name ?? 'Venue N/A' }})</span>
                                </div>
                                <span class="badge bg-info text-white">{{ $event->status }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif

            </div>
        </div>
    </div>
</div>


           <div class="row mt-4">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0 text-dark">
                    Monthly Event Performance
                </h5>
            </div>

            <div class="card-body">
                <canvas id="staffEventChart" height="80"></canvas>
            </div>

        </div>
    </div>
</div>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

document.addEventListener('DOMContentLoaded', function () {

    /*
    SHOW REMINDER POPUPS
    */

    @if(count($reminders) > 0)

        @foreach($reminders as $reminder)

            var reminderModal = new bootstrap.Modal(
                document.getElementById(
                    'eventReminder{{ $loop->index }}'
                )
            );

            reminderModal.show();

        @endforeach

    @endif

 const ctx = document.getElementById('staffEventChart').getContext('2d');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
        datasets: [
            {
                label: 'Assigned',
                data: {!! json_encode($assignedData) !!},
                backgroundColor: '#0d6efd'
            },
            {
                label: 'Pending',
                data: {!! json_encode($pendingData) !!},
                backgroundColor: '#ffc107'
            },
            {
                label: 'Completed',
                data: {!! json_encode($completedData) !!},
                backgroundColor: '#198754'
            }
        ]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: { precision: 0 }
            }
        }
    }
});
});

</script>

@endsection
