@extends('layouts.user')
@section('title', $setting->siteTitle .' | Sector Details')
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
                <h1 class="text-white mb-2">{{ __('message.sectors') }}</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrWhite rounded-0 border-0 p-0 fontAlter mb-0">
                        <li class="breadcrumb-item"><a href="/">{{ __('message.home') }}</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('front.departments') }}">{{ __('message.sectors') }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($department->department_name, 30) }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</header>
<article class="dsSingleContent pt-7 pb-2 pt-md-10 pb-md-1 pt-lg-16 pb-lg-10 pt-xl-21 pb-xl-16">
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-8 col-xl-9 order-lg-2 mb-6">
                <div class="pl-xl-14">
                    <header class="fzMedium mb-9">
                        <h2 class="fwSemiBold h2vii">{{ $department->department_name }}</h2>

                    </header>
                    <div class="overflow-hidden mb-3 mb-lg-7">
                        <div class="dscInnerSliderWrap float-sm-right mb-7 mb-sm-0 mt-sm-2 ml-auto mr-auto mr-sm-0 ml-sm-12">
                            <div class="dcsInnSlider">
                                <div>
                                    <div class="dcsisImageHolder">
                                        <h3 class="mb-4 text-center">{{ __('message.sector_director') }}:</h3>
                                        <p class="text-center"> {{ $department->director_name }}</p>
                                        <img src="{{ asset('uploads/Department/'.$department->director_photo) }}" class="img-fluid w-100" alt="image description">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p>
                            {{ $department->description }}
                        </p>

                    </div>
                    <div class="dcsPatchWrap mb-5">
                        <h3 class="mb-4">{{ __('message.directorates_under') }}:</h3>

                        <div class="row mt-6 mt-lg-10">
                            @forelse($department->directorates as $directorate)
                            <div class="col-12 col-md-6">
                                <article class="dcsColumn d-flex position-relative bg-white overflow-hidden mb-6">
                                    <div class="alignHolder w-100 d-flex align-items-center">
                                        <div class="align w-100 py-2 px-3 px-xl-6">
                                            <i class="{{ $department->icon }} d-flex align-items-center icnWrap mb-4"><span class="sr-only">icon</span></i>
                                            <h3 class="fwMedium">{{ $directorate->name }}</h3>
                                            <div class="dcscCaptionWrap">
                                                <p>{{ Str::limit($department->description, 30) }}</p>
                                                <i class="{{ $department->icon }} icnWatermark position-absolute ml-1"><span class="sr-only">icon</span></i>
                                            </div>
                                        </div>
                                    </div>
                                </article>
                            </div>
                            @empty
                            <p>{{ __('message.nothing') }}</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4 col-xl-3 order-lg-1 mb-6">
                <aside class="dscSidebar pt-1 mr-xl-n5">
                    <nav class="widget mb-6 mb-lg-10 widgetDepartsNav widgetBgLight py-5 px-6">
                        <h3 class="fwSemiBold mb-4">
                            <a href="javascript:void(0);" class="btnDcsBack align-middle mr-1"><i class="fas fa-chevron-left"><span class="sr-only">icon</span></i></a>
                            {{ __('message.All_Departments') }}
                        </h3>
                        <ul class="list-unstyled pl-0 mx-n2 mb-0 mb-3">
                            @forelse($departments as $department)
                            <li>
                                <a href="{{ route('front.department.detail', $department->slug) }}">{{ $department->department_name }}</a>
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