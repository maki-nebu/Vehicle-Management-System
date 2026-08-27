@forelse($activeTrips as $trip)
@php
    $type = $trip instanceof \App\Models\VehicleRequest ? 'vehicle' : 'employee';
    $carName = $trip->vehicle ? ($trip->vehicle->plate_number . ' - ' . $trip->vehicle->name) : __('message.unknown_vehicle');
@endphp
<tr class="active-trip-row" 
    data-id="{{ $trip->id }}"
    data-type="{{ $type }}"
    data-car-name="{{ $carName }}"
    data-start-time="{{ $trip->trip_start_time ? \Carbon\Carbon::parse($trip->trip_start_time)->toIso8601String() : '' }}" 
    data-expected-end="{{ ($trip->end_at ?? $trip->end_time) ? \Carbon\Carbon::parse($trip->end_at ?? $trip->end_time)->toIso8601String() : '' }}"
    data-initial-fuel="{{ $trip->initial_fuel }}">
    
    <!-- Vehicle Assignment -->
    <td>
        @if($trip->vehicle)
            <div class="d-flex align-items-center">
                <div class="mr-3 text-center" style="min-width: 60px;">
                    <span class="badge badge-dark d-block mb-1" style="font-size: 11px; background: #0f172a;">{{ $trip->vehicle->plate_code ?? 'V' }}</span>
                    <strong class="text-primary" style="font-size: 15px;">{{ $trip->vehicle->plate_number }}</strong>
                </div>
                <div>
                    <div class="font-weight-bold text-dark">{{ $trip->vehicle->name }}</div>
                    <small class="text-muted"><i class="fas fa-gas-pump mr-1"></i> Start: {{ $trip->initial_fuel ?? 'N/A' }}L</small>
                </div>
            </div>
        @else
            <span class="text-muted">-</span>
        @endif
    </td>

    <!-- Field Personnel -->
    <td>
        <div class="d-flex align-items-center">
            <div class="mr-3" style="position: relative;">
                @if($trip->driver && $trip->driver->profile_photo)
                    <img src="{{ asset('storage/' . $trip->driver->profile_photo) }}" class="rounded-circle shadow-sm" style="width: 40px; height: 40px; border: 2px solid #fff; object-fit: cover;" alt="">
                @else
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($trip->driver->name ?? 'D') }}&background=0f172a&color=fff" class="rounded-circle shadow-sm" style="width: 40px; height: 40px; border: 2px solid #fff;" alt="">
                @endif
                <div style="position: absolute; bottom: 0; right: 0; width: 12px; height: 12px; border-radius: 50%; background: #10b981; border: 2px solid #fff;"></div>
            </div>
            <div>
                <div class="font-weight-bold text-dark">{{ $trip->driver->name ?? 'No Driver' }}</div>
                <small class="text-muted"><i class="fas fa-user-tag mr-1"></i> {{ $trip->departmentHead->name ?? $trip->employee->name ?? 'N/A' }}</small>
            </div>
        </div>
    </td>

    <!-- Destination -->
    <td>
        <div class="d-flex align-items-center">
            <div class="route-point" style="min-width: 100px;">
                <div class="small text-muted text-uppercase font-weight-bold" style="font-size: 9px; letter-spacing: 0.5px;">Origin</div>
                <div class="font-weight-bold text-primary">{{ Str::limit($trip->start_location, 15) }}</div>
            </div>
            <i class="fas fa-chevron-right text-muted mx-3" style="font-size: 10px; opacity: 0.5;"></i>
            <div class="route-point" style="min-width: 100px;">
                <div class="small text-muted text-uppercase font-weight-bold" style="font-size: 9px; letter-spacing: 0.5px;">Destination</div>
                <div class="font-weight-bold text-success">{{ Str::limit($trip->end_location, 15) }}</div>
            </div>
        </div>
    </td>

    <!-- Time Log -->
    <td>
        <div class="d-flex flex-column">
            <div>
                <small class="text-muted text-uppercase font-weight-bold" style="font-size: 9px;">Started At</small>
                <div class="font-weight-bold text-dark">{{ $trip->trip_start_time ? \App\Helpers\EthiopianDateHelper::toEthiopian($trip->trip_start_time) : 'N/A' }}</div>
            </div>
            <div class="mt-2">
                <small class="text-muted text-uppercase font-weight-bold" style="font-size: 9px;">Expected Arrival</small>
                <div class="font-weight-bold text-danger">{{ ($trip->end_at ?? $trip->end_time) ? \App\Helpers\EthiopianDateHelper::toEthiopian($trip->end_at ?? $trip->end_time) : 'No Estimate' }}</div>
            </div>
        </div>
    </td>

    <!-- Mission Duration -->
    <td class="text-center">
        @if($trip->trip_start_time)
            <div class="timer-display trip-timer">00:00:00</div>
            <div class="mt-1 small font-weight-bold text-muted" style="font-size: 10px;">{{ __('message.day') }} {{ \Carbon\Carbon::parse($trip->trip_start_time)->diffInDays(now()) + 1 }}</div>
        @else
            <span class="badge badge-light px-3 py-2 text-muted" style="border-radius: 6px; font-weight: 700;">WAITING</span>
        @endif
    </td>

    <!-- Operational Status -->
    <td class="text-center">
        @if($trip->trip_status == 'started')
            <span class="status-badge status-live">
                <span class="live-dot"></span> IN TRANSIT
            </span>
        @elseif($trip->trip_status == 'finished')
            <span class="status-badge status-completed">
                <i class="fas fa-check-double"></i> ARRIVED
            </span>
        @else
            <span class="status-badge status-assigned">
                <i class="fas fa-hourglass-start"></i> PREVIEWING
            </span>
        @endif
    </td>
</tr>
@empty
<tr>
    <td colspan="6" class="text-center py-5">
        <i class="fas fa-radar text-muted mb-3 d-block" style="font-size: 40px; opacity: 0.2;"></i>
        <h6 class="text-muted font-weight-bold">No Missions Currently Tracked</h6>
        <p class="text-muted small">All vehicles are currently stationed or offline</p>
    </td>
</tr>
@endforelse
