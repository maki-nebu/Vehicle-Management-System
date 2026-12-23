@extends('layouts.app')

@section('title', 'Forgot Password')

@section('content')
<style>
    .login-page-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        padding: 60px 20px;
        overflow: hidden;
    }
    .login-page-wrapper::before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background-image: url('{{ $setting->carousel_bg_1 ? asset("uploads/Setting/".$setting->carousel_bg_1) : asset("img/carousel-bg-1.jpg") }}');
        background-size: cover;
        background-position: center;
        filter: blur(10px) brightness(0.7);
        z-index: 1;
        transform: scale(1.1);
    }
    .login-card {
        background: rgba(0, 0, 0, 0.95);
        border-radius: 12px;
        box-shadow: 0 25px 50px rgba(0,0,0,0.5);
        overflow: hidden;
        max-width: 450px;
        width: 100%;
        border: 1px solid rgba(212, 175, 55, 0.3);
        position: relative;
        z-index: 2;
        backdrop-filter: blur(10px);
    }
    .card-header-custom {
        background: #000;
        padding: 40px;
        text-align: center;
        border-bottom: 3px solid #d4af37;
    }
    .icon-box {
        width: 80px;
        height: 80px;
        background: #d4af37;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }
    .icon-box i {
        font-size: 35px;
        color: #000;
    }
    .card-header-custom h3 {
        color: #fff;
        font-size: 24px;
        font-weight: 700;
        margin: 0 0 10px 0;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .card-header-custom p {
        color: #aaa;
        margin: 0;
        font-size: 14px;
    }
    .card-body-custom {
        padding: 40px;
        background: #000;
    }
    .form-label {
        font-weight: 700;
        text-transform: uppercase;
        font-size: 13px;
        color: #d4af37;
        letter-spacing: 0.5px;
        margin-bottom: 10px;
    }
    .input-group-custom {
        position: relative;
    }
    .input-icon {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: #666;
        z-index: 10;
    }
    .form-control {
        height: 55px;
        border: 2px solid #333;
        border-radius: 8px;
        padding-left: 50px;
        font-size: 15px;
        transition: 0.3s;
        background: #111;
        color: #fff;
    }
    .form-control:focus {
        border-color: #d4af37;
        box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
        background: #111;
        color: #fff;
    }
    .form-control::placeholder {
        color: #666;
    }
    .btn-login {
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
    }
    .btn-login:hover {
        background: #f1c40f;
        color: #000;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(212, 175, 55, 0.5);
    }
    .card-footer-custom {
        padding: 20px 40px;
        background: #000;
        border-top: 1px solid #333;
    }
    .helper-text {
        color: #aaa;
        font-size: 14px;
    }
    .forgot-link {
        color: #d4af37;
        font-weight: 600;
        text-decoration: none;
        transition: 0.3s;
    }
    .forgot-link:hover {
        color: #f1c40f;
    }
    .custom-alert {
        background: rgba(220, 53, 69, 0.1);
        border: 1px solid #dc3545;
        border-radius: 8px;
        color: #ff6b6b;
        padding: 15px;
        margin-bottom: 20px;
    }
</style>

<div class="login-page-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5 col-xl-4">
                <div class="login-card">
                    <div class="card-header-custom">
                        <div class="icon-box">
                            <i class="fa fa-key"></i>
                        </div>
                        <h3>{{ __('message.recover_password') }}</h3>
                        <p class="text-muted">{{ __('message.enter_email_desc') }}</p>
                    </div>
                    
                    <div class="card-body-custom">
                        @if(session('error'))
                            <div class="alert alert-danger custom-alert">
                                <i class="fa fa-exclamation-circle me-2"></i> {{ session('error') }}
                            </div>
                        @endif

                        @if(session('success'))
                            <div class="alert alert-success" style="background: rgba(40, 167, 69, 0.1); border: 1px solid #28a745; border-radius: 8px; color: #4caf50; padding: 15px; margin-bottom: 20px;">
                                <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ $company_name ? route('company.security.identify.submit', ['company_name' => $company_name]) : route('security.identify.submit') }}" method="POST">
                            @csrf
                            <div class="form-group mb-4">
                                <label class="form-label">{{ __('message.email_address') }}</label>
                                <div class="input-group-custom">
                                    <span class="input-icon"><i class="fa fa-envelope"></i></span>
                                    <input type="email" class="form-control" name="email" placeholder="{{ __('message.enter_email_placeholder') }}" required autofocus>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-login w-100">
                                {{ __('message.send_reset_link') }} <i class="fa fa-paper-plane ms-2"></i>
                            </button>
                        </form>
                    </div>

                    <div class="card-footer-custom text-center">
                        <span class="helper-text">{{ __('message.back_to_login') }} 
                            <a href="{{ $company_name ? route('company.login', ['company_name' => $company_name]) : route('login') }}" class="forgot-link">{{ __('message.login') }}</a>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
