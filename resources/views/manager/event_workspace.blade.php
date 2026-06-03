@extends('layouts.manager')

@section('manager_content')

<div class="container-fluid py-4">

    <h1 class="h3 mb-4">
        Event Workspace: {{ $booking->user->name }}
    </h1>

    <div class="row">

        {{-- CLIENT PREFERENCES --}}
        <div class="col-md-4">

            <div class="card shadow mb-4 border-left-primary">

                <div class="card-header font-weight-bold text-primary">
                    Client Preferences
                </div>

                <div class="card-body">

                    <p>
                        <strong>Music:</strong>
                        {{ $booking->music_type }}
                    </p>

                    <p>
                        <strong>Catering:</strong>
                        {{ $booking->catering_type }}
                    </p>

                    <p>
                        <strong>Decor:</strong>
                        {{ $booking->decoration_style }}
                    </p>

                </div>
            </div>
        </div>

        {{-- ASSIGNMENTS --}}
        <div class="col-md-8">

            <form action="{{ route('manager.saveAssignments', $booking->id) }}"
                  method="POST">

                @csrf

                {{-- VENDOR CARD --}}
                <div class="card shadow mb-4">

                    <div class="card-header bg-dark text-white">
                        Assign Vendors
                    </div>

                    <div class="card-body">

                        {{-- DJ --}}
                        <div class="form-group">

                            <label class="font-weight-bold">
                                Assign DJ
                            </label>

                            <select name="assigned_dj" class="form-control">

                                <option value="">
                                    Select DJ
                                </option>

                                @foreach($availableDjs as $dj)

                                    <option value="{{ $dj->name }}">

                                        {{ $dj->name }}
                                        ({{ $dj->specialty }})
                                        - ₹{{ number_format($dj->base_price) }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        {{-- CATERER --}}
                        <div class="form-group mt-3">

                            <label class="font-weight-bold">
                                Assign Caterer
                            </label>

                            <select name="assigned_caterer"
                                    class="form-control">

                                <option value="">
                                    Select Caterer
                                </option>

                                @foreach($availableCaterers as $caterer)

                                    <option value="{{ $caterer->name }}">

                                        {{ $caterer->name }}
                                        ({{ $caterer->specialty }})
                                        - ₹{{ number_format($caterer->price) }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        {{-- DECORATOR --}}
                        <div class="form-group mt-3">

                            <label class="font-weight-bold">
                                Assign Decorator
                            </label>

                            <select name="assigned_decorator"
                                    class="form-control">

                                <option value="">
                                    Select Decorator
                                </option>

                                @foreach($availableDecorators as $decor)

                                    <option value="{{ $decor->name }}">

                                        {{ $decor->name }}
                                        ({{ $decor->specialty }})
                                        - ₹{{ number_format($decor->base_price) }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                    </div>
                </div>

                {{-- STAFF ASSIGNMENT CARD --}}
                <div class="card shadow mb-4">

                    <div class="card-header bg-primary text-white">
                        Assign Event Staff
                    </div>

                    <div class="card-body">

                        {{-- MAIN SUPERVISOR --}}
                        <div class="form-group">

                            <label class="font-weight-bold">
                                Main Supervisor Staff
                            </label>

                            <select name="staff1_id"
                                    class="form-control">

                                <option value="">
                                    Select Staff
                                </option>

                                @foreach($staffs as $staff)

                                    <option value="{{ $staff->id }}">

                                        {{ $staff->name }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        {{-- SUPPORT STAFF --}}
                        <div class="form-group mt-3">

                            <label class="font-weight-bold">
                                Support Staff
                            </label>

                            <select name="staff2_id"
                                    class="form-control">

                                <option value="">
                                    Select Staff
                                </option>

                                @foreach($staffs as $staff)

                                    <option value="{{ $staff->id }}">

                                        {{ $staff->name }}

                                    </option>

                                @endforeach

                            </select>

                        </div>
                        <div class="mb-3">

    <label class="form-label">
        Supervisor Duties
    </label>

    <textarea
        name="supervisor_task"
        class="form-control"
        rows="4"
    ></textarea>

</div>

<div class="mb-3">

    <label class="form-label">
        Support Staff Duties
    </label>

    <textarea
        name="support_staff_task"
        class="form-control"
        rows="4"
    ></textarea>

</div>

                        <small class="text-muted">

                            Supervisor checks:
                            decoration,
                            catering,
                            guest management,
                            cleanliness,
                            vendor coordination.

                        </small>

                    </div>
                </div>

                {{-- SUBMIT --}}
                <button type="submit"
                        class="btn btn-success btn-lg w-100">

                    Confirm All Assignments

                </button>

            </form>

        </div>
    </div>
</div>

@endsection