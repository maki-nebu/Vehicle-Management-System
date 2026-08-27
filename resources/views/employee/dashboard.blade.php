@extends('layouts.employee')

@section('title', __('message.dashboard'))

@section('content')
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

<div class="container-fluid">
    <div class="welcome-header">
        <h2>{{ __('message.welcome_back_user') }}, {{ explode(' ', Auth::guard('employee')->user()->name)[0] }}! 👋</h2>
        <p class="text-muted">{{ __('message.dashboard_welcome_msg') }}</p>
    </div>

    <!-- Summary Row -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-4">
            <a href="{{ route('employee.requests') }}?status=pending" class="text-decoration-none">
                <div class="premium-card summary-card summary-card-black">
                    <div class="icon-box-lite"><i class="fas fa-history"></i></div>
                    <div class="summary-label">{{ __('message.pending_review') }}</div>
                    <div class="summary-value-row">
                        <div class="summary-value">{{ $pending }}</div>
                        <div class="trend-indicator"><i class="fas fa-clock"></i> Wait</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <a href="{{ route('employee.requests') }}?status=approved" class="text-decoration-none">
                <div class="premium-card summary-card summary-card-black">
                    <div class="icon-box-lite"><i class="fas fa-check-circle"></i></div>
                    <div class="summary-label">{{ __('message.approved') }}</div>
                    <div class="summary-value-row">
                        <div class="summary-value">{{ $approved }}</div>
                        <div class="trend-indicator" style="background: rgba(16, 185, 129, 0.2); color: #10b981;"><i class="fas fa-check"></i> Success</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <a href="{{ route('employee.requests') }}?status=rejected" class="text-decoration-none">
                <div class="premium-card summary-card summary-card-black">
                    <div class="icon-box-lite"><i class="fas fa-times-circle"></i></div>
                    <div class="summary-label">{{ __('message.rejected') }}</div>
                    <div class="summary-value-row">
                        <div class="summary-value">{{ $rejected }}</div>
                        <div class="trend-indicator" style="background: rgba(239, 68, 68, 0.2); color: #ef4444;"><i class="fas fa-ban"></i> Failed</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="premium-card summary-card summary-card-black">
                <div class="icon-box-lite"><i class="fas fa-layer-group"></i></div>
                <div class="summary-label">{{ __('message.total_requests') }}</div>
                <div class="summary-value-row">
                    <div class="summary-value">{{ $total }}</div>
                    <div class="trend-indicator" style="background: rgba(59, 130, 246, 0.2); color: #3b82f6;">All</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="premium-card">
                <div class="chart-box-header d-flex justify-content-between">
                    <h3 class="font-weight-bold" style="font-size: 16px; color: #0f172a;">{{ __('message.recent_activity_trends') }}</h3>
                </div>
                <div id="activity-area-chart" style="min-height: 350px;"></div>
            </div>
        </div>
        <div class="col-lg-4 mb-4">
            <div class="premium-card">
                <div class="chart-box-header">
                    <h3 class="font-weight-bold" style="font-size: 16px; color: #0f172a;">{{ __('message.performance_score') }}</h3>
                </div>
                <div id="approval-radial-chart" style="min-height: 250px;"></div>
                <div class="text-center mt-3">
                    <p class="mb-0 small text-muted font-weight-bold">{{ __('message.request_success_rate') }}</p>
                    <h4 class="mb-0 font-weight-bold text-dark">{{ $total > 0 ? round(($approved / $total) * 100) : 0 }}%</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Map and Table Row -->
    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="premium-card" style="background: #e0f2fe;">
                <h3 class="font-weight-bold mb-4" style="font-size: 16px; color: #0f172a;">{{ __('message.regional_logistics_map') }}</h3>
                <div class="text-center">
                    <svg viewBox="0 0 400 300" style="width: 100%; height: 230px;">
                        <defs>
                            <linearGradient id="mapGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#f97316; stop-opacity:1" />
                                <stop offset="60%" style="stop-color:#fbbf24; stop-opacity:1" />
                                <stop offset="100%" style="stop-color:#fef08a; stop-opacity:1" />
                            </linearGradient>
                        </defs>
                        <path d="M140,40 L185,30 L230,45 L285,110 L275,190 L225,250 L145,235 L105,220 L85,170 L105,110 Z" fill="url(#mapGradient)" filter="drop-shadow(0 8px 15px rgba(0,0,0,0.15))" />
                        <text x="178" y="150" font-size="13" font-weight="900" fill="#000">{{ __('message.addis_ababa') }}</text>
                        <text x="265" y="160" font-size="14" font-weight="900" fill="#000">{{ __('message.ethiopia') }}</text>
                        <circle cx="182" cy="135" r="4" fill="#000" />
                        <circle cx="182" cy="135" r="7" fill="#ef4444" fill-opacity="0.3">
                            <animate attributeName="r" values="5;10;5" dur="2s" repeatCount="indefinite" />
                        </circle>
                    </svg>
                </div>
            </div>
        </div>
        <div class="col-lg-8 mb-4">
            <div class="premium-card p-0 overflow-hidden">
                <div class="px-4 py-4 d-flex justify-content-between align-items-center" style="background: #0f172a;">
                    <h5 class="mb-0 font-weight-bold" style="color: #fff;">{{ __('message.latest_operations') }}</h5>
                    <a href="{{ route('employee.requests') }}" class="btn btn-sm btn-outline-light">{{ __('message.view_all_requests') }}</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="border-0 px-4 py-3 small text-muted text-uppercase">{{ __('message.destination_location') }}</th>
                                <th class="border-0 px-4 py-3 small text-muted text-uppercase">{{ __('message.departure') }}</th>
                                <th class="border-0 px-4 py-3 small text-muted text-uppercase">{{ __('message.status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentRequests as $request)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="font-weight-bold" style="color: #0f172a;">{{ $request->end_location ?? $request->destination }}</div>
                                    <small class="text-muted">#REQ-{{ str_pad($request->id, 4, '0', STR_PAD_LEFT) }}</small>
                                </td>
                                <td class="px-4 py-3">{{ $request->start_at ? \Carbon\Carbon::parse($request->start_at)->format('M d, Y') : 'N/A' }}</td>
                                <td class="px-4 py-3">
                                    @php
                                        $statusClass = $request->status == 'approved' ? 'success' : ($request->status == 'rejected' ? 'danger' : 'warning');
                                    @endphp
                                    <span class="badge badge-{{ $statusClass }} py-1 px-3">{{ ucfirst($request->status ?? 'pending') }}</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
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
        let trends = @json($requestTrends);
        if (trends.length === 0) {
            trends = [{month: 'Jan', count: 5}, {month: 'Feb', count: 8}, {month: 'Mar', count: 12}, {month: 'Apr', count: 7}];
        }

        var areaOptions = {
            series: [{ name: 'Requests', data: trends.map(t => t.count) }],
            chart: { height: 350, type: 'area', toolbar: { show: false } },
            stroke: { curve: 'smooth', width: 3 },
            colors: ['#3b82f6'],
            xaxis: { categories: trends.map(t => t.month) }
        };
        new ApexCharts(document.querySelector("#activity-area-chart"), areaOptions).render();

        var radialOptions = {
            series: [{{ $total > 0 ? round(($approved / $total) * 100) : 0 }}],
            chart: { height: 250, type: 'radialBar' },
            colors: ['#10b981'],
            plotOptions: { radialBar: { hollow: { size: '70%' }, dataLabels: { value: { fontSize: '24px', fontWeight: '800' } } } }
        };
        new ApexCharts(document.querySelector("#approval-radial-chart"), radialOptions).render();
    });
</script>
@endsection
