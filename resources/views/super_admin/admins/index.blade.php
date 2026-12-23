@extends('layouts.super')

@section('title', __('message.manage_admins'))

@section('breadcrumb')
    <span class="bc-active">{{ __('message.manage_admins') }}</span>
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
    .admins-data-table thead th,
    .admins-data-table tbody td {
        padding: 12px 10px !important;
        font-size: 13px !important;
    }

    .admins-data-table tbody tr:hover {
        transform: none !important;
    }

    .admins-data-table td .btn-action-admin {
        width: 32px !important;
        height: 32px !important;
        border-radius: 9px !important;
        margin: 0 2px !important;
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
                            <div class="header-icon"><i class="fas fa-user-shield"></i></div>
                            <div>
                                <strong>{{ __('message.registered') }}</strong> {{ __('message.admins') }}
                                <small>Manage official bureau administrator records and assignments</small>
                            </div>
                        </h2>
                    </div>

                    <!-- Column-Specific Filters -->
                    <div class="body pb-2">
                        <form method="GET" action="{{ route('super_admin.admins.index') }}" id="filterForm">
                            <div class="row">
                                <div class="col-md-3 mb-2">
                                    <label class="font-weight-bold small text-muted">{{ strtoupper(__('message.name')) }}</label>
                                    <input type="text" name="name" class="form-control form-control-sm" placeholder="Filter by name..." value="{{ request('name') }}">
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
                                    <label class="font-weight-bold small text-muted">PHONE</label>
                                    <input type="text" name="phone" class="form-control form-control-sm" placeholder="Filter by phone..." value="{{ request('phone') }}">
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
                                    @if(request()->hasAny(['name', 'email', 'company', 'phone', 'start_date', 'end_date', 'date']))
                                        <a href="{{ route('super_admin.admins.index') }}" class="btn btn-secondary btn-sm ml-1" style="border-radius: 6px;" title="Clear Filters">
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

                        <form id="bulkDeleteForm" action="{{ route('super_admin.admins.bulk_destroy') }}" method="POST" style="display: none;">
                            @csrf
                            <div id="bulkDeleteInputs"></div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover js-exportable admins-data-table">
                                <thead>
                                    <tr>
                                        <th style="width: 4%; text-align: center;" data-orderable="false">
                                            <input type="checkbox" id="selectAllRows" class="bulk-checkbox" title="Select All">
                                        </th>
                                        <th style="width: 5%;">#</th>
                                        <th style="width: 10%;">Photo</th>
                                        <th style="width: 18%;">{{ __('message.name') }}</th>
                                        <th style="width: 22%;">{{ __('message.email') }}</th>
                                        <th style="width: 13%;">Phone</th>
                                        <th style="width: 15%;">{{ __('message.company') }}</th>
                                        <th style="width: 12%;">{{ __('message.created_date') }}</th>
                                        <th style="width: 15%;">{{ __('message.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($admins as $index => $admin)
                                    <tr>
                                        <td class="text-center">
                                            <input type="checkbox"
                                                   class="bulk-checkbox row-select-checkbox"
                                                   value="{{ $admin->id }}"
                                                   data-edit-url="{{ route('super_admin.admins.edit', $admin->id) }}">
                                        </td>
                                        <td>{{ $loop->iteration + ($admins->currentPage() - 1) * $admins->perPage() }}</td>
                                        <td>
                                            @php
                                                $adminPhoto = $admin->profile_photo ?: $admin->image;
                                                $adminPhotoUrl = null;
                                                if ($adminPhoto) {
                                                    if (Str::startsWith($adminPhoto, ['http://', 'https://'])) {
                                                        $adminPhotoUrl = $adminPhoto;
                                                    } elseif (Str::startsWith($adminPhoto, ['img/', 'assets/', 'uploads/'])) {
                                                        $adminPhotoUrl = asset($adminPhoto);
                                                    } elseif (Str::startsWith($adminPhoto, 'storage/')) {
                                                        $adminPhotoUrl = asset($adminPhoto);
                                                    } else {
                                                        $adminPhotoUrl = asset('storage/' . $adminPhoto);
                                                    }
                                                }
                                            @endphp
                                            <div style="width: 40px; height: 40px; border-radius: 50%; overflow: hidden; background: #e9ecef; display: flex; align-items: center; justify-content: center;">
                                                @if($adminPhotoUrl)
                                                    <img src="{{ $adminPhotoUrl }}" alt="{{ $admin->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                                @else
                                                    <span style="font-weight: bold; color: #6c757d; font-size: 16px;">{{ strtoupper(substr($admin->name, 0, 1)) }}</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="font-weight-bold text-dark">{{ $admin->name }}</td>
                                        <td>{{ $admin->email }}</td>
                                        <td>{{ $admin->phone_number ?? '-' }}</td>
                                        <td>
                                            @if($admin->company_name)
                                                <span class="company-badge">{{ $admin->company_name }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>{{ $admin->created_at->format('d M Y') }}</td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center" style="gap: 5px;">
                                                <a href="{{ route('super_admin.admins.show', $admin->id) }}" class="btn-action-admin btn-admin-view" title="{{ __('message.details') }}">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('super_admin.admins.edit', $admin->id) }}" class="btn-action-admin btn-admin-edit" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button" class="btn-action-admin btn-admin-danger" title="Delete" onclick="if(confirm('Are you sure you want to delete this admin?')) { document.getElementById('delete-admin-form-{{ $admin->id }}').submit(); }">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                                <form id="delete-admin-form-{{ $admin->id }}" action="{{ route('super_admin.admins.destroy', $admin->id) }}" method="POST" style="display: none;">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="9">
                                            <div class="empty-state">
                                                <i class="fas fa-users"></i>
                                                <p class="mb-0">No administrators found</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-center mt-3">
                            {{ $admins->links() }}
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
    const checkboxes = () => Array.from(document.querySelectorAll('.row-select-checkbox'));
    const bar = document.getElementById('bulkActionBar');
    const countEl = document.getElementById('selectedCount');
    const editBtn = document.getElementById('bulkEditBtn');
    const deleteBtn = document.getElementById('bulkDeleteBtn');
    const clearBtn = document.getElementById('clearSelectionBtn');

    function updateBulkBar() {
        const all = checkboxes();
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
            editBtn.title = checked.length === 1 ? 'Edit selected admin' : 'Select a single admin to edit';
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

    if (editBtn) {
        editBtn.addEventListener('click', function() {
            const checked = checkboxes().filter(cb => cb.checked);
            if (checked.length === 1) {
                window.location.href = checked[0].dataset.editUrl;
            }
        });
    }

    document.querySelectorAll('.bulk-download-trigger').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const checked = checkboxes().filter(cb => cb.checked);
            if (!checked.length) return;
            const ids = checked.map(cb => cb.value).join(',');
            const type = this.dataset.type || 'pdf';
            window.location.href = "{{ route('super_admin.admins.bulk_export') }}?type=" + encodeURIComponent(type) + "&ids=" + encodeURIComponent(ids);
        });
    });

    if (deleteBtn) {
        deleteBtn.addEventListener('click', function() {
            const checked = checkboxes().filter(cb => cb.checked);
            if (!checked.length) return;
            if (!confirm('Are you sure you want to delete ' + checked.length + ' selected admin(s)?')) return;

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
