@extends('layouts.user')
@section('title', $setting->siteTitle .' | About Us')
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
<header class="pageMainHead d-flex position-relative bgCover w-100 text-white" style="background-image: url(/Smart/Front/images/img37.jpg);">
    <div class="alignHolder d-flex w-100 align-items-center">
        <div class="align w-100 position-relative">
            <div class="container">
                <h1 class="text-white mb-2">About</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrWhite rounded-0 border-0 p-0 fontAlter mb-0">
                        <li class="breadcrumb-item"><a href="/">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">About</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</header>
<article class="aboutWelcomeBlock pt-7 pb-7 pt-md-10 pb-md-10 pt-lg-16 pb-lg-16 pt-xl-22 pb-xl-22">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-6 d-md-flex align-items-md-center">
                <div class="w-100 pr-xl-12">
                    <header class="awbHeadingHead text-lDark mb-4">
                        <h2 class="mb-5">Welcome to Addis Ababa City Innovation and Technology Development Bureau (ITDB) </h2>
                        @if(session()->get("lang_code") == "en")
                        {{ $setting->about_note }}
                        @elseif(session()->get("lang_code") == "am")
                        {{ $setting->about_note_am }}
                        @elseif(session()->get("lang_code") == "or")
                        {{ $setting->about_note_or }}
                        @else
                        {{ $setting->about_note }}
                        @endif
                    </header>
                    <a href="{{ $setting->youtube }}" class="btnPlayLink fontAlter position-relative d-inline-block align-top mt-5 lightbox" data-fancybox="true">
                        <i class="icnPlay d-flex align-items-center justify-content-center position-absolute fas fa-play rounded-circle" aria-hidden="true"><span class="sr-only">icon</span></i>
                        <div class="bplTextWrap">
                            <em class="d-block fsNormal">
                                <span class="d-block">Video Intro</span>
                                <span class="d-block">About Our Municipal</span>
                            </em>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="awbImgHolder text-md-right mt-5 mt-md-0">
                    <img src="{{ asset('uploads/Setting/'.$setting->logo_white) }}" class="img-fluid" alt="image description">
                </div>
            </div>
        </div>
    </div>
</article>
@include('layouts.user.home._counter')
<section class="prioritiesBlock bg-light pt-7 pb-4 pt-md-10 pb-md-7 pt-lg-16 pb-lg-10 pt-xl-22 pb-xl-16">
    <div class="container">
        <div class="row">
            <div class="col-12 col-xl-4 pt-xl-3">
                <header class="watermarkHeadingHead position-relative mb-7 mb-lg-10 mb-xl-0" data-watermark="03">
                    <h2 class="fwSemiBold h2Medium mb-4">Over three years <br>in the ruling</h2>
                    <p>Save the Children believes every child deserves a future. In the U.S. and around the world, we give children a healthy start in life the Chief may also be involved in fire prevention.</p>
                    <a href="javascript:void(0);" class="btn btn-outline-secondary bdrWidthAlter btnXsMinWidth text-capitalize position-relative border-0 p-0 font-weight-normal mt-3" data-hover="Learn More">
                        <span class="d-block btnText">Learn More</span>
                    </a>
                </header>
            </div>
            <div class="col-12 col-xl-8">
                <div class="row justify-content-center">
                    <div class="col-12 col-sm-6 col-md-4 d-flex">
                        <article class="prtColumn w-100 bg-white shadow d-flex text-center mb-6 pt-10 px-5 pb-7 hasOver">
                            <div class="alignHolder d-flex w-100">
                                <div class="align w-100">
                                    <i class="icnWrap d-flex align-items-center justify-content-center icomoon-ico20 mb-4"><span class="sr-only">icon</span></i>
                                    <h3 class="fwMedium pb-3 mb-5">Super power Administration</h3>
                                    <p>On top of our attention to Politician and service is a commitment to excellence all qualities admire.</p>
                                </div>
                            </div>
                        </article>
                    </div>
                    <div class="col-12 col-sm-6 col-md-4 d-flex">
                        <article class="prtColumn w-100 bg-white shadow d-flex text-center mb-6 pt-10 px-5 pb-7">
                            <div class="alignHolder d-flex w-100">
                                <div class="align w-100">
                                    <i class="icnWrap d-flex align-items-center justify-content-center icomoon-ico21 mb-4"><span class="sr-only">icon</span></i>
                                    <h3 class="fwMedium pb-3 mb-5">200 years of city history</h3>
                                    <p>In 1985, WinShape Camps launched life-changing summers with our very first overnight camp. </p>
                                </div>
                            </div>
                        </article>
                    </div>
                    <div class="col-12 col-sm-6 col-md-4 d-flex">
                        <article class="prtColumn w-100 bg-white shadow d-flex text-center mb-6 pt-10 px-5 pb-7">
                            <div class="alignHolder d-flex w-100">
                                <div class="align w-100">
                                    <i class="icnWrap d-flex align-items-center justify-content-center icomoon-ico22 mb-4"><span class="sr-only">icon</span></i>
                                    <h3 class="fwMedium pb-3 mb-5">Famous for lovly city spots</h3>
                                    <p>That early experience set the stage for how we do camps today creating fun and faithful places.</p>
                                </div>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="meetCouncilBlock noOverlay position-relative pt-7 pt-md-9 pt-lg-14 pt-xl-20 pb-3 pb-md-8 pb-lg-11 pb-xl-16">
    <div class="container">
        <header class="headingHead text-center cdTitle mb-7 mb-md-13">
            <h2 class="fwSemiBold mb-4">Meet City Council</h2>
            <p>The city council have the real super powers as administraion to lead country.</p>
        </header>
        <div class="row justify-content-center">
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                <article class="mccColumn bg-white shadow mb-6 mx-auto mx-sm-0">
                    <div class="imgHolder position-relative">
                        <img src="images/img19.jpg" class="img-fluid d-block w-100" alt="image description">
                        <div class="mcssHolder">
                            <ul class="mcssList list-unstyled rounded-pill bg-white overflow-hidden p-0 m-0 d-flex">
                                <li>
                                    <a href="javascript:void(0);" class="mcssLink" title="Twitter"><i class="vssIcn fab fa-twitter"></i></a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="mcssLink" title="Facebook"><i class="vssIcn fab fa-facebook-square"></i></a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="mcssLink" title="Linkedin"><i class="vssIcn fab fa-linkedin-in"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="mcCaptionWrap px-5 pt-5 pb-4 position-relative">
                        <h3 class="fwMedium h3Small mb-1">Cevin Peter</h3>
                        <h4 class="fwSemiBold fontBase text-secondary">City Council President</h4>
                        <hr class="mccSeprator mx-0 mt-4 mb-3">
                        <ul class="list-unstyled mccInfoList">
                            <li>
                                <a href="mailto:president@citygov.com">
                                    <i class="fas fa-envelope icn mr-1"><span class="sr-only">icon</span></i>
                                    president@citygov.com
                                </a>
                            </li>
                            <li>
                                <a href="tel:+918002359595">
                                    <i class="fas fa-phone-alt icn mr-1"><span class="sr-only">icon</span></i>
                                    (+91) 800 235 9595
                                </a>
                            </li>
                        </ul>
                    </div>
                </article>
            </div>
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                <article class="mccColumn bg-white shadow mb-6 mx-auto mx-sm-0">
                    <div class="imgHolder position-relative">
                        <img src="images/img20.jpg" class="img-fluid d-block w-100" alt="image description">
                        <div class="mcssHolder">
                            <ul class="mcssList list-unstyled rounded-pill bg-white overflow-hidden p-0 m-0 d-flex">
                                <li>
                                    <a href="javascript:void(0);" class="mcssLink" title="Twitter"><i class="vssIcn fab fa-twitter"></i></a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="mcssLink" title="Facebook"><i class="vssIcn fab fa-facebook-square"></i></a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="mcssLink" title="Linkedin"><i class="vssIcn fab fa-linkedin-in"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="mcCaptionWrap px-5 pt-5 pb-4 position-relative">
                        <h3 class="fwMedium h3Small mb-1">Carleno Emo</h3>
                        <h4 class="fwSemiBold fontBase text-secondary">City Auditor</h4>
                        <hr class="mccSeprator mx-0 mt-4 mb-3">
                        <ul class="list-unstyled mccInfoList">
                            <li>
                                <a href="mailto:auditor@citygov.com">
                                    <i class="fas fa-envelope icn mr-1"><span class="sr-only">icon</span></i>
                                    auditor@citygov.com
                                </a>
                            </li>
                            <li>
                                <a href="tel:+918002359590">
                                    <i class="fas fa-phone-alt icn mr-1"><span class="sr-only">icon</span></i>
                                    (+91) 800 235 9590
                                </a>
                            </li>
                        </ul>
                    </div>
                </article>
            </div>
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                <article class="mccColumn bg-white shadow mb-6 mx-auto mx-sm-0">
                    <div class="imgHolder position-relative">
                        <img src="images/img21.jpg" class="img-fluid d-block w-100" alt="image description">
                        <div class="mcssHolder">
                            <ul class="mcssList list-unstyled rounded-pill bg-white overflow-hidden p-0 m-0 d-flex">
                                <li>
                                    <a href="javascript:void(0);" class="mcssLink" title="Twitter"><i class="vssIcn fab fa-twitter"></i></a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="mcssLink" title="Facebook"><i class="vssIcn fab fa-facebook-square"></i></a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="mcssLink" title="Linkedin"><i class="vssIcn fab fa-linkedin-in"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="mcCaptionWrap px-5 pt-5 pb-4 position-relative">
                        <h3 class="fwMedium h3Small mb-1">Robert Peterson</h3>
                        <h4 class="fwSemiBold fontBase text-secondary">Health Director</h4>
                        <hr class="mccSeprator mx-0 mt-4 mb-3">
                        <ul class="list-unstyled mccInfoList">
                            <li>
                                <a href="mailto:director@citygov.com">
                                    <i class="fas fa-envelope icn mr-1"><span class="sr-only">icon</span></i>
                                    director@citygov.com
                                </a>
                            </li>
                            <li>
                                <a href="tel:+918002359591">
                                    <i class="fas fa-phone-alt icn mr-1"><span class="sr-only">icon</span></i>
                                    (+91) 800 235 9591
                                </a>
                            </li>
                        </ul>
                    </div>
                </article>
            </div>
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                <article class="mccColumn bg-white shadow mb-6 mx-auto mx-sm-0">
                    <div class="imgHolder position-relative">
                        <img src="images/img22.jpg" class="img-fluid d-block w-100" alt="image description">
                        <div class="mcssHolder">
                            <ul class="mcssList list-unstyled rounded-pill bg-white overflow-hidden p-0 m-0 d-flex">
                                <li>
                                    <a href="javascript:void(0);" class="mcssLink" title="Twitter"><i class="vssIcn fab fa-twitter"></i></a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="mcssLink" title="Facebook"><i class="vssIcn fab fa-facebook-square"></i></a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="mcssLink" title="Linkedin"><i class="vssIcn fab fa-linkedin-in"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="mcCaptionWrap px-5 pt-5 pb-4 position-relative">
                        <h3 class="fwMedium h3Small mb-1">Donald Trump</h3>
                        <h4 class="fwSemiBold fontBase text-secondary">Tax Collector</h4>
                        <hr class="mccSeprator mx-0 mt-4 mb-3">
                        <ul class="list-unstyled mccInfoList">
                            <li>
                                <a href="mailto:collector@citygov.com">
                                    <i class="fas fa-envelope icn"><span class="sr-only">icon</span></i>
                                    collector@citygov.com
                                </a>
                            </li>
                            <li>
                                <a href="tel:+918002359593">
                                    <i class="fas fa-phone-alt icn"><span class="sr-only">icon</span></i>
                                    (+91) 800 235 9593
                                </a>
                            </li>
                        </ul>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>
<aside class="vibrantAsideBlock position-relative text-center text-white overflow-hidden d-flex">
    <div class="alignHolder w-100 d-flex align-items-center">
        <div class="align w-100 position-relative py-5">
            <div class="container">
                <div class="mx-auto vabMaxWrap">
                    <h2 class="text-white h1 mb-2">Discover our lovely and vibrant city</h2>
                    <p>Experience the Tradition, Great and the Natural Beauty of the City</p>
                    <a href="javascript:void(0);" class="btn btnTheme font-weight-bold btnMinSm text-capitalize position-relative border-0 p-0 mt-6" data-hover="Explore City">
                        <span class="d-block btnText">Explore City</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="parallaxWindow w-100 position-absolute" data-parallax="scroll" data-image-src="images/img39.jpg"></div>
</aside>
<section class="latestNewBlock pt-7 pt-md-10 pt-lg-15 pb-2 pt-xl-21 pb-xl-6">
    <div class="container">
        <header class="headingHead mb-7 mb-md-9 mb-lg-13">
            <h2 class="fwSemiBold mb-2">Latest News &amp; Events</h2>
            <p>The news about recent activities for needed peoples claimed.</p>
        </header>
        <div class="row">
            <div class="col-12 col-lg-8">
                <div class="row">
                    <div class="col-12 col-md-6">
                        <article class="npbColumn shadow bg-white mb-6">
                            <div class="imgHolder position-relative">
                                <a href="newsSingle.html">
                                    <img src="images/img40.jpg" class="img-fluid w-100 d-block" alt="image description">
                                </a>
                                <time datetime="2011-01-12" class="npbTimeTag font-weight-bold fontAlter position-absolute text-white px-2 py-1">15 Oct 2020</time>
                            </div>
                            <div class="npbDescriptionWrap px-5 pt-8 pb-5">
                                <strong class="d-block npbcmWrap font-weight-normal mb-1">
                                    <span class="mr-5">In Goverment</span>
                                    <i class="icomoon-chat"><span class="sr-only">icon</span></i> 0
                                </strong>
                                <h3 class="fwSemiBold mb-6">
                                    <a href="newsSingle.html">List of City Weekend Celebrations</a>
                                </h3>
                                <a href="newsSingle.html" class="btnCr d-inline-block align-top fontAlter">Continue Reading <i class="icomoon-arrowRight bcIcn ml-2 align-middle"><span class="sr-only">icon</span></i></a>
                            </div>
                        </article>
                    </div>
                    <div class="col-12 col-md-6">
                        <article class="npbColumn shadow bg-white mb-6">
                            <div class="imgHolder position-relative">
                                <a href="newsSingle.html">
                                    <img src="images/img41.jpg" class="img-fluid w-100 d-block" alt="image description">
                                </a>
                                <time datetime="2011-01-12" class="npbTimeTag font-weight-bold fontAlter position-absolute text-white px-2 py-1">12 Oct 2020</time>
                            </div>
                            <div class="npbDescriptionWrap px-5 pt-8 pb-5">
                                <strong class="d-block npbcmWrap font-weight-normal mb-1">
                                    <span class="mr-5">In Culture</span>
                                    <i class="icomoon-chat"><span class="sr-only">icon</span></i> 2
                                </strong>
                                <h3 class="fwSemiBold mb-6">
                                    <a href="newsSingle.html">New Australian Economic Culture</a>
                                </h3>
                                <a href="newsSingle.html" class="btnCr d-inline-block align-top fontAlter">Continue Reading <i class="icomoon-arrowRight bcIcn ml-2 align-middle"><span class="sr-only">icon</span></i></a>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4 d-flex">
                <aside class="upcomingEveAside bg-white shadow w-100 mb-6 px-4 px-xl-10 pt-4 pt-xl-6 pb-5 pb-xl-10">
                    <h3 class="h3Medium fwSemiBold euTitle mb-3 mb-xl-6">Upcoming Events</h3>
                    <ul class="list-unstyled cdDocsList cdDocsListvii mb-0">
                        <li>
                            <h3 class="fwMedium cdTitle mb-1">
                                <a href="javascript:void(0);">Organizing City Photography Contest-2022</a>
                            </h3>
                            <time datetime="2011-01-12" class="d-block">Oct 01, 2022 @ 9:30 am - 1:00 pm</time>
                        </li>
                        <li>
                            <h3 class="fwMedium cdTitle mb-1">
                                <a href="javascript:void(0);">Cultural Festival &amp; Concert at Domanion</a>
                            </h3>
                            <time datetime="2011-01-12" class="d-block">Oct 15, 2022 @ 10:00 am</time>
                        </li>
                        <li>
                            <h3 class="fwMedium cdTitle mb-1">
                                <a href="javascript:void(0);">Annual Cycling Race 2020 for the Covid-19</a>
                            </h3>
                            <time datetime="2011-01-12" class="d-block">September 8, 2020</time>
                        </li>
                    </ul>
                </aside>
            </div>
        </div>
        <aside class="logosAsideBlock text-center py-5 py-md-7 py-lg-10 py-xl-16">
            <div class="lgsImagesSlider">
                @foreach($partners as $key=>$partner)
                <div>
                    <div class="lgsImageWrap px-2">
                        <img src="{{ asset('uploads/Partner/'.$partner->image) }}" class="img-fluid" alt="styles">
                    </div>
                </div>
                @endforeach
            </div>
        </aside>
    </div>
</section>
@section('script')

@stop

@endsection('section')