@extends('layouts.admin')

@section('title', __('message.live_trip_status'))

@section('styles')
<style>
    /* Premium Table Styling */
    .table-responsive {
        overflow-x: auto;
    }
    .status-table {
        border-collapse: separate;
        border-spacing: 0 8px; /* Space between rows */
        width: 100%;
    }
    .status-table thead th {
        border: none;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 13px;
        letter-spacing: 0.5px;
        padding: 15px;
        color: #fff;
    }
    .status-table tbody tr {
        background: #ffffff;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }
    .status-table tbody tr:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .status-table td {
        border: none !important;
        vertical-align: middle;
        padding: 15px;
    }
    .status-table td:first-child { border-top-left-radius: 8px; border-bottom-left-radius: 8px; }
    .status-table td:last-child { border-top-right-radius: 8px; border-bottom-right-radius: 8px; }
    
    .badge-modern {
        padding: 6px 12px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 12px;
    }

    /* Oversue Alarm Pulse */
    @keyframes pulse-red {
        0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
        70% { transform: scale(1.05); box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
        100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
    }
    .overdue-pulse {
        animation: pulse-red 2s infinite;
        background-color: #ef4444 !important;
        color: white !important;
    }

    .status-in-progress {
        background: #10b981;
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 800;
        letter-spacing: 1px;
        box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);
    }
</style>
@endsection

@section('content')
<script src="/Smart/Admin/assets/bundles/datatablescripts.bundle.js"></script>
    <div class="container-fluid" style="padding-top: 10px;">
        @include('layouts.msg')
        
        <!-- Active Trips Section -->
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card shadow-sm border-0">
                    <div class="header" style="background: #1a1a2e; color: white; border-radius: 8px 8px 0 0;">
                        <h2>
                            <div class="header-icon" style="background: rgba(255,255,255,0.1);"><i class="zmdi zmdi-traffic"></i></div>
                            <div>
                                <strong style="color: #10b981;">LIVE</strong> ACTIVITY
                                <small style="color: rgba(255,255,255,0.7);">Real-time monitoring of vehicles currently in transit</small>
                            </div>
                        </h2>
                        <ul class="header-dropdown">
                            <li><a href="javascript:void(0);" onclick="window.location.reload();" class="text-white"><i class="zmdi zmdi-refresh"></i> {{ __('message.refresh') }}</a></li>
                        </ul>
                    </div>
                    <div class="body">
                        <!-- Live Specific Filters -->
                        <div class="live-filters mb-4 p-3 bg-light" style="border-radius: 8px;">
                            <form method="GET" action="{{ route('admin.status.index') }}">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="font-weight-bold small text-muted">DRIVER</label>
                                        <input type="text" name="driver" class="form-control form-control-sm" placeholder="Filter by driver name..." value="{{ request('driver') }}" style="border-radius: 6px;">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="font-weight-bold small text-muted">VEHICLE PLATE</label>
                                        <input type="text" name="car" class="form-control form-control-sm" placeholder="Filter by plate number..." value="{{ request('car') }}" style="border-radius: 6px;">
                                    </div>
                                    <div class="col-md-4 d-flex align-items-end" style="gap: 10px;">
                                        <button type="submit" class="btn btn-primary btn-sm btn-block shadow-sm" style="border-radius: 6px; height: 32px;"><i class="fas fa-search mr-1"></i> UPDATE MONITORING</button>
                                        @if(request()->hasAny(['driver', 'car']))
                                            <a href="{{ route('admin.status.index') }}" class="btn btn-secondary btn-sm shadow-sm d-flex align-items-center justify-content-center" style="border-radius: 6px; width: 40px; height: 32px;"><i class="fas fa-redo"></i></a>
                                        @endif
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover status-table js-exportable" id="live-activity-table">
                                <thead>
                                    <tr>
                                        <th>Driver</th>
                                        <th>Vehicle</th>
                                        <th>Requester</th>
                                        <th>Route</th>
                                        <th class="text-center">Pass</th>
                                        <th>Start Time</th>
                                        <th>Est. End</th>
                                        <th>Time Remaining</th>
                                        <th>Fuel at Start</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody id="active-trips-body">
                                    @include('admin.status.partials.active_trips_rows')
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Completed Trips -->
        <div class="row clearfix mt-5">
            <div class="col-lg-12">
                <div class="card shadow-sm border-0">
                    <div class="header" style="background: #1a1a2e; color: white; border-radius: 8px 8px 0 0;">
                        <h2>
                            <div class="header-icon" style="background: rgba(255,255,255,0.1);"><i class="zmdi zmdi-time-restore"></i></div>
                            <div>
                                <strong style="color: #f59e0b;">RECENT</strong> COMPLETED TRIPS
                                <small style="color: rgba(255,255,255,0.7);">History of successfully concluded missions from the last 7 days</small>
                            </div>
                        </h2>
                    </div>
                    <div class="body">
                        <!-- History Specific Filters -->
                        <div class="history-filters mb-4 p-3 bg-light" style="border-radius: 8px;">
                            <form method="GET" action="{{ route('admin.status.index') }}">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label class="font-weight-bold small text-muted">DRIVER</label>
                                        <input type="text" name="driver" class="form-control form-control-sm" placeholder="Filter by driver..." value="{{ request('driver') }}" style="border-radius: 6px;">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="font-weight-bold small text-muted">VEHICLE PLATE</label>
                                        <input type="text" name="car" class="form-control form-control-sm" placeholder="Filter by plate..." value="{{ request('car') }}" style="border-radius: 6px;">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="font-weight-bold small text-muted">START DATE</label>
                                        <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date') }}" style="border-radius: 6px;">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="font-weight-bold small text-muted">END DATE</label>
                                        <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date') }}" style="border-radius: 6px;">
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end" style="gap: 10px;">
                                        <button type="submit" class="btn btn-primary btn-sm btn-block shadow-sm" style="border-radius: 6px; height: 32px;"><i class="fas fa-search mr-1"></i> FILTER</button>
                                        @if(request()->hasAny(['driver', 'car', 'start_date', 'end_date']))
                                            <a href="{{ route('admin.status.index') }}" class="btn btn-secondary btn-sm shadow-sm d-flex align-items-center justify-content-center" style="border-radius: 6px; width: 40px; height: 32px;"><i class="fas fa-redo"></i></a>
                                        @endif
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover js-exportable" id="history-trips-table">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Driver</th>
                                        <th>Requester</th>
                                        <th>Route</th>
                                        <th>Stop Time</th>
                                        <th>Duration</th>
                                        <th>Fuel at Start</th>
                                        <th>Status</th>
                                        <th class="no-export">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentCompleted as $trip)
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
                                        <td>{{ \App\Helpers\EthiopianDateHelper::toEthiopian($trip->updated_at, false) }}</td>
                                        <td><strong>{{ $trip->driver->name ?? 'N/A' }}</strong></td>
                                        <td>{{ $trip->departmentHead->name ?? $trip->employee->name ?? 'N/A' }}</td>
                                        <td>{{ $trip->start_location }} to {{ $trip->end_location }}</td>
                                        <td>{{ $trip->trip_end_time ? \App\Helpers\EthiopianDateHelper::toEthiopian($trip->trip_end_time) : 'N/A' }}</td>
                                        <td><span class="badge badge-info shadow-none" style="font-weight: 500;">{{ $duration }}</span></td>
                                        <td>
                                            @if($trip->initial_fuel)
                                                <span class="font-weight-bold text-dark"><i class="fas fa-gas-station text-warning mr-1"></i> {{ $trip->initial_fuel }} L</span>
                                            @else
                                                <span class="text-muted small">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge badge-pill font-weight-bold px-3 py-1" style="background-color: #dcfce7; color: #16a34a; font-size: 11px;">
                                                <i class="fas fa-check-circle mr-1"></i> {{ __('message.arrived') }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.status.show', ['type' => $type, 'id' => $trip->id]) }}" class="btn btn-sm btn-icon shadow-sm" style="background-color: #e0f2fe; color: #0ea5e9; border-radius: 8px; width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;" title="View Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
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

    </div>
@endsection

@section('javascript')
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // --- TIMER LOGIC (COUNTDOWN) ---
    let alertedTrips = new Set(); // Keep track of trips that already showed a modal

    function updateTimers() {
        const activeRows = document.querySelectorAll('.active-trip-row');
        const now = new Date();
        
        activeRows.forEach(row => {
            const tripId = row.getAttribute('data-id');
            const tripType = row.getAttribute('data-type');
            const carName = row.getAttribute('data-car-name');
            const startTimeStr = row.getAttribute('data-start-time');
            const expectedEndStr = row.getAttribute('data-expected-end');
            
            if (!startTimeStr || !expectedEndStr) return;

            const startDate = new Date(startTimeStr); 
            const endDate = new Date(expectedEndStr);
            
            // Calculate Remaining Time
            const diffMs = endDate - now;
            
            let isOverdue = false;
            let timeString = "00:00:00";

            if (diffMs > 0) {
                // COUNTDOWN
                const diffSeconds = Math.floor(diffMs / 1000);
                const hrs = Math.floor(diffSeconds / 3600);
                const mins = Math.floor((diffSeconds % 3600) / 60);
                const secs = diffSeconds % 60;
                
                timeString = (hrs < 10 ? "0" + hrs : hrs) + ":" + 
                            (mins < 10 ? "0" + mins : mins) + ":" + 
                            (secs < 10 ? "0" + secs : secs);
            } else {
                // TIME IS UP
                isOverdue = true;
                timeString = "00:00:00"; 

                // DISABLED: Admin modal popup removed per user request
                // Trigger Modal if not already alerted
                // if (!alertedTrips.has(tripId + '_' + tripType)) {
                //     if (typeof showArrivalModal === "function") {
                //         showArrivalModal(tripId, tripType, carName, row);
                //     }
                //     alertedTrips.add(tripId + '_' + tripType);
                // }
            }
            
            const timerEl = row.querySelector('.trip-timer');
            if(timerEl) {
                timerEl.textContent = timeString;
                timerEl.classList.remove('badge-info', 'badge-warning', 'badge-danger', 'overdue-pulse');
                
                if(isOverdue) {
                    timerEl.classList.add('overdue-pulse');
                } else if(diffMs < 900000) { // Less than 15 mins
                    timerEl.classList.add('badge-warning');
                } else {
                    timerEl.classList.add('badge-info');
                }
            }

            // Check Overdue Status Badge
            const statusBadge = row.querySelector('.badge-status');
            if (isOverdue) {
                if(statusBadge && !statusBadge.innerHTML.includes('TIME UP')) {
                    statusBadge.className = 'badge badge-pill font-weight-bold px-3 py-1 overdue-pulse';
                    statusBadge.style.backgroundColor = '#fee2e2';
                    statusBadge.style.color = '#ef4444';
                    statusBadge.innerHTML = '<i class="zmdi zmdi-notifications-active"></i> TIME UP';
                }
            }
        });
    }

    // DISABLED: Admin cannot manually complete trips - only drivers can
    // Handle Accept Button in Modal (re-bindable if needed)
    /*
    $(document).on('click', '#btn-accept-arrival', function() {
        const id = $(this).data('id');
        const type = $(this).data('type');
        const btn = $(this);

        btn.prop('disabled', true).html('<i class="zmdi zmdi-hc-spin zmdi-refresh"></i> Processing...');

        $.ajax({
            url: "{{ route('admin.status.accept') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                id: id,
                type: type
            },
            success: function(response) {
                if (response.success) {
                    $('#arrivalModal').modal('hide');
                    if (typeof stopAlarm === "function") stopAlarm();
                    
                    $(`.active-trip-row[data-id="${id}"][data-type="${type}"]`).fadeOut(500, function() {
                        $(this).remove();
                    });
                    
                    location.reload(); 
                } else {
                    alert('Error: ' + response.message);
                    btn.prop('disabled', false).html('<i class="zmdi zmdi-check-circle mr-2"></i> ACCEPT & FINISH TRIP');
                }
            },
            error: function(xhr) {
                alert('Connection error. Please try again.');
                btn.prop('disabled', false).html('<i class="zmdi zmdi-check-circle mr-2"></i> ACCEPT & FINISH TRIP');
            }
        });
    });
    */

    // Update timers every second
    setInterval(updateTimers, 1000);
    updateTimers();

    // --- POLLING LOGIC ---
    setInterval(function() {
        $.ajax({
            url: "{{ route('admin.status.fetch') }}",
            type: "GET",
            success: function(response) {
                $('#active-trips-body').html(response.html);
                // Re-init DataTable only if necessary or just refresh rows
                // Note: Re-initializing a DataTable on every poll is expensive.
                // Usually better to just update the DOM if paging is off.
            },
            error: function(xhr) {
                console.log('Error fetching status updates:', xhr);
            }
        });
    }, 30000); 

    // DataTables are handled by the global export partial
});
</script>
@endsection
