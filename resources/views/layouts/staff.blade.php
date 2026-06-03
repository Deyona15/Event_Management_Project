<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { 
            height: 100vh; position: fixed; top: 0; left: 0; z-index: 100;
            background-color: #2c3e50; box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }
        .sidebar-header { border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar a { 
            color: rgba(255,255,255,.8); padding: 15px 20px; display: flex; 
            align-items: center; text-decoration: none; transition: 0.3s;
            border-bottom: 1px solid rgba(255,255,255,0.05); font-size: 14px;
        }
        .sidebar a i { width: 30px; text-align: center; margin-right: 10px; font-size: 18px; }
        .sidebar a:hover { background: #34495e; color: white !important; }
        .navbar-custom { background: white; border-bottom: 1px solid #e3e6f0; }
        .main-content { margin-left: 16.666667%; } 
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-2 d-none d-md-block sidebar">
                <div class="sidebar-header text-center py-4 px-2">
                    <h5 class="text-white font-weight-bold">Staff Portal</h5>
                </div>

                <ul class="nav flex-column mt-2">
                    <li class="nav-item">
                        <a href="{{ route('staff.dashboard') }}">
                            <i class="fas fa-th-large"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('staff.events') }}">
                            <i class="fas fa-calendar-check"></i> Event Execution
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('staff.tasks') }}">
                            <i class="fas fa-tasks"></i> Task Management
                        </a>
                    </li>
                   <li class="nav-item">
                        <a href="{{ route('staff.profile') }}">
                         <i class="fas fa-user-circle"></i> My Profile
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
                        <span class="navbar-brand mb-0 h1">Staff Operational Panel</span>
                        <span class="ms-auto text-muted">Welcome, <strong>{{ Auth::user()->name }}</strong></span>
                    </div>
                </nav>
                
                <div class="p-2">
                    @yield('staff_content')
                </div>
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
