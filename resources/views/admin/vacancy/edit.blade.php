@extends('layouts.admin')
@section('title','Edit Brand')
@section('content')


<section class="content">
    <div class="body_scroll">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Edit Brand</h2>
                </div>
                <div class="col-lg-5 col-md-6 col-sm-12">
                    <button class="btn btn-primary btn-icon float-right right_icon_toggle_btn" type="button">
                        <i class="zmdi zmdi-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="card">
                        <div class="body">
                            @include('layouts.msg')
                            <form method="post" action="{{ route('admin.updateBrand', $brand->id) }}" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group form-float">
                                    <input type="text" class="form-control" value="{{ $brand->name }}" placeholder="Name" name="name" required>
                                </div>
                                <div class="form-group form-float">
                                    <input type="file" class="form-control" value="{{ $brand->image }}" placeholder="image" name="icon">
                                    <img class="img-responsive img-thumbnail" src="{{ asset('uploads/Brand/'.$brand->icon) }}" style="height: 100px; width: 100px" alt="">
                                </div>
                                <div class="form-group form-float">
                                    <input type="text" class="form-control" value="{{ $brand->description }}" placeholder="Description" name="description" required>
                                </div>
                                <button class="btn btn-raised btn-primary waves-effect" onclick="this.form.submit()"  type="submit">SUBMIT</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection
@section('javascript')
<!-- Jquery Core Js -->
<script src="/AllPurpose/Admin/assets/bundles/libscripts.bundle.js"></script>
<script src="/AllPurpose/Admin/assets/bundles/vendorscripts.bundle.js"></script>
<!-- <script src="/AllPurpose/Admin/assets/bundles/jvectormap.bundle.js"></script> -->
<script src="/AllPurpose/Admin/assets/bundles/sparkline.bundle.js"></script>
<script src="/AllPurpose/Admin/assets/bundles/c3.bundle.js"></script>
<script src="/AllPurpose/Admin/assets/bundles/mainscripts.bundle.js"></script>
<script src="/AllPurpose/Admin/assets/js/pages/index.js"></script>
@stop