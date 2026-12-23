@extends('layouts.super')

@section('title', __('message.company_requests'))

@section('breadcrumb')
    <span class="bc-active">{{ __('message.company_requests') }}</span>
@endsection

@section('css')
<style>
    .company-badge {
        display: inline-block;
        padding: 5px 12px;
        background: #fef3c7;
        color: #92400e;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .bureau-logo-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        overflow: hidden;
        background: #f1f5f9;
        border: 1.5px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .bureau-logo-circle img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 3px;
        background: #ffffff;
    }

    .bureau-logo-circle span {
        font-weight: 700;
        color: #6c757d;
        font-size: 16px;
    }

    .auth-photo-thumb {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        object-fit: cover;
        cursor: pointer;
        transition: all 0.2s ease;
        border: 2px solid #e2e8f0;
    }

    .auth-photo-thumb:hover {
        transform: scale(1.1);
        border-color: #facc15;
    }

    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #94a3b8;
    }

    .empty-state i {
        font-size: 40px;
        margin-bottom: 10px;
        opacity: 0.5;
    }

    /* Compact Header Export Button */
    .export-dropdown-wrapper {
        position: relative;
        display: inline-block;
    }

    .btn-header-export {
        padding: 9px 18px !important;
        font-size: 12px !important;
        border-radius: 10px !important;
    }

    .export-dropdown-menu {
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }

    .export-option:hover {
        background-color: #f8fafc !important;
        color: #0f172a !important;
    }

    /* Ensure modal textarea renders full height */
    textarea.form-control {
        height: auto !important;
        padding: 12px 16px !important;
    }

    /* Image Modal */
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

    .btn-bulk-edit {
        background: rgba(245, 158, 11, 0.18) !important;
        color: #fbbf24 !important;
        border: 1px solid rgba(245, 158, 11, 0.4) !important;
    }

    .btn-bulk-edit:hover:not(:disabled) {
        background: #f59e0b !important;
        color: #0f172a !important;
    }

    .btn-bulk-edit:disabled {
        opacity: 0.45;
        cursor: not-allowed !important;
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

    /* Keep table stable and fit cleanly without shifting or jumping */
    .requests-data-table thead th,
    .requests-data-table tbody td {
        padding: 12px 10px !important;
        font-size: 13px !important;
    }

    .requests-data-table tbody tr:hover {
        transform: none !important;
    }

    .requests-data-table td .btn-action-admin {
        width: 32px !important;
        height: 32px !important;
        border-radius: 9px !important;
        margin: 0 2px !important;
    }

    .requests-data-table td .btn-action-admin i {
        font-size: 13px !important;
    }
</style>
@endsection

@section('content')
    <div class="container-fluid" style="padding-top: 10px;">
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            <div class="header-icon"><i class="fas fa-building"></i></div>
                            <div>
                                <strong>{{ __('message.all_bureau_registration') }}</strong> {{ __('message.requests') }}
                                <small>{{ __('message.manage_bureau_requests') }}</small>
                            </div>
                        </h2>
                        <div class="header-actions">
                            <div class="export-dropdown-wrapper">
                                <button type="button" class="btn btn-premium btn-sm btn-header-export" id="exportBtn">
                                    <i class="fas fa-download"></i> {{ strtoupper(__('message.export')) }} <i class="fas fa-chevron-down ml-1"></i>
                                </button>
                                <div class="export-dropdown-menu" id="exportMenu" style="display: none; position: absolute; top: 100%; right: 0; background: white; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); min-width: 205px; z-index: 1000; margin-top: 6px;">
                                    <div class="dropdown-header" style="background: #f8fafc; color: #64748b; font-weight: 700; font-size: 11px; text-transform: uppercase; letter-spacing: 0.6px; padding: 10px 18px; border-bottom: 1px solid #e5e7eb;">Export Options</div>
                                    <a href="#" class="export-option" data-type="copy" style="display: block; padding: 11px 18px; color: #334155; font-size: 13px; text-decoration: none;"><i class="fas fa-copy text-info mr-2"></i> Copy to Clipboard</a>
                                    <a href="#" class="export-option" data-type="csv" style="display: block; padding: 11px 18px; color: #334155; font-size: 13px; text-decoration: none;"><i class="fas fa-file-csv text-success mr-2"></i> Export as CSV</a>
                                    <a href="#" class="export-option" data-type="excel" style="display: block; padding: 11px 18px; color: #334155; font-size: 13px; text-decoration: none;"><i class="fas fa-file-excel text-success mr-2"></i> Export as Excel</a>
                                    <a href="#" class="export-option" data-type="pdf" style="display: block; padding: 11px 18px; color: #334155; font-size: 13px; text-decoration: none;"><i class="fas fa-file-pdf text-danger mr-2"></i> Export as PDF</a>
                                    <a href="#" class="export-option" data-type="print" style="display: block; padding: 11px 18px; color: #334155; font-size: 13px; text-decoration: none;"><i class="fas fa-print text-secondary mr-2"></i> Print Table</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Column-Specific Filters -->
                    <div class="body pb-2">
                        <form method="GET" action="{{ route('super_admin.requests.index') }}" id="filterForm">
                            <div class="row">
                                <div class="col-md-3 mb-2">
                                    <label class="font-weight-bold small text-muted">{{ strtoupper(__('message.admin_name')) }}</label>
                                    <input type="text" name="name" class="form-control form-control-sm" placeholder="Filter by admin name..." value="{{ request('name') }}">
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label class="font-weight-bold small text-muted">{{ strtoupper(__('message.email')) }}</label>
                                    <input type="text" name="email" class="form-control form-control-sm" placeholder="Filter by email..." value="{{ request('email') }}">
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label class="font-weight-bold small text-muted">{{ strtoupper(__('message.company')) }}</label>
                                    <input type="text" name="company" class="form-control form-control-sm" placeholder="Filter by bureau..." value="{{ request('company') }}">
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label class="font-weight-bold small text-muted">{{ strtoupper(__('message.status')) }}</label>
                                    <select name="status" class="form-control form-control-sm">
                                        <option value="">All Statuses</option>
                                        <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="Approved" {{ request('status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                                        <option value="Completed" {{ request('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="Rejected" {{ request('status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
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
                                <div class="col-md-3 mb-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary btn-sm btn-block" style="border-radius: 6px;">
                                        <i class="fas fa-search"></i> FILTER
                                    </button>
                                    @if(request()->hasAny(['name', 'email', 'company', 'status', 'start_date', 'end_date', 'date']))
                                        <a href="{{ route('super_admin.requests.index') }}" class="btn btn-secondary btn-sm ml-1" style="border-radius: 6px;" title="Clear Filters">
                                            <i class="fas fa-redo"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </form>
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
                                <button type="button" class="btn btn-bulk btn-bulk-edit" id="bulkEditBtn">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <div class="dropdown d-inline-block">
                                    <button type="button" class="btn btn-bulk btn-bulk-download dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fas fa-download"></i> Download
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-right shadow border-0" style="border-radius: 10px; min-width: 170px;">
                                        <a href="#" class="dropdown-item bulk-download-trigger" data-type="pdf">
                                            <i class="fas fa-file-pdf text-danger mr-2"></i> Download PDF
                                        </a>
                                        <a href="#" class="dropdown-item bulk-download-trigger" data-type="csv">
                                            <i class="fas fa-file-csv text-success mr-2"></i> Download CSV
                                        </a>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-bulk btn-bulk-delete" id="bulkDeleteBtn">
                                    <i class="fas fa-trash-alt"></i> Delete
                                </button>
                            </div>
                        </div>

                        <form id="bulkDeleteForm" action="{{ route('super_admin.requests.bulk_destroy') }}" method="POST" style="display: none;">
                            @csrf
                            <div id="bulkDeleteInputs"></div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover js-exportable requests-data-table">
                                <thead>
                                    <tr>
                                        <th style="width: 4%; text-align: center;" data-orderable="false">
                                            <input type="checkbox" id="selectAllRows" class="bulk-checkbox" title="Select All">
                                        </th>
                                        <th style="width: 5%;">#</th>
                                        <th style="width: 8%;">Logo</th>
                                        <th style="width: 15%;">{{ __('message.admin_name') }}</th>
                                        <th style="width: 18%;">{{ __('message.email') }}</th>
                                        <th style="width: 14%;">{{ __('message.company') }}</th>
                                        <th style="width: 10%;">Auth Document</th>
                                        <th style="width: 9%;">{{ __('message.status') }}</th>
                                        <th style="width: 9%;">{{ __('message.created_date') }}</th>
                                        <th style="width: 8%;">{{ __('message.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($requests as $req)
                                    <tr>
                                        <td class="text-center">
                                            <input type="checkbox"
                                                   class="bulk-checkbox row-select-checkbox"
                                                   value="{{ $req->id }}"
                                                   data-edit-url="{{ $req->status === 'Approved' ? route('super_admin.requests.complete', $req->id) : route('super_admin.requests.show', $req->id) }}">
                                        </td>
                                        <td>{{ $loop->iteration + ($requests->currentPage() - 1) * $requests->perPage() }}</td>
                                        <td>
                                            @php
                                                $logoUrl = $companyLogos[strtolower($req->company_name ?? '')] ?? null;
                                            @endphp
                                            <div class="bureau-logo-circle" title="{{ $req->company_name }}">
                                                @if($logoUrl)
                                                    <img src="{{ $logoUrl }}" alt="{{ $req->company_name }}">
                                                @else
                                                    <span>{{ strtoupper(substr($req->company_name ?: $req->admin_name, 0, 1)) }}</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="font-weight-bold text-dark">{{ $req->admin_name }}</td>
                                        <td>{{ $req->company_email }}</td>
                                        <td>
                                            @if($req->company_name)
                                                <span class="company-badge">{{ $req->company_name }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($req->auth_document)
                                                @php
                                                    $extension = strtolower(pathinfo($req->auth_document, PATHINFO_EXTENSION));
                                                @endphp
                                                @if($extension == 'pdf')
                                                    <a href="{{ route('request.view_doc', $req->auth_document) }}" target="_blank" class="status-pill-admin spa-danger" title="View PDF">
                                                        <i class="fas fa-file-pdf"></i> PDF
                                                    </a>
                                                @else
                                                    <img src="{{ route('request.view_doc', $req->auth_document) }}" alt="Auth Photo" class="auth-photo-thumb" onclick="openImageModal(this.src)">
                                                @endif
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($req->status === 'Approved')
                                                <span class="status-pill-admin spa-approved">Approved</span>
                                            @elseif($req->status === 'Rejected')
                                                <span class="status-pill-admin spa-danger">Rejected</span>
                                            @elseif($req->status === 'Completed')
                                                <span class="status-pill-admin spa-info">Completed</span>
                                            @else
                                                <span class="status-pill-admin spa-pending">Pending</span>
                                            @endif
                                        </td>
                                        <td data-order="{{ $req->created_at->timestamp }}">{{ $req->created_at->format('d M Y') }}</td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center" style="gap: 5px;">
                                                <a href="{{ route('super_admin.requests.show', $req->id) }}" class="btn-action-admin btn-admin-view" title="{{ __('message.details') }}">
                                                    <i class="fas fa-eye"></i>
                                                </a>

                                                @if($req->status === 'Pending')
                                                    <a href="#" class="btn-action-admin btn-admin-success" onclick="event.preventDefault(); document.getElementById('approve-form-{{ $req->id }}').submit();" title="Approve">
                                                        <i class="fas fa-check"></i>
                                                    </a>
                                                    <form id="approve-form-{{ $req->id }}" action="{{ route('super_admin.requests.approve', $req->id) }}" method="POST" style="display: none;">
                                                        @csrf
                                                    </form>

                                                    <button type="button" class="btn-action-admin btn-admin-danger" onclick="handleReject({{ $req->id }}, '{{ addslashes($req->company_name) }}')" title="Reject">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                @elseif($req->status === 'Approved')
                                                    <a href="{{ route('super_admin.requests.complete', $req->id) }}" class="btn-action-admin btn-admin-edit" title="Create Bureau Account">
                                                        <i class="fas fa-flag"></i>
                                                    </a>
                                                @endif

                                                <form action="{{ route('super_admin.requests.destroy', $req->id) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('{{ __('message.delete_confirm') }}')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-action-admin btn-admin-danger" title="{{ __('message.delete') }}">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="10">
                                            <div class="empty-state">
                                                <i class="fas fa-building"></i>
                                                <p class="mb-0">{{ __('message.no_requests_found') }}</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-center mt-3">
                            {{ $requests->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reject Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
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

$(document).ready(function() {
    $('#exportBtn').click(function(e) {
        e.preventDefault();
        e.stopPropagation();
        var menu = $('#exportMenu');
        if (menu.is(':visible')) {
            menu.fadeOut(200);
        } else {
            $('.export-dropdown-menu').fadeOut(200);
            menu.fadeIn(200);
        }
    });

    $(document).click(function(e) {
        if (!$(e.target).closest('.export-dropdown-wrapper').length) {
            $('.export-dropdown-menu').fadeOut(200);
        }
    });

    $('.export-option').click(function(e) {
        e.preventDefault();
        var type = $(this).data('type');
        $('#exportMenu').fadeOut(200);

        var btn = $('#exportBtn');
        var originalText = btn.html();
        btn.html('<i class="fas fa-spinner fa-spin"></i> PROCESSING...');
        btn.prop('disabled', true);

        setTimeout(function() {
            switch(type) {
                case 'copy':
                    copyTableToClipboard();
                    break;
                case 'csv':
                    exportTableToCSV('bureau_requests.csv');
                    break;
                case 'excel':
                    exportTableToExcel('bureau_requests.xlsx');
                    break;
                case 'pdf':
                    window.print();
                    break;
                case 'print':
                    printTable();
                    break;
            }

            setTimeout(function() {
                btn.html(originalText);
                btn.prop('disabled', false);
            }, 1000);
        }, 500);
    });

    function getCleanTableClone() {
        var table = document.querySelector('.requests-data-table').cloneNode(true);
        table.querySelectorAll('th:first-child, td:first-child, th:last-child, td:last-child').forEach(cell => cell.remove());
        return table;
    }

    function copyTableToClipboard() {
        try {
            var table = document.querySelector('.requests-data-table');
            var range = document.createRange();
            range.selectNode(table);
            window.getSelection().removeAllRanges();
            window.getSelection().addRange(range);
            document.execCommand('copy');
            window.getSelection().removeAllRanges();
            showToast('Table copied to clipboard!', 'success');
        } catch(e) {
            showToast('Error copying table', 'error');
        }
    }

    function exportTableToCSV(filename) {
        try {
            var tableClone = getCleanTableClone();
            var csv = [];
            var rows = tableClone.querySelectorAll("tr");
            for (var i = 0; i < rows.length; i++) {
                var row = [], cols = rows[i].querySelectorAll("td, th");
                for (var j = 0; j < cols.length; j++) {
                    var cellText = cols[j].innerText.trim().replace(/"/g, '""');
                    row.push('"' + cellText + '"');
                }
                csv.push(row.join(","));
            }
            downloadCSV(csv.join("\n"), filename);
            showToast('CSV file downloaded successfully!', 'success');
        } catch(e) {
            showToast('Error exporting CSV file', 'error');
        }
    }

    function downloadCSV(csv, filename) {
        var csvFile = new Blob([csv], {type: "text/csv"});
        var downloadLink = document.createElement("a");
        downloadLink.download = filename;
        downloadLink.href = window.URL.createObjectURL(csvFile);
        downloadLink.style.display = "none";
        document.body.appendChild(downloadLink);
        downloadLink.click();
        document.body.removeChild(downloadLink);
    }

    function exportTableToExcel(filename) {
        try {
            var tableClone = getCleanTableClone();
            var html = tableClone.outerHTML;
            var url = 'data:application/vnd.ms-excel,' + encodeURIComponent(html);
            var downloadLink = document.createElement("a");
            document.body.appendChild(downloadLink);
            downloadLink.href = url;
            downloadLink.download = filename;
            downloadLink.click();
            document.body.removeChild(downloadLink);
            showToast('Excel file downloaded successfully!', 'success');
        } catch(e) {
            showToast('Error exporting Excel file', 'error');
        }
    }

    function printTable() {
        try {
            var printWindow = window.open('', '', 'height=600,width=800');
            var tableClone = getCleanTableClone();
            printWindow.document.write(`
                <html>
                <head>
                    <title>Bureau Requests</title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 20px; }
                        h2 { color: #0f172a; }
                        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
                        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                        th { background-color: #f2f2f2; font-weight: bold; }
                        tr:nth-child(even) { background-color: #f9f9f9; }
                    </style>
                </head>
                <body>
                    <h2>All Bureau Registration Requests</h2>
                    ${tableClone.outerHTML}
                </body>
                </html>
            `);
            printWindow.document.close();
            printWindow.print();
            showToast('Print dialog opened!', 'info');
        } catch(e) {
            showToast('Error opening print dialog', 'error');
        }
    }

    function showToast(message, type) {
        var alertClass = type === 'success' ? 'alert-success' : (type === 'error' ? 'alert-danger' : 'alert-info');
        var toast = $(`
            <div class="alert ${alertClass} alert-dismissible fade show" style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
                <strong>${message}</strong>
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        `);
        $('body').append(toast);
        setTimeout(function() {
            toast.alert('close');
        }, 3000);
    }

    // Bulk Selection Bar Logic
    const selectAll = document.getElementById('selectAllRows');
    const getRowCheckboxes = () => Array.from(document.querySelectorAll('.row-select-checkbox'));
    const bar = document.getElementById('bulkActionBar');
    const countEl = document.getElementById('selectedCount');
    const editBtn = document.getElementById('bulkEditBtn');
    const deleteBtn = document.getElementById('bulkDeleteBtn');
    const clearBtn = document.getElementById('clearSelectionBtn');

    function updateBulkBar() {
        const all = getRowCheckboxes();
        const checked = all.filter(cb => cb.checked);
        all.forEach(cb => cb.closest('tr')?.classList.toggle('row-selected', cb.checked));

        if (selectAll) {
            selectAll.checked = all.length > 0 && checked.length === all.length;
            selectAll.indeterminate = checked.length > 0 && checked.length < all.length;
        }

        if (checked.length > 0) {
            bar.classList.add('show');
            countEl.textContent = checked.length;
            editBtn.disabled = checked.length !== 1;
            editBtn.title = checked.length === 1 ? 'Open / Edit selected request' : 'Select a single request to edit';
        } else {
            bar.classList.remove('show');
            countEl.textContent = '0';
        }
    }

    if (selectAll) {
        selectAll.addEventListener('change', function() {
            getRowCheckboxes().forEach(cb => { cb.checked = selectAll.checked; });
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
            getRowCheckboxes().forEach(cb => { cb.checked = false; });
            updateBulkBar();
        });
    }

    if (editBtn) {
        editBtn.addEventListener('click', function() {
            const checked = getRowCheckboxes().filter(cb => cb.checked);
            if (checked.length === 1) {
                window.location.href = checked[0].dataset.editUrl;
            }
        });
    }

    document.querySelectorAll('.bulk-download-trigger').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const checked = getRowCheckboxes().filter(cb => cb.checked);
            if (!checked.length) return;
            const ids = checked.map(cb => cb.value).join(',');
            const type = this.dataset.type || 'pdf';
            window.location.href = "{{ route('super_admin.requests.bulk_export') }}?type=" + encodeURIComponent(type) + "&ids=" + encodeURIComponent(ids);
        });
    });

    if (deleteBtn) {
        deleteBtn.addEventListener('click', function() {
            const checked = getRowCheckboxes().filter(cb => cb.checked);
            if (!checked.length) return;
            if (!confirm('Are you sure you want to delete ' + checked.length + ' selected bureau request(s)?')) return;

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
