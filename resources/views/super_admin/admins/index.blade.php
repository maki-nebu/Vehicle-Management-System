@extends('layouts.super')

@section('title', __('message.manage_admins'))

@section('content')
<div class="admins-page">
    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>{{ __('message.manage_admins') }}</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('super_admin.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('message.manage_admins') }}</li>
                </ul>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12 d-flex align-items-center justify-content-md-end mt-3 mt-md-0">
            </div>
        </div>
    </div>

    <div class="container-fluid">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif

        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card admins-card">
                    <div class="header">
                        <h2><strong>{{ __('message.registered') }}</strong> {{ __('message.admins') }}</h2>
                    </div>
                    <div class="body">
                        <div class="table-responsive" style="overflow: visible;">
                            <table class="table table-hover table-modern">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('message.name') }}</th>
                                        <th>{{ __('message.email') }}</th>
                                        <th>{{ __('message.company') }}</th>
                                        <th>{{ __('message.created_date') }}</th>
                                        <th>{{ __('message.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($admins as $admin)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="admin-info">
                                                <div class="admin-avatar" style="overflow: hidden; display: flex; align-items: center; justify-content: center;">
                                                    @php
                                                        $adminPhoto = $admin->profile_photo ?: $admin->image;
                                                        $adminPhotoUrl = null;
                                                        if ($adminPhoto) {
                                                            if (Str::startsWith($adminPhoto, ['http://', 'https://'])) {
                                                                $adminPhotoUrl = $adminPhoto;
                                                            } elseif (Str::startsWith($adminPhoto, ['img/', 'assets/', 'uploads/'])) {
                                                                $adminPhotoUrl = asset($adminPhoto);
                                                            } elseif (Str::startsWith($adminPhoto, 'storage/')) {
                                                                $adminPhotoUrl = asset($adminPhoto);
                                                            } else {
                                                                $adminPhotoUrl = asset('storage/' . $adminPhoto);
                                                            }
                                                        }
                                                    @endphp
                                                    @if($adminPhotoUrl)
                                                        <img src="{{ $adminPhotoUrl }}" alt="{{ $admin->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                                    @else
                                                        {{ strtoupper(substr($admin->name, 0, 1)) }}
                                                    @endif
                                                </div>
                                                <div class="admin-text">
                                                    <span class="name">{{ $admin->name }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $admin->email }}</td>
                                        <td>
                                            @if($admin->company_name)
                                                <span class="company-badge">{{ $admin->company_name }}</span>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>{{ $admin->created_at->format('d M Y') }}</td>
                                        <td>
                                            <a href="{{ route('super_admin.admins.show', $admin->id) }}" class="btn-action btn-view" title="{{ __('message.details') }}">
                                                <i class="zmdi zmdi-eye"></i>
                                            </a>
                                            <div class="dropdown d-inline-block">
                                                <button class="btn btn-sm btn-icon dropdown-toggle hide-caret" type="button" data-toggle="dropdown" data-boundary="window" style="background-color: #e0f2fe; color: #5680E9; border: 1.5px solid #5680E9; border-radius: 8px; width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center;" title="{{ __('message.export') }}">
                                                    <i class="zmdi zmdi-download"></i>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-right shadow-sm border-0">
                                                    <a class="dropdown-item" href="{{ route('super_admin.admins.export', ['admin' => $admin->id, 'type' => 'pdf']) }}">
                                                        <i class="zmdi zmdi-collection-pdf mr-2 text-danger"></i> PDF
                                                    </a>
                                                    <a class="dropdown-item" href="{{ route('super_admin.admins.export', ['admin' => $admin->id, 'type' => 'doc']) }}">
                                                        <i class="zmdi zmdi-file-text mr-2 text-primary"></i> Word
                                                    </a>
                                                    <a class="dropdown-item" href="{{ route('super_admin.admins.export', ['admin' => $admin->id, 'type' => 'html']) }}" target="_blank">
                                                        <i class="zmdi zmdi-code mr-2 text-info"></i> HTML
                                                    </a>
                                                    <a class="dropdown-item" href="{{ route('super_admin.admins.export', ['admin' => $admin->id, 'type' => 'print']) }}" target="_blank">
                                                        <i class="zmdi zmdi-print mr-2 text-success"></i> Print
                                                    </a>
                                                </div>
                                            </div>
                                            <a href="{{ route('super_admin.admins.edit', $admin->id) }}" class="btn-action btn-edit" title="Edit">
                                                <i class="zmdi zmdi-edit"></i>
                                            </a>
                                            <form action="{{ route('super_admin.admins.destroy', $admin->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action btn-delete" onclick="return confirm('{{ __('message.delete_admin_confirm') }}')" title="{{ __('message.delete') }}">
                                                    <i class="zmdi zmdi-delete"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center empty-state-row">
                                            <div class="empty-state">
                                                <div class="empty-icon"><i class="zmdi zmdi-accounts-outline"></i></div>
                                                <h4>No admins found</h4>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4 d-flex justify-content-center">
                            {{ $admins->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Page Styles - Sky Blue & Strong Blue Theme */
.admins-page {
    min-height: 100vh;
    padding-bottom: 30px;
}

.admins-card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    background: #fff;
    overflow: visible;
    border-top: 4px solid #5680E9; /* Strong Blue Top Border */
}

.admins-card .header {
    padding: 24px 30px;
    border-bottom: 1px solid #e2e8f0;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.admins-card .header h2 {
    color: #5680E9; /* Strong Blue */
    font-size: 18px;
    font-weight: 800;
    margin: 0;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.admins-card .header h2 strong {
    color: #5AB9EA; /* Sky Blue Accent */
}

/* Modern Table Styles */
.table-modern {
    margin-bottom: 0;
    width: 100%;
}

.table-modern thead th {
    background: #5680E9; /* Strong Blue Header */
    color: #ffffff;      /* White Text */
    border: none;
    font-weight: 700;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 1px;
    padding: 16px 25px;
    white-space: nowrap;
}

.table-modern tbody td {
    padding: 18px 25px;
    vertical-align: middle;
    border-top: 1px solid #e2e8f0;
    color: #2D2D2D;
    font-size: 14px;
    font-weight: 500;
}

.table-modern tbody tr:hover {
    background-color: #f1f5f9; 
}

/* Admin Info */
.admin-info {
    display: flex;
    align-items: center;
    gap: 15px;
}

.admin-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #84CEEB; /* Sky Blue Background */
    color: #ffffff;      
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 15px;
    box-shadow: 0 4px 10px rgba(132, 206, 235, 0.4);
}

.admin-text .name {
    font-weight: 700;
    color: #5680E9;
    font-size: 14px;
    display: block;
}

/* Company Badge */
.company-badge {
    background: #ffffff;
    color: #5680E9;
    padding: 5px 12px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
    border: 1.5px solid #5680E9;
}

/* Action Buttons */
.btn-action {
    width: 36px;
    height: 36px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    border: none;
    cursor: pointer;
    transition: all 0.3s;
    margin-right: 6px;
    text-decoration: none;
}

.btn-edit {
    background: #5680E9; /* Strong Blue */
    color: #ffffff;      
}

.btn-edit:hover {
    background: #5AB9EA;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(86, 128, 233, 0.3);
}

.btn-view {
    background: #ffffff;
    color: #5680E9;
    border: 1.5px solid #5680E9;
}

.btn-view:hover {
    background: #5680E9;
    color: #ffffff;
    transform: translateY(-2px);
}

.btn-delete {
    background: #fee2e2;
    color: #ef4444;
}

.btn-delete:hover {
    background: #ef4444;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
}

/* Fix for dropdown stacking */
.dropdown-menu {
    z-index: 1060 !important;
}

/* Ensure the row with the open dropdown is on top */
tr:focus-within {
    position: relative;
    z-index: 5;
}

/* Specific fix for action buttons in rows below */
.btn-action {
    position: relative;
    z-index: 1;
}

.table-modern tbody tr {
    position: relative; /* Create stacking context for each row */
}

.dropdown.show {
    z-index: 1000 !important;
}

/* Empty State */
.empty-state-row { padding: 80px !important; }
.empty-state { text-align: center; padding: 20px; }
.empty-icon { font-size: 50px; color: #cbd5e1; margin-bottom: 20px; }
.empty-state h4 { color: #64748b; }
</style>
@endsection
