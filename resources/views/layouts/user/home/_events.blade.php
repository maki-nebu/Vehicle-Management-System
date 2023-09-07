<section class="upcomeventsBlock position-relative pt-7 pb-3 pt-md-9 pb-md-6 pt-lg-14 pb-lg-11 pt-xl-20 pb-xl-16">
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-8">
                <div class="pr-lg-8">
                    <header class="headingHead mb-6 mb-lg-8 mb-xl-12">
                        <div class="row align-items-end">
                            <div class="col-12 col-sm-6 col-md-7">
                                <h2 class="mb-sm-0 fwSemiBold h2Small">{{ __('message.upcoming') }}</h2>
                            </div>
                            <div class="col-12 col-sm-6 col-md-5 d-sm-flex justify-content-sm-end">
                                <a href="{{ route('front.events') }}" class="btn-link fontAlter">{{ __('message.see_all_events') }} <i class="fas fa-chevron-right blIcn"><span class="sr-only">icon</span></i></a>
                            </div>
                        </div>
                    </header>
                    <div class="row">
                        @forelse($events as $key=>$event)
                        <div class="col-12 col-md-6">
                            <article class="ueEveColumn position-relative shadow bg-white mb-6">
                                <div class="imgHolder position-relative">
                                    <a href="{{ route('front.event.detail', $event->slug) }}">
                                        @if(is_array($event->event_images) || is_object($boat->event_images))
                                        <img src="{{ asset('uploads/Event/'.$event->event_images[0]) }}" style=" width: 100%;height: 100%;object-fit: cover;" class="img-fluid d-block w-100" alt="image description">
                                        @else
                                        <img src="{{ asset('uploads/Event/'.$event->event_images) }}" style=" width: 100%;height: 100%;object-fit: cover;" class="img-fluid d-block w-100" alt="image description">
                                        @endif
                                    </a>
                                    <time class="ueTimeTag position-absolute text-center d-flex bg-white fontAlter fwSemiBold text-lDark text-uppercase" datetime="2011-01-12">
                                        <span class="d-block text-white textDay flex-shrink-0 font-weight-bold">{{ $key+1 }}</span>
                                        <span class="d-block py-2 px-3">{{ Carbon\Carbon::parse($event->start_date)->format('F d, Y') }}</span>
                                    </time>
                                </div>
                                <div class="ueDescriptionWrap pt-5 pb-8 px-5">
                                    <strong class="d-block ueCatTitle fwSemiBold text-secondary mb-2">{{ $event->eventcategory->name ?? 'Uncategorized' }}</strong>
                                    <h3 class="h3Small fwMedium mb-3">
                                        <a href="{{ route('front.event.detail', $event->slug) }}">{{ Str::limit($event->title, 50) }}</a>
                                    </h3>
                                    <address>
                                        <ul class="list-unstyled ueScheduleList">
                                            <li>
                                                <i class="fa-solid fa-calendar"></i>&nbsp;
                                                {{ Carbon\Carbon::parse($event->start_date)->format('F d, Y') }} - {{ Carbon\Carbon::parse($event->end_date)->format('F d, Y') }}
                                            </li>
                                            <li>
                                                <i class="fa-solid fa-location-dot"></i>&nbsp;
                                                {{ $event->venue_location }}
                                            </li>
                                        </ul>
                                    </address>
                                    <a href="{{ route('front.event.detail', $event->slug) }}" class="btn btnCustomLightOutline bdrWidthAlter btn-sm text-capitalize position-relative border-0 p-0 mt-3 align-top" data-hover="More Details">
                                        <span class="d-block btnText">More Details</span>
                                    </a>
                                </div>
                            </article>
                        </div>
                        @empty
                        <div class="col-12 col-md-6">
                            <article class="ueEveColumn position-relative shadow bg-white mb-6">
                                <div class="imgHolder position-relative">
                                    <a href="#">
                                        <img src="/Smart/Front/images/img09.jpg" class="img-fluid d-block w-100" alt="image description">
                                    </a>
                                    <time class="ueTimeTag position-absolute text-center d-flex bg-white fontAlter fwSemiBold text-lDark text-uppercase" datetime="2011-01-12">
                                        <span class="d-block text-white textDay flex-shrink-0 font-weight-bold">01</span>
                                        <span class="d-block py-2 px-3">OCT 2022</span>
                                    </time>
                                </div>
                                <div class="ueDescriptionWrap pt-5 pb-8 px-5">
                                    <strong class="d-block ueCatTitle fwSemiBold text-secondary mb-2">Entertainement</strong>
                                    <h3 class="h3Small fwMedium mb-3">
                                        <a href="#">Organizing City Photography Contest-2022</a>
                                    </h3>
                                    <address>
                                        <ul class="list-unstyled ueScheduleList">
                                            <li>
                                                <i class="icomoon-clock icn position-absolute"><span class="sr-only">icon</span></i>
                                                9:30am - 1:00pm
                                            </li>
                                            <li>
                                                <i class="icomoon-location icn position-absolute"><span class="sr-only">icon</span></i>
                                                Mayor Office, Texas city
                                            </li>
                                        </ul>
                                    </address>
                                    <a href="#" class="btn btnCustomLightOutline bdrWidthAlter btn-sm text-capitalize position-relative border-0 p-0 mt-3 align-top" data-hover="More Details">
                                        <span class="d-block btnText">More Details</span>
                                    </a>
                                </div>
                            </article>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
            <aside class="col-12 col-lg-4 uecColBg position-static">
                <div class="pl-lg-5">
                    <header class="headingHead mb-6 mb-lg-8 mb-xl-12">
                        <h2 class="mb-0 fwSemiBold h2Small">{{ __('message.publications') }}</h2>
                    </header>
                    <article class="cdColumnWidget bg-white shadow px-6 pt-6 pb-5 mb-6">
                        <i class="ccwIcn fa-solid fa-book d-flex align-items-center justify-content-center text-white rounded-lg w-100 mb-6"><span class="sr-only">icon</span></i>
                        <ul class="list-unstyled cdDocsList mb-0">
                            @forelse($publications as $publication)
                            <li>
                                <h3 class="font-weight-normal cdTitle mb-1">
                                    <a href="{{ route('single.publication.detail', $publication->slug) }}">{{ $publication->title }}</a>
                                </h3>
                                <time datetime="{{ Carbon\Carbon::parse($publication->created_at)->format('F d, Y') }}" class="d-block">{{ Carbon\Carbon::parse($publication->created_at)->format('F d, Y') }}</time>
                            </li>
                            @empty
                            <p>{{ __('message.nothing') }}</p>
                            @endforelse
                        </ul>
                        <footer class="ccwFoot text-center mt-2 pt-4">
                            <a href="{{ route('front.publications') }}" class="btn-link fontAlter">{{ __('message.more_docs') }} <i class="fas fa-chevron-right blIcn"><span class="sr-only">icon</span></i></a>
                        </footer>
                    </article>
                </div>
            </aside>
        </div>
    </div>
</section>