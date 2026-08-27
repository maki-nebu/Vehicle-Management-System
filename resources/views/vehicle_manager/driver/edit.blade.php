@extends('layouts.vehicle_manager')

@section('title', 'Edit Driver')

@section('css')
<!-- Centralized styles from admin_custom.css applied -->
@endsection

@section('content')

    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Edit Driver</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.dashboard') }}"><i class="zmdi zmdi-home"></i> Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.driver.index') }}">Drivers</a></li>
                    <li class="breadcrumb-item active">Edit Driver</li>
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
                            <div class="header-icon"><i class="zmdi zmdi-edit"></i></div>
                            <div>
                                <strong>Edit</strong> Driver
                                <small>Modify driver personnel records</small>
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

                        <form action="{{ route('vehicle_manager.driver.update', $driver->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            
                            <h5 class="section-title">Personal Information</h5>

                            <div class="row clearfix">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Full Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="name" value="{{ old('name', $driver->name) }}" required>
                                        @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label>Gender</label>
                                    <div class="form-group">
                                        <div class="radio inlineblock m-r-20">
                                            <input type="radio" name="gender" id="male" class="with-gap" value="Male" {{ old('gender', $driver->gender) == 'Male' ? 'checked' : '' }}>
                                            <label for="male">Male</label>
                                        </div>
                                        <div class="radio inlineblock">
                                            <input type="radio" name="gender" id="female" class="with-gap" value="Female" {{ old('gender', $driver->gender) == 'Female' ? 'checked' : '' }}>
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
                                        @if($driver->profile_photo)
                                            <div class="mb-2">
                                                <img src="{{ asset('storage/' . $driver->profile_photo) }}" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">
                                                <small>Current Photo</small>
                                            </div>
                                        @endif
                                        <input type="file" class="form-control" name="profile_photo" accept="image/*">
                                    </div>
                                </div>
                            </div>

                            <h5 class="section-title">Vehicle Assignment</h5>
                            <div class="row clearfix">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Assign Car <span class="text-danger">*</span></label>
                                        <select name="assigned_car_id" class="form-control" required style="border: 1px solid #1a1a2e;">
                                            <option value="">-- Select Car --</option>
                                            @if(isset($cars))
                                                @foreach($cars as $car)
                                                    <option value="{{ $car->id }}" {{ old('assigned_car_id', $driver->assigned_car_id) == $car->id ? 'selected' : '' }}>
                                                        {{ $car->name }} ({{ $car->plate_number }})
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>

                                        @if($driver->assigned_car_id && $driver->assignedCar)
                                            <small class="text-info">Currently Linked: {{ $driver->assignedCar->name }} ({{ $driver->assignedCar->plate_number }})</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <h5 class="section-title">License Information</h5>

                            <div class="row clearfix">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>License Number <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="license_number" value="{{ old('license_number', $driver->license_number) }}" required maxlength="6" minlength="6" pattern="\d{6}" title="License Number must be exactly 6 digits" placeholder="e.g. 123456">
                                        @error('license_number') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>License Category <span class="text-danger">*</span></label>
                                        <select name="license_category" class="form-control" required style="border: 1px solid #1a1a2e;">
                                            <option value="public" {{ old('license_category', $driver->license_category) == 'public' ? 'selected' : '' }}>Public Use</option>
                                            <option value="cargo" {{ old('license_category', $driver->license_category) == 'cargo' ? 'selected' : '' }}>Cargo Use</option>
                                            <option value="automatic" {{ old('license_category', $driver->license_category) == 'automatic' ? 'selected' : '' }}>Automatic</option>
                                            <option value="motorcycle" {{ old('license_category', $driver->license_category) == 'motorcycle' ? 'selected' : '' }}>Motorcycle</option>


                                        </select>
                                        @error('license_category') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>License Stage <span class="text-danger">*</span></label>
                                        <select name="license_stage" class="form-control" required style="border: 1px solid #1a1a2e;">
                                            <option value="1" {{ old('license_stage', $driver->license_stage) == 1 ? 'selected' : '' }}>Stage 1</option>
                                            <option value="2" {{ old('license_stage', $driver->license_stage) == 2 ? 'selected' : '' }}>Stage 2</option>
                                            <option value="3" {{ old('license_stage', $driver->license_stage) == 3 ? 'selected' : '' }}>Stage 3</option>
                                        </select>


                                        @error('license_stage') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>

                            <h5 class="section-title">Contact Information</h5>

                            <div class="row clearfix">
                                <div class="col-md-6">
                                    <label>Phone Number(s) <span class="text-danger">*</span></label>
                                    <div class="input_fields_wrap">
                                        @if($driver->phone_numbers && count($driver->phone_numbers) > 0)
                                            @foreach($driver->phone_numbers as $index => $phone)
                                                @php
                                                    $cleanPhone = str_replace('+251 ', '', str_replace('+251', '', $phone));
                                                    $cleanPhone = trim($cleanPhone);
                                                    $prefix = substr($cleanPhone, 0, 1);
                                                    $digits = substr($cleanPhone, 1);
                                                @endphp
                                                <div class="input-group mb-2">
                                                    <select name="phone_prefix[]" class="ms phone-prefix-select">
                                                        <option value="9" {{ $prefix == '9' ? 'selected' : '' }}>+251 9</option>
                                                        <option value="7" {{ $prefix == '7' ? 'selected' : '' }}>+251 7</option>
                                                    </select>
                                                    <input type="text" name="phone_digits[]" class="form-control phone-input" value="{{ $digits }}" placeholder="e.g. 12345678" maxlength="8" required>
                                                    @if($index > 0)
                                                    <button class="btn btn-danger remove_field" type="button"><i class="zmdi zmdi-delete"></i></button>
                                                    @endif
                                                </div>
                                            @endforeach
                                        @else
                                            <div class="input-group mb-2">
                                                <select name="phone_prefix[]" class="ms phone-prefix-select">
                                                    <option value="9" selected>+251 9</option>
                                                    <option value="7">+251 7</option>
                                                </select>
                                                <input type="text" name="phone_digits[]" class="form-control phone-input" placeholder="e.g. 12345678" maxlength="8" required>
                                            </div>
                                        @endif
                                    </div>
                                    <button class="btn btn-primary btn-sm add_field_button" type="button" style="margin-top: 5px;">
                                        <i class="zmdi zmdi-plus"></i> Add Another Phone
                                    </button>
                                    @error('phone_numbers') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Email <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control" name="email" value="{{ old('email', $driver->email) }}" required>
                                        @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>

                            <h5 class="section-title">Security</h5>

                            <div class="row clearfix">
                                <div class="col-md-6">
                                    <label>Password</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" name="password" id="password" minlength="8" placeholder="Leave blank to keep current">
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
                            <button type="submit" class="btn btn-primary btn-round">UPDATE DRIVER</button>
                            <a href="{{ route('vehicle_manager.driver.index') }}" class="btn btn-default btn-round btn-simple">CANCEL</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
<script>
$(document).ready(function() {
    var x = $('.input_fields_wrap .input-group').length || 1;
    var max_fields = 3;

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
                        <input type="text" name="phone_digits[]" class="form-control phone-input" placeholder="e.g. 12345678" maxlength="8" required>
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
});
</script>
@endsection