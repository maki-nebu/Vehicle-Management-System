@extends('layouts.super')

@section('title', __('message.admin_details'))

@section('breadcrumb')
    <a href="{{ route('super_admin.admins.index') }}" class="bc-home">{{ __('message.manage_admins') }}</a>
    <i class="fas fa-chevron-right bc-sep"></i>
    <span class="bc-active">{{ __('message.details') }}</span>
@endsection

@section('css')
<style>
    .gov-detail-card {
        overflow: visible !important;
    }

    .btn-gov-export {
        background: linear-gradient(135deg, #facc15 0%, #eab308 100%) !important;
        color: #0f172a !important;
        padding: 9px 18px !important;
        font-size: 12px !important;
        font-weight: 800 !important;
        border-radius: 8px !important;
        box-shadow: 0 4px 12px rgba(250, 204, 21, 0.28) !important;
    }

    .btn-gov-back {
        background: rgba(255, 255, 255, 0.1) !important;
        color: #f8fafc !important;
        border: 1px solid rgba(255, 255, 255, 0.22) !important;
        padding: 9px 18px !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        border-radius: 8px !important;
    }

    .btn-gov-back:hover {
        background: rgba(255, 255, 255, 0.2) !important;
        color: #ffffff !important;
    }

    body.light-mode .btn-gov-back {
        background: #f1f5f9 !important;
        color: #334155 !important;
        border-color: #cbd5e1 !important;
    }

    .gov-dropdown-menu {
        min-width: 200px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.14);
        padding: 6px 0;
        z-index: 1050;
    }

    .gov-dropdown-menu .dropdown-item {
        padding: 9px 16px;
        font-size: 13px;
        font-weight: 500;
        color: #1e293b;
        display: flex;
        align-items: center;
    }

    .gov-dropdown-menu .dropdown-item:hover {
        background: #f1f5f9;
    }

    /* Official Government Dossier Sheet */
    .gov-dossier-sheet {
        border: 1px solid #cbd5e1;
        border-top: 4px solid #0f172a;
        border-radius: 10px;
        background: #ffffff;
        overflow: hidden;
    }

    .gov-letterhead {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        padding: 24px 28px;
        background: #f8fafc;
        border-bottom: 2px solid #e2e8f0;
    }

    .gov-identity-box {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .gov-official-photo {
        width: 84px;
        height: 84px;
        border-radius: 10px;
        border: 2px solid #cbd5e1;
        padding: 3px;
        background: #ffffff;
        overflow: hidden;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .gov-official-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 6px;
    }

    .gov-photo-fallback {
        width: 100%;
        height: 100%;
        border-radius: 6px;
        background: #0f172a;
        color: #facc15;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        font-weight: 800;
    }

    .gov-doc-kicker {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: #64748b;
        margin-bottom: 4px;
    }

    .gov-doc-name {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 6px 0;
    }

    .gov-doc-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        font-size: 12.5px;
        color: #475569;
        font-weight: 600;
    }

    .gov-ref-tag {
        background: #0f172a;
        color: #facc15;
        padding: 3px 10px;
        border-radius: 4px;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 0.5px;
    }

    body.light-mode .gov-ref-tag {
        background: #e0e7ff;
        color: #3730a3;
    }

    .gov-section-block {
        padding: 24px 28px;
        border-bottom: 1px solid #e2e8f0;
    }

    .gov-section-block:last-child {
        border-bottom: none;
    }

    .gov-section-heading {
        font-size: 12.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #0f172a;
        padding-bottom: 10px;
        margin-bottom: 18px;
        border-bottom: 2px solid #facc15;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    /* Structured Government Data Grid */
    .gov-record-table {
        width: 100%;
        border-collapse: collapse !important;
        border-spacing: 0 !important;
        border: 1px solid #cbd5e1;
        margin: 0;
    }

    .gov-record-table th,
    .gov-record-table td {
        padding: 13px 16px !important;
        border: 1px solid #e2e8f0 !important;
        vertical-align: middle !important;
        font-size: 13.5px !important;
    }

    .gov-record-table th {
        width: 20%;
        background: #f8fafc !important;
        color: #475569 !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        font-size: 11px !important;
        letter-spacing: 0.6px !important;
    }

    .gov-record-table td {
        width: 30%;
        background: #ffffff !important;
        color: #0f172a !important;
        font-weight: 600;
    }

    .company-badge {
        display: inline-block;
        padding: 4px 12px;
        background: #fef3c7;
        color: #92400e;
        border-radius: 4px;
        border: 1px solid #fde68a;
        font-size: 12.5px;
        font-weight: 700;
    }

    /* Bureau Links Grid */
    .gov-links-row {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
    }

    .gov-nav-tile {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 16px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #f8fafc;
        color: #0f172a;
        font-weight: 700;
        font-size: 13px;
        text-decoration: none !important;
        transition: all 0.2s ease;
    }

    .gov-nav-tile:hover {
        background: #ffffff;
        border-color: #0f172a;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
    }

    @media (max-width: 991px) {
        .gov-record-table th,
        .gov-record-table td {
            display: block;
            width: 100% !important;
        }
        .gov-links-row {
            grid-template-columns: 1fr;
        }
    }

    /* Action Bar */
    .gov-actions-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 22px;
    }

    .btn-gov-action {
        padding: 10px 20px !important;
        font-size: 12.5px !important;
        font-weight: 700 !important;
        border-radius: 8px !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 8px !important;
    }

    .btn-gov-delete {
        background: #fef2f2 !important;
        color: #dc2626 !important;
        border: 1.5px solid #fecaca !important;
    }

    .btn-gov-delete:hover {
        background: #ef4444 !important;
        color: #ffffff !important;
    }

    .btn-gov-outline {
        background: #ffffff !important;
        color: #1e293b !important;
        border: 1.5px solid #cbd5e1 !important;
    }

    .btn-gov-outline:hover {
        background: #f1f5f9 !important;
    }

    .btn-gov-primary {
        background: #0f172a !important;
        color: #facc15 !important;
        border: 1.5px solid #0f172a !important;
    }

    .btn-gov-primary:hover {
        background: #1e293b !important;
    }
</style>
@endsection

@section('content')
@php
    $adminPhoto = $admin->profile_photo ?: $admin->image;
    $adminPhotoUrl = null;
    if ($adminPhoto) {
        if (Str::startsWith($adminPhoto, ['http://', 'https://'])) {
            $adminPhotoUrl = $adminPhoto;
        } elseif (Str::startsWith($adminPhoto, ['img/', 'assets/', 'uploads/', 'storage/'])) {
            $adminPhotoUrl = asset($adminPhoto);
        } else {
            $adminPhotoUrl = asset('storage/' . $adminPhoto);
        }
    }
@endphp

<div class="container-fluid" style="padding-top: 10px;">
    <div class="row clearfix">
        <div class="col-lg-12">
            <div class="card gov-detail-card">
                <div class="header">
                    <h2>
                        <div class="header-icon"><i class="fas fa-user-shield"></i></div>
                        <div>
                            <strong>{{ __('message.admin_details') }}</strong>
                            <small>Official Bureau Administrator Personnel Record</small>
                        </div>
                    </h2>
                    <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                        <div class="dropdown">
                            <button class="btn btn-gov-export dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-download"></i> {{ strtoupper(__('message.export')) }}
                            </button>
                            <div class="dropdown-menu dropdown-menu-right gov-dropdown-menu">
                                <a class="dropdown-item" href="{{ route('super_admin.admins.export', ['admin' => $admin->id, 'type' => 'pdf']) }}">
                                    <i class="fas fa-file-pdf mr-2 text-danger"></i> Download PDF
                                </a>
                                <a class="dropdown-item" href="{{ route('super_admin.admins.export', ['admin' => $admin->id, 'type' => 'doc']) }}">
                                    <i class="fas fa-file-word mr-2 text-primary"></i> Download Word
                                </a>
                                <div class="dropdown-divider my-1"></div>
                                <a class="dropdown-item" href="{{ route('super_admin.admins.export', ['admin' => $admin->id, 'type' => 'html']) }}" target="_blank">
                                    <i class="fas fa-code mr-2 text-info"></i> HTML View
                                </a>
                                <a class="dropdown-item" href="{{ route('super_admin.admins.export', ['admin' => $admin->id, 'type' => 'print']) }}" target="_blank">
                                    <i class="fas fa-print mr-2 text-success"></i> Print View
                                </a>
                            </div>
                        </div>
                        <a href="{{ route('super_admin.admins.index') }}" class="btn btn-gov-back">
                            <i class="fas fa-arrow-left"></i> {{ __('message.back') }}
                        </a>
                    </div>
                </div>

                <div class="body">
                    <div class="gov-dossier-sheet">
                        <!-- Official Record Letterhead -->
                        <div class="gov-letterhead">
                            <div class="gov-identity-box">
                                <div class="gov-official-photo">
                                    @if($adminPhotoUrl)
                                        <img src="{{ $adminPhotoUrl }}" alt="{{ $admin->name }}">
                                    @else
                                        <div class="gov-photo-fallback">
                                            {{ strtoupper(substr($admin->name, 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <div class="gov-doc-kicker">Vehicle Management System &bull; Personnel Registry</div>
                                    <h3 class="gov-doc-name">{{ $admin->name }}</h3>
                                    <div class="gov-doc-meta">
                                        <span class="gov-ref-tag">REF: ADM-{{ str_pad($admin->id, 4, '0', STR_PAD_LEFT) }}</span>
                                        <span><i class="fas fa-building mr-1 text-muted"></i> {{ $admin->company_name ?? 'Unassigned Bureau' }}</span>
                                        <span><i class="far fa-calendar-alt mr-1 text-muted"></i> Registered {{ $admin->created_at->format('d M Y') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-md-right">
                                <span class="status-pill-admin spa-approved">
                                    <i class="fas fa-check-circle"></i> Active Administrator
                                </span>
                            </div>
                        </div>

                        <!-- Section 1: Account & Contact Information -->
                        <div class="gov-section-block">
                            <div class="gov-section-heading">
                                <span><i class="fas fa-id-card mr-2"></i> I. Account &amp; Contact Information</span>
                                <span class="text-muted small font-weight-normal">Verified Registry Record</span>
                            </div>

                            <table class="gov-record-table">
                                <tbody>
                                    <tr>
                                        <th>{{ __('message.name') }}</th>
                                        <td>{{ $admin->name }}</td>
                                        <th>{{ __('message.email') }}</th>
                                        <td><a href="mailto:{{ $admin->email }}" class="text-dark text-decoration-none">{{ $admin->email }}</a></td>
                                    </tr>
                                    <tr>
                                        <th>Phone Number</th>
                                        <td>{{ $admin->phone_number ?? 'Not Provided' }}</td>
                                        <th>{{ __('message.company') }}</th>
                                        <td>
                                            @if($admin->company_name)
                                                <span class="company-badge">{{ $admin->company_name }}</span>
                                            @else
                                                <span class="text-muted">Unassigned</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Role</th>
                                        <td>Bureau Administrator</td>
                                        <th>Account Status</th>
                                        <td><span class="status-pill-admin spa-approved">Active</span></td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('message.created_date') }}</th>
                                        <td>{{ $admin->created_at->format('d M Y, h:i A') }}</td>
                                        <th>{{ __('message.updated_at') }}</th>
                                        <td>{{ $admin->updated_at->format('d M Y, h:i A') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Section 2: Bureau Administrative Actions -->
                        <div class="gov-section-block">
                            <div class="gov-section-heading">
                                <span><i class="fas fa-sitemap mr-2"></i> II. Bureau Oversight &amp; Records</span>
                            </div>

                            <div class="gov-links-row">
                                @if($admin->company_name)
                                    <a href="{{ route('super_admin.information.show', $admin->company_name) }}" class="gov-nav-tile">
                                        <span><i class="fas fa-chart-pie text-primary mr-2"></i> Bureau Overview</span>
                                        <i class="fas fa-arrow-right text-muted small"></i>
                                    </a>
                                    <a href="{{ route('super_admin.reports.show', $admin->company_name) }}" class="gov-nav-tile">
                                        <span><i class="fas fa-file-alt text-warning mr-2"></i> Bureau Reports</span>
                                        <i class="fas fa-arrow-right text-muted small"></i>
                                    </a>
                                @endif
                                <a href="{{ route('super_admin.admins.edit', $admin->id) }}" class="gov-nav-tile">
                                    <span><i class="fas fa-user-edit text-success mr-2"></i> Edit Administrator</span>
                                    <i class="fas fa-arrow-right text-muted small"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Official Bottom Action Bar -->
                    <div class="gov-actions-bar">
                        <div>
                            <form action="{{ route('super_admin.admins.destroy', $admin->id) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('{{ __('message.delete_admin_confirm') }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-gov-delete btn-gov-action">
                                    <i class="fas fa-trash-alt"></i> {{ __('message.delete') }}
                                </button>
                            </form>
                        </div>

                        <div class="d-flex flex-wrap align-items-center" style="gap: 10px;">
                            <a href="{{ route('super_admin.admins.export', ['admin' => $admin->id, 'type' => 'pdf']) }}" class="btn btn-gov-outline btn-gov-action">
                                <i class="fas fa-file-pdf text-danger"></i> Download PDF
                            </a>
                            <a href="{{ route('super_admin.admins.edit', $admin->id) }}" class="btn btn-gov-primary btn-gov-action">
                                <i class="fas fa-edit"></i> {{ __('message.edit_admin') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
