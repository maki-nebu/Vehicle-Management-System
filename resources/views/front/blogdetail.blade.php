@extends('layouts.user')
@section('title', $setting->siteTitle .' | News')
@section('description', $setting->sitedescription)
@section('view', $setting->sitedescription)
@section('author', $setting->siteTitle)
@section('keywords', $setting->keywords)
@section('image', env('APP_URL') . '/uploads/Setting/' . $setting->logo_white)
@section('css')
<!-- BEGIN SHAREAHOLIC CODE -->
<link rel="preload" href="https://cdn.shareaholic.net/assets/pub/shareaholic.js" as="script" />
<meta name="shareaholic:site_id" content="9cb2d549cda09636f3d160a9f9d3d59b" />
<script data-cfasync="false" async src="https://cdn.shareaholic.net/assets/pub/shareaholic.js"></script>
<script src='https://www.google.com/recaptcha/api.js'></script>
<!-- END SHAREAHOLIC CODE -->
@stop
@section('content')
<header class="pageMainHead d-flex position-relative bgCover w-100 text-white" style="background-image: url(/Smart/Front/images/aa.jpg);">
    <div class="alignHolder d-flex w-100 align-items-center">
        <div class="align w-100 position-relative">
            <div class="container">
                <h1 class="text-white mb-2">{{ Str::limit($blog->blog_title, 30) }}</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrWhite rounded-0 border-0 p-0 fontAlter mb-0">
                        <li class="breadcrumb-item"><a href="/">{{ __('message.home') }}</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('front.blogs') }}">{{ __('message.news') }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($blog->blog_title, 30) }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</header>
<article class="newsSingleWrap pt-7 pb-2 pt-md-9 pb-md-4 pt-lg-14 pb-lg-8 pt-xl-22 pb-xl-13">
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-8 col-xl-9 mb-6">
                <div class="pr-xl-14">
                    <div class="imgHolder mb-4 mb-md-8 position-relative">
                        <div class="nrcImageSlider">
                            @if(is_array($blog->blog_image) || is_object($blog->blog_image))
                            {{$blog->blog_image}}
                            @foreach($blog->blog_image as $key=>$image)
                            <div>
                                <div class="imgWrap">
                                    <img src="{{ asset('uploads/Blog/'.$blog->blog_image[$key]) }}" class="img-fluid w-100" alt="image description">
                                </div>
                            </div>
                            @endforeach
                            @else
                            <div>
                                <div class="imgWrap">
                                    <img src="{{ asset('uploads/Blog/'.$blog->blog_image) }}" class="img-fluid w-100" alt="image description">
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                    <header class="nrcHead">
                        <strong class="d-block fwMedium title mb-1">
                            <i class="fa-solid fa-clock"></i>
                            <time datetime="2011-01-12">{{ Carbon\Carbon::parse($blog->created_at)->format('F d, Y') }}</time>
                            - {{ __('message.in') }}
                            <a href="javascript:void(0);" class="text-lDark">{{ $blog->blogcategory->name ?? 'Uncategorized' }}</a>
                            &nbsp;&nbsp;
                            <i class="fa-solid fa-comments"></i> {{ $blog->comments->count() ?? 0 }}
                        </strong>
                        <h2 class="h2vii fwSemiBold mb-5">{{ $blog->blog_title }}</h2>
                    </header>

                    {!! $blog->description !!}

                    <hr>
                    @if(!is_null($blog->comments))
                    <h3>Comments</h3>
                    @forelse($comments as $comment)
                    <div class="col-md-12 d-flex px-md-2">
                        <!-- cDonCol -->
                        <div class="cDonCol rounded d-flex align-items-center w-100 py-4 px-5">
                            <span class="cDonImgWrap rounded-circle position-relative overflow-hidden d-flex justify-content-center align-items-center mr-3">{{$comment->name[0]}}</span>
                            <div class="cDonarInfoWrap">
                                <strong class="cDonarName fwNormal d-block">{{ $comment->name }}</strong>

                                <p>{{ $comment->content }}</p>
                            </div>
                        </div>
                    </div>
                    @empty
                    <p>{{ __('message.nothing') }}</p>
                    @endforelse
                    @endif
                    <div class="commentFormWrap">
                        <h2 class="fwSemiBold h2vii mb-6">{{ __('message.leave_comment') }}</h2>
                        <form action="{{ route('single.blog.comment', $blog->blog_slug) }}" method="post" class="commentForm">
                            @csrf
                            <div class="row mx-n2">
                                <div class="col-12 px-2">
                                    <div class="form-group">
                                        <textarea class="form-control w-100 d-block" name="content" required placeholder="{{ __('message.write') }}"></textarea>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6 px-2">
                                    <div class="form-group">
                                        <input type="text" class="form-control d-block w-100" placeholder="{{ __('message.Name') }}" name="name" required>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6 px-2">
                                    <div class="form-group">
                                        <input type="email" class="form-control d-block w-100" placeholder="{{ __('message.email') }}" name="email" required>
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
                            <button type="submit" class="btn btnTheme d-flex font-weight-bold text-capitalize position-relative border-0 p-0 mt-2 btnWidthSmall" data-hover="{{ __('message.post_now') }}">
                                <span class="d-block btnText">{{ __('message.post_comment') }}</span>
                            </button>
                        </form>
                    </div>
                </div>

            </div>
            <div class="col-12 col-lg-4 col-xl-3 mb-6">
                <aside class="dscSidebar pt-1 ml-xl-n5">
                    <aside class="sidebar">
                        <section class="widget widgetSearch mb-6 mb-lg-10">
                            <form action="{{ route('blogs.search') }}" method="post" class="searchForm">
                                @csrf
                                <div class="input-group">
                                    <input type="search" name="search" class="form-control" placeholder="{{ __('message.search_here') }}">
                                    <div class="input-group-append">
                                        <button class="btn btnTheme btnNoOver d-flex align-items-center justify-content-center" type="submit">
                                            <i class="fa-solid fa-magnifying-glass"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </section>
                        <nav class="widget widgetArchiveList mb-6 mb-lg-10">
                            <h3 class="fwMedium mb-5">{{ __('message.Categories') }}</h3>
                            <ul class="list-unstyled pl-0">
                                @forelse($categories as $key => $category)
                                <li>
                                    <a href="{{ route('blog.category', $category->name) }}">{{ $category->name }}</a>
                                </li>
                                @empty
                                <p>{{ __('message.nothing') }}</p>
                                @endforelse
                            </ul>
                        </nav>
                    </aside>
                </aside>
            </div>
        </div>
    </div>
</article>
@section('script')

@stop

@endsection('section')