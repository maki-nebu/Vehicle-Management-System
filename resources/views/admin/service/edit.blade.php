@extends('layouts.admin')
@section('title','Edit publication ')

@section('css')
<link href="/Smart/Admin/assets/plugins/bootstrap-select/css/bootstrap-select.css" rel="stylesheet" />

@stop
@section('content')


<section class="content">
    <div class="body_scroll">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Edit publication</h2>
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
                            <form action="{{ route('admin.updatePublication', $publication->id) }}" id="eventForm" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group form-float">
                                            <label>Title</label>
                                            <input type="text" class="form-control" placeholder="Title" value="{{$publication->title}}" name="title" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group form-float">
                                            <label>Cover Image</label>
                                            <input type="file" class="form-control" placeholder="Cover Images" name="cover_image" accept="image/jpeg, image/jpg, image/bmp, image/png, image/svg+xml, image/webp">
                                            <img class="img-responsive img-thumbnail" src="{{ asset('uploads/Publication/'.$publication->cover_image) }}" style="height: 100px; width: 100px" alt="">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group form-float">
                                            <label>Upload File</label>
                                            <input type="file" class="form-control" placeholder="File" name="file" accept=".pdf,.doc,.docx">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <label>Category</label>
                                        <select name="publication_category_id" class="form-control" required>
                                            @foreach($publicationcategories as $category)
                                            <option {{ $publication->publication_category_id == $category->id ? 'selected' : '' }} value="{{ $category->id }}">{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="row clearfix">
                                </div>
                                <div class="form-group form-float">
                                    <label class="clearfix">Description</label>
                                    <textarea class="form-control ckeditor" placeholder="Description" name="description">{{$publication->description}}</textarea>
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