@extends('layouts.user')
@section('title', 'ITDB | Auth')
@section('description', 'Addis Ababa City Innovation and Technology Development Bureau (ITDB) is a government organization that was originally constituted as an agency in April 2009 GC under proclamation No. 11/2009. ')
@section('view', 'Addis Ababa City Innovation and Technology Development Bureau (ITDB) is a government organization that was originally constituted as an agency in April 2009 GC under proclamation No. 11/2009. ')
@section('keywords', '')
@section('image', 'https://allpurposeadventures.net/AllPurpose/User/assets/img/logo.png')
@section('content')

<section class="login_section py-8 py-md-15 py-xl-22 fontAlter">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-6 col-xl-4">
                <ul class="nav nav-tabs tabset justify-content-center mb-10" id="myTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link tablink active" id="login-tab" data-toggle="tab" href="#login" role="tab" aria-controls="login" aria-selected="true">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link tablink" id="register-tab" data-toggle="tab" href="#register" role="tab" aria-controls="register" aria-selected="false">Register</a>
                    </li>
                </ul>
                <div class="tab-content" id="loginTabContent">
                    <div class="tab-pane fade show active" id="login" role="tabpanel" aria-labelledby="login-tab">
                        <form action="{{ route('login') }}" method="post">
                            @csrf
                            <div class="form-group">
                                <label for="email">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" id="email" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="pass">Password <span class="text-danger">*</span></label>
                                <input type="password" id="pass" name="password" required class="form-control">
                            </div>
                            <div class="form-check mb-5 p-0">
                                <span class="customCheckboxLabel">
                                    <input class="form-check-input fakeInput" type="checkbox" id="save-password">
                                    <label class="form-check-label cuFakeLabel" for="save-password">Remember Me</label>
                                </span>
                                <a href="{{ route('password.request') }}" class="float-right text-body txtLink">Lost your password?</a>
                            </div>
                            <button type="submit" class="btn btnTheme fwMedium w-100 d-block text-capitalize position-relative border-0 p-0" data-hover="Login">
                                <span class="d-block btnText">Login</span>
                            </button>
                        </form>
                    </div>
                    <div class="tab-pane fade" id="register" role="tabpanel" aria-labelledby="register-tab">
                        <form action="#">
                            <div class="form-group">
                                <label for="email">Email Address <span class="text-danger">*</span></label>
                                <input type="email" id="email" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="pass">Password <span class="text-danger">*</span></label>
                                <input type="password" id="pass" class="form-control">
                            </div>
                            <button type="submit" class="btn btnTheme fwMedium w-100 d-block text-capitalize position-relative border-0 mt-5 p-0" data-hover="Login">
                                <span class="d-block btnText">Login</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@section('script')

@stop

@endsection('section')