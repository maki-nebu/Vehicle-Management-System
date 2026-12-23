@extends('layouts.super')

@section('title', 'Report Detail - ' . $report->reference_no)

@section('breadcrumb')
    <a href="{{ route('super_admin.reports.index') }}" class="bc-home">Reports</a>
    <i class="fas fa-chevron-right bc-sep"></i>
    <a href="{{ route('super_admin.reports.show', $report->company_name) }}" class="bc-home">{{ $report->company_name }}</a>
    <i class="fas fa-chevron-right bc-sep"></i>
    <span class="bc-active">{{ $report->reference_no }}</span>
@endsection

@push('css')
<style>
    .report-detail-toolbar {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 14px 20px;
        margin-bottom: 20px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }

    .report-detail-card {
        overflow: hidden !important;
    }

    .report-ref-badge {
        background: rgba(250, 204, 21, 0.16);
        color: #facc15;
        border: 1px solid rgba(250, 204, 21, 0.45);
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.4px;
    }

    .detail-section-title {
        font-size: 11.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #475569;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .detail-meta-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
        height: 100%;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .detail-meta-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
    }

    .detail-meta-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #64748b;
        margin-bottom: 6px;
        display: block;
    }

    .detail-meta-value {
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
        word-break: break-word;
    }

    .detail-text-panel {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-left: 4px solid #6366f1;
        border-radius: 12px;
        padding: 16px 18px;
        color: #334155;
        font-size: 14px;
        line-height: 1.65;
    }

    .detail-remarks-panel {
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-left: 4px solid #f59e0b;
        border-radius: 12px;
        padding: 16px 18px;
        color: #451a03;
        font-size: 14px;
        line-height: 1.6;
    }

    .attachment-box-clean {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.03);
    }

    .attachment-icon-box {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: #fee2e2;
        color: #dc2626;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
    }

    .stats-sidebar-panel {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        height: 100%;
    }

    .stat-kpi-item {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-left: 4px solid #3b82f6;
        border-radius: 12px;
        padding: 13px 16px;
        margin-bottom: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .stat-kpi-item:last-child {
        margin-bottom: 0;
    }

    .stat-kpi-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.06);
    }

    .stat-kpi-label {
        font-size: 12.5px;
        font-weight: 700;
        color: #475569;
    }

    .stat-kpi-value {
        font-size: 18px;
        font-weight: 800;
        color: #1e40af;
        margin: 0;
    }

    @media (min-width: 992px) {
        .detail-main-col {
            padding-right: 26px;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid" style="padding-top: 10px;">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif

    <div class="report-detail-toolbar d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
        <div>
            <h4 class="mb-1 font-weight-bold text-dark">{{ ucwords(str_replace('_', ' ', $report->report_type)) }} Report</h4>
            <small class="text-muted">Official submitted bureau report overview</small>
        </div>
        <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
            <a href="{{ route('super_admin.reports.show', $report->company_name) }}" class="btn btn-outline-secondary btn-sm" style="border-radius: 10px; font-weight: 600;">
                <i class="fas fa-arrow-left mr-1"></i> {{ __('message.back') }}
            </a>
            <div class="dropdown">
                <button class="btn btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="background-color: #facc15; color: #0f172a; font-weight: 700; border-radius: 10px;">
                    <i class="fas fa-download mr-1"></i> {{ __('message.export') }}
                </button>
                <div class="dropdown-menu dropdown-menu-right shadow border-0" style="min-width: 170px; border-radius: 12px;">
                    <a class="dropdown-item" href="{{ route('super_admin.reports.export', ['id' => $report->id, 'type' => 'pdf']) }}">
                        <i class="fas fa-file-pdf text-danger mr-2"></i> PDF
                    </a>
                    <a class="dropdown-item" href="{{ route('super_admin.reports.export', ['id' => $report->id, 'type' => 'csv']) }}">
                        <i class="fas fa-file-csv text-info mr-2"></i> CSV
                    </a>
                    <a class="dropdown-item" href="{{ route('super_admin.reports.export', ['id' => $report->id, 'type' => 'excel']) }}">
                        <i class="fas fa-file-excel text-success mr-2"></i> Excel
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row clearfix">
        <div class="col-lg-12">
            <div class="card report-detail-card">
                <div class="header">
                    <h2>
                        <div class="header-icon"><i class="fas fa-file-alt"></i></div>
                        <div>
                            <strong>{{ $report->company_name }}</strong>
                            <small><i class="far fa-calendar-alt mr-1"></i> Submitted: {{ $report->created_at->format('M d, Y h:i A') }}</small>
                        </div>
                    </h2>
                    <span class="report-ref-badge">
                        <i class="fas fa-hashtag mr-1"></i> {{ $report->reference_no }}
                    </span>
                </div>

                <div class="body">
                    <div class="row">
                        <!-- Left Column: Metadata, Description, Remarks & Attachment -->
                        <div class="col-lg-8 detail-main-col mb-4 mb-lg-0">
                            <div class="detail-section-title">
                                <i class="fas fa-info-circle text-primary"></i> Report Details
                            </div>

                            <div class="row mb-4">
                                <div class="col-sm-6 mb-3">
                                    <div class="detail-meta-card">
                                        <span class="detail-meta-label">Reference No</span>
                                        <p class="detail-meta-value">{{ $report->reference_no }}</p>
                                    </div>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <div class="detail-meta-card">
                                        <span class="detail-meta-label">Report Type</span>
                                        <p class="detail-meta-value">{{ ucwords(str_replace('_', ' ', $report->report_type)) }}</p>
                                    </div>
                                </div>
                                <div class="col-sm-6 mb-3 mb-sm-0">
                                    <div class="detail-meta-card">
                                        <span class="detail-meta-label">Period Covered</span>
                                        <p class="detail-meta-value">
                                            @if(isset($report->filters['start_date']) && isset($report->filters['end_date']))
                                                {{ $report->filters['start_date'] }} <span class="text-muted mx-1">to</span> {{ $report->filters['end_date'] }}
                                            @else
                                                All Time
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="detail-meta-card">
                                        <span class="detail-meta-label">Generated By</span>
                                        <p class="detail-meta-value">{{ $report->created_by ?: 'Bureau Admin' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <div class="detail-section-title">
                                    <i class="fas fa-align-left text-indigo"></i> Description
                                </div>
                                <div class="detail-text-panel">
                                    {{ $report->description ?: 'No description provided.' }}
                                </div>
                            </div>

                            <div class="mb-4">
                                <div class="detail-section-title">
                                    <i class="fas fa-comment-alt text-warning"></i> Admin Remarks
                                </div>
                                <div class="detail-remarks-panel">
                                    <i class="fas fa-quote-left mr-2 opacity-75"></i>
                                    {{ $report->admin_remarks ?: 'No remarks provided.' }}
                                </div>
                            </div>

                            @if($report->file_path)
                                <div>
                                    <div class="detail-section-title">
                                        <i class="fas fa-paperclip text-danger"></i> Official Attachment
                                    </div>
                                    <div class="attachment-box-clean">
                                        <div class="d-flex align-items-center" style="gap: 14px;">
                                            <div class="attachment-icon-box">
                                                <i class="fas fa-file-pdf"></i>
                                            </div>
                                            <div>
                                                <strong class="d-block text-dark">Attached Document</strong>
                                                <small class="text-muted">Official Report File</small>
                                            </div>
                                        </div>
                                        <a href="{{ asset($report->file_path) }}" target="_blank" class="btn btn-dark btn-sm px-3" style="border-radius: 10px; font-weight: 600;">
                                            <i class="fas fa-external-link-alt mr-1"></i> View File
                                        </a>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Right Column: Statistical Overview -->
                        <div class="col-lg-4">
                            <div class="stats-sidebar-panel">
                                <div class="detail-section-title">
                                    <i class="fas fa-chart-bar text-primary"></i> Statistical Overview
                                </div>

                                @php
                                    $statsData = $report->stats;
                                    if (is_string($statsData)) $statsData = json_decode($statsData, true);
                                    $renderedStats = 0;
                                @endphp

                                @if(is_array($statsData) && count($statsData) > 0)
                                    @foreach($statsData as $label => $value)
                                        @php
                                            $cleanLabel = strtolower(trim(str_replace('_', ' ', $label)));
                                            $ignoredTerms = ['completed', 'total requests', 'awaiting review', 'resolved cases'];
                                        @endphp
                                        @if(in_array($cleanLabel, $ignoredTerms) || \Illuminate\Support\Str::contains($cleanLabel, $ignoredTerms))
                                            @continue
                                        @endif
                                        @php $renderedStats++; @endphp
                                        <div class="stat-kpi-item">
                                            <span class="stat-kpi-label">{{ ucwords($cleanLabel) }}</span>
                                            <h5 class="stat-kpi-value">{{ is_numeric($value) ? number_format($value) : $value }}</h5>
                                        </div>
                                    @endforeach
                                    @if($renderedStats === 0)
                                        <div class="text-center text-muted py-4 bg-white rounded border">
                                            <i class="fas fa-chart-pie d-block mb-2 opacity-50"></i>
                                            No displayable statistics
                                        </div>
                                    @endif
                                @else
                                    <div class="text-center text-muted py-4 bg-white rounded border">
                                        <i class="fas fa-chart-pie d-block mb-2 opacity-50"></i>
                                        No statistics available
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
