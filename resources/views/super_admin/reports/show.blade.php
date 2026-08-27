@extends('layouts.super')

@section('title', $company_name . ' - Reports')

@section('javascript')
<script>
$(document).ready(function() {
    // Auto-submit filter form on change
    $('#filterForm select, #filterForm input').on('change', function() {
        $('#filterForm').submit();
    });

    // Remove empty inputs before submitting logic to keep URL clean (optional but good practice)
    $('#filterForm').on('submit', function() {
        $(this).find('input, select').each(function() {
            if (!$(this).val()) {
               $(this).prop('name', ''); // Remove from query string
            }
        });
    });
});
</script>
@endsection

@section('content')
<div class="content">
    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>{{ $company_name }}</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('super_admin.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('super_admin.reports.index') }}">{{ __('Reports') }}</a></li>
                    <li class="breadcrumb-item active">{{ $company_name }}</li>
                </ul>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12 d-flex align-items-center justify-content-md-end mt-3 mt-md-0">
                <!-- Export Dropdown -->
                <div class="dropdown mr-2">
                    <button class="btn btn-info btn-round dropdown-toggle" type="button" data-toggle="dropdown">
                        <i class="zmdi zmdi-download mr-1"></i> Export List
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="{{ route('super_admin.reports.export_list', array_merge(['company_name' => $company_name, 'type' => 'excel'], request()->all())) }}">
                            <i class="fas fa-file-excel text-success mr-2"></i> Excel
                        </a>
                        <a class="dropdown-item" href="{{ route('super_admin.reports.export_list', array_merge(['company_name' => $company_name, 'type' => 'csv'], request()->all())) }}">
                            <i class="fas fa-file-csv text-info mr-2"></i> CSV
                        </a>
                        <a class="dropdown-item" href="{{ route('super_admin.reports.export_list', array_merge(['company_name' => $company_name, 'type' => 'pdf'], request()->all())) }}">
                            <i class="fas fa-file-pdf text-danger mr-2"></i> PDF
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="{{ route('super_admin.reports.export_list', array_merge(['company_name' => $company_name, 'type' => 'html'], request()->all())) }}" target="_blank">
                            <i class="fas fa-eye text-secondary mr-2"></i> HTML View
                        </a>
                        <a class="dropdown-item" href="{{ route('super_admin.reports.export_list', array_merge(['company_name' => $company_name, 'type' => 'print'], request()->all())) }}" target="_blank">
                            <i class="fas fa-print text-dark mr-2"></i> Print List
                        </a>
                    </div>
                </div>

                <a href="{{ route('super_admin.reports.index') }}" class="btn btn-premium">
                    <i class="zmdi zmdi-arrow-left"></i> {{ __('message.back') }}
                </a>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row clearfix">
            <div class="col-lg-12">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="card bg-light mb-3">
                    <div class="body pb-0 pt-3">
                        <form id="filterForm" action="{{ route('super_admin.reports.show', $company_name) }}" method="GET">
                            <div class="row align-items-end">
                                <div class="col-lg-4 col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="small font-weight-bold text-muted ml-1 mb-1 text-uppercase">Report Category</label>
                                        <select class="form-control" name="report_type">
                                            <option value="">All Report Types</option>
                                            @foreach($report_types as $type)
                                                <option value="{{ $type }}" {{ request('report_type') == $type ? 'selected' : '' }}>
                                                    {{ ucwords(str_replace('_', ' ', $type)) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4">
                                    <div class="form-group mb-3">
                                        <label class="small font-weight-bold text-muted ml-1 mb-1 text-uppercase">Start Date</label>
                                        <input type="text" name="start_date" class="form-control datepicker" placeholder="Start Date" value="{{ request('start_date') }}" onfocus="(this.type='date')" onblur="(this.type='text')">
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4">
                                    <div class="form-group mb-3">
                                        <label class="small font-weight-bold text-muted ml-1 mb-1 text-uppercase">End Date</label>
                                        <input type="text" name="end_date" class="form-control datepicker" placeholder="End Date" value="{{ request('end_date') }}" onfocus="(this.type='date')" onblur="(this.type='text')">
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4">
                                    <div class="form-group mb-3">
                                        <label class="small font-weight-bold text-muted ml-1 mb-1 text-uppercase">Priority</label>
                                        <select class="form-control" name="priority">
                                            <option value="">All Priorities</option>
                                            <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>🔴 High</option>
                                            <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>🟡 Medium</option>
                                            <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>🟢 Low</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row align-items-end mt-2">
                                <div class="col-lg-3 col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="small font-weight-bold text-muted ml-1 mb-1 text-uppercase">Status</label>
                                        <select class="form-control" name="status">
                                            <option value="">All Statuses</option>
                                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="replied" {{ request('status') == 'replied' ? 'selected' : '' }}>Replied</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-12 text-right">
                                    <div class="form-group mb-3 pt-4">
                                        <button type="button" class="btn btn-default btn-round" onclick="window.location.href='{{ route('super_admin.reports.show', $company_name) }}'">
                                            <i class="zmdi zmdi-refresh-alt"></i> Reset
                                        </button>
                                        <button type="submit" class="btn btn-primary btn-round px-5 shadow-sm">
                                            <i class="zmdi zmdi-search mr-1"></i> Apply Filters
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card projects_v2">
                    <div class="body">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped js-basic-example dataTable">
                                <thead>
                                    <tr>
                                        <th>Report Name</th>
                                        <th>Submission Date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($reports as $report)
                                    <tr>
                                        <td>
                                            <span class="font-weight-bold">{{ ucwords(str_replace('_', ' ', $report->report_type)) }} Report</span>
                                        </td>
                                        <td>{{ $report->created_at->format('M d, Y') }} <small class="text-muted">{{ $report->created_at->format('h:i A') }}</small></td>
                                        <td>
                                            <span class="badge {{ $report->reply ? 'badge-success' : 'badge-warning' }}">
                                                {{ $report->reply ? 'Replied' : 'Pending' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('super_admin.reports.detail', $report->id) }}" class="btn-icon-view" title="View Detail">
                                                <i class="zmdi zmdi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center">No reports found for this bureau.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('css')
<style>
    .badge {
        font-size: 11px;
        padding: 5px 10px;
    }

    .btn-icon-view {
        background-color: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .btn-icon-view:hover {
        background-color: #1e293b;
        color: #ffffff;
        border-color: #1e293b;
        transform: scale(1.1);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        text-decoration: none;
    }

    .btn-icon-view i {
        font-size: 18px;
    }
</style>
@endpush
