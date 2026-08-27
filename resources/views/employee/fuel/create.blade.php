@extends('layouts.employee')

@section('title', __('message.request_fuel'))

@section('content')
<div class="block-header">
    <div class="row">
        <div class="col-lg-7 col-md-6 col-sm-12">
            <h2>{{ __('message.request_fuel') }}</h2>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('employee.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('employee.fuel.index') }}">{{ __('message.fuel_requests') }}</a></li>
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

                    <form id="fuelRequestForm" action="{{ route('employee.fuel.store') }}" method="POST">
                        @csrf
                        
                        <!-- Select Vehicle -->
                        <div class="form-group">
                            <label for="car_id">{{ __('message.select_vehicle') }} <span class="text-danger">*</span></label>
                            <select name="car_id" id="car_id" class="form-control select2" required>
                                <option value="">{{ __('message.select_vehicle') }}</option>
                                @foreach($cars as $car)
                                    <option value="{{ $car->id }}" 
                                            data-car="{{ $car->name }}"
                                            data-plate="{{ $car->plate_number }}">
                                        {{ $car->name }} ({{ $car->plate_number }})
                                    </option>
                                @endforeach
                            </select>
                            @error('car_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Car Info Display -->
                        <div id="car-info-display" class="car-info-box" style="display: none;">
                            <div class="car-icon">
                                <i class="zmdi zmdi-car"></i>
                            </div>
                            <div class="car-details">
                                <h5 id="selected-car-name">Car Name</h5>
                                <p id="selected-car-plate">Plate Number</p>
                            </div>
                        </div>

                        <!-- Liters Requested -->
                        <div class="form-group">
                            <label for="liters_requested">{{ __('message.liters') }} <span class="text-danger">*</span></label>
                            <input type="number" name="liters_requested" id="liters_requested" 
                                   class="form-control" step="0.1" min="1" max="500" 
                                   placeholder="{{ __('message.liters') }}" required>
                            @error('liters_requested')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Reason -->
                        <div class="form-group">
                            <label for="reason">{{ __('message.reason') }} <span class="text-danger">*</span></label>
                            <textarea name="reason" id="reason" class="form-control" rows="4" 
                                      placeholder="{{ __('message.reason') }}" required></textarea>
                            @error('reason')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Current Fuel Level (optional) -->
                        <div class="form-group">
                            <label for="current_fuel_level">{{ __('message.current_fuel_level') ?? 'Current Fuel Level' }} (%)</label>
                            <div class="input-group">
                                <input type="number" name="current_fuel_level" id="current_fuel_level" 
                                       class="form-control" step="0.1" min="0" max="100" 
                                       placeholder="Estimated remaining fuel percentage">
                            </div>
                        </div>

                        <div class="form-group text-right">
                            <a href="{{ route('employee.fuel.index') }}" class="btn btn-secondary">
                                <i class="zmdi zmdi-arrow-left"></i> {{ __('message.cancel') }}
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="zmdi zmdi-gas-station"></i> {{ __('message.submit') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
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
                            <h6>Step 1</h6>
                            <p>Select the vehicle you need fuel for</p>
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
                </div>
            </div>
        </div>
    </div>
</div>

<style>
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
.car-icon i { color: #fff; font-size: 24px; }
.car-details h5 { margin: 0 0 5px 0; font-size: 16px; font-weight: 600; color: #2c5282; }
.car-details p { margin: 0; font-size: 14px; color: #4a5568; }
.instruction-item { display: flex; gap: 15px; padding: 15px 0; border-bottom: 1px dashed #e2e8f0; }
.instruction-icon { width: 40px; height: 40px; background: linear-gradient(135deg, #48bb78, #38a169); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.instruction-icon i { color: #fff; font-size: 18px; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('car_id').addEventListener('change', function() {
        var selectedOption = this.options[this.selectedIndex];
        var carInfoDisplay = document.getElementById('car-info-display');
        
        if (this.value) {
            var carName = selectedOption.getAttribute('data-car');
            var carPlate = selectedOption.getAttribute('data-plate');
            
            document.getElementById('selected-car-name').textContent = carName;
            document.getElementById('selected-car-plate').textContent = carPlate;
            carInfoDisplay.style.display = 'flex';
        } else {
            carInfoDisplay.style.display = 'none';
        }
    });

    // Trigger on page load if car_id is pre-selected
    var carSelect = document.getElementById('car_id');
    if (carSelect.value) {
        carSelect.dispatchEvent(new Event('change'));
    }
});
</script>
@endsection
