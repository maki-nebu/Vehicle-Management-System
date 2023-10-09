@extends('layouts.user')
@section('title', $setting->siteTitle .' | Directorate Details')
@section('description', $setting->sitedescription)
@section('view', $setting->sitedescription)
@section('author', $setting->siteTitle)
@section('keywords', $setting->keywords)
@section('image', env('APP_URL') . '/uploads/Setting/' . $setting->logo_white)
@section('content')
<header class="pageMainHead d-flex position-relative bgCover w-100 text-white" style="background-image: url(/Smart/Front/images/aa.jpg);">
    <div class="alignHolder d-flex w-100 align-items-center">
        <div class="align w-100 position-relative">
            <div class="container">
                <h1 class="text-white mb-2">{{ __('message.directorates') }}</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrWhite rounded-0 border-0 p-0 fontAlter mb-0">
                        <li class="breadcrumb-item"><a href="/">{{ __('message.home') }}</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('front.directorates') }}">{{ __('message.directorates') }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($directorate->name, 30) }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</header>
<article class="dsSingleContent pt-7 pb-2 pt-md-10 pb-md-1 pt-lg-16 pb-lg-10 pt-xl-21 pb-xl-16">
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-8 col-xl-9 order-lg-2 mb-6">
                <div class="pl-xl-14">
                    <header class="fzMedium mb-9">
                        <h2 class="fwSemiBold h2vii">{{ $directorate->name }}</h2>
                    </header>
                    <div class="overflow-hidden mb-3 mb-lg-7">
                        <div class="dscInnerSliderWrap float-sm-right mb-7 mb-sm-0 mt-sm-2 ml-auto mr-auto mr-sm-0 ml-sm-12">
                            
                        
                        <h3 class="mb-4 text-center">{{ __('message.Directorate_Director') }}</h3>
                        <h3 class="mb-4 text-center">{{ $directorate->director_name }}</h3>
                            <div class="dcsInnSlider">
                                <div>
                                    <div class="dcsisImageHolder">
                                        <img src="{{ asset('uploads/Directorate/'.$directorate->director_photo) }}" class="img-fluid w-100" alt="image description">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p>
                            {{ $directorate->description }}
                        </p>
                        <h3 class="mb-4">{{ __('message.Directorate_Directors_Message') }}</h3>
                        <blockquote>
                            <q>
                                {{ $directorate->message }}
                            </q>
                        </blockquote>
                    </div>
                    <div class="dcsPatchWrap mb-5">
                        <h3 class="mb-4">{{ __('message.Service_under_the_directorate') }}:</h3>

                        <div class="row mt-6 mt-lg-10">
                            @forelse($services as $service)
                            <div class="col-12 col-md-6" href="{{ route('front.service.detail', $service->id) }}">
                                <article class="dcsColumn d-flex position-relative bg-white overflow-hidden mb-6">
                                    <div class="alignHolder w-100 d-flex align-items-center">
                                        <div class="align w-100 py-2 px-3 px-xl-6">
                                            <i class="fa-solid fa-check d-flex align-items-center icnWrap mb-4"><span class="sr-only">icon</span></i>
                                            <a href="{{ route('front.service.detail', $service->id) }}">
                                                <h3 class="fwMedium">{{ $service->name }}</h3>
                                            </a>
                                            <div class="dcscCaptionWrap">
                                                <p>{{ Str::limit($directorate->department_name, 30) }}</p>
                                                <i class="fa-solid fa-check icnWatermark position-absolute ml-1"><span class="sr-only">icon</span></i>
                                            </div>
                                        </div>
                                    </div>
                                </article>
                            </div>
                            @empty
                            <p>{{ __('message.nothing') }}</p>
                            @endforelse
                        </div>
                    </div>

                    <hr class="mt-12 mb-7">
                </div>
            </div>
            <div class="col-12 col-lg-4 col-xl-3 order-lg-1 mb-6">
                <aside class="dscSidebar pt-1 mr-xl-n5">
                    <nav class="widget mb-6 mb-lg-10 widgetDepartsNav widgetBgLight py-5 px-6">
                        <h3 class="fwSemiBold mb-4">
                            <a href="{{ route('front.directorates') }}" class="btnDcsBack align-middle mr-1"><i class="fas fa-chevron-left"><span class="sr-only">icon</span></i></a>
                            {{ __('message.All_Directorates') }}
                        </h3>
                        <ul class="list-unstyled pl-0 mx-n2 mb-0 mb-3">
                            @forelse($directorates as $directorate)
                            <li>
                                <a href="{{ route('front.directorate.detail', $directorate->slug) }}">{{ $directorate->name }}</a>
                            </li>
                            @empty
                            <p>{{ __('message.nothing') }}</p>
                            @endforelse
                        </ul>
                    </nav>

                    <div class="widget mb-6 mb-lg-10 widgetHelp bg-lDark pt-5 px-6 pb-8 position-relative">
                        <i class="icnWrap icomoon-chatq text-white d-block mb-3"><span class="sr-only">icon</span></i>
                        <h3 class="h3Medium text-white mb-2">{{ __('message.need_help') }}</h3>
                        <p>{{ __('message.need_desc') }}</p>
                        <a href="{{ route('front.contactus') }}" class="btn btnTheme btn-sm font-weight-bold text-capitalize position-relative border-0 p-0" data-hover="Contact now">
                            <span class="d-block btnText">{{ __('message.contact_now') }}</span>
                        </a>
                        <i class="whWatermarkIcn icomoon-helpc position-absolute"><span class="sr-only">icon</span></i>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</article>
@section('script')

@stop

@endsection('section')