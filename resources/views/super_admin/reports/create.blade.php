@extends('layouts.super')

@section('title', 'Generate System Report')

@section('breadcrumb')
    <a href="{{ route('super_admin.reports.index') }}" class="bc-home">{{ __('Reports') }}</a>
    <i class="fas fa-chevron-right bc-sep"></i>
    <span class="bc-active">Generate System Report</span>
@endsection

@section('css')
<style>
    .report-gen-card {
        border-radius: 16px;
        overflow: hidden;
    }

    .report-gen-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        padding: 28px 32px;
        border-bottom: 3px solid #f59e0b;
        color: #ffffff;
    }

    .report-gen-header-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: rgba(245, 158, 11, 0.18);
        color: #facc15;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .form-label-premium {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.1px;
        color: #d97706;
        margin-bottom: 8px;
        display: block;
    }

    .custom-input-premium {
        background: #f8fafc !important;
        border: 1.5px solid #e2e8f0 !important;
        border-radius: 12px !important;
        padding: 11px 16px !important;
        height: auto !important;
        font-size: 14px !important;
        font-weight: 500 !important;
        color: #0f172a !important;
        transition: all 0.2s ease !important;
    }

    .custom-input-premium:focus {
        background: #ffffff !important;
        border-color: #f59e0b !important;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15) !important;
    }

    .metrics-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px 20px;
    }

    .custom-control-label {
        font-size: 14px;
        color: #1e293b;
        cursor: pointer;
        padding-left: 6px;
    }

    .custom-control-input:checked ~ .custom-control-label::before {
        background-color: #f59e0b;
        border-color: #f59e0b;
    }

    .btn-preview-premium {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: #ffffff !important;
        border: none;
        border-radius: 12px;
        padding: 14px 24px;
        font-weight: 700;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: all 0.2s ease;
        box-shadow: 0 6px 18px rgba(245, 158, 11, 0.28);
        width: 100%;
    }

    .btn-preview-premium:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(245, 158, 11, 0.35);
    }

    .btn-reset-premium {
        border-radius: 12px;
        padding: 14px 24px;
        font-weight: 700;
        font-size: 14px;
        width: 100%;
    }
</style>
@endsection

@section('content')
<div class="container-fluid" style="padding-top: 10px;">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card report-gen-card">
                <div class="report-gen-header d-flex justify-content-between align-items-center flex-wrap" style="gap: 16px;">
                    <div class="d-flex align-items-center" style="gap: 16px;">
                        <div class="report-gen-header-icon">
                            <i class="fas fa-file-signature"></i>
                        </div>
                        <div>
                            <h4 class="text-white font-weight-bold mb-1">Generate System Report</h4>
                            <p class="mb-0 small" style="color: rgba(255,255,255,0.72);">Select criteria to build an executive system-wide report</p>
                        </div>
                    </div>
                    <div class="d-inline-flex align-items-center px-3 py-2 rounded" style="background: rgba(255,255,255,0.1); gap: 10px;">
                        <i class="fas fa-calendar-alt text-warning"></i>
                        <div class="text-left">
                            <span class="d-block font-weight-bold text-white" style="font-size: 12.5px; line-height: 1.1;">{{ date('l, F d') }}</span>
                            <span class="small" style="color: rgba(255,255,255,0.7); font-size: 11px;">{{ date('Y') }}</span>
                        </div>
                    </div>
                </div>

                <div class="body p-4 p-md-5">
                    <form id="generateReportForm" action="{{ route('super_admin.reports.generate') }}" method="POST">
                        @csrf
                        <input type="hidden" name="period_label" id="periodLabelInput" value="Monthly">
                        <input type="hidden" name="report_language" id="reportLanguageInput" value="en">
                        <input type="hidden" name="calendar_mode" id="calendarModeInput" value="gc">

                        <!-- Optional Quick Reporting Period Recommendations & Calendar Mode (GC / EC) -->
                        <div class="row align-items-end mb-4">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label for="periodPresetSelect" class="form-label-premium">Recommended Reporting Period (Optional)</label>
                                <select id="periodPresetSelect" class="form-control custom-input-premium">
                                    <option value="1" data-label="Monthly (1 Month)" selected>1 Month (Monthly)</option>
                                    <option value="3" data-label="Quarterly (3 Months)">3 Months (Quarterly)</option>
                                    <option value="6" data-label="Semi-Annual (6 Months)">6 Months (Semi-Annual)</option>
                                    <option value="12" data-label="Annual (1 Year)">1 Year (Annual)</option>
                                    <option value="custom" data-label="Custom Date Range">Custom / Another Date</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label-premium d-block">Calendar Type (Optional)</label>
                                <div class="btn-group w-100" role="group" id="calendarModeToggle" style="height: 50px;">
                                    <button type="button" class="btn btn-dark font-weight-bold cal-mode-btn" data-cal="gc" style="border-radius: 14px 0 0 14px;">
                                        <i class="fas fa-globe mr-1"></i> Gregorian (GC)
                                    </button>
                                    <button type="button" class="btn btn-outline-dark font-weight-bold cal-mode-btn" data-cal="ec" style="border-radius: 0 14px 14px 0;">
                                        <i class="fas fa-calendar-check mr-1"></i> Ethiopian (EC)
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12" id="gcDatesRow">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-4">
                                            <label class="form-label-premium">Date From (GC)</label>
                                            <input type="date" name="date_from" id="dateFromInput" class="form-control custom-input-premium" value="{{ date('Y-m-01') }}">
                                            <small class="text-muted mt-1 d-block">Start date (Gregorian YYYY-MM-DD)</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-4">
                                            <label class="form-label-premium">Date To (GC)</label>
                                            <input type="date" name="date_to" id="dateToInput" class="form-control custom-input-premium" value="{{ date('Y-m-d') }}">
                                            <small class="text-muted mt-1 d-block">End date (Gregorian YYYY-MM-DD)</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12" id="ecDatesRow" style="display: none;">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-4">
                                            <label class="form-label-premium">Date From (EC)</label>
                                            <input type="text" name="date_from_ec" id="dateFromEcInput" class="form-control custom-input-premium" placeholder="DD/MM/YYYY (e.g. {{ $ecPresets['1'] ?? '01/04/2019' }})" value="{{ $ecPresets['1'] ?? '' }}" disabled>
                                            <small class="text-muted mt-1 d-block">Start date (Ethiopian DD/MM/YYYY)</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-4">
                                            <label class="form-label-premium">Date To (EC)</label>
                                            <input type="text" name="date_to_ec" id="dateToEcInput" class="form-control custom-input-premium" placeholder="DD/MM/YYYY (e.g. {{ $ecPresets['today'] ?? '' }})" value="{{ $ecPresets['today'] ?? '' }}" disabled>
                                            <small class="text-muted mt-1 d-block">End date (Ethiopian DD/MM/YYYY)</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-4">
                                    <label class="form-label-premium">Select Bureau / Company</label>
                                    <select name="company_name" class="form-control custom-input-premium">
                                        <option value="">All Bureaus (System-wide Report)</option>
                                        @foreach($companies as $cmp)
                                            <option value="{{ $cmp }}">{{ $cmp }}</option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted mt-1 d-block">Filter by specific bureau or include all</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-4">
                                    <label class="form-label-premium">Report Type</label>
                                    <select name="report_type" class="form-control custom-input-premium">
                                        <option value="comprehensive">Comprehensive Overview</option>
                                        <option value="vehicle_usage">Vehicle Usage Analysis</option>
                                        <option value="driver_performance">Driver Performance</option>
                                        <option value="request_summary">Request Summary</option>
                                        <option value="bureau_activity">Bureau Activity Report</option>
                                        <option value="accident_report">Accident &amp; Safety Incident Report</option>
                                        <option value="service_report">Service &amp; Maintenance Report</option>
                                    </select>
                                    <small class="text-muted mt-1 d-block">Choose the type of analysis to focus on</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-4">
                                    <label class="form-label-premium">Request Status Filter</label>
                                    <select name="status_filter" class="form-control custom-input-premium">
                                        <option value="all">All Statuses</option>
                                        <option value="pending">Pending Only</option>
                                        <option value="approved">Approved Only</option>
                                        <option value="completed">Completed Only</option>
                                        <option value="rejected">Rejected Only</option>
                                    </select>
                                    <small class="text-muted mt-1 d-block">Filter requests by their current status</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-4">
                                    <label class="form-label-premium">Report Format (Optional)</label>
                                    <select name="presentation_format" class="form-control custom-input-premium">
                                        <option value="table">By Table (General Summary Tables)</option>
                                        <option value="letter">By Description (Performance Report Letter)</option>
                                    </select>
                                    <small class="text-muted mt-1 d-block">Choose table view or official letter narrative for viewing &amp; PDF download</small>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group mb-4">
                                    <label class="form-label-premium">Include Metrics</label>
                                    <div class="metrics-box">
                                        <div class="row">
                                            <div class="col-md-3 col-sm-6">
                                                <div class="custom-control custom-checkbox mb-2">
                                                    <input type="checkbox" class="custom-control-input" id="include_vehicles" name="include_metrics[]" value="vehicles" checked>
                                                    <label class="custom-control-label font-weight-bold" for="include_vehicles">Vehicle Statistics</label>
                                                </div>
                                                <div class="custom-control custom-checkbox mb-2 mb-md-0">
                                                    <input type="checkbox" class="custom-control-input" id="include_drivers" name="include_metrics[]" value="drivers" checked>
                                                    <label class="custom-control-label font-weight-bold" for="include_drivers">Driver Analytics</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-sm-6">
                                                <div class="custom-control custom-checkbox mb-2">
                                                    <input type="checkbox" class="custom-control-input" id="include_requests" name="include_metrics[]" value="requests" checked>
                                                    <label class="custom-control-label font-weight-bold" for="include_requests">Request Trends</label>
                                                </div>
                                                <div class="custom-control custom-checkbox mb-2 mb-md-0">
                                                    <input type="checkbox" class="custom-control-input" id="include_performance" name="include_metrics[]" value="performance" checked>
                                                    <label class="custom-control-label font-weight-bold" for="include_performance">Performance Metrics</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-sm-6">
                                                <div class="custom-control custom-checkbox mb-2">
                                                    <input type="checkbox" class="custom-control-input" id="include_accident" name="include_metrics[]" value="accident" checked>
                                                    <label class="custom-control-label font-weight-bold" for="include_accident">Accident Reports</label>
                                                </div>
                                                <div class="custom-control custom-checkbox mb-2 mb-md-0">
                                                    <input type="checkbox" class="custom-control-input" id="include_service" name="include_metrics[]" value="service" checked>
                                                    <label class="custom-control-label font-weight-bold" for="include_service">Service &amp; Maintenance</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-sm-6">
                                                <div class="custom-control custom-checkbox mb-2">
                                                    <input type="checkbox" class="custom-control-input" id="include_compliance" name="include_metrics[]" value="compliance">
                                                    <label class="custom-control-label font-weight-bold" for="include_compliance">Compliance Data</label>
                                                </div>
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="include_financial" name="include_metrics[]" value="financial">
                                                    <label class="custom-control-label font-weight-bold" for="include_financial">Financial Overview</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <small class="text-muted mt-2 d-block">Select which data categories to include in your report</small>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group mb-4">
                                    <label class="form-label-premium">Additional Notes</label>
                                    <textarea name="admin_notes" class="form-control custom-input-premium" rows="3" placeholder="Add any specific notes or requirements for this report..."></textarea>
                                    <small class="text-muted mt-1 d-block">Optional notes that will be included in the report header</small>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6 mb-2 mb-md-0">
                                <button type="button" class="btn-preview-premium" data-toggle="modal" data-target="#languageChoiceModal">
                                    <i class="fas fa-file-pdf"></i> Generate &amp; Preview Report
                                </button>
                            </div>
                            <div class="col-md-6">
                                <button type="button" class="btn btn-outline-secondary btn-reset-premium" onclick="resetFilters()">
                                    <i class="fas fa-undo"></i> Reset to Defaults
                                </button>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <a href="{{ route('super_admin.reports.index') }}" class="text-muted font-weight-bold" style="font-size: 13px;">
                                <i class="fas fa-arrow-left mr-1"></i> Back to Reports
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Language Choice Modal on Generate Click -->
<div class="modal fade" id="languageChoiceModal" tabindex="-1" role="dialog" aria-labelledby="languageChoiceLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 18px; overflow: hidden;">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border-bottom: 3px solid #f59e0b;">
                <h5 class="modal-title font-weight-bold" id="languageChoiceLabel">
                    <i class="fas fa-language text-warning mr-2"></i> Select Report Language / የሪፖርት ቋንቋ ይምረጡ
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4 text-center">
                <p class="text-muted mb-4">Choose the language for the generated report (table &amp; narrative):</p>
                <div class="row">
                    <div class="col-6">
                        <button type="button" class="btn btn-outline-primary btn-block py-3 font-weight-bold" style="border-radius: 14px; border-width: 2px;" onclick="submitReportWithLanguage('en')">
                            <i class="fas fa-globe fa-lg d-block mb-2"></i>
                            English
                        </button>
                    </div>
                    <div class="col-6">
                        <button type="button" class="btn btn-outline-warning btn-block py-3 font-weight-bold text-dark" style="border-radius: 14px; border-width: 2px;" onclick="submitReportWithLanguage('am')">
                            <i class="fas fa-font fa-lg d-block mb-2 text-warning"></i>
                            አማርኛ (Amharic)
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function submitReportWithLanguage(lang) {
    document.getElementById('reportLanguageInput').value = lang;
    $('#languageChoiceModal').modal('hide');
    document.getElementById('generateReportForm').submit();
}

function formatDateLocal(d) {
    const yyyy = d.getFullYear();
    const mm = String(d.getMonth() + 1).padStart(2, '0');
    const dd = String(d.getDate()).padStart(2, '0');
    return `${yyyy}-${mm}-${dd}`;
}

const ecPresetsMap = @json($ecPresets ?? []);

function setCalendarMode(mode) {
    document.getElementById('calendarModeInput').value = mode;
    document.querySelectorAll('.cal-mode-btn').forEach(b => {
        const active = b.dataset.cal === mode;
        b.classList.toggle('btn-dark', active);
        b.classList.toggle('btn-outline-dark', !active);
    });

    const gcRow = document.getElementById('gcDatesRow');
    const ecRow = document.getElementById('ecDatesRow');
    const dateFromEl = document.getElementById('dateFromInput');
    const dateToEl = document.getElementById('dateToInput');
    const dateFromEcEl = document.getElementById('dateFromEcInput');
    const dateToEcEl = document.getElementById('dateToEcInput');

    if (mode === 'ec') {
        if (gcRow) gcRow.style.display = 'none';
        if (ecRow) ecRow.style.display = 'block';
        if (dateFromEl) dateFromEl.disabled = true;
        if (dateToEl) dateToEl.disabled = true;
        if (dateFromEcEl) dateFromEcEl.disabled = false;
        if (dateToEcEl) dateToEcEl.disabled = false;
    } else {
        if (gcRow) gcRow.style.display = 'block';
        if (ecRow) ecRow.style.display = 'none';
        if (dateFromEl) dateFromEl.disabled = false;
        if (dateToEl) dateToEl.disabled = false;
        if (dateFromEcEl) dateFromEcEl.disabled = true;
        if (dateToEcEl) dateToEcEl.disabled = true;
    }
}

function applyPeriodPreset(selectEl) {
    if (!selectEl) return;
    const months = selectEl.value;
    const opt = selectEl.options[selectEl.selectedIndex];
    document.getElementById('periodLabelInput').value = (opt && opt.dataset.label) ? opt.dataset.label : '';

    const today = new Date();
    const dateFromEl = document.getElementById('dateFromInput');
    const dateToEl = document.getElementById('dateToInput');
    const dateFromEcEl = document.getElementById('dateFromEcInput');
    const dateToEcEl = document.getElementById('dateToEcInput');

    if (months === 'custom') {
        const mode = document.getElementById('calendarModeInput').value;
        const target = mode === 'ec' ? dateFromEcEl : dateFromEl;
        if (target && !target.disabled) target.focus();
        return;
    }

    const m = parseInt(months, 10);
    const start = new Date(today.getFullYear(), today.getMonth() - m, today.getDate());
    if (m === 1) {
        start.setDate(1);
        start.setMonth(today.getMonth());
    }
    dateFromEl.value = formatDateLocal(start);
    dateToEl.value = formatDateLocal(today);
    if (ecPresetsMap[String(m)]) dateFromEcEl.value = ecPresetsMap[String(m)];
    if (ecPresetsMap.today) dateToEcEl.value = ecPresetsMap.today;
}

document.addEventListener('DOMContentLoaded', function() {
    setCalendarMode(document.getElementById('calendarModeInput').value || 'gc');

    document.querySelectorAll('.cal-mode-btn').forEach(btn => {
        btn.addEventListener('click', function() { setCalendarMode(this.dataset.cal); });
    });

    const periodSelect = document.getElementById('periodPresetSelect');
    if (periodSelect) {
        periodSelect.addEventListener('change', function() { applyPeriodPreset(this); });
    }

    ['dateFromInput', 'dateToInput', 'dateFromEcInput', 'dateToEcInput'].forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('change', function() {
                if (periodSelect) {
                    periodSelect.value = 'custom';
                    const opt = periodSelect.options[periodSelect.selectedIndex];
                    document.getElementById('periodLabelInput').value = (opt && opt.dataset.label) ? opt.dataset.label : 'Custom Date Range';
                }
            });
        }
    });
});

function resetFilters() {
    setCalendarMode('gc');
    const periodSelect = document.getElementById('periodPresetSelect');
    if (periodSelect) {
        periodSelect.value = '1';
        applyPeriodPreset(periodSelect);
    }
    document.getElementById('dateFromInput').value = '{{ date('Y-m-01') }}';
    document.getElementById('dateToInput').value = '{{ date('Y-m-d') }}';
    if (ecPresetsMap['1']) document.getElementById('dateFromEcInput').value = ecPresetsMap['1'];
    if (ecPresetsMap.today) document.getElementById('dateToEcInput').value = ecPresetsMap.today;
    document.getElementById('reportLanguageInput').value = 'en';
    document.querySelector('select[name="company_name"]').selectedIndex = 0;
    document.querySelector('select[name="report_type"]').selectedIndex = 0;
    document.querySelector('select[name="status_filter"]').selectedIndex = 0;
    document.querySelector('select[name="presentation_format"]').selectedIndex = 0;
    document.querySelectorAll('input[name="include_metrics[]"]').forEach(cb => {
        cb.checked = ['vehicles', 'drivers', 'requests', 'performance', 'accident', 'service'].includes(cb.value);
    });
    document.querySelector('textarea[name="admin_notes"]').value = '';
}
</script>
@endsection
