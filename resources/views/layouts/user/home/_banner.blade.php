<div class="introBlock ibSlider">
    @forelse($banners as $banner)
    <div>
        <article class="d-flex w-100 position-relative ibColumn text-white overflow-hidden">
            <div class="alignHolder d-flex align-items-center w-100">
                <div class="align w-100 pt-20 pb-20 pt-md-40 pb-md-30 px-md-17">
                    <div class="container position-relative">
                        <div class="row">
                            <div class="col-12 col-md-9 col-xl-7 fzMedium">
                                <h1 class="text-white mb-4 h1Large">
                                    @if(session()->get("lang_code") == "en")
                                    <h1 class="text-white mb-4 h1Large">{{ $banner->title_en }}</h1>
                                    @elseif(session()->get("lang_code") == "am")
                                    <h1 class="text-white mb-4 h1Large">{{ $banner->title_am }}</h1>
                                    @elseif(session()->get("lang_code") == "or")
                                    <h1 class="text-white mb-4 h1Large">{{ $banner->title_or }}</h1>
                                    @else
                                    <h1 class="text-white mb-4 h1Large">{{ $banner->title_en }}</h1>
                                    @endif
                                </h1>
                                @if(session()->get("lang_code") == "en")
                                <p>{{ $banner->subtitle_en }}</p>
                                @elseif(session()->get("lang_code") == "am")
                                <p>{{ $banner->subtitle_am }}</p>
                                @elseif(session()->get("lang_code") == "or")
                                <p>{{ $banner->subtitle_or }}</p>
                                @else
                                <p>{{ $banner->subtitle_en }}</p>
                                @endif
                                <a href="{{ route('front.aboutus') }}" class="btn btnTheme font-weight-bold btnMinSm text-capitalize position-relative border-0 p-0 mt-6" data-hover="{{ __('message.discover') }}">
                                    <span class="d-block btnText">{{ __('message.discover') }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <span class="ibBgImage bgCover position-absolute" style="background-image: url({{ asset('uploads/Banner/'.$banner->image) }});"></span>
        </article>
    </div>
    @empty
    <div>
        <article class="d-flex w-100 position-relative ibColumn text-white overflow-hidden">
            <div class="alignHolder d-flex align-items-center w-100">
                <div class="align w-100 pt-20 pb-20 pt-md-40 pb-md-30 px-md-17">
                    <div class="container position-relative">
                        <div class="row">
                            <div class="col-12 col-md-9 col-xl-7 fzMedium">
                                <h1 class="text-white mb-4 h1Large">Welcome to the Local Goverment Portal</h1>
                                <p>The Most Exciting guide to living, working, visiting and investing business.</p>
                                <a href="eventsList.html" class="btn btnTheme font-weight-bold btnMinSm text-capitalize position-relative border-0 p-0 mt-6" data-hover="{{ __('message.discover') }}">
                                    <span class="d-block btnText">{{ __('message.discover') }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <span class="ibBgImage bgCover position-absolute" style="background-image: url(/Smart/Front/images/img01.jpg);"></span>
        </article>
    </div>
    @endforelse


</div>