@extends('layouts.driver')

@section('title', __('message.edit_fuel_request') ?? 'Edit Fuel Request')

@section('content')
<div class="block-header">
    <div class="row">
        <div class="col-lg-7 col-md-6 col-sm-12">
            <h2>{{ __('message.edit_fuel_request') ?? 'Edit Fuel Request' }}</h2>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('driver.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('driver.fuel.index') }}">{{ __('message.fuel_requests') }}</a></li>
                <li class="breadcrumb-item active">{{ __('message.edit') }}</li>
            </ul>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row clearfix">
        <div class="col-lg-8 col-md-12">
            <div class="card">
                <div class="header">
                    <h2><strong>Edit</strong> Fuel Request #{{ $request->id }}</h2>
                </div>
                <div class="body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form id="fuelRequestForm" action="{{ route('driver.fuel.update', $request->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <!-- Select Vehicle -->
                        <div class="form-group">
                            <label for="car_id">{{ __('message.select_vehicle') }} <span class="text-danger">*</span></label>
                            <select name="car_id" id="car_id" class="form-control show-tick ms select2" data-placeholder="{{ __('message.select_vehicle') }}" required>
                                <option value="">{{ __('message.select_vehicle') }}</option>
                                @foreach($cars as $car)
                                    <option value="{{ $car->id }}" 
                                            data-car="{{ $car->name }}"
                                            data-code="{{ $car->plate_code }}"
                                            data-plate="{{ $car->plate_number }}"
                                            data-mileage="{{ $car->mileage ?? 0 }}"
                                            {{ $request->car_id == $car->id ? 'selected' : '' }}>
                                        {{ $car->name }} ({{ $car->plate_number }})
                                    </option>
                                @endforeach
                            </select>
                            @error('car_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Car Info Display -->
                        <div id="car-info-display" class="car-info-box" style="{{ $request->car ? '' : 'display: none;' }}">
                            <div class="car-icon">
                                <i class="zmdi zmdi-car"></i>
                            </div>
                            <div class="car-details">
                                <h5 id="selected-car-name">{{ $request->car->name ?? 'Car Name' }}</h5>
                                <p id="selected-car-plate">{{ $request->car->plate_number ?? 'Plate Number' }}</p>
                            </div>
                        </div>

                        <!-- Car Name (Read-only) -->
                        <div class="form-group">
                            <label for="car_name">{{ __('message.car_name') ?? 'Car Name' }}</label>
                            <input type="text" id="car_name" class="form-control" readonly value="{{ $request->car->name ?? '' }}">
                        </div>

                        <!-- Car Code (Read-only) -->
                        <div class="form-group">
                            <label for="car_code">{{ __('message.car_code') ?? 'Car Code' }}</label>
                            <input type="text" id="car_code" class="form-control" readonly value="{{ $request->car->plate_code ?? '' }}">
                        </div>

                        <!-- Plate Number (Read-only) -->
                        <div class="form-group">
                            <label for="plate_number">{{ __('message.plate_number') ?? 'Plate Number' }}</label>
                            <input type="text" id="plate_number" class="form-control" readonly value="{{ $request->car->plate_number ?? '' }}">
                        </div>

                        <!-- Current Gauge (Fuel Level) -->
                        <div class="form-group">
                            <label for="current_fuel_level">{{ __('message.current_fuel_level') ?? 'Current Gauge' }} <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="current_fuel_level" id="current_fuel_level" 
                                       class="form-control" step="0.1" min="0" max="100" 
                                       value="{{ old('current_fuel_level', $request->current_fuel_level) }}"
                                       placeholder="Current fuel gauge reading" required>
                                <span class="input-group-text">%</span>
                            </div>
                            @error('current_fuel_level')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Current Mileage (Read-only, from car) -->
                        <div class="form-group">
                            <label for="current_mileage_display">{{ __('message.current_mileage') ?? 'Current Mile' }}</label>
                            <div class="input-group">
                                <input type="text" id="current_mileage_display" class="form-control" readonly value="{{ $request->car->mileage ?? $request->current_mileage ?? '' }}">
                                <span class="input-group-text">km</span>
                            </div>
                            <input type="hidden" name="current_mileage" id="current_mileage" value="{{ old('current_mileage', $request->current_mileage ?? $request->car->mileage ?? 0) }}">
                        </div>

                        <!-- Liters Requested -->
                        <div class="form-group">
                            <label for="liters_requested">{{ __('message.liters') ?? 'No Liter' }} <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="liters_requested" id="liters_requested" 
                                       class="form-control" step="0.1" min="1" max="200" 
                                       value="{{ old('liters_requested', $request->liters_requested) }}"
                                       placeholder="{{ __('message.liters') }}" required>
                                <span class="input-group-text">L</span>
                            </div>
                            @error('liters_requested')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Price Per Liter -->
                        <div class="form-group">
                            <label for="price_per_liter">{{ __('message.price_per_liter') ?? '1 Liter Price' }} <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="price_per_liter" id="price_per_liter" 
                                       class="form-control" step="0.01" min="0" 
                                       value="{{ old('price_per_liter', $request->price_per_liter) }}"
                                       placeholder="Price per liter" required>
                                <span class="input-group-text">ETB</span>
                            </div>
                            @error('price_per_liter')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Total Price (Auto-calculated, Read-only) -->
                        <div class="form-group">
                            <label for="total_price_display">{{ __('message.total_price') ?? 'Total Price' }}</label>
                            <div class="input-group">
                                <input type="text" id="total_price_display" class="form-control" readonly value="{{ old('total_price', $request->total_price) }}">
                                <span class="input-group-text">ETB</span>
                            </div>
                            <input type="hidden" name="total_price" id="total_price" value="{{ old('total_price', $request->total_price) }}">
                        </div>

                        <!-- Reason -->
                        <div class="form-group">
                            <label for="reason">{{ __('message.reason') }} <span class="text-muted">({{ __('message.optional') ?? 'Optional' }})</span></label>
                            <textarea name="reason" id="reason" class="form-control" rows="4" 
                                       placeholder="{{ __('message.reason') }}">{{ old('reason', $request->reason) }}</textarea>
                            @error('reason')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group text-right">
                            <a href="{{ route('driver.fuel.index') }}" class="btn btn-secondary">
                                <i class="zmdi zmdi-arrow-left"></i> {{ __('message.cancel') }}
                            </a>
                            <button type="button" onclick="handleFuelRequestUpdate()" class="btn btn-warning">
                                <i class="zmdi zmdi-edit"></i> {{ __('message.update') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- SweetAlert2 Script -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
        function handleFuelRequestUpdate() {
            const form = document.getElementById('fuelRequestForm');
            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());

            // Ensure select2 value is captured if present
            if (!data.car_id && window.jQuery) {
                 data.car_id = window.jQuery('#car_id').val();
            }

            // Client-Side Validation
            let missingFields = [];
            if (!data.car_id) missingFields.push("Vehicle");
            if (!data.current_fuel_level) missingFields.push("Current Gauge");
            if (!data.liters_requested) missingFields.push("Liters");
            if (!data.price_per_liter) missingFields.push("Price Per Liter");
            // if (!data.reason) missingFields.push("Reason");

            if (missingFields.length > 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Missing Fields',
                    text: 'Please fill in the following required fields: ' + missingFields.join(', ') + '.',
                });
                return;
            }

            Swal.fire({
                title: 'Update Fuel Request?',
                text: "Are you sure you want to update this fuel request?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#f0ad4e',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Update!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Submit the form normally (non-AJAX) for Laravel validation
                    form.submit();
                }
            });
        }
        </script>

        <!-- Instructions -->
        <div class="col-lg-4 col-md-12">
            <div class="card info-card">
                <div class="header">
                    <h2><strong>{{ __('message.note') ?? 'Note' }}</strong></h2>
                </div>
                <div class="body">
                    <div class="alert alert-warning">
                        <i class="zmdi zmdi-alert-circle"></i>
                        <strong>{{ __('message.important') ?? 'Important' }}:</strong> 
                        {{ __('message.only_pending_edit') ?? 'You can only edit pending fuel requests. Once approved or rejected, changes cannot be made.' }}
                    </div>
                    <div class="instruction-item">
                        <div class="instruction-icon" style="background: linear-gradient(135deg, #f0ad4e, #ec971f);">
                            <i class="zmdi zmdi-info"></i>
                        </div>
                        <div class="instruction-text">
                            <h6>{{ __('message.current_status') ?? 'Current Status' }}</h6>
                            <p>
                                @if($request->status == 'pending')
                                    <span class="badge badge-warning">{{ __('message.pending') }}</span>
                                @elseif($request->status == 'approved')
                                    <span class="badge badge-success">{{ __('message.approved') }}</span>
                                @else
                                    <span class="badge badge-danger">{{ __('message.rejected') }}</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="instruction-item">
                        <div class="instruction-icon" style="background: linear-gradient(135deg, #5bc0de, #46b8da);">
                            <i class="zmdi zmdi-time"></i>
                        </div>
                        <div class="instruction-text">
                            <h6>{{ __('message.submitted_at') ?? 'Submitted' }}</h6>
                            <p>{{ $request->created_at->format('M d, Y h:i A') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
.block-header {
    padding: 20px;
}

.card {
    border-radius: 12px;
    border: none;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.card .header {
    padding: 20px;
    border-bottom: 1px solid #e2e8f0;
}

.card .header h2 {
    margin: 0;
    font-size: 18px;
    color: #2d3748;
}

.card .body {
    padding: 20px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 8px;
}

.form-control:focus {
    border-color: #f0ad4e;
    box-shadow: 0 0 0 3px rgba(240, 173, 78, 0.1);
}

.btn {
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-warning {
    background: linear-gradient(135deg, #f0ad4e, #ec971f);
    border: none;
    color: #fff;
}

.btn-warning:hover {
    background: linear-gradient(135deg, #ec971f, #d58512);
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(240, 173, 78, 0.3);
    color: #fff;
}

.btn-secondary {
    background: #718096;
    border: none;
}

.car-info-box {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px;
    background: linear-gradient(135deg, #ebf8ff, #bee3f8);
    border-radius: 12px;
    margin-bottom: 20px;
}

.car-icon {
    width: 50px;
    height: 50px;
    background: #2c5282;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.car-icon i {
    color: #fff;
    font-size: 24px;
}

.car-details h5 {
    margin: 0 0 5px 0;
    font-size: 16px;
    font-weight: 600;
    color: #2c5282;
}

.car-details p {
    margin: 0;
    font-size: 14px;
    color: #4a5568;
}

/* Info Card */
.info-card {
    background: linear-gradient(180deg, #f7fafc 0%, #edf2f7 100%);
}

.instruction-item {
    display: flex;
    gap: 15px;
    padding: 15px 0;
    border-bottom: 1px dashed #e2e8f0;
}

.instruction-item:last-child {
    border-bottom: none;
}

.instruction-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.instruction-icon i {
    color: #fff;
    font-size: 18px;
}

.instruction-text h6 {
    margin: 0 0 5px 0;
    font-size: 14px;
    font-weight: 600;
    color: #2d3748;
}

.instruction-text p {
    margin: 0;
    font-size: 13px;
    color: #718096;
}
</style>
@endsection

@section('scripts')
<script>
document.getElementById('car_id').addEventListener('change', function() {
    var selectedOption = this.options[this.selectedIndex];
    var carInfoDisplay = document.getElementById('car-info-display');
    
    if (this.value) {
        var carName = selectedOption.getAttribute('data-car');
        var carCode = selectedOption.getAttribute('data-code');
        var carPlate = selectedOption.getAttribute('data-plate');
        var carMileage = selectedOption.getAttribute('data-mileage');
        
        // Update info display box
        document.getElementById('selected-car-name').textContent = carName;
        document.getElementById('selected-car-plate').textContent = carPlate;
        carInfoDisplay.style.display = 'flex';
        
        // Update read-only fields
        document.getElementById('car_name').value = carName;
        document.getElementById('car_code').value = carCode || 'N/A';
        document.getElementById('plate_number').value = carPlate;
        document.getElementById('current_mileage_display').value = parseFloat(carMileage).toLocaleString();
        document.getElementById('current_mileage').value = carMileage;
    } else {
        carInfoDisplay.style.display = 'none';
        document.getElementById('car_name').value = '';
        document.getElementById('car_code').value = '';
        document.getElementById('plate_number').value = '';
        document.getElementById('current_mileage_display').value = '';
        document.getElementById('current_mileage').value = '';
    }
});

// Calculate total price when liters or price per liter changes
function calculateTotalPrice() {
    var liters = parseFloat(document.getElementById('liters_requested').value) || 0;
    var pricePerLiter = parseFloat(document.getElementById('price_per_liter').value) || 0;
    var totalPrice = liters * pricePerLiter;
    
    document.getElementById('total_price_display').value = totalPrice.toFixed(2);
    document.getElementById('total_price').value = totalPrice.toFixed(2);
}

document.getElementById('liters_requested').addEventListener('input', calculateTotalPrice);
document.getElementById('price_per_liter').addEventListener('input', calculateTotalPrice);

// Trigger on page load if car_id is pre-selected
window.addEventListener('load', function() {
    var carSelect = document.getElementById('car_id');
    if (carSelect.value) {
        carSelect.dispatchEvent(new Event('change'));
    }
    // Calculate total price on load if values exist
    calculateTotalPrice();
});
</script>
@endsection
