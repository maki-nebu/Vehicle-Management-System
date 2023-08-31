@extends('layouts.admin')
@section('title','Slider')
@section('css')
<link rel="stylesheet" href="/Smart/Admin/assets/plugins/jquery-datatable/dataTables.bootstrap4.min.css" />
@stop
@section('content')

<section class="content">
    <div class="body_scroll">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Slider</h2>
                    <a href="{{ route('admin.banner.create') }}" class="btn btn-primary btn-icon">
                        <i class="zmdi zmdi-plus"></i>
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
                <div class="col-lg-12">
                    <div class="card">
                        <div class="body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover dataTable js-exportable">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Title</th>
                                            <th>Subtitle</th>
                                            <th>Last Modified</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($banners as $key=>$banner)
                                        <tr>
                                            <td>{{ $key+1 }}</td>
                                            <td>{{ $banner->title_en }} <br>{{ $banner->title_am }} <br>{{ $banner->title_or }} </td>
                                            <td>{{ $banner->subtitle_en }} <br>{{ $banner->subtitle_am }} <br>{{ $banner->subtitle_or }} </td>
                                            <td>{{ Carbon\Carbon::parse($banner->updated_at)->format('F d, Y') }}</td>
                                            <td>
                                                <a href="{{ route('admin.editBanner',$banner->id) }}" class="btn btn-success btn-sm">
                                                    <i class="zmdi zmdi-edit"></i>
                                                </a>
                                                <form class="form-update" method="post" action="{{ route('admin.statusBanner', $banner->id) }}">
                                                    @method('post')
                                                    @csrf
                                                    @if($banner->status == 1)
                                                    <button type="submit" onclick="this.form.submit()" class="btn btn-success btn-circle">
                                                        <i class="zmdi zmdi-power"></i>
                                                    </button>
                                                    @else
                                                    <button type="submit" onclick="this.form.submit()" class="btn btn-danger btn-circle">
                                                        <i class="zmdi zmdi-power"></i>
                                                    </button>
                                                    @endif
                                                </form>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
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