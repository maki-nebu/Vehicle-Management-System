@extends('layouts.admin')
@section('title','Add Vacancy')
@section('content')


<section class="content">
    <div class="body_scroll">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Add Vacancy</h2>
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
                            <form method="post" action="{{ route('admin.createVacancy') }}" class="user" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group row">
                                    <div class="col-md-6">
                                        <input type="text" name="job_title" required class="form-control form-control-user" id="exampleInputEmail" placeholder="Job Title">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="employment_type" required class="form-control form-control-user" id="exampleInputEmail" placeholder="Employeement Type">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Job Description</label>
                                    <textarea name="job_description" required id="" class="form-control ckeditor"></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Job Requirements</label>
                                    <textarea name="job_requirements" required id="" class="form-control ckeditor"></textarea>
                                </div>
                                <!--  -->
                                <div class="form-group row">
                                    <div class="col-md-6">
                                        <input type="text" name="location" class="form-control form-control-user" required id="exampleInputEmail" placeholder="Location of the Job">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="career_level" class="form-control form-control-user" required id="exampleInputEmail" placeholder="Career Level">
                                    </div>
                                </div>
                                <!--  -->
                                <div class="form-group row">
                                    <div class="col-md-6">
                                        <input type="text" required name="phone" class="form-control form-control-user" id="exampleInputEmail" placeholder="Contact Phone">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="email" required class="form-control form-control-user" id="exampleInputEmail" placeholder="Contact Email">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>How to Apply</label>
                                    <textarea name="how_to_apply" required id="" class="form-control ckeditor"></textarea>
                                </div>
                                <button class="btn btn-raised btn-primary waves-effect" onclick="this.form.submit()"  type="submit">SUBMIT</button>
                                <hr>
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
<script src="//cdn.ckeditor.com/4.14.1/standard/ckeditor.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $('.ckeditor').ckeditor();
    });
</script>
@stop