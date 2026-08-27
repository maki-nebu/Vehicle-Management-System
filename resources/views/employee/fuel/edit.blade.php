@extends('layouts.employee')

@section('title', __('message.edit_fuel_request') ?? 'Edit Fuel Request')

@section('content')
<div class="block-header">
    <div class="row">
        <div class="col-lg-7 col-md-6 col-sm-12">
            <h2>{{ __('message.edit_fuel_request') ?? 'Edit Fuel Request' }}</h2>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('employee.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('employee.fuel.index') }}">{{ __('message.fuel_requests') }}</a></li>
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
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form action="{{ route('employee.fuel.update', $request->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <!-- Select Vehicle -->
                        <div class="form-group">
                            <label for="car_id">{{ __('message.select_vehicle') }} <span class="text-danger">*</span></label>
                            <select name="car_id" id="car_id" class="form-control select2" required>
                                <option value="">{{ __('message.select_vehicle') }}</option>
                                @foreach($cars as $car)
                                    <option value="{{ $car->id }}" 
                                            data-car="{{ $car->name }}"
                                            data-plate="{{ $car->plate_number }}"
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
                        <div id="car-info-display" class="car-info-box">
                            <div class="car-icon">
                                <i class="zmdi zmdi-car"></i>
                            </div>
                            <div class="car-details">
                                <h5 id="selected-car-name">{{ $request->car->name ?? 'Car Name' }}</h5>
                                <p id="selected-car-plate">{{ $request->car->plate_number ?? 'Plate Number' }}</p>
                            </div>
                        </div>

                        <!-- Liters Requested -->
                        <div class="form-group">
                            <label for="liters_requested">{{ __('message.liters') }} <span class="text-danger">*</span></label>
                            <input type="number" name="liters_requested" id="liters_requested" 
                                   class="form-control" step="0.1" min="1" max="500" 
                                   value="{{ old('liters_requested', $request->liters_requested) }}" 
                                   placeholder="{{ __('message.liters') }}" required>
                            @error('liters_requested')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Reason -->
                        <div class="form-group">
                            <label for="reason">{{ __('message.reason') }} <span class="text-danger">*</span></label>
                            <textarea name="reason" id="reason" class="form-control" rows="4" 
                                      placeholder="{{ __('message.reason') }}" required>{{ old('reason', $request->reason) }}</textarea>
                            @error('reason')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Current Fuel Level -->
                        <div class="form-group">
                            <label for="current_fuel_level">{{ __('message.current_fuel_level') ?? 'Current Fuel Level' }} (%)</label>
                            <div class="input-group">
                                <input type="number" name="current_fuel_level" id="current_fuel_level" 
                                       class="form-control" step="0.1" min="0" max="100" 
                                       value="{{ old('current_fuel_level', $request->current_fuel_level) }}" 
                                       placeholder="Estimated remaining fuel percentage">
                            </div>
                        </div>

                        <div class="form-group text-right">
                            <a href="{{ route('employee.fuel.index') }}" class="btn btn-secondary">
                                <i class="zmdi zmdi-arrow-left"></i> {{ __('message.cancel') }}
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="zmdi zmdi-check"></i> {{ __('message.update') }}
                            </button>
                        </div>
                    </form>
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
