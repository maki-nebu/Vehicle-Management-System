@extends('layouts.user')
@section('title', $setting->siteTitle .' | Home Page')
@section('description', $setting->sitedescription)
@section('view', $setting->sitedescription)
@section('author', $setting->siteTitle)
@section('keywords', $setting->keywords)
@section('image', env('APP_URL') . '/uploads/Setting/' . $setting->logo_white)
@section('content')

@include('layouts.user.home._banner')
@include('layouts.user.home._departments')
@include('layouts.user.home._directorates')
@include('layouts.user.home._head_message')
@include('layouts.user.home._counter')
@include('layouts.user.home._events')
@include('layouts.user.home._news')
@include('layouts.user.home._explore_services')
@include('layouts.user.home._gallery_highlights')
@section('script')

@stop

@endsection('section')