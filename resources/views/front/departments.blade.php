@extends('layouts.user')
@section('title', $setting->siteTitle .' | Sectors')
@section('description', $setting->sitedescription)
@section('view', $setting->sitedescription)
@section('author', $setting->siteTitle)
@section('keywords', $setting->keywords)
@section('image', env('APP_URL') . '/uploads/Setting/' . $setting->logo_white)
@section('css')
<style>
    .pre_serve{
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
                <h1 class="text-white mb-2">{{ __('message.sectors') }}</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrWhite rounded-0 border-0 p-0 fontAlter mb-0">
                        <li class="breadcrumb-item"><a href="/">{{ __('message.home') }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('message.sectors') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</header>
<section class="exploreDepartmentsBlock pt-8 pb-4 pt-md-10 pb-md-7 pb-lg-10 pt-lg-14 pt-xl-20">
    <div class="container">
        <header class="headingHead text-center mb-8 mb-lg-13">
            <h2 class="mb-2">{{ __('message.Explore_Our_Sectors') }}</h2>
            <p>{{ __('message.Explore_Our_Sectors_details') }}</p>
        </header>
        <div class="row justify-content-center">
            @forelse($departments as $department)
            <div class="col-12 col-sm-6 col-lg-4 d-sm-flex">
                <article class="egdColumn shadow bg-white position-relative w-100 mb-6 mb-lg-12 text-center mx-auto">
                    <div class="imgHolder position-relative mb-5">
                        <img src="{{ asset('uploads/Department/'.$department->department_photo) }}"  class="img-fluid w-100 pre_serve" alt="image description">
                        <i class="{{$department->icon}} position-absolute icnWrap rounded-circle d-flex align-items-center justify-content-center shadow"></i>
                    </div>
                    <div class="egdcCaption py-4 px-3 py-md-8 px-md-6">
                        <h3 class="fwMedium">{{ $department->department_name }}</h3>
                        <p>{{ Str::limit($department->description, 100) }}</p>
                        <a href="{{ route('front.department.detail', $department->slug) }}" class="btn btn-outline-light btnNoOver d-block w-100 mt-7">{{ __('message.read_more') }} &nbsp;<i class="fa-solid fa-angle-right"></i></a>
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