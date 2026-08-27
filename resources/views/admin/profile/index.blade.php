@extends('layouts.admin')

@section('title', __('message.profile') ?? 'Profile')

@section('content')
    <div class="container-fluid" style="padding-top: 10px;">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="container-fluid">
        <div class="row clearfix">
            <!-- Profile Image & Basic Info -->
            <div class="col-lg-4 col-md-12">
                <div class="card">
                    <div class="body text-center">
                        <div class="profile-image mb-3">
                            @if(Auth::user()->profile_photo)
                                <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" 
                                     alt="Profile" 
                                     class="rounded-circle shadow" 
                                     style="width: 150px; height: 150px; object-fit: cover; border: 5px solid #000000;">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=facc15&color=1e293b&size=150" 
                                     alt="Profile" 
                                     class="rounded-circle shadow" 
                                     style="width: 150px; height: 150px; object-fit: cover; border: 5px solid #000000;">
                            @endif
                        </div>
                        <h4 class="mt-3 mb-1">{{ Auth::user()->name }}</h4>
                        <p class="text-muted">{{ Auth::user()->email }}</p>
                        <span class="badge badge-warning text-dark" style="background-color: #facc15; font-weight: 700;">{{ __('message.admin') ?? 'Admin' }}</span>

                        <!-- Upload Image Form -->
                        <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="mt-4">
                            @csrf
                            @method('PUT')
                            <div class="form-group">
                                <label class="btn btn-sm text-white" style="background-color: #000000; cursor: pointer;">
                                    <i class="fas fa-camera"></i> {{ __('Change Photo') }}
                                    <input type="file" name="profile_photo" accept="image/*" style="display: none;" onchange="this.form.submit()">
                                </label>
                            </div>
                            @error('profile_photo')<small class="text-danger">{{ $message }}</small>@enderror
                        </form>
                    </div>
                </div>
            </div>

            <!-- Edit Profile & Password -->
            <div class="col-lg-8 col-md-12">
                <!-- Edit Profile Info -->
                <div class="card">
                    <div class="header">
                        <h2><strong>{{ __('Account Details') }}</strong></h2>
                    </div>
                    <div class="body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold text-dark">{{ __('message.name') ?? 'Full Name' }}</label>
                                    <input type="text" class="form-control bg-light" value="{{ Auth::user()->name }}" readonly>
                                    <small class="text-muted">Contact super admin to change Name.</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold text-dark">{{ __('message.email') ?? 'Email Address' }}</label>
                                    <input type="email" class="form-control bg-light" value="{{ Auth::user()->email }}" readonly>
                                    <small class="text-muted">Contact super admin to change Email.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Change Password Form -->
                <div class="card mt-4">
                    <div class="header">
                        <h2><strong>{{ __('message.change_password') ?? 'Change Password' }}</strong></h2>
                    </div>
                    <div class="body">
                        <form method="POST" action="{{ route('admin.profile.update') }}">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('message.new_password') ?? 'New Password' }}</label>
                                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                                        @error('password')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('message.confirm_password') ?? 'Confirm New Password' }}</label>
                                        <input type="password" name="password_confirmation" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn text-white" style="background-color: #000000; border: none; padding: 10px 20px;">
                                <i class="fas fa-key"></i> {{ __('message.change_password') ?? 'Change Password' }}
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Security Question Form -->
                <div class="card mt-4">
                    <div class="header">
                        <h2><strong>{{ __('message.security_question') }}</strong> <small>{{ __('message.forgot_password_usage') }}</small></h2>
                    </div>
                    <div class="body">
                        <form method="POST" action="{{ route('admin.security.update') }}">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>{{ __('message.security_question') }}</label>
                                        <select name="security_question" class="form-control show-tick" required>
                                            <option value="">{{ __('message.select_question') }}</option>
                                            <option value="What is your pet's name?" {{ (Auth::user()->security_question == "What is your pet's name?") ? 'selected' : '' }}>What is your pet's name?</option>
                                            <option value="What is your mother's maiden name?" {{ (Auth::user()->security_question == "What is your mother's maiden name?") ? 'selected' : '' }}>What is your mother's maiden name?</option>
                                            <option value="What was the name of your first school?" {{ (Auth::user()->security_question == "What was the name of your first school?") ? 'selected' : '' }}>What was the name of your first school?</option>
                                            <option value="What is your favorite city?" {{ (Auth::user()->security_question == "What is your favorite city?") ? 'selected' : '' }}>What is your favorite city?</option>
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
                            <button type="submit" class="btn text-white" style="background-color: #000000; border: none; padding: 10px 20px;">
                                <i class="fas fa-lock"></i> {{ __('message.update_security_question') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
<style>
    .card {
        border-radius: 10px;
        border: none;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    .card .header {
        padding: 20px 20px 0;
    }
    .form-control {
        border-radius: 6px;
        border: 1px solid #e2e8f0;
        height: 45px;
    }
    .form-control:focus {
        border-color: #000;
        box-shadow: none;
    }
    .btn {
        border-radius: 6px;
        font-weight: 600;
        transition: all 0.3s;
    }
    .btn:hover {
        opacity: 0.8;
        transform: translateY(-1px);
    }
    .badge {
        font-size: 13px;
        padding: 8px 15px;
        border-radius: 20px;
    }
    .alert {
        border-radius: 10px;
        font-weight: 600;
        border: none;
    }
</style>
@endsection
