@extends('layouts.super')

@section('title', ($companyName ?? $company_name) . ' - Reports')

@section('breadcrumb')
    <a href="{{ route('super_admin.reports.index') }}" class="bc-home">{{ __('Reports') }}</a>
    <i class="fas fa-chevron-right bc-sep"></i>
    <span class="bc-active">{{ $companyName ?? $company_name }}</span>
@endsection

@section('javascript')
<script>
$(document).ready(function() {
    $('#filterForm select, #filterForm input').on('change', function() {
        $('#filterForm').submit();
    });

    $('#filterForm').on('submit', function() {
        $(this).find('input, select').each(function() {
            if (!$(this).val()) {
               $(this).prop('name', '');
            }
        });
    });

    const selectAll = document.getElementById('selectAllRows');
    const bar = document.getElementById('bulkActionBar');
    const countEl = document.getElementById('selectedCount');
    const clearBtn = document.getElementById('clearSelectionBtn');
    const deleteBtn = document.getElementById('bulkDeleteBtn');

    const checkboxes = () => Array.from(document.querySelectorAll('.row-select-checkbox'));

    function updateBulkBar() {
        const all = checkboxes();
        const checked = all.filter(cb => cb.checked);

        all.forEach(cb => {
            const tr = cb.closest('tr');
            if (tr) tr.classList.toggle('row-selected', cb.checked);
        });

        if (selectAll) {
            selectAll.checked = all.length > 0 && checked.length === all.length;
            selectAll.indeterminate = checked.length > 0 && checked.length < all.length;
        }

        if (checked.length > 0) {
            bar.classList.add('show');
            countEl.textContent = checked.length;
        } else {
            bar.classList.remove('show');
            countEl.textContent = '0';
        }
    }

    if (selectAll) {
        selectAll.addEventListener('change', function() {
            checkboxes().forEach(cb => { cb.checked = selectAll.checked; });
            updateBulkBar();
        });
    }

    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('row-select-checkbox')) {
            updateBulkBar();
        }
    });

    if (clearBtn) {
        clearBtn.addEventListener('click', function() {
            checkboxes().forEach(cb => { cb.checked = false; });
            updateBulkBar();
        });
    }

    document.querySelectorAll('.bulk-download-trigger').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const checked = checkboxes().filter(cb => cb.checked);
            if (!checked.length) return;
            const ids = checked.map(cb => cb.value).join(',');
            const type = this.dataset.type || 'pdf';
            window.location.href = "{{ route('super_admin.reports.bulk_export') }}?type=" + encodeURIComponent(type) + "&ids=" + encodeURIComponent(ids);
        });
    });

    if (deleteBtn) {
        deleteBtn.addEventListener('click', function() {
            const checked = checkboxes().filter(cb => cb.checked);
            if (!checked.length) return;
            if (!confirm('Are you sure you want to delete ' + checked.length + ' selected report(s)?')) return;

            const container = document.getElementById('bulkDeleteInputs');
            container.innerHTML = '';
            checked.forEach(cb => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = cb.value;
                container.appendChild(input);
            });
            document.getElementById('bulkDeleteForm').submit();
        });
    }
});
</script>
@endsection

@section('css')
<style>
    .card { overflow: visible !important; }
    .reports-list-table tbody tr:hover { transform: none !important; }

    .bulk-checkbox {
        width: 17px;
        height: 17px;
        cursor: pointer;
        accent-color: #6366f1;
        vertical-align: middle;
    }

    tr.row-selected td {
        background-color: #eef2ff !important;
    }

    .bulk-action-bar {
        display: none;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: #ffffff;
        padding: 12px 18px;
        border-radius: 14px;
        margin-bottom: 16px;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.14);
        border: 1px solid rgba(250, 204, 21, 0.35);
    }

    .bulk-action-bar.show {
        display: flex;
    }

    .bulk-count-badge {
        background: rgba(250, 204, 21, 0.18);
        color: #facc15;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 800;
        border: 1px solid rgba(250, 204, 21, 0.35);
    }

    .btn-bulk {
        padding: 8px 15px !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        border-radius: 9px !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
    }

    .btn-bulk-download {
        background: rgba(99, 102, 241, 0.22) !important;
        color: #c7d2fe !important;
        border: 1px solid rgba(99, 102, 241, 0.45) !important;
    }

    .btn-bulk-download:hover {
        background: #6366f1 !important;
        color: #ffffff !important;
    }

    .btn-bulk-delete {
        background: rgba(239, 68, 68, 0.2) !important;
        color: #fca5a5 !important;
        border: 1px solid rgba(239, 68, 68, 0.45) !important;
    }

    .btn-bulk-delete:hover {
        background: #ef4444 !important;
        color: #ffffff !important;
    }

    .btn-bulk-clear {
        background: rgba(255, 255, 255, 0.1) !important;
        color: #cbd5e1 !important;
        border: 1px solid rgba(255, 255, 255, 0.2) !important;
    }

    .btn-bulk-clear:hover {
        background: rgba(255, 255, 255, 0.2) !important;
        color: #ffffff !important;
    }
</style>
@endsection

@section('content')
    <div class="container-fluid" style="padding-top: 10px;">
        <div class="row clearfix">
            <div class="col-lg-12">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    </div>
                @endif

                <div class="card">
                    <div class="header">
                        <h2>
                            <div class="header-icon"><i class="fas fa-file-alt"></i></div>
                            <div>
                                <strong>{{ $companyName ?? $company_name }}</strong> Reports
                                <small>Submitted reports and system records for {{ $companyName ?? $company_name }}</small>
                            </div>
                        </h2>
                        <div class="d-flex align-items-center" style="gap: 8px;">
                            <div class="dropdown">
                                <button class="btn btn-premium btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fas fa-download"></i> {{ __('message.export') }}
                                </button>
                                <div class="dropdown-menu dropdown-menu-right shadow border-0" style="min-width: 170px; border-radius: 12px;">
                                    <a class="dropdown-item" href="{{ route('super_admin.reports.export_list', array_merge(['company_name' => $companyName ?? $company_name, 'type' => 'pdf'], request()->all())) }}">
                                        <i class="fas fa-file-pdf text-danger mr-2"></i> PDF
                                    </a>
                                    <a class="dropdown-item" href="{{ route('super_admin.reports.export_list', array_merge(['company_name' => $companyName ?? $company_name, 'type' => 'csv'], request()->all())) }}">
                                        <i class="fas fa-file-csv text-info mr-2"></i> CSV
                                    </a>
                                    <a class="dropdown-item" href="{{ route('super_admin.reports.export_list', array_merge(['company_name' => $companyName ?? $company_name, 'type' => 'excel'], request()->all())) }}">
                                        <i class="fas fa-file-excel text-success mr-2"></i> Excel
                                    </a>
                                </div>
                            </div>
                            <a href="{{ route('super_admin.reports.index') }}" class="btn btn-default btn-sm">
                                <i class="fas fa-arrow-left"></i> {{ __('message.back') }}
                            </a>
                        </div>
                    </div>

                    <!-- Column-Specific Filters -->
                    <div class="body pb-2">
                        <form id="filterForm" action="{{ route('super_admin.reports.show', $companyName ?? $company_name) }}" method="GET">
                            <div class="row">
                                <div class="col-md-3 mb-2">
                                    <label class="font-weight-bold small text-muted">REPORT TYPE</label>
                                    <select class="form-control form-control-sm" name="report_type">
                                        <option value="">All Report Types</option>
                                        @foreach($report_types as $type)
                                            <option value="{{ $type }}" {{ request('report_type') == $type ? 'selected' : '' }}>
                                                {{ ucwords(str_replace('_', ' ', $type)) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label class="font-weight-bold small text-muted">START DATE</label>
                                    <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date') }}">
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label class="font-weight-bold small text-muted">END DATE</label>
                                    <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date') }}">
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label class="font-weight-bold small text-muted">STATUS</label>
                                    <select class="form-control form-control-sm" name="status">
                                        <option value="">All Statuses</option>
                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="replied" {{ request('status') == 'replied' ? 'selected' : '' }}>Replied</option>
                                    </select>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="body">
                        <!-- Bulk Selection Action Bar -->
                        <div class="bulk-action-bar" id="bulkActionBar">
                            <div class="d-flex align-items-center" style="gap: 10px;">
                                <span class="bulk-count-badge">
                                    <i class="fas fa-check-square mr-1"></i> <span id="selectedCount">0</span> Selected
                                </span>
                                <button type="button" class="btn btn-bulk btn-bulk-clear" id="clearSelectionBtn">
                                    <i class="fas fa-times"></i> Clear
                                </button>
                            </div>
                            <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                                <div class="dropdown d-inline-block">
                                    <button type="button" class="btn btn-bulk btn-bulk-download dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fas fa-download"></i> Download
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-right shadow border-0" style="border-radius: 10px; min-width: 170px;">
                                        <a href="#" class="dropdown-item bulk-download-trigger" data-type="pdf">
                                            <i class="fas fa-file-pdf text-danger mr-2"></i> Download PDF
                                        </a>
                                        <a href="#" class="dropdown-item bulk-download-trigger" data-type="csv">
                                            <i class="fas fa-file-csv text-info mr-2"></i> Download CSV
                                        </a>
                                        <a href="#" class="dropdown-item bulk-download-trigger" data-type="excel">
                                            <i class="fas fa-file-excel text-success mr-2"></i> Download Excel
                                        </a>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-bulk btn-bulk-delete" id="bulkDeleteBtn">
                                    <i class="fas fa-trash-alt"></i> Delete
                                </button>
                            </div>
                        </div>

                        <form id="bulkDeleteForm" action="{{ route('super_admin.reports.bulk_destroy') }}" method="POST" style="display: none;">
                            @csrf
                            <div id="bulkDeleteInputs"></div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover js-exportable reports-list-table">
                                <thead>
                                    <tr>
                                        <th style="width: 45px; text-align: center;" data-orderable="false">
                                            <input type="checkbox" id="selectAllRows" class="bulk-checkbox" title="Select All">
                                        </th>
                                        <th>Report Name</th>
                                        <th>Reference No</th>
                                        <th>Submission Date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($reports as $report)
                                    <tr>
                                        <td class="text-center">
                                            <input type="checkbox" class="bulk-checkbox row-select-checkbox" value="{{ $report->id }}">
                                        </td>
                                        <td>
                                            <span class="font-weight-bold">{{ ucwords(str_replace('_', ' ', $report->report_type)) }} Report</span>
                                        </td>
                                        <td>#{{ $report->reference_no }}</td>
                                        <td>{{ $report->created_at->format('M d, Y') }} <small class="text-muted">{{ $report->created_at->format('h:i A') }}</small></td>
                                        <td>
                                            <span class="status-pill-admin {{ $report->reply ? 'spa-approved' : 'spa-pending' }}">
                                                {{ $report->reply ? 'Replied' : 'Pending' }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center" style="gap: 5px;">
                                                <a href="{{ route('super_admin.reports.detail', $report->id) }}" class="btn-action-admin btn-admin-view" title="Detail">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <button type="button" class="btn-action-admin btn-admin-danger" title="Delete" onclick="if(confirm('Are you sure you want to delete report #{{ $report->reference_no }}?')) { document.getElementById('delete-report-{{ $report->id }}').submit(); }">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                                <form id="delete-report-{{ $report->id }}" action="{{ route('super_admin.reports.destroy', $report->id) }}" method="POST" style="display: none;">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">No reports found for this bureau.</td>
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
@endsection
