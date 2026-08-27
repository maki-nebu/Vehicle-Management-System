@extends($is_company_site ?? false ? 'layouts.interface' : 'layouts.app')

@section('title', 'Verify Code')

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
    
    .recovery-card {
        background: {{ ($is_company_site ?? false) ? '#faf8f3' : 'rgba(18, 18, 18, 0.98)' }};
        border-radius: 16px;
        box-shadow: 0 25px 50px rgba(0,0,0,0.{{ ($is_company_site ?? false) ? '3' : '5' }});
        overflow: hidden;
        width: 100%;
        max-width: 480px;
        border: {{ ($is_company_site ?? false) ? '2px solid #e8dcc8' : '1px solid rgba(241, 196, 15, 0.3)' }};
        position: relative;
        z-index: 2;
    }
    .recovery-card-header {
        background: {{ ($is_company_site ?? false) ? 'linear-gradient(135deg, #275449 0%, #1e4038 100%)' : 'linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%)' }};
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
        background: rgba(241, 196, 15, {{ ($is_company_site ?? false) ? '0.2' : '0.15' }});
        border-radius: 50%;
        border: 3px solid #f1c40f;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: #f1c40f;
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
        color: rgba(255, 255, 255, {{ ($is_company_site ?? false) ? '0.8' : '0.7' }});
        margin: 0;
        font-size: 15px;
    }
    .recovery-card-body {
        padding: 40px;
        background: {{ ($is_company_site ?? false) ? '#faf8f3' : 'rgba(18, 18, 18, 0.98)' }};
    }
    .form-label-recovery {
        font-weight: 700;
        text-transform: uppercase;
        font-size: 13px;
        color: {{ ($is_company_site ?? false) ? '#5a4a3a' : '#f1c40f' }};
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
        color: {{ ($is_company_site ?? false) ? '#275449' : '#f1c40f' }};
        font-size: 18px;
        z-index: 10;
    }
    .form-control-recovery {
        height: 60px;
        padding-left: 55px;
        padding-right: 20px;
        border: 2px solid {{ ($is_company_site ?? false) ? '#e8dcc8' : '#444' }};
        border-radius: 12px;
        font-size: 16px;
        transition: all 0.3s;
        background: {{ ($is_company_site ?? false) ? '#fff' : 'rgba(40, 40, 40, 0.8)' }};
        width: 100%;
        color: {{ ($is_company_site ?? false) ? '#2c3e50' : '#fff' }};
        text-align: center;
        font-size: 24px;
        letter-spacing: 8px;
        font-weight: 700;
    }
    .form-control-recovery::placeholder {
        color: {{ ($is_company_site ?? false) ? '#999' : '#999' }};
        font-size: 16px;
        letter-spacing: normal;
        font-weight: normal;
    }
    .form-control-recovery:focus {
        border-color: {{ ($is_company_site ?? false) ? '#275449' : '#f1c40f' }};
        box-shadow: 0 0 0 0.2rem {{ ($is_company_site ?? false) ? 'rgba(39, 84, 73, 0.15)' : 'rgba(241, 196, 15, 0.25)' }};
        background: {{ ($is_company_site ?? false) ? '#fff' : 'rgba(50, 50, 50, 0.9)' }};
        outline: none;
        color: {{ ($is_company_site ?? false) ? '#2c3e50' : '#fff' }};
    }
    .btn-recovery {
        background: {{ ($is_company_site ?? false) ? '#275449' : 'linear-gradient(135deg, #f1c40f 0%, #f39c12 100%)' }};
        color: {{ ($is_company_site ?? false) ? '#fff' : '#000' }};
        height: 60px;
        border-radius: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        font-size: 16px;
        border: none;
        transition: all 0.3s;
        width: 100%;
        box-shadow: 0 6px 20px {{ ($is_company_site ?? false) ? 'rgba(39, 84, 73, 0.3)' : 'rgba(241, 196, 15, 0.3)' }};
    }
    .btn-recovery:hover {
        background: {{ ($is_company_site ?? false) ? '#1e4038' : 'linear-gradient(135deg, #f39c12 0%, #e67e22 100%)' }};
        color: {{ ($is_company_site ?? false) ? '#fff' : '#000' }};
        transform: translateY(-2px);
        box-shadow: 0 8px 25px {{ ($is_company_site ?? false) ? 'rgba(39, 84, 73, 0.4)' : 'rgba(241, 196, 15, 0.5)' }};
    }
    .recovery-footer {
        background: {{ ($is_company_site ?? false) ? '#faf8f3' : 'rgba(30, 30, 30, 0.95)' }};
        padding: 25px;
        text-align: center;
        border-top: 1px solid {{ ($is_company_site ?? false) ? '#e8dcc8' : '#444' }};
    }
    .helper-text {
        color: {{ ($is_company_site ?? false) ? '#6a5a4a' : '#ccc' }};
        font-size: 15px;
    }
    .recovery-link {
        color: {{ ($is_company_site ?? false) ? '#275449' : '#f1c40f' }};
        font-weight: 700;
        text-decoration: none;
        transition: color 0.2s;
    }
    .recovery-link:hover {
        color: {{ ($is_company_site ?? false) ? '#f1c40f' : '#fff' }};
        text-decoration: underline;
    }
    .alert-custom-recovery {
        border-radius: 12px;
        font-size: 14px;
        padding: 15px 20px;
        margin-bottom: 25px;
        border: {{ ($is_company_site ?? false) ? '2px solid rgba(231, 76, 60, 0.3)' : '1px solid rgba(231, 76, 60, 0.5)' }};
        background: {{ ($is_company_site ?? false) ? 'rgba(231, 76, 60, 0.1)' : 'rgba(231, 76, 60, 0.2)' }};
        color: {{ ($is_company_site ?? false) ? '#c0392b' : '#ff6b6b' }};
        display: flex;
        align-items: center;
    }
    .alert-custom-recovery i {
        margin-right: 10px;
        font-size: 16px;
    }
    .alert-success-recovery {
        border-radius: 12px;
        font-size: 14px;
        padding: 15px 20px;
        margin-bottom: 25px;
        border: {{ ($is_company_site ?? false) ? '2px solid rgba(46, 204, 113, 0.3)' : '1px solid rgba(46, 204, 113, 0.5)' }};
        background: {{ ($is_company_site ?? false) ? 'rgba(46, 204, 113, 0.1)' : 'rgba(46, 204, 113, 0.2)' }};
        color: {{ ($is_company_site ?? false) ? '#27ae60' : '#2ecc71' }};
        display: flex;
        align-items: center;
    }
    .alert-success-recovery i {
        margin-right: 10px;
        font-size: 16px;
    }
    .email-display {
        background: {{ ($is_company_site ?? false) ? 'rgba(39, 84, 73, 0.1)' : 'rgba(241, 196, 15, 0.1)' }};
        padding: 12px 20px;
        border-radius: 8px;
        text-align: center;
        margin-bottom: 20px;
        color: {{ ($is_company_site ?? false) ? '#275449' : '#f1c40f' }};
        font-weight: 600;
        font-size: 15px;
    }
</style>

<div class="recovery-section animated fadeIn">
    <div class="recovery-card">
        <div class="recovery-card-header">
            <div class="icon-box-recovery">
                <i class="fa fa-shield-alt"></i>
            </div>
            <h3>Verify Code</h3>
            <p>Enter the 6-digit code sent to your email</p>
        </div>
        
        <div class="recovery-card-body">
            @if(session('success'))
                <div class="alert-success-recovery">
                    <i class="fa fa-check-circle"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('debug_code'))
                <div class="alert-success-recovery" style="background: rgba(255, 193, 7, 0.2); border-color: rgba(255, 193, 7, 0.5); color: #ff9800;">
                    <i class="fa fa-exclamation-triangle"></i>
                    <div>
                        <strong>DEBUG MODE - Your verification code is:</strong><br>
                        <span style="font-size: 32px; font-weight: 900; letter-spacing: 8px; font-family: monospace;">{{ session('debug_code') }}</span>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="alert-custom-recovery">
                    <i class="fa fa-exclamation-circle"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <div class="email-display">
                <i class="fa fa-envelope me-2"></i> {{ $email }}
            </div>

            <form action="{{ $company_name ? route('company.security.verify-code.submit', ['company_name' => $company_name]) : route('security.verify-code.submit') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label-recovery">Verification Code</label>
                    <div class="input-group-recovery">
                        <input type="text" class="form-control-recovery" name="verification_code" placeholder="000000" maxlength="6" pattern="[0-9]{6}" required autofocus>
                    </div>
                    <small style="color: {{ ($is_company_site ?? false) ? '#6a5a4a' : '#999' }}; display: block; text-align: center;">
                        Code expires in 10 minutes
                    </small>
                </div>
                
                <button type="submit" class="btn btn-recovery">
                    Verify Code <i class="fa fa-arrow-right ms-2"></i>
                </button>
            </form>
        </div>

        <div class="recovery-footer">
            <span class="helper-text">Didn't receive the code? 
                <a href="{{ $company_name ? route('company.security.identify', ['company_name' => $company_name]) : route('security.identify') }}" class="recovery-link">Resend</a>
            </span>
        </div>
    </div>
</div>
@endsection
