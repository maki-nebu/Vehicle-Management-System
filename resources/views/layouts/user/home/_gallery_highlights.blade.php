<section class="exploreHeightsBlock pt-4 pb-6 pb-md-9 pt-lg-7 pb-lg-14 pt-xl-11 pb-xl-20">
	<div class="container">
		<header class="headingHead text-center mb-12">
			<h2 class="fwSemiBold">{{ __('message.highlights') }}</h2>
		</header>
	</div>
	<div class="row">
		<div class="echSliderWrap overflow-hidden w-100">
			<div class="echSlider mx-auto w-100">
				@forelse($galleries as $key => $gallery)
				<div>
					<div class="col-12">
						<div class="echColumn d-block w-100 bgCover position-relative" style="background-image: url({{ asset('uploads/Gallery/'.$gallery->image) }});">
							<a href="{{ asset('uploads/Gallery/'.$gallery->image) }}" class="echCountTag position-absolute fwSemiBold text-white px-3 py-1 lightbox" data-fancybox="true">
								<i class="fa-solid fa-magnifying-glass-plus"></i>
							</a>
							<div class="echcCaptionWrap position-absolute w-100 text-white px-3 py-2 px-sm-5 py-sm-4">
								<!-- <h3 class="mb-0 text-white">
									<strong class="d-block font-weight-normal fontBase echCatTitle mb-1">Goverment</strong>
									<span class="d-block">Town of Maximonia</span>
								</h3> -->
								<!-- <a href="portfolioClassic.html" class="d-inline-block"><i class="rounded-circle icomoon-arrowRight d-flex align-items-center justify-content-center bg-white text-dark spanLinkGo"><span class="sr-only">icon</span></i></a> -->
							</div>
						</div>
					</div>
				</div>
				@empty
				<p>{{ __('message.nothing') }}</p>
				@endforelse
			</div>
		</div>
	</div>
</section>