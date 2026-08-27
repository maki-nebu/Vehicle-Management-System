@extends('layouts.admin')

@section('title', 'Edit Director')

@section('content')
    <div class="container-fluid" style="padding-top: 10px;">
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            <div class="header-icon"><i class="zmdi zmdi-edit"></i></div>
                            <div>
                                <strong>Edit</strong> Director
                                <small>Modify official personnel record and assignment</small>
                            </div>
                        </h2>
                    </div>
                    <div class="body">
                        <form action="{{ route('admin.director.update', $director->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            @endif

                            @if($errors->any())
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <strong>Please fix the following errors:</strong>
                                    <ul class="mb-0">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            @endif
                            
                            <h5 class="section-title">Personal Information</h5>

                            <div class="row clearfix">
                                <!-- Full Name -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Full Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="director_name" id="director_name" value="{{ old('director_name', $director->director_name) }}" required pattern="^[a-zA-Z\s\/\.]+$" title="Only letters, spaces, / and . allowed">
                                        <small class="text-danger validation-error" id="name-error" style="display: none;"></small>
                                        @error('director_name') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <!-- Gender -->
                                <div class="col-md-6">
                                    <label>Gender <span class="text-danger">*</span></label>
                                    <div class="form-group">
                                        <div class="radio inlineblock m-r-20">
                                            <input type="radio" name="gender" id="male" class="with-gap" value="Male" {{ old('gender', $director->gender) == 'Male' ? 'checked' : '' }}>
                                            <label for="male">Male</label>
                                        </div>
                                        <div class="radio inlineblock">
                                            <input type="radio" name="gender" id="female" class="with-gap" value="Female" {{ old('gender', $director->gender) == 'Female' ? 'checked' : '' }}>
                                            <label for="female">Female</label>
                                        </div>
                                    </div>
                                    @error('gender') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                             <div class="row clearfix">
                                <!-- Work Position -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Work Position <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="director_work" value="{{ old('director_work', $director->director_work) }}" required>
                                        @error('director_work') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <!-- Profile Photo -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Profile Photo</label>
                                        @if($director->profile_photo)
                                            <div class="mb-2">
                                                <img src="{{ asset('storage/' . $director->profile_photo) }}" alt="Current Photo" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">
                                                <small>Current Photo</small>
                                            </div>
                                        @endif
                                        <input type="file" class="form-control" name="profile_photo" accept="image/*">
                                        <small class="text-muted">Leave blank to keep current photo.</small>
                                        @error('profile_photo') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>

                            <h5 class="section-title">Contact Information</h5>

                            <div class="row clearfix">
                                <!-- Phone Numbers -->
                                <div class="col-md-6">
                                    <label>Phone Number(s) <span class="text-danger">*</span></label>
                                    <div class="input_fields_wrap">
                                        @if($director->phone_numbers && count($director->phone_numbers) > 0)
                                            @foreach($director->phone_numbers as $index => $phone)
                                                @php
                                                    $cleanPhone = str_replace('+251 ', '', str_replace('+251', '', $phone));
                                                    $cleanPhone = trim($cleanPhone);
                                                    $prefix = substr($cleanPhone, 0, 1);
                                                    $digits = substr($cleanPhone, 1);
                                                @endphp
                                                <div class="input-group mb-2">
                                                    <select name="phone_prefix[]" class="form-control phone-prefix-select" style="width: 100px !important; margin-right: 5px !important;">
                                                        <option value="9" {{ $prefix == '9' ? 'selected' : '' }}>+251 9</option>
                                                        <option value="7" {{ $prefix == '7' ? 'selected' : '' }}>+251 7</option>
                                                    </select>
                                                    <input type="text" name="phone_digits[]" class="form-control phone-input" value="{{ $digits }}" placeholder="e.g. 12345678" maxlength="8" required>
                                                    @if($index > 0)
                                                    <button class="btn btn-danger remove_field" type="button">
                                                        <i class="zmdi zmdi-delete"></i>
                                                    </button>
                                                    @endif
                                                </div>
                                            @endforeach
                                        @else
                                            <div class="input-group mb-2">
                                                <select name="phone_prefix[]" class="form-control phone-prefix-select" style="width: 100px !important; margin-right: 5px !important;">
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

                                <!-- Email -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Email <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control" name="email" id="email" value="{{ old('email', $director->email) }}" required>
                                        <small class="text-danger validation-error" id="email-error" style="display: none;"></small>
                                        @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            
                            <hr>
                            
                            <button type="submit" class="btn btn-primary btn-round">Update Director</button>
                            <a href="{{ route('admin.director.index') }}" class="btn btn-default btn-round btn-simple">Cancel</a>
                            
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')
<!-- Centralized styles from admin_custom.css applied -->
@endsection

@section('javascript')
<script>
    $(document).ready(function() {
        console.log("Director Edit JS Loaded");

        // Global CSS now handles Selectpicker disabling automatically.
        // Keeping selects clean and native for premium arrangement.

        // --- AJAX Setup for CSRF ---
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // --- Phone Number Add/Remove Logic (Event Delegation) ---
        var wrapper = $(".input_fields_wrap");
        var add_button = $(".add_field_button");
        var max_fields = 3; 
        var x = $('.input_fields_wrap .input-group').length || 1;

        console.log("Edit - Phone wrapper found:", wrapper.length);
        console.log("Edit - Add button found:", add_button.length);
        console.log("Edit - Current phone count:", x);

        $(document).on('click', '.add_field_button', function(e){
            e.preventDefault();
            console.log("Edit - Add button clicked, current x:", x);
            if(x < max_fields){
                x++;
                $(".input_fields_wrap").append(`
                    <div class="input-group mb-2">
                        <select name="phone_prefix[]" class="form-control phone-prefix-select" style="width: 100px !important; margin-right: 5px !important;">
                            <option value="9">+251 9</option>
                            <option value="7">+251 7</option>
                        </select>
                        <input type="text" name="phone_digits[]" class="form-control phone-input" placeholder="e.g. 12345678" maxlength="8" required>
                        <button class="btn btn-danger remove_field" type="button">
                            <i class="zmdi zmdi-delete"></i>
                        </button>
                    </div>
                `);
                console.log("Edit - Phone field added, new x:", x);
                // CSS handles arrangement
            } else {
                console.log("Edit - Max fields reached");
                alert('You can only add up to 3 phone numbers.');
            }
        });

        $(document).on("click", ".remove_field", function(e){
            e.preventDefault(); 
            $(this).closest('.input-group').remove(); 
            x--;
            console.log("Edit - Phone field removed, new x:", x);
        });

        // Real-time Phone Validation
        $(document).on('input', '.phone-input', function() {
            var val = $(this).val();
            var clean = val.replace(/\D/g, ''); 
            if (val !== clean) {
                $(this).val(clean);
            }
            if (clean.length !== 8) {
                $(this).addClass('is-invalid');
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        // --- Password Logic ---
        function generatePassword() {
            var length = 8;
            var charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
            var retVal = "";
            for (var i = 0, n = charset.length; i < length; ++i) {
                retVal += charset.charAt(Math.floor(Math.random() * n));
            }
            return retVal;
        }

        $('#generate_password').on('click', function(e) {
            e.preventDefault();
            var password = generatePassword();
            var input = $('#password');
            input.val(password);
            
            // Show password
            input.attr('type', 'text');
            var icon = $('#toggle_password').find('i');
            icon.removeClass('zmdi-eye').addClass('zmdi-eye-off');
            
            var btn = $(this);
            var originalHtml = btn.html();
            btn.html('<i class="zmdi zmdi-check"></i> Generated');
            setTimeout(function() {
                btn.html(originalHtml);
            }, 1000);
        });

        $('#copy_password').on('click', function(e) {
            e.preventDefault();
            var password = $('#password').val();
            if (!password) return;

            if (navigator.clipboard && window.isSecureContext) {
                 navigator.clipboard.writeText(password).then(function() {
                    showCopySuccess();
                }, function(err) {
                    fallbackCopyTextToClipboard(password);
                });
            } else {
                fallbackCopyTextToClipboard(password);
            }
        });

        function fallbackCopyTextToClipboard(text) {
            var textArea = document.createElement("textarea");
            textArea.value = text;
            textArea.style.position = "fixed";
            textArea.style.left = "-9999px";
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            try {
                var successful = document.execCommand('copy');
                if(successful) showCopySuccess();
            } catch (err) {}
            document.body.removeChild(textArea);
        }

        function showCopySuccess() {
             var btn = $('#copy_password');
            var originalHtml = btn.html();
            btn.html('<i class="zmdi zmdi-check"></i> Copied');
            setTimeout(function() {
                btn.html(originalHtml);
            }, 1000);
            var msg = $('#password-msg');
            msg.show();
            setTimeout(() => { msg.hide(); }, 2000);
        }

        $('#toggle_password').on('click', function() {
            var input = $('#password');
            var icon = $(this).find('i');
            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
                icon.removeClass('zmdi-eye').addClass('zmdi-eye-off');
            } else {
                input.attr('type', 'password');
                icon.removeClass('zmdi-eye-off').addClass('zmdi-eye');
            }
        });

        // --- Immediate Validation (Name) ---
        $('input[name="director_name"]').on('input', function() {
            var val = $(this).val();
            var regex = /^[a-zA-Z\s\/\.]+$/; 
            if (val.length > 0 && !regex.test(val)) {
                $(this).addClass('is-invalid');
                $('#name-error').text('Name can only contain letters, spaces, / and .').show();
            } else {
                $(this).removeClass('is-invalid');
                $('#name-error').hide();
            }
        });

        // --- AJAX Validation (Work Position) ---
        $('input[name="director_work"]').on('blur', function() {
            var val = $(this).val();
            var field = $(this);
            if (val.length > 0) {
                $.ajax({
                    url: "{{ route('admin.director.check-uniqueness') }}",
                    method: 'POST',
                    data: { type: 'work', value: val, id: '{{ $director->id }}', _token: '{{ csrf_token() }}' },
                    success: function(response) {
                        if (response.exists) {
                            field.addClass('is-invalid');
                            // Create or show specific error
                            if(field.next('.validation-error').length === 0) {
                                field.after('<small class="text-danger validation-error">' + response.message + '</small>');
                            } else {
                                field.next('.validation-error').text(response.message).show();
                            }
                        } else {
                            field.removeClass('is-invalid');
                            field.next('.validation-error').hide();
                        }
                    }
                });
            }
        });

        // --- AJAX Validation (Email) ---
        $('input[name="email"]').on('blur', function() {
             var val = $(this).val();
             var field = $(this);
             var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

             if (val.length > 0) {
                 if (!emailRegex.test(val)) {
                     field.addClass('is-invalid');
                     $('#email_error').text('Please enter a valid email address.').show();
                     return;
                 } else {
                     $('#email_error').hide();
                 }

                 $.ajax({
                    url: "{{ route('admin.director.check-uniqueness') }}",
                    method: 'POST',
                    data: { type: 'email', value: val, id: '{{ $director->id }}', _token: '{{ csrf_token() }}' },
                    success: function(response) {
                        if (response.exists) {
                             field.addClass('is-invalid');
                             $('#email_error').text(response.message).show();
                        } else {
                             field.removeClass('is-invalid');
                             $('#email_error').hide();
                        }
                    }
                 });
             }
        });

    });
</script>
@endsection