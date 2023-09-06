@extends('layouts.admin')
@section('title','Blogs Comments')
@section('css')
<link rel="stylesheet" href="/Smart/Admin/assets/plugins/jquery-datatable/dataTables.bootstrap4.min.css" />
@stop
@section('content')

<section class="content">
    <div class="body_scroll">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Blog Comments</h2>
                    <a href="{{ route('admin.blogs') }}" class="btn btn-primary btn-icon">
                        <i class="zmdi zmdi-long-arrow-return"></i>
                    </a>
                </div>
                <div class="col-lg-5 col-md-6 col-sm-12">
                    <button class="btn btn-primary btn-icon float-right right_icon_toggle_btn" type="button">
                        <i class="zmdi zmdi-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            @include('layouts.msg')
            <!-- Exportable Table -->
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="card">
                        <div class="header">
                            <h2>{{ $blog->blog_title }}</h2>
                        </div>
                        <div class="body">
                            <div class="panel-group" id="accordion_1" role="tablist" aria-multiselectable="true">
                                @forelse($blog->comments as $comment)
                                <div class="panel panel-primary">
                                    <div class="panel-heading" role="tab" id="headingOne_1">
                                        <h4 class="panel-title"> <a role="button" data-toggle="collapse" data-parent="#accordion_1" href="#collapseOne_{{$comment->id}}" aria-expanded="true" aria-controls="collapseOne_{{$comment->id}}">
                                                @if($comment->status == 1)
                                                <i class="zmdi zmdi-badge-check" style="color: green;"></i>
                                                @else
                                                <i class="zmdi zmdi-badge-check" style="color: red;"></i>
                                                @endif
                                                {{ $comment->name }}, {{ $comment->email }} </a> </h4>
                                    </div>
                                    <div id="collapseOne_{{$comment->id}}" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne_1">
                                        <div class="panel-body">
                                            {{ $comment->content }}
                                        </div>
                                        <div class="panel-footer">
                                            <form class="form-update" method="post" action="{{ route('admin.statusComment', $comment->id) }}">
                                                @method('post')
                                                @csrf
                                                @if($comment->status == 1)
                                                <button type="submit" onclick="this.form.submit()" class="btn btn-success btn-circle">
                                                    <i class="zmdi zmdi-power"></i>
                                                </button>
                                                @else
                                                <button type="submit" onclick="this.form.submit()" class="btn btn-danger btn-circle">
                                                    <i class="zmdi zmdi-power"></i>
                                                </button>
                                                @endif
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <p>Nothing was found</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@section('javascript')
<script src="/Smart/Admin/assets/bundles/libscripts.bundle.js"></script>
<script src="/Smart/Admin/assets/bundles/vendorscripts.bundle.js"></script>
<script src="/Smart/Admin/assets/bundles/datatablescripts.bundle.js"></script>
<script src="/Smart/Admin/assets/plugins/jquery-datatable/buttons/dataTables.buttons.min.js"></script>
<script src="/Smart/Admin/assets/plugins/jquery-datatable/buttons/buttons.bootstrap4.min.js"></script>
<script src="/Smart/Admin/assets/plugins/jquery-datatable/buttons/buttons.colVis.min.js"></script>
<script src="/Smart/Admin/assets/plugins/jquery-datatable/buttons/buttons.flash.min.js"></script>
<script src="/Smart/Admin/assets/plugins/jquery-datatable/buttons/buttons.html5.min.js"></script>
<script src="/Smart/Admin/assets/plugins/jquery-datatable/buttons/buttons.print.min.js"></script>
<script src="/Smart/Admin/assets/bundles/mainscripts.bundle.js"></script>
<script src="/Smart/Admin/assets/js/pages/tables/jquery-datatable.js"></script>

@stop
@endsection