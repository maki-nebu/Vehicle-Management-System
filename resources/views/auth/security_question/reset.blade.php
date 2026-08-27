@extends('layouts.app')

@section('title', 'Reset Password')

@section('content')
<div class="login-page-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5 col-xl-4">
                <div class="login-card">
                    <div class="card-header-custom">
                        <div class="icon-box">
                            <i class="fa fa-key"></i>
                        </div>
                        <h3>Set New Password</h3>
                        <p class="text-muted">Identity verified. Create a new password.</p>
                    </div>

                    <div class="card-body-custom">
                        @if(session('error'))
                            <div class="alert alert-danger custom-alert">
                                <i class="fa fa-exclamation-circle me-2"></i> {{ session('error') }}
                            </div>
                        @endif
                        
                        <form action="{{ $company_name ? route('company.security.reset.submit', ['company_name' => $company_name]) : route('security.reset.submit') }}" method="POST">
                            @csrf
                            <div class="form-group mb-4">
                                <label class="form-label">New Password</label>
                                <div class="input-group-custom">
                                    <span class="input-icon"><i class="fa fa-lock"></i></span>
                                    <input type="password" class="form-control" name="password" placeholder="New Password" required minlength="8">
                                </div>
                            </div>
                            <div class="form-group mb-4">
                                <label class="form-label">Confirm Password</label>
                                <div class="input-group-custom">
                                    <span class="input-icon"><i class="fa fa-lock"></i></span>
                                    <input type="password" class="form-control" name="password_confirmation" placeholder="Confirm Password" required minlength="8">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-block w-100 btn-login">
                                Reset & Login <i class="fa fa-sign-in-alt ms-2"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
