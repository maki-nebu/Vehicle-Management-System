@extends('layouts.app')

@section('title', __('message.login'))

@section('content')
<style>
    .login-section {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        padding: 60px 20px;
        overflow: hidden;
    }
    .login-section::before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background-image: url('{{ $setting->carousel_bg_1 ? asset("uploads/Setting/".$setting->carousel_bg_1) : asset("img/carousel-bg-1.jpg") }}');
        background-size: cover;
        background-position: center;
        filter: blur(10px) brightness(0.8);
        z-index: 1;
        transform: scale(1.1);
    }
    .login-card-premium {
        background: rgba(0, 0, 0, 0.95);
        border-radius: 12px;
        box-shadow: 0 25px 50px rgba(0,0,0,0.5);
        overflow: hidden;
        width: 100%;
        max-width: 450px;
        border: 1px solid rgba(212, 175, 55, 0.3);
        position: relative;
        z-index: 2;
        backdrop-filter: blur(10px);
    }
    .login-card-header {
        background: #000;
        padding: 40px;
        text-align: center;
        border-bottom: 3px solid #d4af37;
    }
    .login-card-header i {
        font-size: 40px;
        color: #d4af37;
        margin-bottom: 15px;
    }
    .login-card-header h3 {
        color: #fff;
        font-size: 24px;
        font-weight: 700;
        margin: 0;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .login-card-body {
        padding: 40px;
        background: #000;
    }
    .form-label-premium {
        font-weight: 700;
        text-transform: uppercase;
        font-size: 13px;
        color: #d4af37;
        letter-spacing: 0.5px;
        margin-bottom: 10px;
    }
    .form-control-premium {
        height: 55px;
        border: 2px solid #333;
        border-radius: 8px;
        padding-left: 20px;
        font-size: 15px;
        transition: 0.3s;
        background: #111;
        color: #fff;
    }
    .form-control-premium:focus {
        border-color: #d4af37;
        box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
        background: #111;
        color: #fff;
    }
    .form-control-premium::placeholder {
        color: #666;
    }
    .btn-login-premium {
        background: #d4af37;
        color: #000;
        height: 55px;
        border-radius: 8px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 15px;
        border: none;
        transition: 0.3s;
        width: 100%;
        margin-top: 10px;
    }
    .btn-login-premium:hover {
        background: #f1c40f;
        color: #000;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(212, 175, 55, 0.5);
    }
    .forgot-link-premium {
        color: #d4af37;
        font-weight: 600;
        text-decoration: none;
        font-size: 14px;
        transition: 0.3s;
    }
    .forgot-link-premium:hover {
        color: #f1c40f;
    }
    .form-check-label {
        color: #aaa !important;
    }
    .text-muted {
        color: #aaa !important;
    }
    .border-top {
        border-top-color: #333 !important;
    }
    .btn-password-toggle {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #d4af37;
        cursor: pointer;
        padding: 5px 10px;
        font-size: 18px;
        transition: 0.3s;
    }
    .btn-password-toggle:hover {
        color: #f1c40f;
    }
    .btn-password-toggle:focus {
        outline: none;
    }
    .form-check-input {
        cursor: pointer;
        width: 18px;
        height: 18px;
    }
    .form-check-input:checked {
        background-color: #d4af37;
        border-color: #d4af37;
    }
    .form-check-label {
        cursor: pointer;
    }
</style>

<div class="login-section animated fadeIn">
    <div class="login-card-premium">
        <div class="login-card-header">
            <i class="fa fa-car-side"></i>
            <h3>{{ __('message.login') }}</h3>
            <p class="text-white-50 small mb-0">{{ __('message.comprehensive_vms_desc') }}</p>
        </div>

        <div class="login-card-body">
            <form action="{{ route('do.login') }}" method="post">
                @csrf
                <input type="hidden" name="login_type" value="admin">
                
                <div class="form-group mb-4">
                    <label class="form-label-premium">{{ __('message.email') }}</label>
                    <input type="email" name="email" class="form-control form-control-premium" placeholder="{{ __('message.enter_email_placeholder') }}" required autofocus>
                </div>

                <div class="form-group mb-4">
                    <label class="form-label-premium">{{ __('message.password') }}</label>
                    <div class="position-relative">
                        <input type="password" name="password" id="password" class="form-control form-control-premium" placeholder="{{ __('message.enter_password_placeholder') }}" required>
                        <button type="button" class="btn-password-toggle" onclick="togglePassword('password', this)">
                            <i class="fa fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember" name="remember">
                        <label class="form-check-label text-muted small" for="remember">{{ __('message.remember_me') }}</label>
                    </div>
                    <a href="{{ route('security.identify') }}" class="forgot-link-premium">{{ __('message.forgot_password') }}?</a>
                </div>

                <button type="submit" class="btn btn-login-premium">
                    {{ __('message.login') }} <i class="fa fa-arrow-right ms-2"></i>
                </button>
            </form>

            <div class="mt-4 pt-4 text-center border-top">
                <p class="text-muted small mb-0">
                    {{ __('message.dont_have_account') }} 
                    <a href="{{ route('request.form') }}" class="fw-bold text-decoration-none" style="color: #275449;">{{ __('message.register_now') }}</a>
                </p>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script>
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);
        const icon = button.querySelector('i');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
@endsection
