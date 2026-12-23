@extends('layouts.super')

@section('title', 'System Report Preview')

@section('breadcrumb')
    <a href="{{ route('super_admin.reports.index') }}" class="bc-home">{{ __('Reports') }}</a>
    <i class="fas fa-chevron-right bc-sep"></i>
    <span class="bc-active">Report Preview</span>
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

    .paper-sheet .table-bordered tbody tr:hover {
        transform: none !important;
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
    $activeFmt = $presentationFormat ?? 'table';
    $activeLang = $reportLanguage ?? 'en';
    $activeCal = $calendarMode ?? 'gc';
@endphp
<div class="container-fluid" style="padding-top: 10px;">
    <div class="d-flex justify-content-between align-items-center mb-3 no-print flex-wrap" style="gap: 10px;">
        <a href="{{ route('super_admin.reports.create') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left mr-1"></i> Back to Filters
        </a>

        <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
            <div class="dropdown">
                <button class="btn btn-dark btn-sm font-weight-bold dropdown-toggle" type="button" id="previewFormatDropdownBtn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-sliders-h mr-1"></i> Report Format: <span id="activeFormatLabel">{{ $activeFmt === 'letter' ? 'Description' : 'Table' }}</span>
                </button>
                <div class="dropdown-menu dropdown-menu-right shadow border-0" style="min-width: 190px; border-radius: 12px;">
                    <button type="button" class="dropdown-item preview-fmt-item {{ $activeFmt === 'table' ? 'active font-weight-bold' : '' }}" data-fmt="table" onclick="switchPreviewFormat('table')">
                        <i class="fas fa-table mr-2 text-primary"></i> Table
                    </button>
                    <button type="button" class="dropdown-item preview-fmt-item {{ $activeFmt === 'letter' ? 'active font-weight-bold' : '' }}" data-fmt="letter" onclick="switchPreviewFormat('letter')">
                        <i class="fas fa-align-left mr-2 text-info"></i> Description
                    </button>
                </div>
            </div>

            <div class="dropdown">
                <button class="btn btn-warning btn-sm font-weight-bold dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-download mr-1"></i> {{ __('message.export') }}
                </button>
                <div class="dropdown-menu dropdown-menu-right shadow border-0" style="min-width: 170px; border-radius: 12px;">
                    <button type="button" class="dropdown-item" onclick="downloadPreview('pdf')">
                        <i class="fas fa-file-pdf text-danger mr-2"></i> PDF
                    </button>
                    <button type="button" class="dropdown-item" onclick="downloadPreview('csv')">
                        <i class="fas fa-file-csv text-info mr-2"></i> CSV
                    </button>
                    <button type="button" class="dropdown-item" onclick="downloadPreview('excel')">
                        <i class="fas fa-file-excel text-success mr-2"></i> Excel
                    </button>
                </div>
            </div>

            <button type="button" onclick="window.print()" class="btn btn-primary btn-sm">
                <i class="fas fa-print mr-1"></i> Print
            </button>
        </div>
    </div>

    <form id="saveReportForm" action="{{ route('super_admin.reports.store') }}" method="POST">
        @csrf
        <input type="hidden" name="reference_no" value="{{ $reference_no }}">
        <input type="hidden" name="start_date" value="{{ $start }}">
        <input type="hidden" name="end_date" value="{{ $end }}">
        <input type="hidden" name="filters" value="{{ json_encode($filters) }}">
        <input type="hidden" name="stats" value="{{ json_encode($stats) }}">
        <input type="hidden" name="report_type" value="{{ $type }}">
        <input type="hidden" name="presentation_format" id="previewFormatInput" value="{{ $activeFmt }}">
        <input type="hidden" name="report_language" id="previewLangInput" value="{{ $activeLang }}">
        <input type="hidden" name="calendar_mode" id="previewCalInput" value="{{ $activeCal }}">

        <div class="row justify-content-center">
            <div class="col-lg-11">
                <div class="paper-sheet" id="print-area">
                    @foreach(['table', 'letter'] as $fmtKey)
                        <div id="preview-{{ $fmtKey }}" class="preview-pane {{ $activeFmt === $fmtKey ? '' : 'd-none' }}">
                            @include('super_admin.reports._generated_body', [
                                'presentationFormat' => $fmtKey,
                                'reportLanguage' => $activeLang,
                                'calendarMode' => $activeCal,
                                'periodLabel' => $periodLabel ?? null,
                                'reportType' => $type,
                                'start' => $start,
                                'end' => $end,
                                'startEc' => $startEc ?? null,
                                'endEc' => $endEc ?? null,
                                'generatedDateGc' => $generatedDateGc ?? date('F d, Y'),
                                'generatedDateEc' => $generatedDateEc ?? \App\Helpers\EthiopianDateHelper::toEthiopian(now(), false),
                                'reference_no' => $reference_no,
                                'companyFilter' => $companyFilter ?? null,
                                'stats' => $stats,
                                'bureauBreakdown' => $bureauBreakdown ?? [],
                                'accidentRecords' => $accidentRecords ?? [],
                                'serviceRecords' => $serviceRecords ?? [],
                                'adminRemarks' => $admin_notes ?? '',
                                'generatedDate' => date('F d, Y'),
                            ])
                        </div>
                    @endforeach

                    <div class="mt-4 no-print">
                        <h6 class="font-weight-bold text-dark mb-2">Super Admin Remarks</h6>
                        <textarea name="admin_remarks" id="previewAdminRemarks" class="form-control" rows="3" placeholder="Enter findings, anomalies, or directives based on this report...">{{ $admin_notes ?? '' }}</textarea>
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <div class="row align-items-center" style="font-size: 13.5px;">
                            <div class="col-md-4 mb-2">
                                <p class="mb-2"><strong>Prepared by / አዘጋጅ፡</strong> {{ Auth::guard('super_admin')->user()->name ?? '____________________' }}</p>
                                <p class="mb-0"><strong>Reviewed by / ገምጋሚ፡</strong> ____________________</p>
                            </div>
                            <div class="col-md-4 mb-2">
                                <p class="mb-2"><strong>Approved by / አጽዳቂ፡</strong> ____________________</p>
                                <p class="mb-0"><strong>Date / ቀን፡</strong> <span id="footerDateDisplay">{{ $activeCal === 'ec' ? (($generatedDateEc ?? \App\Helpers\EthiopianDateHelper::toEthiopian(now(), false)) . ' (EC)') : ($generatedDateGc ?? date('F d, Y')) }}</span></p>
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
                </div>

                <div class="row mt-4 mb-5 no-print">
                    <div class="col-12 text-center">
                        <a href="{{ route('super_admin.reports.create') }}" class="btn btn-outline-secondary btn-lg px-4 mr-2" style="border-radius: 12px;">
                            <i class="fas fa-arrow-left mr-1"></i> Back
                        </a>
                        <button type="submit" class="btn btn-primary btn-lg px-5" style="border-radius: 12px;">
                            <i class="fas fa-cloud-upload-alt mr-2"></i> Save &amp; Archive Report
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <form id="downloadPreviewPdfForm" action="{{ route('super_admin.reports.download_preview') }}" method="POST" class="d-none">
        @csrf
        <input type="hidden" name="reference_no" value="{{ $reference_no }}">
        <input type="hidden" name="start_date" value="{{ $start }}">
        <input type="hidden" name="end_date" value="{{ $end }}">
        <input type="hidden" name="filters" value="{{ json_encode($filters) }}">
        <input type="hidden" name="stats" value="{{ json_encode($stats) }}">
        <input type="hidden" name="report_type" value="{{ $type }}">
        <input type="hidden" name="type" id="downloadTypeInput" value="pdf">
        <input type="hidden" name="presentation_format" id="downloadFormatInput" value="{{ $activeFmt }}">
        <input type="hidden" name="report_language" id="downloadLangInput" value="{{ $activeLang }}">
        <input type="hidden" name="calendar_mode" id="downloadCalInput" value="{{ $activeCal }}">
        <input type="hidden" name="admin_remarks" id="downloadRemarksInput" value="{{ $admin_notes ?? '' }}">
    </form>
</div>
@endsection

@section('scripts')
<script>
let currentPreviewFmt = "{{ $activeFmt }}";

function switchPreviewFormat(fmt) {
    currentPreviewFmt = fmt === 'letter' ? 'letter' : 'table';
    document.querySelectorAll('.preview-pane').forEach(el => el.classList.add('d-none'));
    const target = document.getElementById(`preview-${currentPreviewFmt}`);
    if (target) target.classList.remove('d-none');

    document.getElementById('previewFormatInput').value = currentPreviewFmt;
    document.getElementById('downloadFormatInput').value = currentPreviewFmt;

    const labelEl = document.getElementById('activeFormatLabel');
    if (labelEl) labelEl.textContent = currentPreviewFmt === 'letter' ? 'Description' : 'Table';

    document.querySelectorAll('.preview-fmt-item').forEach(item => {
        const active = item.dataset.fmt === currentPreviewFmt;
        item.classList.toggle('active', active);
        item.classList.toggle('font-weight-bold', active);
    });
}

function downloadPreview(exportType) {
    document.getElementById('downloadTypeInput').value = exportType || 'pdf';
    document.getElementById('downloadRemarksInput').value = document.getElementById('previewAdminRemarks').value;
    document.getElementById('downloadPreviewPdfForm').submit();
}
</script>
@endsection
