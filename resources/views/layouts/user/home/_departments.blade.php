<aside class="featuresAsideBlock position-relative text-white">
    <div class="container">
        <div class="flatpWrap position-relative mt-n8 mt-md-n18">
            <ul class="list-unstyled fabFeaturesList mb-0 d-flex overflow-hidden flex-wrap">
                @forelse($departments as $department)
                <li>
                    <a href="{{ route('front.department.detail', $department->slug) }}" class="fflColumn d-block w-100 text-center px-2 pt-4 pb-10">
                        <span class="icnWrap d-flex align-items-center justify-content-center mx-auto mb-4 rounded-circle">
                        <i class="{{ $department->icon }} position-absolute icnWrap rounded-circle d-flex align-items-center justify-content-center shadow"><span class="sr-only">icon</span></i>
                        </span>
                        <h2 class="mb-0">{{ $department->department_name }}</h2>
                    </a>
                </li>
                @empty
                {{ __('message.nothing') }}
                @endforelse
            </ul>
        </div>
    </div>
    <div class="fabBtNoteTextWrap text-center fontAlter fzMedium pt-6 pt-md-10 pb-6 pb-md-10 pb-lg-14">
        <div class="container">
            <div class="d-lg-flex justify-content-center align-items-center">
                <p class="mb-lg-0">{{ __('message.explore_deps') }}.</p>
                <a href="{{ route('front.departments') }}" class="btn btn-dark btnSwitchDark fwMedium position-relative border-0 p-0 btnCustomSmall mt-md-1 mt-lg-0 ml-lg-4" data-hover="{{ __('message.leys_more') }}"><span class="d-block btnText fwMedium">{{ __('message.leys_more') }}</span></a>
            </div>
        </div>
    </div>
</aside>