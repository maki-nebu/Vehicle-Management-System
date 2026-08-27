@extends('layouts.driver')

@section('title', __('message.my_profile'))

@section('content')

    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>{{ __('message.my_profile') }}</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('driver.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('message.profile') }}</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        @include('layouts.msg')

        <div class="row clearfix">
            <!-- Profile Card -->
            <div class="col-lg-4 col-md-12">
                <div class="card profile-card">
                    <div class="body text-center">
                        <div class="profile-image-container">
                            @php
                                $user = Auth::guard('driver')->user();
                                $imageUrl = null;
                                if($user->image) {
                                    $imageContent = $user->image;
                                    if (strlen($imageContent) > 500) {
                                        $imageUrl = 'data:image/jpeg;base64,' . base64_encode($imageContent);
                                    } else {
                                        if (\Illuminate\Support\Str::startsWith($imageContent, ['http://', 'https://'])) {
                                            $imageUrl = $imageContent;
                                        } elseif (\Illuminate\Support\Str::startsWith($imageContent, ['img/', 'assets/', 'uploads/'])) {
                                            $imageUrl = asset($imageContent);
                                        } elseif (\Illuminate\Support\Str::startsWith($imageContent, 'storage/')) {
                                            $imageUrl = asset($imageContent);
                                        } else {
                                            $imageUrl = asset('storage/' . $imageContent);
                                        }
                                    }
                                }
                            @endphp

                            @if($imageUrl)
                                <img src="{{ $imageUrl }}" alt="Profile" class="profile-image" id="profilePreview">
                            @else
                                <div class="profile-placeholder-xl" id="profilePreview">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endif
                        </div>
                        <h4 class="mt-3 text-white">{{ Auth::guard('driver')->user()->name }}</h4>
                        <p class="text-white">{{ Auth::guard('driver')->user()->email }}</p>
                        <p class="text-white"><i class="zmdi zmdi-car"></i> {{ __('message.driver') }}</p>
                    </div>
                </div>
            </div>

            <!-- Edit Profile Form -->
            <div class="col-lg-8 col-md-12">
                <div class="card">
                    <div class="header">
                        <h2><strong>{{ __('message.edit') }}</strong> {{ __('message.profile') }}</h2>
                    </div>
                    <div class="body">
                        <form action="{{ route('driver.profile.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row clearfix">
                              

                                <!-- Profile Photo Upload -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>{{ __('message.profile_photo') ?? 'Profile Photo' }}</label>
                                        <input type="file" name="profile_photo" class="form-control" onchange="previewImage(this)">
                                        <small class="text-muted">Recommended: Square image (500x500px), Max 2MB</small>
                                    </div>
                                    <hr>
                                </div>

                                <!-- Read-Only Profile Info -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('message.full_name') }}</label>
                                        <input type="text" class="form-control" value="{{ Auth::guard('driver')->user()->name }}" disabled style="background-color: #f5f5f5; cursor: not-allowed;">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('message.email') }}</label>
                                        <input type="email" class="form-control" value="{{ Auth::guard('driver')->user()->email }}" disabled style="background-color: #f5f5f5; cursor: not-allowed;">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('message.phone') }}</label>
                                        @php
                                            $phone = Auth::guard('driver')->user()->phone;
                                            if (!$phone && Auth::guard('driver')->user()->phone_numbers) {
                                                $phones = Auth::guard('driver')->user()->phone_numbers;
                                                $phone = is_array($phones) ? implode(', ', $phones) : $phones;
                                            }
                                        @endphp
                                        <input type="text" class="form-control" value="{{ $phone ?? 'N/A' }}" disabled style="background-color: #f5f5f5; cursor: not-allowed;">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('message.license_number') }}</label>
                                        <input type="text" class="form-control" value="{{ Auth::guard('driver')->user()->license_number ?? 'N/A' }}" disabled style="background-color: #f5f5f5; cursor: not-allowed;">
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <hr>
                                    <h6 class="text-primary"><i class="zmdi zmdi-lock"></i> {{ __('message.change_password') }}</h6>
                                    <p class="text-muted small">{{ __('message.change_password_desc') }}</p>
                                </div>

                                <!-- New Password -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('message.new_password') }}</label>
                                        <input type="password" class="form-control" name="password" placeholder="{{ __('message.leave_blank') }}">
                                        @error('password')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Confirm Password -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('message.confirm_password') }}</label>
                                        <input type="password" class="form-control" name="password_confirmation" placeholder="{{ __('message.confirm_new_password') }}">
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary btn-round">
                                        <i class="zmdi zmdi-check"></i> {{ __('message.update_profile') }}
                                    </button>
                                    <a href="{{ route('driver.dashboard') }}" class="btn btn-default btn-round btn-simple">{{ __('message.cancel') }}</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="header">
                         <h2><strong>{{ __('message.security_question') }}</strong> {{ __('message.forgot_password_usage') }}</h2>
                    </div>
                    <div class="body">
                        <form action="{{ route('driver.profile.security.update') }}" method="POST">
                            @csrf
                            <div class="row clearfix">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>{{ __('message.security_question') }}</label>
                                        <select class="form-control show-tick" name="security_question" required>
                                            <option value="">{{ __('message.select_question') }}</option>
                                            <option value="What is your pet's name?" {{ Auth::guard('driver')->user()->security_question == "What is your pet's name?" ? 'selected' : '' }}>What is your pet's name?</option>
                                            <option value="What is your mother's maiden name?" {{ Auth::guard('driver')->user()->security_question == "What is your mother's maiden name?" ? 'selected' : '' }}>What is your mother's maiden name?</option>
                                            <option value="What was the name of your first school?" {{ Auth::guard('driver')->user()->security_question == "What was the name of your first school?" ? 'selected' : '' }}>What was the name of your first school?</option>
                                            <option value="What represents your favorite color?" {{ Auth::guard('driver')->user()->security_question == "What represents your favorite color?" ? 'selected' : '' }}>What represents your favorite color?</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>{{ __('message.security_answer') }}</label>
                                        <input type="text" class="form-control" name="security_answer" placeholder="{{ __('message.enter_answer') }}" required>
                                        <small class="text-muted">{{ __('message.answer_hashed_warning') }}</small>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary btn-round">{{ __('message.update_security_question') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


<style>
    .profile-card {
        border-radius: 12px;
        overflow: hidden;
    }

    .profile-card .body {
        padding: 40px 20px;
        background: linear-gradient(135deg, #000000 0%, #1e293b 100%);
        color: #fff;
    }

    .profile-image-container {
        display: flex;
        justify-content: center;
        margin-bottom: 20px;
    }

    .profile-image {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid rgba(255, 255, 255, 0.5);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
    }

    .profile-placeholder-xl {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 60px;
        color: #fff;
        border: 5px solid rgba(255, 255, 255, 0.5);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
    }

    .profile-card h4 {
        margin: 15px 0 5px;
        font-size: 24px;
        font-weight: 600;
    }

    .profile-card p {
        margin: 5px 0;
        opacity: 0.9;
    }

    .form-group label {
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
    }

    .form-control {
        border-radius: 8px;
        border: 1px solid #ddd;
        padding: 10px 15px;
    }

    .form-control:focus {
        border-color: #4facfe;
        box-shadow: 0 0 0 0.2rem rgba(79, 172, 254, 0.25);
    }

    .btn-primary {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        border: none;
        padding: 12px 30px;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #3a9bef 0%, #00d9ef 100%);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(79, 172, 254, 0.3);
    }
</style>

<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                var preview = document.getElementById('profilePreview');
                if (preview.tagName === 'IMG') {
                    preview.src = e.target.result;
                } else {
                    // Replace placeholder div with img
                    var img = document.createElement('img');
                    img.src = e.target.result;
                    img.id = 'profilePreview';
                    img.className = 'profile-image';
                    preview.parentNode.replaceChild(img, preview);
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
