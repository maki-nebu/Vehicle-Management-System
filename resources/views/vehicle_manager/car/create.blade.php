@extends('layouts.vehicle_manager')

@section('title', 'Add Car')

@section('css')
<!-- Centralized styles from admin_custom.css applied -->
@endsection

@section('content')

    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Add Car</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.dashboard') }}"><i class="zmdi zmdi-home"></i> Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.cars.index') }}">Cars</a></li>
                    <li class="breadcrumb-item active">Add</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        @include('layouts.msg')
        <div class="row clearfix">
            <div class="col-lg-12 col-md-12 col-sm-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            <div class="header-icon">
                                <i class="zmdi zmdi-car"></i>
                            </div>
                            <div>
                                <strong>Add New</strong> Car
                                <small>Enter the vehicle details and specifications below</small>
                            </div>
                        </h2>
                    </div>
                    <div class="body">
                        <form id="car_form" action="{{ route('vehicle_manager.cars.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <h5 class="section-title">Basic Information</h5>
                            <div class="row clearfix">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Vehicle Name/Model <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required placeholder="e.g. Toyota Hilux">
                                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Vehicle Type <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('type') is-invalid @enderror" name="type" value="{{ old('type') }}" required placeholder="e.g. Pickup, Sedan, Truck">
                                        @error('type') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>
                            </div>

                            <h5 class="section-title">Plate & Registration</h5>
                            <div class="row clearfix">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Plate Country</label>
                                        <input type="text" class="form-control" name="plate_country" value="{{ old('plate_country', 'ET') }}" placeholder="e.g. ET">

                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Plate Code</label>
                                        <input type="text" class="form-control" name="plate_code" value="{{ old('plate_code', '4') }}" placeholder="e.g. 2">

                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Plate Number <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('plate_number') is-invalid @enderror" name="plate_number" value="{{ old('plate_number') }}" required placeholder="e.g. A12345">
                                        @error('plate_number') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>
                            </div>

                            <h5 class="section-title">Driving Compatibility Requirements</h5>
                            <div class="row clearfix">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Required Driving Category <span class="text-danger">*</span></label>
                                        <select name="required_category" class="form-control" required>
                                            <option value="public" {{ old('required_category') == 'public' ? 'selected' : '' }}>Public Use</option>
                                            <option value="cargo" {{ old('required_category') == 'cargo' ? 'selected' : '' }}>Cargo Use</option>
                                            <option value="automatic" {{ old('required_category') == 'automatic' ? 'selected' : '' }}>Automatic</option>
                                            <option value="motorcycle" {{ old('required_category') == 'motorcycle' ? 'selected' : '' }}>Motorcycle</option>


                                        </select>
                                        @error('required_category') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Required Driving Stage <span class="text-danger">*</span></label>
                                        <select name="required_stage" class="form-control" required>
                                            <option value="1" {{ old('required_stage') == 1 ? 'selected' : '' }}>Stage 1</option>
                                            <option value="2" {{ old('required_stage') == 2 ? 'selected' : '' }}>Stage 2</option>
                                            <option value="3" {{ old('required_stage') == 3 ? 'selected' : '' }}>Stage 3</option>
                                        </select>
                                        @error('required_stage') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>
                            </div>

                            <h5 class="section-title">Technical Specifications</h5>
                            <div class="row clearfix">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Passenger Capacity <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control @error('capacity') is-invalid @enderror" name="capacity" value="{{ old('capacity', 4) }}" required>
                                        @error('capacity') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Fuel Capacity (L) <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control @error('fuel_capacity') is-invalid @enderror" name="fuel_capacity" value="{{ old('fuel_capacity') }}" required>
                                        @error('fuel_capacity') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Fuel Consumption (km/L) <span class="text-danger">*</span></label>
                                        <input type="number" step="0.1" class="form-control @error('fuel_consumption') is-invalid @enderror" name="fuel_consumption" value="{{ old('fuel_consumption') }}" required>
                                        @error('fuel_consumption') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row clearfix">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Mileage (km)</label>
                                        <input type="number" class="form-control @error('mileage') is-invalid @enderror" name="mileage" value="{{ old('mileage') }}" placeholder="Enter Current Mileage">
                                        @error('mileage') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Fuel Type <span class="text-danger">*</span></label>
                                        <select name="fuel_type" id="fuel_type" class="form-control @error('fuel_type') is-invalid @enderror" required>
                                            <option value="">-- Select Fuel Type --</option>
                                            <option value="Petrol" {{ old('fuel_type') == 'Petrol' ? 'selected' : '' }}>Petrol (Most personal cars)</option>
                                            <option value="Diesel" {{ old('fuel_type') == 'Diesel' ? 'selected' : '' }}>Diesel (Heavy & long-distance vehicles)</option>
                                            <option value="Electric" {{ old('fuel_type') == 'Electric' ? 'selected' : '' }}>Electric (Modern eco-friendly cars)</option>
                                            <option value="Hybrid" {{ old('fuel_type') == 'Hybrid' ? 'selected' : '' }}>Hybrid (Fuel-saving cars)</option>
                                            <option value="CNG" {{ old('fuel_type') == 'CNG' ? 'selected' : '' }}>CNG (Clean gas vehicles)</option>
                                            <option value="LPG" {{ old('fuel_type') == 'LPG' ? 'selected' : '' }}>LPG (Alternative gas vehicles)</option>
                                        </select>
                                        @error('fuel_type') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>
                            </div>

                            <h5 class="section-title">System Status</h5>
                            <div class="row clearfix">
                                <div class="col-md-12">
                                    <div class="form-group text-center p-3 mb-0" style="border: 1px solid #e0e0e0; border-radius: 10px; background: #f9f9f9;">
                                        <label class="d-block mb-3 font-weight-bold">Current Availability Status</label>
                                        <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                            <label class="btn btn-outline-success active flex-grow-1 py-2" style="border-radius: 8px 0 0 8px;">
                                                <input type="radio" name="is_available" id="available_yes" value="1" checked> 
                                                <i class="fas fa-check-circle mr-1"></i> Available
                                            </label>
                                            <label class="btn btn-outline-danger flex-grow-1 py-2" style="border-radius: 0 8px 8px 0;">
                                                <input type="radio" name="is_available" id="available_no" value="0"> 
                                                <i class="fas fa-times-circle mr-1"></i> Not Available
                                            </label>
                                        </div>
                                        <small class="text-muted d-block mt-2">Can this car be assigned to new trips?</small>
                                    </div>
                                </div>
                            </div>

                            <h5 class="section-title">Assignment</h5>
                            <div class="row clearfix">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Assign Driver <span class="text-danger">*</span></label>
                                        <select name="assigned_driver_id" class="form-control" required style="border: 1px solid #1a1a2e;">
                                            <option value="">-- Select Driver --</option>
                                            @if(isset($drivers))
                                                @foreach($drivers as $driver)
                                                    <option value="{{ $driver->id }}" {{ old('assigned_driver_id') == $driver->id ? 'selected' : '' }}>
                                                        {{ $driver->name }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                        @error('assigned_driver_id') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>
                            </div>


                            <div class="row clearfix">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Car Image</label>
                                        <input type="file" class="form-control @error('image') is-invalid @enderror" name="image" accept="image/*">
                                        @error('image') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row clearfix">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Notes</label>
                                        <textarea class="form-control" name="notes" rows="4" placeholder="Additional notes...">{{ old('notes') }}</textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <hr style="margin: 30px 0;">

                            <button type="submit" class="btn btn-primary btn-round">SAVE CAR</button>
                            <a href="{{ route('vehicle_manager.cars.index') }}" class="btn btn-default btn-round btn-simple">CANCEL</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('javascript')
<script>
    $(document).ready(function() {
        // DISABLE Bootstrap Select plugin on all selects with form-control class
        function disableBootstrapSelect() {
            $('select.form-control').each(function() {
                if ($(this).data('selectpicker')) {
                    $(this).selectpicker('destroy');
                }
                // Remove Bootstrap Select classes
                $(this).removeClass('selectpicker');
                $(this).css('display', 'block'); // Ensure native select is shown
            });
        }
        
        // Run on page load
        disableBootstrapSelect();
        
        // Run after a short delay to catch any late initializations
        setTimeout(disableBootstrapSelect, 100);

        // Auto-mapping Fuel Type and Vehicle Type based on Car Name
        $('input[name="name"]').on('input', function() {
            var name = $(this).val().toLowerCase();
            var fuelTypeSelect = $('#fuel_type');
            var vehicleTypeInput = $('input[name="type"]');
            
            // --- Fuel Type Mapping ---
            if (name.includes('cng')) {
                fuelTypeSelect.val('CNG');
            } else if (name.includes('lpg')) {
                fuelTypeSelect.val('LPG');
            } else if (name.includes('electric') || name.includes('tesla') || name.includes('ev') || name.includes('nissan leaf') || name.includes('kona electric') || name.includes('bmw i3')) {
                fuelTypeSelect.val('Electric');
            } else if (name.includes('hybrid') || name.includes('prius') || name.includes('rav4 hybrid') || name.includes('ioniq') || name.includes('insight')) {
                fuelTypeSelect.val('Hybrid');
            } else if (name.includes('hilux') || name.includes('land cruiser') || name.includes('ranger') || name.includes('d-max') || name.includes('nissan patrol') || name.includes('truck') || name.includes('bus') || name.includes('diesel')) {
                fuelTypeSelect.val('Diesel');
            } else if (name.includes('corolla') || name.includes('yaris') || name.includes('accent') || name.includes('civic') || name.includes('mazda 3') || name.includes('petrol')) {
                fuelTypeSelect.val('Petrol');
            } else if (name !== '') {
                fuelTypeSelect.val('Petrol');
            }

            // --- Vehicle Type Mapping ---
            if (name.includes('corolla') || name.includes('camry') || name.includes('elantra') || name.includes('accord') || name.includes('sunny') || name.includes('sedan')) {
                vehicleTypeInput.val('Sedan');
            } else if (name.includes('yaris') || name.includes('i10') || name.includes('i20') || name.includes('picanto') || name.includes('swift') || name.includes('hatchback')) {
                vehicleTypeInput.val('Hatchback');
            } else if (name.includes('land cruiser') || name.includes('rav4') || name.includes('tucson') || name.includes('patrol') || name.includes('everest') || name.includes('suv')) {
                vehicleTypeInput.val('SUV');
            } else if (name.includes('hilux') || name.includes('ranger') || name.includes('d-max') || name.includes('navara') || name.includes('l200') || name.includes('pickup')) {
                vehicleTypeInput.val('Pickup');
            } else if (name.includes('hiace') || name.includes('urvan') || name.includes('h1') || name.includes('starex') || name.includes('van')) {
                vehicleTypeInput.val('Van');
            } else if (name.includes('coaster') || name.includes('minibus')) {
                vehicleTypeInput.val('Minibus');
            } else if (name.includes('npr') || name.includes('ftr') || name.includes('hino') || name.includes('canter') || name.includes('truck')) {
                vehicleTypeInput.val('Truck');
            }
        });
    });
</script>
@endsection