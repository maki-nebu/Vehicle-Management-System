@extends($is_company_site ?? false ? 'layouts.interface' : 'layouts.app')

@section('title', 'Security Question')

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
    .question-display {
        background: {{ ($is_company_site ?? false) ? 'rgba(39, 84, 73, 0.1)' : 'rgba(241, 196, 15, 0.1)' }};
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 25px;
        border-left: 4px solid {{ ($is_company_site ?? false) ? '#275449' : '#f1c40f' }};
    }
    .question-display h5 {
        color: {{ ($is_company_site ?? false) ? '#275449' : '#f1c40f' }};
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .question-display p {
        color: {{ ($is_company_site ?? false) ? '#2c3e50' : '#fff' }};
        font-size: 18px;
        font-weight: 600;
        margin: 0;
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
    }
    .form-control-recovery::placeholder {
        color: #999;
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
</style>

<div class="recovery-section animated fadeIn">
    <div class="recovery-card">
        <div class="recovery-card-header">
            <div class="icon-box-recovery">
                <i class="fa fa-lock"></i>
            </div>
            <h3>Security Check</h3>
            <p>Please answer your security question</p>
        </div>
        
        <div class="recovery-card-body">
            @if(session('error'))
                <div class="alert-custom-recovery">
                    <i class="fa fa-exclamation-circle"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <div class="question-display">
                <h5><i class="fa fa-question-circle me-2"></i>Security Question</h5>
                <p>{{ $user->security_question }}</p>
            </div>
            
            <form action="{{ $company_name ? route('company.security.verify.submit', ['company_name' => $company_name]) : route('security.verify.submit') }}" method="POST">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">
                <input type="hidden" name="guard" value="{{ $guard }}">

                <div class="form-group">
                    <label class="form-label-recovery">Your Answer</label>
                    <div class="input-group-recovery">
                        <span class="input-icon-recovery"><i class="fa fa-shield-alt"></i></span>
                        <input type="text" class="form-control-recovery" name="security_answer" placeholder="Enter your answer" required autofocus>
                    </div>
                </div>

                <button type="submit" class="btn btn-recovery">
                    Verify Answer <i class="fa fa-check ms-2"></i>
                </button>
            </form>
        </div>

        <div class="recovery-footer">
            <span class="helper-text">
                <a href="{{ $company_name ? route('company.login', ['company_name' => $company_name]) : route('login') }}" class="recovery-link">Cancel</a>
            </span>
        </div>
    </div>
</div>
@endsection
