@extends('layouts.admin')

@section('admin_content')

<h2 class="page-title">Pending Requests</h2>

<div class="user-container">

@foreach($users as $user)

<div class="user-card">

    <div class="user-info">
        <h4>{{ $user->name }}</h4>

        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Phone:</strong> {{ $user->phone }}</p>
        <p><strong>Event:</strong> {{ $user->event_type }}</p>
        <p><strong>Date:</strong> {{ $user->event_date }}</p>
        <p><strong>Budget:</strong> {{ $user->budget }}</p>
        <p><strong>City:</strong> {{ $user->city }}</p>
        <p><strong>Message:</strong> {{ $user->message }}</p>

        <span class="status pending">Pending</span>
    </div>

    <div class="user-actions">

        <a href="{{ route('admin.approve', $user->id) }}" class="btn approve">
            Approve
        </a>

        <button onclick="openRejectModal({{ $user->id }})" class="btn reject">
            Reject
        </button>

    </div>

</div>

@endforeach

</div>

<!-- Reject Modal -->
<div id="rejectModal" class="modal">
    <div class="modal-content">

        <h4>Reject User</h4>

        <form method="POST" id="rejectForm">
            @csrf

            <textarea name="reason" placeholder="Enter reason..." required class="form-control"></textarea>

            <br>

            <button type="submit" class="btn reject">Submit</button>
        </form>

    </div>
</div>

<script>
function openRejectModal(id) {
    document.getElementById('rejectModal').style.display = 'block';
    document.getElementById('rejectForm').action = '/admin/reject/' + id;
}
</script>

@endsection