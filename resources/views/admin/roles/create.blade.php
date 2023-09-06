@extends('layouts.admin')
@section('title','Add New User')
@section('content')


<section class="content">
    <div class="body_scroll">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Add New Role</h2>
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

                            <form method="POST" action="{{ route('roles.store') }}">
                                @csrf
                                <div class="row">
                                    <div class="col-xs-12 col-sm-12 col-md-12">

                                        <div class="form-group">
                                            <label for="name">Name:</label>
                                            <input type="text" class="form-control" placeholder="name" name="name" />
                                        </div>
                                    </div>
                                    <div class="row">
                                        @if($permission->isNotEmpty())
                                        @php
                                        $totalPermissions = count($permission);
                                        $permissionsPerColumn = ceil($totalPermissions / 3);
                                        $columnCount = 1;
                                        @endphp

                                        @foreach($permission as $key => $perm)
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>
                                                    {{ Form::checkbox('permission[]', $perm->id, false, ['class' => 'name']) }}
                                                    {{ $perm->name }}
                                                </label><br>
                                            </div>
                                        </div>

                                        @if(($key + 1) % $permissionsPerColumn === 0 || $key === $totalPermissions - 1)
                                        @php $columnCount++; @endphp
                                        @endif
                                        @endforeach
                                        @else
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <p>No permissions available.</p>
                                            </div>
                                        </div>
                                        @endif
                                    </div>

                                    <div>
                                        <button class="btn btn-raised btn-primary waves-effect" onclick="this.form.submit()" type="submit">SUBMIT</button>
                                    </div>
                            </form>
                        </div>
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