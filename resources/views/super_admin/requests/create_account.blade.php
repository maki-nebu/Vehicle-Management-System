@extends('layouts.super')

@section('title', __('Create Bureau Account'))

@section('content')

<div class="create-account-wrapper">
    <div class="container py-5 d-flex align-items-center justify-content-center" style="min-height: calc(100vh - 110px);">
        <div class="card premium-form-card shadow-lg" style="width: 100%; max-width: 700px; border: none; border-radius: 20px; overflow: hidden; background: #fff;">
            <div class="card-header-styled px-4 py-5" style="background: #0f172a; position: relative; text-align: center;">
                <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(rgba(15, 23, 42, 0.9), rgba(15, 23, 42, 0.9)), url('https://www.transparenttextures.com/patterns/carbon-fibre.png');"></div>
                <h2 class="position-relative" style="color: #facc15; font-size: 28px; font-weight: 800; margin: 0; text-transform: uppercase; letter-spacing: 2px;">
                    <i class="fas fa-user-shield mr-2"></i> {{ __('message.create_bureau_account') }}
                </h2>
                <p class="text-white-50 mt-2 mb-0 position-relative" style="font-size: 14px; letter-spacing: 1px;">Finalize bureau activation and credentials</p>
            </div>
            
            <div class="card-body p-4 p-md-5">
                <form method="POST" action="{{ route('super_admin.requests.storeAccount', ['id' => $request->id]) }}" class="admin-form">
                    @csrf

                    @if ($errors->any())
                        <div class="alert alert-admin alert-admin-error mb-4" style="background: #fff1f2; border-left: 5px solid #e11d48; border-radius: 12px; color: #9f1239; padding: 15px 20px;">
                            <strong class="d-block mb-1"><i class="fas fa-exclamation-circle mr-2"></i> Validation Errors</strong>
                            <ul class="mb-0 pl-4 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-admin alert-admin-success mb-4" style="background: #f0fdf4; border-left: 5px solid #10b981; border-radius: 12px; color: #065f46; padding: 15px 20px;">
                            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                        </div>
                    @endif

                    <div class="row">
                        <!-- Bureau Name -->
                        <div class="col-md-12">
                            <div class="form-group mb-4">
                                <label class="premium-label">{{ __('message.bureau_name') }}</label>
                                <div class="premium-input-wrapper">
                                    <div class="premium-input-icon"><i class="fas fa-building"></i></div>
                                    <input type="text" class="form-control premium-control readonly-control" value="{{ $request->company_name }}" readonly>
                                </div>
                            </div>
                        </div>

                        <!-- Admin Name -->
                        <div class="col-md-12">
                            <div class="form-group mb-4">
                                <label class="premium-label">{{ __('message.admin_name') }}</label>
                                <div class="premium-input-wrapper">
                                    <div class="premium-input-icon"><i class="fas fa-id-badge"></i></div>
                                    <input type="text" name="name" class="form-control premium-control" value="{{ $request->admin_name }}" required placeholder="Enter administrator name">
                                </div>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="col-md-12">
                            <div class="form-group mb-4">
                                <label class="premium-label">{{ __('message.login_id_email') }}</label>
                                <div class="premium-input-wrapper">
                                    <div class="premium-input-icon"><i class="fas fa-at"></i></div>
                                    <input type="email" class="form-control premium-control readonly-control" value="{{ $request->company_email }}" readonly>
                                    <input type="hidden" name="email" value="{{ $request->company_email }}">
                                </div>
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="col-md-12">
                            <div class="form-group mb-4">
                                <label class="premium-label">{{ __('message.password') }}</label>
                                <div class="premium-input-wrapper password-wrapper">
                                    <div class="premium-input-icon"><i class="fas fa-lock"></i></div>
                                    <input type="text" name="password" id="password_field" class="form-control premium-control password-control" value="{{ old('password', Str::random(10)) }}" required>
                                    <button type="button" class="password-refresh-btn" onclick="document.getElementById('password_field').value = Math.random().toString(36).slice(-10);"><i class="fas fa-sync-alt"></i></button>
                                </div>
                                <div class="mt-2 pl-1 d-flex align-items-center">
                                    <i class="fas fa-info-circle text-primary mr-2" style="font-size: 12px;"></i>
                                    <span class="text-muted small" style="font-size: 11px;">Password will be sent to the admin via email automatically</span>
                                </div>
                            </div>
                        </div>

                        <!-- Welcome Message -->
                        <div class="col-md-12">
                            <div class="form-group mb-4">
                                <label class="premium-label">{{ __('message.welcome_message_optional') }}</label>
                                <div class="premium-input-wrapper align-items-start">
                                    <div class="premium-input-icon mt-3"><i class="fas fa-pen-nib"></i></div>
                                    <textarea name="message" class="form-control premium-control" rows="4" placeholder="Add a personalized welcome message for the new bureau administrator...">{{ old('message', 'Welcome to our Vehicle Management System! Your bureau account has been successfully activated. You can now log in and begin managing your fleet operations using the credentials provided below.') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="form-actions mt-5 d-flex flex-column flex-md-row gap-3">
                        <a href="{{ route('super_admin.requests.index') }}" class="btn cancel-btn">
                            <i class="fas fa-times-circle mr-2"></i> {{ __('message.cancel') }}
                        </a>
                        
                        <button type="submit" name="action" value="create_and_send" class="btn submit-btn">
                            <i class="fas fa-plus-circle mr-2"></i> {{ __('message.create_and_send_email') }}
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<style>
/* Layout Resets */
.overlay { display: none !important; }
.create-account-wrapper { background-color: #f8fafc; min-height: calc(100vh - 70px); }

/* Premium Label */
.premium-label {
    display: block;
    font-size: 11px;
    font-weight: 800;
    color: #475569;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    margin-bottom: 8px;
    margin-left: 5px;
}

/* Premium Input Wrapper */
.premium-input-wrapper {
    position: relative;
    display: flex !important;
    align-items: center !important;
}

/* Premium Input Icon */
.premium-input-icon {
    position: absolute !important;
    left: 20px !important;
    width: 25px !important;
    height: 100% !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    color: #94a3b8 !important;
    font-size: 18px !important;
    z-index: 20 !important;
    pointer-events: none !important;
}

/* Premium Form Control */
.premium-control {
    width: 100% !important;
    height: 60px !important;
    background: #fff !important;
    border: 2px solid #e2e8f0 !important;
    border-radius: 16px !important;
    padding: 0 15px 0 65px !important; /* OVERRIDE GLOBAL PADDING */
    font-size: 15px !important;
    font-weight: 600 !important;
    color: #1e293b !important;
    transition: all 0.3s ease !important;
}

.premium-control:focus {
    border-color: #facc15 !important;
    background: #fff !important;
    box-shadow: 0 10px 20px rgba(250, 204, 21, 0.1) !important;
    outline: none !important;
}

textarea.premium-control {
    padding: 15px 15px 15px 65px !important;
    height: auto !important;
    min-height: 100px !important;
}

/* Readonly Styling */
.readonly-control {
    background: #f8fafc !important;
    border-color: #f1f5f9 !important;
    color: #64748b !important;
    cursor: default !important;
}

/* Password Specific */
.password-refresh-btn {
    position: absolute !important;
    right: 15px !important;
    width: 40px !important;
    height: 40px !important;
    border-radius: 12px !important;
    border: none !important;
    background: #f1f5f9 !important;
    color: #64748b !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer !important;
    transition: all 0.2s !important;
    z-index: 21 !important;
}

.password-refresh-btn:hover {
    background: #e2e8f0 !important;
    color: #0f172a !important;
}

/* Actions */
.submit-btn {
    flex: 2;
    height: 60px !important;
    background: linear-gradient(135deg, #facc15 0%, #eab308 100%) !important;
    border: none !important;
    border-radius: 16px !important;
    color: #0f172a !important;
    font-weight: 800 !important;
    text-transform: uppercase !important;
    letter-spacing: 1px !important;
    box-shadow: 0 10px 30px rgba(250, 204, 21, 0.3) !important;
}

.submit-btn:hover {
    transform: translateY(-3px) !important;
    box-shadow: 0 15px 40px rgba(250, 204, 21, 0.4) !important;
}

.cancel-btn {
    flex: 1;
    height: 60px !important;
    background: #fff !important;
    border: 2px solid #e2e8f0 !important;
    border-radius: 16px !important;
    color: #64748b !important;
    font-weight: 700 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    text-decoration: none !important;
}

/* Animation */
.premium-form-card {
    animation: fadeInUp 0.7s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(40px); }
    to { opacity: 1; transform: translateY(0); }
}

.premium-input-wrapper:focus-within .premium-input-icon {
    color: #facc15 !important;
}
</style>
@endsection
