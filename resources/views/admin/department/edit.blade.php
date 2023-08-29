@extends('layouts.admin')
@section('title','Edit Directorate')
@section('content')


<section class="content">
    <div class="body_scroll">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Edit Directorate</h2>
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
                            <form action="{{ route('admin.updateDepartment', $department->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group form-float">
                                            <label for="">Directorate Name</label>
                                            <input type="text" class="form-control" placeholder="Directorate Name" value="{{ $department->department_name }}" name="department_name" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group form-float">
                                            <label class="clearfix">Directorate Photo</label>
                                            <input type="file" class="form-control" placeholder="" accept="image/jpeg, image/jpg, image/bmp, image/png, image/svg+xml, image/webp" name="department_photo">
                                            <img src="{{ asset('uploads/Directorate/'.$department->department_photo) }}" style="width: 100px; height: 100px;" alt="">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group form-float">
                                            <label for="">Font Awesome Icon Name</label> <br>
                                            <small>You can find it here <a href="https://fontawesome.com/icons/" target="_blank">Click</a> </small>
                                            <small>Example: fa-solid fa-computer</small>
                                            <input type="text" class="form-control" placeholder="Font Awesome Icon" value="{{ $department->icon }}" name="icon" required>

                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group form-float"><br>
                                            <label for="">Director Name</label>
                                            <input type="text" class="form-control" placeholder="Director Name" value="{{ $department->director_name }}" name="director_name" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group form-float">
                                            <label class="clearfix">Director Photo</label>
                                            <input type="file" class="form-control" placeholder="" accept="image/jpeg, image/jpg, image/bmp, image/png, image/svg+xml, image/webp" name="director_photo">
                                            <img src="{{ asset('uploads/Directorate/'.$department->director_photo) }}" style="width: 100px; height: 100px;" alt="">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group form-float">
                                            <label for="">Vice Director Name</label>
                                            <input type="text" class="form-control" placeholder="Vice Director" value="{{ $department->vice_director }}" name="vice_director" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group form-float">
                                            <label class="clearfix">Vice Director Photo</label>
                                            <input type="file" class="form-control" placeholder="" accept="image/jpeg, image/jpg, image/bmp, image/png, image/svg+xml, image/webp" name="vice_director_photo">
                                            <img src="{{ asset('uploads/Directorate/'.$department->vice_director_photo) }}" style="width: 100px; height: 100px;" alt="">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group form-float">
                                    <label for="">About the department</label>
                                    <textarea name="description" class="form-control" placeholder="Description">{{ $department->description }}</textarea>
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
<script src="//cdn.ckeditor.com/4.14.1/standard/ckeditor.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $('.ckeditor').ckeditor();
    });
</script>
@stop