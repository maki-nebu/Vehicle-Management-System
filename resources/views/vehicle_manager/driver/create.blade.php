@extends('layouts.vehicle_manager')

@section('title', 'Add Driver')

@section('css')
<!-- Centralized styles from admin_custom.css applied -->
@endsection

@section('content')

    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Add Driver</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.dashboard') }}"><i class="zmdi zmdi-home"></i> Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.driver.index') }}">Drivers</a></li>
                    <li class="breadcrumb-item active">Add Driver</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            <div class="header-icon"><i class="zmdi zmdi-account-add"></i></div>
                            <div>
                                <strong>Add New</strong> Driver
                                <small>Register a new driver to the system</small>
                            </div>
                        </h2>
                    </div>
                    <div class="body">
                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Please fix the following errors:</strong>
                                <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                            </div>
                        @endif

                        <form action="{{ route('vehicle_manager.driver.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            <h5 class="section-title">Personal Information</h5>

                            <div class="row clearfix">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Full Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="name" value="{{ old('name') }}" required placeholder="e.g. John Doe">
                                        @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label>Gender <span class="text-danger">*</span></label>
                                    <div class="form-group">
                                        <div class="radio inlineblock m-r-20">
                                            <input type="radio" name="gender" id="male" class="with-gap" value="Male" {{ old('gender') == 'Male' ? 'checked' : '' }} required>
                                            <label for="male">Male</label>
                                        </div>
                                        <div class="radio inlineblock">
                                            <input type="radio" name="gender" id="female" class="with-gap" value="Female" {{ old('gender') == 'Female' ? 'checked' : '' }} required>
                                            <label for="female">Female</label>
                                        </div>
                                    </div>
                                    @error('gender') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="row clearfix">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Profile Photo</label>
                                        <input type="file" class="form-control" name="profile_photo" accept="image/*">
                                        @error('profile_photo') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>

                            <h5 class="section-title">Contact Information</h5>

                            <div class="row clearfix">
                                <div class="col-md-6">
                                    <label>Phone Number(s) <span class="text-danger">*</span></label>
                                    <div class="input_fields_wrap">
                                        <div class="input-group mb-2">
                                            <select name="phone_prefix[]" class="ms phone-prefix-select">
                                                <option value="9">+251 9</option>
                                                <option value="7">+251 7</option>
                                            </select>
                                             <input type="text" name="phone_digits[]" class="form-control phone-input check-unique" data-field="phone" placeholder="e.g. 12345678" maxlength="8" required>
                                        </div>
                                    </div>
                                    <button class="btn btn-primary btn-sm add_field_button" type="button" style="margin-top: 5px;">
                                        <i class="zmdi zmdi-plus"></i> Add Another Phone
                                    </button>
                                    @error('phone_numbers') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Email <span class="text-danger">*</span></label>
                               <input type="email" class="form-control check-unique" name="email" id="email" value="{{ old('email') }}" required placeholder="example@gmail.com">
                                       
                                        @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>

                            <h5 class="section-title">License Information</h5>

                            <div class="row clearfix">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>License Number <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="license_number" value="{{ old('license_number') }}" required maxlength="6" minlength="6" pattern="\d{6}" title="License Number must be exactly 6 digits" placeholder="e.g. 123456">
                                        @error('license_number') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>License Category <span class="text-danger">*</span></label>
                                        <select name="license_category" id="license_category" class="form-control" required style="border: 1px solid #1a1a2e;">
                                            <option value="" disabled selected>Select Category</option>
                                            <option value="public" {{ old('license_category') == 'public' ? 'selected' : '' }}>Public Use</option>
                                            <option value="cargo" {{ old('license_category') == 'cargo' ? 'selected' : '' }}>Cargo Use</option>
                                            <option value="automatic" {{ old('license_category') == 'automatic' ? 'selected' : '' }}>Automatic</option>
                                            <option value="motorcycle" {{ old('license_category') == 'motorcycle' ? 'selected' : '' }}>Motorcycle</option>

                                        </select>

                                        @error('license_category') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>License Stage <span class="text-danger">*</span></label>
                                        <select name="license_stage" id="license_stage" class="form-control" required style="border: 1px solid #1a1a2e;">
                                            <option value="" disabled selected>Select Stage</option>
                                            <option value="1" {{ old('license_stage') == 1 ? 'selected' : '' }}>Stage 1</option>
                                            <option value="2" {{ old('license_stage') == 2 ? 'selected' : '' }}>Stage 2</option>
                                            <option value="3" {{ old('license_stage', 3) == 3 ? 'selected' : '' }}>Stage 3</option>
                                        </select>


                                        @error('license_stage') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            
                            <h5 class="section-title">Vehicle Assignment</h5>
                            <div class="row clearfix">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Assign Car <span class="text-danger">*</span></label>
                                        <select name="assigned_car_id" id="assigned_car_id" class="form-control" required style="border: 1px solid #1a1a2e;">
                                            <option value="">-- Select Car --</option>

                                            @if(isset($cars))
                                                @foreach($cars as $car)
                                                    <option value="{{ $car->id }}" 
                                                        data-req-cat="{{ $car->required_category }}" 
                                                        data-req-stage="{{ $car->required_stage }}"
                                                        class="car-option"
                                                        {{ old('assigned_car_id') == $car->id ? 'selected' : '' }}>
                                                        {{ $car->name }} ({{ $car->plate_number }})
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                        <small class="text-muted" id="car-filter-msg">Select license info to filter cars.</small>
                                    </div>
                                </div>
                            </div>

                            <h5 class="section-title">Security</h5>

                            <div class="row clearfix">
                                <div class="col-md-6">
                                    <label>Password <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" name="password" id="password" required minlength="8">
                                    </div>
                                    <div class="mt-2">
                                        <button class="btn btn-sm btn-info" type="button" id="generate_password" style="background-color: #1a1a2e;"><i class="zmdi zmdi-refresh"></i> Generate</button>
                                        <button class="btn btn-sm btn-primary" type="button" id="copy_password"><i class="zmdi zmdi-copy"></i> Copy</button>
                                    </div>
                                    <small class="text-success" id="password-msg" style="display: none;">Password copied!</small>
                                    @error('password') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            
                            <hr>
                            <button type="submit" class="btn btn-primary btn-round">SAVE DRIVER</button>
                            <a href="{{ route('vehicle_manager.driver.index') }}" class="btn btn-default btn-round btn-simple">CANCEL</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('javascript')
@include('layouts.partials.unique_check_script')
<script>
$(document).ready(function() {
    var wrapper = $(".input_fields_wrap");
    var max_fields = 3;
    var x = 1;

    $(document).on('click', '.add_field_button', function(e){
        e.preventDefault();
        if(x < max_fields){
            x++;
                $(".input_fields_wrap").append(`
                    <div class="input-group mb-2">
                        <select name="phone_prefix[]" class="ms phone-prefix-select">
                            <option value="9">+251 9</option>
                            <option value="7">+251 7</option>
                        </select>
                        <input type="text" name="phone_digits[]" class="form-control phone-input check-unique" data-field="phone" placeholder="e.g. 12345678" maxlength="8" required>
                        <button class="btn btn-danger remove_field" type="button"><i class="zmdi zmdi-delete"></i></button>
                    </div>
                `);
        } else {
            alert('You can only add up to 3 phone numbers.');
        }
    });

    $(document).on("click", ".remove_field", function(e){
        e.preventDefault();
        $(this).closest('.input-group').remove();
        x--;
    });

    $(document).on('input', '.phone-input', function() {
        var val = $(this).val();
        var clean = val.replace(/\D/g, '');
        if (val !== clean) { $(this).val(clean); }
    });

    function generatePassword() {
        var charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
        var retVal = "";
        for (var i = 0; i < 8; ++i) {
            retVal += charset.charAt(Math.floor(Math.random() * charset.length));
        }
        return retVal;
    }

    $('#generate_password').on('click', function(e) {
        e.preventDefault();
        var password = generatePassword();
        $('#password').val(password).attr('type', 'text');
    });

    $('#copy_password').on('click', function(e) {
        e.preventDefault();
        var password = $('#password').val();
        if (!password) return;
        navigator.clipboard.writeText(password).then(function() {
            $('#password-msg').show();
            setTimeout(function() { $('#password-msg').hide(); }, 2000);
        });
    });

    // --- CAR FILTER LOGIC ---
    var $carSelect = $('#assigned_car_id');
    var $allCarOptions = $carSelect.find('option').clone(); // Backup all options

    function filterCars() {
        var category = $('#license_category').val();
        var stage = parseInt($('#license_stage').val()) || 0;

        // Reset to full list first (but keep selected value if possible)
        var currentVal = $carSelect.val();
        $carSelect.empty();
        $allCarOptions.appendTo($carSelect);
        
        // If no license info, showing all or disabling?
        // Let's show all but maybe warn? Or just filter if data exists.
        
        $carSelect.find('option.car-option').each(function() {
            var $opt = $(this);
            var reqCat = $opt.data('req-cat'); // e.g. 'public'
            var reqStage = parseInt($opt.data('req-stage')) || 0;
            
            var show = true;

            // Logic: 
            // 1. If Car has specific Category req, Driver Category must match.
            //    Exception: Maybe 'public' license can drive 'private' cars? 
            //    For now, lets do strict match if reqCat is present.
            if (reqCat && category && reqCat !== category) {
                show = false;
            }

            // 2. If Car has Stage req, Driver Stage must be >= Car Stage.
            // Only filter if stage is actually provided (not 0)
            if (reqStage && stage > 0 && stage < reqStage) {
                show = false;
            }


            if (!show) {
                $opt.remove(); // Remove incompatible options
            }
        });

        // Re-select if still valid, else select default
        if ($carSelect.find('option[value="' + currentVal + '"]').length > 0) {
            $carSelect.val(currentVal);
        } else {
            $carSelect.val("");
        }
        
        // Update helper text
        var count = $carSelect.find('option.car-option').length;
        if (category || stage) {
            $('#car-filter-msg').text('Showing ' + count + ' cars matching license criteria.');
            if (count === 0) $('#car-filter-msg').text('No cars match this license criteria.', 'text-danger').addClass('text-danger');
            else $('#car-filter-msg').removeClass('text-danger');
        }
    }

    // Listen to changes
    $('#license_category, #license_stage').on('change', filterCars);
    
    // Run once on load (in case of old input)
    filterCars();

});
</script>
@endsection