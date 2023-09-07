<article class="aboutMayorBlock pt-md-7 pt-xl-11 pb-7 pb-md-13 pb-lg-20 pb-xl-28">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-6 pt-4">
                <h2 class="lh44 mb-6">
                    @if(session()->get("lang_code") == "en")
                    {{ $head_message->intro }}
                    @elseif(session()->get("lang_code") == "am")
                    {{ $head_message->intro_am }}
                    @elseif(session()->get("lang_code") == "or")
                    {{ $head_message->intro_or }}
                    @else
                    {{ $head_message->intro }}
                    @endif
                </h2>

                <blockquote class="meetQuote fontAlter text-lDark mt-6 py-1 pl-4 pl-lg-8 pr-md-12 pr-lg-20 pr-xl-28">
                    @if(session()->get("lang_code") == "en")
                    {{ Str::limit($head_message->message, 200) }}
                    @elseif(session()->get("lang_code") == "am")
                    {{ Str::limit($head_message->message_am, 200) }}
                    @elseif(session()->get("lang_code") == "or")
                    {{ Str::limit($head_message->message_or, 200) }}
                    @else
                    {{ Str::limit($head_message->message, 200) }}
                    @endif
                    <a href="#" data-toggle="modal" data-target=".bd-example-modal-lg">{{ __('message.read_more') }}</a><br><br>
                    <cite class="d-block fsNormal" style="font-weight: bolder;">
                        @if(session()->get("lang_code") == "en")
                        {{ $head_message->full_name }}
                        @elseif(session()->get("lang_code") == "am")
                        {{ $head_message->full_name_am }}
                        @elseif(session()->get("lang_code") == "or")
                        {{ $head_message->full_name_or }}
                        @else
                        {{ $head_message->full_name }}
                        @endif

                        <span class="fontBase ctSubtitleText">, {{ __('message.head_office') }}</span>
                    </cite>
                </blockquote>

                <a href="{{ $setting->youtube }}" class="btnPlayLink fontAlter position-relative d-inline-block align-top mt-4 mt-lg-7 lightbox" data-fancybox="true">
                    <i class="icnPlay d-flex align-items-center justify-content-center position-absolute fas fa-play rounded-circle"><span class="sr-only">icon</span></i>
                    <div class="bplTextWrap">
                        <em class="d-block fsNormal">
                            <span class="d-block">{{ __('message.video_intro') }}</span>
                            <span class="d-block">{{ __('message.about_video') }}</span>
                        </em>
                    </div>
                </a>
            </div>
            <div class="col-12 col-md-6">
                <div class="imgTwoImageHolder position-relative mt-7 mt-md-0 mb-20 mb-md-0">
                    <span class="img img1 position-relative d-block">
                        <img src="{{ asset('uploads/Head/'.$head_message->photo) }}" class="img-fluid" alt="image description">
                    </span>
                    <!-- <span class="img img2 d-block position-absolute">
                        <img src="/Smart/Front/images/img08.jpg" class="img-fluid" alt="image description">
                    </span> -->
                    <span class="itihBgPattern position-absolute">
                        <img src="/Smart/Front/images/bgPattern1.png" class="img-fluid" alt="pattern">
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="container">
                    <p style="margin: 20px;">
                        @if(session()->get("lang_code") == "en")
                        {{ $head_message->message }}
                        @elseif(session()->get("lang_code") == "am")
                        {{ $head_message->message_am }}
                        @elseif(session()->get("lang_code") == "or")
                        {{ $head_message->message_or }}
                        @else
                        {{ $head_message->message }}
                        @endif
                    </p>
                </div>

            </div>
        </div>
    </div>
</article>