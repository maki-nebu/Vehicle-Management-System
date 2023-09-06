@extends('layouts.admin')
@section('title','Applications')
@section('css')
<link rel="stylesheet" href="/Smart/Admin/assets/plugins/jquery-datatable/dataTables.bootstrap4.min.css" />
@stop
@section('content')

<section class="content">
    <div class="body_scroll">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Applications</h2>
                    <a href="{{ route('admin.vacancies') }}" class="btn btn-primary btn-icon">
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
                            <h2>{{ $vacancy->job_title }}</h2>
                        </div>
                        <div class="body">
                            <div class="panel-group" id="accordion_1" role="tablist" aria-multiselectable="true">
                                @forelse($vacancy->applications as $app)
                                <div class="panel panel-primary">
                                    <div class="panel-heading" role="tab" id="headingOne_1">
                                        <h4 class="panel-title"> <a role="button" data-toggle="collapse" data-parent="#accordion_1" href="#collapseOne_{{$app->id}}" aria-expanded="true" aria-controls="collapseOne_{{$app->id}}">{{ $app->full_name }}</h4>
                                    </div>
                                    <div id="collapseOne_{{$app->id}}" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne_1">
                                        <div class="panel-body">
                                            <div class="row">
                                                <div class="col-md-4">Full Name: {{ $app->full_name }}</div>
                                                <div class="col-md-4">Gender: {{ $app->gender }}</div>
                                                <div class="col-md-4">Field of Study: {{ $app->field_of_study }}</div>
                                                <div class="col-md-4">Educational Level: {{ $app->educational_level }}</div>
                                                <div class="col-md-4">Phone : {{ $app->phone }}</div>
                                                <div class="col-md-4">Email: {{ $app->email }}</div>
                                                <div class="col-md-4">Age: {{ $app->age }}</div>
                                                <div class="col-md-4">Year of Graduation : {{ $app->year_of_graduation }}</div>
                                                <div class="col-md-12">Experience: {{ $app->experience }}</div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    @if(isset($app->cv))
                                                    <a href="{{ asset('uploads/Application/' . $app->cv) }}" class="btn btn-primary" download>Download CV</a>
                                                    @else
                                                    <p>No CV available for download.</p>
                                                    @endif
                                                </div>
                                                <div class="col-md-4">
                                                    @if(isset($app->attachments))
                                                    <a href="{{ asset('uploads/Application/' . $app->attachments) }}" class="btn btn-primary" download>Download Other Attachments</a>
                                                    @else
                                                    <p>No other attachments available for download.</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <!-- <div class="panel-footer">
                                            <form class="form-update" method="post" action="{{ route('admin.statusComment', $app->id) }}">
                                                @method('post')
                                                @csrf
                                                @if($app->status == 1)
                                                <button type="submit" onclick="this.form.submit()" class="btn btn-success btn-circle">
                                                    <i class="zmdi zmdi-power"></i>
                                                </button>
                                                @else
                                                <button type="submit" onclick="this.form.submit()" class="btn btn-danger btn-circle">
                                                    <i class="zmdi zmdi-power"></i>
                                                </button>
                                                @endif
                                            </form>
                                        </div> -->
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