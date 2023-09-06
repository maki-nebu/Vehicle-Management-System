@extends('layouts.user')
@section('title', $setting->siteTitle .' | Home Page')
@section('description', $setting->sitedescription)
@section('view', $setting->sitedescription)
@section('author', $setting->siteTitle)
@section('keywords', $setting->keywords)
@section('image', env('APP_URL') . '/uploads/Setting/' . $setting->logo_white)
@section('content')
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
@include('layouts.user.home._banner')
@include('layouts.user.home._departments')
@include('layouts.user.home._directorates')
@include('layouts.user.home._head_message')
@include('layouts.user.home._counter')
@include('layouts.user.home._events')
@include('layouts.user.home._news')
@include('layouts.user.home._explore_services')
@include('layouts.user.home._gallery_highlights')
@section('script')

@stop

@endsection('section')