@extends('layouts.super')

@section('title', __('message.request_details'))

@section('breadcrumb')
    <a href="{{ route('super_admin.requests.index') }}" class="bc-home">{{ __('message.company_requests') }}</a>
    <i class="fas fa-chevron-right bc-sep"></i>
    <span class="bc-active">{{ __('message.request_details') }}</span>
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

    .gov-bureau-emblem {
        width: 78px;
        height: 78px;
        border-radius: 10px;
        background: #0f172a;
        color: #facc15;
        border: 2px solid #facc15;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        font-weight: 800;
        flex-shrink: 0;
    }

    body.light-mode .gov-bureau-emblem {
        background: #eef2ff;
        color: #3730a3;
        border-color: #6366f1;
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

    .gov-audit-table {
        width: 100%;
        border-collapse: collapse !important;
        border-spacing: 0 !important;
        border: 1px solid #cbd5e1;
        margin: 0;
    }

    .gov-audit-table th,
    .gov-audit-table td {
        padding: 11px 14px !important;
        border: 1px solid #e2e8f0 !important;
        vertical-align: middle !important;
        font-size: 13px !important;
    }

    .gov-audit-table thead th {
        background: #f8fafc !important;
        color: #475569 !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        font-size: 11px !important;
        letter-spacing: 0.6px !important;
    }

    .gov-audit-table tbody td {
        background: #ffffff !important;
        color: #0f172a !important;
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

    /* Official Workflow & Document Panels */
    .gov-subpanel {
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #f8fafc;
        padding: 18px 20px;
        height: 100%;
    }

    .gov-subpanel-title {
        font-size: 11.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.7px;
        color: #475569;
        margin-bottom: 14px;
    }

    .gov-stepper-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .gov-step-row {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
    }

    .gov-step-row.is-done {
        border-color: #bbf7d0;
        color: #166534;
    }

    .gov-step-row.is-active {
        border-color: #c7d2fe;
        color: #3730a3;
    }

    .gov-step-row.is-rejected {
        border-color: #fecaca;
        color: #991b1b;
    }

    .gov-doc-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 16px;
    }

    .gov-doc-thumb {
        width: 60px;
        height: 60px;
        border-radius: 8px;
        object-fit: cover;
        border: 1px solid #cbd5e1;
        cursor: pointer;
    }

    .gov-doc-pdf-icon {
        width: 56px;
        height: 56px;
        border-radius: 8px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #dc2626;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        flex-shrink: 0;
    }

    @media (max-width: 991px) {
        .gov-record-table th,
        .gov-record-table td {
            display: block;
            width: 100% !important;
        }
    }

    /* Official Bottom Action Bar */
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

    .btn-gov-approve {
        background: #059669 !important;
        color: #ffffff !important;
        border: 1.5px solid #059669 !important;
    }

    .btn-gov-approve:hover {
        background: #047857 !important;
    }

    .btn-gov-primary {
        background: #0f172a !important;
        color: #facc15 !important;
        border: 1.5px solid #0f172a !important;
    }

    .btn-gov-primary:hover {
        background: #1e293b !important;
    }

    .btn-gov-outline {
        background: #ffffff !important;
        color: #1e293b !important;
        border: 1.5px solid #cbd5e1 !important;
    }

    .btn-gov-outline:hover {
        background: #f1f5f9 !important;
    }

    textarea.form-control {
        height: auto !important;
        padding: 12px 16px !important;
    }

    /* Image Lightbox Modal */
    .image-modal {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.9);
    }

    .image-modal-content {
        margin: auto;
        display: block;
        max-width: 90%;
        max-height: 90%;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        border-radius: 8px;
    }

    .image-modal-close {
        position: absolute;
        top: 15px;
        right: 35px;
        color: #f1f1f1;
        font-size: 40px;
        font-weight: bold;
        cursor: pointer;
    }

    .image-modal-close:hover {
        color: #facc15;
    }
</style>
@endsection

@section('content')
@php
    $docFile = $request->auth_document ?: $request->auth_photo;
    $docExt = $docFile ? strtolower(pathinfo($docFile, PATHINFO_EXTENSION)) : null;
    $docDiskPath = $docFile ? public_path('uploads/auth_photos/' . $docFile) : null;
    $docExists = $docDiskPath && file_exists($docDiskPath);
    $docSizeKb = $docExists ? number_format(filesize($docDiskPath) / 1024, 1) . ' KB' : null;
@endphp

<div class="container-fluid" style="padding-top: 10px;">
    <div class="row clearfix">
        <div class="col-lg-12">
            <div class="card gov-detail-card">
                <div class="header">
                    <h2>
                        <div class="header-icon"><i class="fas fa-file-signature"></i></div>
                        <div>
                            <strong>{{ __('message.request_details') }}</strong>
                            <small>Official Bureau Registration Application Record</small>
                        </div>
                    </h2>
                    <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                        <div class="dropdown">
                            <button class="btn btn-gov-export dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-download"></i> {{ strtoupper(__('message.export')) }}
                            </button>
                            <div class="dropdown-menu dropdown-menu-right gov-dropdown-menu">
                                <a class="dropdown-item" href="{{ route('super_admin.requests.export', ['id' => $request->id, 'type' => 'pdf']) }}">
                                    <i class="fas fa-file-pdf mr-2 text-danger"></i> Download PDF
                                </a>
                                <a class="dropdown-item" href="{{ route('super_admin.requests.export', ['id' => $request->id, 'type' => 'doc']) }}">
                                    <i class="fas fa-file-word mr-2 text-primary"></i> Download Word
                                </a>
                                <div class="dropdown-divider my-1"></div>
                                <a class="dropdown-item" href="{{ route('super_admin.requests.export', ['id' => $request->id, 'type' => 'html']) }}" target="_blank">
                                    <i class="fas fa-code mr-2 text-info"></i> HTML View
                                </a>
                                <a class="dropdown-item" href="{{ route('super_admin.requests.export', ['id' => $request->id, 'type' => 'print']) }}" target="_blank">
                                    <i class="fas fa-print mr-2 text-success"></i> Print View
                                </a>
                            </div>
                        </div>
                        <a href="{{ route('super_admin.requests.index') }}" class="btn btn-gov-back">
                            <i class="fas fa-arrow-left"></i> {{ __('message.back') }}
                        </a>
                    </div>
                </div>

                <div class="body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <div class="gov-dossier-sheet">
                        <!-- Official Record Letterhead -->
                        <div class="gov-letterhead">
                            <div class="gov-identity-box">
                                <div class="gov-bureau-emblem" style="{{ !empty($companyLogo) ? 'background: #ffffff; border-color: #cbd5e1; overflow: hidden;' : '' }}">
                                    @if(!empty($companyLogo))
                                        <img src="{{ $companyLogo }}" alt="{{ $request->company_name }}" style="width: 100%; height: 100%; object-fit: contain; padding: 6px;">
                                    @else
                                        {{ strtoupper(substr($request->company_name, 0, 1)) }}
                                    @endif
                                </div>
                                <div>
                                    <div class="gov-doc-kicker">Vehicle Management System &bull; Bureau Registration Registry</div>
                                    <h3 class="gov-doc-name">{{ $request->company_name }}</h3>
                                    <div class="gov-doc-meta">
                                        <span class="gov-ref-tag">REF: REQ-{{ str_pad($request->id, 4, '0', STR_PAD_LEFT) }}</span>
                                        <span><i class="fas fa-user-tie mr-1 text-muted"></i> {{ $request->admin_name }}</span>
                                        <span><i class="far fa-calendar-alt mr-1 text-muted"></i> Submitted {{ $request->created_at->format('d M Y') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-md-right">
                                @if($request->status === 'Approved')
                                    <span class="status-pill-admin spa-approved"><i class="fas fa-check-circle"></i> Approved</span>
                                @elseif($request->status === 'Rejected')
                                    <span class="status-pill-admin spa-danger"><i class="fas fa-times-circle"></i> Rejected</span>
                                @elseif($request->status === 'Completed')
                                    <span class="status-pill-admin spa-info"><i class="fas fa-check-double"></i> Completed</span>
                                @else
                                    <span class="status-pill-admin spa-pending"><i class="fas fa-clock"></i> Pending</span>
                                @endif
                            </div>
                        </div>

                        <!-- Section 1: Bureau Information -->
                        <div class="gov-section-block">
                            <div class="gov-section-heading">
                                <span><i class="fas fa-building mr-2"></i> I. {{ __('message.company_information') }}</span>
                                <span class="text-muted small font-weight-normal">Submitted Application Data</span>
                            </div>

                            <table class="gov-record-table">
                                <tbody>
                                    <tr>
                                        <th>{{ __('message.company_name') }}</th>
                                        <td><span class="company-badge">{{ $request->company_name }}</span></td>
                                        <th>{{ __('message.admin_name') }}</th>
                                        <td>{{ $request->admin_name }}</td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('message.email') }}</th>
                                        <td><a href="mailto:{{ $request->company_email }}" class="text-dark text-decoration-none">{{ $request->company_email }}</a></td>
                                        <th>{{ __('message.status') }}</th>
                                        <td>
                                            @if($request->status === 'Approved')
                                                <span class="status-pill-admin spa-approved">Approved</span>
                                            @elseif($request->status === 'Rejected')
                                                <span class="status-pill-admin spa-danger">Rejected</span>
                                            @elseif($request->status === 'Completed')
                                                <span class="status-pill-admin spa-info">Completed</span>
                                            @else
                                                <span class="status-pill-admin spa-pending">Pending</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('message.created_date') }}</th>
                                        <td>{{ $request->created_at->format('d M Y, h:i A') }}</td>
                                        <th>{{ __('message.updated_at') }}</th>
                                        <td>{{ $request->updated_at->format('d M Y, h:i A') }}</td>
                                    </tr>
                                    @if($request->status === 'Rejected' && $request->rejection_reason)
                                        <tr>
                                            <th>{{ __('message.rejection_reason') }}</th>
                                            <td colspan="3" class="text-danger">{{ $request->rejection_reason }}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>

                        <!-- Section 2: Processing Status & Authorization Document -->
                        <div class="gov-section-block">
                            <div class="gov-section-heading">
                                <span><i class="fas fa-clipboard-check mr-2"></i> II. Verification &amp; Authorization Document</span>
                            </div>

                            <div class="row">
                                <div class="col-lg-6 mb-3 mb-lg-0">
                                    <div class="gov-subpanel">
                                        <div class="gov-subpanel-title">Application Processing Stages</div>
                                        <ul class="gov-stepper-list">
                                            <li class="gov-step-row is-done">
                                                <i class="fas fa-check-circle text-success"></i>
                                                <span>1. Bureau Registration Submitted</span>
                                            </li>

                                            @if($request->status === 'Rejected')
                                                <li class="gov-step-row is-rejected">
                                                    <i class="fas fa-times-circle text-danger"></i>
                                                    <span>2. Application Rejected</span>
                                                </li>
                                                <li class="gov-step-row">
                                                    <i class="fas fa-minus-circle"></i>
                                                    <span>3. Account Provisioning Cancelled</span>
                                                </li>
                                            @elseif($request->status === 'Approved')
                                                <li class="gov-step-row is-done">
                                                    <i class="fas fa-check-circle text-success"></i>
                                                    <span>2. Approved by Super Admin</span>
                                                </li>
                                                <li class="gov-step-row is-active">
                                                    <i class="fas fa-hourglass-half text-primary"></i>
                                                    <span>3. Pending Bureau Account Setup</span>
                                                </li>
                                            @elseif($request->status === 'Completed')
                                                <li class="gov-step-row is-done">
                                                    <i class="fas fa-check-circle text-success"></i>
                                                    <span>2. Approved by Super Admin</span>
                                                </li>
                                                <li class="gov-step-row is-done">
                                                    <i class="fas fa-check-double text-success"></i>
                                                    <span>3. Bureau Admin Account Created &amp; Notified</span>
                                                </li>
                                            @else
                                                <li class="gov-step-row is-active">
                                                    <i class="fas fa-hourglass-half text-primary"></i>
                                                    <span>2. Awaiting Super Admin Review</span>
                                                </li>
                                                <li class="gov-step-row">
                                                    <i class="far fa-circle"></i>
                                                    <span>3. Account Provisioning</span>
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="gov-subpanel d-flex flex-column justify-content-between">
                                        <div>
                                            <div class="gov-subpanel-title">Official Authorization Document</div>
                                            @if($docFile)
                                                <div class="gov-doc-box">
                                                    <div class="d-flex align-items-center" style="gap: 14px; min-width: 0;">
                                                        @if($docExt === 'pdf')
                                                            <div class="gov-doc-pdf-icon">
                                                                <i class="fas fa-file-pdf"></i>
                                                            </div>
                                                        @else
                                                            <img src="{{ route('request.view_doc', $docFile) }}" alt="Authorization Document" class="gov-doc-thumb" onclick="openImageModal(this.src)">
                                                        @endif
                                                        <div style="min-width: 0;">
                                                            <div class="font-weight-bold text-dark text-truncate" style="max-width: 220px;" title="{{ $docFile }}">{{ $docFile }}</div>
                                                            <div class="small text-muted">
                                                                {{ strtoupper($docExt ?? 'FILE') }} Document @if($docSizeKb) &bull; {{ $docSizeKb }} @endif
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="d-flex align-items-center" style="gap: 8px;">
                                                        @if($docExt === 'pdf')
                                                            <a href="{{ route('request.view_doc', $docFile) }}" target="_blank" class="btn btn-primary btn-gov-action" style="padding: 8px 14px !important;">
                                                                <i class="fas fa-eye"></i> View
                                                            </a>
                                                        @else
                                                            <button type="button" class="btn btn-primary btn-gov-action" style="padding: 8px 14px !important;" onclick="openImageModal('{{ route('request.view_doc', $docFile) }}')">
                                                                <i class="fas fa-expand"></i> View
                                                            </button>
                                                        @endif
                                                        <a href="{{ route('request.view_doc', $docFile) }}" download="{{ $docFile }}" class="btn btn-gov-outline btn-gov-action" style="padding: 8px 14px !important;">
                                                            <i class="fas fa-download"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            @else
                                                <div class="gov-doc-box text-muted justify-content-center py-4">
                                                    <i class="fas fa-file-alt mr-2"></i> No Authorization Document Attached
                                                </div>
                                            @endif
                                        </div>

                                        <div class="small text-muted mt-3">
                                            <i class="fas fa-shield-alt mr-1"></i> Submitted authorization proof is archived with this registration record.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section 3: Audit & Activity Log -->
                        <div class="gov-section-block">
                            <div class="gov-section-heading">
                                <span><i class="fas fa-history mr-2"></i> III. Audit &amp; Activity Log</span>
                                <span class="text-muted small font-weight-normal">{{ count($logs ?? []) }} {{ Str::plural('Entry', count($logs ?? [])) }}</span>
                            </div>

                            @if(!empty($logs))
                                <table class="gov-audit-table">
                                    <thead>
                                        <tr>
                                            <th style="width: 6%; text-align: center;">#</th>
                                            <th style="width: 44%;">Action</th>
                                            <th style="width: 24%;">Performed By</th>
                                            <th style="width: 26%;">Date &amp; Time</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($logs as $log)
                                        <tr>
                                            <td class="text-center font-weight-bold text-muted">{{ $loop->iteration }}</td>
                                            <td class="font-weight-bold">{{ $log['action'] }}</td>
                                            <td>{{ $log['actor'] }}</td>
                                            <td>
                                                <span class="font-weight-bold">{{ $log['date'] }}</span>
                                                <small class="text-muted ml-1">({{ $log['relative'] }})</small>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <div class="p-3 text-center text-muted border rounded" style="background: #f8fafc;">
                                    <i class="fas fa-clipboard-list mr-1"></i> No activity logs recorded for this request yet.
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Official Bottom Action Bar -->
                    <div class="gov-actions-bar">
                        <div>
                            <form action="{{ route('super_admin.requests.destroy', $request->id) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('{{ __('message.delete_confirm') }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-gov-delete btn-gov-action">
                                    <i class="fas fa-trash-alt"></i> {{ __('message.delete') }}
                                </button>
                            </form>
                        </div>

                        <div class="d-flex flex-wrap align-items-center" style="gap: 10px;">
                            @if($request->status === 'Pending')
                                <button type="button" class="btn btn-gov-delete btn-gov-action" onclick="handleReject({{ $request->id }}, '{{ addslashes($request->company_name) }}')">
                                    <i class="fas fa-times"></i> {{ __('message.reject') }}
                                </button>

                                <form id="approve-form-{{ $request->id }}" action="{{ route('super_admin.requests.approve', $request->id) }}" method="POST" class="d-inline m-0">
                                    @csrf
                                    <button type="submit" class="btn btn-gov-approve btn-gov-action">
                                        <i class="fas fa-check"></i> {{ __('message.approve') }}
                                    </button>
                                </form>
                            @elseif($request->status === 'Approved')
                                <a href="{{ route('super_admin.requests.complete', $request->id) }}" class="btn btn-gov-primary btn-gov-action">
                                    <i class="fas fa-user-plus"></i> {{ __('message.create_bureau_account') }}
                                </a>
                            @elseif($request->status === 'Completed')
                                <a href="{{ route('super_admin.admins.index', ['company' => $request->company_name]) }}" class="btn btn-gov-primary btn-gov-action">
                                    <i class="fas fa-user-shield"></i> View Bureau Admin
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header bg-danger text-white border-0">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-times-circle mr-2"></i>Reject Bureau Request</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="rejectForm" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <p class="text-dark">Are you sure you want to reject this request from <strong id="reject-company-name"></strong>?</p>
                    <div class="form-group mb-0">
                        <label>Rejection Reason <span class="text-danger">*</span></label>
                        <textarea name="rejection_reason" class="form-control" rows="4" required placeholder="Enter reason for rejection..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-simple btn-round" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger btn-round">Confirm Rejection</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Image Modal -->
<div id="imageModal" class="image-modal" onclick="closeImageModal()">
    <span class="image-modal-close">&times;</span>
    <img class="image-modal-content" id="modalImage" alt="Authorization Document">
</div>
@endsection

@section('javascript')
<script>
function openImageModal(imageSrc) {
    document.getElementById('imageModal').style.display = 'block';
    document.getElementById('modalImage').src = imageSrc;
}

function closeImageModal() {
    document.getElementById('imageModal').style.display = 'none';
}

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeImageModal();
    }
});

function handleReject(requestId, companyName) {
    var form = document.getElementById('rejectForm');
    var url = "{{ route('super_admin.requests.reject', ':id') }}";
    url = url.replace(':id', requestId);
    form.action = url;

    document.getElementById('reject-company-name').textContent = companyName;
    $('#rejectModal').modal('show');
}
</script>
@endsection
