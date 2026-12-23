@extends('layouts.admin')

@section('title', 'Manage Roles')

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
                                <small>Create and manage roles and permissions for your company assistants</small>
                            </div>
                        </h2>
                        <ul class="header-dropdown">
                            <li class="mr-2">
                                <a href="{{ route('admin.roles.index') }}?download=csv" class="btn btn-sm" style="background: #10b981; color: #fff; border-radius: 6px; font-weight: 600;"><i class="fas fa-download mr-1"></i> Export</a>
                            </li>
                            <li>
                                <a href="{{ route('admin.roles.create') }}" class="btn btn-primary text-white" style="border-radius: 6px; font-weight: 600;"><i class="fas fa-plus mr-1"></i> Add New Role</a>
                            </li>
                        </ul>
                    </div>

                    <!-- Column-Specific Filters -->
                    <div class="body pb-2">
                        <form method="GET" action="{{ route('admin.roles.index') }}" id="filterForm">
                            <div class="row">
                                <div class="col-md-3">
                                    <label class="font-weight-bold small text-muted">ROLE NAME</label>
                                    <input type="text" name="name" class="form-control form-control-sm" placeholder="Filter by name..." value="{{ request('name') }}">
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary btn-sm px-3" style="border-radius: 6px;"><i class="fas fa-search mr-1"></i> Filter</button>
                                    @if(request()->hasAny(['name']))
                                        <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary btn-sm ml-1" style="border-radius: 6px;" title="Clear Filters"><i class="fas fa-redo"></i></a>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="body">
                        <div class="table-responsive" style="overflow: visible !important;">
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
                                                <div class="avtar-pic" style="background: {{ ['#6366f1', '#ec4899', '#f59e0b', '#10b981', '#ef4444'][$loop->index % 5] }}; line-height: 35px; width: 35px; height: 35px; border-radius: 10px; color: #fff; text-align: center; font-weight: bold;">
                                                    <span>{{ strtoupper(substr($role->name, 0, 1)) }}</span>
                                                </div>
                                                <div class="ml-3">
                                                    <p class="mb-0 font-weight-bold" style="color: #334155;">{{ $role->name }}</p>
                                                    <span class="text-muted small">ID: #{{ $role->id }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge badge-pill badge-light text-primary border" style="font-size: 11px; padding: 4px 10px;">{{ $role->guard_name }}</span>
                                        </td>
                                        <td>
                                            <div class="dropdown" style="position: relative;">
                                                <div class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="background: rgba(99, 102, 241, 0.1); color: #6366f1; border: 1px solid rgba(99, 102, 241, 0.4); border-radius: 6px; font-weight: 600; padding: 6px 15px; cursor: pointer; display: inline-block;">
                                                    <i class="fas fa-shield-alt mr-1"></i> Permissions <span class="badge badge-primary ml-1" style="background: #6366f1; border-radius: 4px; padding: 3px 6px;">{{ $role->permissions->count() }}</span>
                                                </div>
                                                <div class="dropdown-menu dropdown-menu-right p-3 shadow-lg border-0" style="min-width: 280px; max-width: 400px; max-height: 400px; overflow-y: auto; border-radius: 15px; margin-top: 5px;">
                                                    <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-2">
                                                        <h6 class="m-0 font-weight-bold small text-muted">ASSIGNED PERMISSIONS</h6>
                                                        <span class="badge badge-primary" style="font-size: 10px;">{{ $role->permissions->count() }}</span>
                                                    </div>
                                                    <div class="d-flex flex-wrap" style="gap: 5px;">
                                                        @foreach($role->permissions as $permission)
                                                            <span class="badge badge-pill badge-soft-success small" style="background: rgba(16, 185, 129, 0.1); color: #059669; font-size: 10px; padding: 3px 8px;">
                                                                <i class="fas fa-check mr-1"></i> {{ ucwords(str_replace('_', ' ', $permission->name)) }}
                                                            </span>
                                                        @endforeach
                                                        @if($role->permissions->isEmpty())
                                                            <div class="text-center w-100 py-3">
                                                                <p class="text-muted small mb-0">No permissions assigned.</p>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center" style="gap: 6px;">
                                                @if($role->name !== 'Primary Admin')
                                                    <a href="{{ route('admin.roles.edit', $role->id) }}" 
                                                       title="Edit Role"
                                                       style="width:35px;height:35px;display:inline-flex;align-items:center;justify-content:center;border-radius:10px;background:#eff6ff;color:#3b82f6;border:1px solid #dbeafe;font-size:15px;text-decoration:none;transition:all 0.2s;"
                                                       onmouseover="this.style.background='#3b82f6';this.style.color='#fff';"
                                                       onmouseout="this.style.background='#eff6ff';this.style.color='#3b82f6';">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('admin.roles.destroy', $role->id) }}" method="POST" class="m-0" onsubmit="return confirm('Are you sure you want to delete this role?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                                title="Delete Role"
                                                                style="width:35px;height:35px;display:inline-flex;align-items:center;justify-content:center;border-radius:10px;background:#fef2f2;color:#dc2626;border:1px solid #fee2e2;font-size:15px;cursor:pointer;transition:all 0.2s;"
                                                                onmouseover="this.style.background='#dc2626';this.style.color='#fff';"
                                                                onmouseout="this.style.background='#fef2f2';this.style.color='#dc2626';">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="badge-premium" style="background: rgba(245, 158, 11, 0.1); color: #d97706; border: 1px solid rgba(245, 158, 11, 0.2); padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 600;">
                                                        <i class="fas fa-lock mr-1 small"></i> SYSTEM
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

@section('css')
<style>
    /* Table Enhancements */
    .table-custom {
        border-collapse: separate;
        border-spacing: 0 10px;
    }
    .table-custom thead th {
        border: none;
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 1px;
        padding-bottom: 20px;
    }
    .table-custom tbody tr {
        background: #fff;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        transition: all 0.3s ease;
        border-radius: 12px;
        position: relative;
    }
    .table-custom tbody tr:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        background: #fff !important;
        z-index: 99;
    }
    /* Ensure the row with an active dropdown stays on top */
    .table-custom tbody tr:focus-within {
        z-index: 100;
        position: relative;
    }
    .table-custom tbody td {
        padding: 20px 15px;
        border: none;
        vertical-align: middle;
    }
    .table-custom tbody td:first-child { border-radius: 12px 0 0 12px; }
    .table-custom tbody td:last-child { border-radius: 0 12px 12px 0; }

    /* Role Avatar */
    .avtar-pic {
        width: 45px;
        height: 45px;
        line-height: 45px;
        border-radius: 12px;
        font-weight: 700;
        color: #fff;
        text-align: center;
        background: linear-gradient(135deg, #6366f1, #4338ca);
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
    }

    /* Badge Label */
    .badge-premium {
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .badge-guard {
        background: rgba(99, 102, 241, 0.1);
        color: #4f46e5;
        border: 1px solid rgba(99, 102, 241, 0.2);
    }

    /* Permission View Button */
    .btn-view-perm {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #475569;
        font-weight: 600;
        padding: 8px 16px;
        transition: all 0.3s;
    }
    .btn-view-perm:hover {
        background: #fff;
        border-color: #6366f1;
        color: #6366f1;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.1);
    }

    /* Actions */
    .btn-action {
        width: 36px;
        height: 36px;
        line-height: 36px;
        padding: 0;
        border-radius: 10px;
        transition: all 0.3s;
    }
    .btn-edit-role { background: rgba(99, 102, 241, 0.1); color: #4f46e5; }
    .btn-edit-role:hover { background: #4f46e5; color: #fff; }
    .btn-delete-role { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
    .btn-delete-role:hover { background: #ef4444; color: #fff; }

    /* Colorful Role Action Buttons */
    .role-btn {
        width: 36px; height: 36px;
        display: inline-flex; align-items: center; justify-content: center;
        border-radius: 10px; font-size: 15px;
        transition: all 0.2s; border: none; cursor: pointer;
        text-decoration: none !important;
    }
    .role-btn-edit { background: #eff6ff; color: #3b82f6; border: 1px solid #dbeafe; }
    .role-btn-edit:hover { background: #3b82f6; color: #fff !important; transform: translateY(-2px); box-shadow: 0 4px 10px rgba(59,130,246,0.3); }
    .role-btn-delete { background: #fef2f2; color: #dc2626; border: 1px solid #fee2e2; }
    .role-btn-delete:hover { background: #dc2626; color: #fff; transform: translateY(-2px); box-shadow: 0 4px 10px rgba(220,38,38,0.3); }

    .header-icon {
        float: left;
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #6366f1, #4338ca);
        color: #fff;
        text-align: center;
        line-height: 45px;
        border-radius: 14px;
        margin-right: 15px;
        font-size: 22px;
        box-shadow: 0 8px 15px rgba(99, 102, 241, 0.2);
    }

    /* Permission Pill */
    .permission-pill {
        display: inline-flex !important;
        align-items: center;
        padding: 8px 14px !important;
        font-size: 11px !important;
        font-weight: 600 !important;
        background: #f8fafc !important;
        color: #475569 !important;
        border-radius: 10px !important;
        border: 1px solid #e2e8f0 !important;
        white-space: nowrap;
        transition: all 0.2s;
    }
    .permission-pill:hover {
        background: #eff6ff !important;
        border-color: #6366f1 !important;
        color: #6366f1 !important;
        transform: translateY(-1px);
    }

    /* Force overflow for dropdowns in responsive tables */
    .table-responsive {
        overflow: visible !important;
        padding-bottom: 20px;
    }

    /* Ensure dropdown menu is always on top */
    .dropdown-menu {
        z-index: 9999 !important;
    }
</style>
@endsection

@section('javascript')
<script>
    let formTimeout = null;

    document.addEventListener('DOMContentLoaded', function() {
        const filterForm = document.getElementById('filterForm');
        if(filterForm) {
            const inputs = filterForm.querySelectorAll('input, select');
            inputs.forEach(input => {
                if(input.type === 'text') {
                    input.addEventListener('input', function() {
                         clearTimeout(formTimeout);
                         formTimeout = setTimeout(() => {
                             filterForm.submit();
                         }, 700);
                    });
                } else {
                    input.addEventListener('change', function() {
                        filterForm.submit();
                    });
                }
            });
        }
    });
</script>
@endsection
