<div class="mapHolder position-relative py-10 py-md-15 py-xl-23">
    <div class="container">
        <div class="row ">
            <div class="col-12">
                <div class="contactCard shadow position-relative bg-white px-3 py-5 px-sm-5 py-sm-10 px-md-10">
                    <h2 class="fwSemiBold mb-8 h2vii">Do you have request? Call or visit us.</h2>
                    <h3 class="text-danger mb-6">{{ __('message.phone') }}: {{ $setting->phone }}</h3>
                    <address class="mb-0">
                        <span class="mb-1 h5">{{ __('message.location') }}:</span>
                        <p class="mb-6"><strong class="font-weight-normal">{{ $setting->SiteMoto }}</strong></p>
                    </address>
                </div>
            </div>
        </div>
    </div>
    <div class="ctMapWrap cmwBg position-absolute w-100 h-100">
        <iframe src="{{ $setting->google_map }}" width="100%" height="450" allowfullscreen="" loading="lazy"></iframe>
    </div>
</div>