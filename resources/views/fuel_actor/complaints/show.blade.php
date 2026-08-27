@extends('layouts.fuel_actor')

@section('title', 'Complaint Details')

@section('css')
<style>
    .badge-premium {
        padding: 4px 10px; border-radius: 12px; font-weight: 700; font-size: 10px;
        text-transform: uppercase; display: inline-flex; align-items: center; gap: 5px;
    }
    .badge-status-pending { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; }
    .badge-status-resolved { background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }
    
    .btn-premium {
        background: linear-gradient(135deg, #0f172a 0%, #334155 100%);
        color: #fff !important; border: none; box-shadow: 0 4px 15px rgba(15,23,42,0.2);
    }
    .chat-container {
        background: #f8fafc; border-radius: 20px; padding: 30px;
    }
    .message-bubble {
        padding: 20px; border-radius: 20px; margin-bottom: 25px; max-width: 85%;
        box-shadow: 0 4px 6px rgba(0,0,0,0.02);
    }
    .message-sent { background: #fff; margin-right: auto; border-bottom-left-radius: 2px; }
    .message-received { background: #e2e8f0; margin-left: auto; border-bottom-right-radius: 2px; }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h2 class="mb-0 font-weight-bold">Complaint #{{ $complaint->id }}</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('fuel.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('fuel.complaints') }}">Complaints</a></li>
                    <li class="breadcrumb-item active">Details</li>
                </ol>
            </nav>
        </div>
        <div class="col-md-6 text-md-right">
            <div class="dropdown d-inline-block mr-2">
                <button class="btn btn-warning btn-round dropdown-toggle" type="button" data-toggle="dropdown" style="background-color: #facc15; border: none; color: #0f172a; font-weight: 700;">
                    <i class="zmdi zmdi-download mr-1"></i> {{ __('message.export') }}
                </button>
                <div class="dropdown-menu dropdown-menu-right shadow border-0" style="border-radius: 12px;">
                    <a class="dropdown-item" href="{{ route('fuel.complaints.export_detail', ['id' => $complaint->id, 'type' => 'pdf']) }}">
                        <i class="zmdi zmdi-collection-pdf mr-2 text-danger"></i> PDF Document
                    </a>
                    <a class="dropdown-item" href="{{ route('fuel.complaints.export_detail', ['id' => $complaint->id, 'type' => 'doc']) }}">
                        <i class="zmdi zmdi-file-text mr-2 text-primary"></i> Word Document
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="{{ route('fuel.complaints.export_detail', ['id' => $complaint->id, 'type' => 'html']) }}" target="_blank">
                        <i class="zmdi zmdi-code mr-2 text-info"></i> HTML Viewer
                    </a>
                    <a class="dropdown-item" href="{{ route('fuel.complaints.export_detail', ['id' => $complaint->id, 'type' => 'print']) }}" target="_blank">
                        <i class="zmdi zmdi-print mr-2 text-success"></i> Print Directly
                    </a>
                </div>
            </div>
            <a href="{{ route('fuel.complaints') }}" class="btn btn-outline-secondary btn-round">
                <i class="zmdi zmdi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 mb-4 chat-container shadow-sm">
                <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center p-0 mb-4">
                    <h5 class="mb-0 font-weight-bold">Communication History</h5>
                    <div>
                        @if($complaint->status == 'pending')
                            <span class="badge-premium badge-status-pending"><i class="zmdi zmdi-time"></i> Pending</span>
                        @else
                            <span class="badge-premium badge-status-resolved"><i class="zmdi zmdi-check-circle"></i> Resolved</span>
                        @endif
                    </div>
                </div>

                <!-- Original Message -->
                <div class="message-bubble message-sent">
                    <div class="d-flex justify-content-between mb-2">
                        <h6 class="font-weight-bold text-dark mb-0">You (Fuel Actor)</h6>
                        <small class="text-muted">{{ $complaint->created_at->format('M d, h:i A') }}</small>
                    </div>
                    <h5 class="font-weight-bold mb-3">{{ $complaint->subject }}</h5>
                    <p class="mb-0">{{ $complaint->message }}</p>
                </div>

                <!-- Replies -->
                @foreach($complaint->replies as $reply)
                    <div class="message-bubble message-received">
                        <div class="d-flex justify-content-between mb-2">
                            <h6 class="font-weight-bold text-dark mb-0">Management Response</h6>
                            <small class="text-muted">{{ $reply->created_at->format('M d, h:i A') }}</small>
                        </div>
                        <p class="mb-0">{{ $reply->message }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                <div class="card-header bg-white border-0 p-4">
                    <h5 class="mb-0 font-weight-bold">Complaint Details</h5>
                </div>
                <div class="card-body p-4 pt-0">
                    <div class="mb-4">
                        <label class="text-muted small font-weight-bold text-uppercase">Priority</label>
                        <div>
                            <span class="badge badge-{{ $complaint->priority == 'high' ? 'danger' : ($complaint->priority == 'medium' ? 'warning' : 'success') }}">
                                {{ ucfirst($complaint->priority) }}
                            </span>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="text-muted small font-weight-bold text-uppercase">Current Status</label>
                        <div>
                            @if($complaint->status == 'pending')
                                <span class="badge badge-warning">Awaiting Response</span>
                            @else
                                <span class="badge badge-success">Resolved</span>
                            @endif
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="text-muted small font-weight-bold text-uppercase">Submission Date</label>
                        <p class="text-dark mb-0">{{ $complaint->created_at->format('F d, Y') }}</p>
                        <small class="text-muted">{{ $complaint->created_at->format('h:i A') }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
