@extends('layouts.department_head')

@section('title', 'Manage Roles')

@section('content')
    <div class="block-header">
        <div class="row align-items-center">
            <div class="col-md-6 col-sm-12">
                <h2 class="mb-0 font-weight-bold" style="color: #1a1a1a; font-size: 24px;">{{ __('message.manage_roles') ?? 'Manage Roles' }}</h2>
                <ul class="breadcrumb" style="background: transparent; padding: 0; margin-top: 5px;">
                    <li class="breadcrumb-item"><a href="{{ route('department.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('message.access_control') }}</li>
                    <li class="breadcrumb-item active">{{ __('message.roles') }}</li>
                </ul>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="d-flex align-items-center justify-content-end gap-3">
                    {{-- Export Options --}}
                    <div class="dropdown mr-2">
                        <button class="btn btn-premium dropdown-toggle btn-round" type="button" id="exportDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="background: #fff; color: #1e293b; border: 1px solid #e2e8f0; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05); height: 45px; display: flex; align-items: center; gap: 8px;">
                            <i class="zmdi zmdi-download"></i> {{ __('message.export') ?? 'Export' }}
                        </button>
                        <div class="dropdown-menu dropdown-menu-right shadow-lg border-0" aria-labelledby="exportDropdown" style="border-radius: 12px; min-width: 200px;">
                            <a class="dropdown-item py-3" href="{{ route('department.roles.export_list', ['type' => 'excel']) }}">
                                <i class="zmdi zmdi-file-text text-success mr-3"></i> {{ __('message.excel_format') ?? 'Excel Format' }}
                            </a>
                            <a class="dropdown-item py-3" href="{{ route('department.roles.export_list', ['type' => 'pdf']) }}">
                                <i class="zmdi zmdi-collection-pdf text-danger mr-3"></i> {{ __('message.pdf_format') ?? 'PDF Format' }}
                            </a>
                            <a class="dropdown-item py-3" href="{{ route('department.roles.export_list', ['type' => 'csv']) }}">
                                <i class="zmdi zmdi-file-text text-info mr-3"></i> {{ __('message.csv_format') ?? 'CSV Format' }}
                            </a>
                            <a class="dropdown-item py-3" href="{{ route('department.roles.export_list', ['type' => 'html']) }}">
                                <i class="zmdi zmdi-print text-primary mr-3"></i> {{ __('message.print_format') ?? 'Print Format' }}
                            </a>
                        </div>
                    </div>
                    <a href="{{ route('department.roles.create') }}" class="btn btn-premium btn-round" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: #facc15; border: none; box-shadow: 0 4px 15px rgba(15, 23, 42, 0.3); height: 45px; display: flex; align-items: center; gap: 8px;">
                        <i class="zmdi zmdi-plus"></i> {{ __('message.add_new_role') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        @include('layouts.msg')
        
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            <div class="header-icon"><i class="zmdi zmdi-shield-check"></i></div>
                            <div>
                                <strong>Manage</strong> Roles
                                <small>Create and manage roles and permissions for your department staff</small>
                            </div>
                        </h2>
                    </div>
                    <div class="body">
                        <div class="table-responsive">
                            <table class="table table-hover table-custom spacing5">
                                <thead>
                                    <tr>
                                        <th>{{ __('message.name') }}</th>
                                        <th>{{ __('message.guard') }}</th>
                                        <th>{{ __('message.permissions') }}</th>
                                        <th>{{ __('message.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($roles as $role)
                                    <tr>
                                        <td>
                                            <p class="mb-0 font-weight-bold text-dark">{{ $role->name }}</p>
                                        </td>
                                        <td>
                                            <span class="badge badge-pill badge-primary-soft" style="font-size: 11px; padding: 5px 10px; background: rgba(15, 23, 42, 0.05); color: #0f172a; border: 1px solid rgba(15, 23, 42, 0.1);">
                                                {{ $role->guard_name }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-pill badge-primary-soft" style="font-size: 11px; padding: 5px 10px; background: rgba(15, 23, 42, 0.05); color: #0f172a; border: 1px solid rgba(15, 23, 42, 0.1);">
                                                {{ $role->permissions->count() }} Permissions
                                            </span>
                                        </td>
                                        <td>
                                            @if($role->name !== 'Primary Department Head')
                                            <div class="d-flex align-items-center gap-1" style="gap: 4px;">
                                                {{-- View/Permissions Button (Modal) --}}
                                                <button type="button" class="btn btn-action btn-view-perm" 
                                                        data-role="{{ $role->name }}"
                                                        data-permissions="{{ $role->permissions->map(function($p){ return ucwords(str_replace('_', ' ', $p->name)); })->toJson() }}"
                                                        title="{{ __('message.view') }}"
                                                        style="background-color: #dcfce7; color: #16a34a; border: none; border-radius: 8px; width: 34px; height: 34px; padding: 0; display: inline-flex; justify-content: center; align-items: center;" onmouseover="this.style.backgroundColor='#16a34a'; this.style.color='#fff';" onmouseout="this.style.backgroundColor='#dcfce7'; this.style.color='#16a34a';">
                                                    <i class="zmdi zmdi-eye"></i>
                                                </button>

                                                <a href="{{ route('department.roles.edit', $role->id) }}" class="btn btn-action" title="{{ __('message.edit') }}"
                                                   style="background-color: #e0f2fe; color: #0284c7; border: none; border-radius: 8px; width: 34px; height: 34px; padding: 0; display: inline-flex; justify-content: center; align-items: center;" onmouseover="this.style.backgroundColor='#0284c7'; this.style.color='#fff';" onmouseout="this.style.backgroundColor='#e0f2fe'; this.style.color='#0284c7';">
                                                    <i class="zmdi zmdi-edit"></i>
                                                </a>
                                                <form action="{{ route('department.roles.destroy', $role->id) }}" method="POST" class="d-inline-flex m-0 align-items-center">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-action" title="{{ __('message.delete') }}" onclick="return confirm('{{ __('message.confirm_delete') }}')"
                                                            style="background-color: #fee2e2; color: #dc2626; border: none; border-radius: 8px; width: 34px; height: 34px; padding: 0; display: inline-flex; justify-content: center; align-items: center;" onmouseover="this.style.backgroundColor='#dc2626'; this.style.color='#fff';" onmouseout="this.style.backgroundColor='#fee2e2'; this.style.color='#dc2626';">
                                                        <i class="zmdi zmdi-delete"></i>
                                                    </button>
                                                </form>
                                            </div>
                                            @else
                                            <span class="badge-premium" style="background: rgba(250, 204, 21, 0.15); color: #b45309; border: 1px solid rgba(250, 204, 21, 0.3);">
                                                <i class="zmdi zmdi-lock mr-1"></i> SYSTEM
                                            </span>
                                            @endif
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
    {{-- View Role Modal --}}
    <div class="modal fade" id="viewRoleModal" tabindex="-1" role="dialog" aria-hidden="true" style="z-index: 10000 !important;">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0" style="border-radius: 16px;">
                <div class="modal-header bg-dark text-white p-4" style="border-radius: 16px 16px 0 0;">
                    <h5 class="modal-title font-weight-bold" style="color: #facc15 !important;">
                        <i class="zmdi zmdi-shield-check mr-2"></i> {{ __('message.permissions') }}
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <div class="text-center mb-4">
                        <h4 id="modalRoleName" class="font-weight-bold text-dark mb-1"></h4>
                        <small class="text-muted">Assigned Permissions</small>
                    </div>
                    <div class="d-flex flex-wrap justify-content-center" id="modalPermissionsList" style="gap: 8px;">
                        <!-- JS Injected -->
                    </div>
                </div>
                <div class="modal-footer border-0 p-3">
                    <button type="button" class="btn btn-secondary btn-round" data-dismiss="modal">{{ __('message.close') }}</button>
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
        font-weight: 800;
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
        border: 1px solid #f1f5f9;
    }
    .table-custom tbody tr:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        background: #fff !important;
        z-index: 99;
        border-color: #facc15;
    }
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

    /* Badge Label */
    .badge-premium {
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Permission View Button */
    .btn-view-perm {
        background: #fff;
        border: 1px solid #e2e8f0;
        color: #475569;
        font-weight: 600;
        padding: 8px 16px;
        transition: all 0.3s;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    .btn-view-perm:hover {
        background: #0f172a;
        border-color: #0f172a;
        color: #facc15;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.2);
    }

    /* Actions */
    .btn-action {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        border-radius: 8px;
        line-height: 1;
        border: none;
        outline: none;
        transition: all 0.3s;
    }

    .btn-action i {
        font-size: 18px;
        line-height: 1;
    }

    /* Colors: Blue (View), Amber (Edit), Red (Delete) */
    .btn-view-perm {
        background: #dbeafe; /* Light Blue */
        color: #1d4ed8;      /* Deep Blue */
    }

    .btn-edit-role {
        background: #fef3c7; /* Light Amber */
        color: #b45309;      /* Deep Amber */
    }

    .btn-delete-role {
        background: #fee2e2; /* Light Red */
        color: #b91c1c;      /* Deep Red */
    }

    /* Hovers - Go solid */
    .btn-view-perm:hover { background: #2563eb; color: #ffffff; transform: translateY(-2px); box-shadow: 0 4px 6px rgba(37, 99, 235, 0.2); }
    .btn-edit-role:hover { background: #d97706; color: #ffffff; transform: translateY(-2px); box-shadow: 0 4px 6px rgba(217, 119, 6, 0.2); }
    .btn-delete-role:hover { background: #dc2626; color: #ffffff; transform: translateY(-2px); box-shadow: 0 4px 6px rgba(220, 38, 38, 0.2); }

    .header-icon {
        float: left;
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: #facc15;
        text-align: center;
        line-height: 45px;
        border-radius: 14px;
        margin-right: 15px;
        font-size: 22px;
        box-shadow: 0 8px 15px rgba(15, 23, 42, 0.2);
    }

    /* Permission Pill */
    .permission-pill {
        display: inline-flex !important;
        align-items: center;
        padding: 8px 14px !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        background: #f8fafc !important;
        color: #0f172a !important;
        border-radius: 10px !important;
        border: 1px solid #e2e8f0 !important;
        white-space: nowrap;
        transition: all 0.2s;
        box-shadow: 0 1px 2px rgba(0,0,0,0.03);
    }
</style>


@section('javascript')
<script>
$(document).ready(function() {
    // Use delegated event binding for reliability
    $(document).on('click', '.btn-view-perm', function(e) {
        e.preventDefault();
        var button = $(this);
        var role = button.data('role');
        var permissions = button.data('permissions'); // Array or null
        
        var modal = $('#viewRoleModal');
        modal.find('#modalRoleName').text(role);
        
        var container = modal.find('#modalPermissionsList');
        container.empty();
        
        if (permissions && permissions.length > 0) {
            permissions.forEach(function(perm) {
                var badge = '<span class="permission-pill"><i class="zmdi zmdi-check-circle text-success mr-1"></i> ' + perm + '</span>';
                container.append(badge);
            });
        } else {
             container.html('<p class="text-muted small">No permissions assigned.</p>');
        }
        
        // Manually show the modal
        modal.modal('show');
    });

});
</script>
@endsection
