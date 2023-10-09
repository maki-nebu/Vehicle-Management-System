<section class="clientTestimonialBlock py-10 py-md-15 py-xl-22">
    <div class="container">
        <header class="headingHead text-center mb-5 mb-md-10">
            <h2 class="fwSemiBold">{{ __('message.good_words') }}</h2>
        </header>
        <div class="testimonialSlider">
            @forelse($testimonies as $testimonial)
            <div>
                <div class="col">
                    <article class="clientFeedback bg-white shadowLg px-3 py-5 px-sm-5 p-xl-8">
                        <blockquote class="clientQuoteii mb-0">
                            <q class="d-block mb-8">
                            {{ $testimonial->content }}
                            </q>
                            <div class="d-flex align-items-center">
                                <span class="cImgWrap rounded-circle flex-shrink-0 mr-2">
                                    <img src="{{ asset('uploads/Testimony/'.$testimonial->image) }}" style="width: 62px !important; height: 62px !important;" class="rounded-circle" alt="image descripition">
                                </span>
                                <!-- cite -->
                                <cite class="wrap d-block text-left">
                                    <strong class="h5 mb-0 text-capitalize fwSemiBold"><a href="javascript:void(0);">{{ $testimonial->fullname }}</a></strong>
                                    <strong class="d-block font-weight-normal">{{ $testimonial->title }}</strong>
                                </cite>
                            </div>
                        </blockquote>
                    </article>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>