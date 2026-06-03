@extends('layouts.manager')

@section('manager_content')

<div class="container py-4">

    <div class="card shadow border-0">

        <div class="card-header bg-white">

            <h4 class="mb-0">
                Staff Attendance Monitoring
            </h4>

        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead class="table-light">

                    <tr>

                        <th>Staff Name</th>

                        <th>Event ID</th>

                        <th>Check In Time</th>

                        <th>Status</th>

                        <th>Location</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($attendance as $record)

                    <tr>

                        <td>
                            {{ $record->staff->name ?? 'N/A' }}
                        </td>

                        <td>
                            #{{ $record->booking->id ?? 'N/A' }}
                        </td>

                        <td>
                            {{ $record->check_in_time }}
                        </td>

                       <td>

    <span class="badge bg-success text-white px-3 py-2">

        {{ $record->status }}

    </span>

</td>
                        <td>

                            {{ $record->latitude }},
                            {{ $record->longitude }}

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="5"
                            class="text-center text-muted">

                            No attendance records found

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection