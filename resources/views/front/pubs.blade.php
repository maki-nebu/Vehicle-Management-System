@extends('layouts.user')
@section('title', $setting->siteTitle .' | Publications')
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
                <h1 class="text-white mb-2">{{ __('message.publications') }}</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrWhite rounded-0 border-0 p-0 fontAlter mb-0">
                        <li class="breadcrumb-item"><a href="/">{{ __('message.home') }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('message.publications') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</header>
<article class="dsSingleContent pt-7 pb-2 pt-md-10 pb-md-1 pt-lg-16 pb-lg-10 pt-xl-21 pb-xl-16">
    <div class="container position-relative hasFilterPositioned">
        <div class="row">
            <div class="col-12 col-lg-8 col-xl-9 order-lg-2 mb-6">
                <div class="pl-xl-14">
                    <div class="row isoContentHolder">
                        @forelse($publications as $publication)
                        <div class="col-12 col-xl-6 cirep isoCol">
                            <div class="drDocColumn position-relative bg-white shadow px-7 pt-7 pb-6 mb-6">
                                <div class="d-flex mb-3">
                                    <span class="icnWrap flex-shrink-0 pt-1 mr-3">
                                        <img src="/Smart/Front/images/icodoc.png" class="img-fluid" alt="icon">
                                    </span>
                                    <div class="descrWrap">
                                        <h2 class="fwSemiBold">
                                            <a href="{{ route('single.publication.detail', $publication->slug) }}">{{ $publication->title }}</a>
                                        </h2>
                                        <strong class="d-block fileSize font-weight-normal">{{ Carbon\Carbon::parse($publication->created_at)->format('F d, Y') }} - In <a href="javascript:void(0);" class="text-lDark">{{ $event->publicationcategory->name ?? 'Uncategorized' }}</a></strong>
                                    </div>
                                </div>
                                <a href="{{ route('single.publication.detail', $publication->slug) }}" class="btn btn-outline-light btnAlterDark btnNoOver btn-sm">{{ __('message.view_document') }}</a>
                            </div>
                        </div>
                        @empty
                        <p>{{ __('message.nothing') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4 col-xl-3 order-lg-1 mb-6">
                <aside class="dscSidebar pt-1 mr-xl-n5">
                    <nav class="widget mb-6 mb-lg-10 widgetDepartsNav widgetBgLight py-5 px-6">
                        <h3 class="fwSemiBold mb-4">
                            <a href="{{ route('front.publications') }}" class="btnDcsBack align-middle mr-1"><i class="fas fa-chevron-left"><span class="sr-only">icon</span></i></a>
                            {{ __('message.all_publications') }}
                        </h3>
                        <ul class="list-unstyled pl-0 mx-n2 mb-0 mb-3">
                            @forelse($categories as $category)
                            <li>
                                <a href="{{ route('publication.category', $category->id) }}">{{ $category->name }}</a>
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