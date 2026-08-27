@extends('layouts.vehicle_manager')

@section('title', __('message.complaints') ?? 'Complaints')

@section('css')
<style>
    /* Admin/Premium Aesthetic Styles matching Employee Page */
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

    .card.main-content-card { border-radius: 15px; border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
    .card-header.premium-header {
        background: #fff; padding: 20px 25px;
        border-bottom: 1px solid #f1f5f9; display: flex;
        justify-content: space-between; align-items: center;
    }

    /* Action Button Styles - Enhanced Visibility */
    .btn-action {
        width: 38px;
        height: 38px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px !important;
        font-size: 16px;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none !important;
        border: 1.5px solid transparent !important;
    }
    
    .btn-action-view { 
        background: rgba(59, 130, 246, 0.12) !important; 
        color: #2563eb !important; 
        border-color: rgba(59, 130, 246, 0.3) !important; 
    }
    .btn-action-view:hover { 
        background: #2563eb !important; 
        color: #fff !important; 
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
    }

    .btn-action-status { 
        background: rgba(100, 116, 139, 0.1) !important; 
        color: #475569 !important; 
        border-color: rgba(100, 116, 139, 0.25) !important; 
    }
    .btn-action-status:hover { 
        background: #475569 !important; 
        color: #fff !important; 
        transform: translateY(-2px);
    }

    .btn-action-delete { 
        background: rgba(239, 68, 68, 0.12) !important; 
        color: #dc2626 !important; 
        border-color: rgba(239, 68, 68, 0.3) !important; 
    }
    .btn-action-delete:hover { 
        background: #dc2626 !important; 
        color: #fff !important; 
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.2);
    }

    /* Ultra-Opaque Premium Status Dropdown */
    .dropdown-menu-premium {
        min-width: 210px !important;
        background: #ffffff !important;
        background-color: #ffffff !important;
        border: 1px solid #cbd5e1 !important; /* Slightly darker border for contrast */
        border-radius: 12px !important;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
        padding: 6px !important;
        margin-top: 5px !important;
        z-index: 9999 !important;
        opacity: 1 !important;
        visibility: visible !important;
    }

    .dropdown-menu-premium .dropdown-header {
        font-size: 11px !important;
        text-transform: uppercase !important;
        letter-spacing: 0.8px !important;
        font-weight: 800 !important;
        color: #475569 !important;
        padding: 12px 15px !important;
        border-bottom: 1px solid #f1f5f9 !important;
        margin-bottom: 4px !important;
        background: #ffffff !important;
        opacity: 1 !important;
    }

    .dropdown-menu-premium .dropdown-item {
        border-radius: 8px !important;
        padding: 10px 15px !important;
        font-weight: 600 !important;
        font-size: 13.5px !important;
        color: #1e293b !important;
        display: flex !important;
        align-items: center !important;
        background: #ffffff !important; /* Match dropdown bg to hide back items */
        transition: all 0.15s ease-in-out !important;
        opacity: 1 !important;
    }

    .dropdown-menu-premium .dropdown-item:hover {
        background: #f1f5f9 !important;
        color: #2563eb !important;
    }

    .dropdown-menu-premium .dropdown-item i {
        margin-right: 12px !important;
        font-size: 15px !important;
        width: 18px !important;
        text-align: center !important;
    }

    /* Action Button Container Spacing */
    .gap-2 { gap: 10px !important; }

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

    .filter-field { flex: 1; min-width: 0; }
    .filter-field label {
        font-size: 11px; font-weight: 800; color: #64748b;
        text-transform: uppercase; margin-bottom: 10px; display: block;
        letter-spacing: 0.5px;
    }

    .filter-control {
        width: 100%; height: 48px; padding: 10px 18px;
        border-radius: 12px; border: 1px solid #e2e8f0;
        font-size: 14px; color: #1e293b; background-color: #fff;
        transition: all 0.2s;
    }

    .filter-control:focus {
        border-color: #f59e0b;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
        outline: none;
    }

    .btn-filter {
        height: 48px; padding: 0 30px; border-radius: 12px;
        background: linear-gradient(135deg, #facc15 0%, #f59e0b 100%);
        color: #0f172a !important; font-weight: 800; font-size: 14px;
        border: none; display: flex; align-items: center; gap: 8px;
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2);
        transition: all 0.3s; cursor: pointer;
    }

    .btn-filter:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(245, 158, 11, 0.3);
    }

    .btn-clear-filter {
        height: 48px; width: 48px; border-radius: 12px;
        background: #8e8e93; color: #fff !important;
        display: flex; align-items: center; justify-content: center;
        border: none; transition: all 0.2s; text-decoration: none !important;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Minimalist Header -->
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h2 class="mb-0 font-weight-bold" style="color: #1a1a1a; font-size: 24px;">{{ __('message.complaints') }}</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 mb-0" style="font-size: 13px;">
                    <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.dashboard') }}" style="color: #64748b; text-decoration: none;"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item active" style="color: #3b82f6; font-weight: 600;">{{ __('message.complaints') }}</li>
                </ol>
            </nav>
        </div>
        <div class="col-md-6 text-md-right mt-3 mt-md-0">
            <button type="button" class="btn btn-premium btn-round px-4 py-2" data-toggle="modal" data-target="#newComplaintModal">
                <i class="zmdi zmdi-plus"></i> {{ __('message.submit_complaint') }}
            </button>
        </div>
    </div>



    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 12px;">
        <i class="zmdi zmdi-check-circle mr-2"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
    </div>
    @endif

    <!-- Filter Bar -->
    <div class="filter-card">
        <form action="{{ route('vehicle_manager.complaints.index') }}" method="GET" class="d-flex w-100 align-items-end gap-3" style="flex-wrap: nowrap;">
            <div class="filter-field">
                <label>Actor Type</label>
                <select name="actor_type" class="filter-control">
                    <option value="">All Actors</option>
                    @foreach($actorTypes as $val => $label)
                        <option value="{{ $val }}" {{ request('actor_type') == $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="filter-field">
                <label>Status</label>
                <select name="status" class="filter-control">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Resolved</option>
                </select>
            </div>

            <div class="filter-field">
                <label>Priority</label>
                <select name="priority" class="filter-control">
                    <option value="">All Priorities</option>
                    <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                    <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                </select>
            </div>

            <div class="filter-field">
                <label>Search Keyword</label>
                <input type="text" name="search" value="{{ request('search') }}" class="filter-control" placeholder="Subject/Message...">
            </div>

            <button type="submit" class="btn-filter">
                <i class="zmdi zmdi-filter-list"></i> Filter
            </button>

            <a href="{{ route('vehicle_manager.complaints.index') }}" class="btn-clear-filter" title="Clear All">
                <i class="zmdi zmdi-close"></i>
            </a>
        </form>
    </div>

    <!-- Main Content Table -->
    <div class="card main-content-card">
        <div class="card-header premium-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <div class="header-icon"><i class="zmdi zmdi-info-outline"></i></div>
                <div>
                    <h5 class="mb-0 font-weight-bold">Received Complaints Feed</h5>
                    <small class="text-muted">Manage and respond to issues raised by organization staff</small>
                </div>
            </div>

        </div>
        <div class="body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-custom mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Subject & Context</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($complaints as $complaint)
                        <tr>
                            <td><strong>{{ $loop->iteration }}</strong></td>
                            <td>
                                <div class="font-weight-bold text-dark">{{ Str::limit($complaint->subject, 50) }}</div>
                                <small class="text-muted">{{ Str::limit($complaint->message, 80) }}</small><br>
                                <small class="text-info"><i class="far fa-clock"></i> {{ $complaint->created_at->diffForHumans() }}</small>
                            </td>
                            <td>
                                @if($complaint->priority == 'high')
                                    <span class="badge-premium badge-priority-high"><i class="zmdi zmdi-alert-circle"></i> High</span>
                                @elseif($complaint->priority == 'medium')
                                    <span class="badge-premium badge-priority-medium"><i class="zmdi zmdi-alert-polygon"></i> Medium</span>
                                @else
                                    <span class="badge-premium badge-priority-low"><i class="zmdi zmdi-info"></i> Low</span>
                                @endif
                            </td>
                            <td>
                                @if($complaint->status == 'pending')
                                    <span class="badge-premium badge-status-pending"><i class="zmdi zmdi-time"></i> Pending</span>
                                @elseif($complaint->status == 'in_progress')
                                    <span class="badge-premium badge-status-in-progress"><i class="zmdi zmdi-spinner"></i> In Progress</span>
                                @else
                                    <span class="badge-premium badge-status-resolved"><i class="zmdi zmdi-check-circle"></i> Resolved</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <a href="{{ route('vehicle_manager.complaints.show', $complaint->id) }}" class="btn-action btn-action-view" title="View & Reply">
                                        <i class="zmdi zmdi-eye"></i>
                                    </a>
                                    
                                    <div class="dropdown d-inline-block">
                                        <button class="btn-action btn-action-status" type="button" data-toggle="dropdown" title="Update Status">
                                            <i class="zmdi zmdi-more-vert"></i>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-premium">
                                            <h6 class="dropdown-header">Update Status</h6>
                                            <a class="dropdown-item" href="{{ route('vehicle_manager.complaints.status', ['id' => $complaint->id, 'status' => 'pending']) }}">
                                                <i class="zmdi zmdi-time text-warning"></i> <span>Pending</span>
                                            </a>
                                            <a class="dropdown-item" href="{{ route('vehicle_manager.complaints.status', ['id' => $complaint->id, 'status' => 'in_progress']) }}">
                                                <i class="zmdi zmdi-spinner text-primary"></i> <span>In Progress</span>
                                            </a>
                                            <a class="dropdown-item" href="{{ route('vehicle_manager.complaints.status', ['id' => $complaint->id, 'status' => 'resolved']) }}">
                                                <i class="zmdi zmdi-check-circle text-success"></i> <span>Resolved</span>
                                            </a>
                                            <a class="dropdown-item" href="{{ route('vehicle_manager.complaints.status', ['id' => $complaint->id, 'status' => 'rejected']) }}">
                                                <i class="zmdi zmdi-close-circle text-danger"></i> <span>Rejected</span>
                                            </a>
                                        </div>
                                    </div>

                                    <form action="{{ route('vehicle_manager.complaints.destroy', $complaint->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this complaint?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-action-delete" title="Delete">
                                            <i class="zmdi zmdi-delete"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="zmdi zmdi-inbox text-muted mb-3" style="font-size: 64px; opacity: 0.2;"></i>
                                <h6 class="text-muted">No complaints found</h6>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($complaints->hasPages())
            <div class="p-4 border-top">
                {{ $complaints->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Submit Complaint Modal (Direct to Super Admin) -->
<div class="modal fade" id="newComplaintModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-radius: 20px; border: none; overflow: hidden;">
            <div class="modal-header" style="background: #0f172a; color: #fff; padding: 25px;">
                <h5 class="modal-title font-weight-bold"><i class="zmdi zmdi-comment-alert mr-2" style="color: #facc15;"></i> {{ strtoupper(__('message.submit_complaint')) }}</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form action="{{ route('vehicle_manager.complaints.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group mb-3">
                                <label class="font-weight-bold text-uppercase" style="font-size: 11px;">{{ __('message.subject') }}</label>
                                <input type="text" name="subject" class="form-control" placeholder="{{ __('message.enter_subject') }}" required style="border-radius: 10px; height: 50px;">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label class="font-weight-bold text-uppercase" style="font-size: 11px;">{{ __('message.priority') }}</label>
                                <select name="priority" class="form-control" style="border-radius: 10px; height: 50px;">
                                    <option value="low">{{ __('message.low') }}</option>
                                    <option value="medium" selected>{{ __('message.medium') }}</option>
                                    <option value="high">{{ __('message.high') }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold text-uppercase" style="font-size: 11px;">{{ __('message.message') }}</label>
                        <textarea name="message" class="form-control" rows="6" placeholder="{{ __('message.describe_complaint') }}" required style="border-radius: 12px;"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4">
                    <button type="button" class="btn btn-light btn-round px-4" data-dismiss="modal">{{ __('message.cancel') }}</button>
                    <button type="submit" class="btn btn-premium btn-round px-5">
                        <i class="zmdi zmdi-mail-send"></i> {{ __('message.submit') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
@endsection

@section('javascript')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Real-time Filtering & Live Search
        const filterForm = document.querySelector('.filter-card form');
        if(filterForm) {
            const inputs = filterForm.querySelectorAll('input, select');
            let timeout = null;

            inputs.forEach(input => {
                input.addEventListener('change', function() {
                    filterForm.submit();
                });

                if(input.type === 'text') {
                    input.addEventListener('keyup', function() {
                         clearTimeout(timeout);
                         timeout = setTimeout(() => {
                             filterForm.submit();
                         }, 500); // 500ms delay
                    });
                }
            });
        }
    });
</script>
@endsection
