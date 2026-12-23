@extends('layouts.super')

@section('title', 'Manage System Roles')

@section('breadcrumb')
    <span class="bc-active">Manage System Roles</span>
@endsection

@section('css')
<style>
    .avtar-pic {
        width: 40px;
        height: 40px;
        line-height: 40px;
        border-radius: 50%;
        font-weight: 700;
        color: #fff;
        text-align: center;
        flex-shrink: 0;
    }

    .badge-guard {
        background: rgba(99, 102, 241, 0.1);
        color: #4f46e5;
        border: 1px solid rgba(99, 102, 241, 0.2);
        padding: 4px 10px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 11px;
    }

    .btn-view-perm {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #475569;
        font-weight: 600;
        padding: 8px 16px;
        border-radius: 8px;
    }

    .btn-view-perm:hover {
        background: #fff;
        border-color: #6366f1;
        color: #6366f1;
    }

    .permission-pill {
        display: inline-flex;
        align-items: center;
        padding: 6px 12px;
        font-size: 11px;
        font-weight: 600;
        background: #f8fafc;
        color: #475569;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }

    .table-responsive {
        overflow: visible !important;
    }
</style>
@endsection

@section('content')
    <div class="container-fluid" style="padding-top: 10px;">
        @include('layouts.msg')
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            <div class="header-icon"><i class="fas fa-user-shield"></i></div>
                            <div>
                                <strong>Manage</strong> Roles
                                <small>Create and manage roles and permissions for system administrators</small>
                            </div>
                        </h2>
                        <a href="{{ route('super_admin.roles.create') }}" class="btn btn-premium btn-sm">
                            <i class="fas fa-plus-circle"></i> Create New Role
                        </a>
                    </div>

                    <!-- Filter -->
                    <div class="body pb-2">
                        <form method="GET" action="{{ route('super_admin.roles.index') }}">
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <label class="font-weight-bold small text-muted">ROLE NAME</label>
                                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Filter by name..." value="{{ request('search') }}">
                                </div>
                                <div class="col-md-3 mb-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary btn-sm btn-block" style="border-radius: 6px;">
                                        <i class="fas fa-search"></i> FILTER
                                    </button>
                                    @if(request()->has('search') && request('search'))
                                        <a href="{{ route('super_admin.roles.index') }}" class="btn btn-secondary btn-sm ml-1" style="border-radius: 6px;" title="Clear Filters">
                                            <i class="fas fa-redo"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover js-exportable">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">#</th>
                                        <th style="width: 25%;">Role Name</th>
                                        <th style="width: 15%;">Guard</th>
                                        <th style="width: 35%;">Permissions</th>
                                        <th style="width: 20%;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($roles as $role)
                                    <tr>
                                        <td>{{ $loop->iteration + ($roles->currentPage() - 1) * $roles->perPage() }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avtar-pic" style="background: {{ ['#6366f1', '#ec4899', '#f59e0b', '#10b981', '#ef4444'][$loop->index % 5] }};">
                                                    <span>{{ strtoupper(substr($role->name, 0, 1)) }}</span>
                                                </div>
                                                <div class="ml-3">
                                                    <p class="mb-0 font-weight-bold" style="color: #334155;">{{ $role->name }}</p>
                                                    <span class="text-muted small">ID: #{{ $role->id }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge badge-pill badge-guard">{{ $role->guard_name }}</span>
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-view-perm dropdown-toggle" type="button" data-toggle="dropdown">
                                                    <i class="fas fa-shield-alt mr-1"></i> Permissions ({{ $role->permissions->count() }})
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-right p-3 shadow-lg border-0" style="min-width: 280px; max-width: 400px; max-height: 400px; overflow-y: auto; border-radius: 15px;">
                                                    <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-2">
                                                        <h6 class="m-0 font-weight-bold small text-muted">ASSIGNED PERMISSIONS</h6>
                                                        <span class="badge badge-primary" style="font-size: 10px;">{{ $role->permissions->count() }}</span>
                                                    </div>
                                                    <div class="d-flex flex-wrap" style="gap: 5px;">
                                                        @foreach($role->permissions as $permission)
                                                            <span class="permission-pill">
                                                                <i class="fas fa-check mr-1 text-success"></i> {{ ucwords(str_replace('_', ' ', $permission->name)) }}
                                                            </span>
                                                        @endforeach
                                                        @if($role->permissions->isEmpty())
                                                            <div class="text-center w-100 py-3">
                                                                <p class="text-muted small mb-0">No permissions.</p>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center" style="gap: 5px;">
                                                @if($role->name !== 'Super Admin')
                                                    <a href="{{ route('super_admin.roles.edit', $role->id) }}" class="btn-action-admin btn-admin-edit" title="Edit Role">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('super_admin.roles.destroy', $role->id) }}" method="POST" class="m-0" onsubmit="return confirm('Delete this role?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn-action-admin btn-admin-danger" title="Delete Role">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="status-pill-admin spa-pending">
                                                        <i class="fas fa-lock"></i> SYSTEM
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-center mt-3">
                            {{ $roles->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
