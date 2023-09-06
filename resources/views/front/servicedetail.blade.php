@extends('layouts.user')
@section('title', $setting->siteTitle .' | Service Details')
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
                <h1 class="text-white mb-2">{{ $service->name }}</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrWhite rounded-0 border-0 p-0 fontAlter mb-0">
                        <li class="breadcrumb-item"><a href="/">{{ __('message.home') }}</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('front.services') }}">{{ __('message.services') }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $service->name }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</header>
<article class="dsSingleContent pt-7 pb-2 pt-md-10 pb-md-1 pt-lg-16 pb-lg-10 pt-xl-21 pb-xl-16">
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-8 col-xl-9 mb-6">
                <div class="pr-xl-14">
                    <header class="fzMedium mb-6">
                        <h2 class="fwSemiBold h2vii">{{ $service->name }}</h2>

                    </header>
                    <div class="overflow-hidden mt-6 mb-5 mt-md-9 mb-md-7">
                        <div class="imgLeft text-center text-md-left mb-4 mb-md-0 mr-4 mr-md-8 pt-lg-1">
                            <img src="/Smart/Front/images/services.jpg" class="img-fluid shadow" alt="image description">
                        </div>
                        <div class="descrWrap overflow-hidden">
                            <p>{{ $service->description }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4 col-xl-3 mb-6">
                <aside class="dscSidebar pt-1 ml-xl-n5">
                    <nav class="widget mb-6 mb-lg-10 widgetDepartsNav widgetBgLight py-5 px-6">
                        <h3 class="fwSemiBold mb-4">
                            <a href="javascript:void(0);" class="btnDcsBack align-middle mr-1"><i class="fas fa-chevron-left"><span class="sr-only">icon</span></i></a>
                            {{ __('message.All_Services') }}
                        </h3>
                        <ul class="list-unstyled pl-0 mx-n2 mb-0 mb-3">
                            @forelse($services as $service)
                            <li>
                                <a href="{{ route('front.service.detail', $service->id) }}">{{ $service->name }}</a>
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