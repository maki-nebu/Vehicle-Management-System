@extends('layouts.admin')

@section('title', __('message.add_department_head'))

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
                            <div class="header-icon"><i class="zmdi zmdi-account-add"></i></div>
                            <div>
                                <strong>{{ __('message.add_new') }}</strong> {{ __('message.department_head') }}
                                <small>Appoint a new administrative leader or assistant</small>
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

                        <form action="{{ route('admin.department_head.store') }}" method="POST" enctype="multipart/form-data">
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
                                        <label>Assign Department <span class="text-danger">*</span></label>
                                        <select name="department_id" class="form-control show-tick" required>
                                            <option value="">-- Select Department --</option>
                                            @foreach($departments as $dept)
                                                <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('department_id') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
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
                                        <input type="email" class="form-control check-unique" name="email" value="{{ old('email') }}" required placeholder="example@gmail.com">
                                        @error('email') <span class="text-danger">{{ $message }}</span> @enderror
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
                            <button type="submit" class="btn btn-primary btn-round text-uppercase">{{ __('message.save') }} {{ __('message.department_head') }}</button>
                            <a href="{{ route('admin.department_head.index') }}" class="btn btn-default btn-round btn-simple">CANCEL</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
@include('layouts.partials.unique_check_script')
<script>
$(document).ready(function() {
    var x = 1, max_fields = 3;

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
