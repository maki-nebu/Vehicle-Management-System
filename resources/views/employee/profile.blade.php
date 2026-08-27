@extends('layouts.employee')

@section('title', __('message.my_profile'))

@section('content')

    <!-- Minimalist Header -->
    <div class="row align-items-center mb-4">
        <div class="col-md-12">
            <h2 class="mb-0 font-weight-bold" style="color: #1a1a1a; font-size: 24px;">{{ __('message.my_profile') }}</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 mb-0" style="font-size: 13px;">
                    <li class="breadcrumb-item"><a href="{{ route('employee.dashboard') }}" style="color: #64748b; text-decoration: none;"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item active" style="color: #3b82f6; font-weight: 600;">{{ __('message.my_profile') }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="container-fluid">
        @include('layouts.msg')

        <div class="row clearfix">
            <div class="col-lg-4 col-md-12">
                <div class="card profile-card">
                    <div class="body text-center">
                        <div class="profile-image-container">
                            @if($user->profile_photo)
                                <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="Profile" class="profile-image">
                            @else
                                <div class="profile-placeholder-xl">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endif
                        </div>
                        <h4 class="mt-3">{{ $user->name }}</h4>
                        <p class="text-white opacity-75">{{ $user->email }}</p>
                        <p class="text-white opacity-75"><i class="zmdi zmdi-city-alt"></i> {{ $user->company_name }}</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-8 col-md-12">
                <div class="card">
                    <div class="header">
                        <h2><strong>{{ __('message.change_password') }}</strong></h2>
                    </div>
                    <div class="body">
                        <form action="{{ route('employee.profile.update') }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="row clearfix">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>{{ __('message.name') }}</label>
                                        <input type="text" class="form-control" value="{{ $user->name }}" readonly disabled>
                                    </div>
                                    <div class="form-group">
                                        <label>{{ __('message.email') }}</label>
                                        <input type="email" class="form-control" value="{{ $user->email }}" readonly disabled>
                                    </div>
                                    
                                    <hr>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('message.new_password') }}</label>
                                        <input type="password" class="form-control" name="password" required>
                                        @error('password')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('message.confirm_password') }}</label>
                                        <input type="password" class="form-control" name="password_confirmation" required>
                                    </div>
                                </div>

                                <div class="col-md-12 mt-3 text-center">
                                    <button type="submit" class="btn btn-premium">
                                        <i class="zmdi zmdi-check"></i> {{ __('message.update_profile') }}
                                    </button>
                                    <a href="{{ route('employee.dashboard') }}" class="btn btn-default btn-round btn-simple">{{ __('message.cancel') }}</a>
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
                        <form action="{{ route('employee.profile.security.update') }}" method="POST">
                            @csrf
                            <div class="row clearfix">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>{{ __('message.security_question') }}</label>
                                        <select class="form-control" name="security_question" required>
                                            <option value="">{{ __('message.select_question') }}</option>
                                            <option value="What is your pet's name?" {{ $user->security_question == "What is your pet's name?" ? 'selected' : '' }}>{{ __('message.question_pet') }}</option>
                                            <option value="What is your mother's maiden name?" {{ $user->security_question == "What is your mother's maiden name?" ? 'selected' : '' }}>{{ __('message.question_mother') }}</option>
                                            <option value="What was the name of your first school?" {{ $user->security_question == "What was the name of your first school?" ? 'selected' : '' }}>{{ __('message.question_school') }}</option>
                                            <option value="What represents your favorite color?" {{ $user->security_question == "What represents your favorite color?" ? 'selected' : '' }}>{{ __('message.question_color') }}</option>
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
                                <div class="col-md-12 text-center">
                                    <button type="submit" class="btn btn-premium">
                                        <i class="zmdi zmdi-lock"></i> {{ __('message.update_security_question') }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')
<style>
    .profile-card { border-radius: 12px; overflow: hidden; border: none; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
    .profile-card .body { padding: 40px 20px; background: linear-gradient(135deg, #0f172a, #334155); color: #fff; border-bottom: 4px solid #facc15; }
    
    .profile-image-container { position: relative; width: 140px; height: 140px; margin: 0 auto 20px; }
    .profile-image { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; border: 4px solid #facc15; box-shadow: 0 5px 15px rgba(0,0,0,0.3); }
    .profile-placeholder-xl { width: 100%; height: 100%; border-radius: 50%; background: #1e293b; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:60px; color:#facc15; border:4px solid #facc15; }
    
    .profile-card h4 { margin: 15px 0 5px; font-size: 20px; font-weight: 700; color: #fff; text-transform: uppercase; }
    .opacity-75 { opacity: 0.8; }
    
    /* Premium Card Header */
    .card .header {
        background: linear-gradient(135deg, #0f172a, #334155) !important;
        padding: 20px !important;
        border-radius: 12px 12px 0 0 !important;
        margin-bottom: 0 !important;
        border-bottom: 2px solid #facc15 !important;
    }
    .card .header h2 strong, .card .header h2 {
        color: #fff !important;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.5px;
        font-size: 16px;
    }
    
    .form-group label { 
        font-weight: 700; 
        color: #0f172a; 
        margin-bottom: 8px; 
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 0.5px;
    }
    .form-control { border-radius: 8px; border: 1px solid #e2e8f0; padding: 12px 15px; }
    .form-control:focus { border-color: #facc15; box-shadow: 0 0 0 3px rgba(250, 204, 21, 0.1); }
    .form-control:disabled, .form-control[readonly] { background-color: #f8fafc; color: #64748b; }
</style>
@endsection