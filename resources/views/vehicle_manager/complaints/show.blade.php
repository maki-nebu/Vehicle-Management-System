@extends('layouts.vehicle_manager')

@section('title', 'Complaint Details')

@section('css')
<style>
    /* Breadcrumb Styling */
    .breadcrumb {
        background: transparent !important;
        padding: 0 !important;
        margin: 0 !important;
        font-size: 13px;
    }
    
    .breadcrumb-item a {
        color: #64748b;
        text-decoration: none;
        transition: color 0.2s;
    }
    
    .breadcrumb-item a:hover {
        color: #facc15;
    }
    
    .breadcrumb-item.active {
        color: #3b82f6;
        font-weight: 600;
    }
    
    .breadcrumb-item + .breadcrumb-item::before {
        color: #cbd5e1;
    }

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

    .btn-premium {
        background: linear-gradient(135deg, #0f172a 0%, #334155 100%);
        color: #fff !important;
        border: none;
        box-shadow: 0 4px 15px rgba(15, 23, 42, 0.2);
        transition: all 0.3s ease;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h2 class="mb-0 font-weight-bold" style="color: #1a1a1a; font-size: 24px;">Manage Complaint</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 mb-0" style="font-size: 13px;">
                    <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.dashboard') }}" style="color: #64748b; text-decoration: none;"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.complaints.index') }}" style="color: #64748b; text-decoration: none;">Complaints</a></li>
                    <li class="breadcrumb-item active" style="color: #3b82f6; font-weight: 600;">Details #{{ $complaint->id }}</li>
                </ol>
            </nav>
        </div>
        <div class="col-md-6 text-md-right">
            <div class="dropdown d-inline-block mr-2">
                <button class="btn btn-premium-amber dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="background-color: #facc15; color: #0f172a; font-weight: 700; border-radius: 30px;">
                    <i class="zmdi zmdi-download"></i> {{ __('message.export') }}
                </button>
                <div class="dropdown-menu dropdown-menu-right shadow border-0" style="min-width: 180px; border-radius: 12px; z-index: 1050;">
                    <a class="dropdown-item" href="{{ route('vehicle_manager.complaints.export_detail', ['id' => $complaint->id, 'type' => 'pdf']) }}">
                        <i class="zmdi zmdi-collection-pdf mr-2 text-danger"></i> PDF Document
                    </a>
                    <a class="dropdown-item" href="{{ route('vehicle_manager.complaints.export_detail', ['id' => $complaint->id, 'type' => 'doc']) }}">
                        <i class="zmdi zmdi-file-text mr-2 text-primary"></i> Word Document
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="{{ route('vehicle_manager.complaints.export_detail', ['id' => $complaint->id, 'type' => 'html']) }}" target="_blank">
                        <i class="zmdi zmdi-code mr-2 text-info"></i> HTML Viewer
                    </a>
                    <a class="dropdown-item" href="{{ route('vehicle_manager.complaints.export_detail', ['id' => $complaint->id, 'type' => 'print']) }}" target="_blank">
                        <i class="zmdi zmdi-print mr-2 text-success"></i> Print Directly
                    </a>
                </div>
            </div>
            <a href="{{ route('vehicle_manager.complaints.index') }}" class="btn btn-outline-secondary btn-round">
                <i class="zmdi zmdi-arrow-left"></i> Back to List
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Main Conversation -->
        <div class="col-lg-8">
            <div class="card border-0 mb-4" style="border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                <div class="card-header bg-white border-0 p-4 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 font-weight-bold" style="color: #0f172a;">Conversation Log</h5>
                    <div>
                        @if($complaint->status == 'pending')
                            <span class="badge-premium badge-status-pending"><i class="zmdi zmdi-time"></i> Pending</span>
                        @elseif($complaint->status == 'in_progress')
                            <span class="badge-premium badge-status-in-progress"><i class="zmdi zmdi-spinner"></i> In Progress</span>
                        @else
                            <span class="badge-premium badge-status-resolved"><i class="zmdi zmdi-check-circle"></i> Resolved</span>
                        @endif
                    </div>
                </div>
                <div class="card-body p-4 bg-light" style="border-radius: 0 0 20px 20px;">
                    <!-- Original Message from Complainer -->
                    <div class="d-flex mb-4">
                        <div class="flex-shrink-0">
                            <div class="bg-premium-dark text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; font-weight: 800;">
                                {{ strtoupper(substr($complaint->complainer->name ?? '?', 0, 1)) }}
                            </div>
                        </div>
                        <div class="ml-3 flex-grow-1">
                            <div class="bg-white p-4" style="border-radius: 0 20px 20px 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
                                <div class="d-flex justify-content-between mb-2">
                                    <h6 class="font-weight-bold text-dark mb-0">{{ $complaint->complainer->name ?? 'User' }} (Complainer)</h6>
                                    <small class="text-muted">{{ $complaint->created_at->format('d M, h:i A') }}</small>
                                </div>
                                <h5 class="font-weight-bold mb-3" style="color: #0f172a;">{{ $complaint->subject }}</h5>
                                <p class="text-secondary mb-0" style="line-height: 1.6;">{{ $complaint->message }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Replies -->
                    @foreach($complaint->replies as $reply)
                        @php $isManager = (str_contains($reply->replier_type, 'VehicleManager') || str_contains($reply->replier_type, 'Admin')); @endphp
                        <div class="d-flex mb-4 {{ $isManager ? 'flex-row-reverse' : 'flex-row' }}">
                            <div class="flex-shrink-0 {{ $isManager ? 'ml-3' : 'mr-3' }}">
                                <div class="{{ $isManager ? 'bg-info' : 'bg-primary' }} text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; font-weight: 800;">
                                    {{ $isManager ? 'VM' : 'US' }}
                                </div>
                            </div>
                            <div class="flex-grow-1" style="max-width: 85%;">
                                <div class="bg-white p-4" style="border-radius: {{ $isManager ? '20px 0 20px 20px' : '0 20px 20px 20px' }}; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
                                    <div class="d-flex justify-content-between mb-2">
                                        <h6 class="font-weight-bold text-dark mb-0">{{ $isManager ? 'You (Vehicle Manager)' : $reply->replier->name }}</h6>
                                        <small class="text-muted">{{ $reply->created_at->format('d M, h:i A') }}</small>
                                    </div>
                                    <p class="text-secondary mb-0" style="line-height: 1.6;">{{ $reply->message }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    @if($complaint->status != 'resolved')
                    <!-- Response Form for Manager -->
                    <div class="mt-5 pt-4 border-top">
                        <form action="{{ route('vehicle_manager.complaints.reply', $complaint->id) }}" method="POST">
                            @csrf
                            <div class="form-group mb-3">
                                <label class="font-weight-bold text-uppercase text-muted small">Submit Official Reply</label>
                                <textarea name="message" class="form-control" rows="4" placeholder="Type your response here..." required style="border-radius: 12px;"></textarea>
                            </div>
                            <div class="text-right">
                                <button type="submit" class="btn btn-premium btn-round px-5">
                                    <i class="zmdi zmdi-mail-send"></i> Send Reply
                                </button>
                            </div>
                        </form>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar Meta -->
        <div class="col-lg-4">
            <!-- AI Fleet Assistant Card -->
            <div class="card border-0 mb-4" style="border-radius: 20px; background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%); box-shadow: 0 10px 30px rgba(30,27,75,0.25); color: #fff; overflow: hidden; position: relative;">
                <!-- Animated Background Pulse -->
                <div style="position: absolute; top: -50px; right: -50px; width: 150px; height: 150px; background: rgba(255,255,255,0.05); border-radius: 50%;"></div>
                
                <div class="card-body p-4 position-relative">
                    <div class="d-flex align-items-center mb-4">
                        <div class="mr-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; background: rgba(255,255,255,0.1); border-radius: 12px; border: 1px solid rgba(255,255,255,0.2);">
                            <i class="zmdi zmdi-robot" style="font-size: 24px; color: #84CEEB;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 font-weight-bold" style="letter-spacing: 0.5px;">Fleet AI Assistant</h5>
                            <small style="color: #84CEEB; font-weight: 700; text-transform: uppercase; font-size: 10px;">Automated Case Triage</small>
                        </div>
                    </div>

                    @if($complaint->ai_triaged)
                        <div class="ai-insight-item mb-3 p-3" style="background: rgba(255,255,255,0.05); border-radius: 12px; border-left: 3px solid #5680E9;">
                            <label class="d-block mb-1 font-weight-bold" style="font-size: 11px; opacity: 0.8; text-transform: uppercase;">AI Category</label>
                            <span class="font-weight-bold" style="font-size: 16px;">{{ $complaint->ai_category }}</span>
                        </div>

                        <div class="row no-gutters mb-3">
                            <div class="col-6 pr-2">
                                <div class="ai-insight-item p-3" style="background: rgba(255,255,255,0.05); border-radius: 12px; height: 100%;">
                                    <label class="d-block mb-1 font-weight-bold" style="font-size: 11px; opacity: 0.8; text-transform: uppercase;">Risk Score</label>
                                    <div class="d-flex align-items-baseline">
                                        <span class="font-weight-bold {{ $complaint->ai_risk_score > 7 ? 'text-danger' : 'text-success' }}" style="font-size: 22px;">{{ $complaint->ai_risk_score }}</span>
                                        <small class="ml-1 opacity-50">/10</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 pl-2">
                                <div class="ai-insight-item p-3" style="background: rgba(255,255,255,0.05); border-radius: 12px; height: 100%;">
                                    <label class="d-block mb-1 font-weight-bold" style="font-size: 11px; opacity: 0.8; text-transform: uppercase;">Sentiment</label>
                                    <span class="font-weight-bold d-block" style="font-size: 15px;">
                                        @if($complaint->ai_sentiment == 'Negative')
                                            <i class="zmdi zmdi-mood-bad text-warning mr-1"></i> Negative
                                        @else
                                            <i class="zmdi zmdi-mood text-success mr-1"></i> {{ $complaint->ai_sentiment }}
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="ai-insight-item p-3" style="background: rgba(86, 128, 233, 0.15); border-radius: 12px; border: 1px dashed rgba(255,255,255,0.2);">
                            <label class="d-block mb-2 font-weight-bold" style="font-size: 11px; opacity: 0.8; text-transform: uppercase;">AI Suggested Action</label>
                            <p class="mb-0" style="font-size: 13px; font-weight: 500; line-height: 1.5; color: #84CEEB;">
                                <i class="zmdi zmdi-flash mr-1"></i> {{ $complaint->ai_suggested_action }}
                            </p>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <div class="spinner-border text-light mb-2" role="status" style="width: 25px; height: 25px;"></div>
                            <p class="mb-0" style="font-size: 12px; opacity: 0.7;">AI is processing this complaint...</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card border-0 mb-4" style="border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                <div class="card-body p-4">
                    <div class="mb-4">
                        <label class="text-muted text-uppercase font-weight-bold mb-1" style="font-size: 11px; letter-spacing: 1px;">Update Case Status</label>
                        <form action="{{ route('vehicle_manager.complaints.status', $complaint->id) }}" method="GET">
                            <select name="status" class="form-control" onchange="this.form.submit()" style="border-radius: 10px; height: 45px; font-weight: 600;">
                                <option value="pending" {{ $complaint->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="in_progress" {{ $complaint->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="resolved" {{ $complaint->status == 'resolved' ? 'selected' : '' }}>Resolved</option>
                                <option value="rejected" {{ $complaint->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </form>
                    </div>
                    <div class="mb-4">
                        <label class="text-muted text-uppercase font-weight-bold mb-1" style="font-size: 11px; letter-spacing: 1px;">Priority Level</label>
                        <div>
                            @if($complaint->priority == 'high')
                                <span class="badge-premium badge-priority-high"><i class="zmdi zmdi-alert-circle"></i> High</span>
                            @elseif($complaint->priority == 'medium')
                                <span class="badge-premium badge-priority-medium"><i class="zmdi zmdi-alert-polygon"></i> Medium</span>
                            @else
                                <span class="badge-premium badge-priority-low"><i class="zmdi zmdi-info"></i> Low</span>
                            @endif
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="text-muted text-uppercase font-weight-bold mb-1" style="font-size: 11px; letter-spacing: 1px;">Complainer Type</label>
                        <p class="font-weight-bold text-dark mb-0"><i class="zmdi zmdi-account mr-1"></i> {{ class_basename($complaint->complainer_type) }}</p>
                    </div>
                    <div class="mb-0">
                        <label class="text-muted text-uppercase font-weight-bold mb-1" style="font-size: 11px; letter-spacing: 1px;">Recorded Date</label>
                        <p class="text-dark mb-0">{{ $complaint->created_at->format('F d, Y') }}</p>
                        <small class="text-muted">{{ $complaint->created_at->format('h:i:s A') }}</small>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
