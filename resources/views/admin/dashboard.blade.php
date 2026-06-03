@extends('layouts.admin')

@section('admin_content')
<div class="container-fluid">
    <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom">
        <div>
            <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Dashboard</h1>
            <p class="text-muted mb-0">You have <strong>{{ $totalUsers }}</strong> total users across all categories.</p>
        </div>
        <div class="d-none d-sm-block">
            <button class="btn btn-sm btn-primary shadow-sm"><i class="fas fa-download fa-sm text-white-50"></i> Generate Report</button>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-white-50 small text-uppercase">Events</div>
                            <div class="h3 font-weight-bold mb-0">{{ $totalEvents }}</div>
                        </div>
                        <i class="fas fa-calendar-check fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-white-50 small text-uppercase">Venues</div>
                            <div class="h3 font-weight-bold mb-0">{{ $totalVenues }}</div>
                        </div>
                        <i class="fas fa-map-marker-alt fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-white-50 small text-uppercase">Bookings</div>
                            <div class="h3 font-weight-bold mb-0">{{ $totalBookings }}</div>
                        </div>
                        <i class="fas fa-shopping-cart fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3 border-0">
                    <h6 class="m-0 font-weight-bold text-dark">Venues Awaiting Approval</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 px-4">Venue Name</th>
                                    <th class="border-0">Owner</th>
                                    <th class="border-0">Daily Rate</th>
                                    <th class="border-0 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendingListings as $venue)
                                <tr>
                                    <td class="px-4"><strong>{{ $venue->name }}</strong></td>
                                    <td>{{ $venue->owner->name ?? 'N/A' }}</td>
                                    <td class="text-success font-weight-bold">₹{{ number_format($venue->price) }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.venues', $venue->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i> View & Approve
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        <i class="fas fa-check-circle mb-2 fa-2x"></i><br>
                                        All venue listings have been reviewed!
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="m-0 font-weight-bold text-dark">User Breakdown</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-success-light text-success p-3 mr-3">
                            <i class="fas fa-building"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 font-weight-bold">Venue Owners</h6>
                            <small class="text-muted">Total Registered</small>
                        </div>
                        <div class="h5 mb-0 font-weight-bold">{{ $totalVenueOwners }}</div>
                    </div>
                    
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-info-light text-info p-3 mr-3">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 font-weight-bold">Event Managers</h6>
                            <small class="text-muted">Trusted Partners</small>
                        </div>
                        <div class="h5 mb-0 font-weight-bold">{{ $totalEventManagers }}</div>
                    </div>

                    <hr>

                    <div class="p-3 bg-light rounded border">
                        <h6 class="mb-3 font-weight-bold text-danger"><i class="fas fa-exclamation-circle mr-1"></i> Pending Review</h6>
                        
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <small class="text-muted">New Client Requests:</small>
                            <span class="badge badge-danger badge-pill">{{ $pendingClientsCount }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <small class="text-muted">New Venue Requests:</small>
                            <span class="badge badge-primary badge-pill">{{ $pendingVenuesCount }}</span>
                        </div>

                        <div class="row no-gutters">
                            <div class="col-6 pr-1">
                               <a href="{{ route('admin.users', ['type' => 'client', 'status' => '0']) }}" class="btn btn-xs btn-outline-danger btn-block font-weight-bold" style="font-size: 11px;">Review Clients</a>
                            </div>
                            <div class="col-6 pl-1">
                               <a href="{{ route('admin.users', ['type' => 'venue_owner', 'status' => '0']) }}" class="btn btn-xs btn-outline-primary btn-block font-weight-bold" style="font-size: 11px;">Review Venues</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 h-100">
               <div class="card-header bg-white py-3 border-0">
    <h6 class="m-0 font-weight-bold text-dark">Business Scaling (Monthly Client Growth)</h6>
</div>
                <div class="card-body">
                    <div style="height: 250px; position: relative;">
                        <canvas id="businessGrowthChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        
 
      <div class="col-lg-4">
        <div class="card shadow-sm border-0 h-100">
    <div class="card-header bg-dark text-white py-3 border-0">
        <h6 class="m-0 font-weight-bold">Performance Summary</h6>
    </div>
    <div class="card-body">
       
        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="text-muted small font-weight-bold text-uppercase">
                    {{ $currentMonthDate->format('F') }} Bookings
                </span>
                <span class="badge badge-success">{{ $currentMonthEvents }}</span>
            </div>
            <div class="progress progress-sm">
                <div class="progress-bar bg-success" style="width: {{ min($currentMonthEvents * 10, 100) }}%"></div>
            </div>
        </div>
         <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="text-muted small font-weight-bold text-uppercase">
                    {{ $nextMonthDate->format('F') }} Bookings
                </span>
                <span class="badge badge-info">{{ $nextMonthEvents }}</span>
            </div>
            <div class="progress progress-sm">
<div class="progress-bar bg-info" style="width: {{ min($nextMonthEvents * 10, 100) }}%"></div>
        </div>
        </div>
        
        <hr>
        <div class="text-center">
            <a href="{{ route('admin.reports') }}" class="btn btn-sm btn-link text-primary font-weight-bold">
                Detailed Report Center <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
    </div>
</div>
</div>
</div>

    
<div class="row mt-4">

    {{-- EVENT STATUS PIE CHART --}}
    <div class="col-md-6 mb-4">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                Event Status Overview
            </div>

            <div class="card-body">
                <canvas id="eventStatusChart"></canvas>
            </div>
        </div>
    </div>

    {{-- PAYMENT STATUS CHART --}}
    <div class="col-md-6 mb-4">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                Payment Status
            </div>

            <div class="card-body">
                <canvas id="paymentChart"></canvas>
            </div>
        </div>
    </div>

</div>

<div class="row">

    {{-- MONTHLY REVENUE --}}
    <div class="col-md-6 mb-4">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                Monthly Revenue
            </div>

            <div class="card-body">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>

    {{-- MANAGER WORKLOAD --}}
    <div class="col-md-6 mb-4">
        <div class="card shadow">
            <div class="card-header bg-warning text-dark">
                Manager Workload
            </div>

            <div class="card-body">
                <canvas id="managerChart"></canvas>
            </div>
        </div>
    </div>

</div>

<style>
    .bg-success-light { background-color: #e8f5e9; }
    .bg-info-light { background-color: #e3f2fd; }
    .opacity-50 { opacity: 0.5; }
    .btn-xs { padding: .25rem .4rem; line-height: 1.5; border-radius: .2rem; }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    var ctx = document.getElementById('businessGrowthChart').getContext('2d');
    
    // Create a subtle gradient for the fill
    var gradient = ctx.createLinearGradient(0, 0, 0, 250);
    gradient.addColorStop(0, 'rgba(78, 115, 223, 0.3)');
    gradient.addColorStop(1, 'rgba(78, 115, 223, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Total Clients',
                data: @json($chartData),
                borderColor: '#4e73df',
                backgroundColor: gradient, // Use the gradient
                fill: true,
                tension: 0.4, // Smooth curve
                borderWidth: 3,
                pointRadius: 5,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#4e73df',
                pointBorderWidth: 2
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: { legend: { display: false } }, // Hide legend for cleaner look
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1, // Fixes the 0.5 decimal issue
                        precision: 0
                    },
                    grid: { drawBorder: false }
                },
                x: { grid: { display: false } }
            }
        }
    });
});
</script>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
window.addEventListener('load', function() {
    // 1. Event Status Pie
    new Chart(document.getElementById('eventStatusChart').getContext('2d'), {
        type: 'pie',
        data: {
            labels: ['Scheduled', 'Completed', 'Pending', 'Cancelled'],
            datasets: [{
                data: [{{ $scheduledCount ?? 0 }}, {{ $completedCount ?? 0 }}, {{ $pendingCount ?? 0 }}, {{ $cancelledCount ?? 0 }}],
                backgroundColor: ['#007bff', '#28a745', '#ffc107', '#dc3545']
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // 2. Payment Status
    new Chart(document.getElementById('paymentChart').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: ['Paid', 'Partial', 'Unpaid'],
            datasets: [{
                data: [{{ $paidCount ?? 0 }}, {{ $partialCount ?? 0 }}, {{ $unpaidCount ?? 0 }}],
                backgroundColor: ['#28a745', '#ffc107', '#dc3545']
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // 3. Revenue
    new Chart(document.getElementById('revenueChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
            datasets: [{
                label: 'Revenue',
                data: [{{ $monthlyRevenue[0] ?? 0 }},
       {{ $monthlyRevenue[1] ?? 0 }},
       {{ $monthlyRevenue[2] ?? 0 }},
       {{ $monthlyRevenue[3] ?? 0 }},
       {{ $monthlyRevenue[4] ?? 0 }},
       {{ $monthlyRevenue[5] ?? 0 }},
       {{ $monthlyRevenue[6] ?? 0 }},
       {{ $monthlyRevenue[7] ?? 0 }},
       {{ $monthlyRevenue[8] ?? 0 }},
       {{ $monthlyRevenue[9] ?? 0 }},
       {{ $monthlyRevenue[10] ?? 0 }},
       {{ $monthlyRevenue[11] ?? 0 }}],
                backgroundColor: '#007bff'
            }]
        },
        // Apply this to Manager Workload and Revenue charts
options: {
    responsive: true,
    maintainAspectRatio: false,
    scales: {
        y: {
            beginAtZero: true,
            ticks: {
                stepSize: 1, // Forces integer increments
                precision: 0
            }
        }
    }
}
    });

    // 4. Manager Workload
    new Chart(document.getElementById('managerChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: [@foreach($managerWorkload as $m) '{{ $m->name }}', @endforeach],
            datasets: [{
                label: 'Events Managed',
                data: [@foreach($managerWorkload as $m) {{ $m->managed_bookings_count }}, @endforeach],
                backgroundColor: '#ffc107'
            }]
        },
       // Apply this to Manager Workload and Revenue charts
options: {
    responsive: true,
    maintainAspectRatio: false,
    scales: {
        y: {
            beginAtZero: true,
            ticks: {
                stepSize: 1, // Forces integer increments
                precision: 0
            }
        }
    }
}
    });
});
</script>

@endsection