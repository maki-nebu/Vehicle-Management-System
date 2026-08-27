@extends('layouts.driver')

@section('title', __('message.request_fuel'))

@section('content')
<div class="block-header">
    <div class="row">
        <div class="col-lg-7 col-md-6 col-sm-12">
            <h2>{{ __('message.request_fuel') }}</h2>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('driver.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                <li class="breadcrumb-item active">{{ __('message.request_fuel') }}</li>
            </ul>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row clearfix">
        <div class="col-lg-8 col-md-12">
            <div class="card">
                <div class="header">
                    <h2><strong>New</strong> Fuel Request</h2>
                </div>
                <div class="body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form id="fuelRequestForm" action="{{ route('driver.fuel.store') }}" method="POST">
                        @csrf
                        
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
                                            {{ (isset($assignedCar) && $assignedCar && $assignedCar->id == $car->id) ? 'selected' : '' }}
                                            {{ request('car_id') == $car->id ? 'selected' : '' }}>
                                        {{ $car->name }} ({{ $car->plate_number }})
                                    </option>
                                @endforeach
                            </select>
                            @error('car_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Car Info Display -->
                        <div id="car-info-display" class="car-info-box" style="{{ isset($assignedCar) && $assignedCar ? '' : 'display: none;' }}">
                            <div class="car-icon">
                                <i class="zmdi zmdi-car"></i>
                            </div>
                            <div class="car-details">
                                <h5 id="selected-car-name">{{ isset($assignedCar) && $assignedCar ? $assignedCar->name : 'Car Name' }}</h5>
                                <p id="selected-car-plate">{{ isset($assignedCar) && $assignedCar ? $assignedCar->plate_number : 'Plate Number' }}</p>
                            </div>
                        </div>

                        <!-- Car Name (Read-only) -->
                        <div class="form-group">
                            <label for="car_name">{{ __('message.car_name') ?? 'Car Name' }}</label>
                            <input type="text" id="car_name" class="form-control" readonly placeholder="Select a vehicle first" value="{{ isset($assignedCar) && $assignedCar ? $assignedCar->name : '' }}">
                        </div>

                        <!-- Car Code (Read-only) -->
                        <div class="form-group">
                            <label for="car_code">{{ __('message.car_code') ?? 'Car Code' }}</label>
                            <input type="text" id="car_code" class="form-control" readonly placeholder="Select a vehicle first" value="{{ isset($assignedCar) && $assignedCar ? $assignedCar->plate_code : '' }}">
                        </div>

                        <!-- Plate Number (Read-only) -->
                        <div class="form-group">
                            <label for="plate_number">{{ __('message.plate_number') ?? 'Plate Number' }}</label>
                            <input type="text" id="plate_number" class="form-control" readonly placeholder="Select a vehicle first" value="{{ isset($assignedCar) && $assignedCar ? $assignedCar->plate_number : '' }}">
                        </div>

                        <!-- Current Gauge (Fuel Level) -->
                        <div class="form-group">
                            <label for="current_fuel_level">{{ __('message.current_fuel_level') ?? 'Current Gauge' }} <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="current_fuel_level" id="current_fuel_level" 
                                       class="form-control" step="0.1" min="0" max="100" 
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
                                <input type="text" id="current_mileage_display" class="form-control" readonly placeholder="Select a vehicle first" value="{{ isset($assignedCar) && $assignedCar && $assignedCar->mileage ? number_format($assignedCar->mileage, 0) : '' }}">
                                <span class="input-group-text">km</span>
                            </div>
                            <input type="hidden" name="current_mileage" id="current_mileage" value="{{ isset($assignedCar) && $assignedCar ? $assignedCar->mileage : '' }}">
                        </div>

                        <!-- Liters Requested -->
                        <div class="form-group">
                            <label for="liters_requested">{{ __('message.liters') ?? 'No Liter' }} <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="liters_requested" id="liters_requested" 
                                       class="form-control" step="0.1" min="1" max="200" 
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
                                <input type="text" id="total_price_display" class="form-control" readonly placeholder="0.00">
                                <span class="input-group-text">ETB</span>
                            </div>
                            <input type="hidden" name="total_price" id="total_price">
                        </div>

                        <!-- Reason -->
                        <div class="form-group">
                            <label for="reason">{{ __('message.reason') }} <span class="text-muted">({{ __('message.optional') ?? 'Optional' }})</span></label>
                            <textarea name="reason" id="reason" class="form-control" rows="4" 
                                      placeholder="{{ __('message.reason') }}"></textarea>
                            @error('reason')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group text-right">
                            <a href="{{ route('driver.dashboard') }}" class="btn btn-secondary">
                                <i class="zmdi zmdi-arrow-left"></i> {{ __('message.cancel') }}
                            </a>
                            <button type="button" onclick="handleFuelRequest()" class="btn btn-success">
                                <i class="zmdi zmdi-gas-station"></i> {{ __('message.submit') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- SweetAlert2 Script -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
        function handleFuelRequest() {
            const form = document.getElementById('fuelRequestForm');
            const url = form.action;
            const formData = new FormData(form);
            const data = Object.fromEntries(formData.entries());

            // Ensure select2 value is captured if present
            if (!data.car_id && window.jQuery) {
                 data.car_id = window.jQuery('#car_id').val();
            }

            // Client-Side Validation with Specific Feedback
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
                title: 'Submit Fuel Request?',
                text: "Are you sure you want to submit this request?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Submit!'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Processing...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify(data)
                    })
                    .then(async response => {
                        const isJson = response.headers.get('content-type')?.includes('application/json');
                        const resData = isJson ? await response.json() : null;
                        
                        if (!response.ok) {
                            // Extract validation errors if available
                            let errorMessage = (resData && resData.message) || response.statusText;
                            if (resData && resData.errors) {
                                errorMessage = Object.values(resData.errors).flat().join('\n');
                            }
                            throw new Error(errorMessage);
                        }
                        return resData;
                    })
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: data.message,
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.href = "{{ route('driver.fuel.index') }}";
                            });
                        } else {
                            Swal.fire('Error', data.message || 'Unknown error occurred.', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire('Error', error.message, 'error');
                    });
                }
            });
        }
        </script>

        <!-- Instructions -->
        <div class="col-lg-4 col-md-12">
            <div class="card info-card">
                <div class="header">
                    <h2><strong>{{ __('message.instructions') ?? 'Instructions' }}</strong></h2>
                </div>
                <div class="body">
                    <div class="instruction-item">
                        <div class="instruction-icon">
                            <i class="zmdi zmdi-assignment"></i>
                        </div>
                        <div class="instruction-text">
                            <h6>{{ __('message.step') ?? 'Step' }} 1</h6>
                            <p>{{ __('message.select_vehicle_instruction') ?? 'Select the vehicle you need fuel for' }}</p>
                        </div>
                    </div>
                    <div class="instruction-item">
                        <div class="instruction-icon">
                            <i class="zmdi zmdi-gas-station"></i>
                        </div>
                        <div class="instruction-text">
                            <h6>Step 2</h6>
                            <p>Enter the amount of fuel needed in liters</p>
                        </div>
                    </div>
                    <div class="instruction-item">
                        <div class="instruction-icon">
                            <i class="zmdi zmdi-comment-text"></i>
                        </div>
                        <div class="instruction-text">
                            <h6>Step 3</h6>
                            <p>Provide a clear reason for your request</p>
                        </div>
                    </div>
                    <div class="instruction-item">
                        <div class="instruction-icon">
                            <i class="zmdi zmdi-time"></i>
                        </div>
                        <div class="instruction-text">
                            <h6>Step 4</h6>
                            <p>Wait for the Fuel Manager to approve your request</p>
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

/* Removed .form-control override */
.form-control:focus {
    border-color: #48bb78;
    box-shadow: 0 0 0 3px rgba(72, 187, 120, 0.1);
}

.btn {
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-success {
    background: linear-gradient(135deg, #48bb78, #38a169);
    border: none;
}

.btn-success:hover {
    background: linear-gradient(135deg, #38a169, #2f855a);
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(72, 187, 120, 0.3);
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
    background: linear-gradient(135deg, #48bb78, #38a169);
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
    var tripSelect = document.getElementById('car_id');
    if (tripSelect.value) {
        tripSelect.dispatchEvent(new Event('change'));
    }
});
</script>
@endsection
