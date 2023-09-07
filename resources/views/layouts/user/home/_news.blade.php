<section class="newsPulicationsBlock position-relative bg-light overflow-hidden pt-7 pb-4 pt-md-10 pb-md-4 pt-lg-16 pb-lg-10 pt-xl-22 pb-xl-16">
    <div class="container position-relative npbHolder">
        <div class="row">
            <div class="col-12 col-lg-3">
                <header class="headingHead pt-2 mb-7 mb-lg-0">
                    <h2 class="fwSemiBold mb-2">{{ __('message.news') }}</h2>
                    <p>{{ __('message.news_desc') }}</p>
                    <a href="{{ route('front.blogs') }}" class="btn btn-outline-secondary bdrWidthAlter text-capitalize position-relative border-0 p-0 mt-5 btnXsMinWidth" data-hover="More News">
                        <span class="d-block btnText">{{ __('message.more_news') }}</span>
                    </a>
                </header>
            </div>
            <div class="col-12 col-lg-9">
                <div class="row">
                    @forelse($blogs as $key => $blog)
                    <div class="col-12 col-md-6 col-xl-4">
                        <article class="npbColumn shadow bg-white mb-6">
                            <div class="imgHolder position-relative">
                                <a href="{{ route('single.blog.detail', $blog->blog_slug) }}">
                                    @if(is_array($blog->blog_image) || is_object($blog->blog_image))
                                    <img src="{{ asset('uploads/Blog/'.$blog->blog_image[0]) }}" class="img-fluid w-100 d-block" alt="image description">
                                    @else
                                    <img src="{{ asset('uploads/Blog/'.$blog->blog_image) }}" class="img-fluid w-100 d-block" alt="image description">
                                    @endif
                                </a>
                                <time datetime="2011-01-12" class="npbTimeTag font-weight-bold fontAlter position-absolute text-white px-2 py-1">15 Oct 2020</time>
                            </div>
                            <div class="npbDescriptionWrap px-5 pt-8 pb-5">
                                <strong class="d-block npbcmWrap font-weight-normal mb-1">
                                    <span class="mr-5">In {{ $blog->blogcategory->name ?? 'Uncategorized' }}</span>
                                    <i class="fa-solid fa-comments"></i> {{ $blog->comments->count() ?? 0 }}
                                </strong>
                                <h3 class="fwSemiBold mb-6">
                                    <a href="{{ route('single.blog.detail', $blog->blog_slug) }}">{{ Str::limit($blog->title, 50) }}</a>
                                </h3>
                                <a href="{{ route('single.blog.detail', $blog->blog_slug) }}" class="btnCr d-inline-block align-top fontAlter">{{ __('message.continue') }} <i class="icomoon-arrowRight bcIcn ml-2 align-middle"><span class="sr-only">icon</span></i></a>
                            </div>
                        </article>
                    </div>
                    @empty
                    <p>{{ __('message.nothing') }}</p>
                    @endforelse

                </div>
            </div>
        </div>
    </div>
    <span class="npbBgPattern w-100 h-100 bgCover position-absolute inaccessible" style="background-image: url(/Smart/Front/images/bgPattern2.jpg);"></span>
</section>