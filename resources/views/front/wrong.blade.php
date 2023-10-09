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
            <lottie-player src="https://lottie.host/8ab29437-0106-4848-a091-88fa3b3732f8/3OUY0RPMmu.json" background="transparent" speed="1" style="width: 300px; height: 300px" loop autoplay direction="1" mode="normal"></lottie-player>
        </div>
    </div>
</section>
@section('script')

@stop

@endsection('section')