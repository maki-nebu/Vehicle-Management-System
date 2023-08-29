@extends('layouts.admin')
@section('title','Add New Directorate')
@section('css')
<link href="/Smart/Admin/assets/plugins/bootstrap-select/css/bootstrap-select.css" rel="stylesheet" />
@stop
@section('content')


<section class="content">
    <div class="body_scroll">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Add New Directorate</h2>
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
                            <form action="{{ route('admin.createDirectorate') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group form-float">
                                            <label for="">Directorate Name</label>
                                            <input type="text" class="form-control" placeholder="Directorate Name" name="name" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group form-float">
                                            <label class="clearfix">Director Name</label>
                                            <input type="text" class="form-control" placeholder="Director Name" name="director_name" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                <div class="col-md-6">
                                        <div class="form-group form-float">
                                            <label class="clearfix">Director Photo</label>
                                            <input type="file" class="form-control" placeholder="" accept="image/jpeg, image/jpg, image/bmp, image/png, image/svg+xml, image/webp" name="director_photo" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row clearfix">
                                    <div class="col-sm-12">
                                        <label>Select Department</label>
                                        <select name="department_id" class="form-control">
                                            @foreach($departments as $department)
                                            <option value="{{ $department->id }}">{{ $department->department_name }}</option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>
                                <br>
                                <div class="form-group form-float">
                                    <label for="">Message from the director</label>
                                    <textarea name="message" class="form-control" placeholder="Message from the director"></textarea>
                                </div>
                                <div class="form-group form-float">
                                    <label for="">About the Directorate</label>
                                    <textarea name="description" class="form-control" placeholder="Description"></textarea>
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

<script src="/Smart/Admin/assets/js/pages/forms/basic-form-elements.js"></script>
<script src="//cdn.ckeditor.com/4.14.1/standard/ckeditor.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $('.ckeditor').ckeditor();
    });
</script>
@stop