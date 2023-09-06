@extends('layouts.user')
@section('title', $setting->siteTitle .' | Event Details')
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
                <h1 class="text-white mb-2">{{ __('message.events') }}</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrWhite rounded-0 border-0 p-0 fontAlter mb-0">
                        <li class="breadcrumb-item"><a href="/">{{ __('message.home') }}</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('front.events') }}">{{ __('message.events') }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $event->title }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</header>
<article class="ItemfullBlock pt-7 pb-7 pt-md-10 pb-md-9 pt-lg-14 pb-lg-13 pt-xl-22 pb-xl-19">
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-9 mb-6">
                <div class="pr-lg-5 pr-xl-15 bodyFontAlter">
                    <header class="dtlItemHeader mt-n1 mb-10">
                        <strong class="dtlihTitle d-block">{{ __('message.in') }} <a href="javascript:void(0);">{{ $event->eventcategory->name ?? 'Uncategorized' }}</a></strong>
                        <h2 class="mb-9">{{ $event->event_title }}</h2>
                        <div class="imgHolder">
                            @if(is_array($event->event_images) || is_object($boat->event_images))
                            <img src="{{ asset('uploads/Event/'.$event->event_images[0]) }}" style=" width: 100%;height: 100%;object-fit: cover;" class="img-fluid d-block w-100" alt="image description">
                            @else
                            <img src="{{ asset('uploads/Event/'.$event->event_images) }}" style=" width: 100%;height: 100%;object-fit: cover;" class="img-fluid d-block w-100" alt="image description">
                            @endif
                        </div>
                        <address class="mb-0 dtlhDress fontAlter">
                            <div class="row no-gutters">
                                <div class="col-12 col-sm-4 px-4 px-md-7 pt-6 pb-12">
                                    <strong class="d-block title fwSemiBold mb-2">{{ __('message.Start_Date') }}</strong>
                                    <span class="d-block">
                                        <time datetime="2011-01-12">{{ Carbon\Carbon::parse($event->start_date)->format('F d, Y') }}</time>
                                    </span>
                                    <i class="icomoon-calendar icnWatermark"><span class="sr-only">icon</span></i>
                                </div>
                                <div class="col-12 col-sm-4 px-4 px-md-7 pt-6 pb-12">
                                    <strong class="d-block title fwSemiBold mb-2">{{ __('message.End_Date') }}</strong>
                                    <span class="d-block">
                                        <time datetime="2011-01-12">{{ Carbon\Carbon::parse($event->end_date)->format('F d, Y') }}</time>
                                    </span>
                                    <i class="icomoon-clocko icnWatermark"><span class="sr-only">icon</span></i>
                                </div>
                                <div class="col-12 col-sm-4 px-4 px-md-7 pt-6 pb-12">
                                    <strong class="d-block title fwSemiBold mb-2">{{ __('message.location') }}</strong>
                                    <span class="d-block">{{ $event->venue_location }}</span>
                                </div>
                            </div>
                        </address>
                    </header>

                    <?php echo $event->description ?>

                    <ul class="nav nav-tabs scgTabList fontAlter mb-8" id="scgTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link" id="condet-tab" data-toggle="tab" href="#condet" role="tab" aria-controls="condet" aria-selected="false">{{ __('message.contact_details') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="gallery-tab" data-toggle="tab" href="#gallery" role="tab" aria-controls="gallery" aria-selected="false">Gallery</a>
                        </li>
                    </ul>
                    <div class="tab-content scgTabContent mb-10" id="scgTabsContent">
                        <div class="tab-pane fade show active" id="condet" role="tabpanel" aria-labelledby="condet-tab">
                            <div class="overflow-hidden">
                                <ul class="list-unstyled ueScheduleList">
                                    <li>
                                        <i class="fa-solid fa-location-dot icn position-absolute"><span class="sr-only">icon</span></i>
                                        9:30am - 1:00pm
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-location-dot icn position-absolute"></i>
                                        {{ $event->venue_location }}
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="gallery" role="tabpanel" aria-labelledby="gallery-tab">
                            <div class="overflow-hidden">
                                <ul class="list-unstyled d-flex flex-wrap scgGalleryList">
                                    @if(is_array($event->event_images) || is_object($boat->event_images))
                                    <li>
                                        <a href="{{ asset('uploads/Event/'.$event->event_images[0]) }}" class="lightbox" data-fancybox="true">
                                            <img src="{{ asset('uploads/Event/'.$event->event_images[0]) }}" class="img-fluid" alt="image description">
                                        </a>
                                    </li>
                                    @else
                                    <li>
                                        <a href="{{ asset('uploads/Event/'.$event->event_images) }}" class="lightbox" data-fancybox="true">
                                            <img src="{{ asset('uploads/Event/'.$event->event_images) }}" class="img-fluid" alt="image description">
                                        </a>
                                    </li>
                                    @endif

                                </ul>
                            </div>
                        </div>
                    </div>

                    <hr class="mt-6 mb-7 mb-md-11">
                    <h2 class="h2vii fwSemiBold mb-6">Related Events</h2>
                    <div class="row mb-4">
                        @forelse($related as $event)
                        <div class="col-12 col-md-6">
                            <article class="ueEveColumn position-relative shadow bg-white mb-6 w-100">
                                <div class="imgHolder position-relative">
                                    <a href="{{ route('front.event.detail', $event->slug) }}">
                                        @if(is_array($event->event_images) || is_object($boat->event_images))
                                        <img src="{{ asset('uploads/Event/'.$event->event_images[0]) }}" style=" width: 100%;height: 100%;object-fit: cover;" class="img-fluid d-block w-100" alt="image description">
                                        @else
                                        <img src="{{ asset('uploads/Event/'.$event->event_images) }}" style=" width: 100%;height: 100%;object-fit: cover;" class="img-fluid d-block w-100" alt="image description">
                                        @endif
                                    </a>
                                    <time class="ueTimeTag position-absolute text-center d-flex bg-white fontAlter fwSemiBold text-lDark text-uppercase" datetime="2011-01-12">
                                        <span class="d-block text-white textDay flex-shrink-0 font-weight-bold">08</span>
                                        <span class="d-block py-2 px-3">{{ Carbon\Carbon::parse($event->start_date)->format('F d, Y') }}</span>
                                    </time>
                                </div>
                                <div class="ueDescriptionWrap pt-5 pb-8 px-5">
                                    <strong class="d-block ueCatTitle fwSemiBold text-secondary mb-2">{{ $event->eventcategory->name ?? 'Uncategorized' }}</strong>
                                    <h3 class="h3Small fwMedium mb-3">
                                        <a href="{{ route('front.event.detail', $event->slug) }}">{{ $event->event_title }}</a>
                                    </h3>
                                    <address>
                                        <ul class="list-unstyled ueScheduleList">
                                            <li>
                                                <i class="fa-solid fa-location-dot"></i>
                                                {{ $event->venue_location }}
                                            </li>
                                        </ul>
                                    </address>
                                    <a href="{{ route('front.event.detail', $event->slug) }}" class="btn btnCustomLightOutline bdrWidthAlter btn-sm text-capitalize position-relative border-0 p-0 mt-3 align-top" data-hover="More Details">
                                        <span class="d-block btnText">More Details</span>
                                    </a>
                                </div>
                            </article>
                        </div>
                        @empty
                        <p>{{ __('message.nothing') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-3 mb-6">
                <div class="ml-lg-n5">
                    <aside class="sidebar">
                        <section class="widget widgetSearch mb-6 mb-lg-10">
                            <form action="{{ route('events.search') }}" method="get" class="searchForm">
                                @csrf
                                <div class="input-group">
                                    <input type="search" class="form-control" placeholder="{{ __('message.search_here') }}">
                                    <div class="input-group-append">
                                        <button class="btn btnTheme btnNoOver d-flex align-items-center justify-content-center" type="submit">
                                            <i class="icomoon-search"><span class="sr-only">search</span></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </section>
                        <nav class="widget widgetArchiveList mb-6 mb-lg-10">
                            <h3 class="fwMedium mb-5">{{ __('message.Categories') }}</h3>
                            <ul class="list-unstyled pl-0">
                                @forelse($categories as $category)
                                <li>
                                    <a href="{{ route('event.category', $category->name) }}">{{ $category->name }}</a>
                                </li>
                                @empty
                                <p>{{ __('message.nothing') }}</p>
                                @endforelse
                            </ul>
                        </nav>
                    </aside>
                </div>
            </div>
        </div>
    </div>
</article>
@section('script')

@stop

@endsection('section')