@extends('layouts.admin')
@section('title','Add New User')
@section('content')


<section class="content">
    <div class="body_scroll">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Edit Role</h2>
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
                            <form action="{{ route('roles.update',$role->id) }}" method="post" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="col-xs-12 col-sm-12 col-md-12">

                                        <div class="form-group">
                                            <label for="name">Name:</label>
                                            <input value="{{ $role->name }}" type="text" class="form-control" placeholder="name" name="name" />
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                        <div class="form-group">
                                            <strong>Permissions:</strong>
                                            <br /><br />
                                            <div class="row">
                                                @php
                                                $permissions = $permission->toArray();
                                                $totalPermissions = count($permissions);
                                                $permissionsPerColumn = ceil($totalPermissions / 3);

                                                $columnCount = 0;
                                                @endphp

                                                @foreach($permissions as $value)
                                                <div class="col-xs-4 col-sm-4 col-md-4">
                                                    <label>
                                                        <input type="checkbox" name="permission[]" value="{{ $value['id'] }}" @if(in_array($value['id'], $rolePermissions)) checked @endif> {{ $value['name'] }}
                                                    </label>
                                                </div>
                                                @php
                                                $columnCount++;
                                                if ($columnCount === $permissionsPerColumn || $loop->last) {
                                                $columnCount = 0;
                                                echo '
                                            </div>';
                                            if (!$loop->last) {
                                            echo '<div class="row">';
                                                }
                                                }
                                                @endphp
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                    <div>
                                        <button class="btn btn-raised btn-primary waves-effect" onclick="this.form.submit()" type="submit">Update</button>
                                    </div>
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