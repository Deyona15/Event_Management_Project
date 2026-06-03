<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Manager Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #f8f9fc; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { min-height: 100vh; background: #2c3e50; color: white; position: fixed; z-index: 100; padding-top: 20px; }
        .sidebar a { 
    color: rgba(255,255,255,.8); 
    padding: 12px 15px; /* Reduced padding slightly to fit more text */
    display: flex; /* Use flex to align icon and text perfectly */
    align-items: center; 
    text-decoration: none; 
    transition: 0.3s;
    border-bottom: 1px solid rgba(255,255,255,0.1); 
    white-space: nowrap; /* Prevents text from going to the next line */
    font-size: 14px; /* Slightly smaller font to ensure long titles fit */
}

.sidebar a i {
    width: 25px; /* Gives every icon the exact same width for alignment */
    text-align: center;
}

.sidebar a:hover { 
    background: #34495e; 
    color: white; 
    padding-left: 20px; 
}
        .main-content { margin-left: 16.666667%; padding: 30px; }
        .card { border: none; border-radius: 10px; box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15); }
    </style>
</head>
<body>


    <nav class="col-md-2 d-none d-md-block sidebar shadow">
    <div class="sidebar-header text-center py-4 px-2">
        @php 
            $logoPath = \DB::table('settings')->where('key', 'site_logo')->value('value');
            $siteTitle = \DB::table('settings')->where('key', 'site_name')->value('value') ?? 'Event MS';
        @endphp

        <div class="brand-box d-flex flex-column align-items-center">
            @if($logoPath)
                <img src="{{ asset('storage/' . $logoPath) }}?v={{ time() }}" 
                     alt="Logo" 
                     class="img-fluid mb-2" 
                     style="max-height: 55px; width: auto;"
                     onerror="this.style.display='none'">
            @endif
            
            <h5 class="text-white font-weight-bold mb-0">
                {{ $siteTitle }}
            </h5>
        </div>
    </div>
    <ul class="nav flex-column mt-2">
        <li class="nav-item">
            <a href="{{ route('manager.dashboard') }}">
                <i class="fas fa-fw fa-th-large mr-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('manager.clients.index') }}"><i class="fas fa-fw fa-users mr-2"></i> Client Management</a>
        </li>
        <li class="nav-item">
            <a href="{{ route('manager.bookings') }}"><i class="fas fa-fw fa-calendar-alt mr-2"></i> Planning & Scheduling</a>
        </li>
        <li class="nav-item">
            <a href="{{ route('manager.quotations') }}"><i class="fas fa-fw fa-file-contract mr-2"></i> Quotations & Contracts</a>
        </li>
        <li class="nav-item">
            <a href="{{ route('manager.vendorCoordination') }}"><i class="fas fa-fw fa-handshake mr-2"></i> Vendor Coordination</a>
        </li>
        <li class="nav-item">
            <a href="{{ route('manager.billing') }}"><i class="fas fa-fw fa-file-invoice-dollar mr-2"></i> Billing & Payments</a>
        </li>
        <li class="nav-item">
    <a href="{{ route('manager.attendance') }}">
        <i class="fas fa-fw fa-user-check mr-2"></i>
        Staff Attendance
    </a>
</li>

    </ul>

    <div class="px-3 mt-4">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-outline-light btn-sm w-100 font-weight-bold">Logout</button>
        </form>
    </div>
</nav>

            <main class="col-md-10 main-content">
                <nav class="navbar navbar-light bg-white mb-4 shadow-sm rounded p-3">
                    <span class="navbar-brand mb-0 h1">Welcome, {{ Auth::user()->name }}</span>
                </nav>
                @yield('manager_content') 
            </main>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>