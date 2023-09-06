@extends('layouts.user')
@section('title', $setting->siteTitle .' | Vacancy Details')
@section('description', $setting->sitedescription)
@section('view', $setting->sitedescription)
@section('author', $setting->siteTitle)
@section('keywords', $setting->keywords)
@section('image', env('APP_URL') . '/uploads/Setting/' . $setting->logo_white)
@section('content')
<header class="pageMainHead d-flex position-relative bgCover w-100 text-white" style="background-image: url(/Smart/Front/images/aa.jpg);">
    <div class="alignHolder d-flex w-100 align-items-center">
        <div class="align w-100 position-relative">
            <div class="container">
                <h1 class="text-white mb-2">Vacancies</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrWhite rounded-0 border-0 p-0 fontAlter mb-0">
                        <li class="breadcrumb-item"><a href="/">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('front.vacancies') }}">Vacancies</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Application</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</header>
<article class="newsSingleWrap pt-7 pb-2 pt-md-9 pb-md-4 pt-lg-14 pb-lg-8 pt-xl-22 pb-xl-13">
    <div class="container">
        <div class="row">
            <div class="col-md-2"></div>
            <div class="col-12 col-lg-8 col-xl-9 mb-6">
                <div class="pr-xl-14">
                    <h3>Application Form</h3>
                    <form action="{{ route('front.apply', $vacancy->slug) }}" method="POST" class="commentForm" enctype="multipart/form-data">
                        @csrf
                        @if ($errors->any())
                        @foreach ($errors->all() as $error)
                        <p style="color:red;">{{$error}}</p>
                        @endforeach
                        @endif
                        <div class="row mx-n2">
                            <div class="col-12 col-sm-6 col-md-12 col-lg-6 px-2">
                                <div class="form-group">
                                    <input type="text" name="full_name" class="form-control d-block w-100" placeholder="Full Name" required>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-md-12 col-lg-6 px-2">
                                <div class="form-group">
                                    <select name="gender" class="form-control d-block w-100" id="">
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-md-12 col-lg-6 px-2">
                                <div class="form-group">
                                    <input type="number" name="phone" class="form-control d-block w-100" placeholder="Phone Number" required>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-md-12 col-lg-6 px-2">
                                <div class="form-group">
                                    <input type="email" name="email" class="form-control d-block w-100" placeholder="Email Address" required>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-md-12 col-lg-6 px-2">
                                <div class="form-group">
                                    <input type="text" name="field_of_study" class="form-control d-block w-100" placeholder="Field of Study" required>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-md-12 col-lg-6 px-2">
                                <div class="form-group">
                                    <input type="text" name="educational_level" class="form-control d-block w-100" placeholder="Educational Level" required>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-md-12 col-lg-6 px-2">
                                <div class="form-group">
                                    <input type="number" name="year_of_graduation" class="form-control d-block w-100" placeholder="Year of Graduation in GC" required>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-md-12 col-lg-6 px-2">
                                <div class="form-group">
                                    <input type="number" name="age" class="form-control d-block w-100" placeholder="Age" required>
                                </div>
                            </div>
                            <div class="col-12 px-2">
                                <div class="form-group">
                                    <textarea name="experience" class="form-control w-100 d-block" required placeholder="Write your cover letter&hellip;"></textarea>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-md-12 col-lg-6 px-2">
                                <div class="form-group">
                                    <label for="">Upload your CV</label>
                                    <input type="file" name="cv" class="form-control d-block w-100" accept=".pdf,.doc,.docx" placeholder="CV" required>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-md-12 col-lg-6 px-2">
                                <div class="form-group">
                                    <label for="">Upload Other Attachements (Optional)</label>
                                    <input type="file" name="attachments" class="form-control d-block w-100" accept=".pdf,.doc,.docx" placeholder="Attachments">
                                </div>
                            </div>
                            <div class="col-12 px-2">
                                <div class="form-group">
                                    <div class="g-recaptcha" data-sitekey="{{ env('GOOGLE_RECAPTCHA_KEY') }}"></div>
                                    @if ($errors->has('g-recaptcha-response'))
                                    <span class="text-danger">{{ $errors->first('g-recaptcha-response') }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btnTheme d-flex font-weight-bold text-capitalize position-relative border-0 p-0 mt-2 btnWidthSmall" data-hover="Apply Now">
                            <span class="d-block btnText">Apply Now</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</article>
@section('script')

@stop

@endsection('section')