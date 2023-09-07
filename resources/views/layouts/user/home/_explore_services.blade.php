<section class="exploreResourceBlock position-relative pt-7 pt-md-10 pt-lg-16 pt-xl-22 pb-7 pb-md-10">
    <div class="container">
        <div class="row">
            <div class="col-12 col-xl-4 pt-xl-2">
                <header class="erHeadingHead mb-7 mb-lg-11 mb-xl-0">
                    <h2 class="text-white">{{ __('message.explore_services') }}</h2>
                    <p class="text-white">{{ __('message.explore_more_ser') }}</p>
                    <a href="{{ route('front.services') }}" class="btn btn-outline-success bdrWidthAlter text-capitalize position-relative border-0 p-0 mt-5 btnXsMinWidth" data-hover="More News">
                        <span class="d-block btnText">{{ __('message.more_services') }}</span>
                    </a>
                </header>
            </div>
            <div class="col-12 col-xl-8">
                <div class="pl-xl-9">
                    <div class="row no-gutters shadow">
                        <div class="col-12 col-md-6 d-md-flex">
                            <ul class="list-unstyled erLinksList px-7 py-7 px-lg-10 py-lg-10 bg-white w-100 mb-0">
                                @forelse($services as $key=>$service)
                                @if($key %2 == 0)
                                <li>
                                    <a href="{{ route('front.service.detail', $service->id) }}">{{$service->name}}</a>
                                </li>
                                @endif
                                @empty
                                <p>{{ __('message.nothing') }}.</p>
                                @endforelse
                            </ul>
                        </div>
                        <div class="col-12 col-md-6 d-md-flex">
                            <ul class="list-unstyled erLinksList px-7 py-7 px-lg-10 py-lg-10 bgTheme w-100 mb-0">
                                @forelse($services as $key=>$service)
                                @if($key %2 != 0)
                                <li>
                                    <a href="{{ route('front.service.detail', $service->id) }}">{{$service->name}}</a>
                                </li>
                                @endif
                                @empty
                                <p>{{ __('message.nothing') }}.</p>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>