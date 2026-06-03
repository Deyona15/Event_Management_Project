<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Venue Owner Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body { background-color: #f8f9fa; }
        
        .sidebar { 
            height: 100vh; 
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            background-color: #2c3e50; /* Matches Admin style */
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }

        /* Branding Section */
        .sidebar-header {
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        /* Sidebar Links */
        .sidebar a { 
            color: rgba(255,255,255,.8); 
            padding: 15px 20px; 
            display: flex; 
            align-items: center;
            text-decoration: none; 
            transition: 0.3s;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            font-size: 14px;
            white-space: nowrap;
        }

        .sidebar a i {
            width: 30px;
            text-align: center;
            margin-right: 10px;
            font-size: 18px;
        }

        .sidebar a:hover { 
            background: #34495e; 
            color: white !important; 
            padding-left: 25px;
        }

        .navbar-custom { 
            background: white; 
            border-bottom: 1px solid #e3e6f0; 
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }

        .main-content { margin-left: 16.666667%; } 
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-2 d-none d-md-block sidebar">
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
                        <h5 class="text-white font-weight-bold mb-0">{{ $siteTitle }}</h5>
                    </div>
                </div>

                <ul class="nav flex-column mt-2">
                    <li class="nav-item">
                        <a href="{{ route('venue.dashboard') }}">
                            <i class="fas fa-th-large"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('venue.my_venues') }}">
                            <i class="fas fa-building"></i> My Venues
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('venue.availability') }}">
                            <i class="fas fa-calendar-alt"></i> Availability
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('venue.bookings') }}">
                            <i class="fas fa-envelope"></i> Booking Requests
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('venue.offers.index') }}">
                            <i class="fas fa-tag"></i> Pricing & Offers
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('venue.invoices') }}">
                            <i class="fas fa-file-invoice"></i> Invoices
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('venue.profile') }}">
                            <i class="fas fa-user"></i> Profile
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('venue.settings') }}">
                            <i class="fas fa-cog me-2"></i> Settings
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

            <main class="col-md-10 main-content px-md-4">
                <nav class="navbar navbar-expand-lg navbar-custom mb-4 py-3 rounded mt-3 mx-2">
                    <div class="container-fluid">
                        <span class="navbar-brand mb-0 h1">Venue Owner Panel</span>
                        <span class="ms-auto text-muted">Welcome, <strong>{{ Auth::user()->name }}</strong></span>
                    </div>
                </nav>
                
                <div class="p-2">
                    @yield('owner_content')
                </div>
            </main>
        </div>
    </div>
</body>
</html>