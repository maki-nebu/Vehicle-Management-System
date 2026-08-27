@extends('layouts.admin')

@section('title', __('message.complaints'))

@section('css')
<style>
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

    .btn-action {
        width: 34px; height: 34px; padding: 0;
        display: inline-flex; align-items: center; justify-content: center;
        border-radius: 8px !important; transition: all 0.2s;
        text-decoration: none !important;
    }
    .btn-action i { font-size: 14px; }
    
    .btn-action-view { background: #eff6ff; color: #3b82f6; border: 1px solid #dbeafe; }
    .btn-action-view:hover { background: #3b82f6; color: #fff; }
    
    .btn-action-edit { background: #fffbeb; color: #d97706; border: 1px solid #fef3c7; }
    .btn-action-edit:hover { background: #d97706; color: #fff; }
    
    .btn-action-delete:hover { background: #dc2626; color: #fff; }

    .header-icon {
        float: left;
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #6366f1, #4338ca);
        color: #fff;
        text-align: center;
        line-height: 50px;
        border-radius: 12px;
        margin-right: 20px;
        font-size: 24px;
        box-shadow: 0 8px 20px rgba(99, 102, 241, 0.3);
    }
</style>
@endsection

@section('content')
    <div class="container-fluid" style="padding-top: 10px;">
        @include('layouts.msg')

        <!-- Table and Filters section below -->

        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            <div class="header-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);"><i class="fas fa-exclamation-circle text-white"></i></div>
                            <div>
                                <strong>Complaints</strong>
                                <small>Review and respond to issues raised by drivers, employees, and staff</small>
                            </div>
                        </h2>
                    </div>

                    <!-- Enhanced Filter Section -->
                    <div class="body pb-2">
                        <form method="GET" action="{{ route('admin.complaints.index') }}" id="filterForm">
                            <div class="row">
                                <div class="col-md-2 mb-2">
                                    <label class="font-weight-bold small text-muted">ACTOR TYPE</label>
                                    <select name="actor_type" class="form-control form-control-sm">
                                        <option value="">All Actors</option>
                                        @foreach($actorTypes as $val => $label)
                                            <option value="{{ $val }}" {{ request('actor_type') == $val ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2 mb-2">
                                    <label class="font-weight-bold small text-muted">STATUS</label>
                                    <select name="status" class="form-control form-control-sm">
                                        <option value="">All Statuses</option>
                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                        <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Resolved</option>
                                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                    </select>
                                </div>
                                <div class="col-md-2 mb-2">
                                    <label class="font-weight-bold small text-muted">PRIORITY</label>
                                    <select name="priority" class="form-control form-control-sm">
                                        <option value="">All Priorities</option>
                                        <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                                        <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                                        <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                                    </select>
                                </div>
                                <div class="col-md-2 mb-2">
                                    <label class="font-weight-bold small text-muted">REPLY STATUS</label>
                                    <select name="reply_status" class="form-control form-control-sm">
                                        <option value="">All</option>
                                        <option value="unreplied" {{ request('reply_status') == 'unreplied' ? 'selected' : '' }}>Unreplied Only</option>
                                        <option value="replied" {{ request('reply_status') == 'replied' ? 'selected' : '' }}>Replied Only</option>
                                    </select>
                                </div>
                                <div class="col-md-2 mb-2">
                                    <label class="font-weight-bold small text-muted">DATE</label>
                                    <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}">
                                </div>
                                <div class="col-md-2 mb-2">
                                    <label class="font-weight-bold small text-muted">SEARCH</label>
                                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Subject..." value="{{ request('search') }}">
                                </div>
                                <div class="col-md-1 mb-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary btn-sm btn-round btn-block shadow-sm"><i class="fas fa-filter mr-1"></i></button>
                                </div>
                            </div>
                            @if(request()->hasAny(['actor_type', 'status', 'priority', 'reply_status', 'date', 'search']))
                                <div class="text-right mt-1">
                                    <a href="{{ route('admin.complaints.index') }}" class="text-muted small"><i class="fas fa-redo-alt mr-1"></i> Clear all filters</a>
                                </div>
                            @endif
                        </form>
                    </div>

                    <div class="body">
                        <div class="table-responsive">
                            <table class="table table-hover table-custom mb-0 js-exportable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('message.complainer') ?? 'Complainer' }}</th>
                                        <th>{{ __('message.subject_message') ?? 'Subject & Message' }}</th>
                                        <th>{{ __('message.priority') }}</th>
                                        <th>{{ __('message.status') }}</th>
                                        <th>{{ __('message.admin_reply') }}</th>
                                        <th>{{ __('message.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($complaints as $complaint)
                                        <td><strong>{{ $loop->iteration }}</strong></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avtar-pic" style="background: {{ ['#3b82f6', '#10b981', '#f59e0b', '#ef4444'][$loop->index % 4] }}; line-height: 35px; width: 35px; height: 35px; border-radius: 10px; color: #fff; text-align: center; font-weight: bold; font-size: 14px;">
                                                    {{ strtoupper(substr($complaint->complainer->name ?? '?', 0, 1)) }}
                                                </div>
                                                <div class="ml-2">
                                                    <p class="mb-0 font-weight-bold font-size-13 text-dark">{{ $complaint->complainer->name ?? 'Unknown' }}</p>
                                                    <span class="badge badge-light text-muted border py-0 px-2" style="font-size: 9px;">{{ ucwords(str_replace('_', ' ', str_replace('App\\Models\\', '', $complaint->complainer_type))) }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <p class="mb-0 font-weight-bold text-dark">{{ \Illuminate\Support\Str::limit($complaint->subject, 30) }}</p>
                                            <small class="text-muted">{{ \Illuminate\Support\Str::limit($complaint->message, 50) }}</small>
                                            <div class="text-muted small mt-1"><i class="far fa-clock mr-1"></i> {{ $complaint->created_at->diffForHumans() }}</div>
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
                                            @elseif($complaint->status == 'rejected')
                                                <span class="badge-premium badge-priority-high"><i class="zmdi zmdi-close-circle"></i> Rejected</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($complaint->replies->count() > 0)
                                                <span class="text-success small font-weight-bold"><i class="fas fa-check-double mr-1"></i> Replied</span>
                                                <p class="mb-0 text-muted" style="font-size: 10px;">Last: {{ $complaint->replies->last()->created_at->diffForHumans() }}</p>
                                            @else
                                                <span class="text-danger small font-weight-bold"><i class="fas fa-reply-all mr-1"></i> No Reply</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <a href="{{ route('admin.complaints.show', $complaint->id) }}" class="btn-action btn-action-view" title="View">
                                                    <i class="zmdi zmdi-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.complaints.export', ['id' => $complaint->id, 'type' => 'pdf']) }}" class="btn-action btn-action-edit" title="Download PDF" style="background: #e0f2fe; color: #0284c7; border-color: #bae6fd;">
                                                    <i class="fas fa-file-pdf"></i>
                                                </a>

                                                <div class="dropdown d-inline-block">
                                                    <button class="btn-action" type="button" data-toggle="dropdown" style="background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0;">
                                                        <i class="fas fa-ellipsis-v"></i>
                                                    </button>
                                                    <div class="dropdown-menu dropdown-menu-right shadow-sm border-0">
                                                        <h6 class="dropdown-header small text-muted">Update Status</h6>
                                                        <a class="dropdown-item small" href="{{ route('admin.complaints.status', ['id' => $complaint->id, 'status' => 'pending']) }}">Pending</a>
                                                        <a class="dropdown-item small" href="{{ route('admin.complaints.status', ['id' => $complaint->id, 'status' => 'in_progress']) }}">In Progress</a>
                                                        <a class="dropdown-item small" href="{{ route('admin.complaints.status', ['id' => $complaint->id, 'status' => 'resolved']) }}">Resolved</a>
                                                        <a class="dropdown-item small" href="{{ route('admin.complaints.status', ['id' => $complaint->id, 'status' => 'rejected']) }}">Rejected</a>
                                                    </div>
                                                </div>

                                                <form action="{{ route('admin.complaints.destroy', $complaint->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this complaint?');" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-action btn-action-delete" title="Delete">
                                                        <i class="zmdi zmdi-delete"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-center mt-3">
                            {{ $complaints->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
