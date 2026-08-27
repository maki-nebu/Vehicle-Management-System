@extends($is_company_site ?? false ? 'layouts.interface' : 'layouts.app')

@section('title', 'Security Questions')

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
        max-width: 600px;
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
        margin-bottom: 8px;
        display: block;
    }
    .form-control-recovery {
        height: 55px;
        border: 2px solid {{ ($is_company_site ?? false) ? '#e8dcc8' : '#444' }};
        border-radius: 8px;
        padding: 0 20px;
        font-size: 15px;
        transition: 0.3s;
        background: {{ ($is_company_site ?? false) ? '#fff' : 'rgba(40, 40, 40, 0.8)' }};
        color: {{ ($is_company_site ?? false) ? '#333' : '#fff' }};
        width: 100%;
    }
    .form-control-recovery::placeholder {
        color: {{ ($is_company_site ?? false) ? '#999' : '#888' }};
    }
    .form-control-recovery:focus {
        border-color: {{ ($is_company_site ?? false) ? '#275449' : '#f1c40f' }};
        box-shadow: 0 0 0 0.2rem {{ ($is_company_site ?? false) ? 'rgba(39, 84, 73, 0.15)' : 'rgba(241, 196, 15, 0.25)' }};
        background: {{ ($is_company_site ?? false) ? '#fff' : 'rgba(50, 50, 50, 0.9)' }};
        outline: none;
    }
    .question-box {
        background: {{ ($is_company_site ?? false) ? 'rgba(39, 84, 73, 0.05)' : 'rgba(241, 196, 15, 0.05)' }};
        border: 2px solid {{ ($is_company_site ?? false) ? '#e8dcc8' : '#444' }};
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 25px;
    }
    .question-label {
        font-size: 15px;
        font-weight: 600;
        color: {{ ($is_company_site ?? false) ? '#275449' : '#f1c40f' }};
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .question-number {
        width: 32px;
        height: 32px;
        background: {{ ($is_company_site ?? false) ? '#275449' : '#f1c40f' }};
        color: {{ ($is_company_site ?? false) ? '#fff' : '#000' }};
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: 800;
        flex-shrink: 0;
    }
    .btn-verify-recovery {
        background: {{ ($is_company_site ?? false) ? 'linear-gradient(135deg, #275449 0%, #1e4038 100%)' : 'linear-gradient(135deg, #f1c40f 0%, #f39c12 100%)' }};
        color: {{ ($is_company_site ?? false) ? '#fff' : '#000' }};
        height: 55px;
        border-radius: 8px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 15px;
        border: none;
        transition: 0.3s;
        width: 100%;
        cursor: pointer;
    }
    .btn-verify-recovery:hover {
        background: {{ ($is_company_site ?? false) ? '#1e4038' : 'linear-gradient(135deg, #f39c12 0%, #e67e22 100%)' }};
        transform: translateY(-2px);
        box-shadow: 0 5px 15px {{ ($is_company_site ?? false) ? 'rgba(39, 84, 73, 0.4)' : 'rgba(241, 196, 15, 0.5)' }};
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
    .alert {
        border-radius: 8px;
        padding: 15px 20px;
        margin-bottom: 20px;
        font-size: 14px;
        border: 2px solid transparent;
    }
    .alert-success {
        background: {{ ($is_company_site ?? false) ? 'rgba(39, 84, 73, 0.1)' : 'rgba(46, 204, 113, 0.15)' }};
        border-color: {{ ($is_company_site ?? false) ? '#275449' : '#2ecc71' }};
        color: {{ ($is_company_site ?? false) ? '#275449' : '#2ecc71' }};
    }
    .alert-danger {
        background: {{ ($is_company_site ?? false) ? 'rgba(231, 76, 60, 0.1)' : 'rgba(231, 76, 60, 0.15)' }};
        border-color: {{ ($is_company_site ?? false) ? '#c0392b' : '#e74c3c' }};
        color: {{ ($is_company_site ?? false) ? '#c0392b' : '#e74c3c' }};
    }
    .email-display {
        background: {{ ($is_company_site ?? false) ? 'rgba(39, 84, 73, 0.1)' : 'rgba(241, 196, 15, 0.1)' }};
        border: 2px solid {{ ($is_company_site ?? false) ? '#275449' : '#f1c40f' }};
        border-radius: 8px;
        padding: 15px;
        text-align: center;
        font-weight: 600;
        color: {{ ($is_company_site ?? false) ? '#275449' : '#f1c40f' }};
        margin-bottom: 30px;
        font-size: 16px;
    }
</style>

<div class="recovery-section animated fadeIn">
    <div class="recovery-card">
        <div class="recovery-card-header">
            <div class="icon-box-recovery">
                <i class="fa fa-question-circle"></i>
            </div>
            <h3>Security Questions</h3>
            <p>Answer your security questions to reset password</p>
        </div>
        
        <div class="recovery-card-body">
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fa fa-exclamation-circle me-2"></i> {{ session('error') }}
                </div>
            @endif

            @if(!isset($user) || !$user)
                {{-- Step 1: Ask for email --}}
                <form action="{{ $company_name ? route('company.security.questions.submit', ['company_name' => $company_name]) : route('security.questions.submit') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="form-label-recovery">
                            <i class="fa fa-envelope me-2"></i> Email Address
                        </label>
                        <input type="email" name="email" class="form-control-recovery" placeholder="Enter your email address" required autofocus>
                    </div>

                    <button type="submit" class="btn-verify-recovery">
                        Continue <i class="fa fa-arrow-right ms-2"></i>
                    </button>
                </form>
            @else
                {{-- Step 2: Show questions and ask for answers --}}
                <div class="email-display">
                    <i class="fa fa-user me-2"></i> {{ $email }}
                </div>

                <form action="{{ $company_name ? route('company.security.questions.submit', ['company_name' => $company_name]) : route('security.questions.submit') }}" method="POST">
                    @csrf
                    
                    <div class="question-box">
                        <div class="question-label">
                            <span class="question-number">1</span>
                            <span>{{ $user->security_question_1 }}</span>
                        </div>
                        <input type="text" name="answer_1" class="form-control-recovery" placeholder="Your answer" required>
                    </div>

                    <div class="question-box">
                        <div class="question-label">
                            <span class="question-number">2</span>
                            <span>{{ $user->security_question_2 }}</span>
                        </div>
                        <input type="text" name="answer_2" class="form-control-recovery" placeholder="Your answer" required>
                    </div>

                    <div class="question-box">
                        <div class="question-label">
                            <span class="question-number">3</span>
                            <span>{{ $user->security_question_3 }}</span>
                        </div>
                        <input type="text" name="answer_3" class="form-control-recovery" placeholder="Your answer" required>
                    </div>

                    <button type="submit" class="btn-verify-recovery">
                        Verify Answers <i class="fa fa-check ms-2"></i>
                    </button>
                </form>
            @endif
        </div>

        <div class="recovery-footer">
            <span class="helper-text">
                <a href="{{ $company_name ? route('company.password.recovery', ['company_name' => $company_name]) : route('password.recovery') }}" class="recovery-link">
                    <i class="fa fa-arrow-left me-2"></i> Back to Recovery Options
                </a>
            </span>
        </div>
    </div>
</div>
@endsection
