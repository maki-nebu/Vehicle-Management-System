@extends('layouts.admin')

@section('title', __('message.dashboard'))

@section('css')
<style>
    .dash-panel-title {
        margin-top: 5px;
        margin-bottom: 20px;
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

    /* Panel Card - Clean White (Matching Image) */
    .dash-panel {
        background: #ffffff;
        border: 1px solid #eef2f6;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
    }

    .dash-panel:hover {
        box-shadow: 0 8px 24px rgba(149, 157, 165, 0.1);
        transform: translateY(-2px);
    }

    .dash-panel-title {
        font-size: 15px;
        font-weight: 700;
        color: #1a1d26;
        margin: 0 0 4px;
    }

    .dash-panel-subtitle {
        font-size: 12.5px;
        color: #9ca3af;
        margin: 0;
    }

    /* Fleet Overview Panel — Top Left */
    .fleet-big-number {
        font-size: 42px;
        font-weight: 800;
        color: #1a1d26;
        line-height: 1;
        margin-bottom: 2px;
    }

    .fleet-big-label {
        font-size: 13px;
        color: #9ca3af;
        font-weight: 500;
    }

    /* Progress bar (multi-segment) */
    .fleet-progress-bar {
        display: flex;
        height: 8px;
        border-radius: 6px;
        overflow: hidden;
        margin: 20px 0 18px;
        gap: 2px;
    }

    .fleet-progress-bar .seg {
        height: 100%;
        border-radius: 4px;
        transition: width 0.6s ease;
    }

    /* Fleet breakdown table */
    .fleet-breakdown {
        width: 100%;
    }

    .fleet-breakdown-row {
        display: flex;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid #f6f7f8;
    }

    .fleet-breakdown-row:last-child {
        border-bottom: none;
    }

    .fleet-dot {
        width: 10px;
        height: 10px;
        border-radius: 3px;
        margin-right: 12px;
        flex-shrink: 0;
    }

    .fleet-breakdown-label {
        flex: 1;
        font-size: 13.5px;
        color: #4b5563;
        font-weight: 500;
    }

    .fleet-breakdown-value {
        font-size: 14px;
        font-weight: 700;
        color: #1a1d26;
        min-width: 40px;
        text-align: right;
        margin-right: 20px;
    }

    .fleet-breakdown-extra {
        font-size: 12px;
        color: #9ca3af;
        min-width: 50px;
        text-align: right;
    }

    /* Donut chart legend */
    .donut-legend {
        margin-top: 10px;
    }

    .donut-legend-item {
        display: flex;
        align-items: center;
        padding: 6px 0;
    }

    .donut-legend-dot {
        width: 10px;
        height: 10px;
        border-radius: 3px;
        margin-right: 10px;
        flex-shrink: 0;
    }

    .donut-legend-label {
        flex: 1;
        font-size: 13px;
        color: #4b5563;
        font-weight: 500;
    }

    .donut-legend-value {
        font-size: 13px;
        font-weight: 700;
        color: #1a1d26;
        margin-right: 12px;
    }

    .donut-legend-pct {
        font-size: 12px;
        color: #9ca3af;
        min-width: 35px;
        text-align: right;
    }

    /* Tabs */
    .dash-tabs {
        display: flex;
        gap: 4px;
        background: #f3f4f6;
        border-radius: 8px;
        padding: 3px;
    }

    .dash-tab {
        padding: 6px 16px;
        border-radius: 6px;
        font-size: 12.5px;
        font-weight: 600;
        color: #6b7280;
        cursor: pointer;
        transition: all 0.2s;
        border: none;
        background: transparent;
    }

    .dash-tab.active {
        background: #ffffff;
        color: #1a1d26;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    }

    /* Tracking Header */
    .tracking-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 10px;
    }

    .tracking-stats {
        display: flex;
        gap: 30px;
        margin-top: 5px;
    }

    .tracking-stat-num {
        font-size: 32px;
        font-weight: 800;
        color: #1a1d26;
        line-height: 1;
    }

    .tracking-stat-label {
        font-size: 12.5px;
        color: #9ca3af;
        font-weight: 500;
    }

    .tracking-legend {
        display: flex;
        gap: 20px;
        margin-top: 15px;
    }

    .tracking-legend-item {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 12.5px;
        font-weight: 600;
        color: #4b5563;
    }

    .tracking-legend-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
    }

    /* Bottom Stats Row */
    .stat-block-title {
        font-size: 15px;
        font-weight: 700;
        color: #1a1d26;
        margin-bottom: 20px;
    }

    .stat-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .stat-item {
        padding: 0;
    }

    .stat-item-value {
        font-size: 32px;
        font-weight: 800;
        color: #1a1d26;
        line-height: 1;
        margin-bottom: 4px;
    }

    .stat-item-label {
        font-size: 12.5px;
        color: #9ca3af;
        font-weight: 500;
        line-height: 1.4;
    }

    /* Row spacing (Matching Image Gaps) */
    .dash-row {
        display: flex;
        gap: 15px;
        margin-bottom: 15px;
    }

    .dash-col-7 { flex: 0 0 58.33%; max-width: 58.33%; }
    .dash-col-5 { flex: 0 0 41.67%; max-width: 41.67%; }
    .dash-col-6 { flex: 0 0 50%; max-width: 50%; }
    .dash-col-12 { flex: 0 0 100%; max-width: 100%; }

    /* Responsive */
    @media (max-width: 992px) {
        .dash-row { flex-direction: column; }
        .dash-col-7, .dash-col-5, .dash-col-6, .dash-col-12 { max-width: 100%; flex: 0 0 100%; }
    }

    /* Sparkline & Small Stats (New) */
    .small-stat-card {
        padding: 18px;
    }
    .stat-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 10px;
    }
    .stat-label {
        font-size: 13px;
        color: #94a3b8;
        font-weight: 500;
    }
    .stat-trend {
        font-size: 11px;
        font-weight: 600;
        color: #10b981;
    }
    .stat-value-big {
        font-size: 24px;
        font-weight: 800;
        color: #1e293b;
        display: block;
    }
    .sparkline-container {
        height: 40px;
        margin-top: 10px;
    }
    .multi-stat-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        margin-top: 10px;
    }
    .multi-stat-item {
        text-align: left;
    }
    .multi-stat-label {
        font-size: 11px;
        color: #94a3b8;
        display: block;
    }
    .multi-stat-value {
        font-size: 15px;
        font-weight: 700;
        color: #1e293b;
    }
</style>
@stop

@php
    $adminUser = Auth::guard('admin')->user() ?: Auth::guard('super_admin')->user();
    $companySetting = null;
    if ($adminUser && !empty($adminUser->company_name)) {
        $companySetting = \App\Models\Setting::where('company_name', $adminUser->company_name)->first();
    }
    $displayTitle = $companySetting->siteTitle ?? ($adminUser->company_name ?? 'Admin');

    // Compute totals for fleet overview
    $totalStaff = $counts['totalDirectors'] + $counts['totalDepartmentHeads'] + $counts['totalEmployees'] + $counts['totalManagers'];
@endphp

@section('breadcrumb')
    <span class="bc-active">Dashboard</span>
@endsection

@section('content')
    <div class="container-fluid">

        {{-- Welcome Banner --}}
        <div class="welcome-banner mb-4">
            <div class="welcome-content">
                <h2 class="welcome-title">{{ __('message.welcome_back_admin', ['name' => $adminUser->name ?? 'Admin']) }}</h2>
                <p class="welcome-subtitle">{{ __('message.fleet_status_good') }}</p>
            </div>
            <div class="welcome-actions">
                <span class="welcome-date"><i class="far fa-calendar-alt mr-2"></i>{{ now()->format('l, F j, Y') }}</span>
            </div>
        </div>

        @if(session('inactivity_success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="border-radius: 12px;">
                <i class="fas fa-check-circle mr-2"></i> {{ session('inactivity_success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if(isset($inactivityAlert) && $inactivityAlert->status === 'pending')
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px; border-left: 5px solid #f59e0b !important; background: #fffbeb;">
                <div class="body p-4">
                    <div class="d-flex align-items-start" style="gap: 16px;">
                        <div style="width: 48px; height: 48px; border-radius: 14px; background: rgba(245, 158, 11, 0.18); color: #b45309; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div style="flex: 1;">
                            <h5 class="font-weight-bold mb-1" style="color: #92400e;">
                                System Inactivity Notice ({{ $inactivityAlert->days_inactive }} Days Without Activity)
                            </h5>
                            <p class="mb-3 small" style="color: #78350f;">
                                Your bureau has not used the system for 3+ weeks. Please provide the reason below so Super Admin can review it.
                            </p>
                            <form action="{{ route('admin.inactivity.respond', ['company_name' => request()->route('company_name') ?? ($adminUser->company_name ?? 'default')]) }}" method="POST">
                                @csrf
                                <div class="form-group mb-2">
                                    <textarea name="response_reason" class="form-control" rows="3" required placeholder="Explain why the bureau did not use the system during this period..." style="height: auto !important; padding: 12px 15px !important; background: #ffffff !important;">{{ old('response_reason') }}</textarea>
                                    @error('response_reason')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-warning font-weight-bold" style="border-radius: 10px; color: #0f172a;">
                                    <i class="fas fa-paper-plane mr-1"></i> Submit Reason to Super Admin
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @elseif(isset($inactivityAlert) && $inactivityAlert->status === 'responded')
            <div class="alert border-0 shadow-sm mb-4" style="background: #f0fdf4; border-left: 4px solid #22c55e !important; border-radius: 12px; padding: 14px 18px;">
                <div class="font-weight-bold text-success mb-1"><i class="fas fa-check-circle mr-1"></i> Inactivity Reason Submitted</div>
                <div class="small text-dark">Your response: "{{ $inactivityAlert->response_reason }}"</div>
            </div>
        @endif

        {{-- Status Statistics (New Grid from Image) --}}
        <h3 class="dash-panel-title mb-3">{{ __('message.status_statistics') }}</h3>
        <div class="dash-row">
            {{-- Transactions Style Card --}}
            <div style="flex: 1;">
                <div class="dash-panel small-stat-card">
                    <div class="stat-header">
                        <span class="stat-label">{{ __('message.total_requests') }}</span>
                        <span class="stat-trend">+2.45%</span>
                    </div>
                    <span class="stat-value-big">{{ number_format($counts['allComplaints'] * 12) }}</span>
                    <div class="sparkline-container" id="sparkline-requests"></div>
                </div>
            </div>

            {{-- Sales/Orders/Revenue Style Card --}}
            <div style="flex: 1;">
                <div class="dash-panel small-stat-card">
                    <div class="multi-stat-grid">
                        <div class="multi-stat-item">
                            <span class="multi-stat-label">{{ __('message.directors') }}</span>
                            <span class="multi-stat-value">{{ $counts['totalDirectors'] }}</span>
                        </div>
                        <div class="multi-stat-item">
                            <span class="multi-stat-label">{{ __('message.heads') }}</span>
                            <span class="multi-stat-value">{{ $counts['totalDepartmentHeads'] }}</span>
                        </div>
                        <div class="multi-stat-item">
                            <span class="multi-stat-label">{{ __('message.depts') }}</span>
                            <span class="multi-stat-value">{{ $counts['totalDepartments'] }}</span>
                        </div>
                    </div>
                    <div class="sparkline-container" id="sparkline-multi"></div>
                </div>
            </div>

            {{-- Sales Analytics Style Card --}}
            <div style="flex: 1;">
                <div class="dash-panel small-stat-card">
                    <div class="stat-header">
                        <span class="stat-label">{{ __('message.fleet_growth') }}</span>
                        <span class="stat-trend" style="color: #6366f1;">78%</span>
                    </div>
                    <span class="stat-value-big">{{ number_format($totalStaff) }}</span>
                    <div class="sparkline-container" style="display: flex; align-items: flex-end; gap: 4px;">
                        @for($i=0; $i<20; $i++)
                            <div style="flex: 1; height: {{ rand(10, 40) }}px; background: {{ $i < 15 ? '#6366f1' : '#e2e8f0' }}; border-radius: 2px;"></div>
                        @endfor
                    </div>
                </div>
            </div>

            {{-- CPU/Memory Style Card --}}
            <div style="flex: 1;">
                <div class="dash-panel small-stat-card">
                    <div class="multi-stat-grid" style="grid-template-columns: 1fr 1fr;">
                        <div class="multi-stat-item">
                            <span class="multi-stat-label">{{ __('message.resolved') }}</span>
                            <span class="multi-stat-value">{{ $resolutionRate }}%</span>
                        </div>
                        <div class="multi-stat-item">
                            <span class="multi-stat-label">{{ __('message.pending') }}</span>
                            <span class="multi-stat-value">{{ $counts['totalComplaints'] }}</span>
                        </div>
                    </div>
                    <div style="display: flex; gap: 15px; margin-top: 15px;">
                        <div style="display: flex; gap: 4px; align-items: flex-end; height: 30px; flex: 1;">
                            <div style="width: 4px; height: 60%; background: #6366f1; border-radius: 2px;"></div>
                            <div style="width: 4px; height: 80%; background: #6366f1; border-radius: 2px;"></div>
                            <div style="width: 4px; height: 100%; background: #6366f1; border-radius: 2px;"></div>
                            <div style="width: 4px; height: 70%; background: #6366f1; border-radius: 2px;"></div>
                        </div>
                        <div style="display: flex; gap: 4px; align-items: flex-end; height: 30px; flex: 1;">
                            <div style="width: 4px; height: 40%; background: #10b981; border-radius: 2px;"></div>
                            <div style="width: 4px; height: 90%; background: #10b981; border-radius: 2px;"></div>
                            <div style="width: 4px; height: 60%; background: #10b981; border-radius: 2px;"></div>
                            <div style="width: 4px; height: 80%; background: #10b981; border-radius: 2px;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ROW 2: Fleet Overview + Complaint Sources --}}
        <div class="dash-row">
            {{-- Fleet Overview --}}
            <div class="dash-col-7">
                <div class="dash-panel">
                    <h3 class="dash-panel-title">{{ __('message.fleet_overview') }}</h3>

                    <div style="display: flex; align-items: baseline; gap: 8px; margin-top: 12px;">
                        <span class="fleet-big-number">{{ number_format($totalStaff) }}</span>
                        <span class="fleet-big-label">total staff</span>
                    </div>

                    {{-- Multi-color progress bar --}}
                    @php
                        $total = max($totalStaff, 1);
                        $pctDirectors = round(($counts['totalDirectors'] / $total) * 100);
                        $pctHeads = round(($counts['totalDepartmentHeads'] / $total) * 100);
                        $pctEmployees = round(($counts['totalEmployees'] / $total) * 100);
                        $pctManagers = round(($counts['totalManagers'] / $total) * 100);
                        // ensure it adds up to ~100
                        $pctRemainder = 100 - $pctDirectors - $pctHeads - $pctEmployees - $pctManagers;
                        if($pctRemainder > 0) $pctEmployees += $pctRemainder;
                    @endphp
                    <div class="fleet-progress-bar">
                        <div class="seg" style="width: {{ $pctDirectors }}%; background: #6366f1;"></div> {{-- Changed from red to indigo --}}
                        <div class="seg" style="width: {{ $pctHeads }}%; background: #f59e0b;"></div>
                        <div class="seg" style="width: {{ $pctEmployees }}%; background: #3b82f6;"></div>
                        <div class="seg" style="width: {{ $pctManagers }}%; background: #8b5cf6;"></div>
                    </div>

                    {{-- Breakdown table --}}
                    <div class="fleet-breakdown">
                        <div class="fleet-breakdown-row">
                            <div class="fleet-dot" style="background: #6366f1;"></div> {{-- Changed from red to indigo --}}
                            <span class="fleet-breakdown-label">{{ __('message.directors') }}</span>
                            <span class="fleet-breakdown-value">{{ $counts['totalDirectors'] }}</span>
                            <span class="fleet-breakdown-extra">{{ $pctDirectors }}%</span>
                        </div>
                        <div class="fleet-breakdown-row">
                            <div class="fleet-dot" style="background: #f59e0b;"></div>
                            <span class="fleet-breakdown-label">{{ __('message.department_heads') }}</span>
                            <span class="fleet-breakdown-value">{{ $counts['totalDepartmentHeads'] }}</span>
                            <span class="fleet-breakdown-extra">{{ $pctHeads }}%</span>
                        </div>
                        <div class="fleet-breakdown-row">
                            <div class="fleet-dot" style="background: #3b82f6;"></div>
                            <span class="fleet-breakdown-label">{{ __('message.employees') }}</span>
                            <span class="fleet-breakdown-value">{{ $counts['totalEmployees'] }}</span>
                            <span class="fleet-breakdown-extra">{{ $pctEmployees }}%</span>
                        </div>
                        <div class="fleet-breakdown-row">
                            <div class="fleet-dot" style="background: #8b5cf6;"></div>
                            <span class="fleet-breakdown-label">{{ __('message.view_managers') }}</span>
                            <span class="fleet-breakdown-value">{{ $counts['totalManagers'] }}</span>
                            <span class="fleet-breakdown-extra">{{ $pctManagers }}%</span>
                        </div>
                        <div class="fleet-breakdown-row">
                            <div class="fleet-dot" style="background: #10b981;"></div>
                            <span class="fleet-breakdown-label">{{ __('message.departments') }}</span>
                            <span class="fleet-breakdown-value">{{ $counts['totalDepartments'] }}</span>
                            <span class="fleet-breakdown-extra">—</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Complaint Sources (Donut) --}}
            <div class="dash-col-5">
                <div class="dash-panel">
                    <h3 class="dash-panel-title">{{ __('message.complaint_sources') }}</h3>

                    <div id="complaint-donut-chart" style="min-height: 220px;"></div>

                    {{-- Tabs --}}
                    <div style="display: flex; justify-content: center; margin-bottom: 15px;">
                        <div class="dash-tabs">
                            <button class="dash-tab active">{{ __('message.overview') }}</button>
                            <button class="dash-tab">{{ __('message.by') }} {{ __('message.status') }}</button>
                            <button class="dash-tab">{{ __('message.by') }} {{ __('message.priority') }}</button>
                        </div>
                    </div>

                    {{-- Legend --}}
                    <div class="donut-legend">
                        <div class="donut-legend-item">
                            <div class="donut-legend-dot" style="background: #6366f1;"></div> {{-- Changed from red to indigo --}}
                            <span class="donut-legend-label">Pending</span>
                            <span class="donut-legend-value">{{ $counts['totalComplaints'] }}</span>
                            <span class="donut-legend-pct">{{ $counts['allComplaints'] > 0 ? round(($counts['totalComplaints'] / $counts['allComplaints']) * 100) : 0 }}%</span>
                        </div>
                        <div class="donut-legend-item">
                            <div class="donut-legend-dot" style="background: #f59e0b;"></div>
                            <span class="donut-legend-label">Resolved</span>
                            <span class="donut-legend-value">{{ $counts['resolvedComplaints'] }}</span>
                            <span class="donut-legend-pct">{{ $resolutionRate }}%</span>
                        </div>
                        <div class="donut-legend-item">
                            <div class="donut-legend-dot" style="background: #3b82f6;"></div>
                            <span class="donut-legend-label">All Complaints</span>
                            <span class="donut-legend-value">{{ $counts['allComplaints'] }}</span>
                            <span class="donut-legend-pct">100%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ROW 2: Complaints Tracking (Full Width Line Chart) --}}
        <div class="dash-row">
            <div class="dash-col-12">
                <div class="dash-panel">
                    <div class="tracking-header">
                        <div>
                            <h3 class="dash-panel-title">Complaints tracking</h3>
                            <div class="tracking-stats">
                                <div>
                                    <div class="tracking-stat-num">{{ $counts['resolvedComplaints'] }}</div>
                                    <div class="tracking-stat-label">total resolved</div>
                                </div>
                                <div>
                                    <div class="tracking-stat-num">{{ $counts['totalComplaints'] }}</div>
                                    <div class="tracking-stat-label">total pending</div>
                                </div>
                            </div>
                        </div>
                        <select class="time-select" id="timeRangeSelect">
                            <option>last 6 months</option>
                            <option>last 3 months</option>
                            <option>last year</option>
                        </select>
                    </div>

                    <div id="tracking-line-chart" style="min-height: 300px;"></div>

                    <div class="tracking-legend">
                        <div class="tracking-legend-item">
                            <div class="tracking-legend-dot" style="background: #3b82f6;"></div>
                            <span>Staff Growth</span>
                        </div>
                        <div class="tracking-legend-item">
                            <div class="tracking-legend-dot" style="background: #6366f1;"></div> {{-- Changed from red to indigo --}}
                            <span>Complaints</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ROW 3: Resolution Stats + Other Data --}}
        <div class="dash-row">
            {{-- Resolution breakdown --}}
            <div class="dash-col-6">
                <div class="dash-panel">
                    <h3 class="stat-block-title">Resolution breakdown</h3>
                    <div class="stat-grid">
                        <div class="stat-item">
                            <div class="stat-item-value">{{ $resolutionRate }}%</div>
                            <div class="stat-item-label">Resolution rate<br>of all complaints</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-item-value">{{ $counts['totalComplaints'] }}</div>
                            <div class="stat-item-label">Still pending<br>resolution</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-item-value">{{ $counts['resolvedComplaints'] }}</div>
                            <div class="stat-item-label">Successfully<br>resolved</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-item-value">{{ $counts['allComplaints'] }}</div>
                            <div class="stat-item-label">Total complaints<br>received</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Key metrics --}}
            <div class="dash-col-6">
                <div class="dash-panel">
                    <h3 class="stat-block-title">Key metrics</h3>
                    <div class="stat-grid">
                        <div class="stat-item">
                            <div class="stat-item-value">{{ number_format($totalStaff) }}</div>
                            <div class="stat-item-label">total staff<br>count</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-item-value">{{ $counts['totalDepartments'] }}</div>
                            <div class="stat-item-label">active<br>departments</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-item-value">{{ $counts['totalManagers'] }}</div>
                            <div class="stat-item-label">vehicle<br>managers</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-item-value">{{ $counts['totalDirectors'] }}</div>
                            <div class="stat-item-label">board<br>directors</div>
                        </div>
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
        var isDark = document.documentElement.classList.contains('dark-mode');
        var chartPaper = isDark ? 'transparent' : '#ffffff';
        var chartInk = isDark ? '#e5e7eb' : '#64748b';
        var chartGrid = isDark ? '#334155' : '#f1f5f9';
        
        // --- 0. Sparklines ---
        var sparkRequestsOptions = {
            series: [{ data: [12, 14, 2, 47, 42, 15, 47, 75, 65, 19, 14] }],
            chart: { type: 'area', height: 40, sparkline: { enabled: true }, background: chartPaper, foreColor: chartInk },
            stroke: { curve: 'smooth', width: 2 },
            fill: {
                type: 'gradient',
                gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.1, stops: [0, 100] }
            },
            colors: ['#6366f1'],
            theme: { mode: isDark ? 'dark' : 'light' },
            tooltip: { enabled: false }
        };
        new ApexCharts(document.querySelector("#sparkline-requests"), sparkRequestsOptions).render();

        var sparkMultiOptions = {
            series: [
                { data: [28, 48, 40, 19, 86, 27, 90] },
                { data: [65, 59, 80, 81, 56, 55, 40] }
            ],
            chart: { type: 'area', height: 40, sparkline: { enabled: true }, background: chartPaper, foreColor: chartInk },
            stroke: { curve: 'smooth', width: 2 },
            fill: {
                type: 'gradient',
                gradient: { shadeIntensity: 1, opacityFrom: 0.3, opacityTo: 0.05, stops: [0, 100] }
            },
            colors: ['#3b82f6', '#8b5cf6'],
            theme: { mode: isDark ? 'dark' : 'light' },
            tooltip: { enabled: false }
        };
        new ApexCharts(document.querySelector("#sparkline-multi"), sparkMultiOptions).render();

        // --- 1. Complaint Donut Chart ---
        var donutOptions = {
            series: [{{ $counts['totalComplaints'] }}, {{ $counts['resolvedComplaints'] }}, {{ max($counts['allComplaints'] - $counts['totalComplaints'] - $counts['resolvedComplaints'], 0) }}],
            chart: {
                type: 'donut',
                height: 220,
                background: chartPaper,
                foreColor: chartInk,
                animations: {
                    enabled: true,
                    easing: 'easeinout',
                    speed: 800
                }
            },
            colors: ['#6366f1', '#f59e0b', '#3b82f6'],
            labels: ["{{ __('message.pending') }}", "{{ __('message.resolved') }}", "{{ __('message.other') }}"],
            legend: { show: false },
            dataLabels: { enabled: false },
            theme: { mode: isDark ? 'dark' : 'light' },
            stroke: { width: 3, colors: [isDark ? '#111827' : '#fff'] },
            plotOptions: {
                pie: {
                    donut: {
                        size: '75%',
                        labels: {
                            show: true,
                            name: { show: false },
                            value: {
                                show: true,
                                fontSize: '24px',
                                fontWeight: '800',
                                color: chartInk,
                                offsetTop: 8,
                                formatter: function(val) { return val; }
                            },
                            total: {
                                show: true,
                                showAlways: true,
                                label: "{{ __('message.total') }}",
                                fontSize: '13px',
                                color: '#94a3b8',
                                formatter: function(w) {
                                    return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                }
                            }
                        }
                    }
                }
            }
        };
        new ApexCharts(document.querySelector("#complaint-donut-chart"), donutOptions).render();

        // --- 2. Tracking Line Chart (Large - Activity statistics) ---
        var lineOptions = {
            series: [{
                name: "{{ __('message.staff') }} {{ __('message.growth') }}",
                data: @json($staffGrowth)
            }, {
                name: "{{ __('message.complaints') }}",
                data: @json($complaintVolume)
            }],
            chart: {
                type: 'area',
                height: 350,
                background: chartPaper,
                foreColor: chartInk,
                toolbar: { show: false },
                zoom: { enabled: false }
            },
            theme: { mode: isDark ? 'dark' : 'light' },
            colors: ['#10b981', '#6366f1'],
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 3 },
            fill: {
                type: 'gradient',
                gradient: { shadeIntensity: 1, opacityFrom: 0.2, opacityTo: 0.02, stops: [0, 100] }
            },
            markers: {
                size: 0,
                hover: { size: 6 }
            },
            xaxis: {
                categories: @json($months),
                axisBorder: { show: false },
                axisTicks: { show: false },
                labels: {
                    style: { colors: '#94a3b8', fontSize: '12px', fontWeight: 500 }
                }
            },
            yaxis: {
                labels: {
                    style: { colors: '#94a3b8', fontSize: '12px' }
                }
            },
            grid: {
                borderColor: chartGrid,
                strokeDashArray: 4,
                xaxis: { lines: { show: false } },
                yaxis: { lines: { show: true } }
            },
            legend: {
                position: 'top',
                horizontalAlign: 'right',
                markers: { radius: 12, size: 6 },
                itemMargin: { horizontal: 15, vertical: 0 },
                labels: { colors: chartInk, useSeriesColors: false }
            }
        };
        new ApexCharts(document.querySelector("#tracking-line-chart"), lineOptions).render();

        // Tab switching (visual)
        document.querySelectorAll('.dash-tab').forEach(tab => {
            tab.addEventListener('click', function() {
                this.closest('.dash-tabs').querySelector('.active').classList.remove('active');
                this.classList.add('active');
            });
        });
    });
</script>
@endsection
