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
                <h1 class="text-white mb-2">{{ __('message.about') }}</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrWhite rounded-0 border-0 p-0 fontAlter mb-0">
                        <li class="breadcrumb-item"><a href="/">{{ __('message.home') }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('message.about') }}</li>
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
                        <h2 class="mb-5">{{ __('message.welcome') }} </h2>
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
                                <span class="d-block">{{ __('message.video_intro') }}</span>
                                <span class="d-block">{{ __('message.about_video') }}</span>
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
<article class="briefHistoryBlock pt-7 pb-7 pt-md-10 pb-md-10 pt-lg-16 pb-lg-16 pt-xl-22 pb-xl-22">
    <div class="container containerSmall">
        <header class="headingHead mb-14">
            <h2 class="fwSemiBold text-center mb-7">{{ __('message.A_Brief_History_of_IDTB') }}</h2>

        </header>
    </div>

    <div class="timelineAreaWrap pt-6 pt-md-9 pt-lg-14">
        <div class="container containerMedium">
            <ul class="list-unstyled timelineList position-relative py-7 py-md-12 mb-0 mx-auto mx-sm-0">
                @forelse($histories as $key=>$history)
                <li>
                    <div class="imgHolder mt-2 mb-3 mb-sm-0">
                        <img src="{{ asset('uploads/History/'.$history->image) }}" class="img-fluid" alt="image description">
                    </div>
                    <div class="tlDescriptionWrap position-relative mt-1">
                        <strong class="tlTimeTitle fwSemiBold d-block fontAlter mb-1">
                            <time datetime="{{$history->year}}-01-12">{{ $history->year }}</time>
                        </strong>
                        <h3 class="fwSemiBold mb-4">{{ $history->title }}</h3>
                        <p>{!! $history->description !!}</p>
                    </div>
                </li>
                @empty
                <p>{{ __('message.nothing') }}</p>
                @endforelse

            </ul>
        </div>
    </div>
</article>
<article class="testimonialsBlock bgLight position-relative pt-12 pb-8 pb-md-10 pb-lg-15 py-xl-21">
    <div class="container">
        <header class="watermarkHeadingHead text-center position-relative mb-7 mb-lg-10" data-watermark="Testimonials">
            <h3 class="h3 h3vvii mb-0">{{ __('message.Feedback_From_Visitors') }}</h3>
        </header>
        <div class="row">
            <div class="col-12 col-md-10 offset-md-1 px-xl-13">
                <!-- quotesSlider -->
                <div class="quotesSlider">
                    @forelse($testimonies as $testimonial)
                    <div>
                        <!-- clientQuote -->
                        <blockquote class="clientQuote fontAlter position-relative pt-25 pt-sm-0 pl-sm-40 pl-lg-50 mb-0">
                            <q class="d-block position-relative mb-4 mb-md-6 mb-lg-7 pt-4 pl-8 pl-sm-0">{{ $testimonial->content }}</q>
                            <cite class="d-block pl-8 pl-sm-0">
                                <!-- profilePicWrap -->
                                <span class="profilePicWrap position-absolute overflow-hidden rounded-circle">
                                    <img src="{{ asset('uploads/Testimony/'.$testimonial->image) }}" class="img-fluid w-100 h-100 imgFit rounded-circle" alt="{{ $testimonial->fullname }}">
                                </span>
                                <span class="eWrap d-block">
                                    <strong class="d-block fwMedium text-capitalize mb-1">{{ $testimonial->fullname }}</strong>
                                    <strong class="d-block subtitle font-weight-normal fontBase">{{ $testimonial->title }}</strong>
                                </span>
                            </cite>
                        </blockquote>
                    </div>
                    @empty
                    <p>{{ __('message.nothing') }}</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</article>
<article class="aboutWelcomeBlock pt-7 pb-7 pt-md-10 pb-md-10 pt-lg-16 pb-lg-16 pt-xl-22 pb-xl-22">

    <header class="watermarkHeadingHead text-center position-relative mb-7 mb-lg-10">
        <h3 class="h3 h3vvii mb-0">{{ __('message.structure') }} </h3>
    </header>
    <div class="row justify-content-center">
        <!-- Center the tree -->
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <!-- Your other HTML code -->
                    <div class="tree table-responsive" style="justify-content: center;">
                        <ul>
                            <li>
                                <div class="bureau-name">
                                    <a>
                                        <img src="{{ asset('uploads/Head/'.$head->photo) }}" alt="">
                                        <p>{{ $head->full_name }}</p>
                                        <p>{{ __('message.head_office') }}</p>
                                    </a>
                                </div>
                                <ul>
                                    @foreach ($departments as $department)
                                    <li>
                                        <a href="{{ route('front.department.detail', $department->slug) }}"><img src="{{ asset('uploads/Department/'.$department->director_photo) }}"><br><span>{{ \Illuminate\Support\Str::limit($department->department_name, 20) }}</span></a>
                                        <ul>
                                            @foreach ($department->directorates as $directorate)
                                            <li>
                                                <a href="{{ route('front.directorate.detail', $directorate->slug) }}"><img src="{{ asset('uploads/Directorate/'.$directorate->director_photo) }}"><br><span>{{ \Illuminate\Support\Str::limit($directorate->name, 15) }}</span></a>
                                            </li>
                                            @endforeach
                                        </ul>
                                    </li>
                                    @endforeach
                                </ul>
                            </li>
                        </ul>
                    </div>
                    <!-- Your other HTML code -->
                </div>
            </div>
            <!-- end card body-->
        </div>
        <!-- end card -->
    </div>

</article>

@include('layouts.user.home._counter')

<article class="aboutWelcomeBlock pt-7 pb-7 pt-md-10 pb-md-10 pt-lg-16 pb-lg-16 pt-xl-22 pb-xl-22">
    <div class="container">
        <h2 class="mb-5">{{ __('message.mission') }} </h2>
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
        <h2 class="mb-5">{{ __('message.vision') }} </h2>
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
        <h2 class="mb-5">{{ __('message.values') }} </h2>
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