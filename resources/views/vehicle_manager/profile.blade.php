@extends('layouts.vehicle_manager')

@section('title', __('message.my_profile'))

@section('content')

    <!-- Minimalist Header -->
    <div class="row align-items-center mb-4">
        <div class="col-md-12">
            <h2 class="mb-0 font-weight-bold" style="color: #1a1a1a; font-size: 24px;">{{ __('message.my_profile') }}</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 mb-0" style="font-size: 13px;">
                    <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.dashboard') }}" style="color: #64748b; text-decoration: none;"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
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
                            @if(Auth::guard('vehicle_manager')->user()->profile_photo)
                                @php
                                    $userImage = Auth::guard('vehicle_manager')->user()->profile_photo;
                                    $isPath = false;
                                    
                                    // Check if it's a valid string path (not binary data)
                                    if (is_string($userImage) && strlen($userImage) < 255) {
                                        $isPath = true;
                                    }
                                @endphp

                                @if($isPath)
                                    @php
                                        // Determine correct asset path
                                        $finalUrl = $userImage;
                                        // If it doesn't start with standard prefixes, assume it's in storage
                                        if (!\Illuminate\Support\Str::startsWith($userImage, ['img/', 'http', 'https', 'data:'])) {
                                             if (!\Illuminate\Support\Str::startsWith($userImage, 'storage/')) {
                                                 $finalUrl = 'storage/' . $userImage;
                                             }
                                        }
                                    @endphp
                                    <img src="{{ asset($finalUrl) }}" alt="Profile" class="profile-image" onerror="this.onerror=null; this.src='{{ asset('img/default_profile.png') }}';">
                                    <div class="profile-placeholder-xl" style="display: none;">
                                        {{ strtoupper(substr(Auth::guard('vehicle_manager')->user()->name, 0, 1)) }}
                                    </div>
                                @else
                                    {{-- Display blob data as base64 image --}}
                                    <img src="data:image/jpeg;base64,{{ base64_encode($userImage) }}" alt="Profile" class="profile-image" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="profile-placeholder-xl" style="display: none;">
                                        {{ strtoupper(substr(Auth::guard('vehicle_manager')->user()->name, 0, 1)) }}
                                    </div>
                                @endif
                            @else
                                <div class="profile-placeholder-xl">
                                    {{ strtoupper(substr(Auth::guard('vehicle_manager')->user()->name, 0, 1)) }}
                                </div>
                            @endif
                        </div>
                        <h4 class="mt-3">{{ Auth::guard('vehicle_manager')->user()->name }}</h4>
                        <p class="text-white opacity-75">{{ Auth::guard('vehicle_manager')->user()->email }}</p>
                        <p class="text-white opacity-75"><i class="zmdi zmdi-city-alt"></i> {{ Auth::guard('vehicle_manager')->user()->company_name }}</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-8 col-md-12">
                <div class="card">
                    <div class="header">
                        <h2><strong>{{ __('message.change_password') }}</strong></h2>
                    </div>
                    <div class="body">
                        <form action="{{ route('vehicle_manager.profile.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            
                            <div class="row clearfix">
                                <div class="col-md-12">
                                    <!-- Profile photo upload removed -->

                                    <div class="form-group">
                                        <label>{{ __('message.name') }}</label>
                                        <input type="text" class="form-control" value="{{ Auth::guard('vehicle_manager')->user()->name }}" readonly disabled>
                                    </div>
                                    <div class="form-group">
                                        <label>{{ __('message.email') }}</label>
                                        <input type="email" class="form-control" value="{{ Auth::guard('vehicle_manager')->user()->email }}" readonly disabled>
                                    </div>
                                    
                                    <hr>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('message.new_password') }}</label>
                                        <input type="password" class="form-control" name="password">
                                        @error('password')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('message.confirm_password') }}</label>
                                        <input type="password" class="form-control" name="password_confirmation">
                                    </div>
                                </div>

                                <div class="col-md-12 mt-3 text-center">
                                    <button type="submit" class="btn btn-premium">
                                        <i class="zmdi zmdi-check"></i> {{ __('message.update_profile') }}
                                    </button>
                                    <a href="{{ route('vehicle_manager.dashboard') }}" class="btn btn-default btn-round btn-simple">{{ __('message.cancel') }}</a>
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
                        <form action="{{ route('vehicle_manager.profile.security.update') }}" method="POST">
                            @csrf
                            <div class="row clearfix">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>{{ __('message.security_question') }}</label>
                                        <select class="form-control" name="security_question" required>
                                            <option value="">{{ __('message.select_question') }}</option>
                                            <option value="What is your pet's name?" {{ Auth::guard('vehicle_manager')->user()->security_question == "What is your pet's name?" ? 'selected' : '' }}>{{ __('message.question_pet') }}</option>
                                            <option value="What is your mother's maiden name?" {{ Auth::guard('vehicle_manager')->user()->security_question == "What is your mother's maiden name?" ? 'selected' : '' }}>{{ __('message.question_mother') }}</option>
                                            <option value="What was the name of your first school?" {{ Auth::guard('vehicle_manager')->user()->security_question == "What was the name of your first school?" ? 'selected' : '' }}>{{ __('message.question_school') }}</option>
                                            <option value="What represents your favorite color?" {{ Auth::guard('vehicle_manager')->user()->security_question == "What represents your favorite color?" ? 'selected' : '' }}>{{ __('message.question_color') }}</option>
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
    /* Updated black gradient for Content Manager */
    .profile-card .body { padding: 40px 20px; background: linear-gradient(135deg, #000000, #1a1a1a); color: #fff; border-bottom: 4px solid #3b82f6; }
    
    .profile-image-container { position: relative; width: 140px; height: 140px; margin: 0 auto 20px; }
    .profile-image { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; border: 4px solid #3b82f6; box-shadow: 0 5px 15px rgba(0,0,0,0.3); }
    .profile-placeholder-xl { width: 100%; height: 100%; border-radius: 50%; background: #1e293b; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:60px; color:#3b82f6; border:4px solid #3b82f6; }
    
    .profile-card h4 { margin: 15px 0 5px; font-size: 20px; font-weight: 700; color: #fff; text-transform: uppercase; }
    .opacity-75 { opacity: 0.8; }
    
    /* Premium Card Header */
    .card .header {
        background: linear-gradient(135deg, #000000, #1a1a1a) !important;
        padding: 20px !important;
        border-radius: 12px 12px 0 0 !important;
        margin-bottom: 0 !important;
        border-bottom: 2px solid #3b82f6 !important;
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
    .form-control:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); }
    .form-control:disabled, .form-control[readonly] { background-color: #f8fafc; color: #64748b; }

    .btn-premium {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
        border: none;
        padding: 12px 30px;
        border-radius: 50px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
    }
    .btn-premium:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
        color: #fff;
    }

    /* Custom File Upload Styling */
    .custom-file-label {
        border-radius: 8px;
        border: 2px dashed #cbd5e1;
        padding: 12px 15px;
        background: #f8fafc;
        cursor: pointer;
        transition: all 0.3s;
    }
    .custom-file-label:hover {
        border-color: #3b82f6;
        background: #eff6ff;
    }
    .custom-file-label::after {
        content: "Browse";
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
        border-radius: 6px;
        padding: 8px 20px;
        font-weight: 600;
        border: none;
    }
    .custom-file-input:focus ~ .custom-file-label {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
</style>

<script>
    // Update file input label with selected filename
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('profilePhoto');
        if (fileInput) {
            fileInput.addEventListener('change', function(e) {
                const fileName = e.target.files[0]?.name || 'Choose file';
                const label = document.querySelector('.custom-file-label');
                if (label) {
                    label.textContent = fileName;
                }
            });
        }
    });
</script>
@endsection
