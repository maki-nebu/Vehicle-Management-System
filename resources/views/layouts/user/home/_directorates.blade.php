<section class="exploreServicesBlock position-relative pt-7 pt-md-12 pt-lg-16 pt-xl-20 pb-0 pb-md-4 pb-lg-8 pb-xl-12">
    <div class="container">
        <header class="headingHead mb-7 md-md-9 mb-lg-13">
            <div class="row align-items-end">
                <div class="col-12 col-sm-7 col-xl-5">
                    <h2 class="mb-0">{{ __('message.lets_directorates') }}</h2>
                </div>
                <div class="col-12 col-sm-5 col-xl-7 d-sm-flex justify-content-sm-end">
                    <a href="{{ route('front.departments') }}" class="btn btn-dark text-capitalize position-relative border-0 p-0 mt-4 mt-sm-0 mb-sm-1 minWidthMedium" data-hover="Explore More">
                        <span class="d-block btnText">{{ __('message.lets_more') }}</span>
                    </a>
                </div>
            </div>
        </header>
        <div class="row justify-content-center">
            @forelse($directorates as $directorate)
            <a href="{{ route('front.directorate.detail', $directorate->slug) }}">
                <div class="col-12 col-md-6 col-lg-4">
                    <article class="esColumn position-relative text-center mb-13">
                        <span class="imgHolder d-block w-100 bgCover" style="background-image: url({{ asset('uploads/Directorate/'.$directorate->director_photo) }})"></span>
                        <div class="escCaption bg-white shadow position-absolute pt-4 px-2 pb-5">
                            <h3 class="fwMedium mb-0">{{ $directorate->name }}</h3>
                            <a href="{{ route('front.directorate.detail', $directorate->slug) }}" class="btnLink fontAlter">{{ __('message.read_more') }} <i class="fas fa-chevron-right blIcn"><span class="sr-only">icon</span></i></a>
                        </div>
                    </article>
                </div>
            </a>
            @empty
            <p>{{ __('message.nothing') }}</p>
            @endforelse
        </div>
    </div>
</section>