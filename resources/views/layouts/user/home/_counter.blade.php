<aside class="counterftAsideBlock position-relative text-center text-white d-flex bg-dark">
    <div class="alignHolder d-flex align-items-center w-100 position-relative">
        <div class="align w-100 pt-9 pb-5">
            <div class="container">
                <ul class="list-unstyled cfbFeatList d-flex flex-wrap mb-0 justify-content-center text-white">
                    <li>
                        <span class="icnWrap d-flex align-items-center justify-content-center w-100 mb-4">
                            <i class="fa-solid fa-people-arrows" style="color: white;"></i> </span>
                        <h3 class="fwSemiBold text-white textCount mb-3"><span class="dataCount">{{ $setting->no_livers }}</h3>
                        <h4 class="subtitle mb-0 font-weight-normal">{{ __('message.people') }}</h4>
                    </li>
                    <li>
                        <span class="icnWrap d-flex align-items-center justify-content-center w-100 mb-4">
                            <i class="fa-brands fa-usps" style="color: white;"></i>
                        </span>
                        <h3 class="fwSemiBold text-white textCount mb-3"><span class="dataCount">{{ $setting->no_services }}</h3>
                        <h4 class="subtitle mb-0 font-weight-normal">{{ __('message.services_provide') }}</h4>
                    </li>
                    <li>
                        <span class="icnWrap d-flex align-items-center justify-content-center w-100 mb-4">
                            <i class="fa-solid fa-hashtag" style="color: white;"></i>
                        </span>
                        <h3 class="fwSemiBold text-white textCount mb-3"><span class="dataCount">{{ $setting->no_social }}</h3>
                        <h4 class="subtitle mb-0 font-weight-normal">{{ __('message.reached') }}</h4>
                    </li>
                    <li>
                        <span class="icnWrap d-flex align-items-center justify-content-center w-100 mb-4">
                            <i class="fa-solid fa-bars-progress" style="color: white;"></i>
                        </span>
                        <h3 class="fwSemiBold text-white textCount mb-3"><span class="dataCount">{{ $setting->no_projects }}</h3>
                        <h4 class="subtitle mb-0 font-weight-normal">{{ __('message.projects') }}</h4>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <span class="cfbBgWrap bgCover position-absolute h-100 w-100 inaccessible" style="background-image: url(/Smart/Front/images/bg01.png);"></span>
</aside>