@extends('layouts.user')
@section('title', $setting->siteTitle .' | About Us')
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
                <h1 class="text-white mb-2">About</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrWhite rounded-0 border-0 p-0 fontAlter mb-0">
                        <li class="breadcrumb-item"><a href="/">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">About</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</header>
<article class="aboutWelcomeBlock pt-7 pb-7 pt-md-10 pb-md-10 pt-lg-16 pb-lg-16 pt-xl-22 pb-xl-22">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-6 d-md-flex align-items-md-center">
                <div class="w-100 pr-xl-12">
                    <header class="awbHeadingHead text-lDark mb-4">
                        <h2 class="mb-5">Welcome to Addis Ababa City Innovation and Technology Development Bureau (ITDB) </h2>
                        @if(session()->get("lang_code") == "en")
                        {!! $setting->about_note !!}
                        @elseif(session()->get("lang_code") == "am")
                        {!! $setting->about_note_am !!}
                        @elseif(session()->get("lang_code") == "or")
                        {!! $setting->about_note_or !!}
                        @else
                        {!! $setting->about_note !!}
                        @endif
                    </header>
                    <a href="{{ $setting->youtube }}" class="btnPlayLink fontAlter position-relative d-inline-block align-top mt-5 lightbox" data-fancybox="true">
                        <i class="icnPlay d-flex align-items-center justify-content-center position-absolute fas fa-play rounded-circle" aria-hidden="true"><span class="sr-only">icon</span></i>
                        <div class="bplTextWrap">
                            <em class="d-block fsNormal">
                                <span class="d-block">Video Intro</span>
                                <span class="d-block">About Our Municipal</span>
                            </em>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="awbImgHolder text-md-right mt-5 mt-md-0">
                    <img src="{{ asset('uploads/Setting/'.$setting->logo_white) }}" class="img-fluid" alt="image description">
                </div>
            </div>
        </div>
    </div>
</article>


@include('layouts.user.home._counter')

<article class="aboutWelcomeBlock pt-7 pb-7 pt-md-10 pb-md-10 pt-lg-16 pb-lg-16 pt-xl-22 pb-xl-22">
    <div class="container">
    <h2 class="mb-5">Mission </h2>
        @if(session()->get("lang_code") == "en")
        {!! $setting->mission !!}
        @elseif(session()->get("lang_code") == "am")
        {!! $setting->mission_am !!}
        @elseif(session()->get("lang_code") == "or")
        {!! $setting->mission_or !!}
        @else
        {!! $setting->mission !!}
        @endif
    </div>
    <div class="container">
    <h2 class="mb-5">Vision </h2>
        @if(session()->get("lang_code") == "en")
        {!! $setting->vision !!}
        @elseif(session()->get("lang_code") == "am")
        {!! $setting->vision_am !!}
        @elseif(session()->get("lang_code") == "or")
        {!! $setting->vision_or !!}
        @else
        {!! $setting->vision !!}
        @endif
    </div>
    <div class="container">
    <h2 class="mb-5">Values </h2>
        @if(session()->get("lang_code") == "en")
        {!! $setting->values !!}
        @elseif(session()->get("lang_code") == "am")
        {!! $setting->values_am !!}
        @elseif(session()->get("lang_code") == "or")
        {!! $setting->values_or !!}
        @else
        {!! $setting->values !!}
        @endif
    </div>
</article>
@section('script')

@stop

@endsection('section')