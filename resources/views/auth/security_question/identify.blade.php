@extends('layouts.app')

@section('title', 'Forgot Password')

@section('content')
<style>
    .recovery-section {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        padding: 60px 20px;
        overflow: hidden;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .recovery-section::before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background-image: url('{{ isset($setting) && $setting->carousel_bg_1 ? asset("uploads/Setting/".$setting->carousel_bg_1) : asset("img/carousel-bg-1.jpg") }}');
        background-size: cover;
        background-position: center;
        filter: blur(10px) brightness(0.7);
        z-index: 1;
        transform: scale(1.1);
    }
    
    /* SUPER ADMIN - BLACK THEME */
    .recovery-card.super-admin {
        background: rgba(18, 18, 18, 0.98);
        border: 1px solid rgba(241, 196, 15, 0.3);
    }
    .recovery-card.super-admin .recovery-card-header {
        background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
    }
    .recovery-card.super-admin .icon-box-recovery {
        background: rgba(241, 196, 15, 0.15);
        border: 3px solid #f1c40f;
        color: #f1c40f;
    }
    .recovery-card.super-admin .recovery-card-body {
        background: rgba(18, 18, 18, 0.98);
    }
    .recovery-card.super-admin .form-label-recovery {
        color: #f1c40f;
    }
    .recovery-card.super-admin .input-icon-recovery {
        color: #f1c40f;
    }
    .recovery-card.super-admin .form-control-recovery {
        border: 2px solid #444;
        background: rgba(40, 40, 40, 0.8);
        color: #fff;
    }
    .recovery-card.super-admin .form-control-recovery::placeholder {
        color: #999;
    }
    .recovery-card.super-admin .form-control-recovery:focus {
        border-color: #f1c40f;
        box-shadow: 0 0 0 0.2rem rgba(241, 196, 15, 0.25);
        background: rgba(50, 50, 50, 0.9);
        color: #fff;
    }
    .recovery-card.super-admin .btn-recovery {
        background: linear-gradient(135deg, #f1c40f 0%, #f39c12 100%);
        color: #000;
    }
    .recovery-card.super-admin .btn-recovery:hover {
        background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
    }
    .recovery-card.super-admin .recovery-footer {
        background: rgba(30, 30, 30, 0.95);
        border-top: 1px solid #444;
    }
    .recovery-card.super-admin .helper-text {
        color: #ccc;
    }
    .recovery-card.super-admin .recovery-link {
        color: #f1c40f;
    }
    .recovery-card.super-admin .recovery-link:hover {
        color: #fff;
    }
    .recovery-card.super-admin .alert-custom-recovery {
        border: 1px solid rgba(231, 76, 60, 0.5);
        background: rgba(231, 76, 60, 0.2);
        color: #ff6b6b;
    }
    
    /* ADMIN/COMPANY - CREAM THEME */
    .recovery-card.company-admin {
        background: #faf8f3;
        border: 2px solid #e8dcc8;
    }
    .recovery-card.company-admin .recovery-card-header {
        background: linear-gradient(135deg, #275449 0%, #1e4038 100%);
    }
    .recovery-card.company-admin .icon-box-recovery {
        background: rgba(241, 196, 15, 0.2);
        border: 3px solid #f1c40f;
        color: #f1c40f;
    }
    .recovery-card.company-admin .recovery-card-body {
        background: #faf8f3;
    }
    .recovery-card.company-admin .form-label-recovery {
        color: #5a4a3a;
    }
    .recovery-card.company-admin .input-icon-recovery {
        color: #275449;
    }
    .recovery-card.company-admin .form-control-recovery {
        border: 2px solid #e8dcc8;
        background-color: #fff;
        color: #2c3e50;
    }
    .recovery-card.company-admin .form-control-recovery:focus {
        border-color: #275449;
        box-shadow: 0 0 0 0.2rem rgba(39, 84, 73, 0.15);
        background-color: #fff;
    }
    .recovery-card.company-admin .btn-recovery {
        background: #275449;
        color: #fff;
    }
    .recovery-card.company-admin .btn-recovery:hover {
        background: #1e4038;
    }
    .recovery-card.company-admin .recovery-footer {
        background: #faf8f3;
        border-top: 1px solid #e8dcc8;
    }
    .recovery-card.company-admin .helper-text {
        color: #6a5a4a;
    }
    .recovery-card.company-admin .recovery-link {
        color: #275449;
    }
    .recovery-card.company-admin .recovery-link:hover {
        color: #f1c40f;
    }
    .recovery-card.company-admin .alert-custom-recovery {
        border: 2px solid rgba(231, 76, 60, 0.3);
        background: rgba(231, 76, 60, 0.1);
        color: #c0392b;
    }
    
    /* BASE STYLES */
    .recovery-card {
        border-radius: 16px;
        box-shadow: 0 25px 50px rgba(0,0,0,0.3);
        overflow: hidden;
        width: 100%;
        max-width: 480px;
        position: relative;
        z-index: 2;
    }
    .recovery-card-header {
        padding: 50px 40px;
        text-align: center;
        position: relative;
    }
    .recovery-card-header::after {
        content: "";
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, #f1c40f 0%, #f39c12 100%);
    }
    .icon-box-recovery {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 36px;
        box-shadow: 0 8px 20px rgba(241, 196, 15, 0.3);
    }
    .recovery-card-header h3 {
        color: #fff;
        font-size: 28px;
        font-weight: 800;
        margin: 0 0 10px 0;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .recovery-card-header p {
        color: rgba(255, 255, 255, 0.8);
        margin: 0;
        font-size: 15px;
    }
    .recovery-card-body {
        padding: 40px;
    }
    .form-label-recovery {
        font-weight: 700;
        text-transform: uppercase;
        font-size: 13px;
        letter-spacing: 0.5px;
        margin-bottom: 10px;
        display: block;
    }
    .input-group-recovery {
        position: relative;
        margin-bottom: 25px;
    }
    .input-icon-recovery {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 18px;
        z-index: 10;
    }
    .form-control-recovery {
        height: 60px;
        padding-left: 55px;
        padding-right: 20px;
        border-radius: 12px;
        font-size: 16px;
        transition: all 0.3s;
        width: 100%;
    }
    .form-control-recovery:focus {
        outline: none;
    }
    .btn-recovery {
        height: 60px;
        border-radius: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        font-size: 16px;
        border: none;
        transition: all 0.3s;
        width: 100%;
        box-shadow: 0 6px 20px rgba(39, 84, 73, 0.3);
    }
    .btn-recovery:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(39, 84, 73, 0.4);
    }
    .recovery-footer {
        padding: 25px;
        text-align: center;
    }
    .helper-text {
        font-size: 15px;
    }
    .recovery-link {
        font-weight: 700;
        text-decoration: none;
        transition: color 0.2s;
    }
    .recovery-link:hover {
        text-decoration: underline;
    }
    .alert-custom-recovery {
        border-radius: 12px;
        font-size: 14px;
        padding: 15px 20px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
    }
    .alert-custom-recovery i {
        margin-right: 10px;
        font-size: 16px;
    }
</style>

<div class="recovery-section animated fadeIn">
    <!-- DEBUG: Remove this after fixing -->
    <div style="position: fixed; top: 10px; right: 10px; background: yellow; padding: 10px; z-index: 9999; border: 2px solid red;">
        DEBUG: company_name = "{{ $company_name ?? 'NULL' }}" | is_company_site = "{{ $is_company_site ? 'TRUE' : 'FALSE' }}"
    </div>
    <!-- END DEBUG -->
    
    <div class="recovery-card {{ $is_company_site ? 'company-admin' : 'super-admin' }}">
        <div class="recovery-card-header">
            <div class="icon-box-recovery">
                <i class="fa fa-key"></i>
            </div>
            <h3>Recover Password</h3>
            <p>Enter your email to find your account</p>
        </div>
        
        <div class="recovery-card-body">
            @if(session('error'))
                <div class="alert-custom-recovery">
                    <i class="fa fa-exclamation-circle"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <form action="{{ $company_name ? route('company.security.identify.submit', ['company_name' => $company_name]) : route('security.identify.submit') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label-recovery">Email Address</label>
                    <div class="input-group-recovery">
                        <span class="input-icon-recovery"><i class="fa fa-envelope"></i></span>
                        <input type="email" class="form-control-recovery" name="email" placeholder="name@example.com" required autofocus>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-recovery">
                    Find Account <i class="fa fa-arrow-right ms-2"></i>
                </button>
            </form>
        </div>

        <div class="recovery-footer">
            <span class="helper-text">Know your password? 
                <a href="{{ $company_name ? route('company.login', ['company_name' => $company_name]) : route('login') }}" class="recovery-link">Login</a>
            </span>
        </div>
    </div>
</div>
@endsection
