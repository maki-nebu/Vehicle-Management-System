@extends('layouts.user')
@section('title', $setting->siteTitle .' | Vacancy Details')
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
                <h1 class="text-white mb-2">{{ __('message.vacancies') }}</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrWhite rounded-0 border-0 p-0 fontAlter mb-0">
                        <li class="breadcrumb-item"><a href="/">{{ __('message.home') }}</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('front.vacancies') }}">{{ __('message.vacancies') }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($vacancy->job_title, 30) }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</header>
<article class="newsSingleWrap pt-7 pb-2 pt-md-9 pb-md-4 pt-lg-14 pb-lg-8 pt-xl-22 pb-xl-13">
    <div class="container">
        <div class="row">
            <div class="col-md-2"></div>
            <div class="col-12 col-lg-8 col-xl-9 mb-6">
                <div class="pr-xl-14">
                    <h3>{{ $vacancy->job_title }}</h3>
                    <h3>{{ __('message.job_application') }}</h3>
                    <p>{!! $vacancy->job_description !!}</p>
                    <h3>{{ __('message.how_to_apply') }}</h3>
                    <p>{!! $vacancy->how_to_apply !!}</p>
                    <h3>{{ __('message.requirements') }}</h3>
                    <p>{!! $vacancy->job_requirements !!}</p>
                    <a href="{{ route('front.apply.get', $vacancy->slug) }}" class="btn btn-primary">{{ __('message.apply') }}</a>
                </div>
            </div>
        </div>
    </div>
</article>
@section('script')

@stop

@endsection('section')