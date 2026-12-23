@extends('layouts.super')

@section('title', __('message.complaints_messages'))

@section('breadcrumb')
    <span class="bc-active">{{ __('message.complaints') }}</span>
@endsection

@section('css')
<style>
    .avtar-pic {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 14px;
        flex-shrink: 0;
    }

    .nav-tabs-uniform {
        border-bottom: 2px solid #f1f5f9;
        margin-bottom: 20px;
    }

    .nav-tabs-uniform .nav-link {
        border: none;
        border-bottom: 3px solid transparent;
        color: #64748b;
        font-weight: 700;
        font-size: 13px;
        padding: 10px 20px;
    }

    .nav-tabs-uniform .nav-link.active {
        color: #0f172a;
        border-bottom-color: #facc15;
        background: transparent;
    }

    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #94a3b8;
    }

    .card {
        overflow: visible !important;
    }

    .complaints-data-table tbody tr:hover {
        transform: none !important;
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
</style>
@endsection

@section('content')
    <div class="container-fluid" style="padding-top: 10px;">
        @include('layouts.msg')

        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            <div class="header-icon"><i class="fas fa-exclamation-circle"></i></div>
                            <div>
                                <strong>{{ __('message.all_system_complaints') }}</strong>
                                <small>{{ __('message.track_manage_complaints') }}</small>
                            </div>
                        </h2>
                        <a href="{{ route('super_admin.complaints.create') }}" class="btn btn-premium btn-sm">
                            <i class="fas fa-paper-plane"></i> {{ __('message.send_message') }}
                        </a>
                    </div>

                    <!-- Column-Specific Filters -->
                    <div class="body pb-2">
                        <form action="{{ route('super_admin.complaints.index') }}" method="GET" id="filterForm">
                            <div class="row">
                                <div class="col-md-3 mb-2">
                                    <label class="font-weight-bold small text-muted">{{ strtoupper(__('message.search')) }}</label>
                                    <input type="text" name="search" class="form-control form-control-sm" placeholder="{{ __('message.search_company_admin') ?? 'Search Bureau or Admin...' }}" value="{{ request('search') }}">
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label class="font-weight-bold small text-muted">{{ strtoupper(__('message.status')) }}</label>
                                    <select name="status" class="form-control form-control-sm">
                                        <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>{{ __('message.all_status') ?? 'All Status' }}</option>
                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                        <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Resolved</option>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label class="font-weight-bold small text-muted">{{ strtoupper(__('message.date')) }}</label>
                                    <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}">
                                </div>
                                <div class="col-md-3 mb-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary btn-sm btn-block" style="border-radius: 6px;">
                                        <i class="fas fa-search"></i> FILTER
                                    </button>
                                    @if(request()->hasAny(['search', 'status', 'date']) && (request('search') || (request('status') && request('status') !== 'all') || request('date')))
                                        <a href="{{ route('super_admin.complaints.index') }}" class="btn btn-secondary btn-sm ml-1" style="border-radius: 6px;" title="Clear Filters">
                                            <i class="fas fa-redo"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="body">
                        <ul class="nav nav-tabs nav-tabs-uniform" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#received" role="tab">
                                    <i class="fas fa-inbox mr-1"></i> Received Complaints ({{ $receivedComplaints->count() }})
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#sent" role="tab">
                                    <i class="fas fa-paper-plane mr-1"></i> Sent Messages ({{ $sentComplaints->count() }})
                                </a>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <!-- Received Complaints -->
                            <div role="tabpanel" class="tab-pane fade show active" id="received">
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

                                <form id="bulkDeleteForm" action="{{ route('super_admin.complaints.bulk_destroy') }}" method="POST" style="display: none;">
                                    @csrf
                                    <div id="bulkDeleteInputs"></div>
                                </form>

                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover js-exportable complaints-data-table">
                                        <thead>
                                            <tr>
                                                <th style="width: 44px; text-align: center;" data-orderable="false">
                                                    <input type="checkbox" id="selectAllRows" class="bulk-checkbox" title="Select All">
                                                </th>
                                                <th>{{ __('message.from') }}</th>
                                                <th>{{ __('message.company_name') }}</th>
                                                <th>{{ __('message.subject_message') ?? 'Subject & Context' }}</th>
                                                <th>{{ __('message.date') }}</th>
                                                <th>{{ __('message.priority') }}</th>
                                                <th>{{ __('message.status') }}</th>
                                                <th>{{ __('message.action') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($receivedComplaints as $complaint)
                                            <tr>
                                                <td class="text-center">
                                                    <input type="checkbox" class="bulk-checkbox row-select-checkbox" value="{{ $complaint->id }}">
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avtar-pic" style="background: {{ ['#3b82f6', '#10b981', '#f59e0b', '#ef4444'][$loop->index % 4] }};">
                                                            {{ strtoupper(substr($complaint->complainer->name ?? 'U', 0, 1)) }}
                                                        </div>
                                                        <div class="ml-2">
                                                            <p class="mb-0 font-weight-bold text-dark">{{ $complaint->complainer->name ?? 'Unknown' }}</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="status-pill-admin spa-dark">
                                                        <i class="fas fa-building"></i> {{ $complaint->complainer->company_name ?? 'N/A' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="font-weight-bold text-dark">{{ $complaint->subject }}</div>
                                                    <small class="text-muted">{{ Str::limit($complaint->message ?? '', 40) }}</small>
                                                </td>
                                                <td>
                                                    <div class="font-weight-bold">{{ $complaint->created_at->format('d M Y') }}</div>
                                                    <small class="text-muted">{{ $complaint->created_at->format('h:i A') }}</small>
                                                </td>
                                                <td>
                                                    @if($complaint->priority == 'high')
                                                        <span class="status-pill-admin spa-danger">{{ __('message.high') }}</span>
                                                    @elseif($complaint->priority == 'medium')
                                                        <span class="status-pill-admin spa-pending">{{ __('message.medium') }}</span>
                                                    @else
                                                        <span class="status-pill-admin spa-approved">{{ __('message.low') }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($complaint->status == 'pending')
                                                        <span class="status-pill-admin spa-pending">{{ __('message.pending') }}</span>
                                                    @elseif($complaint->status == 'in_progress')
                                                        <span class="status-pill-admin spa-info">{{ __('message.in_progress') }}</span>
                                                    @elseif($complaint->status == 'resolved')
                                                        <span class="status-pill-admin spa-approved">{{ __('message.resolved') }}</span>
                                                    @else
                                                        <span class="status-pill-admin spa-danger">{{ __('message.rejected') ?? 'Rejected' }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="d-flex justify-content-center align-items-center" style="gap: 5px;">
                                                        <a href="{{ route('super_admin.complaints.show', $complaint->id) }}" class="btn-action-admin btn-admin-view" title="{{ __('message.view') }}">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        @if($complaint->status !== 'resolved')
                                                        <form action="{{ route('super_admin.complaints.resolve', $complaint->id) }}" method="POST" class="d-inline m-0">
                                                            @csrf
                                                            <button type="submit" class="btn-action-admin btn-admin-success" title="{{ __('message.mark_as_resolved') }}">
                                                                <i class="fas fa-check"></i>
                                                            </button>
                                                        </form>
                                                        @endif
                                                        <form action="{{ route('super_admin.complaints.destroy', $complaint->id) }}" method="POST" onsubmit="return confirm('{{ __('message.delete_confirm') }}')" class="d-inline m-0">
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
                                                <td colspan="8">
                                                    <div class="empty-state">
                                                        <i class="fas fa-inbox fa-2x mb-2"></i>
                                                        <p class="mb-0">{{ __('message.no_complaints_found') }}</p>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Sent Complaints -->
                            <div role="tabpanel" class="tab-pane fade" id="sent">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover js-exportable">
                                        <thead>
                                            <tr>
                                                <th>{{ __('message.to_admin') }}</th>
                                                <th>{{ __('message.company_name') }}</th>
                                                <th>{{ __('message.message') }}</th>
                                                <th>{{ __('message.date') }}</th>
                                                <th>{{ __('message.action') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($sentComplaints as $complaint)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avtar-pic" style="background: #3b82f6;">
                                                            {{ strtoupper(substr($complaint->admin->name ?? 'A', 0, 1)) }}
                                                        </div>
                                                        <span class="ml-2 font-weight-bold text-dark">{{ $complaint->admin->name ?? 'Unknown' }}</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="status-pill-admin spa-dark">
                                                        <i class="fas fa-building"></i> {{ $complaint->admin->company_name ?? 'N/A' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="text-truncate d-inline-block" style="max-width: 250px;">
                                                        {{ $complaint->message }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="text-muted small">
                                                        <i class="far fa-clock mr-1"></i> {{ $complaint->created_at->format('M d, H:i') }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="d-flex justify-content-center align-items-center">
                                                        <a href="{{ route('super_admin.complaints.chat', $complaint->admin_id) }}" class="btn-action-admin btn-admin-view" title="{{ __('message.chat') }}">
                                                            <i class="fas fa-comments"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="5">
                                                    <div class="empty-state">
                                                        <i class="fas fa-paper-plane fa-2x mb-2"></i>
                                                        <p class="mb-0">{{ __('message.no_messages_sent') }}</p>
                                                    </div>
                                                </td>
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

    const checkboxes = () => Array.from(document.querySelectorAll('#received .row-select-checkbox'));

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
            window.location.href = "{{ route('super_admin.complaints.bulk_export') }}?type=" + encodeURIComponent(type) + "&ids=" + encodeURIComponent(ids);
        });
    });

    if (deleteBtn) {
        deleteBtn.addEventListener('click', function() {
            const checked = checkboxes().filter(cb => cb.checked);
            if (!checked.length) return;
            if (!confirm('Are you sure you want to delete ' + checked.length + ' selected complaint(s)?')) return;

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
