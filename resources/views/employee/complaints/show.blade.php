@extends('layouts.employee')

@section('title', 'Complaint Details')

@section('css')
<style>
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
    
    .btn-round { border-radius: 30px !important; }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h2 class="mb-0 font-weight-bold" style="color: #1a1a1a; font-size: 24px;">{{ __('message.complaint_information') }}</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 mb-0" style="font-size: 13px;">
                    <li class="breadcrumb-item"><a href="{{ route('employee.dashboard') }}" style="color: #64748b; text-decoration: none;"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('employee.complaints.index') }}" style="color: #64748b; text-decoration: none;">{{ __('message.complaints') }}</a></li>
                    <li class="breadcrumb-item active" style="color: #3b82f6; font-weight: 600;">{{ __('message.details') }} #{{ $complaint->id }}</li>
                </ol>
            </nav>
        </div>
        <div class="col-md-6 text-md-right">
            <div class="dropdown d-inline-block mr-2">
                <button class="btn btn-premium-amber dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="background-color: #facc15; color: #0f172a; font-weight: 700; border-radius: 30px;">
                    <i class="zmdi zmdi-download"></i> {{ __('message.export') }}
                </button>
                <div class="dropdown-menu dropdown-menu-right shadow border-0" style="min-width: 180px; border-radius: 12px; z-index: 1050;">
                    <a class="dropdown-item" href="{{ route('employee.complaints.export_detail', ['id' => $complaint->id, 'type' => 'pdf']) }}">
                        <i class="zmdi zmdi-collection-pdf mr-2 text-danger"></i> PDF
                    </a>
                    <a class="dropdown-item" href="{{ route('employee.complaints.export_detail', ['id' => $complaint->id, 'type' => 'doc']) }}">
                        <i class="zmdi zmdi-file-text mr-2 text-primary"></i> Word
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="{{ route('employee.complaints.export_detail', ['id' => $complaint->id, 'type' => 'html']) }}" target="_blank">
                        <i class="zmdi zmdi-code mr-2 text-info"></i> HTML View
                    </a>
                    <a class="dropdown-item" href="{{ route('employee.complaints.export_detail', ['id' => $complaint->id, 'type' => 'print']) }}" target="_blank">
                        <i class="zmdi zmdi-print mr-2 text-success"></i> Print
                    </a>
                </div>
            </div>
            <a href="{{ route('employee.complaints.index') }}" class="btn btn-outline-secondary btn-round">
                <i class="zmdi zmdi-arrow-left"></i> {{ __('message.back') }}
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Main Details -->
        <div class="col-lg-8">
            <div class="card border-0 mb-4" style="border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                <div class="card-header bg-white border-0 p-4 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 font-weight-bold" style="color: #0f172a;">{{ __('message.conversation_log') }}</h5>
                    @if($complaint->status == 'pending')
                        <span class="badge-premium badge-status-pending"><i class="zmdi zmdi-time"></i> {{ __('message.pending') }}</span>
                    @elseif($complaint->status == 'in_progress')
                        <span class="badge-premium badge-status-in-progress"><i class="zmdi zmdi-spinner"></i> {{ __('message.in_progress') }}</span>
                    @else
                        <span class="badge-premium badge-status-resolved"><i class="zmdi zmdi-check-circle"></i> {{ __('message.resolved') }}</span>
                    @endif
                </div>
                <div class="card-body p-4 bg-light" style="border-radius: 0 0 20px 20px;">
                    <!-- Original Message -->
                    <div class="d-flex mb-4">
                        <div class="flex-shrink-0">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; font-weight: 800;">YO</div>
                        </div>
                        <div class="ml-3 flex-grow-1">
                            <div class="bg-white p-4" style="border-radius: 0 20px 20px 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
                                <div class="d-flex justify-content-between mb-2">
                                    <h6 class="font-weight-bold text-dark mb-0">{{ __('message.you_complainant') }}</h6>
                                    <small class="text-muted">{{ $complaint->created_at->format('d M, h:i A') }}</small>
                                </div>
                                <h5 class="font-weight-bold mb-3" style="color: #0f172a;">{{ $complaint->subject }}</h5>
                                <p class="text-secondary mb-0" style="line-height: 1.6;">{{ $complaint->message }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Replies -->
                    @foreach($complaint->replies as $reply)
                        @php $isSupport = ($reply->replier_type == 'App\Models\Admin' || $reply->replier_type == 'App\Models\SuperAdmin'); @endphp
                        <div class="d-flex mb-4 {{ $isSupport ? 'flex-row' : 'flex-row-reverse' }}">
                            <div class="flex-shrink-0 {{ $isSupport ? 'mr-3' : 'ml-3' }}">
                                <div class="{{ $isSupport ? 'bg-info' : 'bg-primary' }} text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; font-weight: 800;">
                                    {{ $isSupport ? 'AD' : 'YO' }}
                                </div>
                            </div>
                            <div class="flex-grow-1" style="max-width: 85%;">
                                <div class="bg-white p-4" style="border-radius: {{ $isSupport ? '0 20px 20px 20px' : '20px 0 20px 20px' }}; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
                                    <div class="d-flex justify-content-between mb-2">
                                        <h6 class="font-weight-bold text-dark mb-0">{{ $isSupport ? __('message.system_support') : __('message.you') }}</h6>
                                        <small class="text-muted">{{ $reply->created_at->format('d M, h:i A') }}</small>
                                    </div>
                                    <p class="text-secondary mb-0" style="line-height: 1.6;">{{ $reply->message }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    @if($complaint->status == 'resolved')
                        <div class="text-center py-4">
                            <div class="badge badge-success px-4 py-2 btn-round">
                                <i class="zmdi zmdi-check-circle mr-2"></i> {{ __('message.case_resolved_msg') }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="col-lg-4">
            <div class="card border-0 mb-4" style="border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                <div class="card-header bg-white border-0 p-4">
                    <h5 class="mb-0 font-weight-bold" style="color: #0f172a;">{{ __('message.ticket_metadata') }}</h5>
                </div>
                <div class="card-body p-4 pt-0">
                    <div class="mb-4">
                        <label class="text-muted text-uppercase font-weight-bold mb-1" style="font-size: 11px; letter-spacing: 1px;">{{ __('message.case_reference') }}</label>
                        <p class="font-weight-bold text-dark mb-0">#CMP-{{ str_pad($complaint->id, 5, '0', STR_PAD_LEFT) }}</p>
                    </div>
                    <div class="mb-4">
                        <label class="text-muted text-uppercase font-weight-bold mb-1" style="font-size: 11px; letter-spacing: 1px;">{{ __('message.priority') }}</label>
                        <div>
                            @if($complaint->priority == 'high')
                                <span class="badge-premium badge-priority-high"><i class="zmdi zmdi-alert-circle"></i> {{ __('message.high') }}</span>
                            @elseif($complaint->priority == 'medium')
                                <span class="badge-premium badge-priority-medium"><i class="zmdi zmdi-alert-polygon"></i> {{ __('message.medium') }}</span>
                            @else
                                <span class="badge-premium badge-priority-low"><i class="zmdi zmdi-info"></i> {{ __('message.low') }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="text-muted text-uppercase font-weight-bold mb-1" style="font-size: 11px; letter-spacing: 1px;">{{ __('message.department') }}</label>
                        <p class="font-weight-bold text-dark mb-0"><i class="zmdi zmdi-city mr-1"></i> {{ $complaint->department->name ?? __('message.not_assigned') }}</p>
                    </div>
                    <div class="mb-0">
                        <label class="text-muted text-uppercase font-weight-bold mb-1" style="font-size: 11px; letter-spacing: 1px;">{{ __('message.created_on') }}</label>
                        <p class="text-dark mb-0">{{ $complaint->created_at->format('F d, Y') }}</p>
                        <small class="text-muted">{{ $complaint->created_at->format('h:i:s A (T)') }}</small>
                    </div>
                </div>
            </div>

            @if($complaint->status == 'pending')
            <div class="alert alert-info border-0 p-4" style="border-radius: 20px; background: #eff6ff;">
                <h6 class="font-weight-bold text-info"><i class="zmdi zmdi-info-outline mr-2"></i> {{ __('message.note') }}</h6>
                <p class="small text-info mb-0">{{ __('message.complaint_awaiting_msg') }}</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
