@extends('layouts.super')

@section('title', __('My Profile'))

@section('content')

        <div class="block-header">
            <h2>{{ __('My Profile') }}</h2>
            <small class="text-muted">{{ __('Manage your profile information') }}</small>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row">
            <!-- Profile Image -->
            <div class="col-lg-4 col-md-12">
                <div class="card">
                    <div class="body text-center">
                        <img src="{{ $admin->profile_image ? asset('uploads/profile_images/' . $admin->profile_image) : asset('Smart/Admin/assets/images/xs/avatar1.jpg') }}" 
                             alt="Profile" 
                             class="rounded-circle" 
                             style="width: 150px; height: 150px; object-fit: cover; border: 5px solid #000000; box-shadow: 0 4px 8px rgba(0,0,0,0.2);">
                        <h4 class="mt-3 mb-1">{{ $admin->name }}</h4>
                        <p class="text-muted">{{ $admin->email }}</p>
                        <span class="badge badge-danger">{{ __('Super Admin') }}</span>

                        <!-- Upload Image Form -->
                        <form method="POST" action="{{ route('super_admin.profile.image') }}" enctype="multipart/form-data" class="mt-4">
                            @csrf
                            <div class="form-group">
                                <label class="btn btn-sm text-white" style="background-color: #000000; cursor: pointer; position: relative; z-index: 999;">
                                    <i class="fas fa-camera"></i> {{ __('Change Photo') }}
                                    <input type="file" name="profile_image" accept="image/*" style="display: none;" onchange="this.form.submit()">
                                </label>
                            </div>
                            @error('profile_image')<small class="text-danger">{{ $message }}</small>@enderror
                        </form>
                    </div>
                </div>
            </div>

            <!-- Edit Profile & Password -->
            <div class="col-lg-8 col-md-12">
                <!-- Edit Profile Form -->
                <div class="card">
                    <div class="header"><h2>{{ __('Edit Profile Information') }}</h2></div>
                    <div class="body">
                        <form method="POST" action="{{ route('super_admin.profile.update') }}">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('Full Name') }}</label>
                                        <input type="text" name="name" class="form-control" value="{{ old('name', $admin->name) }}" required>
                                        @error('name')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('Email Address') }}</label>
                                        <input type="email" name="email" class="form-control" value="{{ old('email', $admin->email) }}" required>
                                        @error('email')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn text-white" style="background-color: #000000; position: relative; z-index: 999; cursor: pointer;">
                                <i class="fas fa-save"></i> {{ __('Update Profile') }}
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Change Password Form -->
                <div class="card mt-4">
                    <div class="header"><h2>{{ __('Change Password') }}</h2></div>
                    <div class="body">
                        <form method="POST" action="{{ route('super_admin.profile.password') }}">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>{{ __('Current Password') }}</label>
                                        <input type="password" name="current_password" class="form-control" required>
                                        @error('current_password')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('New Password') }}</label>
                                        <input type="password" name="new_password" class="form-control" required>
                                        @error('new_password')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('Confirm New Password') }}</label>
                                        <input type="password" name="new_password_confirmation" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn text-white" style="background-color: #000000; position: relative; z-index: 999; cursor: pointer;">
                                <i class="fas fa-key"></i> {{ __('Change Password') }}
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Security Question Form -->
                <div class="card mt-4">
                    <div class="header"><h2>{{ __('message.security_question') }} {{ __('message.forgot_password_usage') }}</h2></div>
                    <div class="body">
                        <form method="POST" action="{{ route('super_admin.profile.security.update') }}">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>{{ __('message.security_question') }}</label>
                                        <select name="security_question" class="form-control show-tick" required>
                                            <option value="">{{ __('message.select_question') }}</option>
                                            <option value="What is your pet's name?" {{ (old('security_question', $admin->security_question) == "What is your pet's name?") ? 'selected' : '' }}>What is your pet's name?</option>
                                            <option value="What is your mother's maiden name?" {{ (old('security_question', $admin->security_question) == "What is your mother's maiden name?") ? 'selected' : '' }}>What is your mother's maiden name?</option>
                                            <option value="What was the name of your first school?" {{ (old('security_question', $admin->security_question) == "What was the name of your first school?") ? 'selected' : '' }}>What was the name of your first school?</option>
                                            <option value="What is your favorite city?" {{ (old('security_question', $admin->security_question) == "What is your favorite city?") ? 'selected' : '' }}>What is your favorite city?</option>
                                        </select>
                                        @error('security_question')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>{{ __('message.security_answer') }}</label>
                                        <input type="text" name="security_answer" class="form-control" placeholder="{{ __('message.enter_answer') }}" required>
                                        <small class="text-muted">{{ __('message.answer_hashed_warning') }}</small>
                                        @error('security_answer')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn text-white" style="background-color: #000000; position: relative; z-index: 999; cursor: pointer;">
                                <i class="fas fa-lock"></i> {{ __('message.update_security_question') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>


<style>
.overlay { display: none !important; }
</style>
@endsection
