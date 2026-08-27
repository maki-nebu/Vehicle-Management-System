@extends('layouts.admin')

@section('title', 'Report History')

@section('content')
    <div class="container-fluid" style="padding-top: 10px;">
        <!-- Statistics Section -->
        <div class="row clearfix no-print">
            <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="card shadow-sm border-0 bg-primary text-white" style="border-radius: 15px; background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%) !important;">
                    <div class="body py-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-uppercase mb-1 small font-weight-bold" style="opacity: 0.8;">Total Reports</h6>
                                <h2 class="mb-0 font-weight-bold">{{ $stats['total'] }}</h2>
                            </div>
                            <div class="icon-box" style="background: rgba(255,255,255,0.2); width: 45px; height: 45px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-file-invoice text-white" style="font-size: 20px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="card shadow-sm border-0 bg-success text-white" style="border-radius: 15px; background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;">
                    <div class="body py-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-uppercase mb-1 small font-weight-bold" style="opacity: 0.8;">Submitted</h6>
                                <h2 class="mb-0 font-weight-bold">{{ $stats['submitted'] }}</h2>
                            </div>
                            <div class="icon-box" style="background: rgba(255,255,255,0.2); width: 45px; height: 45px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-check-circle text-white" style="font-size: 20px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="card shadow-sm border-0 bg-warning text-white" style="border-radius: 15px; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;">
                    <div class="body py-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-uppercase mb-1 small font-weight-bold" style="opacity: 0.8;">Draft Mode</h6>
                                <h2 class="mb-0 font-weight-bold">{{ $stats['drafts'] }}</h2>
                            </div>
                            <div class="icon-box" style="background: rgba(255,255,255,0.2); width: 45px; height: 45px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-edit text-white" style="font-size: 20px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="card shadow-sm border-0 bg-info text-white" style="border-radius: 15px; background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%) !important;">
                    <div class="body py-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="text-uppercase mb-1 small font-weight-bold" style="opacity: 0.8;">This Month</h6>
                                <h2 class="mb-0 font-weight-bold">{{ $stats['this_month'] }}</h2>
                            </div>
                            <div class="icon-box" style="background: rgba(255,255,255,0.2); width: 45px; height: 45px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <i class="far fa-calendar-alt text-white" style="font-size: 20px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            <div class="header-icon"><i class="fas fa-history"></i></div>
                            <div>
                                <strong>Generated</strong> Report History
                                <small>Manage and view previously exported system data</small>
                            </div>
                        </h2>
                    </div>

                    <!-- Enhanced Filters -->
                    <div class="body pb-2 border-bottom">
                        <form method="GET" action="{{ route('admin.reports.index') }}" id="filterForm">
                            <div class="row clearfix">
                                <div class="col-lg-3 col-md-6">
                                    <label class="font-weight-bold small text-muted">REFERENCE NO</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-hashtag"></i></span></div>
                                        <input type="text" name="reference_no" class="form-control" placeholder="Search ref..." value="{{ request('reference_no') }}">
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-6">
                                    <label class="font-weight-bold small text-muted">REPORT TYPE</label>
                                    <select name="report_type" class="form-control">
                                        <option value="">All Categories</option>
                                        <option value="vehicle_allocation" {{ request('report_type') == 'vehicle_allocation' ? 'selected' : '' }}>Vehicle Allocation</option>
                                        <option value="fuel_consumption" {{ request('report_type') == 'fuel_consumption' ? 'selected' : '' }}>Fuel Consumption</option>
                                        <option value="complaints" {{ request('report_type') == 'complaints' ? 'selected' : '' }}>Complaints</option>
                                        <option value="overall_summary" {{ request('report_type') == 'overall_summary' ? 'selected' : '' }}>Overall Summary</option>
                                    </select>
                                </div>
                                <div class="col-lg-2 col-md-6">
                                    <label class="font-weight-bold small text-muted">START DATE</label>
                                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                                </div>
                                <div class="col-lg-2 col-md-6">
                                    <label class="font-weight-bold small text-muted">END DATE</label>
                                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                                </div>
                                <div class="col-lg-3 col-md-12 d-flex align-items-end" style="gap: 5px;">
                                    <button type="submit" class="btn btn-primary btn-block px-3" style="border-radius: 8px; height: 38px;"><i class="fas fa-search mr-1"></i> Apply Filters</button>
                                    @if(request()->hasAny(['reference_no', 'report_type', 'start_date', 'end_date']))
                                        <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary" style="border-radius: 8px; height: 38px; width: 45px;" title="Clear Filters"><i class="fas fa-redo"></i></a>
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
                                        <th style="width: 15%;">Ref No</th>
                                        <th style="width: 15%;">Report Type</th>
                                        <th style="width: 20%;">Reporting Period</th>
                                        <th style="width: 15%;">Generated By</th>
                                        <th style="width: 15%;">Created Date</th>
                                        <th style="width: 10%;">Status</th>
                                        <th style="width: 10%;" class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($reports as $report)
                                        <tr>
                                            <td><strong>#{{ $report->reference_no }}</strong></td>
                                            <td>{{ ucwords(str_replace('_', ' ', $report->report_type)) }}</td>
                                            <td>
                                                <small class="text-muted font-weight-bold">
                                                    <i class="far fa-clock mr-1"></i>
                                                    @if(isset($report->filters['start_date']) && isset($report->filters['end_date']))
                                                        {{ date('M d', strtotime($report->filters['start_date'])) }} - 
                                                        {{ date('M d, Y', strtotime($report->filters['end_date'])) }}
                                                    @else
                                                        N/A
                                                    @endif
                                                </small>
                                            </td>
                                            <td><span class="text-muted small">Admin</span></td>
                                            <td><span class="text-muted small">{{ $report->created_at->format('M d, Y') }}</span></td>
                                            <td>
                                                @if($report->is_submitted)
                                                    <span class="badge badge-pill badge-soft-success px-3" style="background: rgba(16, 185, 129, 0.1); color: #059669; font-size: 10px;">Submitted</span>
                                                @else
                                                    <span class="badge badge-pill badge-soft-warning px-3" style="background: rgba(245, 158, 11, 0.1); color: #d97706; font-size: 10px;">Draft</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center" style="gap: 6px;">
                                                    <a href="{{ route('admin.reports.show', $report->id) }}" 
                                                       title="View Report"
                                                       style="width:35px;height:35px;display:inline-flex;align-items:center;justify-content:center;border-radius:10px;background:#dcfce7;color:#16a34a;border:1px solid #bbf7d0;font-size:15px;text-decoration:none;"
                                                       onmouseover="this.style.background='#16a34a';this.style.color='#fff';"
                                                       onmouseout="this.style.background='#dcfce7';this.style.color='#16a34a';">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.reports.export', ['id' => $report->id]) }}" 
                                                       title="Download Export"
                                                       style="width:35px;height:35px;display:inline-flex;align-items:center;justify-content:center;border-radius:10px;background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0;font-size:15px;text-decoration:none;"
                                                       onmouseover="this.style.background='#16a34a';this.style.color='#fff';"
                                                       onmouseout="this.style.background='#f0fdf4';this.style.color='#16a34a';">
                                                        <i class="fas fa-download"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-5">
                                                <div class="text-muted opacity-50">
                                                    <i class="fas fa-file-invoice fa-3x mb-3"></i>
                                                    <p class="font-weight-bold mb-0">No reports found.</p>
                                                    <a href="{{ route('admin.reports.create') }}" class="btn btn-primary btn-round btn-sm mt-3">Generate Your First Report</a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-center mt-3">
                            {{ $reports->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')
<style>
    /* Premium Report Action Buttons */
    .report-action-btn {
        width: 36px; height: 36px;
        display: inline-flex; align-items: center; justify-content: center;
        border-radius: 10px; font-size: 15px;
        transition: all 0.2s; border: none; cursor: pointer;
        text-decoration: none !important;
    }
    .report-btn-view {
        background: #eff6ff;
        color: #3b82f6;
        border: 1px solid #dbeafe;
    }
    .report-btn-view:hover {
        background: #3b82f6;
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(59,130,246,0.3);
    }
    .report-btn-download {
        background: #f0fdf4;
        color: #16a34a;
        border: 1px solid #bbf7d0;
    }
    .report-btn-download:hover {
        background: #16a34a;
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(22,163,74,0.3);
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

