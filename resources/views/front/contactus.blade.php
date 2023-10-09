@extends('layouts.user')
@section('title', $setting->siteTitle .' | Contact Us')
@section('description', $setting->sitedescription)
@section('view', $setting->sitedescription)
@section('author', $setting->siteTitle)
@section('keywords', $setting->keywords)
@section('image', env('APP_URL') . '/uploads/Setting/' . $setting->logo_white)
<script src='https://www.google.com/recaptcha/api.js'></script>

@section('content')

<header class="pageMainHead d-flex position-relative bgCover w-100 text-white" style="background-image: url(/Smart/Front/images/aa.jpg);">
    <div class="alignHolder d-flex w-100 align-items-center">
        <div class="align w-100 position-relative">
            <div class="container">
                <h1 class="text-white mb-2">Contact Us</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrWhite rounded-0 border-0 p-0 fontAlter mb-0">
                        <li class="breadcrumb-item"><a href="/">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Conatct</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</header>
<div class="contactSectionWrap pt-7 pb-2 pt-md-10 pb-md-1 pt-lg-16 pb-lg-10 pt-xl-21 pb-xl-16">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-6 col-xl-5 mb-6">
                <div class="pr-lg-10 pr-xl-20">
                    <header class="mb-8">
                        <h2 class="fwSemiBold h2Medium mb-4">Get In Touch</h2>
                        <p>We really appreciate you taking the time to get in touch. Please fill in the form below.</p>
                    </header>
                    <h4 class="fwSemiBold mb-3">City Hall</h4>
                    <ul class="list-unstyled contactInfoList mb-6">
                        <li>
                            <i class="fas fa-map-marker-alt icn position-absolute"><span class="sr-only">icon</span></i>
                            <strong class="text-lDark title">Address: </strong>{{ $setting->SiteMoto }}
                        </li>
                        <li>
                            <i class="fas fa-phone-alt icn position-absolute"><span class="sr-only">icon</span></i>
                            <strong class="text-lDark title">Call: </strong>{{ $setting->phone }}
                        </li>
                        <li>
                            <i class="fas fa-envelope icn position-absolute"><span class="sr-only">icon</span></i>
                            <strong class="text-lDark title">Mail: </strong>{{ $setting->emailInfo }}
                        </li>
                    </ul>
                    <h4 class="fwSemiBold mb-3">Opening Hours</h4>
                    <strong class="font-weight-normal d-block">Open Daily 10am–5pm Sunday Until 8pm.</strong>
                    <ul class="list-unstyled socialNetworks saSocialNetworks d-flex flex-wrap p-0 mb-0 mt-7">
                        <li>
                            <a href="{{ $setting->facebook }}" class="facebook" target="_blank">
                                <i class="fab fa-facebook-square" aria-hidden="true"><span class="sr-only">facebook</span></i>
                            </a>
                        </li>
                        <li>
                            <a href="{{ $setting->twitter }}" class="twitter" target="_blank">
                                <i class="fab fa-twitter" aria-hidden="true"><span class="sr-only">twitter</span></i>
                            </a>
                        </li>
                        <li>
                            <a href="{{ $setting->youtube }}" class="pinterest" target="_blank">
                                <i class="fab fa-pinterest" aria-hidden="true"><span class="sr-only">pinterest</span></i>
                            </a>
                        </li>
                        <li>
                            <a href="{{ $setting->whatsapp }}" class="linkedin" target="_blank">
                                <i class="fab fa-linkedin-in" aria-hidden="true"><span class="sr-only">linkedin-in</span></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-12 col-md-6 col-xl-7">
                <div class="widget bg-white shadow contactFormWidget ml-xl-n5 mb-7 mb-md-5">
                    <div class="pt-8 pb-10 px-4 px-md-6 px-xl-8">
                        <h2 class="fwSemiBold h3Medium mb-4">{{ __('message.leave_message') }}</h2>
                        <form action="{{ route('user.message.contactus') }}" method="POST" class="commentForm">
                            @csrf
                            @if ($errors->any())
                            @foreach ($errors->all() as $error)
                            <p style="color:red;">{{$error}}</p>
                            @endforeach
                            @endif
                            <div class="row mx-n2">
                                <div class="col-12 col-sm-6 col-md-12 col-lg-6 px-2">
                                    <div class="form-group">
                                        <input type="text" name="name" class="form-control d-block w-100" placeholder="{{ __('message.Name') }}" required>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6 col-md-12 col-lg-6 px-2">
                                    <div class="form-group">
                                        <input type="email" name="email" class="form-control d-block w-100" placeholder="{{ __('message.email') }}" required>
                                    </div>
                                </div>
                                <div class="col-12 px-2">
                                    <div class="form-group">
                                        <input type="number" name="phone" class="form-control d-block w-100" placeholder="{{ __('message.Phone_number') }}" required>
                                    </div>
                                </div>
                                <div class="col-12 px-2">
                                    <div class="form-group">
                                        <textarea name="message" class="form-control w-100 d-block" required placeholder="{{ __('message.write') }}"></textarea>
                                    </div>
                                </div>
                                <div class="col-12 px-2">
                                    <div class="form-group">
                                        <div class="g-recaptcha" data-sitekey="{{ env('GOOGLE_RECAPTCHA_KEY') }}"></div>
                                        @if ($errors->has('g-recaptcha-response'))
                                        <span class="text-danger">{{ $errors->first('g-recaptcha-response') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btnTheme d-flex font-weight-bold text-capitalize position-relative border-0 p-0 mt-2 btnWidthSmall" data-hover="{{ __('message.send_message') }}">
                                <span class="d-block btnText">{{ __('message.send_message') }}</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="ctMapWrap position-relative w-100">
    <iframe src="{{ $setting->google_map }}" width="100%" height="594" allowfullscreen="" loading="lazy"></iframe>
</div>
@section('script')

@stop

@endsection('section')