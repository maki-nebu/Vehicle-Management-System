@extends('layouts.super')

@section('title', 'System Report Details')

@section('breadcrumb')
    <a href="{{ route('super_admin.reports.index') }}" class="bc-home">{{ __('Reports') }}</a>
    <i class="fas fa-chevron-right bc-sep"></i>
    <span class="bc-active">#{{ $report->reference_no }}</span>
@endsection

@section('css')
<style>
    .paper-sheet {
        background: #ffffff;
        padding: 40px 44px;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        color: #0f172a !important;
        box-shadow: 0 8px 30px rgba(15, 23, 42, 0.06);
    }

    .paper-sheet .table-bordered td,
    .paper-sheet .table-bordered th {
        border: 1px solid #cbd5e1 !important;
        color: #0f172a !important;
        background: #ffffff !important;
        padding: 10px 12px !important;
    }

    .paper-sheet .table-bordered thead th {
        background: #1e293b !important;
        color: #facc15 !important;
        font-size: 11.5px;
        text-transform: uppercase;
        letter-spacing: 0.6px;
    }

    .paper-sheet .no-border td {
        border: none !important;
        color: #0f172a !important;
        background: transparent !important;
    }

    .official-stamp-box {
        border: 2px dashed #94a3b8;
        border-radius: 50%;
        width: 110px;
        height: 110px;
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #64748b;
        font-size: 10.5px;
        font-weight: 700;
        text-align: center;
        padding: 8px;
    }

    @media print {
        body * { visibility: hidden; }
        #print-area, #print-area * { visibility: visible; }
        #print-area { position: absolute; left: 0; top: 0; width: 100%; margin: 0; padding: 10mm; box-shadow: none !important; border: none !important; }
        .no-print { display: none !important; }
    }
</style>
@endsection

@section('content')
@php
    $stats = is_string($report->stats) ? json_decode($report->stats, true) : ($report->stats ?? []);
    $filters = is_string($report->filters) ? json_decode($report->filters, true) : ($report->filters ?? []);
    $activeFormat = $presentationFormat ?? ($filters['presentation_format'] ?? 'table');
    $activeLang = $reportLanguage ?? ($filters['report_language'] ?? 'en');
    $activeCal = $calendarMode ?? ($filters['calendar_mode'] ?? 'gc');
    $start = $filters['date_from'] ?? null;
    $end = $filters['date_to'] ?? null;
@endphp

<div class="container-fluid" style="padding-top: 10px;">
    <div class="d-flex justify-content-between align-items-center mb-3 no-print flex-wrap" style="gap: 10px;">
        <a href="{{ route('super_admin.reports.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left mr-1"></i> Back to Reports
        </a>
        <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
            <div class="dropdown">
                <button class="btn btn-dark btn-sm font-weight-bold dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-sliders-h mr-1"></i> Report Format: {{ $activeFormat === 'letter' ? 'Description' : 'Table' }}
                </button>
                <div class="dropdown-menu dropdown-menu-right shadow border-0" style="min-width: 190px; border-radius: 12px;">
                    <a class="dropdown-item {{ $activeFormat === 'table' ? 'active font-weight-bold' : '' }}" href="{{ route('super_admin.reports.show_saved', ['id' => $report->id, 'format' => 'table', 'lang' => $activeLang, 'cal' => $activeCal]) }}">
                        <i class="fas fa-table mr-2 text-primary"></i> Table
                    </a>
                    <a class="dropdown-item {{ $activeFormat === 'letter' ? 'active font-weight-bold' : '' }}" href="{{ route('super_admin.reports.show_saved', ['id' => $report->id, 'format' => 'letter', 'lang' => $activeLang, 'cal' => $activeCal]) }}">
                        <i class="fas fa-align-left mr-2 text-info"></i> Description
                    </a>
                </div>
            </div>

            <div class="dropdown">
                <button class="btn btn-warning btn-sm font-weight-bold dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-download mr-1"></i> {{ __('message.export') }}
                </button>
                <div class="dropdown-menu dropdown-menu-right shadow border-0" style="min-width: 170px; border-radius: 12px;">
                    <a class="dropdown-item" href="{{ route('super_admin.reports.download_saved', ['id' => $report->id, 'format' => $activeFormat, 'lang' => $activeLang, 'cal' => $activeCal, 'type' => 'pdf']) }}">
                        <i class="fas fa-file-pdf text-danger mr-2"></i> PDF
                    </a>
                    <a class="dropdown-item" href="{{ route('super_admin.reports.download_saved', ['id' => $report->id, 'format' => $activeFormat, 'lang' => $activeLang, 'cal' => $activeCal, 'type' => 'csv']) }}">
                        <i class="fas fa-file-csv text-info mr-2"></i> CSV
                    </a>
                    <a class="dropdown-item" href="{{ route('super_admin.reports.download_saved', ['id' => $report->id, 'format' => $activeFormat, 'lang' => $activeLang, 'cal' => $activeCal, 'type' => 'excel']) }}">
                        <i class="fas fa-file-excel text-success mr-2"></i> Excel
                    </a>
                </div>
            </div>
            <button type="button" onclick="window.print()" class="btn btn-primary btn-sm">
                <i class="fas fa-print mr-1"></i> Print
            </button>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10 col-md-12">
            <div class="paper-sheet" id="print-area">
                @include('super_admin.reports._generated_body', [
                    'presentationFormat' => $activeFormat,
                    'reportLanguage' => $activeLang,
                    'calendarMode' => $activeCal,
                    'periodLabel' => $filters['period_label'] ?? null,
                    'reportType' => $report->report_type,
                    'start' => $start,
                    'end' => $end,
                    'startEc' => $startEc ?? null,
                    'endEc' => $endEc ?? null,
                    'generatedDateGc' => $generatedDateGc ?? $report->created_at->format('F d, Y'),
                    'generatedDateEc' => $generatedDateEc ?? \App\Helpers\EthiopianDateHelper::toEthiopian($report->created_at ?? now(), false),
                    'reference_no' => $report->reference_no,
                    'companyFilter' => $filters['company_name'] ?? null,
                    'stats' => $stats,
                    'bureauBreakdown' => $filters['bureau_breakdown'] ?? [],
                    'accidentRecords' => $filters['accident_records'] ?? [],
                    'serviceRecords' => $filters['service_records'] ?? [],
                    'adminRemarks' => $report->admin_remarks,
                    'showSavedRemarks' => true,
                    'generatedDate' => $report->created_at->format('F d, Y'),
                ])

                <div class="mt-4 pt-3 border-top">
                    <div class="row align-items-center" style="font-size: 13.5px;">
                        <div class="col-md-4 mb-2">
                            <p class="mb-2"><strong>Prepared by / አዘጋጅ፡</strong> {{ \App\Models\SuperAdmin::find($report->created_by)->name ?? '____________________' }}</p>
                            <p class="mb-0"><strong>Reviewed by / ገምጋሚ፡</strong> ____________________</p>
                        </div>
                        <div class="col-md-4 mb-2">
                            <p class="mb-2"><strong>Approved by / አጽዳቂ፡</strong> ____________________</p>
                            <p class="mb-0"><strong>Date / ቀን፡</strong> {{ $activeCal === 'ec' ? (($generatedDateEc ?? \App\Helpers\EthiopianDateHelper::toEthiopian($report->created_at ?? now(), false)) . ' (EC)') : ($generatedDateGc ?? $report->created_at->format('F d, Y')) }}</p>
                        </div>
                        <div class="col-md-4 text-center mb-2">
                            @if(!empty($stampUrl))
                                <img src="{{ $stampUrl }}" alt="Official Stamp" style="max-height: 88px; max-width: 140px; object-fit: contain;">
                                <div class="small text-muted mt-1">Official Stamp / የተቋሙ ማኅተም</div>
                            @else
                                <div class="official-stamp-box">
                                    <i class="fas fa-stamp mb-1"></i>
                                    Official Stamp
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4 no-print" style="font-size: 11px; color: #64748b;">
                    <p class="mb-1">This report is securely recorded in the VMS vault.</p>
                    <p class="mb-0">Document ID: {{ md5($report->id . $report->created_at) }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
