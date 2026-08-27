@extends($is_company_site ?? false ? 'layouts.interface' : 'layouts.app')

@section('title', 'Password Recovery')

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
        max-width: 550px;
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
    .choice-title {
        text-align: center;
        font-size: 18px;
        font-weight: 700;
        color: {{ ($is_company_site ?? false) ? '#2c3e50' : '#f1c40f' }};
        margin-bottom: 30px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .recovery-option {
        background: {{ ($is_company_site ?? false) ? '#fff' : 'rgba(40, 40, 40, 0.8)' }};
        border: 2px solid {{ ($is_company_site ?? false) ? '#e8dcc8' : '#444' }};
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 20px;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: block;
    }
    .recovery-option:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px {{ ($is_company_site ?? false) ? 'rgba(39, 84, 73, 0.2)' : 'rgba(241, 196, 15, 0.3)' }};
        border-color: {{ ($is_company_site ?? false) ? '#275449' : '#f1c40f' }};
    }
    .option-icon {
        width: 60px;
        height: 60px;
        background: {{ ($is_company_site ?? false) ? 'rgba(39, 84, 73, 0.1)' : 'rgba(241, 196, 15, 0.1)' }};
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size: 28px;
        color: {{ ($is_company_site ?? false) ? '#275449' : '#f1c40f' }};
    }
    .option-title {
        font-size: 20px;
        font-weight: 800;
        color: {{ ($is_company_site ?? false) ? '#275449' : '#f1c40f' }};
        margin-bottom: 8px;
        text-align: center;
    }
    .option-description {
        font-size: 14px;
        color: {{ ($is_company_site ?? false) ? '#6a5a4a' : '#ccc' }};
        text-align: center;
        margin: 0;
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
</style>

<div class="recovery-section animated fadeIn">
    <div class="recovery-card">
        <div class="recovery-card-header">
            <div class="icon-box-recovery">
                <i class="fa fa-key"></i>
            </div>
            <h3>Password Recovery</h3>
            <p>Choose your preferred recovery method</p>
        </div>
        
        <div class="recovery-card-body">
            <div class="choice-title">
                <i class="fa fa-shield-alt me-2"></i> Select Recovery Method
            </div>

            <a href="{{ ($company_name ? route('company.security.identify', ['company_name' => $company_name]) : route('security.identify')) . '?method=email' }}" class="recovery-option">
                <div class="option-icon">
                    <i class="fa fa-envelope"></i>
                </div>
                <div class="option-title">Reset by Email</div>
                <p class="option-description">
                    Receive a verification code via email
                </p>
            </a>

            <a href="{{ ($company_name ? route('company.security.identify', ['company_name' => $company_name]) : route('security.identify')) . '?method=questions' }}" class="recovery-option">
                <div class="option-icon">
                    <i class="fa fa-question-circle"></i>
                </div>
                <div class="option-title">Reset by Security Questions</div>
                <p class="option-description">
                    Answer your 3 security questions
                </p>
            </a>
        </div>

        <div class="recovery-footer">
            <span class="helper-text">Remember your password? 
                <a href="{{ $company_name ? route('company.login', ['company_name' => $company_name]) : route('login') }}" class="recovery-link">Login</a>
            </span>
        </div>
    </div>
</div>
@endsection
