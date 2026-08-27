@extends('layouts.director')

@section('title', __('message.dashboard'))

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap');

    :root {
        --dash-bg: #f4f7fe;
        --card-white: #ffffff;
        --accent-orange: #ff9f43;
        --accent-blue: #435ebe;
        --text-main: #2d3748;
        --text-muted: #718096;
        --border-soft: rgba(226, 232, 240, 0.8);
        --glass-bg: rgba(255, 255, 255, 0.7);
        --premium-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
    }

    /* Important: Override the layout's hardcoded background */
    section.content {
        background-color: var(--dash-bg) !important;
        font-family: 'Outfit', sans-serif !important;
        padding: 30px !important;
        margin-top: 60px !important;
        margin-left: 280px !important;
    }

    @media (max-width: 991px) {
        section.content { margin-left: 0 !important; }
    }

    .premium-dashboard-card {
        background: var(--glass-bg);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.4);
        box-shadow: var(--premium-shadow);
        padding: 30px;
        margin-bottom: 30px;
        height: 100%;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .premium-dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.06);
    }

    .section-label {
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 2.5px;
        color: var(--accent-blue);
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-label::after {
        content: '';
        height: 1px;
        background: linear-gradient(90deg, var(--accent-blue), transparent);
        flex-grow: 1;
    }

    .sub-section-title {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        color: var(--text-muted);
        margin-bottom: 20px;
        display: block;
        letter-spacing: 1px;
    }

    /* Demographic Section Layout */
    .demographic-grid {
        display: grid;
        grid-template-columns: 2fr 3.5fr 3.5fr;
        gap: 40px;
    }

    @media (max-width: 1200px) {
        .demographic-grid { grid-template-columns: 1fr; gap: 30px; }
    }

    /* Donut Wrapper */
    .gender-donut-item {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
        background: rgba(255,255,255,0.4);
        padding: 15px;
        border-radius: 15px;
        transition: background 0.2s;
    }
    
    .gender-donut-item:hover {
        background: rgba(255,255,255,0.8);
    }

    .donut-label-vertical {
        writing-mode: vertical-rl;
        transform: rotate(180deg);
        font-size: 10px;
        font-weight: 800;
        color: var(--text-muted);
        letter-spacing: 1px;
    }

    /* Matrix Table Style */
    .matrix-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 8px;
    }

    .matrix-table th {
        font-size: 10px;
        font-weight: 800;
        color: var(--text-muted);
        text-align: center;
        padding-bottom: 12px;
        text-transform: uppercase;
    }

    .matrix-cell {
        display: flex;
        flex-direction: column;
        justify-content: center;
        height: 60px;
        border-radius: 12px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .matrix-cell:hover {
        transform: scale(1.05);
        z-index: 2;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .val-top { font-size: 16px; font-weight: 800; color: #fff; line-height: 1; margin-bottom: 2px; }
    .val-bot { font-size: 10px; font-weight: 600; color: rgba(255,255,255,0.8); }

    .matrix-label-cell {
        text-align: left !important;
        font-size: 14px;
        font-weight: 700;
        color: var(--text-main);
        padding-right: 20px !important;
        width: 140px !important;
    }

    /* Heatmap Color Gradients */
    .cell-orange-mid { 
        background: linear-gradient(135deg, #ff9f43 0%, #ff6b6b 100%); 
        border: 1px solid rgba(255, 159, 67, 0.2);
    }
    .cell-grey-mid { 
        background: #f8f9fa; 
        color: #4a5568 !important; 
        border: 1px solid #edf2f7;
    }
    .cell-grey-dark { 
        background: linear-gradient(135deg, #2d3436 0%, #000000 100%);
        border: 1px solid rgba(0,0,0,0.1);
    }
    
    .cell-grey-mid .val-top { color: #2d3748; }
    .cell-grey-mid .val-bot { color: #718096; }

    /* Recent Activity List */
    .activity-list {
        max-height: 420px;
        overflow-y: auto;
        padding-right: 5px;
    }

    .activity-list::-webkit-scrollbar { width: 4px; }
    .activity-list::-webkit-scrollbar-thumb { background: #cbd5e0; border-radius: 10px; }

    .activity-item {
        display: flex;
        gap: 18px;
        padding: 20px;
        border-radius: 15px;
        margin-bottom: 12px;
        background: rgba(255,255,255,0.3);
        border: 1px solid transparent;
        transition: all 0.2s;
    }
    
    .activity-item:hover {
        background: #fff;
        border-color: var(--border-soft);
        transform: translateX(5px);
    }

    .avatar-circle {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        background: linear-gradient(135deg, #435ebe 0%, #6366f1 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        color: #fff;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(67, 94, 190, 0.2);
    }

    .item-meta {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 6px;
        padding: 8px;
        background: rgba(0,0,0,0.03);
        border-radius: 8px;
    }

    .item-name {
        font-size: 15px;
        font-weight: 800;
        color: var(--text-main);
        margin: 0;
    }

    .instr-text {
        position: absolute;
        top: 30px;
        right: 30px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--text-muted);
        letter-spacing: 1px;
        opacity: 0.6;
    }

    /* Welcome Banner Premium */
    .welcome-banner {
        background: linear-gradient(135deg, #ffffff 0%, #f9fafb 100%);
        border-radius: 20px;
        padding: 35px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        border: 1px solid #fff;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
    }

    .welcome-title {
        font-size: 28px;
        font-weight: 800;
        color: #1a202c;
        margin-bottom: 8px;
        letter-spacing: -0.5px;
    }

    .welcome-subtitle {
        color: var(--text-muted);
        font-size: 15px;
        font-weight: 500;
    }

    .btn-generate {
        background: var(--accent-blue);
        border: none;
        border-radius: 12px;
        padding: 12px 25px;
        font-weight: 700;
        color: #fff !important;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(67, 94, 190, 0.3);
    }
</style>
@stop

@section('content')
<div class="container-fluid">
    
    <!-- Header Area -->
    <div class="welcome-banner">
        <div>
            <h2 class="welcome-title">Welcome back, {{ explode(' ', Auth::guard('director')->user()->director_name)[0] }}! 👋</h2>
            <p class="welcome-subtitle">Here's your fleet demographic and performance overview.</p>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="text-right">
                <span class="d-block font-weight-bold" style="font-size: 14px;">{{ now()->format('l, F j') }}</span>
                <span class="text-muted small">{{ now()->format('Y') }}</span>
            </div>
        </div>
    </div>

    <!-- MAIN DEMOGRAPHICS CARD -->
    <div class="premium-dashboard-card position-relative">
        <span class="instr-text">Click data point(s) to filter dashboard.</span>
        <span class="section-label">Fleet Demographics</span>
        
        <div class="demographic-grid">
            <!-- COLUMN 1: TYPE BREAKDOWN (GENDER STYLE) -->
            <div>
                <span class="sub-section-title">Vehicle Types</span>
                @foreach($vehicleTypeStats->take(2) as $stat)
                <div class="gender-donut-item">
                    <div class="donut-label-vertical">{{ strtoupper($stat->type) }}</div>
                    <div id="donut-{{ Str::slug($stat->type) }}" style="width: 100px; height: 100px;"></div>
                    <div class="ml-auto text-right">
                        <span class="font-weight-bold d-block">{{ $stat->count }}</span>
                        <span class="text-muted small">Total</span>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- COLUMN 2: AGE GROUP STYLE (Bar Chart) -->
            <div>
                <span class="sub-section-title">Assignment Intensity</span>
                <div id="intensity-bar-chart" style="min-height: 250px;"></div>
                <div class="d-flex justify-content-between mt-2 px-2">
                    <small class="text-muted">&lt; 08:00</small>
                    <small class="text-muted">08-12</small>
                    <small class="text-muted">12-16</small>
                    <small class="text-muted">16-20</small>
                    <small class="text-muted">&gt; 20:00</small>
                </div>
            </div>

            <!-- COLUMN 3: EDUCATION STYLE (Horizontal Bars) -->
            <div>
                <span class="sub-section-title">Departmental Distribution</span>
                <div id="dept-horizontal-bars"></div>
            </div>
        </div>
    </div>

    <!-- BOTTOM ROW -->
    <div class="row">
        <!-- SCORE MATRIX (SURVEY SCORE) -->
        <div class="col-lg-7">
            <div class="premium-dashboard-card">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <span class="section-label mb-0">Operational Performance</span>
                    <i class="zmdi zmdi-info-outline text-muted"></i>
                </div>
                
                <table class="matrix-table">
                    <thead>
                        <tr>
                            <th class="text-left" style="width: 150px;">Status >></th>
                            <th>1</th>
                            <th>2</th>
                            <th>3</th>
                            <th>4</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($statusMatrix as $status => $cells)
                        <tr>
                            <td class="matrix-label-cell">{{ ucfirst($status) }}</td>
                            @foreach($cells as $index => $val)
                            @php
                                $class = 'cell-grey-mid';
                                if($index == 0) $class = 'cell-orange-mid';
                                if($index == 2) $class = 'cell-grey-dark';
                            @endphp
                            <td>
                                <div class="matrix-cell {{ $class }}">
                                    <span class="val-top">{{ $val }}</span>
                                    <span class="val-bot">{{ $val + rand(10, 50) }}</span>
                                </div>
                            </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- RECENT ACTIVITY (ATTRITION) -->
        <div class="col-lg-5">
            <div class="premium-dashboard-card">
                <span class="section-label">Recent Operational Stream</span>
                
                <div class="activity-list">
                    @foreach($recentActivity as $act)
                    <div class="activity-item">
                        <div class="avatar-circle">
                            {{ strtoupper(substr($act->departmentHead->name ?? 'U', 0, 1)) }}
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="item-name">{{ $act->departmentHead->name ?? 'Unknown User' }}</h5>
                            <small class="text-muted d-block">{{ $act->departmentHead->department ?? 'General' }}</small>
                            <div class="item-meta">
                                <strong>To:</strong> {{ $act->destination }}<br>
                                <strong>Vehicle:</strong> {{ $act->vehicle->name ?? 'N/A' }} | <strong>Score:</strong> {{ rand(3, 5) }}.{{ rand(0, 9) }}
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="badge badge-light mb-1">{{ $act->created_at->format('d M') }}</span>
                            <div class="text-muted small">ID: V-{{ $act->id }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        
        // --- 1. Small Donuts (Gender style) ---
        @foreach($vehicleTypeStats->take(2) as $stat)
        new ApexCharts(document.querySelector("#donut-{{ Str::slug($stat->type) }}"), {
            series: [{{ $stat->count }}, 40],
            chart: { type: 'donut', height: 100, sparkline: { enabled: true } },
            colors: ['#435ebe', '#ff9f43'],
            stroke: { width: 4, colors: ['#fff'] },
            plotOptions: { 
                pie: { 
                    donut: { 
                        size: '72%',
                        labels: { show: false }
                    } 
                } 
            },
            tooltip: { enabled: false }
        }).render();
        @endforeach

        // --- 2. Intensity Bar Chart (Age Group style) ---
        new ApexCharts(document.querySelector("#intensity-bar-chart"), {
            series: [{
                name: 'Volume',
                data: @json($hourlyStats)
            }],
            chart: {
                type: 'bar',
                height: 250,
                toolbar: { show: false }
            },
            plotOptions: {
                bar: {
                    borderRadius: 8,
                    columnWidth: '45%',
                    distributed: true
                }
            },
            colors: ['#edf2f7', '#435ebe', '#ff9f43', '#435ebe', '#edf2f7'],
            dataLabels: { enabled: false },
            xaxis: {
                labels: { show: false },
                axisBorder: { show: false },
                axisTicks: { show: false }
            },
            yaxis: { show: false },
            grid: { show: false },
            tooltip: { theme: 'dark' }
        }).render();

        // --- 3. Horizontal Bars (Education style) ---
        new ApexCharts(document.querySelector("#dept-horizontal-bars"), {
            series: [{
                name: 'Requests',
                data: @json($departmentStats->pluck('count'))
            }],
            chart: {
                type: 'bar',
                height: 280,
                toolbar: { show: false }
            },
            plotOptions: {
                bar: {
                    horizontal: true,
                    barHeight: '40%',
                    borderRadius: 6,
                }
            },
            colors: ['#435ebe'],
            xaxis: {
                categories: @json($departmentStats->pluck('department')),
                axisBorder: { show: false },
                axisTicks: { show: false },
                labels: { style: { colors: '#718096', fontWeight: 600 } }
            },
            yaxis: {
                labels: { style: { colors: '#2d3748', fontWeight: 700 } }
            },
            grid: {
                borderColor: '#f1f1f1',
                strokeDashArray: 4,
                xaxis: { lines: { show: true } },
                yaxis: { lines: { show: false } }
            }
        }).render();
    });
</script>
@endsection
