@extends('layouts.vehicle_manager')

@section('title', 'Vehicle Manager Dashboard')

@section('css')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

    :root {
        --dashboard-bg: #f9fafb;
        --card-bg: #ffffff;
        --text-dark: #151d48;
        --text-muted: #737791;
        --border-color: #f3f4f6;
    }

    /* Welcome Banner */
    .welcome-banner {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        border-radius: 16px;
        padding: 30px;
        color: #ffffff;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        margin-bottom: 25px;
    }

    .welcome-title {
        font-size: 24px;
        font-weight: 800;
        margin: 0 0 8px;
        letter-spacing: -0.5px;
    }

    .welcome-subtitle {
        font-size: 14px;
        color: rgba(255, 255, 255, 0.7);
        margin: 0;
    }

    .welcome-date {
        background: rgba(255, 255, 255, 0.1);
        padding: 10px 20px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
        backdrop-filter: blur(4px);
    }

    section.content {
        background-color: var(--dashboard-bg) !important;
        font-family: 'Poppins', sans-serif;
    }

    .main-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 24px;
        margin-bottom: 24px;
    }

    @media (min-width: 1200px) {
        .main-grid {
            grid-template-columns: 60% 40%;
        }
    }

    .premium-panel {
        background: var(--card-bg);
        border-radius: 20px;
        border: none;
        box-shadow: 0 5px 20px rgba(0,0,0,0.02);
        padding: 24px;
        height: 100%;
        transition: transform 0.3s ease;
    }

    .panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .panel-title {
        font-size: 20px;
        font-weight: 700;
        color: var(--text-dark);
        margin: 0;
    }

    .panel-subtitle {
        font-size: 14px;
        color: var(--text-muted);
        margin-bottom: 24px;
        display: block;
    }
    
    .panel-action-btn {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--text-dark);
        cursor: pointer;
        transition: all 0.2s;
    }
    .panel-action-btn:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }

    @media (max-width: 1400px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        .main-grid {
            grid-template-columns: 1fr;
        }
    }

    .stat-card {
        border-radius: 20px;
        padding: 20px;
        position: relative;
        transition: transform 0.2s;
        border: none;
        box-shadow: none;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-card-pink { background: #ffe2e5; }
    .stat-card-yellow { background: #fff4de; }
    .stat-card-green { background: #dcfce7; }
    .stat-card-purple { background: #f3e8ff; }

    .stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        margin-bottom: 15px;
        color: #fff;
    }

    .icon-pink { background: #fa5a7d; }
    .icon-yellow { background: #ff947a; }
    .icon-green { background: #3cd856; }
    .icon-purple { background: #bf83ff; }

    .stat-value {
        font-size: 26px;
        font-weight: 700;
        color: var(--text-dark);
        line-height: 1.2;
        margin-bottom: 5px;
    }

    .stat-label {
        font-size: 14px;
        font-weight: 500;
        color: var(--text-dark);
        opacity: 0.8;
        margin-bottom: 10px;
    }

    .stat-trend {
        font-size: 12px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .trend-up { color: #4079ed; }
    .trend-neutral { color: #ff947a; }

    .chart-container {
        position: relative;
        height: 320px;
        width: 100%;
    }

</style>
@stop

@section('content')
    <div class="container-fluid">
        @php
            $vUser = Auth::guard('admin')->user() 
                     ?: Auth::guard('super_admin')->user() 
                     ?: Auth::guard('vehicle_manager')->user();
        @endphp
        <!-- Welcome Banner -->
        <div class="welcome-banner mb-4">
            <div class="welcome-content">
                <h2 class="welcome-title">Welcome back, {{ $vUser->name ?? 'Vehicle Manager' }}! 👋</h2>
                <p class="welcome-subtitle">Here is what's happening with your fleet today.</p>
            </div>
            <div class="welcome-actions">
                <span class="welcome-date"><i class="far fa-calendar-alt mr-2"></i>{{ now()->format('l, F j, Y') }}</span>
            </div>
        </div>

        <!-- Main Dual Grid: Dashboard Summary and Insights Chart -->
        <div class="main-grid">
            <!-- Left Panel: Summary Grid nested in white card -->
            <div class="premium-panel">
                <div class="panel-header">
                    <div>
                        <h3 class="panel-title">Today's Overview</h3>
                        <span class="panel-subtitle">Activity & Processing Summary</span>
                    </div>
                </div>

                <div class="stats-grid">
                    <!-- Stat 1: Pink -->
                    <div class="stat-card stat-card-pink">
                        <div class="stat-icon icon-pink"><i class="fas fa-tasks"></i></div>
                        <div class="stat-value">{{ number_format(($counts['vehicle_approved'] ?? 0) + ($counts['employee_approved'] ?? 0)) }}</div>
                        <div class="stat-label">Total Requests</div>
                        <div class="stat-trend trend-up">Processed</div>
                    </div>

                    <!-- Stat 2: Yellow -->
                    <div class="stat-card stat-card-yellow">
                        <div class="stat-icon icon-yellow"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="stat-value">{{ $counts['activeTrips'] ?? 0 }}</div>
                        <div class="stat-label">Active Trips</div>
                        <div class="stat-trend trend-up">Live Currently</div>
                    </div>

                    <!-- Stat 3: Green -->
                    <div class="stat-card stat-card-green">
                        <div class="stat-icon icon-green"><i class="fas fa-gas-pump"></i></div>
                        <div class="stat-value">{{ $counts['fuelRequests'] ?? 0 }}</div>
                        <div class="stat-label">Fuel Reports</div>
                        <div class="stat-trend trend-up">Monthly</div>
                    </div>

                    <!-- Stat 4: Purple -->
                    <div class="stat-card stat-card-purple">
                        <div class="stat-icon icon-purple"><i class="fas fa-car"></i></div>
                        <div class="stat-value">{{ $counts['totalVehicles'] ?? 0 }}</div>
                        <div class="stat-label">Total Fleet</div>
                        <div class="stat-trend trend-up">Available Cars</div>
                    </div>
                </div>
            </div>

            <!-- Right Panel: Chart -->
            <div class="premium-panel">
                <div class="panel-header">
                    <h3 class="panel-title">Usage Insights</h3>
                </div>
                <div class="chart-container">
                    <div id="vm-usage-chart"></div>
                </div>
            </div>
        </div>

        <!-- Lower Analytics Grid -->
        <div class="main-grid">
            <div class="premium-panel">
                 <div class="panel-header">
                    <h3 class="panel-title">Service Readiness</h3>
                </div>
                <!-- Readiness Gauge Chart -->
                <div class="chart-container d-flex justify-content-center align-items-center">
                     @php
                        $utilization = ($counts['totalVehicles'] ?? 0) > 0 ? round((($counts['activeTrips']??0) / $counts['totalVehicles']) * 100) : 0;
                    @endphp
                    <div id="vm-gauge-chart" style="width: 100%; max-width: 400px;"></div>
                </div>
            </div>
            
            <div class="premium-panel bg-white p-4" style="border-radius: 20px;">
                <h3 class="panel-title mb-4">Featured Fleet</h3>
                <div style="display: flex; flex-direction: column; gap: 15px;">
                    @foreach([
                        ['name' => 'Premium Sedan', 'status' => 'Available', 'color' => '#10b981', 'img' => 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?q=80&w=2070&auto=format&fit=crop'],
                        ['name' => 'Luxury SUV', 'status' => 'On Trip', 'color' => '#4f46e5', 'img' => 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?q=80&w=2070&auto=format&fit=crop'],
                        ['name' => 'Electric GT', 'status' => 'Maintenance', 'color' => '#ef4444', 'img' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?q=80&w=2070&auto=format&fit=crop']
                    ] as $index => $car)
                    <div style="display: flex; align-items: center; justify-content: space-between; padding-bottom: 12px; border-bottom: {{ $loop->last ? 'none' : '1px solid #f1f5f9' }};">
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <span style="font-size: 14px; color: #94a3b8; font-weight: 600;">0{{ $index + 1 }}</span>
                            <div style="width: 50px; height: 50px; border-radius: 12px; overflow: hidden;">
                                <img src="{{ $car['img'] }}" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <span style="font-weight: 600; color: #1e293b; font-size: 15px;">{{ $car['name'] }}</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 15px; width: 140px;">
                            <div style="flex-grow: 1; height: 4px; background: #f1f5f9; border-radius: 2px;">
                                <div style="width: {{ rand(30, 90) }}%; height: 100%; background: {{ $car['color'] }}; border-radius: 2px;"></div>
                            </div>
                            <span style="font-size: 13px; font-weight: 600; color: {{ $car['color'] }}; background: {{ $car['color'] }}1A; padding: 4px 10px; border-radius: 8px;">{{ $car['status'] }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var usageOptions = {
            series: [{ name: 'Activity', data: [31, 40, 28, 51, 42, 109, 100] }],
            chart: { height: 300, type: 'area', toolbar: { show: false } },
            stroke: { curve: 'smooth', width: 3 },
            colors: ['#6366f1'],
            fill: { type: 'gradient', gradient: { opacityFrom: 0.45, opacityTo: 0.05 } },
            xaxis: { categories: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] }
        };
        new ApexCharts(document.querySelector("#vm-usage-chart"), usageOptions).render();

        var gaugeOptions = {
            series: [{{ $utilization }}],
            chart: { type: 'radialBar', height: 350, offsetY: -20, sparkline: { enabled: true } },
            plotOptions: { radialBar: { startAngle: -90, endAngle: 90, hollow: { size: '60%' }, dataLabels: { value: { offsetY: -10, fontSize: '32px', fontWeight: '800' } } } },
            fill: { type: 'gradient', gradient: { colorStops: [{ offset: 0, color: "#ef4444" }, { offset: 100, color: "#f97316" }] } }
        };
        new ApexCharts(document.querySelector("#vm-gauge-chart"), gaugeOptions).render();
    });
</script>
@endsection
