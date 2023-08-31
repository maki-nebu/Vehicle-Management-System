@extends('layouts.user')
@section('title', $setting->siteTitle .' | Something went wrong');
@section('description', $setting->sitedescription)
@section('view', $setting->sitedescription)
@section('author', $setting->siteTitle)
@section('keywords', $setting->keywords)
@section('image', env('APP_URL') . '/uploads/Setting/' . $setting->logo_white)
@section('css')

@stop
@section('content')
<section class="py-8 py-md-15 py-xl-22 noFoundContentBlock">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-9 col-lg-6 col-xlwd-4 text-center">
                <strong class="header-404 fontAlter d-flex align-items-center justify-content-center">4 <img class="px-3" src="/Smart/Front/images/ico-stop.png" alt="image description"> 4</strong>
                <h2>Ohh! We are sorry</h2>
                <p>Oops, looks like you've wandered into the realm of the lost pixels! 🎮🔍.</p>
            </div>
        </div>
    </div>
</section>
@section('script')

@stop

@endsection('section')