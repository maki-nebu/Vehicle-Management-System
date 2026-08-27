@extends('layouts.director')

@section('title', __('message.complaints') ?? 'Complaints')

@section('styles')
<style>
    /* Spacing Fix - Transparent Header Style */
    .block-header { padding: 0 !important; margin-bottom: 25px !important; background: transparent !important; }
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

    .compact-stat-box {
        padding: 12px 15px; border-radius: 12px; color: #fff;
        display: flex; align-items: center; gap: 12px;
        transition: transform 0.2s; box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        height: 75px; border: none;
    }
    .compact-stat-box:hover { transform: translateY(-3px); }
    .compact-stat-box .icon { font-size: 26px; opacity: 0.9; }
    .compact-stat-box .content .number { font-size: 22px; font-weight: 800; line-height: 1; }
    .compact-stat-box .content .label { font-size: 10px; font-weight: 700; letter-spacing: 0.5px; text-transform: uppercase; }

    .bg-premium-dark { background: linear-gradient(135deg, #0f172a, #1e293b); }
    .bg-premium-amber { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .bg-premium-green { background: linear-gradient(135deg, #10b981, #059669); }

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

    /* Filter Bar Styles */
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

    .btn-clear-filter {
        height: 48px;
        width: 48px;
        border-radius: 12px;
        background: #8e8e93;
        color: #fff !important;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        transition: all 0.2s;
        text-decoration: none !important;
    }

    .btn-clear-filter:hover {
        background: #636366;
    }
</style>
@endsection

@section('content')
<div class="block-header" style="background: transparent;">
    <div class="row align-items-center mb-0">
        <div class="col-md-6">
            <h6 class="mb-1 font-weight-bold" style="color: #1e293b; font-size: 16px;">{{ __('message.complaints') }}</h6>
            <small class="text-muted" style="font-size: 13px;">{{ __('message.dashboard') }} / {{ __('message.complaints') }}</small>
        </div>
        <div class="col-md-6 text-md-right mt-3 mt-md-0">
            <button type="button" class="btn btn-premium btn-round px-4 py-2" 
                    data-toggle="modal" data-target="#newComplaintModal"
                    id="submitComplaintBtn">
                <i class="zmdi zmdi-plus"></i> {{ __('message.submit_complaint') }}
            </button>
        </div>
    </div>
</div>

<div class="container-fluid">


    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 12px;">
        <i class="zmdi zmdi-check-circle mr-2"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
    </div>
    @endif

    <!-- Filter Bar -->
    <div class="filter-card">
        <form action="{{ route('director.complaints.index') }}" method="GET" class="d-flex w-100 align-items-end gap-3" style="flex-wrap: nowrap;">
            <div class="filter-field">
                <label>{{ __('message.date') }}</label>
                <input type="date" name="date" value="{{ request('date') }}" class="filter-control">
            </div>
            
            <div class="filter-field">
                <label>{{ __('message.priority') }}</label>
                <select name="priority" class="filter-control">
                    <option value="">{{ __('message.all_priorities') }}</option>
                    <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>{{ __('message.high') }}</option>
                    <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>{{ __('message.medium') }}</option>
                    <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>{{ __('message.low') }}</option>
                </select>
            </div>

            <div class="filter-field">
                <label>{{ __('message.case_status') }}</label>
                <select name="status" class="filter-control">
                    <option value="">{{ __('message.all_status') }}</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ __('message.pending') }}</option>
                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>{{ __('message.in_progress') }}</option>
                    <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>{{ __('message.resolved') }}</option>
                </select>
            </div>

            <div class="filter-field">
                <label>{{ __('message.search_keyword') }}</label>
                <div class="position-relative">
                    <input type="text" name="search" value="{{ request('search') }}" class="filter-control" placeholder="{{ __('message.subject_details') }}">
                </div>
            </div>

            <button type="submit" class="btn-filter">
                <i class="zmdi zmdi-filter-list"></i> {{ __('message.filter') }}
            </button>

            <a href="{{ route('director.complaints.index') }}" class="btn-clear-filter" title="Clear All">
                <i class="zmdi zmdi-close"></i>
            </a>
        </form>
    </div>
    <!-- Export Buttons Area -->
    <div class="d-flex align-items-center mb-4" style="position: relative; z-index: 1050;">
        <div class="btn-group">
            <button type="button" class="btn btn-warning btn-round dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="color: #fff; font-weight: bold;">
                <i class="zmdi zmdi-download"></i> EXPORT OPTIONS
            </button>
            <div class="dropdown-menu">
                <a class="dropdown-item" href="{{ route('director.complaints.export_list', ['type' => 'excel'] + request()->all()) }}">
                    <i class="zmdi zmdi-file-text mr-2"></i> Excel
                </a>
                <a class="dropdown-item" href="{{ route('director.complaints.export_list', ['type' => 'csv'] + request()->all()) }}">
                    <i class="zmdi zmdi-format-valign-bottom mr-2"></i> CSV
                </a>
                <a class="dropdown-item" href="{{ route('director.complaints.export_list', ['type' => 'pdf'] + request()->all()) }}">
                    <i class="zmdi zmdi-collection-pdf mr-2 text-danger"></i> PDF
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="#" onclick="window.print(); return false;">
                    <i class="zmdi zmdi-print mr-2 text-success"></i> Print View
                </a>
            </div>
        </div>
    </div>
    <div class="card main-content-card">
        <div class="card-header premium-header">
            <div class="d-flex align-items-center">
                <div class="header-icon"><i class="zmdi zmdi-info-outline"></i></div>
                <div>
                    <h5 class="mb-0 font-weight-bold">{{ __('message.my_feedback_history') }}</h5>
                    <small class="text-muted">{{ __('message.track_manage_complaints') }}</small>
                </div>
            </div>
        </div>
        <div class="body p-0">


            <div class="table-responsive">
                <table class="table table-hover table-custom mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('message.date') }}</th>
                            <th>{{ __('message.subject_context') }}</th>
                            <th>{{ __('message.priority') }}</th>
                            <th>{{ __('message.status') }}</th>
                            <th>{{ __('message.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($complaints as $complaint)
                        <tr>
                            <td><strong>{{ $complaint->id }}</strong></td>
                            <td>
                                <strong>{{ $complaint->created_at->format('d M Y') }}</strong><br>
                                <small class="text-muted">{{ $complaint->created_at->format('h:i A') }}</small>
                            </td>
                            <td>
                                <div class="font-weight-bold text-dark">{{ Str::limit($complaint->subject, 50) }}</div>
                                <small class="text-muted">{{ Str::limit($complaint->message, 80) }}</small>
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
                                @else
                                    <span class="badge-premium badge-status-resolved"><i class="zmdi zmdi-check-circle"></i> {{ __('message.resolved') }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <a href="{{ route('director.complaints.show', $complaint->id) }}" class="btn-action btn-action-view" title="View Details">
                                        <i class="zmdi zmdi-eye"></i>
                                    </a>
                                    <form action="{{ route('director.complaints.destroy', $complaint->id) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ __('message.confirm_delete') }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-action-delete" title="Delete" style="background: #fee2e2; color: #ef4444; border: 1px solid #fecaca;">
                                            <i class="zmdi zmdi-delete"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="zmdi zmdi-inbox text-muted mb-3" style="font-size: 64px; opacity: 0.2;"></i>
                                <h6 class="text-muted">{{ __('message.no_records') }}</h6>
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

{{-- New Complaint Modal --}}
<div class="modal fade" id="newComplaintModal" tabindex="-1" role="dialog" style="z-index: 1050;">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-radius: 20px; border: none; overflow: hidden;">
            <div class="modal-header" style="background: #0f172a; color: #fff; padding: 25px;">
                <h5 class="modal-title font-weight-bold"><i class="zmdi zmdi-comment-alert mr-2" style="color: #facc15;"></i> {{ strtoupper(__('message.submit_complaint')) }}</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form action="{{ route('director.complaints.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    @if($errors->any())
                        <div class="alert alert-danger" style="border-radius: 12px;">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label class="font-weight-bold text-uppercase" style="font-size: 11px;">{{ __('message.subject') }}</label>
                                <input type="text" name="subject" class="form-control" placeholder="{{ __('message.enter_subject') }}" required value="{{ old('subject') }}" style="border-radius: 10px; height: 50px;">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="font-weight-bold text-uppercase" style="font-size: 11px;">{{ __('message.priority') }}</label>
                                <select name="priority" class="form-control" style="border-radius: 10px; height: 50px;">
                                    <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>{{ __('message.low') }}</option>
                                    <option value="medium" {{ old('priority') == 'medium' || !old('priority') ? 'selected' : '' }}>{{ __('message.medium') }}</option>
                                    <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>{{ __('message.high') }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold text-uppercase" style="font-size: 11px;">{{ __('message.message') }}</label>
                        <textarea name="message" class="form-control" rows="6" placeholder="{{ __('message.describe_complaint') }}" required style="border-radius: 12px;">{{ old('message') }}</textarea>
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
@endsection

@section('javascript')
<script>
    $(document).ready(function() {
        console.log('Director Complaints System Ready');
        
        // Manual trigger as backup
        $('#submitComplaintBtn').on('click', function(e) {
            console.log('Manual trigger: Opening modal');
            $('#newComplaintModal').modal('show');
        });

        // Auto-open modal if there are validation errors
        @if($errors->any())
            console.log('Auto-opening modal due to errors');
            $('#newComplaintModal').modal('show');
        @endif
    });
</script>
@endsection
