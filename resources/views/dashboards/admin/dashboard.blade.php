@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('css')
<style>
    /* Dashboard specific tweaks */
    .dashboard-stat-card {
        border-radius: 12px;
        color: #fff;
        padding: 20px;
        position: relative;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        margin-bottom: 20px;
        border: none;
    }
    .dashboard-stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }
    .dashboard-stat-card h3 {
        font-size: 2.5rem;
        font-weight: 700;
        margin: 0;
    }
    .dashboard-stat-card p {
        font-size: 1rem;
        opacity: 0.9;
        margin: 0;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .dashboard-stat-card .icon {
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 4rem;
        opacity: 0.2;
    }

    /* Gradients */
    .bg-gradient-primary { background: linear-gradient(45deg, #4099ff, #73b4ff); }
    .bg-gradient-success { background: linear-gradient(45deg, #2ed8b6, #59e0c5); }
    .bg-gradient-warning { background: linear-gradient(45deg, #FFB64D, #ffcb80); }
    .bg-gradient-danger { background: linear-gradient(45deg, #FF5370, #ff869a); }
    .bg-gradient-info { background: linear-gradient(45deg, #01a9ac, #01dbdf); }
    .bg-gradient-dark { background: linear-gradient(45deg, #343a40, #5a6268); }

    /* Recent Activity Tables */
    .recent-activity-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        padding: 20px;
        margin-bottom: 20px;
    }
    .recent-activity-card h5 {
        font-weight: 600;
        margin-bottom: 20px;
        color: #333;
        border-bottom: 1px solid #eee;
        padding-bottom: 10px;
    }
    .table-responsive {
        overflow-x: auto;
    }
    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
    }
    .badge-status {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    .badge-pending { background: #ffeeba; color: #856404; }
    .badge-approved { background: #d4edda; color: #155724; }
    .badge-rejected { background: #f8d7da; color: #721c24; }

    /* Dark mode adjustments if theme is dark */
    body.theme-blush .recent-activity-card {
        background: #2b2b40; /* Matches admin_custom.css card bg */
        color: #e0e0e0;
    }
    body.theme-blush .recent-activity-card h5 {
        color: #fff;
        border-bottom-color: #444;
    }
    body.theme-blush .table {
        color: #e0e0e0;
    }
    body.theme-blush .table-hover tbody tr:hover {
        background-color: #34344a;
    }
</style>
@endsection

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Admin Dashboard</h2>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="zmdi zmdi-home"></i> Home</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ul>
                    <button class="btn btn-primary btn-icon mobile_menu" type="button"><i class="zmdi zmdi-sort-amount-desc"></i></button>
                </div>
                <div class="col-lg-5 col-md-6 col-sm-12">
                    <button class="btn btn-primary btn-icon float-right right_icon_toggle_btn" type="button"><i class="zmdi zmdi-arrow-right"></i></button>
                </div>
            </div>
        </div>

        {{-- Stats Row 1 --}}
        <div class="row clearfix">
            <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="dashboard-stat-card bg-gradient-primary">
                    <div class="icon"><i class="zmdi zmdi-car"></i></div>
                    <h3>{{ $counts['cars'] ?? 0 }}</h3>
                    <p>Total Cars</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="dashboard-stat-card bg-gradient-success">
                    <div class="icon"><i class="zmdi zmdi-accounts"></i></div>
                    <h3>{{ $counts['drivers'] ?? 0 }}</h3>
                    <p>Active Drivers</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="dashboard-stat-card bg-gradient-warning">
                    <div class="icon"><i class="zmdi zmdi-gas-station"></i></div>
                    <h3>{{ $counts['fuel_requests'] ?? 0 }}</h3>
                    <p>Fuel Requests</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="dashboard-stat-card bg-gradient-danger">
                    <div class="icon"><i class="zmdi zmdi-assignment"></i></div>
                    <h3>{{ $counts['receive_requests'] ?? 0 }}</h3>
                    <p>Vehicle Requests</p>
                </div>
            </div>
        </div>

        {{-- Stats Row 2 --}}
        <div class="row clearfix">
            <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="dashboard-stat-card bg-gradient-info">
                    <div class="icon"><i class="zmdi zmdi-face"></i></div>
                    <h3>{{ $counts['employees'] ?? 0 }}</h3>
                    <p>Employees</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="dashboard-stat-card bg-gradient-dark">
                    <div class="icon"><i class="zmdi zmdi-city-alt"></i></div>
                    <h3>{{ $counts['departments'] ?? 0 }}</h3>
                    <p>Departments</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="dashboard-stat-card bg-gradient-primary" style="background: linear-gradient(45deg, #6a11cb, #2575fc);">
                    <div class="icon"><i class="zmdi zmdi-account-box"></i></div>
                    <h3>{{ $counts['directors'] ?? 0 }}</h3>
                    <p>Directors</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="dashboard-stat-card bg-gradient-success" style="background: linear-gradient(45deg, #11998e, #38ef7d);">
                    <div class="icon"><i class="zmdi zmdi-file-text"></i></div>
                    <h3>{{ $counts['reports'] ?? 0 }}</h3>
                    <p>Reports</p>
                </div>
            </div>
        </div>

        {{-- Recent Activity & Charts --}}
        <div class="row clearfix">
            {{-- Recent Fuel Requests --}}
            <div class="col-lg-6 col-md-12">
                <div class="recent-activity-card">
                    <h5><i class="zmdi zmdi-gas-station mr-2"></i> Recent Fuel Requests</h5>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Car</th>
                                    <th>Driver</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recent_fuel_requests as $request)
                                <tr>
                                    <td>{{ $request->car->plate_no ?? 'N/A' }}</td>
                                    <td>{{ $request->driver->name ?? 'N/A' }}</td>
                                    <td>
                                        @if($request->status == 'approved')
                                            <span class="badge badge-success">Approved</span>
                                        @elseif($request->status == 'rejected')
                                            <span class="badge badge-danger">Rejected</span>
                                        @else
                                            <span class="badge badge-warning">Pending</span>
                                        @endif
                                    </td>
                                    <td>{{ $request->created_at->diffForHumans() }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center">No recent fuel requests</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Recent Vehicle Requests --}}
            <div class="col-lg-6 col-md-12">
                <div class="recent-activity-card">
                    <h5><i class="zmdi zmdi-car mr-2"></i> Recent Vehicle Requests</h5>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th>Purpose</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recent_receive_requests as $request)
                                <tr>
                                    <td>{{ $request->employee->name ?? 'N/A' }}</td>
                                    <td>{{ Str::limit($request->purpose, 20) }}</td>
                                    <td>
                                        @if($request->status == 'approved')
                                            <span class="badge badge-success">Approved</span>
                                        @elseif($request->status == 'rejected')
                                            <span class="badge badge-danger">Rejected</span>
                                        @else
                                            <span class="badge badge-warning">Pending</span>
                                        @endif
                                    </td>
                                    <td>{{ $request->created_at->diffForHumans() }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center">No recent vehicle requests</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Chart Section --}}
        <div class="row clearfix">
            <div class="col-lg-12 col-md-12">
                <div class="recent-activity-card">
                    <h5><i class="zmdi zmdi-chart mr-2"></i> System Overview</h5>
                    <canvas id="overviewChart" height="100"></canvas>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection

@section('javascript')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Simple Chart.js implementation
    var ctx = document.getElementById('overviewChart').getContext('2d');
    var myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Cars', 'Drivers', 'Fuel Requests', 'Vehicle Requests', 'Employees', 'Departments'],
            datasets: [{
                label: 'Total Count',
                data: [
                    {{ $counts['cars'] ?? 0 }},
                    {{ $counts['drivers'] ?? 0 }},
                    {{ $counts['fuel_requests'] ?? 0 }},
                    {{ $counts['receive_requests'] ?? 0 }},
                    {{ $counts['employees'] ?? 0 }},
                    {{ $counts['departments'] ?? 0 }}
                ],
                backgroundColor: [
                    'rgba(64, 153, 255, 0.6)',
                    'rgba(46, 216, 182, 0.6)',
                    'rgba(255, 182, 77, 0.6)',
                    'rgba(255, 83, 112, 0.6)',
                    'rgba(1, 169, 172, 0.6)',
                    'rgba(52, 58, 64, 0.6)'
                ],
                borderColor: [
                    'rgba(64, 153, 255, 1)',
                    'rgba(46, 216, 182, 1)',
                    'rgba(255, 182, 77, 1)',
                    'rgba(255, 83, 112, 1)',
                    'rgba(1, 169, 172, 1)',
                    'rgba(52, 58, 64, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>

@endsection