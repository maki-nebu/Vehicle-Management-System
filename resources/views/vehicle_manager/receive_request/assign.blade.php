@extends('layouts.vehicle_manager')

@section('title', 'Verify & Assign Request')

@section('content')

    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Process Assignment</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.dashboard') }}"><i class="zmdi zmdi-home"></i> Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.requests.employee') }}">Requests</a></li>
                    <li class="breadcrumb-item active">Verification</li>
                </ul>
                <button class="btn btn-primary btn-icon mobile_menu" type="button"><i class="zmdi zmdi-sort-amount-desc"></i></button>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12 text-right">
                <a href="{{ $cancelRoute ?? route('vehicle_manager.requests.employee') }}" class="btn btn-default btn-round btn-simple">
                     BACK
                </a>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row clearfix">
            <!-- Request Details -->
            <div class="col-lg-4 col-md-12">
                <div class="card profile-header">
                    <div class="body text-center">
                        <div class="profile-image"> 
                            @if($request->departmentHead)
                                @if($request->departmentHead->profile_photo)
                                    <img src="{{ asset('storage/' . $request->departmentHead->profile_photo) }}" class="rounded-circle" alt="profile-image" style="width: 120px; height: 120px; object-fit: cover;">
                                @else
                                    <img src="{{ asset('assets/images/user.png') }}" class="rounded-circle" alt="profile-image" style="width: 120px;">
                                @endif
                                <div>
                                    <h4 class="m-b-0"><strong>{{ $request->departmentHead->name }}</strong></h4>
                                    <span class="job_post">{{ $request->departmentHead->department ?? 'Department Head' }}</span>
                                    <p class="m-t-10">{{ $request->departmentHead->company_name ?? '' }}</p>
                                </div>
                            @elseif($request->employee)
                                <img src="{{ asset('assets/images/user.png') }}" class="rounded-circle" alt="profile-image" style="width: 120px;">
                                <div>
                                    <h4 class="m-b-0"><strong>{{ $request->employee->name }}</strong></h4>
                                    <span class="job_post">Employee</span>
                                    <p class="m-t-10">{{ $request->employee->email ?? '' }}</p>
                                </div>
                            @else
                                <img src="{{ asset('assets/images/user.png') }}" class="rounded-circle" alt="profile-image" style="width: 120px;">
                                <div>
                                    <h4 class="m-b-0"><strong>Unknown</strong></h4>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="header">
                        <h2>
                            <div class="header-icon"><i class="zmdi zmdi-assignment"></i></div>
                            <div>
                                <strong>Request</strong> Data
                                <small>Mission parameters and passenger count</small>
                            </div>
                        </h2>
                    </div>
                    <div class="body">
                        <small class="text-muted">Purpose</small>
                        <p>{{ $request->purpose }}</p>
                        <hr>
                        <small class="text-muted">Destination</small>
                        <p>{{ $request->destination }}</p>
                        <hr>
                        <small class="text-muted">Date & Time</small>
                        <p>{{ $request->start_at ? \App\Helpers\EthiopianDateHelper::toEthiopian($request->start_at) : 
                             ($request->start_date . ' at ' . \App\Helpers\EthiopianDateHelper::toEthiopianTime($request->start_time)) }}</p>
                        <hr>
                        <small class="text-muted">Passengers</small>
                        <p>{{ $request->passengers }}</p>
                    </div>
                </div>
            </div>

            <!-- Assignment Form -->
            <div class="col-lg-8 col-md-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            <div class="header-icon"><i class="zmdi zmdi-key"></i></div>
                            <div>
                                <strong>Dispatch</strong> Resources
                                <small>Select compatible vehicle and driver for this mission</small>
                            </div>
                        </h2>
                    </div>
                    <div class="body">
                        <form action="{{ $formAction }}" method="POST">
                            @csrf
                            
                            <div class="row clearfix">
                                <!-- Driver First -->
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label>Select Driver</label>
                                        <select class="form-control" name="driver_id" id="driver_select" required>
                                            <option value="">-- Select Driver --</option>
                                            @foreach($drivers as $driver)
                                                <option value="{{ $driver->id }}" 
                                                    data-stage="{{ $driver->license_stage }}" 
                                                    data-category="{{ $driver->license_category }}"
                                                    data-car="{{ $driver->assigned_car_id ?? '' }}">
                                                    {{ $driver->name }} - [Stage {{ $driver->license_stage }} {{ ucfirst($driver->license_category) }}] {{ !empty($driver->assigned_car_id) ? '[Has Car]' : '' }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div id="driver_compatibility_msg" class="text-danger mt-1" style="display: none; font-weight: bold;"></div>
                                    </div>
                                </div>

                                <!-- Car Second -->
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label>Select Car</label>
                                        <select class="form-control" name="car_id" id="car_select" required>
                                            <option value="">-- Select Car --</option>
                                            @foreach($cars as $car)
                                                <option value="{{ $car->id }}" 
                                                    data-stage="{{ $car->required_stage }}" 
                                                    data-category="{{ $car->required_category }}"
                                                    data-driver="{{ $car->driver->id ?? '' }}">
                                                    {{ $car->name }} ({{ $car->plate_country ? $car->plate_country . ' ' . $car->plate_code . ' ' : '' }}{{ $car->plate_number }}) 
                                                    - [Stage {{ $car->required_stage }} {{ ucfirst($car->required_category) }}] {{ !empty($car->driver) ? '[Has Driver]' : '' }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label>Notes (Optional)</label>
                                        <textarea class="form-control" name="notes" rows="3" placeholder="Add any instructions for the driver..."></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="row clearfix">
                                <div class="col-sm-12 mt-4">
                                    <button type="submit" class="btn btn-primary btn-round btn-lg">COMPLETE ASSIGNMENT</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@section('javascript')
<script>
$(document).ready(function() {
    let isAutoSelecting = false;

    // Trigger compatibilty check initially
    checkDriverCompatibility();

    $('#car_select').on('change', function() {
        if (isAutoSelecting) return;
        isAutoSelecting = true;

        const carId = $(this).val();
        const carOption = $(this).find(':selected');
        
        // Auto-select Driver if linked
        const linkedDriverId = carOption.data('driver');
        if (linkedDriverId) {
            // Check if that driver is present in the list
            if ($('#driver_select option[value="' + linkedDriverId + '"]').length > 0) {
                 $('#driver_select').val(linkedDriverId);
            }
        }
        
        checkDriverCompatibility();
        
        if ($.fn.selectpicker) $('#driver_select').selectpicker('refresh');
        
        isAutoSelecting = false;
    });

    $('#driver_select').on('change', function() {
        if (isAutoSelecting) return;
         isAutoSelecting = true;

        const driverOption = $(this).find(':selected');
        const linkedCarId = driverOption.data('car');

        if (linkedCarId) {
             if ($('#car_select option[value="' + linkedCarId + '"]').length > 0) {
                 $('#car_select').val(linkedCarId);
                 // We changed car, so we must re-run compatibility to ensure UI is consistent
                 // (though assume linked car is compatible, but good to verify visual feedback)
                 checkDriverCompatibility(); 
             }
        }
        
         isAutoSelecting = false;
    });

    function checkDriverCompatibility() {
        const carSelect = $('#car_select');
        if (!carSelect.val()) {
             // Reset
             $('#driver_select option').show().prop('disabled', false);
             $('#driver_compatibility_msg').hide();
             return;
        }

        const carOption = carSelect.find(':selected');
        const reqStage = parseInt(carOption.data('stage')) || 0;
        const reqCategory = carOption.data('category') || '';
        
        let compatibleFound = false;
        
        $('#driver_select option').each(function() {
            const driverId = $(this).val();
            if (!driverId) return; // Skip placeholder

            const driverStage = parseInt($(this).data('stage')) || 0;
            const driverCategory = $(this).data('category') || '';

            let compatible = true;

            // 1. Stage Rule
            if (driverStage < reqStage) compatible = false;

            // 2. Category Rule
            if (reqCategory === 'cargo' && driverCategory !== 'cargo') compatible = false;

            if (compatible) {
                $(this).show().prop('disabled', false);
                compatibleFound = true;
            } else {
                // If this incompatible driver is currently selected, deselect it?
                // Only deselect if it was NOT auto-selected. 
                // But generally we shouldn't allow incompatible selection.
                // However, linked drivers SHOULD likely be compatible. 
                // If a linked driver is technically incompatible by rules but assigned in DB, we might want to allow it (edge case).
                // For now, enforce rules strictly.
                $(this).hide().prop('disabled', true);
            }
        });

        // If current selection became disabled/hidden, warn or reset
        const currentDriver = $('#driver_select option:selected');
        if (currentDriver.val() && currentDriver.is(':disabled')) {
            // It's invalid
             $('#driver_select').val('');
        }

        if (!compatibleFound) {
            $('#driver_compatibility_msg').text('No compatible drivers available for this vehicle.').show();
        } else {
            $('#driver_compatibility_msg').hide();
        }
    }
});
</script>
@endsection
@endsection
