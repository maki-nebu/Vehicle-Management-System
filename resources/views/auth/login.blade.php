@extends('layouts.app')

@section('title', __('message.login'))

@section('content')
<div class="login-page-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5 col-xl-4">
                <div class="login-card">
                    <div class="card-header-custom">
                        <div class="icon-box">
                            <i class="fa fa-user"></i>
                        </div>
                        <h3>{{ __('message.login') }}</h3>

                    </div>

                    <div class="card-body-custom">
                        @if(session('error'))
                            <div class="alert alert-danger custom-alert">
                                <i class="fa fa-exclamation-circle me-2"></i> {{ session('error') }}
                            </div>
                        @endif
                        
                        @include('layouts.msg')

                        <form action="{{ route('do.login') }}" method="post">
                            @csrf
                            <div class="form-group mb-4">
                                <label for="email" class="form-label">{{ __('message.email') ?? 'Email Address' }}</label>
                                <div class="input-group-custom">
                                    <span class="input-icon"><i class="fa fa-envelope"></i></span>
                                    <input type="email" name="email" id="email" class="form-control" placeholder="{{ __('message.enter_email_placeholder') }}" required>
                                </div>
                            </div>

                            <div class="form-group mb-4">
                                <label for="pass" class="form-label">{{ __('message.password') ?? 'Password' }}</label>
                                <div class="input-group-custom">
                                    <span class="input-icon"><i class="fa fa-lock"></i></span>
                                    <input type="password" id="pass" name="password" class="form-control" placeholder="{{ __('message.enter_password_placeholder') }}" required>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4 text-sm">
                                <div class="form-check custom-checkbox">
                                    <input class="form-check-input" type="checkbox" id="remember" name="remember">
                                    <label class="form-check-label" for="remember">{{ __('message.remember_me') }}</label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-block w-100 btn-login">
                                {{ __('message.login') }} <i class="fa fa-arrow-right ms-2"></i>
                            </button>

                            <div class="text-center mt-3">
                                <a href="{{ route('security.identify') }}" class="forgot-link text-primary">{{ __('message.forgot_password_security') }}</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection