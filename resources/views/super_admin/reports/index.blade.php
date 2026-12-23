@extends('layouts.super')

@section('title', __('Admin Reports'))

@section('breadcrumb')
    <span class="bc-active">{{ __('Reports') }}</span>
@endsection

@push('css')
<style>
    .report-bureau-card {
        border: none !important;
        border-radius: 18px !important;
        transition: all 0.25s ease;
        overflow: hidden !important;
        background: #E8DCCA !important;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.06) !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: flex-start !important;
        padding-top: 32px !important;
        position: relative !important;
    }

    .report-bureau-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 28px rgba(0, 0, 0, 0.12) !important;
    }

    .report-bureau-card .pw_icon {
        width: 84px;
        height: 84px;
        margin: 0 auto !important;
        background: rgba(255, 255, 255, 0.72);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.25s ease;
        overflow: hidden;
        border: 2px solid rgba(255, 255, 255, 0.9);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
        flex-shrink: 0;
    }

    .report-bureau-card .pw_icon.has-logo {
        background: #ffffff;
        padding: 8px;
    }

    .report-bureau-card:hover .pw_icon {
        background: #ffffff;
        transform: scale(1.06);
    }

    .report-bureau-card .pw_icon img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .report-bureau-card .pw_icon i {
        font-size: 30px;
        color: #5D4037;
    }

    .report-bureau-card .pw_content {
        padding: 20px 24px 26px;
        text-align: center;
        width: 100%;
    }

    .report-bureau-card .pw_header h6 {
        font-size: 18px;
        font-weight: 800;
        color: #3E2723;
        margin-bottom: 4px;
        text-transform: capitalize;
    }

    .report-bureau-card .pw_header small {
        font-size: 12.5px;
        color: #5D4037;
        font-weight: 600;
    }

    .btn-report-view {
        padding: 9px 24px !important;
        border-radius: 30px !important;
        font-weight: 700 !important;
        font-size: 12.5px !important;
        text-transform: uppercase;
        letter-spacing: 0.7px;
    }

    .card-badge {
        position: absolute;
        top: 14px;
        right: 14px;
        background: #ef4444;
        color: #ffffff;
        min-width: 28px;
        height: 28px;
        padding: 0 7px;
        border-radius: 999px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 800;
        box-shadow: 0 4px 10px rgba(239, 68, 68, 0.4);
        z-index: 10;
    }

    /* Generated Reports Selection & Bulk Action Bar (Matches Manage Admin) */
    .generated-reports-card {
        overflow: visible !important;
    }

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

    .reports-data-table thead th,
    .reports-data-table tbody td {
        padding: 12px 10px !important;
        font-size: 13px !important;
    }

    .reports-data-table tbody tr:hover {
        transform: none !important;
    }

    .reports-data-table td .btn-action-admin {
        width: 32px !important;
        height: 32px !important;
        border-radius: 9px !important;
        margin: 0 2px !important;
    }
</style>
@endpush

@section('content')
<div class="container-fluid" style="padding-top: 10px;">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
    @endif

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('super_admin.reports.create') }}" class="btn btn-premium btn-sm">
            <i class="fas fa-plus"></i> Generate System Report
        </a>
    </div>

    <div class="row clearfix">
        @forelse($companies as $company)
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="card project_widget report-bureau-card h-100">
                    @if($company->pending > 0)
                        <div class="card-badge" title="{{ $company->pending }} Pending Replies">{{ $company->pending }}</div>
                    @endif

                    <div class="pw_icon {{ !empty($company->logo_url) ? 'has-logo' : '' }}">
                        @if(!empty($company->logo_url))
                            <img src="{{ $company->logo_url }}" alt="{{ $company->company_name }}">
                        @else
                            <i class="fas fa-building"></i>
                        @endif
                    </div>

                    <div class="pw_content">
                        <div class="pw_header mb-3">
                            <h6>{{ $company->company_name }}</h6>
                            <small>{{ $company->admin_name ?? 'Submitted Bureau Reports' }}</small>
                        </div>

                        <div class="pw_meta mb-3">
                            <div class="d-flex justify-content-around text-center mt-2">
                                <div title="Total Submitted Reports">
                                    <i class="fas fa-layer-group text-muted"></i>
                                    <span class="d-block font-weight-bold text-dark">{{ $company->total }}</span>
                                    <small class="text-muted" style="font-size: 11px;">Total</small>
                                </div>
                                <div title="Pending Replies">
                                    <i class="fas fa-exclamation-circle text-danger"></i>
                                    <span class="d-block font-weight-bold text-danger">{{ $company->pending }}</span>
                                    <small class="text-muted" style="font-size: 11px;">Pending</small>
                                </div>
                            </div>
                        </div>

                        <div class="pw_meta">
                            <a href="{{ route('super_admin.reports.show', $company->company_name) }}" class="btn btn-premium btn-sm btn-report-view">View Reports</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="body text-center py-4">
                        <i class="fas fa-building fa-2x text-muted mb-2"></i>
                        <h5 class="mb-0">No bureau reports submitted yet.</h5>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <div class="row mt-2">
        <div class="col-12">
            <div class="card generated-reports-card">
                <div class="header">
                    <h2>
                        <div class="header-icon"><i class="fas fa-file-alt"></i></div>
                        <div>
                            <strong>My Generated</strong> System Reports
                            <small>Select reports to download (PDF, CSV, Excel) or delete</small>
                        </div>
                    </h2>
                    <a href="{{ route('super_admin.reports.create') }}" class="btn btn-premium btn-sm">
                        <i class="fas fa-plus"></i> New Report
                    </a>
                </div>
                <div class="body">
                    <!-- Bulk Selection Action Bar (Manage Admin Pattern) -->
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

                    <form id="bulkDeleteForm" action="{{ route('super_admin.reports.saved.bulk_destroy') }}" method="POST" style="display: none;">
                        @csrf
                        <div id="bulkDeleteInputs"></div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover js-exportable reports-data-table">
                            <thead>
                                <tr>
                                    <th style="width: 45px; text-align: center;" data-orderable="false">
                                        <input type="checkbox" id="selectAllRows" class="bulk-checkbox" title="Select All">
                                    </th>
                                    <th>#</th>
                                    <th>Reference No</th>
                                    <th>Title</th>
                                    <th>Format</th>
                                    <th>Generated Date</th>
                                    <th style="width: 150px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($myReports ?? [] as $rep)
                                    @php
                                        $repFilters = is_string($rep->filters) ? json_decode($rep->filters, true) : ($rep->filters ?? []);
                                        $repFmt = $repFilters['presentation_format'] ?? 'table';
                                    @endphp
                                    <tr>
                                        <td class="text-center">
                                            <input type="checkbox" class="bulk-checkbox row-select-checkbox" value="{{ $rep->id }}">
                                        </td>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><strong>#{{ $rep->reference_no }}</strong></td>
                                        <td class="font-weight-bold text-dark">{{ $rep->title }}</td>
                                        <td>
                                            <span class="badge {{ $repFmt === 'letter' ? 'badge-info' : 'badge-secondary' }}">
                                                {{ $repFmt === 'letter' ? 'Description' : 'Table' }}
                                            </span>
                                        </td>
                                        <td>{{ $rep->created_at ? $rep->created_at->format('M d, Y h:i A') : '-' }}</td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center" style="gap: 4px;">
                                                <a href="{{ route('super_admin.reports.show_saved', $rep->id) }}" class="btn-action-admin btn-admin-view" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('super_admin.reports.download_saved', ['id' => $rep->id, 'format' => $repFmt, 'type' => 'pdf']) }}" class="btn-action-admin btn-admin-edit" title="Download PDF">
                                                    <i class="fas fa-download"></i>
                                                </a>
                                                <button type="button" class="btn-action-admin btn-admin-danger" title="Delete" onclick="if(confirm('Are you sure you want to delete this generated report?')) { document.getElementById('delete-saved-report-{{ $rep->id }}').submit(); }">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                                <form id="delete-saved-report-{{ $rep->id }}" action="{{ route('super_admin.reports.saved.destroy', $rep->id) }}" method="POST" style="display: none;">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="empty-state-row">
                                        <td colspan="7" class="text-center py-4 text-muted">You haven't generated any system reports yet.</td>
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

@section('javascript')
<script>
document.addEventListener('DOMContentLoaded', function() {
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
            window.location.href = "{{ route('super_admin.reports.saved.bulk_export') }}?type=" + encodeURIComponent(type) + "&ids=" + encodeURIComponent(ids);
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
