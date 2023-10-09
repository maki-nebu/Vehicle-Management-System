@extends('layouts.user')
@section('title', $setting->siteTitle .' | Home Page')
@section('description', $setting->sitedescription)
@section('view', $setting->sitedescription)
@section('author', $setting->siteTitle)
@section('keywords', $setting->keywords)
@section('image', env('APP_URL') . '/uploads/Setting/' . $setting->logo_white)
@section('css')
<style>
    .popup {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.7);
        z-index: 999;
    }

    .popup-content {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background-color: #fff;
        padding: 20px;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
        text-align: center;
    }

    .close {
        position: absolute;
        top: 10px;
        right: 10px;
        font-size: 20px;
        cursor: pointer;
    }

    /* Media Query for Mobile Views */
    @media (max-width: 768px) {
        .popup-content {
            display: none;
        }
    }
</style>

@stop
@section('content')
@if($visible->home_popup == '1')
<div class="popup" id="popup">
    <div class="popup-content">
        <span class="close" id="close-popup">&times;</span>
        <h2>{{ __('message.featured') }}</h2>
        <div class="row">
            @foreach ($featured_news as $news)
            <div class="col-md-4">
                <article class="npbColumn shadow bg-white mb-6">
                    <div class="imgHolder position-relative">
                        <a href="{{ route('single.blog.detail', $news->blog_slug) }}">
                            @if(is_array($news->blog_image) || is_object($news->blog_image))
                            <img src="{{ asset('uploads/Blog/'.$news->blog_image[0]) }}" class="img-fluid w-100 d-block" alt="image description">
                            @else
                            <img src="{{ asset('uploads/Blog/'.$news->blog_image) }}" class="img-fluid w-100 d-block" alt="image description">
                            @endif
                        </a>
                        <time datetime="2011-01-12" class="npbTimeTag font-weight-bold fontAlter position-absolute text-white px-2 py-1">{{ Carbon\Carbon::parse($news->start_date)->format('F d, Y') }}</time>
                    </div>
                    <div class="npbDescriptionWrap px-5 pt-8 pb-5">
                        <strong class="d-block npbcmWrap font-weight-normal mb-1">
                            <span class="mr-5">{{ Str::limit($news->blog_title, 100) }}</span>
                            <i class="fa-solid fa-comments"></i> {{ $news->comments->count() ?? 0 }}
                        </strong>
                        <h3 class="fwSemiBold mb-6">
                            <a href="{{ route('single.blog.detail', $news->blog_slug) }}">{{ Str::limit($news->title, 50) }}</a>
                        </h3>
                        <a href="{{ route('single.blog.detail', $news->blog_slug) }}" class="btnCr d-inline-block align-top fontAlter">{{ __('message.continue') }} <i class="icomoon-arrowRight bcIcn ml-2 align-middle"><span class="sr-only">icon</span></i></a>
                    </div>
                </article>
            </div>
            @endforeach
        </div>

    </div>
</div>
@endif

<!-- banners -->
@include('layouts.user.home._banner')

<!-- sectors -->
@if($visible->home_departments == '1')
@include('layouts.user.home._departments')
@endif

<!-- directorates -->
@if($visible->home_directorates == '1')
@include('layouts.user.home._directorates')
@endif
<!-- head message -->
@if($visible->home_head == '1')
@include('layouts.user.home._head_message')
@endif

<!-- counters -->
@if($visible->home_counters == '1')
@include('layouts.user.home._counter')
@endif
<!-- events -->
@if($visible->home_events == '1')
@include('layouts.user.home._events')
@endif
<!-- news -->
@if($visible->home_news == '1')
@include('layouts.user.home._news')
@endif

<!-- services -->
@if($visible->home_services == '1')
@include('layouts.user.home._explore_services')
@endif


@if($visible->home_gallery == '1')
@include('layouts.user.home._gallery_highlights')
@endif
@if($visible->home_mission == '1')
@include('layouts.user.home._miss')
@endif
@if($visible->home_app == '1')
@include('layouts.user.home._app')
@endif
@if($visible->home_testimony == '1')
@include('layouts.user.home._testimony')
@endif
@if($visible->home_address == '1')
@include('layouts.user.home._location')
@endif

@section('script')

@stop

@endsection('section')