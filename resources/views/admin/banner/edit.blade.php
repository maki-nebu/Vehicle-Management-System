@extends('layouts.admin')
@section('title','Edit Banner')
@section('content')


<section class="content">
    <div class="body_scroll">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Edit Banner</h2>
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
                            <form action="{{ route('admin.updateBanner', $banner->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group form-float">
                                    <input type="text" class="form-control" value="{{ $banner->title_en }}" placeholder="Title in English" name="title_en" required>
                                </div>
                                <div class="form-group form-float">
                                    <input type="text" class="form-control" value="{{ $banner->subtitle_en }}" placeholder="Subtitle in English" name="subtitle_en" required>
                                </div>
                                <div class="form-group form-float">
                                    <input type="text" class="form-control" value="{{ $banner->title_am }}" placeholder="ርዕስ በአማርኛ" name="title_am" required>
                                </div>
                                <div class="form-group form-float">
                                    <input type="text" class="form-control" value="{{ $banner->subtitle_am }}" placeholder="የግርጌ ጽሑፍ በአማርኛ" name="subtitle_am" required>
                                </div>
                                <div class="form-group form-float">
                                    <input type="text" class="form-control" value="{{ $banner->title_or }}" placeholder="Mata duree Afaan Oromoo" name="title_or" required>
                                </div>
                                <div class="form-group form-float">
                                    <input type="text" class="form-control" value="{{ $banner->subtitle_or }}" placeholder="Mata duree xiqqaa Afaan Oromootiin" name="subtitle_or" required>
                                </div>
                                <div class="form-group form-float">
                                    <label class="clearfix">Image</label>
                                    <input type="file" class="form-control" placeholder="" accept="image/jpeg, image/jpg, image/bmp, image/png, image/svg+xml, image/webp" name="image" required>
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