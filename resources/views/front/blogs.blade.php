@extends('layouts.user')
@section('title', $setting->siteTitle .' | News')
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
                <h1 class="text-white mb-2">{{ __('message.news') }}</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrWhite rounded-0 border-0 p-0 fontAlter mb-0">
                        <li class="breadcrumb-item"><a href="/">{{ __('message.home') }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('message.news') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</header>
<section class="ItemfullBlock pt-7 pb-7 pt-md-10 pb-md-9 pt-lg-14 pb-lg-13 pt-xl-22 pb-xl-19">
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-9 mb-6">
                <div class="pr-lg-5 pr-xl-15">
                    <div class="row">
                        @forelse($blogs as $key => $blog)
                        <div class="col-12 col-md-6">
                            <article class="npbColumn shadow bg-white mb-6 mb-xl-12">
                                <div class="imgHolder position-relative">
                                    <a href="{{ route('single.blog.detail', $blog->blog_slug) }}">
                                        @if(is_array($blog->blog_image) || is_object($blog->blog_image))
                                        <img src="{{ asset('uploads/Blog/'.$blog->blog_image[0]) }}" class="img-fluid w-100 d-block" alt="image description">
                                        @else
                                        <img src="{{ asset('uploads/Blog/'.$blog->blog_image) }}" class="img-fluid w-100 d-block" alt="image description">
                                        @endif
                                    </a>
                                    <time datetime="2011-01-12" class="npbTimeTag font-weight-bold fontAlter position-absolute text-white px-2 py-1">{{ Carbon\Carbon::parse($blog->created_at)->format('F d, Y') }}</time>
                                </div>
                                <div class="npbDescriptionWrap px-5 pt-8 pb-5">
                                    <strong class="d-block npbcmWrap font-weight-normal mb-1">
                                        <span class="mr-5">In {{ $blog->blogcategory->name ?? 'Uncategorized' }}</span>
                                        <i class="fa-solid fa-comments"></i> {{ $blog->comments->count() ?? 0 }}
                                    </strong>
                                    <h3 class="fwSemiBold mb-5">
                                        <a href="{{ route('single.blog.detail', $blog->blog_slug) }}">{{ Str::limit($blog->title, 50) }}</a>
                                    </h3>
                                    <a href="{{ route('single.blog.detail', $blog->blog_slug) }}" class="btnCr d-inline-block align-top fontAlter">{{ __('message.continue') }}  <i class="fa-solid fa-arrow-right"></i></a>
                                </div>
                            </article>
                        </div>
                        @empty
                        <p>{{ __('message.nothing') }}</p>
                        @endforelse

                    </div>
                    <!-- <nav aria-label="Page navigation">
                        <ul class="pagination justify-content-center pt-2">
                            <li class="page-item disabled">
                                <a class="page-link" href="javascript:void(0);">Previous</a>
                            </li>
                            <li class="page-item active" aria-current="page">
                                <a class="page-link" href="javascript:void(0);">1 <span class="sr-only">(current)</span></a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="javascript:void(0);">2</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="javascript:void(0);">Next <i class="fas fa-chevron-right icn"><span class="sr-only">icon</span></i></a>
                            </li>
                        </ul>
                    </nav> -->
                </div>
            </div>
            <div class="col-12 col-lg-3 mb-6">
                <div class="ml-lg-n5">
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
                                    <a href="javascript:void(0);">{{ $category->name }}</a>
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
</section>

@section('script')

@stop

@endsection('section')