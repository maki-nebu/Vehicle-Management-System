@extends('layouts.user')
@section('title', $setting->siteTitle .' | FAQs')
@section('description', $setting->sitedescription)
@section('view', $setting->sitedescription)
@section('author', $setting->siteTitle)
@section('keywords', $setting->keywords)
@section('image', env('APP_URL') . '/uploads/Setting/' . $setting->logo_white)
@section('css')
<style>
    .pre_serve {
        width: 100% !important;
        height: 220px !important;
        object-fit: cover;
    }
</style>
@stop
@section('content')
<header class="pageMainHead d-flex position-relative bgCover w-100 text-white" style="background-image: url(/Smart/Front/images/aa.jpg);">
    <div class="alignHolder d-flex w-100 align-items-center">
        <div class="align w-100 position-relative">
            <div class="container">
                <h1 class="text-white mb-2">{{ __('message.faq') }}</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrWhite rounded-0 border-0 p-0 fontAlter mb-0">
                        <li class="breadcrumb-item"><a href="/">{{ __('message.home') }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('message.faq') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</header>
<div class="faqContentSection pt-7 pb-2 pt-md-10 pb-md-1 pt-lg-16 pb-lg-10 pt-xl-21 pb-xl-16">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-8 offset-md-2 col-xl-6 offset-xl-3 px-sm-10 px-md-4 px-lg-15 px-xl-14">
                <header class="mb-8 mb-md-13 text-center">
                    <h2 class="mb-4 fwMedium">{{ __('message.faq_2') }}</h2>
                    <p>{{ __('message.faq_details') }} {{ $setting->emailInfo }}</p>
                </header>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-lg-12 col-xl-12 order-lg-2 mb-6">
                <div class="pl-xl-14">
                    <div class="accordion faqAccordion mb-8 mb-md-12" id="ctdepartsAccordion">
                        @forelse($faqs as $key=>$faq)
                        <div class="ctaccRow mb-4">
                            <div class="ctaccOpener">
                                <a class="fontAlter fwMedium" href="#ctr1{{$faq->id}}" data-toggle="collapse" aria-expanded="false" aria-controls="ctr1{{$faq->id}}">{{ $faq->question }}</a>
                            </div>
                            <div class="collapse ctaccSlide" id="ctr1{{$faq->id}}" data-parent="#ctdepartsAccordion">
                                <div class="overflow-hidden px-5 pb-1">
                                    <p>{!! $faq->answer !!}</p>
                                </div>
                            </div>
                        </div>
                        @empty
                        <p>{{ __('message.nothing') }}</p>
                        @endforelse
                    </div>
                    <div class="commentFormWrap">
                        <header class="fzMedium mb-6">
                            <h2 class="fwSemiBold h2vii mb-2">{{ __('message.Ask_your_Question') }}</h2>
                            <p>{{ __('message.Ask_your_Question_details') }}</p>
                        </header>
                        <form action="{{ route('user.message.contactus') }}" method="POST" class="commentForm">
                            @csrf
                            @if ($errors->any())
                            @foreach ($errors->all() as $error)
                            <p style="color:red;">{{$error}}</p>
                            @endforeach
                            @endif
                            <div class="row mx-n2">
                                <div class="col-12 col-sm-6 px-2">
                                    <div class="form-group">
                                        <label class="d-block fontAlter font-weight-normal mb-2">{{ __('message.Name') }} <em class="req">*</em></label>
                                        <input type="text" name="name" class="form-control d-block w-100">
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6 px-2">
                                    <div class="form-group">
                                        <label class="d-block fontAlter font-weight-normal mb-2">{{ __('message.Email') }} <em class="req">*</em></label>
                                        <input type="email" name="email" class="form-control d-block w-100">
                                    </div>
                                </div>
                                <div class="col-12 px-2">
                                    <div class="form-group">
                                        <label class="d-block fontAlter font-weight-normal mb-2">{{ __('message.Phone_number') }} <em class="req">*</em></label>
                                        <input type="text" name="phone" class="form-control d-block w-100">
                                    </div>
                                </div>
                                <div class="col-12 px-2">
                                    <div class="form-group">
                                        <label class="d-block fontAlter font-weight-normal mb-2">{{ __('message.Your_Message') }}</label>
                                        <textarea class="form-control w-100 d-block" name="message"></textarea>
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
                            <button type="submit" class="btn btnTheme d-flex font-weight-bold text-capitalize position-relative border-0 p-0 mt-4 btnWidthSmall" data-hover="{{ __('message.send_message') }}">
                                <span class="d-block btnText">{{ __('message.send_message') }}</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@section('script')

@stop

@endsection('section')