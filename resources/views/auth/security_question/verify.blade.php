@extends('layouts.app')

@section('title', 'Security Question')

@section('content')
<div class="login-page-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5 col-xl-4">
                <div class="login-card">
                    <div class="card-header-custom">
                        <div class="icon-box">
                            <i class="fa fa-lock"></i>
                        </div>
                        <h3>Security Check</h3>
                        <p class="text-muted">Please answer your security question</p>
                    </div>

                    <div class="card-body-custom">
                        @if(session('error'))
                            <div class="alert alert-danger custom-alert">
                                <i class="fa fa-exclamation-circle me-2"></i> {{ session('error') }}
                            </div>
                        @endif
                        
                        <form action="{{ $company_name ? route('company.security.verify.submit', ['company_name' => $company_name]) : route('security.verify.submit') }}" method="POST">
                            @csrf
                            <input type="hidden" name="email" value="{{ $email }}">
                            <input type="hidden" name="guard" value="{{ $guard }}">

                            <div class="form-group mb-4">
                                <label class="form-label font-weight-bold">{{ $user->security_question }}</label>
                                <div class="input-group-custom">
                                    <span class="input-icon"><i class="fa fa-question-circle"></i></span>
                                    <input type="text" class="form-control" name="security_answer" placeholder="Your Answer" required autofocus>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-block w-100 btn-login">
                                Verify Answer <i class="fa fa-check ms-2"></i>
                            </button>
                        </form>
                    </div>

                     <div class="card-footer-custom text-center">
                        <span class="helper-text">
                            <a href="{{ $company_name ? route('company.login', ['company_name' => $company_name]) : route('login') }}" class="forgot-link">Cancel</a>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
