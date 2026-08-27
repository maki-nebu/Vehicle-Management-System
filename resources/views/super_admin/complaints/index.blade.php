@extends('layouts.super')

@section('title', __('message.complaints_messages'))

@section('css')
<style>
    /* Spacing Fix */
    .block-header { padding: 0 !important; margin-bottom: 20px !important; }
    .container-fluid { padding-top: 0 !important; }

    /* Admin/Premium Aesthetic Styles */
    .header-icon {
        width: 45px; height: 45px;
        background: linear-gradient(135deg, #0f172a 0%, #334155 100%);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        margin-right: 15px;
        box-shadow: 0 4px 15px rgba(15, 23, 42, 0.2);
    }
    .header-icon i { font-size: 24px; color: #facc15; }



    .table-custom thead th {
        background: #0f172a !important; color: #facc15 !important;
        text-transform: uppercase; font-size: 11px; letter-spacing: 1px;
        border: none !important; padding: 15px !important;
    }
    .table-custom tbody tr:hover { background: #f8fafc; }

    .badge-premium {
        padding: 4px 10px; border-radius: 12px; font-weight: 700; font-size: 10px;
        text-transform: uppercase; display: inline-flex; align-items: center; gap: 5px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }
    
    .badge-priority-high { background: linear-gradient(135deg, #ef4444, #b91c1c); color: #fff; }
    .badge-priority-medium { background: linear-gradient(135deg, #f59e0b, #d97706); color: #fff; }
    .badge-priority-low { background: linear-gradient(135deg, #10b981, #059669); color: #fff; }

    .badge-status-pending { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; }
    .badge-status-in-progress { background: #dbeafe; color: #1e40af; border: 1px solid #93c5fd; }
    .badge-status-resolved { background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }
    .badge-status-rejected { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

    .card.main-content-card { border_radius: 15px; border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
    .card-header.premium-header {
        background: #fff; padding: 20px 25px;
        border-bottom: 1px solid #f1f5f9; display: flex;
        justify-content: space-between; align-items: center;
    }

    /* Premium Button Styles */
    .btn-premium {
        background: linear-gradient(135deg, #0f172a 0%, #334155 100%);
        color: #fff !important;
        border: none;
        box-shadow: 0 4px 15px rgba(15, 23, 42, 0.2);
        transition: all 0.3s ease;
    }
    .btn-premium:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.3);
        background: linear-gradient(135deg, #1e293b 0%, #475569 100%);
    }
    .btn-round { border-radius: 30px !important; }

    /* Action Button Styles */
    .btn-action {
        width: 35px;
        height: 35px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px !important;
        font-size: 16px;
        transition: all 0.2s;
        text-decoration: none !important;
    }
    .btn-action-view { background: #eff6ff; color: #3b82f6; border: 1px solid #dbeafe; }
    .btn-action-view:hover { background: #3b82f6; color: #fff; }
    .btn-action-edit { background: #fffbeb; color: #d97706; border: 1px solid #fef3c7; }
    .btn-action-edit:hover { background: #d97706; color: #fff; }
    .btn-action-delete { background: #fef2f2; color: #dc2626; border: 1px solid #fee2e2; }
    .btn-action-delete:hover { background: #dc2626; color: #fff; }

    /* Action Button Container Spacing */
    .d-flex.gap-2 > * { margin-right: 8px; }
    .d-flex.gap-2 > *:last-child { margin-right: 0; }

    /* Filter Bar Minimal */
    .filter-card {
        background: #fff;
        padding: 25px;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
        margin-bottom: 25px;
        border: 1px solid #f1f5f9;
        display: flex;
        align-items: flex-end;
        gap: 15px;
        flex-wrap: nowrap;
    }

    .filter-field {
        flex: 1;
        min-width: 0;
    }

    .filter-field label {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 10px;
        display: block;
        letter-spacing: 0.5px;
    }

    .filter-control {
        width: 100%;
        height: 48px;
        padding: 10px 18px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        font-size: 14px;
        color: #1e293b;
        background-color: #fff;
        transition: all 0.2s;
    }

    .filter-control:focus {
        border-color: #f59e0b;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
        outline: none;
    }

    .btn-filter {
        height: 48px;
        padding: 0 30px;
        border-radius: 12px;
        background: linear-gradient(135deg, #facc15 0%, #f59e0b 100%);
        color: #0f172a !important;
        font-weight: 800;
        font-size: 14px;
        border: none;
        display: flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2);
        transition: all 0.3s;
        cursor: pointer;
    }

    .btn-filter:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(245, 158, 11, 0.3);
    }
</style>
@endsection

@section('content')

<div class="block-header">
    <div class="row align-items-center mb-0">
        <div class="col-md-6">
            <h2 class="mb-0 font-weight-bold" style="color: #1a1a1a; font-size: 24px;">{{ __('message.complaints_messages') }}</h2>
            <ul class="breadcrumb" style="background: transparent; padding: 0; margin-top: 5px;">
                <li class="breadcrumb-item"><a href="{{ route('super_admin.dashboard') }}"><i class="fas fa-home"></i> {{ __('message.dashboard') }}</a></li>
                <li class="breadcrumb-item active">{{ __('message.complaints') }}</li>
            </ul>
        </div>
        <div class="col-md-6 text-md-right mt-3 mt-md-0">
            <a href="{{ route('super_admin.complaints.create') }}" class="btn btn-premium btn-round px-4 py-2">
                <i class="fas fa-paper-plane mr-2"></i> {{ __('message.send_message') }}
            </a>
        </div>
    </div>
</div>

<div class="container-fluid">

    
    <!-- Filter Bar -->
    <div class="filter-card">
        <form action="{{ route('super_admin.complaints.index') }}" method="GET" class="d-flex w-100 align-items-end gap-3" style="flex-wrap: nowrap;">
            <div class="filter-field">
                <label>{{ __('message.date') }}</label>
                <input type="date" name="date" class="filter-control" value="{{ request('date') }}">
            </div>

            <div class="filter-field">
                <label>{{ __('message.search') }}</label>
                <div class="position-relative">
                    <input type="text" name="search" class="filter-control" placeholder="{{ __('message.search_company_admin') ?? 'Search Bureau or Admin...' }}" value="{{ request('search') }}">
                </div>
            </div>
            
            <div class="filter-field">
                <label>{{ __('message.status') }}</label>
                <select name="status" class="filter-control">
                    <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>{{ __('message.all_status') ?? 'All Status' }}</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Resolved</option>
                </select>
            </div>

            <!-- Sort Filter Removed -->

            <button type="submit" class="btn-filter">
                <i class="zmdi zmdi-filter-list"></i> {{ __('message.filter') ?? 'Filter' }}
            </button>
        </form>
    </div>

    <!-- Hidden Style to remove DataTables "Show Entries" -->
    <style>
        .dataTables_length { display: none !important; }
        .dataTables_filter { display: none !important; } /* We have our own filter */
    </style>

                <div class="card main-content-card">
                    <div class="card-header premium-header">
                        <div class="d-flex align-items-center">
                            <div class="header-icon"><i class="zmdi zmdi-info-outline"></i></div>
                            <div>
                                <h5 class="mb-0 font-weight-bold">{{ __('message.all_system_complaints') }}</h5>
                                <small class="text-muted">{{ __('message.track_manage_complaints') }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="body p-0">

                        <div class="table-responsive">
                            <table class="table table-custom table-hover js-basic-example dataTable">
                                <thead>
                                    <tr>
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
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avtar-pic" style="background: {{ ['#3b82f6', '#10b981', '#f59e0b', '#ef4444'][$loop->index % 4] }}; line-height: 35px; width: 35px; height: 35px; border-radius: 10px; color: #fff; text-align: center; font-weight: bold; font-size: 14px;">
                                                    {{ strtoupper(substr($complaint->complainer->name ?? 'U', 0, 1)) }}
                                                </div>
                                                <div class="ml-2">
                                                    <p class="mb-0 font-weight-bold font-size-13 text-dark">{{ $complaint->complainer->name ?? 'Unknown' }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge badge-light" style="font-weight: 600;">
                                                <i class="fas fa-building mr-1"></i> {{ $complaint->complainer->company_name ?? 'N/A' }}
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
                                                <span class="badge-premium badge-priority-high"><i class="zmdi zmdi-alert-circle"></i> {{ __('message.high') }}</span>
                                            @elseif($complaint->priority == 'medium')
                                                <span class="badge-premium badge-priority-medium"><i class="zmdi zmdi-alert-polygon"></i> {{ __('message.medium') }}</span>
                                            @else
                                                <span class="badge-premium badge-priority-low"><i class="zmdi zmdi-info"></i> {{ __('message.low') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($complaint->status == 'pending')
                                                <span class="badge-premium badge-status-pending"><i class="zmdi zmdi-time"></i> {{ __('message.pending') }}</span>
                                            @elseif($complaint->status == 'in_progress')
                                                <span class="badge-premium badge-status-in-progress"><i class="zmdi zmdi-spinner"></i> {{ __('message.in_progress') }}</span>
                                            @elseif($complaint->status == 'resolved')
                                                <span class="badge-premium badge-status-resolved"><i class="zmdi zmdi-check-circle"></i> {{ __('message.resolved') }}</span>
                                            @else
                                                <span class="badge-premium badge-status-rejected"><i class="zmdi zmdi-close-circle"></i> {{ __('message.rejected') ?? 'Rejected' }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <a href="{{ route('super_admin.complaints.show', $complaint->id) }}" class="btn-action btn-action-view" title="{{ __('message.view') }}">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                {{-- Mark as Resolved button removed as requested --}}
                                                <form action="{{ route('super_admin.complaints.destroy', $complaint->id) }}" method="POST" onsubmit="return confirm('{{ __('message.delete_confirm') }}')" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-action btn-action-delete" title="{{ __('message.delete') }}">
                                                        <i class="zmdi zmdi-delete"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                            @empty
                                            <tr>
                                                <td colspan="7" class="text-center py-5">
                                                    <div class="empty-state">
                                                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                                        <p class="text-muted">{{ __('message.no_complaints_found') }}</p>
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
                                    <table class="table table-premium">
                                        <thead>
                                            <tr>
                                                <th>{{ __('message.to_admin') }}</th>
                                                <th>{{ __('message.company_name') }}</th>
                                                <th>{{ __('message.message') }}</th>
                                                <th>{{ __('message.date') }}</th>
                                                <th class="text-right">{{ __('message.action') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($sentComplaints as $complaint)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-sm-premium mr-2 bg-info">
                                                            {{ strtoupper(substr($complaint->admin->name ?? 'A', 0, 1)) }}
                                                        </div>
                                                        <span class="font-weight-bold text-slate">{{ $complaint->admin->name ?? 'Unknown' }}</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge badge-light bureau-badge">
                                                        <i class="fas fa-building mr-1"></i> {{ $complaint->admin->company_name ?? 'N/A' }}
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
                                                <td class="text-right">
                                                    <a href="{{ route('super_admin.complaints.chat', $complaint->admin_id) }}" class="btn btn-outline-gold btn-sm btn-round-sm">
                                                        <i class="fas fa-comments mr-1"></i> {{ __('message.chat') }}
                                                    </a>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="5" class="text-center py-5">
                                                    <div class="empty-state">
                                                        <i class="fas fa-paper-plane fa-3x text-muted mb-3"></i>
                                                        <p class="text-muted">{{ __('message.no_messages_sent') }}</p>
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
</section>
@endsection

@section('javascript')
<script src="/Smart/Admin/assets/bundles/datatablescripts.bundle.js"></script>
<script src="/Smart/Admin/assets/js/pages/tables/jquery-datatable.js"></script>
@endsection
