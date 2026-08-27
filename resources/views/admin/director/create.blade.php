@extends('layouts.admin')

@section('title', 'Add Director')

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
                                <strong>Add New</strong> Director
                                <small>Register a new official with system access</small>
                            </div>
                        </h2>
                    </div>
                    <div class="body">
                        <form action="{{ route('admin.director.store') }}" method="POST" enctype="multipart/form-data" id="create-director-form" novalidate>
                            @csrf
                            
                            <h5 class="section-title">Personal Information</h5>

                            <div class="row clearfix">
                                <!-- Full Name -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Full Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="director_name" id="director_name" value="{{ old('director_name') }}" required placeholder="e.g. Bethlehem Shewakena Woldeamanuel">
                                        <small class="text-danger validation-error" id="name-error" style="display: none;"></small>
                                        @error('director_name') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <!-- Gender -->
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
                                <!-- Work Position -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Work Position <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="director_work" value="{{ old('director_work') }}" required placeholder="e.g. Finance Director">
                                        @error('director_work') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <!-- Profile Photo -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Profile Photo</label>
                                        <input type="file" class="form-control" name="profile_photo" accept="image/*">
                                        <small class="text-muted">Only one image allowed.</small>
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


                                <!-- Email -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Email <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control check-unique" name="email" id="email" value="{{ old('email') }}" required placeholder="example@gmail.com">
                                        <small class="text-danger validation-error" id="email_error" style="display: none;">Please enter a valid email address.</small>
                                        @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>

                            <h5 class="section-title">Security</h5>

                            <div class="row clearfix">
                                <!-- Password -->
                                <div class="col-md-6">
                                    <label>Password <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" name="password" id="password" required minlength="8">
                                       
                                    </div>
                                    <div class="mt-2">
                                        <button class="btn btn-sm btn-info" type="button" id="generate_password" title="Generate" style="background-color: #1a1a2e;"><i class="zmdi zmdi-refresh"></i> Generate</button>
                                        <button class="btn btn-sm btn-primary" type="button" id="copy_password" title="Copy"><i class="zmdi zmdi-copy"></i> Copy</button>
                                    </div>
                                    <small class="text-success" id="password-msg" style="display: none;">Password copied to clipboard!</small>
                                    @error('password') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            
                            <hr>
                            <button type="submit" class="btn btn-primary btn-round">SAVE Director</button>
                            <a href="{{ route('admin.director.index') }}" class="btn btn-default btn-round btn-simple">CANCEL</a>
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
        console.log("Director Create JS Loaded");

        // DISABLE Bootstrap Select plugin on phone prefix select
        function disableBootstrapSelect() {
            $('.phone-prefix-select').each(function() {
                if ($(this).data('selectpicker')) {
                    $(this).selectpicker('destroy');
                }
                // Remove Bootstrap Select classes
                $(this).removeClass('selectpicker');
            });
        }
        
        // Run on page load
        disableBootstrapSelect();
        
        // Run after a short delay to catch any late initializations
        setTimeout(disableBootstrapSelect, 100);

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
        var x = wrapper.find('.input-group').length || 1;

        console.log("Phone wrapper found:", wrapper.length);
        console.log("Add button found:", add_button.length);
        console.log("Current phone count:", x);

        $(document).on('click', '.add_field_button', function(e){
            e.preventDefault();
            console.log("Add button clicked, current x:", x);
            if(x < max_fields){
                x++;
                $(".input_fields_wrap").append(`
    <div class="input-group mb-2">
        <select name="phone_prefix[]" class="ms phone-prefix-select">
            <option value="9">+251 9</option>
            <option value="7">+251 7</option>
        </select>
        <input type="text" name="phone_digits[]" class="form-control phone-input check-unique" data-field="phone" placeholder="e.g. 12345678" maxlength="8" required>
        <button class="btn btn-danger remove_field" type="button">
            <i class="zmdi zmdi-delete"></i>
        </button>
        <div class="invalid-feedback" style="display:none;">
            Phone number must be 8 digits.
        </div>
    </div>
`);

                console.log("Phone field added, new x:", x);
                // Disable Bootstrap Select on newly added select
                setTimeout(disableBootstrapSelect, 50);
            } else {
                console.log("Max fields reached");
                alert('You can only add up to 3 phone numbers.');
            }
        });

        $(document).on("click", ".remove_field", function(e){
            e.preventDefault(); 
            $(this).closest('.input-group').remove(); 
            x--;
            console.log("Phone field removed, new x:", x);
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
                $(this).closest('.input-group').find('.invalid-feedback').show();
            } else {
                $(this).removeClass('is-invalid');
                $(this).closest('.input-group').find('.invalid-feedback').hide();
            }
        });

        // --- Password Logic ---
        function generatePassword() {
            var length = 12;
            var charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_+";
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

    });
</script>
@endsection
