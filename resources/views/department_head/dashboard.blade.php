@extends('layouts.department_head')

@section('title', __('message.dashboard'))

@section('css')
<style>
    /* Dashboard specific "Soft UI" overrides */
    .dashboard-wrapper {
        padding: 30px;
        background: #f9fafc;
        min-height: 100vh;
        font-family: 'Outfit', sans-serif;
    }

    /* Sync Welcome Banner with Admin */
    .welcome-banner {
        background: linear-gradient(135deg, #020617 0%, #1e293b 100%);
        border-radius: var(--premium-radius);
        padding: 35px 40px;
        color: #ffffff;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        margin-bottom: 35px;
        position: relative;
        overflow: hidden;
    }

    .welcome-banner::after {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 250px;
        height: 250px;
        background: radial-gradient(circle, rgba(250, 204, 21, 0.08) 0%, transparent 70%);
        border-radius: 50%;
    }

    .welcome-title {
        font-size: 28px;
        font-weight: 800;
        margin: 0 0 8px;
        letter-spacing: -0.5px;
        color: #fff !important;
    }

    .welcome-subtitle {
        font-size: 15px;
        color: rgba(255, 255, 255, 0.7);
        margin: 0;
    }

    .welcome-date {
        background: rgba(255, 255, 255, 0.1);
        padding: 12px 24px;
        border-radius: 16px;
        font-size: 14px;
        font-weight: 600;
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .stat-card {
        padding: 25px;
        border: none;
        background: #fff;
        border-radius: 28px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        transition: all 0.4s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.06);
    }

    .stat-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 20px;
    }

    .stat-label {
        color: #94a3b8;
        font-size: 14px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stat-value {
        font-size: 36px;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 5px;
    }

    .stat-trend {
        font-size: 13px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .trend-up { color: #22c55e; }
    .trend-down { color: #ef4444; }

    .chart-container-card {
        background: #fff;
        border-radius: 32px;
        padding: 30px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.02);
        margin-bottom: 30px;
    }

    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .chart-title {
        font-size: 20px;
        font-weight: 700;
        color: #1e293b;
    }

    /* Right Sidebar Style Menu */
    .sidebar-style-menu {
        background: #fff;
        border-radius: 32px;
        padding: 30px;
        height: 100%;
    }

    .menu-item-soft {
        display: flex;
        align-items: center;
        padding: 15px;
        border-radius: 20px;
        margin-bottom: 15px;
        transition: all 0.3s;
        text-decoration: none !important;
        border: 1px solid transparent;
    }

    .menu-item-soft:hover {
        background: #f8fafc;
        border-color: #f1f5f9;
    }

    .menu-icon-box {
        width: 45px;
        height: 45px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        margin-right: 15px;
    }

    .menu-text-box { flex-grow: 1; }
    .menu-title { font-weight: 700; color: #334155; font-size: 15px; margin: 0; }
    .menu-arrow { color: #94a3b8; font-size: 14px; }

    .progress-status-box {
        margin-top: 40px;
        text-align: center;
    }

    .progress-val {
        font-size: 28px;
        font-weight: 800;
        color: #1e293b;
    }

    .progress-muted {
        color: #94a3b8;
        font-size: 16px;
    }

    /* Table Refresh */
    .modern-table-card {
        background: #fff;
        border-radius: 32px;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0,0,0,0.02);
    }

    .table thead th {
        background: #f8fafc;
        border: none;
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 1px;
        padding: 20px 25px;
    }

    .table tbody td {
        padding: 18px 25px;
        vertical-align: middle;
        border-top: 1px solid #f1f5f9;
        font-weight: 500;
        color: #475569;
    }

    .avatar-sm-circle {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        margin-right: 10px;
    }
</style>
@stop

@section('content')
<div class="dashboard-wrapper">
    <div class="container-fluid">
        <!-- Sync Welcome Banner with Admin -->
        <div class="welcome-banner">
            <div class="welcome-content">
                <h2 class="welcome-title">{{ __('message.welcome_back') }}, {{ explode(' ', Auth::guard('department_head')->user()->name)[0] }}! 👋</h2>
                <p class="welcome-subtitle">Here's a detailed overview of your department's mobility performance.</p>
            </div>
            <div class="welcome-actions">
                <span class="welcome-date">
                    <i class="far fa-calendar-alt"></i>
                    {{ now()->format('l, F j, Y') }}
                </span>
            </div>
        </div>

        <div class="row">
            <!-- Left Side: Statistics & Area Chart -->
            <div class="col-lg-8">
                <!-- Summary Stats (Top Row - 4 Cards) -->
                <div class="row mb-4">
                    <div class="col-md-3 mb-4">
                        <div class="stat-card">
                            <div class="stat-header">
                                <div class="icon-circle-soft bg-soft-orange">
                                    <i class="fas fa-hourglass-half"></i>
                                </div>
                            </div>
                            <div>
                                <p class="stat-label">Pending</p>
                                <h3 class="stat-value">{{ $pendingCount }}</h3>
                                <p class="stat-trend trend-down"><i class="fas fa-arrow-down"></i> -12%</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="stat-card">
                            <div class="stat-header">
                                <div class="icon-circle-soft bg-soft-green">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                            <div>
                                <p class="stat-label">Approved</p>
                                <h3 class="stat-value">{{ $approvedCount }}</h3>
                                <p class="stat-trend trend-up"><i class="fas fa-arrow-up"></i> +8%</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="stat-card">
                            <div class="stat-header">
                                <div class="icon-circle-soft bg-soft-blue">
                                    <i class="fas fa-clipboard-list"></i>
                                </div>
                            </div>
                            <div>
                                <p class="stat-label">In-Process</p>
                                <h3 class="stat-value">{{ $totalCount - ($approvedCount + $pendingCount + $rejectedCount) }}</h3>
                                <p class="stat-trend trend-up"><i class="fas fa-circle"></i> Active</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="stat-card">
                            <div class="stat-header">
                                <div class="icon-circle-soft bg-soft-red">
                                    <i class="fas fa-ban"></i>
                                </div>
                            </div>
                            <div>
                                <p class="stat-label">Rejected</p>
                                <h3 class="stat-value">{{ $rejectedCount }}</h3>
                                <p class="stat-trend trend-up"><i class="fas fa-arrow-up"></i> +4%</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Activity Area Chart -->
                <div class="chart-container-card">
                    <div class="chart-header">
                        <h3 class="chart-title">Department Mobility Trends</h3>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-light round" type="button">This Year</button>
                        </div>
                    </div>
                    <div id="mobility-area-chart"></div>
                </div>

                <!-- Recent Activity Table -->
                <div class="modern-table-card">
                    <div class="px-4 py-4 d-flex justify-content-between align-items-center">
                        <h3 class="chart-title mb-0">Recent Operational Stream</h3>
                        <a href="{{ route('department.requests') }}" class="btn btn-sm btn-light">View All Stream</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th>{{ __('message.passenger_name') }}</th>
                                    <th>Destination</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentRequests as $req)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($req->employee->name ?? 'User') }}&background=f1f5f9&color=64748b" class="avatar-sm-circle">
                                            <span>{{ $req->employee->name ?? 'N/A' }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $req->end_location ?? 'N/A' }}</td>
                                    <td>
                                        @php
                                            $badgeColor = $req->dept_head_status == 'approved' ? '#f0fdf4' : ($req->dept_head_status == 'rejected' ? '#fef2f2' : '#fff7ed');
                                            $textColor = $req->dept_head_status == 'approved' ? '#16a34a' : ($req->dept_head_status == 'rejected' ? '#dc2626' : '#d97706');
                                        @endphp
                                        <span style="background: {{ $badgeColor }}; color: {{ $textColor }}; padding: 6px 14px; border-radius: 12px; font-size: 11px; font-weight: 700; text-transform: uppercase;">
                                            {{ ucfirst($req->dept_head_status ?? 'pending') }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right Side: Secondary Actions & Progress -->
            <div class="col-lg-4">
                <div class="sidebar-style-menu">
                    <!-- Quick Actions -->
                    <a href="{{ route('department.requests') }}" class="menu-item-soft">
                        <div class="menu-icon-box bg-soft-orange">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <div class="menu-text-box">
                            <p class="menu-title">Process Requests</p>
                        </div>
                        <i class="fas fa-chevron-right menu-arrow"></i>
                    </a>
                    
                    <a href="{{ route('department.my_requests') }}" class="menu-item-soft">
                        <div class="menu-icon-box bg-soft-purple">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="menu-text-box">
                            <p class="menu-title">Personal Mobility</p>
                        </div>
                        <i class="fas fa-chevron-right menu-arrow"></i>
                    </a>

                    <a href="{{ route('department.profile') }}" class="menu-item-soft">
                        <div class="menu-icon-box bg-soft-blue">
                            <i class="fas fa-user-cog"></i>
                        </div>
                        <div class="menu-text-box">
                            <p class="menu-title">Account Settings</p>
                        </div>
                        <i class="fas fa-chevron-right menu-arrow"></i>
                    </a>

                    <!-- Circular Status Section -->
                    <div class="progress-status-box">
                        <div id="status-donut-chart"></div>
                        <div class="mt-4">
                            <p class="progress-muted mb-1">Approval Efficiency</p>
                            <h4 class="progress-val">{{ $totalCount > 0 ? round(($approvedCount / $totalCount) * 100) : 0 }}% <span class="progress-muted">/ 100%</span></h4>
                        </div>
                    </div>

                    <!-- Mini Bar Chart (Secondary View) -->
                    <div class="mt-5">
                        <div class="chart-header">
                            <p class="stat-label">Minimum</p>
                            <p class="stat-label">Maximum</p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="font-weight-bold mb-0">2,140</h4>
                            <h4 class="font-weight-bold mb-0">12,870</h4>
                        </div>
                        <div id="mini-bar-chart"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('javascript')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // 1. Smooth Area Chart (Mobility Trends)
        var areaOptions = {
            series: [{
                name: 'Requests',
                data: @json(array_column($performanceTrends, 'approved'))
            }, {
                name: 'Total Volume',
                data: @json(array_column($performanceTrends, 'total'))
            }],
            chart: {
                height: 380,
                type: 'area',
                toolbar: { show: false },
                fontFamily: 'Outfit, sans-serif'
            },
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 4 },
            colors: ['#f97316', '#ef4444'],
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.4,
                    opacityTo: 0.05,
                    stops: [0, 90, 100]
                }
            },
            xaxis: {
                categories: @json(array_column($performanceTrends, 'month')),
                axisBorder: { show: false },
                axisTicks: { show: false }
            },
            yaxis: { show: false },
            grid: {
                borderColor: '#f1f5f9',
                strokeDashArray: 4,
                padding: { left: 0, right: 0 }
            },
            tooltip: { theme: 'light', x: { show: false } },
            legend: { show: false }
        };
        new ApexCharts(document.querySelector("#mobility-area-chart"), areaOptions).render();

        // 2. Status Donut Chart (Right Sidebar)
        var donutOptions = {
            series: [{{ $approvedCount }}, {{ $pendingCount }}, {{ $rejectedCount }}],
            chart: {
                height: 320,
                type: 'donut',
                fontFamily: 'Outfit, sans-serif'
            },
            labels: ['Approved', 'Pending', 'Rejected'],
            colors: ['#22c55e', '#f97316', '#ef4444'],
            stroke: { width: 0 },
            plotOptions: {
                pie: {
                    donut: {
                        size: '85%',
                        labels: {
                            show: true,
                            name: { show: false },
                            total: {
                                show: true,
                                label: 'Total',
                                formatter: function() { return {{ $totalCount }}; }
                            }
                        }
                    }
                }
            },
            legend: { show: false },
            dataLabels: { enabled: false },
            tooltip: { enabled: true }
        };
        new ApexCharts(document.querySelector("#status-donut-chart"), donutOptions).render();

        // 3. Mini Bar Chart
        var miniBarOptions = {
            series: [{
                data: [12, 19, 26, 45, 30, 17, 24]
            }],
            chart: {
                type: 'bar',
                height: 120,
                sparkline: { enabled: true }
            },
            plotOptions: {
                bar: {
                    borderRadius: 6,
                    columnWidth: '50%',
                    distributed: true
                }
            },
            colors: ['#facc15', '#fb923c', '#fb7185', '#ef4444', '#f87171', '#fbbf24', '#f59e0b'],
            tooltip: { enabled: false }
        };
        new ApexCharts(document.querySelector("#mini-bar-chart"), miniBarOptions).render();
    });
</script>
@endsection
