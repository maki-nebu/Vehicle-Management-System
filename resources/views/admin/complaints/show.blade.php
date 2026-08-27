@extends('layouts.admin')

@section('title', 'Complaint Detail #' . $complaint->id)

@section('css')
<style>
    /* Premium Header */
    .header-icon {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #f1c40f 0%, #d4ac0d 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        box-shadow: 0 4px 15px rgba(241, 196, 15, 0.3);
    }
    .header-icon i {
        font-size: 24px;
        color: #1a1a2e;
    }

    /* Discussion Thread Premium / Windows Phone Style */
    .chat-container {
        background: #000000;
        padding: 25px 20px;
        max-height: 600px;
        overflow-y: auto;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .message-bubble {
        max-width: 75%;
        margin-bottom: 25px;
        padding: 12px 16px;
        border-radius: 0;
        position: relative;
        box-shadow: none;
        word-wrap: break-word;
    }
    
    .message-bubble::before {
        content: '';
        position: absolute;
        top: -12px;
        left: 0;
        width: 0;
        height: 0;
        border-bottom: 12px solid;
        border-right: 12px solid transparent;
    }
    
    .message-admin {
        background: #800080; /* Purple Windows Phone */
        color: #ffffff;
        margin-left: auto;
        border: none;
    }
    
    .message-admin::before {
        border-bottom-color: #800080;
    }
    
    .message-user {
        background: #2095d2; /* Blue Windows Phone */
        color: #ffffff;
        margin-right: auto;
        border: none;
    }
    
    .message-user::before {
        border-bottom-color: #2095d2;
    }
    
    .message-time {
        font-size: 11px;
        opacity: 0.7;
        margin-top: 6px;
        display: block;
        text-align: left;
    }

    /* Info Sidebar */
    .info-card {
        border-radius: 15px;
        border: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    .info-card .header {
        border-bottom: 1px solid #eee;
        padding: 15px 20px;
    }
    
    /* Respond Form */
    .reply-area {
        background: #fff;
        padding: 20px;
        border-radius: 15px;
        box-shadow: 0 -5px 20px rgba(0,0,0,0.05);
        margin-top: 20px;
    }
    
    .btn-respond {
        background: linear-gradient(135deg, #f1c40f 0%, #d4ac0d 100%);
        color: #1a1a2e;
        border: none;
        font-weight: 700;
        padding: 12px 30px;
        border-radius: 30px;
        box-shadow: 0 4px 15px rgba(241, 196, 15, 0.3);
    }

    body.theme-dark .message-user {
        background: #252536;
        color: #eee;
        border-color: #2d2d3f;
    }
    body.theme-dark .chat-container {
        background: #161625;
    }
</style>
@stop

@section('content')
<div class="container-fluid" style="padding-top: 10px;">
    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Review Complaint</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.complaints.index') }}">Complaints</a></li>
                    <li class="breadcrumb-item active">View & Respond</li>
                </ul>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12 text-right">
                <div class="dropdown d-inline-block">
                    <button class="btn btn-premium-amber dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="background-color: #facc15; color: #1a1a2e; font-weight: 700; border-radius: 30px;">
                        <i class="zmdi zmdi-download"></i> {{ __('message.export') }}
                    </button>
                    <div class="dropdown-menu dropdown-menu-right shadow border-0" style="min-width: 180px; border-radius: 12px; z-index: 1050;">
                        <a class="dropdown-item" href="{{ route('admin.complaints.export', ['id' => $complaint->id, 'type' => 'pdf']) }}">
                            <i class="zmdi zmdi-collection-pdf mr-2 text-danger"></i> PDF
                        </a>
                        <a class="dropdown-item" href="{{ route('admin.complaints.export', ['id' => $complaint->id, 'type' => 'doc']) }}">
                            <i class="zmdi zmdi-file-text mr-2 text-primary"></i> Word
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="{{ route('admin.complaints.export', ['id' => $complaint->id, 'type' => 'html']) }}" target="_blank">
                            <i class="zmdi zmdi-code mr-2 text-info"></i> HTML View
                        </a>
                        <a class="dropdown-item" href="{{ route('admin.complaints.export', ['id' => $complaint->id, 'type' => 'print']) }}" target="_blank">
                            <i class="zmdi zmdi-print mr-2 text-success"></i> Print
                        </a>
                    </div>
                </div>
                <a href="{{ route('admin.complaints.index') }}" class="btn btn-default btn-round btn-simple">BACK TO LIST</a>
            </div>
        </div>
    </div>

        <div class="row clearfix">
            <!-- Sidebar Info -->
            <div class="col-lg-4">
                <div class="card info-card">
                    <div class="header">
                        <h2><strong>Submission</strong> Details</h2>
                    </div>
                    <div class="body">
                        <div class="text-center mb-4">
                            <div class="avatar-circle mx-auto mb-3" style="width: 80px; height: 80px; background: #f1c40f; color: #1a1a2e; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-size: 30px; font-weight: 700;">
                                {{ strtoupper(substr($complaint->complainer->name ?? 'U', 0, 1)) }}
                            </div>
                            <h5 class="mb-0">{{ $complaint->complainer->name ?? 'Unknown' }}</h5>
                            <span class="text-muted small">{{ class_basename($complaint->complainer_type) }}</span>
                        </div>
                        
                        <hr>
                        
                        <div class="mb-3">
                            <label class="text-muted small font-weight-bold uppercase">Subject</label>
                            <h6>{{ $complaint->subject }}</h6>
                        </div>
                        
                        <div class="mb-3">
                            <label class="text-muted small font-weight-bold uppercase">Priority</label>
                            <div>
                                <span class="badge-premium badge-priority-{{ $complaint->priority }}">
                                    {{ strtoupper($complaint->priority) }}
                                </span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="text-muted small font-weight-bold uppercase">Current Status</label>
                            <form action="{{ route('admin.complaints.status', $complaint->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <select name="status" class="form-control" onchange="this.form.submit()">
                                    <option value="pending" {{ $complaint->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="in_progress" {{ $complaint->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="resolved" {{ $complaint->status == 'resolved' ? 'selected' : '' }}>Resolved</option>
                                    <option value="rejected" {{ $complaint->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chat / Response Area -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="header">
                        <div class="d-flex align-items-center">
                            <div class="header-icon"><i class="zmdi zmdi-comments"></i></div>
                            <div>
                                <h2><strong>Conversation</strong> History</h2>
                                <small>Interactive thread with staff/driver</small>
                            </div>
                        </div>
                    </div>
                    <div class="body">
                        <div class="chat-container">
                            <!-- Initial Complaint -->
                            <div class="message-bubble message-user">
                                <div class="font-weight-bold mb-1">{{ $complaint->complainer->name ?? 'User' }}</div>
                                {{ $complaint->message }}
                                <span class="message-time">{{ $complaint->created_at->diffForHumans() }}</span>
                            </div>

                            <!-- Replies -->
                            @foreach($complaint->replies as $reply)
                            <div class="message-bubble {{ str_contains($reply->replier_type, 'Admin') ? 'message-admin' : 'message-user' }}">
                                <div class="font-weight-bold mb-1">{{ $reply->replier->name ?? 'User' }}</div>
                                {{ $reply->message }}
                                <span class="message-time">{{ $reply->created_at->diffForHumans() }}</span>
                            </div>
                            @endforeach
                        </div>

                        <!-- Response Form -->
                        <div class="reply-area">
                            <form action="{{ route('admin.complaints.reply', $complaint->id) }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label class="font-weight-bold">Quick Response</label>
                                    <textarea name="message" class="form-control" rows="4" placeholder="Type your response to staff/driver here..." required></textarea>
                                </div>
                                <div class="text-right">
                                    <button type="submit" class="btn btn-respond">
                                        <i class="zmdi zmdi-mail-send"></i> SEND RESPONSE
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
