@extends('layouts.super')

@section('title', $admin->company_name . ' - ' . __('message.information'))

@section('breadcrumb')
    <a href="{{ route('super_admin.information.index') }}" class="bc-home">{{ __('message.information') }}</a>
    <i class="fas fa-chevron-right bc-sep"></i>
    <span class="bc-active">{{ $admin->company_name }}</span>
@endsection

@section('css')
<style>
    .info-detail-card {
        overflow: visible !important;
    }

    .btn-info-export {
        background: linear-gradient(135deg, #facc15 0%, #eab308 100%) !important;
        color: #0f172a !important;
        padding: 9px 18px !important;
        font-size: 12px !important;
        font-weight: 800 !important;
        border-radius: 10px !important;
    }

    .btn-info-print {
        background: rgba(99, 102, 241, 0.18) !important;
        color: #e0e7ff !important;
        border: 1px solid rgba(99, 102, 241, 0.35) !important;
        padding: 9px 16px !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        border-radius: 10px !important;
    }

    .btn-info-back {
        background: rgba(255, 255, 255, 0.1) !important;
        color: #f8fafc !important;
        border: 1px solid rgba(255, 255, 255, 0.22) !important;
        padding: 9px 18px !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        border-radius: 10px !important;
    }

    body.light-mode .btn-info-print {
        background: #eef2ff !important;
        color: #4338ca !important;
        border-color: #c7d2fe !important;
    }

    body.light-mode .btn-info-back {
        background: #f1f5f9 !important;
        color: #334155 !important;
        border-color: #cbd5e1 !important;
    }

    .bureau-logo-badge {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        padding: 4px;
        margin-right: 14px;
        flex-shrink: 0;
        border: 2px solid rgba(250, 204, 21, 0.5);
    }

    .bureau-logo-badge img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .section-heading-gov {
        font-size: 12.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.9px;
        color: #475569;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .section-heading-gov i {
        color: #d97706;
    }

    .info-stat-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 16px;
        padding: 18px;
        display: flex;
        align-items: center;
        gap: 14px;
        height: 100%;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    }

    .isc-icon {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: #ffffff;
        flex-shrink: 0;
    }

    .isc-amber  { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .isc-purple { background: linear-gradient(135deg, #8b5cf6, #6d28d9); }
    .isc-blue   { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
    .isc-green  { background: linear-gradient(135deg, #10b981, #059669); }
    .isc-slate  { background: linear-gradient(135deg, #475569, #1e293b); }
    .isc-indigo { background: linear-gradient(135deg, #6366f1, #4338ca); }
    .isc-teal   { background: linear-gradient(135deg, #14b8a6, #0f766e); }
    .isc-rose   { background: linear-gradient(135deg, #f43f5e, #be123c); }

    .isc-label {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.7px;
        color: #64748b;
    }

    .isc-number {
        font-size: 28px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.15;
    }

    .isc-sub {
        font-size: 11.5px;
        font-weight: 600;
        color: #64748b;
        margin-top: 2px;
    }

    .numeric-summary-table {
        width: 100%;
        border-collapse: collapse !important;
        border-spacing: 0 !important;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
    }

    .numeric-summary-table thead th {
        background: #1e293b !important;
        color: #facc15 !important;
        padding: 12px 16px !important;
        font-size: 11.5px !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.6px !important;
        border: none !important;
    }

    .numeric-summary-table tbody td {
        padding: 13px 16px !important;
        border-bottom: 1px solid #f1f5f9 !important;
        font-size: 13.5px !important;
        color: #1e293b !important;
        background: #ffffff !important;
    }

    .numeric-summary-table tbody tr:hover {
        transform: none !important;
        background: #f8fafc !important;
    }

    .num-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 44px;
        padding: 4px 12px;
        border-radius: 999px;
        background: #eef2ff;
        color: #3730a3;
        font-weight: 800;
        font-size: 14px;
    }
</style>
@endsection

@section('content')
<div class="container-fluid" style="padding-top: 10px;">
    <div class="row clearfix">
        <div class="col-lg-12">
            <div class="card info-detail-card">
                <div class="header">
                    <h2>
                        @if(!empty($companyLogo))
                            <div class="bureau-logo-badge">
                                <img src="{{ $companyLogo }}" alt="{{ $admin->company_name }}">
                            </div>
                        @else
                            <div class="header-icon"><i class="fas fa-building"></i></div>
                        @endif
                        <div>
                            <strong>{{ $admin->company_name }}</strong> {{ __('message.information') }}
                            <small>Bureau Numeric Overview</small>
                        </div>
                    </h2>

                    <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                        <div class="dropdown">
                            <button class="btn btn-info-export dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-download"></i> {{ strtoupper(__('message.export')) }}
                            </button>
                            <div class="dropdown-menu dropdown-menu-right shadow border-0" style="min-width: 170px; border-radius: 12px;">
                                <a class="dropdown-item" href="{{ route('super_admin.information.export', ['companyName' => $companyName, 'type' => 'pdf']) }}">
                                    <i class="fas fa-file-pdf text-danger mr-2"></i> PDF
                                </a>
                                <a class="dropdown-item" href="{{ route('super_admin.information.export', ['companyName' => $companyName, 'type' => 'csv']) }}">
                                    <i class="fas fa-file-csv text-info mr-2"></i> CSV
                                </a>
                                <a class="dropdown-item" href="{{ route('super_admin.information.export', ['companyName' => $companyName, 'type' => 'excel']) }}">
                                    <i class="fas fa-file-excel text-success mr-2"></i> Excel
                                </a>
                            </div>
                        </div>
                        <a href="{{ route('super_admin.information.print', $companyName) }}" target="_blank" class="btn btn-info-print">
                            <i class="fas fa-print"></i> Print
                        </a>
                        <a href="{{ route('super_admin.information.index') }}" class="btn btn-info-back">
                            <i class="fas fa-arrow-left"></i> {{ __('message.back') }}
                        </a>
                    </div>
                </div>

                <div class="body">
                    <!-- Bureau System Activity & 3-Week Inactivity Status -->
                    <div class="mb-4 p-3 rounded" id="inactivity-status-box" style="background: {{ ($daysInactive >= 21 || ($inactivityAlert && $inactivityAlert->status === 'pending')) ? '#fffbeb' : '#f8fafc' }}; border: 1px solid {{ ($daysInactive >= 21 || ($inactivityAlert && $inactivityAlert->status === 'pending')) ? '#fcd34d' : '#e2e8f0' }}; border-radius: 14px !important;">
                        <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
                            <div>
                                <div class="font-weight-bold text-dark">
                                    <i class="fas fa-heartbeat mr-2 {{ $daysInactive >= 21 ? 'text-warning' : 'text-success' }}"></i>
                                    System Activity Status:
                                    <span id="live-activity-pill">
                                        @if($daysInactive >= 21 || ($inactivityAlert && $inactivityAlert->status === 'pending'))
                                            <span class="status-pill-admin spa-danger ml-2">Inactive ({{ $daysInactive }} days)</span>
                                        @else
                                            <span class="status-pill-admin spa-approved ml-2">Active</span>
                                        @endif
                                    </span>
                                </div>
                                <div class="small text-muted mt-1">
                                    Last system activity: <strong id="live-last-used">{{ $lastActivity ? $lastActivity->format('d M Y, h:i A') . ' (' . $lastActivity->diffForHumans() . ')' : 'No activity recorded' }}</strong>
                                </div>
                            </div>
                            <div id="live-alert-badge">
                                @if($inactivityAlert)
                                    @if($inactivityAlert->status === 'responded')
                                        <span class="status-pill-admin spa-info"><i class="fas fa-comment-check"></i> Reason Submitted</span>
                                    @else
                                        <span class="status-pill-admin spa-pending"><i class="fas fa-clock"></i> Awaiting Bureau Reason</span>
                                    @endif
                                @endif
                            </div>
                        </div>

                        <div class="mt-3 p-3 bg-white rounded border {{ ($inactivityAlert && $inactivityAlert->status === 'responded' && $inactivityAlert->response_reason) ? '' : 'd-none' }}" id="live-response-box" style="border-left: 4px solid #3b82f6 !important;">
                            <div class="small font-weight-bold text-primary text-uppercase mb-1" id="live-response-meta">
                                @if($inactivityAlert && $inactivityAlert->response_reason)
                                    Bureau Inactivity Response ({{ $inactivityAlert->responded_by ?? 'Bureau Admin' }} &bull; {{ $inactivityAlert->responded_at ? $inactivityAlert->responded_at->format('d M Y, h:i A') : '' }})
                                @endif
                            </div>
                            <div class="text-dark" id="live-response-reason">{{ $inactivityAlert->response_reason ?? '' }}</div>
                        </div>
                    </div>

                    <!-- Section 1: Personnel & Fleet Numbers -->
                    <div class="section-heading-gov">
                        <i class="fas fa-users-cog"></i> Personnel &amp; Fleet Count Overview
                    </div>
                    <div class="row mb-4">
                        <div class="col-lg-4 col-md-6 mb-3">
                            <div class="info-stat-card">
                                <div class="isc-icon isc-indigo"><i class="fas fa-sitemap"></i></div>
                                <div>
                                    <div class="isc-label">Departments</div>
                                    <div class="isc-number" id="count-departments">{{ $stats['departments'] }}</div>
                                    <div class="isc-sub">Registered bureau units</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-3">
                            <div class="info-stat-card">
                                <div class="isc-icon isc-amber"><i class="fas fa-user-tie"></i></div>
                                <div>
                                    <div class="isc-label">Dept. Heads</div>
                                    <div class="isc-number" id="count-heads">{{ $stats['heads'] }}</div>
                                    <div class="isc-sub">Department leadership</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-3">
                            <div class="info-stat-card">
                                <div class="isc-icon isc-purple"><i class="fas fa-user-shield"></i></div>
                                <div>
                                    <div class="isc-label">Directors</div>
                                    <div class="isc-number" id="count-directors">{{ $stats['directors'] }}</div>
                                    <div class="isc-sub">Executive directors</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-3">
                            <div class="info-stat-card">
                                <div class="isc-icon isc-blue"><i class="fas fa-users"></i></div>
                                <div>
                                    <div class="isc-label">Employees</div>
                                    <div class="isc-number" id="count-employees">{{ $stats['employees'] }}</div>
                                    <div class="isc-sub">Registered staff members</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-3">
                            <div class="info-stat-card">
                                <div class="isc-icon isc-green"><i class="fas fa-id-card"></i></div>
                                <div>
                                    <div class="isc-label">Drivers</div>
                                    <div class="isc-number" id="count-drivers">{{ $stats['drivers'] }}</div>
                                    <div class="isc-sub">
                                        <span id="count-drivers_available">{{ $stats['drivers_available'] }}</span> Available &bull;
                                        <span id="count-drivers_busy">{{ $stats['drivers_busy'] }}</span> Busy
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-3">
                            <div class="info-stat-card">
                                <div class="isc-icon isc-slate"><i class="fas fa-car"></i></div>
                                <div>
                                    <div class="isc-label">Vehicles</div>
                                    <div class="isc-number" id="count-vehicles">{{ $stats['vehicles'] }}</div>
                                    <div class="isc-sub">
                                        <span id="count-vehicles_active">{{ $stats['vehicles_active'] }}</span> Active &bull;
                                        <span id="count-vehicles_available">{{ $stats['vehicles_available'] }}</span> Available
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Trip & Operations Numbers -->
                    <div class="section-heading-gov">
                        <i class="fas fa-route"></i> Trips &amp; Operational Statistics
                    </div>
                    <div class="row mb-4">
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="info-stat-card">
                                <div class="isc-icon isc-teal"><i class="fas fa-route"></i></div>
                                <div>
                                    <div class="isc-label">Total Trips</div>
                                    <div class="isc-number" id="count-trips">{{ $stats['trips'] }}</div>
                                    <div class="isc-sub">
                                        <span id="count-vehicle_trips">{{ $stats['vehicle_trips'] }}</span> Official &bull;
                                        <span id="count-employee_trips">{{ $stats['employee_trips'] }}</span> Employee
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="info-stat-card">
                                <div class="isc-icon isc-green"><i class="fas fa-flag-checkered"></i></div>
                                <div>
                                    <div class="isc-label">Completed Trips</div>
                                    <div class="isc-number" id="count-trips_completed">{{ $stats['trips_completed'] }}</div>
                                    <div class="isc-sub">Successfully finished</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="info-stat-card">
                                <div class="isc-icon isc-amber"><i class="fas fa-shipping-fast"></i></div>
                                <div>
                                    <div class="isc-label">Ongoing Trips</div>
                                    <div class="isc-number" id="count-trips_ongoing">{{ $stats['trips_ongoing'] }}</div>
                                    <div class="isc-sub">Currently in progress</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="info-stat-card">
                                <div class="isc-icon isc-rose"><i class="fas fa-gas-pump"></i></div>
                                <div>
                                    <div class="isc-label">Fuel Requests</div>
                                    <div class="isc-number" id="count-fuel_requests">{{ $stats['fuel_requests'] }}</div>
                                    <div class="isc-sub">
                                        <span id="count-trips_pending">{{ $stats['trips_pending'] }}</span> Scheduled/Pending trips
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Consolidated Numeric Summary Table (No Personal Records) -->
                    <div class="section-heading-gov mt-2">
                        <i class="fas fa-table"></i> Bureau Numeric Summary Matrix
                    </div>
                    <div class="table-responsive">
                        <table class="numeric-summary-table">
                            <thead>
                                <tr>
                                    <th style="width: 55px;">#</th>
                                    <th>Metric Category</th>
                                    <th>Total Number</th>
                                    <th>Numeric Breakdown</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td class="font-weight-bold"><i class="fas fa-sitemap text-indigo mr-2"></i> Departments</td>
                                    <td><span class="num-pill" id="tbl-departments">{{ $stats['departments'] }}</span></td>
                                    <td class="text-muted">Organizational departments inside the bureau</td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td class="font-weight-bold"><i class="fas fa-user-tie text-warning mr-2"></i> Department Heads</td>
                                    <td><span class="num-pill" id="tbl-heads">{{ $stats['heads'] }}</span></td>
                                    <td class="text-muted">Assigned department head accounts</td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td class="font-weight-bold"><i class="fas fa-user-shield text-purple mr-2"></i> Directors</td>
                                    <td><span class="num-pill" id="tbl-directors">{{ $stats['directors'] }}</span></td>
                                    <td class="text-muted">Registered bureau directors</td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td class="font-weight-bold"><i class="fas fa-users text-primary mr-2"></i> Employees</td>
                                    <td><span class="num-pill" id="tbl-employees">{{ $stats['employees'] }}</span></td>
                                    <td class="text-muted">Total staff accounts registered</td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td class="font-weight-bold"><i class="fas fa-id-card text-success mr-2"></i> Drivers</td>
                                    <td><span class="num-pill" id="tbl-drivers">{{ $stats['drivers'] }}</span></td>
                                    <td class="text-muted">
                                        <span id="tbl-drivers_available">{{ $stats['drivers_available'] }}</span> Available &bull;
                                        <span id="tbl-drivers_busy">{{ $stats['drivers_busy'] }}</span> Busy
                                    </td>
                                </tr>
                                <tr>
                                    <td>6</td>
                                    <td class="font-weight-bold"><i class="fas fa-car text-dark mr-2"></i> Vehicles</td>
                                    <td><span class="num-pill" id="tbl-vehicles">{{ $stats['vehicles'] }}</span></td>
                                    <td class="text-muted">
                                        <span id="tbl-vehicles_active">{{ $stats['vehicles_active'] }}</span> Active &bull;
                                        <span id="tbl-vehicles_available">{{ $stats['vehicles_available'] }}</span> Available
                                    </td>
                                </tr>
                                <tr>
                                    <td>7</td>
                                    <td class="font-weight-bold"><i class="fas fa-route text-info mr-2"></i> Total Trips</td>
                                    <td><span class="num-pill" id="tbl-trips">{{ $stats['trips'] }}</span></td>
                                    <td class="text-muted">
                                        <span id="tbl-trips_completed">{{ $stats['trips_completed'] }}</span> Completed &bull;
                                        <span id="tbl-trips_ongoing">{{ $stats['trips_ongoing'] }}</span> Ongoing &bull;
                                        <span id="tbl-trips_pending">{{ $stats['trips_pending'] }}</span> Scheduled / Pending
                                    </td>
                                </tr>
                                <tr>
                                    <td>8</td>
                                    <td class="font-weight-bold"><i class="fas fa-gas-pump text-danger mr-2"></i> Fuel Requests</td>
                                    <td><span class="num-pill" id="tbl-fuel_requests">{{ $stats['fuel_requests'] }}</span></td>
                                    <td class="text-muted">Total fuel requests logged by bureau</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const liveUrl = "{{ route('super_admin.information.live', $companyName) }}";
    const esc = s => String(s ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

    const metricKeys = [
        'departments', 'heads', 'directors', 'employees',
        'drivers', 'drivers_available', 'drivers_busy',
        'vehicles', 'vehicles_active', 'vehicles_available',
        'trips', 'vehicle_trips', 'employee_trips',
        'trips_completed', 'trips_ongoing', 'trips_pending',
        'fuel_requests'
    ];

    function syncNumericInformation() {
        fetch(liveUrl)
            .then(res => res.json())
            .then(data => {
                if (!data || !data.counts) return;

                metricKeys.forEach(key => {
                    const val = data.counts[key] ?? 0;
                    const cardEl = document.getElementById('count-' + key);
                    const tblEl = document.getElementById('tbl-' + key);
                    if (cardEl) cardEl.textContent = val;
                    if (tblEl) tblEl.textContent = val;
                });

                if (data.activity) {
                    const lastUsedEl = document.getElementById('live-last-used');
                    if (lastUsedEl) {
                        lastUsedEl.textContent = data.activity.last_used + (data.activity.relative && data.activity.relative !== 'N/A' ? ' (' + data.activity.relative + ')' : '');
                    }

                    const pillWrap = document.getElementById('live-activity-pill');
                    if (pillWrap) {
                        pillWrap.innerHTML = data.activity.is_inactive
                            ? '<span class="status-pill-admin spa-danger ml-2">Inactive (' + esc(data.activity.days_inactive) + ' days)</span>'
                            : '<span class="status-pill-admin spa-approved ml-2">Active</span>';
                    }

                    const alertBadge = document.getElementById('live-alert-badge');
                    if (alertBadge && data.activity.alert_status) {
                        alertBadge.innerHTML = data.activity.alert_status === 'responded'
                            ? '<span class="status-pill-admin spa-info"><i class="fas fa-comment-check"></i> Reason Submitted</span>'
                            : '<span class="status-pill-admin spa-pending"><i class="fas fa-clock"></i> Awaiting Bureau Reason</span>';
                    }

                    const responseBox = document.getElementById('live-response-box');
                    const responseMeta = document.getElementById('live-response-meta');
                    const responseReason = document.getElementById('live-response-reason');
                    if (responseBox && data.activity.response_reason) {
                        responseBox.classList.remove('d-none');
                        if (responseMeta) {
                            responseMeta.textContent = 'Bureau Inactivity Response (' + (data.activity.responded_by || 'Bureau Admin') + (data.activity.responded_at ? ' • ' + data.activity.responded_at : '') + ')';
                        }
                        if (responseReason) {
                            responseReason.textContent = data.activity.response_reason;
                        }
                    }
                }
            })
            .catch(() => {});
    }

    // Silently keep numbers updated every 15 seconds when database counts change
    setInterval(syncNumericInformation, 15000);
});
</script>
@endsection
