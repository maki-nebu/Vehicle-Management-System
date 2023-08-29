@extends('layouts.admin')
@section('title','Add New Blog ')
@section('css')
<link href="/Smart/Admin/assets/plugins/bootstrap-select/css/bootstrap-select.css" rel="stylesheet" />
<style>
    .pre_serve {
        width: 100%;
        height: 100%;
        object-fit: cover;
        /* This maintains aspect ratio and covers the container */
    }
</style>

@stop
@section('content')


<section class="content">
    <div class="body_scroll">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Add New Log</h2>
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
                            <form action="{{ route('admin.updateBlog', $blog->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group form-float">
                                            <label>Title</label>
                                            <input type="text" class="form-control" placeholder="Title" name="blog_title" value="{{$blog->blog_title}}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group form-float">
                                            <label>Photos</label>
                                            <input type="file" class="form-control" placeholder="blog_image" name="blog_image[]" accept="image/jpeg, image/jpg, image/bmp, image/png, image/svg+xml, image/webp" multiple>
                                        </div>
                                        @if(is_array($blog->blog_image) || is_object($blog->blog_image))
                                        @foreach($blog->blog_image as $key => $imagee)
                                        <img class="pre_serve" src="{{ asset('uploads/Blog/'.$imagee) }}" style="max-width: 100px;" alt="">
                                        @endforeach
                                        @else
                                        <img class="pre_serve" src="{{ asset('uploads/Blog/'.$blog->blog_image) }}" style="max-width: 100px;" alt="">
                                        @endif
                                    </div>
                                </div>
                                <div class="row clearfix">
                                    <div class="col-sm-6">
                                        <label>Category</label>
                                        <select name="blog_category_id" class="form-control">
                                            @foreach($blogcategories as $category)
                                            <option {{ $blog->blog_category_id == $category->id ? 'selected' : '' }} value="{{ $category->id }}">{{ $category->name }}</option>
                                            @endforeach

                                        </select>
                                    </div>
                                </div>
                                <br>
                                <div class="form-group form-float">
                                    <label class="clearfix">Description</label>
                                    <textarea class="form-control ckeditor" placeholder="Description" name="description">{{ $blog->description }}</textarea>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group form-float">
                                            <label>Video Link</label>
                                            <input type="text" class="form-control" placeholder="Link a YouTube Video" value="{{$blog->link_video}}" name="link_video">
                                        </div>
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

<script src="/Smart/Admin/assets/js/pages/forms/basic-form-elements.js"></script>
<script src="//cdn.ckeditor.com/4.14.1/standard/ckeditor.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $('.ckeditor').ckeditor();
    });
</script>
@stop