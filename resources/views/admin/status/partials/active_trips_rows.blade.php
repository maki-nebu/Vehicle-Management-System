@forelse($activeTrips as $trip)
@php
    $type = $trip instanceof \App\Models\VehicleRequest ? 'vehicle' : 'employee';
    $carName = $trip->vehicle ? ($trip->vehicle->plate_number . ' - ' . $trip->vehicle->name) : __('message.unknown_vehicle');
@endphp
<tr class="active-trip-row" 
    data-id="{{ $trip->id }}"
    data-type="{{ $type }}"
    data-car-name="{{ $carName }}"
    data-start-time="{{ $trip->trip_start_time }}" 
    data-expected-end="{{ $trip->end_at ?? $trip->end_time }}"
    data-initial-fuel="{{ $trip->initial_fuel }}">
    
    <!-- Driver -->
    <td class="align-middle">
        @if($trip->driver)
            <div class="d-flex align-items-center">
                <span class="avatar-initial rounded-circle bg-light text-primary mr-2" style="width:30px;height:30px;display:flex;align-items:center;justify-content:center;font-weight:bold;font-size:12px;">
                    {{ substr($trip->driver->name, 0, 1) }}
                </span>
                <span class="font-weight-bold">{{ $trip->driver->name }}</span>
            </div>
        @else
            <span class="text-muted font-italic">{{ __('message.not_assigned') }}</span>
        @endif
    </td>

    <!-- Vehicle -->
    <td class="align-middle">
        @if($trip->vehicle)
            <div>
                <strong class="d-block text-dark">{{ $trip->vehicle->plate_number }}</strong>
                <small class="text-muted">{{ $trip->vehicle->name }} ({{ $trip->vehicle->type }})</small>
            </div>
        @else
            <span class="text-muted">-</span>
        @endif
    </td>

    <!-- Requester -->
    <td class="align-middle">
        <span class="font-weight-bold">{{ $trip->departmentHead->name ?? $trip->employee->name ?? 'N/A' }}</span>
    </td>

    <!-- Route -->
    <td class="align-middle">
        <div class="d-flex align-items-center">
            <span class=" badge-info badge-modern">{{ $trip->start_location }}</span>
            <i class="zmdi zmdi-arrow-right text-muted mx-2"></i>
            <span class="badge-warning badge-modern text-dark">{{ $trip->end_location }}</span>
        </div>
    </td>

    <!-- Passengers -->
    <td class="text-center align-middle">
        @if($trip->passengers > 0)
            <span class=" badge-default">{{ $trip->passengers }}</span>
        @else
            <span class="text-muted">-</span>
        @endif
    </td>

    <!-- Started (with Day Count) -->
    <td class="align-middle">
        @if($trip->trip_start_time)
            <div class="d-flex flex-column">
                <span class="font-weight-bold">{{ \App\Helpers\EthiopianDateHelper::toEthiopian($trip->trip_start_time) }}</span>
                <span class="badge-primary mt-1" style="font-size: 10px;">
                    {{ __('message.day') }} {{ \Carbon\Carbon::parse($trip->trip_start_time)->diffInDays(now()) + 1 }}
                </span>
            </div>
        @else
            <span class="text-muted small">{{ __('message.not_started') }}</span>
        @endif
    </td>

    <!-- Est. End -->
    <td class="align-middle">
        @php
            $endTime = $trip->end_at ?? $trip->end_time;
        @endphp
        @if($endTime)
            <span class="font-weight-bold text-danger">{{ \App\Helpers\EthiopianDateHelper::toEthiopian($endTime) }}</span>
        @else
            <span class="text-muted">-</span>
        @endif
    </td>

    <!-- Timer (Time Remaining) -->
    <td class="align-middle">
        @if($trip->trip_start_time)
            <span class="trip-timer font-weight-bold text-dark" style="font-size: 16px; font-family: 'Courier New', monospace;">
                --:--:--
            </span>
        @else
            <span class="badge-secondary">{{ __('message.waiting') }}</span>
        @endif
    </td>

    <!-- Fuel Level at Start -->
    <td class="align-middle">
        @if($trip->initial_fuel)
            <span class="font-weight-bold text-dark"><i class="fas fa-gas-station text-warning mr-1"></i> {{ $trip->initial_fuel }} L</span>
        @else
            <span class="text-muted small">Not Recorded</span>
        @endif
    </td>

    <!-- Status -->
    <td class="text-center align-middle">
        @if($trip->trip_status == 'started')
            <span class="badge badge-pill font-weight-bold px-3 py-1 overdue-pulse" style="background-color: #dcfce7; color: #16a34a; font-size: 11px;">
                <i class="fas fa-play-circle mr-1"></i> {{ strtoupper(__('message.in_progress')) }}
            </span>
        @elseif($trip->trip_status == 'finished')
            <span class="badge badge-pill font-weight-bold px-3 py-1" style="background-color: #e0f2fe; color: #0ea5e9; font-size: 11px;">
                <i class="fas fa-check-double mr-1"></i> {{ strtoupper(__('message.completed')) }}
            </span>
        @else
            <span class="badge badge-pill font-weight-bold px-3 py-1" style="background-color: #fef3c7; color: #f59e0b; font-size: 11px;">
                <i class="fas fa-clock mr-1"></i> {{ strtoupper(__('message.assigned')) }}
            </span>
        @endif
    </td>
</tr>
@empty
<tr>
    <td colspan="10" class="text-center text-muted p-5">
        <h5 class="text-muted">{{ __('message.no_active_trips') }}</h5>
    </td>
</tr>
@endforelse
