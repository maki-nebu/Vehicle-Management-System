<article class="dsSingleContent pt-7 pb-2 pt-md-10 pb-md-1 pt-lg-16 pb-lg-10  pb-xl-16">
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-12 col-xl-12 mb-6">
                <div class="pr-xl-14">
                    <header class="fzMedium mb-6">
                        <h2 class="fwSemiBold h2vii text-center">{{ $setting->siteTitle }}</h2>
                        <div class="row mt-8 mt-lg-14 mb-5">
                            <div class="col-12 col-md-4">
                                <article class="gbfColumn gbfcVII bg-white shadow text-center px-4 pt-2 pb-7 mb-6">
                                    <i class="icnWrap fa-solid fa-eye rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"><span class="sr-only"></span></i>
                                    <h3 class="mb-0 fwMedium h3Small position-relative pb-4">{{ __('message.mission') }}</h3>
                                    @if(session()->get("lang_code") == "en")
                                    {!! $setting->mission !!}
                                    @elseif(session()->get("lang_code") == "am")
                                    {!! $setting->mission_am !!}
                                    @elseif(session()->get("lang_code") == "or")
                                    {!! $setting->mission_or !!}
                                    @else
                                    {!! $setting->mission !!}
                                    @endif
                                </article>
                            </div>
                            <div class="col-12 col-md-4">
                                <article class="gbfColumn gbfcVII bg-white shadow text-center px-4 pt-2 pb-7 mb-6">
                                    <i class="icnWrap fa-solid fa-magnifying-glass-plus rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"><span class="sr-only"></span></i>
                                    <h3 class="mb-0 fwMedium h3Small position-relative pb-4">{{ __('message.vision') }}</h3>
                                    @if(session()->get("lang_code") == "en")
                                    {!! $setting->vision !!}
                                    @elseif(session()->get("lang_code") == "am")
                                    {!! $setting->vision_am !!}
                                    @elseif(session()->get("lang_code") == "or")
                                    {!! $setting->vision_or !!}
                                    @else
                                    {!! $setting->vision !!}
                                    @endif
                                </article>
                            </div>
                            <div class="col-12 col-md-4" style="list-style: none !important;">
                                <article class="gbfColumn gbfcVII bg-white shadow text-center px-4 pt-2 pb-7 mb-6">
                                    <i class="icnWrap fa-solid fa-heart-circle-plus rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"><span class="sr-only"></span></i>
                                    <h3 class="mb-0 fwMedium h3Small position-relative pb-4">{{ __('message.values') }}</h3>
                                    @if(session()->get("lang_code") == "en")
                                    {!! $setting->values !!}
                                    @elseif(session()->get("lang_code") == "am")
                                    {!! $setting->values_am !!}
                                    @elseif(session()->get("lang_code") == "or")
                                    {!! $setting->values_or !!}
                                    @else
                                    {!! $setting->values !!}
                                    @endif
                                </article>
                            </div>
                        </div>
                </div>
            </div>
        </div>
    </div>
</article>