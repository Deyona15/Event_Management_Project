@extends('layouts.admin')

@section('admin_content')


{{-- 1. Navigation Hub --}}

@php
    $isPending = request('status') === '0';
    $statusText = $isPending ? 'Pending' : 'Approved';
@endphp


<h2 class="page-title mb-4" style="font-weight: 700; color: #334155;">
    @if(request('type') == 'venue_owner')
        {{ $statusText }} Venue Owners
    @elseif(request('type') == 'event_manager')
        Internal Staff & Managers
    @else
        {{ $statusText }} Clients
    @endif
</h2>

<div class="mb-4 d-flex gap-2">
    <a href="{{ route('admin.users', ['type' => 'client']) }}"
    class="btn {{ (request('type') == 'client' || !request('type')) && !$isPending ? 'btn-primary' : 'btn-outline-primary' }} btn-sm">
    <i class="fas fa-users"></i> Approved Clients
    </a>
    <a href="{{ route('admin.users', ['type' => 'venue_owner']) }}"
    class="btn {{ request('type') == 'venue_owner' && !$isPending ? 'btn-success' : 'btn-outline-success' }} btn-sm">
    <i class="fas fa-hotel"></i> Approved Venue Owners
    </a>
    <a href="{{ route('admin.users', ['type' => 'event_manager']) }}"
    class="btn {{ request('type') == 'event_manager' ? 'btn-info text-white' : 'btn-outline-info' }} btn-sm">
    <i class="fas fa-user-shield"></i> Event Managers & internal Staffs
    </a>
</div>


@if(request('type') == 'event_manager')
<div class="mb-4 d-flex align-items-center" style="gap: 12px;">
    <a href="{{ route('admin.users', ['type' => 'event_manager', 'role' => 'event_manager']) }}"
       class="tab-btn {{ request('role') != 'staff' ? 'active-tab' : '' }}">
        Managers
    </a>
    <a href="{{ route('admin.users', ['type' => 'event_manager', 'role' => 'staff']) }}"
       class="tab-btn {{ request('role') == 'staff' ? 'active-tab' : '' }}">
        Staff
    </a>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="font-weight-bold">
        {{ request('role') == 'staff' ? 'Staff List' : 'Manager List' }}
    </h3>
    <button class="btn btn-success" onclick="openAddManagerModal()">+Add New Staff / Manager</button>
</div>
@endif


<div class="d-flex justify-content-end mb-3">
    <div style="width: 320px; max-width: 100%;">
        <div class="input-group shadow-sm" style="border-radius: 8px; overflow: hidden;">
            <span class="input-group-text bg-white border-end-0" style="color: #8898aa; padding-left: 12px; border: 1px solid #ced4da;">
                <i class="fas fa-filter"></i>
            </span>
            <input type="text" id="tableSearchInput" class="form-control border-start-0" placeholder="Filter by name, type, venue..." style="font-size: 0.9rem; padding: 8px 12px 8px 4px; border: 1px solid #ced4da; border-top-right-radius: 8px; border-bottom-right-radius: 8px; box-shadow: none;">
        </div>
    </div>
</div>

<div class="clean-table-wrapper shadow-sm">
    <table class="clean-table">
        <thead>
            <tr>
                <th>User Details</th>
                @if(request('type') == 'venue_owner')
                    <th>Business & Venue</th>
                    <th>Verification</th>
                @elseif(request('type') == 'event_manager')
                    <th>Role</th>
                    <th>Joined Date</th>
                @else
                    <th>Event Info</th>
                    <th>Budget & City</th>
                @endif
                <th>Status</th>
                <th>Action</th>
                <th>Flag</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>
                    <div class="main-text">{{ $user->name }}</div>
                    <div class="sub-text">{{ $user->email }}</div>
                    <div class="sub-text">{{ $user->phone ?? 'No Phone' }}</div>
                </td>

                @if(request('type') == 'venue_owner')
                <td>
                    <div class="font-weight-bold" style="color: #32325d;">
                        @if($user->venue?->name)
                            {{ $user->venue->name }}
                        @elseif($user->message && str_contains($user->message, 'Venue:'))
                            {{ trim(explode('|', str_replace('Venue:', '', $user->message))[0]) }}
                        @else
                            {{ $user->venue_name ?? $user->business_name ?? 'Not Registered' }}
                        @endif
                    </div>
                    <small class="text-muted">
                        <i class="fas fa-map-marker-alt"></i> {{ $user->city ?? $user->venue?->city ?? 'No City' }}
                    </small>
                </td>
                <td>
                    @if($user->verification_doc)
                        <span class="badge bg-info" style="font-size: 0.7rem; padding: 4px 8px;">Doc Uploaded</span>
                        <br>
                        <a href="{{ asset('storage/' . $user->verification_doc) }}" target="_blank" class="doc-link">View File</a>
                    @else
                        <span class="text-muted small">No Doc</span>
                    @endif
                </td>
                @elseif(request('type') == 'event_manager')
                <td>
                    @if($user->role == 'event_manager')
                        <div class="event-pill" style="background: #e1fcef; color: #008643;">
                            Trusted Manager
                        </div>
                    @elseif($user->role == 'staff')
                        <div class="event-pill" style="background: #e3f2fd; color: #1976d2;">
                            Internal Staff
                        </div>
                    @endif
                </td>
                <td><div class="sub-text">{{ $user->created_at->format('d M, Y') }}</div></td>
                @else
                <td>
                    <div class="event-pill">{{ $user->event_type ?? 'Wedding' }}</div>
                    <div class="sub-text">{{ $user->event_date }}</div>
                </td>
                <td>
                    <div class="main-text">{{ $user->budget }}</div>
                    <div class="sub-text">{{ $user->city ?? 'N/A' }}</div>
                </td>
                @endif

                <td>
                    <span class="status-pill {{ $user->status == 0 ? 'p-pending' : ($user->status == 1 ? 'p-approved' : 'p-rejected') }}">
                        {{ $user->status == 0 ? 'Pending' : ($user->status == 1 ? 'Approved' : 'Rejected') }}
                    </span>
                </td>

                <td>
                    <div class="action-flex">
                        <button class="btn-view"
                            onclick="openUserModal('{{ $user->name }}', '{{ $user->email }}', '{{ $user->phone ?? 'N/A' }}', '{{ request('type') == 'venue_owner' ? ($user->venue->name ?? 'N/A') : ($user->event_type ?? 'N/A') }}', '{{ $user->venue->city ?? $user->city ?? 'N/A' }}', '{{ $user->budget ?? 'N/A' }}', `{{ $user->message ?? 'No message' }}`, '{{ request('type') ?? 'client' }}')">
                        View
                        </button>
                        @if($user->status == 0)
                            <a href="{{ route('admin.approve', $user->id) }}" class="link-approve">Approve</a>
                            <button onclick="openRejectModal({{ $user->id }})" class="link-reject">Reject</button>
                        @else
                            <a href="{{ url('/admin/user/delete/'.$user->id) }}" class="link-delete" onclick="return confirm('Delete record?')">Delete</a>
                        @endif
                    </div>
                </td>

                <td>
                    @php
                        $flag = 'OK';
                        $fClass = 'f-ok';
                        $isWedding = strtolower($user->event_type ?? '') == 'wedding';
                        $isLowBudget = strpos($user->budget ?? '', '50,000') !== false;

                        if (empty($user->phone)) {
                            $flag = 'Incomplete';
                            $fClass = 'f-warn';
                        }
                        elseif (preg_match('/[bcdfghjklmnpqrstvwxyz]{5,}/i', $user->message)) {
                            $flag = 'Spam';
                            $fClass = 'f-spam';
                        }
                        elseif ($isWedding && $isLowBudget) {
                            $flag = 'Low Budget';
                            $fClass = 'f-low';
                        }
                    @endphp
                    <span class="flag-badge {{ $fClass }}">{{ $flag }}</span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- Modals and Scripts follow below --}}

<div id="userModal" class="modal-custom" style="display:none;">
    <div class="modal-content-custom shadow-lg">
        <div class="modal-header-custom">
            <h4 id="modalName" style="margin:0; font-weight:700; color:#32325d;">User Profile</h4>
            <span class="close-modal" onclick="closeUserModal()">&times;</span>
        </div>
        <div class="modal-body-custom">
            <p><strong>Email:</strong> <span id="modalEmail"></span></p>
            <p><strong>Phone:</strong> <span id="modalPhone"></span></p>
            <p><strong>Type/Venue:</strong> <span id="modalType"></span></p>
            <p><strong>City:</strong> <span id="modalCity"></span></p>
            <div id="purposeContainer">
                <p><strong>Purpose/Message:</strong></p>
                <div id="modalMessage" class="p-2 bg-light rounded border small" style="color: #525f7f; min-height: 50px;"></div>
            </div>
        </div>
    </div>
</div>

<div id="addManagerModal" class="modal-custom" style="display:none;">
    <div class="modal-content-custom shadow-lg">
        <form action="{{ route('admin.managers.store') }}" method="POST">
            @csrf
            <div class="modal-header-custom">
                <h4 style="margin:0; font-weight:700; color:#32325d;">Add Trusted Event Manager & Staff</h4>
                <span class="close-modal" onclick="closeAddManagerModal()">&times;</span>
            </div>
            <div class="modal-body-custom">
               <div class="form-group mb-3">
    <label class="small font-weight-bold">Full Name</label>
    <input type="text" 
           name="name" 
           class="form-control" 
           placeholder="Enter Name" 
           required 
           maxlength="25" 
           style="border-radius:8px;">
</div>
                <div class="form-group mb-3">
    <label class="small font-weight-bold">Email Address</label>
    <input type="email" 
           name="email" 
           class="form-control" 
           placeholder="Enter Email" 
           required 
           maxlength="40" 
           autocomplete="off" 
           style="border-radius:8px;">
</div>
                <div class="form-group mb-3">
    <label class="small font-weight-bold">Phone Number</label>
    <input type="tel" 
           name="phone" 
           class="form-control" 
           placeholder="Enter 10-digit number" 
           required 
           pattern="\d{10}" 
           title="Must be exactly 10 digits"
           oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);"
           style="border-radius:8px;">
</div>

<div class="form-group mb-3">
    <label class="small font-weight-bold">Password</label>
    <input type="password" 
           name="password" 
           class="form-control" 
           placeholder="Enter Password" 
           required 
           autocomplete="off" 
           style="border-radius:8px;">
    <small class="text-muted">6-12 chars: 1 Capital, 1 small, 1 number, 1 special character</small>
</div>
                <div class="form-group mb-3">
                    <label class="small font-weight-bold">Role</label>
                    <select name="role" class="form-control" required>
                        <option value="event_manager">Event Manager</option>
                        <option value="staff">Staff</option>
                    </select>
                </div>
                <div class="form-group mb-3">
    <label class="small font-weight-bold">City</label>
    <input type="text" 
           name="city" 
           class="form-control" 
           placeholder="Enter City" 
           required 
           maxlength="25" 
           style="border-radius:8px;">
</div>
                <button type="submit" class="btn-view" style="background:#5e72e4; width:100%; margin-top:15px; padding:12px; font-weight:700;">Save Manager Account</button>
            </div>
        </form>
    </div>
</div>

<div id="rejectModal" class="modal-custom" style="display:none;">
    <div class="modal-content-custom shadow-lg">
        <form id="rejectForm" method="POST" action="">
            @csrf
            <div class="modal-header-custom">
                <h4 style="margin:0; font-weight:700; color:#32325d;">Reject User</h4>
                <span class="close-modal" onclick="closeRejectModal()">&times;</span>
            </div>
            <div class="modal-body-custom">
                <label class="small font-weight-bold">Reason for Rejection:</label>
                <textarea name="reason" class="form-control" placeholder="Please explain why..." required style="width:100%; border-radius:8px; border:1px solid #ddd; padding:10px; min-height:100px;"></textarea>
                <button type="submit" class="btn-view" style="background:#f5365c; width:100%; margin-top:15px; padding:12px; font-weight:700;">Submit Rejection</button>
            </div>
        </form>
    </div>
</div>

<style>
.tab-btn {
    padding: 8px 18px;
    border-radius: 20px;
    border: 1px solid #5e72e4;
    color: #5e72e4;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.85rem;
    transition: all 0.3s ease;
}
.tab-btn:hover {
    background: #eef2ff;
    color: #3f51b5;
}
.active-tab {
    background: linear-gradient(135deg, #5e72e4, #825ee4);
    color: white !important;
    border: none;
    box-shadow: 0 3px 8px rgba(94, 114, 228, 0.3);
}
.clean-table-wrapper { background: #fff; border-radius: 15px; padding: 5px; }
.clean-table { width: 100%; border-collapse: collapse; }
.clean-table th { border-bottom: 1px solid #f0f0f0; padding: 18px; color: #8898aa; font-size: 0.8rem; text-transform: uppercase; }
.clean-table td { padding: 20px 18px; border-bottom: 1px solid #f8f9fe; }
.main-text { font-weight: 600; color: #32325d; margin-bottom: 2px; }
.sub-text { color: #8898aa; font-size: 0.85rem; }
.event-pill { background: #e3f2fd; color: #1976d2; padding: 2px 10px; border-radius: 4px; font-size: 0.75rem; font-weight: 700; display: inline-block; }
.doc-link { color: #5e72e4; font-size: 0.8rem; font-weight: 600; text-decoration: none; }
.status-pill { padding: 5px 15px; border-radius: 30px; font-size: 0.75rem; font-weight: 700; }
.p-pending { background: #ffeccf; color: #b45d00; }
.p-approved { background: #e1fcef; color: #008643; }
.p-rejected { background: #ffdada; color: #c00000; }
.action-flex { display: flex; gap: 15px; align-items: center; }
.btn-view { background: #5e72e4; color: white; border: none; padding: 4px 12px; border-radius: 5px; font-size: 0.8rem; cursor: pointer; }
.link-approve { color: #2dce89; font-weight: 700; text-decoration: none; font-size: 0.8rem; }
.link-reject, .link-delete { color: #f5365c; font-weight: 700; text-decoration: none; font-size: 0.8rem; background: none; border: none; cursor: pointer; }
.flag-badge { padding: 4px 10px; border-radius: 5px; font-size: 0.7rem; font-weight: 800; color: white; }
.f-ok { background: #2dce89; }
.f-warn { background: #fb6340; }
.f-spam { background: #f5365c; }
.f-low { background: #5e72e4; }
.modal-custom { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: flex; justify-content: center; align-items: center; z-index: 9999; }
.modal-content-custom { background: white; width: 480px; border-radius: 15px; overflow: hidden; animation: slideIn 0.3s ease; }
.modal-header-custom { padding: 20px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; }
.modal-body-custom { padding: 25px; }
.close-modal { cursor: pointer; font-size: 1.5rem; color: #adb5bd; }
@keyframes slideIn { from { transform: translateY(-20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
</style>

<script>
// Real-time table filter logic
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('tableSearchInput');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const value = this.value.toLowerCase();
            const rows = document.querySelectorAll('.clean-table tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(value)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
});

function openUserModal(name, email, phone, type, city, budget, message, role = 'client') {
    document.getElementById('modalName').innerText = name;
    document.getElementById('modalEmail').innerText = email;
    document.getElementById('modalPhone').innerText = phone;
    document.getElementById('modalMessage').innerText = message;

    const venueRow = document.getElementById('modalType').parentElement;
    const cityRow = document.getElementById('modalCity').parentElement;
    const purposeSection = document.getElementById('purposeContainer');

    if (role === 'event_manager') {
        venueRow.style.display = 'none';
        cityRow.style.display = 'none';
        purposeSection.style.display = 'none';
        document.getElementById('modalName').innerText = name + " (Internal Staff)";
    } else if (role === 'venue_owner') {
        venueRow.style.display = 'block';
        cityRow.style.display = 'block';
        purposeSection.style.display = 'none';
        document.getElementById('modalType').innerText = type;
        document.getElementById('modalCity').innerText = city;
    } else {
        venueRow.style.display = 'block';
        cityRow.style.display = 'block';
        purposeSection.style.display = 'block';
        document.getElementById('modalType').innerText = type;
        document.getElementById('modalCity').innerText = city;
    }
    document.getElementById('userModal').style.display = 'flex';
}

function openRejectModal(id) {
    document.getElementById('rejectForm').action = "/admin/reject/" + id;
    document.getElementById('rejectModal').style.display = 'flex';
}
function closeUserModal() { document.getElementById('userModal').style.display = 'none'; }
function closeRejectModal() { document.getElementById('rejectModal').style.display = 'none'; }
function openAddManagerModal() {
    const modal = document.getElementById('addManagerModal');
    const form = modal.querySelector('form');
    if(form) form.reset();
    modal.style.display = 'flex';
}
function closeAddManagerModal() {
    document.getElementById('addManagerModal').style.display = 'none';
}

window.onclick = function(event) {
    if (event.target.className === 'modal-custom') {
        closeUserModal();
        closeRejectModal();
        closeAddManagerModal();
    }
}
</script>
@endsection