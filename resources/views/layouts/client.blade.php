<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard | CRM</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #f8f9fc; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        .sidebar { 
            min-height: 100vh; 
            background: #2c3e50; 
            color: white; 
            position: fixed;
            z-index: 100;
            padding-top: 20px;
        }
        
        .sidebar a { 
            color: rgba(255,255,255,.8); 
            padding: 15px 20px; 
            display: block; 
            text-decoration: none; 
            transition: 0.3s;
            border-bottom: 1px solid rgba(255,255,255,0.1); 
        }
        
        .sidebar a:hover { 
            background: #34495e; 
            color: white; 
            padding-left: 25px; 
        }

        .main-content { margin-left: 16.666667%; padding: 30px; }

        .navbar-custom {
            background: white;
            border-bottom: 1px solid #e3e6f0;
            border-radius: 8px;
        }

        /* Minimalist Status Badges */
        .status-badge { 
            padding: 4px 12px; 
            border-radius: 20px; 
            font-size: 11px; 
            font-weight: 800; 
            text-transform: uppercase; 
            display: inline-block; 
        }
        .st-pending { background: #fffaf0; color: #9c4221; border: 1px solid #feebc8; }
        .st-approved { background: #f0fff4; color: #22543d; border: 1px solid #c6f6d5; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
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
                        <small class="text-white-50 small">Client Portal</small>
                    </div>
                </div>
                
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a href="{{ route('client.dashboard') }}">
                            <i class="fas fa-fw fa-tachometer-alt mr-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('client.venues') }}">
                            <i class="fas fa-fw fa-search mr-2"></i> Browse Venues
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('client.my_bookings') }}">
                            <i class="fas fa-fw fa-calendar-check mr-2"></i> My Bookings
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('client.quotations') }}">
                            <i class="fas fa-fw fa-file-invoice-dollar mr-2"></i> My Quotations
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a href="{{ route('client.contracts') }}">
                            <i class="fas fa-fw fa-file-signature mr-2"></i> My Contracts
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a href="{{ route('client.invoices') }}">
                            <i class="fas fa-fw fa-file-invoice-dollar mr-2"></i> My Invoices
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('client.profile') }}">
                            <i class="fas fa-fw fa-user mr-2"></i> Profile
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
                    <div class="ml-auto">
                        <span class="badge badge-light p-2 text-muted">Role: Client</span>
                    </div>
                </nav>

                @yield('client_content') 
            </main>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>