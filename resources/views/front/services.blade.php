@extends('layouts.user')
@section('title', $setting->siteTitle .' | Services')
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
                <h1 class="text-white mb-2">{{ __('message.services') }}</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrWhite rounded-0 border-0 p-0 fontAlter mb-0">
                        <li class="breadcrumb-item"><a href="/">{{ __('message.home') }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('message.services') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</header>
<section class="servicesBlock pt-7 pb-4 pt-md-9 pb-md-7 pt-lg-13 pb-lg-11 pt-xl-20 pb-xl-17">
    <div class="container">
        <header class="headingHead text-center mb-8 mb-lg-12">
            <h2 class="fwSemiBold">{{ __('message.Find_Our_Services') }}</h2>
            <p>{{ __('message.Find_Our_Services_details') }}</p>
        </header>
        <div class="row justify-content-center">
            @forelse($services as $service)
            <div class="col-12 col-md-6 col-lg-4">
                <article class="dcsColumn d-flex position-relative bg-white overflow-hidden mb-6">
                    <div class="alignHolder w-100 d-flex align-items-center">
                        <div class="align w-100 py-2 px-3 px-xl-6">
                            <i class="{{$service->icon}} d-flex align-items-center icnWrap mb-4"><span class="sr-only">icon</span></i>
                            <h3 class="fwMedium">{{ $service->name }}</h3>
                            <div class="dcscCaptionWrap">
                                <p>{{ Str::limit($service->description, 200) }}</p>
                                <a href="{{ route('front.service.detail', $service->id) }}" class="readMoreLink fontAlter">{{ __('message.read_more') }} <i class="fas fa-arrow-right btnRmlIcn" aria-hidden="true"><span class="sr-only">icon</span></i></a>
                                <i class="{{$service->icon}} icnWatermark position-absolute ml-1"><span class="sr-only">icon</span></i>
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
</section>
@section('script')

@stop

@endsection('section')