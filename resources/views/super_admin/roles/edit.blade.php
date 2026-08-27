@extends('layouts.super')

@section('title', 'Edit Role')

@section('content')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="card">
            <div class="header">
                <h2><strong>Edit</strong> Role: {{ $role->name }}</h2>
            </div>
            <div class="body">
                <form action="{{ route('super_admin.roles.update', $role->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label>Role Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $role->name }}" required>
                    </div>

                    <h6 class="mt-4">Assign Permissions</h6>
                    <div class="row">
                        @foreach($groupedPermissions as $group => $permissions)
                            <div class="col-md-12 mt-3">
                                <h6 class="font-weight-bold text-primary">{{ $group }}</h6>
                                <div class="row">
                                    @foreach($permissions as $permission)
                                        <div class="col-md-3">
                                            <div class="checkbox">
                                                <input id="perm_{{ $permission->id }}" type="checkbox" name="permissions[]" value="{{ $permission->name }}" 
                                                    {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>
                                                <label for="perm_{{ $permission->id }}">{{ ucwords(str_replace('_', ' ', $permission->name)) }}</label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <hr>
                            </div>
                        @endforeach
                    </div>

                    <button type="submit" class="btn btn-primary btn-round mt-3">Update Role</button>
                    <a href="{{ route('super_admin.roles.index') }}" class="btn btn-secondary btn-round mt-3">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
