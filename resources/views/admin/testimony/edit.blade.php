@extends('layouts.admin')
@section('title','Edit Testimony')
@section('content')


<section class="content">
    <div class="body_scroll">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Edit Testimony</h2>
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
                            <form action="{{ route('admin.updateTestimony', $testimony->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group form-float">
                                    <input type="text" class="form-control" value="{{ $testimony->fullname }}" placeholder="Name" name="fullname" required>
                                </div>
                                <div class="form-group form-float">
                                    <input type="text" class="form-control" value="{{ $testimony->title }}" placeholder="Title" name="title" required>
                                </div>
                                <div class="form-group form-float">
                                    <input type="file" class="form-control" placeholder="image" name="image">
                                </div>
                                <div class="form-group form-float">
                                    <input type="text" class="form-control" value="{{ $testimony->content }}" placeholder="Content" name="content" required>
                                </div>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox small">
                                        <input name="is_enabled" type="hidden" value="0">
                                        <input {{ $testimony->is_enabled ? 'checked' : '' }} name="is_enabled" type="checkbox" class="custom-control-input" id="customCheck" value="1">
                                        <label class="custom-control-label" for="customCheck">Active</label>
                                    </div>
                                </div>
                                <button class="btn btn-raised btn-primary waves-effect" onclick="this.form.submit()" type="submit">SUBMIT</button>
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
<script src="/Smart/Admin/assets/bundles/libscripts.bundle.js"></script>
<script src="/Smart/Admin/assets/bundles/vendorscripts.bundle.js"></script>
<!-- <script src="/Smart/Admin/assets/bundles/jvectormap.bundle.js"></script> -->
<script src="/Smart/Admin/assets/bundles/sparkline.bundle.js"></script>
<script src="/Smart/Admin/assets/bundles/c3.bundle.js"></script>
<script src="/Smart/Admin/assets/bundles/mainscripts.bundle.js"></script>
<script src="/Smart/Admin/assets/js/pages/index.js"></script>
@stop