@extends('layouts.fuel_actor')

@section('title', 'Fuel Actor Dashboard')

@section('css')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

    :root {
        --dashboard-bg: #f9fafb;
        --card-bg: #ffffff;
        --primary-blue: #6366f1;
        --accent-blue: #4f46e5;
        --text-dark: #111827;
        --text-muted: #6b7280;
        --success-green: #10b981;
        --danger-red: #ef4444;
        --border-color: #f3f4f6;
    }

    section.content {
        background-color: var(--dashboard-bg) !important;
        font-family: 'Inter', sans-serif;
        padding-top: 20px !important;
    }

    .premium-card {
        background: var(--card-bg);
        border-radius: 16px;
        border: 1px solid var(--border-color);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.01);
        padding: 24px;
        height: 100%;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .summary-card { padding: 20px; }

    .icon-box-lite {
        width: 40px;
        height: 40px;
        background: #f3f4f6;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-muted);
        margin-bottom: 20px;
    }

    .summary-label {
        font-size: 14px;
        font-weight: 500;
        color: var(--text-muted);
        margin-bottom: 8px;
    }

    .summary-value-row {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
    }

    .summary-value {
        font-size: 28px;
        font-weight: 800;
        color: var(--text-dark);
        line-height: 1;
    }

    .trend-indicator {
        font-size: 12px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 4px;
        padding: 4px 8px;
        border-radius: 6px;
        background: #f0fdf4;
        color: var(--success-green);
    }

    .summary-card-black {
        background: #0f172a !important;
        border: none !important;
        box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important;
        position: relative;
        overflow: hidden;
    }

    .summary-card-black .summary-label { color: rgba(255,255,255,0.6) !important; }
    .summary-card-black .summary-value { color: #ffffff !important; }
    .summary-card-black .icon-box-lite { background: rgba(255,255,255,0.1) !important; color: #facc15 !important; }

    .summary-card-black::after {
        content: '';
        position: absolute;
        width: 100px;
        height: 100px;
        background: radial-gradient(circle, rgba(250, 204, 21, 0.05) 0%, transparent 70%);
        top: 0; right: 0;
        transform: translate(30%, -30%);
    }

    .welcome-header { margin-bottom: 30px; }
    .welcome-header h2 { font-size: 26px; font-weight: 800; color: #0f172a; }
</style>
@stop

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="welcome-header">
            <h2>Fuel Station Overview 👋</h2>
            <p class="text-muted">Managed fueling assignments and station activity tracker.</p>
        </div>

        <!-- Summary Row -->
        <div class="row mb-5">
            <div class="col-lg-3 col-md-6 mb-4">
                <a href="{{ route('fuel.assignments') }}" class="text-decoration-none">
                    <div class="premium-card summary-card summary-card-black">
                        <div class="icon-box-lite"><i class="fas fa-hourglass-start"></i></div>
                        <div class="summary-label">Pending Fueling</div>
                        <div class="summary-value-row">
                            <div class="summary-value">{{ $stats['pending'] }}</div>
                            <div class="trend-indicator"><i class="fas fa-clock"></i> New</div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <a href="{{ route('fuel.assignments') }}" class="text-decoration-none">
                    <div class="premium-card summary-card summary-card-black">
                        <div class="icon-box-lite"><i class="fas fa-gas-pump"></i></div>
                        <div class="summary-label">In Progress</div>
                        <div class="summary-value-row">
                            <div class="summary-value">{{ $stats['accepted'] }}</div>
                            <div class="trend-indicator" style="background: rgba(59, 130, 246, 0.2); color: #3b82f6;"><i class="fas fa-sync fa-spin"></i> Active</div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <a href="{{ route('fuel.history') }}" class="text-decoration-none">
                    <div class="premium-card summary-card summary-card-black">
                        <div class="icon-box-lite"><i class="fas fa-check-circle"></i></div>
                        <div class="summary-label">Completed</div>
                        <div class="summary-value-row">
                            <div class="summary-value">{{ $stats['completed'] }}</div>
                            <div class="trend-indicator" style="background: rgba(16, 185, 129, 0.2); color: #10b981;"><i class="fas fa-check"></i> Done</div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="premium-card summary-card summary-card-black">
                    <div class="icon-box-lite"><i class="fas fa-list-ul"></i></div>
                    <div class="summary-label">Total Volume</div>
                    <div class="summary-value-row">
                        <div class="summary-value">{{ $stats['total'] }}</div>
                        <div class="trend-indicator">All Time</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="premium-card">
                    <div class="chart-box-header d-flex justify-content-between">
                        <h3 class="font-weight-bold" style="font-size: 16px; color: #0f172a;">Fueling Activity Stream</h3>
                    </div>
                    <span class="text-muted small mb-4 d-block">Monthly fuel request completion frequency</span>
                    <div id="fuel-activity-chart" style="min-height: 350px;"></div>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="premium-card">
                    <div class="chart-box-header">
                        <h3 class="font-weight-bold" style="font-size: 16px; color: #0f172a;">Completion Ratio</h3>
                    </div>
                    
                    @php
                        $efficiency = $stats['total'] > 0 ? round(($stats['completed'] / $stats['total']) * 100) : 0;
                    @endphp

                    <div id="fuel-gauge-chart" style="min-height: 250px;"></div>
                    <div class="text-center mt-3">
                        <p class="text-muted small">You have successfully fulfilled <strong>{{ $stats['completed'] }}</strong> fuel requests.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('javascript')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var activityOptions = {
            series: [{ name: 'Completed Requests', data: [12, 19, 13, 15, 20, 24, 18] }],
            chart: { height: 350, type: 'area', toolbar: { show: false } },
            stroke: { curve: 'smooth', width: 3 },
            colors: ['#a855f7'],
            fill: { type: 'gradient', gradient: { opacityFrom: 0.45, opacityTo: 0.05 } },
            xaxis: { categories: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] }
        };
        new ApexCharts(document.querySelector("#fuel-activity-chart"), activityOptions).render();

        var gaugeOptions = {
            series: [{{ $efficiency }}],
            chart: { type: 'radialBar', height: 300, sparkline: { enabled: true } },
            plotOptions: { radialBar: { startAngle: -90, endAngle: 90, hollow: { size: '65%' }, dataLabels: { value: { offsetY: -10, fontSize: '28px', fontWeight: '800' } } } },
            fill: { color: '#10b981' }
        };
        new ApexCharts(document.querySelector("#fuel-gauge-chart"), gaugeOptions).render();
    });
</script>
@endsection