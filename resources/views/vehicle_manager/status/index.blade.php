@extends('layouts.vehicle_manager')

@section('title', __('message.live_trip_status'))

@section('css')
<style>
    /* Premium Monitoring Design System */
    :root {
        --primary-deep: #0f172a;
        --secondary-slate: #334155;
        --accent-emerald: #10b981;
        --accent-amber: #f59e0b;
        --accent-blue: #3b82f6;
        --bg-glass: rgba(255, 255, 255, 0.9);
        --font-main: 'Outfit', sans-serif;
    }

    /* Global Font Override for this specialized page */
    .container-fluid, .block-header, .monitoring-card {
        font-family: var(--font-main) !important;
    }

    /* Modern Layout Header */
    .block-header {
        padding: 20px 0 !important;
        margin-bottom: 30px !important;
        border-left: 5px solid var(--accent-emerald) !important;
        background: transparent !important;
    }

    .block-header h2 {
        color: var(--primary-deep) !important;
        font-weight: 850 !important;
        font-size: 28px !important;
        letter-spacing: -1px;
        margin-bottom: 5px !important;
        font-family: var(--font-main) !important;
    }

    .breadcrumb-item a { color: #64748b !important; font-weight: 600; }
    .breadcrumb-item.active { color: var(--accent-emerald) !important; font-weight: 800; }

    /* Performance & Status Cards */
    .monitoring-card {
        background: #ffffff;
        border-radius: 24px;
        border: 1px solid #f1f5f9;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        margin-bottom: 35px;
    }

    .card-header-premium {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        padding: 25px 30px;
        color: #fff;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 4px solid var(--accent-emerald);
    }

    .card-header-premium h5 {
        margin: 0;
        font-weight: 800;
        font-size: 20px;
        display: flex;
        align-items: center;
        letter-spacing: 0.8px;
        font-family: var(--font-main) !important;
        text-transform: uppercase;
    }

    .header-icon-box {
        width: 40px;
        height: 40px;
        background: rgba(16, 185, 129, 0.2);
        color: #34d399;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        font-size: 20px;
    }

    /* Filter System */
    .filter-panel {
        background: #f8fafc;
        padding: 20px 30px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        gap: 20px;
        align-items: flex-end;
    }

    .filter-group { flex: 1; }
    .filter-group label {
        display: block;
        font-size: 11px;
        font-weight: 900;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 10px;
        font-family: var(--font-main) !important;
    }

    .filter-input {
        width: 100%;
        height: 48px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        padding: 10px 18px;
        font-size: 15px;
        color: var(--primary-deep);
        font-weight: 700;
        transition: all 0.3s;
        font-family: var(--font-main) !important;
    }

    .filter-input:focus {
        border-color: var(--accent-emerald);
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        outline: none;
    }

    .btn-apply {
        height: 48px;
        padding: 0 30px;
        background: var(--accent-emerald);
        color: white !important;
        border-radius: 12px;
        font-weight: 800;
        border: none;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
        font-family: var(--font-main) !important;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-apply:hover {
        background: #059669;
        transform: translateY(-2px);
    }

    /* Premium Table Styling */
    .table-monitoring { margin: 0; }
    .table-monitoring thead th {
        background: #f8fafc !important;
        color: #475569 !important;
        font-weight: 900 !important;
        font-size: 12px !important;
        text-transform: uppercase !important;
        letter-spacing: 1.2px !important;
        padding: 18px 25px !important;
        border: none !important;
        border-bottom: 2px solid #f1f5f9 !important;
        font-family: var(--font-main) !important;
    }

    .table-monitoring tbody td {
        padding: 22px 25px !important;
        vertical-align: middle !important;
        border-bottom: 1px solid #f1f5f9 !important;
        font-size: 15px;
        font-weight: 600;
        color: var(--secondary-slate);
        font-family: var(--font-main) !important;
    }

    /* Status & Alerts */
    .status-badge {
        padding: 8px 16px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }

    .status-live { background: #ecfdf5; color: #059669; border: 1px solid #6ee7b7; }
    .status-completed { background: #eff6ff; color: #2563eb; border: 1px solid #93c5fd; }
    .status-assigned { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }

    /* Live Pulse Animation */
    @keyframes pulse-live {
        0% { transform: scale(0.95); opacity: 0.8; }
        50% { transform: scale(1.1); opacity: 1; }
        100% { transform: scale(0.95); opacity: 0.8; }
    }
    .live-dot {
        width: 8px; height: 8px; border-radius: 50%;
        background: #ef4444; display: inline-block;
        animation: pulse-live 1.5s infinite;
        margin-right: 8px;
    }

    /* Timer Box */
    .timer-display {
        background: #0f172a;
        color: #facc15;
        font-family: 'JetBrains Mono', 'Courier New', Courier, monospace;
        font-weight: 800;
        font-size: 14px;
        padding: 6px 14px;
        border-radius: 8px;
        display: inline-block;
        border: 1px solid rgba(250, 204, 21, 0.3);
    }

    @keyframes border-flash {
        0% { border-color: rgba(239, 68, 68, 0.3); }
        50% { border-color: #ef4444; box-shadow: 0 0 10px rgba(239, 68, 68, 0.4); }
        100% { border-color: rgba(239, 68, 68, 0.3); }
    }
    .overdue-alert { animation: border-flash 1s infinite; color: #ef4444 !important; }

</style>
@endsection

@section('content')

    <div class="block-header">
        <div class="row align-items-center">
            <div class="col-lg-7 col-md-12">
                <h2>Live Trip Monitoring</h2>
                <ul class="breadcrumb bg-transparent p-0 mt-2">
                    <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.dashboard') }}"><i class="fas fa-home"></i> Dashboard</a></li>
                    <li class="breadcrumb-item active">Operational Status</li>
                </ul>
            </div>
            <div class="col-lg-5 col-md-12 text-right">
                <button onclick="window.location.reload();" class="btn btn-apply px-4 d-inline-flex" style="background: #f1f5f9; color: #475569 !important; border: 1px solid #e2e8f0; box-shadow: none;">
                    <i class="fas fa-sync-alt"></i> {{ __('message.refresh') }}
                </a>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        @include('layouts.msg')
        
        <!-- ACTIVE MONITORING CARD -->
        <div class="monitoring-card">
            <div class="card-header-premium">
                <h5>
                    <div class="header-icon-box"><i class="fas fa-satellite-dish"></i></div>
                    ACTIVE MISSIONS <span class="badge badge-danger ml-3" style="font-size: 10px; letter-spacing: 1px;"><span class="live-dot"></span> LIVE</span>
                </h5>
                <div class="small" style="opacity: 0.8;">Data refreshes every 30 seconds</div>
            </div>

            <div class="filter-panel">
                <form method="GET" action="{{ route('vehicle_manager.status.index') }}" class="d-flex w-100 align-items-end gap-3">
                    <div class="filter-group">
                        <label>Vehicle Plate</label>
                        <input type="text" name="car" class="filter-input" placeholder="Search plate..." value="{{ request('car') }}">
                    </div>
                    <button type="submit" class="btn-apply">
                        <i class="fas fa-filter"></i> UPDATE VIEW
                    </button>
                    @if(request()->hasAny(['car']))
                        <a href="{{ route('vehicle_manager.status.index') }}" class="btn btn-apply" style="background: #94a3b8; width: 45px; justify-content: center; padding: 0;"><i class="fas fa-undo"></i></a>
                    @endif
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-monitoring" id="active-monitoring-table">
                    <thead>
                        <tr>
                            <th>Vehicle Assignment</th>
                            <th>Field Personnel</th>
                            <th>Destination</th>
                            <th>Time Log</th>
                            <th>Mission Duration</th>
                            <th class="text-center">Operational Status</th>
                        </tr>
                    </thead>
                    <tbody id="active-trips-body">
                        @include('vehicle_manager.status.partials.active_trips_rows')
                    </tbody>
                </table>
            </div>
        </div>

        <!-- RECENT COMPLETIONS CARD -->
        <div class="monitoring-card mt-5">
            <div class="card-header-premium" style="background: #ffffff; color: var(--primary-deep); border-bottom-color: var(--accent-amber);">
                <h5 style="color: var(--primary-deep) !important;">
                    <div class="header-icon-box" style="background: rgba(245, 158, 11, 0.1); color: var(--accent-amber);"><i class="fas fa-history"></i></div>
                    MISSION HISTORY <span class="badge badge-warning ml-3" style="font-size: 10px; background: #fffbeb; color: #d97706; border: 1px solid #fde68a;">7 DAY LOG</span>
                </h5>
            </div>

            <div class="filter-panel">
                <form method="GET" action="{{ route('vehicle_manager.status.index') }}" class="d-flex w-100 align-items-end gap-3">
                    <div class="filter-group">
                        <label>Vehicle Plate</label>
                        <input type="text" name="car_hist" class="filter-input" placeholder="Search plate..." value="{{ request('car_hist') }}">
                    </div>
                    <div class="filter-group">
                        <label>Start Date</label>
                        <input type="date" name="start_date" class="filter-input" value="{{ request('start_date') }}">
                    </div>
                    <div class="filter-group">
                        <label>End Date</label>
                        <input type="date" name="end_date" class="filter-input" value="{{ request('end_date') }}">
                    </div>
                    <button type="submit" class="btn-apply" style="background: var(--accent-amber);">
                        <i class="fas fa-search"></i> FILTER LOGS
                    </button>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-monitoring">
                    <thead>
                        <tr>
                            <th>Date (Ethiopian)</th>
                            <th>Requester</th>
                            <th>Route Context</th>
                            <th>Arrival Time</th>
                            <th>Total Duration</th>
                            <th>Fuel Audit</th>
                            <th class="text-center">Verification</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentCompleted as $trip)
                        @php
                            $duration = 'N/A';
                            if($trip->trip_start_time && $trip->trip_end_time) {
                                $start = \Carbon\Carbon::parse($trip->trip_start_time);
                                $end = \Carbon\Carbon::parse($trip->trip_end_time);
                                $duration = $end->diff($start)->format('%H:%I:%S');
                            }
                            $type = $trip instanceof \App\Models\VehicleRequest ? 'vehicle' : 'employee';
                        @endphp
                        <tr>
                            <td class="font-weight-bold" style="color: var(--primary-deep);">{{ \App\Helpers\EthiopianDateHelper::toEthiopian($trip->updated_at, false) }}</td>
                            <td>
                                <div class="font-weight-bold text-dark">{{ $trip->departmentHead->name ?? $trip->employee->name ?? 'N/A' }}</div>
                                <small class="text-muted">{{ ucfirst($type) }} Request</small>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="text-primary font-weight-bold small">{{ $trip->start_location }}</span>
                                    <i class="fas fa-long-arrow-alt-right mx-2 text-muted"></i>
                                    <span class="text-success font-weight-bold small">{{ $trip->end_location }}</span>
                                </div>
                            </td>
                            <td>{{ $trip->trip_end_time ? \App\Helpers\EthiopianDateHelper::toEthiopian($trip->trip_end_time) : 'N/A' }}</td>
                            <td><span class="badge badge-light px-3 py-2" style="font-family: monospace; border-radius: 6px;">{{ $duration }}</span></td>
                            <td>
                                @if($trip->initial_fuel)
                                    <span class="font-weight-bold text-dark"><i class="fas fa-gas-pump text-warning mr-1"></i> {{ $trip->initial_fuel }}L</span>
                                @else
                                    <span class="text-muted small">N/A</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="status-badge status-live" style="background: #ecfdf5; color: #059669; border: 1px solid #6ee7b7;">
                                    <i class="fas fa-check-circle"></i> ARRIVED
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('vehicle_manager.status.show', ['type' => $type, 'id' => $trip->id]) }}" class="btn btn-sm btn-icon shadow-sm" style="background-color: #f1f5f9; color: #475569; border-radius: 10px; width: 38px; height: 38px; display: inline-flex; align-items: center; justify-content: center;" title="View Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="fas fa-folder-open text-muted mb-3 d-block" style="font-size: 40px; opacity: 0.2;"></i>
                                <span class="text-muted">No completed missions found in the history log.</span>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection

@section('javascript')
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // --- TIMER LOGIC (COUNT UP) ---
    function updateTimers() {
        const activeRows = document.querySelectorAll('.active-trip-row');
        const now = new Date();
        
        activeRows.forEach(row => {
            const startTimeStr = row.getAttribute('data-start-time');
            const expectedEndStr = row.getAttribute('data-expected-end');
            
            if (!startTimeStr) return;

            const startTime = new Date(startTimeStr);
            const expectedEnd = expectedEndStr ? new Date(expectedEndStr) : null;
            
            const diffMs = now - startTime;
            
            if (diffMs > 0) {
                const diffSeconds = Math.floor(diffMs / 1000);
                const hrs = Math.floor(diffSeconds / 3600);
                const mins = Math.floor((diffSeconds % 3600) / 60);
                const secs = diffSeconds % 60;
                
                const timeString = (hrs < 10 ? "0" + hrs : hrs) + ":" + 
                                (mins < 10 ? "0" + mins : mins) + ":" + 
                                (secs < 10 ? "0" + secs : secs);
                                
                const timerEl = row.querySelector('.trip-timer');
                if(timerEl) {
                    timerEl.textContent = timeString;
                    
                    if (expectedEnd && now > expectedEnd) {
                        timerEl.classList.add('overdue-alert');
                    } else {
                        timerEl.classList.remove('overdue-alert');
                    }
                }
            }
        });
    }

    setInterval(updateTimers, 1000);
    updateTimers();

    // --- POLLING LOGIC ---
    setInterval(function() {
        $.ajax({
            url: "{{ route('vehicle_manager.status.fetch') }}",
            type: "GET",
            success: function(response) {
                $('#active-trips-body').html(response.html);
            },
            error: function(xhr) {
                console.log('Error refreshing monitoring:', xhr);
            }
        });
    }, 30000); 

});
</script>
@endsection
