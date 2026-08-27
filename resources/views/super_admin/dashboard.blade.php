@extends('layouts.super')

@section('title', 'Super Admin Dashboard')

@section('css')
<link href="{{ asset('lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
<link href="{{ asset('lib/animate/animate.min.css') }}" rel="stylesheet">
<style>
    /* Remove default content padding for full-width hero */
    section.content {
        padding: 0 !important;
        margin: 0 !important;
        background: #f9fafb;
    }

    /* Hero Section */
    .dashboard-hero {
        position: relative;
        height: 600px;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        overflow: hidden;
    }

    .dashboard-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('{{ asset("img/carousel-bg-1.jpg") }}') center center/cover;
        opacity: 0.15;
        z-index: 1;
    }

    .hero-content-wrapper {
        position: relative;
        z-index: 10;
        height: 100%;
        display: flex;
        align-items: center;
        padding: 0 50px;
    }

    .hero-text-content {
        color: white;
        max-width: 700px;
    }

    .hero-badge {
        display: inline-block;
        background: rgba(250, 204, 21, 0.2);
        color: #facc15;
        padding: 8px 20px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 1px;
        margin-bottom: 20px;
        text-transform: uppercase;
    }

    .hero-title {
        font-size: 52px;
        font-weight: 900;
        line-height: 1.2;
        margin-bottom: 20px;
        text-shadow: 0 4px 20px rgba(0,0,0,0.3);
    }

    .hero-title .highlight {
        color: #facc15;
    }

    .hero-subtitle {
        font-size: 18px;
        color: rgba(255,255,255,0.8);
        margin-bottom: 30px;
        line-height: 1.6;
    }

    /* Stats Boxes Floating on Hero */
    .floating-stats-row {
        position: absolute;
        bottom: -60px;
        left: 50px;
        right: 50px;
        z-index: 20;
        display: flex;
        gap: 20px;
    }

    .stat-card-hero {
        flex: 1;
        background: white;
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.15);
        transition: all 0.3s ease;
        border: 1px solid #f3f4f6;
    }

    .stat-card-hero:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 50px rgba(0,0,0,0.2);
    }

    .stat-icon-box {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 15px;
        font-size: 22px;
    }

    .stat-icon-box.gold { background: #facc15; color: #0f172a; }
    .stat-icon-box.blue { background: #3b82f6; color: white; }
    .stat-icon-box.green { background: #10b981; color: white; }
    .stat-icon-box.red { background: #ef4444; color: white; }

    .stat-label {
        font-size: 13px;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }

    .stat-value {
        font-size: 32px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1;
    }

    .stat-trend {
        font-size: 12px;
        font-weight: 600;
        color: #10b981;
        margin-top: 8px;
    }

    /* Content Section */
    .dashboard-content {
        padding: 100px 50px 50px 50px;
        background: #f9fafb;
    }

    .section-header {
        margin-bottom: 30px;
    }

    .section-title {
        font-size: 28px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 10px;
    }

    .section-subtitle {
        color: #6b7280;
        font-size: 15px;
    }

    /* Premium Card */
    .premium-card {
        background: white;
        border-radius: 16px;
        border: 1px solid #f3f4f6;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
        padding: 30px;
        height: 100%;
        transition: all 0.3s ease;
    }

    .premium-card:hover {
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
        transform: translateY(-2px);
    }

    /* Activity Table */
    .activity-table {
        width: 100%;
    }

    .activity-table thead th {
        background: #f9fafb;
        border: none;
        padding: 15px 20px;
        font-size: 12px;
        font-weight: 700;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .activity-table tbody td {
        padding: 18px 20px;
        border-top: 1px solid #f3f4f6;
        font-size: 14px;
        color: #374151;
    }

    .activity-table tbody tr:hover {
        background: #f9fafb;
    }

    /* Wave Divider */
    .wave-divider {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        overflow: hidden;
        line-height: 0;
    }

    .wave-divider svg {
        position: relative;
        display: block;
        width: calc(100% + 1.3px);
        height: 80px;
    }

    .wave-divider .shape-fill {
        fill: #f9fafb;
    }

    /* Responsive */
    @media (max-width: 1199px) {
        .floating-stats-row {
            position: relative;
            bottom: auto;
            left: auto;
            right: auto;
            margin-top: -40px;
            padding: 0 20px;
        }

        .dashboard-content {
            padding: 60px 20px 30px 20px;
        }

        .hero-content-wrapper {
            padding: 0 20px;
        }

        .hero-title {
            font-size: 36px;
        }
    }

    @media (max-width: 768px) {
        .floating-stats-row {
            flex-direction: column;
        }

        .dashboard-hero {
            height: 500px;
        }
    }
</style>
@endsection

@section('content')
<!-- Hero Section -->
<section class="dashboard-hero">
    <div class="hero-content-wrapper">
        <div class="hero-text-content animate__animated animate__fadeInLeft">
            <div class="hero-badge">
                <i class="fas fa-shield-alt mr-2"></i> System Command Center
            </div>
            <h1 class="hero-title">
                Welcome Back, <span class="highlight">{{ Auth::guard('super_admin')->user()->name }}</span>
            </h1>
            <p class="hero-subtitle">
                Master oversight of all bureaus, administrators, and system-wide logistics. Monitor real-time analytics and manage your vehicle fleet with precision.
            </p>
        </div>
    </div>

    <!-- Floating Statistics -->
    <div class="floating-stats-row animate__animated animate__fadeInUp animate__delay-1s">
        <a href="{{ route('super_admin.admins.index') }}" class="text-decoration-none">
            <div class="stat-card-hero">
                <div class="stat-icon-box gold">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div class="stat-label">Board Directors</div>
                <div class="stat-value">{{ $adminCount }}</div>
                <div class="stat-trend"><i class="fas fa-arrow-up mr-1"></i> Active Admins</div>
            </div>
        </a>

        <a href="{{ route('super_admin.information.index') }}" class="text-decoration-none">
            <div class="stat-card-hero">
                <div class="stat-icon-box blue">
                    <i class="fas fa-university"></i>
                </div>
                <div class="stat-label">Department Heads</div>
                <div class="stat-value">{{ $companyCount }}</div>
                <div class="stat-trend"><i class="fas fa-arrow-up mr-1"></i> Active Bureaus</div>
            </div>
        </a>

        <a href="{{ route('super_admin.requests.index') }}" class="text-decoration-none">
            <div class="stat-card-hero">
                <div class="stat-icon-box green">
                    <i class="fas fa-network-wired"></i>
                </div>
                <div class="stat-label">Active Flux</div>
                <div class="stat-value">{{ $requestCount }}</div>
                <div class="stat-trend"><i class="fas fa-arrow-up mr-1"></i> Pending Requests</div>
            </div>
        </a>

        <a href="{{ route('super_admin.reports.index') }}" class="text-decoration-none">
            <div class="stat-card-hero">
                <div class="stat-icon-box red">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div class="stat-label">System Reports</div>
                <div class="stat-value">{{ $reportCount ?? 0 }}</div>
                <div class="stat-trend" style="color: #ef4444;"><i class="fas fa-exclamation-triangle mr-1"></i> Issues Logged</div>
            </div>
        </a>
    </div>

    <!-- Wave Divider -->
    <div class="wave-divider">
        <svg viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V95.8C89.71,123.63,205.15,78.23,321.39,56.44Z" class="shape-fill"></path>
        </svg>
    </div>
</section>

<!-- Dashboard Content -->
<div class="dashboard-content">
    <div class="container-fluid">
        <!-- Analytics Row -->
        <div class="row mb-4">
            <div class="col-lg-8 mb-4">
                <div class="premium-card">
                    <div class="section-header">
                        <h3 class="section-title"><i class="fas fa-chart-line mr-2 text-primary"></i> Bureau Growth Analytics</h3>
                        <p class="section-subtitle">Track the expansion and performance of registered bureaus over time</p>
                    </div>
                    <div id="super-growth-chart" style="min-height: 350px;"></div>
                </div>
            </div>

            <div class="col-lg-4 mb-4">
                <div class="premium-card">
                    <div class="section-header">
                        <h3 class="section-title"><i class="fas fa-robot mr-2 text-warning"></i> AI Insights</h3>
                        <p class="section-subtitle">Intelligent system analytics</p>
                    </div>

                    <div class="alert alert-warning" style="background: #fef3c7; border: none; border-left: 4px solid #f59e0b;">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-exclamation-triangle mr-2 text-warning"></i>
                            <span class="font-weight-bold">System Alert</span>
                        </div>
                        <p class="small mb-0">Predicted {{ $aiInsights['total_alerts'] }} issues across the fleet. Global health at {{ $aiInsights['fleet_health'] }}%.</p>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="small font-weight-bold text-muted">ENGAGEMENT SCORE</span>
                            <span class="small font-weight-bold text-success">+{{ round(array_sum($engagementData)/100, 1) }}%</span>
                        </div>
                        <div class="progress" style="height: 8px; border-radius: 10px; background: #f3f4f6;">
                            <div class="progress-bar bg-success" style="width: 75%"></div>
                        </div>
                    </div>

                    <div id="super-distribution-chart" style="min-height: 250px;"></div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="row">
            <div class="col-12">
                <div class="premium-card p-0 overflow-hidden">
                    <div class="px-4 py-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-1 font-weight-bold" style="color: #fff;"><i class="fas fa-history mr-2"></i> Recent Global Activity</h5>
                                <p class="mb-0 small" style="color: rgba(255,255,255,0.7);">Real-time system events and user actions</p>
                            </div>
                            <span class="badge badge-warning">Live</span>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="activity-table">
                            <thead>
                                <tr>
                                    <th>Activity</th>
                                    <th>Source</th>
                                    <th>User</th>
                                    <th>Timestamp</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentActivities as $activity)
                                <tr>
                                    <td class="font-weight-bold">{{ $activity['activity'] }}</td>
                                    <td>
                                        <span class="badge badge-{{ $activity['source'] == 'Security' ? 'danger' : ($activity['source'] == 'Request' ? 'warning' : 'success') }}">
                                            {{ $activity['source'] }}
                                        </span>
                                    </td>
                                    <td>{{ $activity['user'] }}</td>
                                    <td class="text-muted">{{ $activity['time']->diffForHumans() }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Growth Chart
        var growthOptions = {
            series: [{ 
                name: 'Bureaus', 
                data: @json(array_column($bureauTrends, 'count')) 
            }],
            chart: { 
                height: 350, 
                type: 'area', 
                toolbar: { show: false },
                fontFamily: 'Inter, sans-serif'
            },
            stroke: { 
                curve: 'smooth', 
                width: 3 
            },
            colors: ['#3b82f6'],
            fill: { 
                type: 'gradient', 
                gradient: { 
                    opacityFrom: 0.45, 
                    opacityTo: 0.05 
                } 
            },
            xaxis: { 
                categories: @json(array_column($bureauTrends, 'month')),
                labels: {
                    style: {
                        colors: '#6b7280',
                        fontSize: '12px',
                        fontWeight: 600
                    }
                }
            },
            yaxis: {
                labels: {
                    style: {
                        colors: '#6b7280',
                        fontSize: '12px',
                        fontWeight: 600
                    }
                }
            },
            dataLabels: { enabled: false },
            grid: {
                borderColor: '#f3f4f6',
                strokeDashArray: 4
            }
        };
        new ApexCharts(document.querySelector("#super-growth-chart"), growthOptions).render();

        // Distribution Chart
        var distOptions = {
            series: @json(array_values($statusDistribution)),
            chart: { 
                type: 'donut', 
                height: 280,
                fontFamily: 'Inter, sans-serif'
            },
            labels: ['Pending', 'Approved', 'Rejected'],
            colors: ['#facc15', '#10b981', '#ef4444'],
            legend: { 
                position: 'bottom',
                labels: {
                    colors: '#6b7280',
                    useSeriesColors: false
                }
            },
            plotOptions: { 
                pie: { 
                    donut: { 
                        size: '70%',
                        labels: {
                            show: true,
                            name: {
                                fontSize: '14px',
                                fontWeight: 600,
                                color: '#374151'
                            },
                            value: {
                                fontSize: '24px',
                                fontWeight: 700,
                                color: '#0f172a'
                            }
                        }
                    } 
                } 
            },
            dataLabels: {
                style: {
                    fontSize: '12px',
                    fontWeight: 600
                }
            }
        };
        new ApexCharts(document.querySelector("#super-distribution-chart"), distOptions).render();
    });
</script>
@endpush
