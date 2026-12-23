@extends('layouts.interface')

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
        background: rgba(255, 255, 255, 0.95);
        border-radius: 12px;
        box-shadow: 0 25px 50px rgba(0,0,0,0.3);
        overflow: hidden;
        width: 100%;
        max-width: 450px;
        border: none;
        position: relative;
        z-index: 2;
        backdrop-filter: blur(5px);
    }
    .login-card-header {
        background: var(--brand-green, #1a1a2e); 
        padding: 40px;
        text-align: center;
        border-bottom: 5px solid var(--brand-gold, #f1c40f); 
    }
    .company-badge {
        background: rgba(255,255,255,0.1);
        color: #fff;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        display: inline-block;
        margin-bottom: 15px;
        border: 1px solid rgba(255,255,255,0.2);
    }
    .login-card-header i {
        font-size: 30px;
        color: var(--brand-gold, #f1c40f);
        margin-bottom: 10px;
        display: block;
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
    }
    .form-label-premium {
        font-weight: 700;
        text-transform: uppercase;
        font-size: 13px;
        color: #555;
        letter-spacing: 0.5px;
        margin-bottom: 10px;
    }
    .form-control-premium {
        height: 55px;
        border: 2px solid #eee;
        border-radius: 8px;
        padding-left: 20px;
        font-size: 15px;
        transition: 0.3s;
    }
    .form-control-premium:focus {
        border-color: var(--brand-green, #1a1a2e);
        box-shadow: none;
    }
    .btn-login-premium {
        background: var(--brand-green, #1a1a2e);
        color: var(--brand-gold, #f1c40f);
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
        background: #1e4038;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(39, 84, 73, 0.3);
    }
    .forgot-link-premium {
        color: var(--brand-green, #1a1a2e);
        font-weight: 600;
        text-decoration: none;
        font-size: 14px;
        transition: 0.3s;
    }
    .forgot-link-premium:hover {
        color: var(--brand-gold, #f1c40f);
    }
    .btn-password-toggle {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: var(--brand-green, #1a1a2e);
        cursor: pointer;
        padding: 5px 10px;
        font-size: 18px;
        transition: 0.3s;
    }
    .btn-password-toggle:hover {
        color: var(--brand-gold, #f1c40f);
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
        background-color: var(--brand-green, #1a1a2e);
        border-color: var(--brand-green, #1a1a2e);
    }
    .form-check-label {
        cursor: pointer;
    }
</style>

<div class="login-section animated fadeIn">
    <div class="login-card-premium">
        <div class="login-card-header">
            <div class="company-badge">{{ strtoupper($company_name) }}</div>
            <i class="fa fa-user-circle"></i>
            <h3>{{ __('message.employee_portal') }}</h3>
        </div>

        <div class="login-card-body">
            <form action="{{ route('company.login.submit', ['company_name' => $company_name]) }}" method="post">
                @csrf
                <input type="hidden" name="login_type" value="staff">
                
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
                    <a href="{{ route('company.security.identify', ['company_name' => $company_name]) }}" class="forgot-link-premium">{{ __('message.forgot_password') }}?</a>
                </div>

                <button type="submit" class="btn btn-login-premium">
                    {{ __('message.login') }} <i class="fa fa-arrow-right ms-2"></i>
                </button>
            </form>

            <div class="mt-4 pt-4 text-center border-top">
                <p class="text-muted small mb-0">
                    &copy; {{ date('Y') }} {{ strtoupper($company_name) }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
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
@endpush
