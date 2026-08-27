@extends('layouts.admin')

@section('title', 'Edit Department Head')

@section('css')
<!-- Centralized styles from admin_custom.css applied -->
@endsection

@section('content')
    <div class="container-fluid" style="padding-top: 10px;">
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            <div class="header-icon"><i class="zmdi zmdi-edit"></i></div>
                            <div>
                                <strong>Edit</strong> Department Head
                                <small>Modify administrative leader records</small>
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

                        <form action="{{ route('admin.department_head.update', $head->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            
                            <h5 class="section-title">Personal Information</h5>

                            <div class="row clearfix">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Full Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="name" value="{{ old('name', $head->name) }}" required>
                                        @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label>Gender</label>
                                    <div class="form-group">
                                        <div class="radio inlineblock m-r-20">
                                            <input type="radio" name="gender" id="male" class="with-gap" value="Male" {{ old('gender', $head->gender) == 'Male' ? 'checked' : '' }}>
                                            <label for="male">Male</label>
                                        </div>
                                        <div class="radio inlineblock">
                                            <input type="radio" name="gender" id="female" class="with-gap" value="Female" {{ old('gender', $head->gender) == 'Female' ? 'checked' : '' }}>
                                            <label for="female">Female</label>
                                        </div>
                                    </div>
                                    @error('gender') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="row clearfix">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Department <span class="text-danger">*</span></label>
                                        <select name="department_id" class="form-control show-tick" required>
                                            <option value="">-- Select Department --</option>
                                            @foreach($departments as $dept)
                                                <option value="{{ $dept->id }}" {{ old('department_id', $head->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('department_id') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Profile Photo</label>
                                        @if($head->profile_photo)
                                            <div class="mb-2">
                                                <img src="{{ asset('storage/' . $head->profile_photo) }}" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">
                                                <small>Current Photo</small>
                                            </div>
                                        @endif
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
                                        @if($head->phone_numbers && count($head->phone_numbers) > 0)
                                            @foreach($head->phone_numbers as $index => $phone)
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
                                        <input type="email" class="form-control" name="email" value="{{ old('email', $head->email) }}" required>
                                        @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>


                            
                            <hr>
                            <button onclick="this.form.submit()" type="submit" class="btn btn-primary btn-round">UPDATE DEPARTMENT HEAD</button>
                            <a href="{{ route('admin.department_head.index') }}" class="btn btn-default btn-round btn-simple">CANCEL</a>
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
    var x = $('.input_fields_wrap .input-group').length || 1, max_fields = 3;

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
        } else { alert('You can only add up to 3 phone numbers.'); }
    });

    $(document).on("click", ".remove_field", function(e){ e.preventDefault(); $(this).closest('.input-group').remove(); x--; });
    $(document).on('input', '.phone-input', function() { $(this).val($(this).val().replace(/\D/g, '')); });

    function generatePassword() {
        var charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789", retVal = "";
        for (var i = 0; i < 8; ++i) { retVal += charset.charAt(Math.floor(Math.random() * charset.length)); }
        return retVal;
    }

    $('#generate_password').on('click', function(e) { e.preventDefault(); $('#password').val(generatePassword()).attr('type', 'text'); });
    $('#copy_password').on('click', function(e) {
        e.preventDefault();
        var p = $('#password').val(); if (!p) return;
        navigator.clipboard.writeText(p).then(function() { $('#password-msg').show(); setTimeout(function() { $('#password-msg').hide(); }, 2000); });
    });
});
</script>
@endsection
