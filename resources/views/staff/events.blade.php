@extends('layouts.staff')

@section('staff_content')

<div class="container py-4">

    <h3 class="mb-4">
        Assigned Events
    </h3>

    <div class="card shadow">

        <div class="card-body">

            <table class="table table-bordered">

                <thead>

                    <tr>

                        <th>Event</th>

                        <th>Venue</th>

                        <th>Date</th>

                        <th>Slot</th>

                        <th>Role</th>

                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($events as $event)

                    <tr>

                        <td>
                            {{ $event->event_type }}
                        </td>

                        <td>
                            {{ $event->venue->name ?? 'N/A' }}
                        </td>

                        <td>
                            {{ $event->booking_date }}
                        </td>

                        <td>
                            {{ $event->event_time_slot }}
                        </td>

                        <td>

                            @if($event->staff1_id == auth()->id())

                                Supervisor

                            @else

                                Support Staff

                            @endif

                        </td>

                        <td>

                            <a href="{{ route('staff.execution', $event->id) }}"
                               class="btn btn-primary btn-sm">

                                View Work

                            </a>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection