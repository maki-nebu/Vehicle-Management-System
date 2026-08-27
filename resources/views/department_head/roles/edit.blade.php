@extends('layouts.department_head')

@section('title', 'Edit Role')

@section('content')

    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Edit Role</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('department.dashboard') }}"><i class="zmdi zmdi-home"></i> Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('department.roles.index') }}">Roles</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            <div class="header-icon"><i class="zmdi zmdi-shield-check"></i></div>
                            <div>
                                <strong>Edit</strong> Role
                                <small>Modify permissions for the role: {{ $role->name }}</small>
                            </div>
                        </h2>
                    </div>
                    <div class="body">
                        <form action="{{ route('department.roles.update', $role->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <h5 class="section-title">Role Information</h5>
                            <div class="form-group mb-4">
                                <label for="name">Role Name</label>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" placeholder="Enter role name" value="{{ old('name', $role->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h5 class="section-title mb-0" style="border-bottom: none;">Permissions</h5>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="select-all-permissions">
                                    <label class="custom-control-label font-weight-bold" for="select-all-permissions">Select All Permissions</label>
                                </div>
                            </div>

                            @foreach($groupedPermissions as $groupName => $group)
                                @if($group->count() > 0)
                                <div class="permission-group-wrapper mb-4">
                                    <h6 class="group-header">{{ $groupName }}</h6>
                                    <div class="row">
                                        @foreach($group as $permission)
                                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                            <div class="permission-item">
                                                <div class="custom-control custom-checkbox h-100 d-flex align-items-center">
                                                    <input type="checkbox" name="permissions[]" value="{{ $permission->id }}" 
                                                        class="custom-control-input permission-checkbox" 
                                                        id="perm{{ $permission->id }}"
                                                        {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>
                                                    <label class="custom-control-label" for="perm{{ $permission->id }}">
                                                        <span class="d-block text-truncate" title="{{ ucwords(str_replace('_', ' ', $permission->name)) }}">
                                                            {{ ucwords(str_replace('_', ' ', $permission->name)) }}
                                                        </span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                            @endforeach

                            @error('permissions')
                                <div class="text-danger small mt-2"><i class="zmdi zmdi-alert-circle"></i> {{ $message }}</div>
                            @enderror

                            <div class="mt-4 pt-3 border-top">
                                <button type="submit" class="btn btn-premium">
                                    <i class="zmdi zmdi-check-circle"></i> {{ __('message.update_role') }}
                                </button>
                                <a href="{{ route('department.roles.index') }}" class="btn btn-default btn-round btn-simple">{{ __('message.cancel') }}</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('css')
<style>
    .permission-group-wrapper {
        background: #fafafa;
        padding: 20px;
        border-radius: 12px;
        border: 1px solid #eee;
    }
    .group-header {
        font-size: 14px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 20px;
        padding-left: 10px;
        border-left: 4px solid #facc15;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .permission-item {
        background: #fff;
        padding: 12px 15px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
        height: 100%;
    }
    .permission-item:hover {
        border-color: #facc15;
        box-shadow: 0 4px 12px rgba(250, 204, 21, 0.15);
        transform: translateY(-2px);
    }
    .custom-control-input:checked ~ .custom-control-label::before {
        background-color: #facc15;
        border-color: #facc15;
    }
    .custom-control-label {
        padding-top: 2px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
        color: #475569;
        width: 100%;
    }
    .section-title {
        margin-top: 10px;
        margin-bottom: 25px;
        padding-bottom: 10px;
        border-bottom: 2px solid #facc15;
        font-weight: 700;
        color: #0f172a;
        text-transform: uppercase;
        font-size: 15px;
        letter-spacing: 1px;
    }
</style>
@endsection

@section('javascript')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectAll = document.getElementById('select-all-permissions');
        const checkboxes = document.querySelectorAll('.permission-checkbox');

        // Initialize Select All state
        const allChecked = Array.from(checkboxes).every(c => c.checked);
        selectAll.checked = allChecked;

        selectAll.addEventListener('change', function() {
            checkboxes.forEach(cb => {
                cb.checked = this.checked;
            });
        });

        // Update Select All if individual checkboxes change
        checkboxes.forEach(cb => {
            cb.addEventListener('change', function() {
                const allChecked = Array.from(checkboxes).every(c => c.checked);
                selectAll.checked = allChecked;
            });
        });
    });
</script>
@endsection
