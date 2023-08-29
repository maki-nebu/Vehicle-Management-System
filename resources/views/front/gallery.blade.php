@extends('layouts.user')
@section('title', $setting->siteTitle .' | Gallery')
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
<header class="pageMainHead d-flex position-relative bgCover w-100 text-white" style="background-image: url(/Smart/Front/images/img177.jpg);">
        <div class="alignHolder d-flex w-100 align-items-center">
            <div class="align w-100 position-relative">
                <div class="container">
                    <h1 class="text-white mb-2">Gallery</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrWhite rounded-0 border-0 p-0 fontAlter mb-0">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Gallery</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </header>
    <article class="ItemfullBlock portfolioSingle bodyFontAlter pt-7 pb-7 pt-md-10 pb-md-9 pt-lg-14 pb-lg-13 pt-xl-22 pb-xl-19">
        <div class="container">
            <div class="row mb-3 mb-md-6">
                @forelse($galleries as $key => $gallery)
                <div class="col-12 col-sm-6 col-lg-4">
                    <a href="{{ asset('uploads/Gallery/'.$gallery->image) }}" class="potSingGallery overflow-hidden mb-6 lightbox d-block w-100" data-fancybox="true">
                        <img src="{{ asset('uploads/Gallery/'.$gallery->image) }}" class="img-fluid" alt="image description">
                    </a>
                </div>
                @empty
                <p>Nothing was found</p>
                @endforelse
            </div>
        </div>
    </article>
@section('script')

@stop

@endsection('section')