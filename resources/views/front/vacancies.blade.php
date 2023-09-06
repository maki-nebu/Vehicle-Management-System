@extends('layouts.user')
@section('title', $setting->siteTitle .' | Vacancies')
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
                        <li class="breadcrumb-item active" aria-current="page">{{ __('message.vacancies') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</header>
<section class="ItemfullBlock pt-7 pb-7 pt-md-10 pb-md-9 pt-lg-14 pb-lg-13 pt-xl-22 pb-xl-19">
    <div class="container">
        <div class="pt-7 pb-6 pt-lg-11 pb-lg-9 pt-xl-14 pb-xl-12">
            @forelse($vacancies as $key => $vacancy)
            <article class="ueEveColumn__list position-relative px-4 py-3 px-lg-8 py-lg-6">
                <div class="d-lg-flex align-items-md-center">
                        <div class="descrWrap flex-grow-1">
                            <strong class="tagTitle d-block text-secondary fwSemiBold mb-2">{{ $vacancy->job_title }}</strong>
                            <h6 class="fwMedium">
                                <a href="{{ route('front.vacancy.detail', $vacancy->slug) }}">{!! Str::limit($vacancy->job_description, 100) !!}</a>
                            </h6>
                            <ul class="list-unstyled ueScheduleList mb-0">
                                <li>
                                    <i class="icomoon-clock icn position-absolute"><span class="sr-only">icon</span></i>
                                    {{ $vacancy->career_level }}
                                </li>
                                <li>
                                    <i class="icomoon-location icn position-absolute"><span class="sr-only">icon</span></i>
                                    {{ $vacancy->employment_type }}
                                </li>
                            </ul>
                        </div>
                        <a href="{{ route('front.vacancy.detail', $vacancy->slug) }}" class="btn btnCustomLightOutline bdrWidthAlter btn-sm text-capitalize position-relative border-0 p-0 flex-shrink-0 ml-md-4" data-hover="{{ __('message.more_details') }}">
                            <span class="d-block btnText">{{ __('message.more_details') }}</span>
                        </a>
                    </div>
                </div>
            </article>
            @empty
            <p>{{ __('message.nothing') }}</p>
            @endforelse
        </div>

    </div>
</section>
@section('script')

@stop

@endsection('section')