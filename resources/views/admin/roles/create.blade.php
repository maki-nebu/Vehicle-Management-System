@extends('layouts.admin')

@section('title', 'Create Role')

@section('content')
    <div class="container-fluid" style="padding-top: 10px;">
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            <div class="header-icon"><i class="zmdi zmdi-shield-check"></i></div>
                            <div>
                                <strong>Create</strong> Role
                                <small>Define a new set of permissions for assistants</small>
                            </div>
                        </h2>
                    </div>
                    <div class="body">
                        <div class="alert alert-info">
                            <i class="zmdi zmdi-info-outline"></i> <strong>Note:</strong> Roles define permissions (what someone can do). To create a login account with an <strong>Email</strong> and <strong>Password</strong>, please use the <a href="{{ route('admin.staff.create') }}" class="font-weight-bold text-info">Add Staff</a> page.
                        </div>

                        <form action="{{ route('admin.roles.store') }}" method="POST">
                            @csrf
                            <h5 class="section-title">Role Information</h5>
                            <div class="form-group mb-4">
                                <label for="name">Role Name</label>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" placeholder="Enter role name (e.g. Fleet Assistant)" value="{{ old('name') }}" required>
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

                            @foreach($groupedPermissions as $category => $modules)
                                <div class="permission-category-wrapper mb-5">
                                    <h5 class="category-header">{{ $category }}</h5>
                                    
                                    @foreach($modules as $moduleName => $permissions)
                                        <div class="module-section mb-4">
                                            <div class="module-title-bar d-flex align-items-center mb-2">
                                                <div class="module-indicator"></div>
                                                <h6 class="module-name mb-0">{{ $moduleName }}</h6>
                                            </div>
                                            <div class="row ml-3">
                                                @foreach($permissions as $permission)
                                                <div class="col-lg-3 col-md-4 col-sm-6 mb-2">
                                                    <div class="permission-item-compact">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" name="permissions[]" value="{{ $permission->id }}" class="custom-control-input permission-checkbox" id="perm{{ $permission->id }}">
                                                            <label class="custom-control-label" for="perm{{ $permission->id }}">
                                                                @php
                                                                    $parts = explode('_', $permission->name);
                                                                    $action = end($parts);
                                                                @endphp
                                                                <span class="action-label text-uppercase">{{ $action }}</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach

                            @error('permissions')
                                <div class="text-danger small mt-2"><i class="zmdi zmdi-alert-circle"></i> {{ $message }}</div>
                            @enderror

                            <div class="mt-4 pt-3 border-top">
                                <button type="submit" class="btn btn-premium">
                                    <i class="zmdi zmdi-check"></i> Register New Role
                                </button>
                                <a href="{{ route('admin.roles.index') }}" class="btn btn-default btn-round btn-simple">Cancel</a>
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
    /* Premium Form Styling */
    .card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }
    .card .header {
        padding: 30px;
        background: #f8fafc;
        border-bottom: 1px solid #edf2f7;
    }
    .card .body {
        padding: 40px;
    }
    .header-icon {
        float: left;
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #6366f1, #4338ca);
        color: #fff;
        text-align: center;
        line-height: 50px;
        border-radius: 12px;
        margin-right: 20px;
        font-size: 24px;
        box-shadow: 0 8px 20px rgba(99, 102, 241, 0.3);
    }
    .section-title {
        margin-top: 20px;
        margin-bottom: 35px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f1f5f9;
        font-weight: 800;
        color: #1e293b;
        text-transform: uppercase;
        font-size: 14px;
        letter-spacing: 1.5px;
        position: relative;
    }
    .section-title::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: -2px;
        width: 80px;
        height: 2px;
        background: #6366f1;
    }
    .form-group label {
        font-weight: 700;
        color: #475569;
        font-size: 13px;
        margin-bottom: 10px;
        display: block;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .form-control {
        border-radius: 12px;
        padding: 12px 18px;
        height: auto;
        border: 1px solid #e2e8f0;
        background-color: #f8fafc;
        font-size: 15px;
        color: #1e293b;
        transition: all 0.2s ease;
    }
    .form-control:focus {
        background-color: #fff;
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        color: #000;
    }
    .btn-premium {
        background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%);
        color: white;
        border: none;
        padding: 14px 28px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2);
    }
    .btn-premium:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 25px rgba(99, 102, 241, 0.3);
        color: #fff;
    }
    .btn-simple {
        border-radius: 12px;
        padding: 14px 28px;
        font-weight: 700;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 1px;
        border: 2px solid #e2e8f0;
        color: #64748b;
        transition: all 0.3s ease;
    }
    .btn-simple:hover {
        background: #f1f5f9;
        color: #1e293b;
    }

    /* Role Specific Styling */
    .permission-category-wrapper {
        background: #fff;
        padding: 30px;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
    }
    .category-header {
        font-size: 15px;
        font-weight: 800;
        color: #6366f1;
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 1px dashed #e2e8f0;
        text-transform: uppercase;
        letter-spacing: 2px;
    }
    .module-section {
        background: #f8fafc;
        padding: 15px 20px;
        border-radius: 12px;
        border-left: 4px solid #cbd5e1;
    }
    .module-title-bar {
        margin-bottom: 15px;
    }
    .module-indicator {
        width: 8px;
        height: 8px;
        background: #6366f1;
        border-radius: 50%;
        margin-right: 12px;
    }
    .module-name {
        font-size: 14px;
        font-weight: 700;
        color: #334155;
    }
    .permission-item-compact {
        padding: 8px 12px;
        background: #fff;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        transition: all 0.2s ease;
    }
    .permission-item-compact:hover {
        border-color: #6366f1;
        background: #f5f3ff;
    }
    .action-label {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.5px;
        color: #64748b;
    }
    .custom-control-input:checked ~ .custom-control-label .action-label {
        color: #6366f1;
    }
    .custom-control-input:checked ~ .custom-control-label::before {
        background-color: #6366f1;
        border-color: #6366f1;
    }
    .custom-control-label {
        padding-top: 2px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        color: #475569;
        width: 100%;
        user-select: none;
    }
</style>
@endsection

@section('javascript')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectAll = document.getElementById('select-all-permissions');
        const checkboxes = document.querySelectorAll('.permission-checkbox');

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
