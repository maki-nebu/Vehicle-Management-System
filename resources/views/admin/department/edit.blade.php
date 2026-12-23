@extends('layouts.admin')

@section('title', 'Edit Department')

@section('content')
    <div class="container-fluid" style="padding-top: 10px;">
        @include('layouts.msg')

        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            <div class="header-icon"><i class="zmdi zmdi-edit"></i></div>
                            <div>
                                <strong>Edit</strong> Department
                                <small>Update organizational unit details</small>
                            </div>
                        </h2>
                    </div>
                    <div class="body">
                        <form action="{{ route('admin.department.update', $department->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                             <h5 class="section-title">Department Details</h5>
                             <div class="row clearfix">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Department Name *</label>
                                        <input type="text" class="form-control" name="name" value="{{ old('name', $department->name) }}" required>
                                        @error('name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Department Head</label>
                                        <select name="department_head_id" class="form-control">
    <option value="">-- Select Department Head --</option>
    @foreach($heads as $head)
        <option value="{{ $head->id }}" {{ (old('department_head_id', $department->departmentHead->id ?? '') == $head->id) ? 'selected' : '' }}>
            {{ $head->name }}
        </option>
    @endforeach
</select>
                                        @error('department_head_id')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Description</label>
                                        <textarea class="form-control" name="description" rows="4">{{ old('description', $department->description) }}</textarea>
                                        @error('description')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary btn-round">
                                        <i class="zmdi zmdi-check"></i> Update Department
                                    </button>
                                    <a href="{{ route('admin.department.index') }}" class="btn btn-default btn-round btn-simple">Cancel</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')
<style>
    /* Page specific overrides if any */
</style>
@endsection
