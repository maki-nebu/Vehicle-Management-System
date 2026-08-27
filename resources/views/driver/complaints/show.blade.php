@extends('layouts.driver')

@section('title', __('message.complaint_details'))

@section('css')
<style>
    :root {
        --primary-gold: #facc15;
        --secondary-gold: #eab308;
        --dark-bg: #0f172a;
        --dark-surface: #1e293b;
        --light-bg: #f8fafc;
        --text-main: #334155;
        --text-muted: #64748b;
    }

    /* Page Layout */
    .content-wrapper {
        padding: 20px;
        background: #f1f5f9;
        min-height: 100vh;
    }

    /* Header Section */
    .page-header-premium {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }
    .page-title h2 {
        font-size: 24px;
        font-weight: 800;
        color: var(--dark-bg);
        margin: 0;
        letter-spacing: -0.5px;
    }
    .breadcrumb-premium {
        background: transparent;
        padding: 0;
        margin: 5px 0 0;
        font-size: 13px;
    }
    .breadcrumb-premium .breadcrumb-item a { color: var(--text-muted); }
    .breadcrumb-premium .breadcrumb-item.active { color: var(--secondary-gold); font-weight: 600; }

    /* Main Card */
    .complaint-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }

    /* Card Header */
    .complaint-header {
        background: var(--dark-bg);
        padding: 25px 30px;
        position: relative;
        overflow: hidden;
    }
    .complaint-header::before {
        content: '';
        position: absolute;
        top: 0; right: 0;
        width: 150px; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(250, 204, 21, 0.1));
        transform: skewX(-20deg);
    }
    
    .subject-line {
        color: #fff;
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .status-badge {
        font-size: 11px;
        padding: 4px 10px;
        border-radius: 20px;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.5px;
    }
    .status-pending { background: rgba(251, 191, 36, 0.2); color: #fbbf24; border: 1px solid rgba(251, 191, 36, 0.3); }
    .status-resolved { background: rgba(52, 211, 153, 0.2); color: #34d399; border: 1px solid rgba(52, 211, 153, 0.3); }
    .status-in_progress { background: rgba(96, 165, 250, 0.2); color: #60a5fa; border: 1px solid rgba(96, 165, 250, 0.3); }

    .meta-info {
        color: #94a3b8;
        font-size: 13px;
        display: flex;
        gap: 20px;
    }
    .meta-info i { color: var(--primary-gold); margin-right: 5px; }

    /* Message Thread */
    .thread-container {
        padding: 30px;
        background: #f8fafc;
        max-height: 600px;
        overflow-y: auto;
    }

    .message-item {
        display: flex;
        gap: 15px;
        margin-bottom: 25px;
        animation: fadeIn 0.3s ease-up;
    }
    .message-item.is-me {
        flex-direction: row-reverse;
    }

    .avatar-box {
        width: 45px; height: 45px;
        background: #fff;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; color: var(--dark-bg);
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        border: 2px solid #e2e8f0;
        font-size: 16px;
        flex-shrink: 0;
    }
    .message-item.is-me .avatar-box {
        background: var(--dark-bg);
        color: var(--primary-gold);
        border-color: var(--dark-bg);
    }
    .message-item.is-admin .avatar-box {
        background: #ef4444; /* Alert color for importance, or standard admin color */
        color: #fff;
        border-color: #ef4444;
    }

    .message-content-box {
        max-width: 70%;
        background: #fff;
        padding: 15px 20px;
        border-radius: 0 15px 15px 15px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.03);
        border: 1px solid #e2e8f0;
        position: relative;
    }
    .message-item.is-me .message-content-box {
        background: var(--dark-bg); /* Dark bubble for me */
        color: #f1f5f9;
        border-radius: 15px 0 15px 15px;
        border: none;
    }
    .message-item.is-me .message-content-box p { color: #f1f5f9; }
    
    .message-sender {
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 5px;
        color: var(--text-muted);
        display: block;
    }
    .message-item.is-me .message-sender { text-align: right; color: #94a3b8; }

    .message-text {
        font-size: 14px;
        line-height: 1.6;
        color: var(--text-main);
        margin: 0;
    }
    
    .message-time {
        font-size: 11px;
        color: #94a3b8;
        margin-top: 5px;
        display: block;
        text-align: right;
    }
    .message-item.is-me .message-time { color: rgba(255,255,255,0.5); }

    /* Reply Area */
    .reply-area {
        background: #fff;
        padding: 25px 30px;
        border-top: 1px solid #e2e8f0;
    }
    .reply-input {
        background: #f8fafc;
        border: 2px solid #e2e8f0;
        border-radius: 15px;
        padding: 15px;
        width: 100%;
        resize: none;
        font-size: 14px;
        transition: all 0.2s;
    }
    .reply-input:focus {
        background: #fff;
        border-color: var(--primary-gold);
        outline: none;
        box-shadow: 0 0 0 4px rgba(250, 204, 21, 0.1);
    }
    
    .btn-send-reply {
        background: var(--dark-bg);
        color: #fff;
        font-weight: 700;
        padding: 12px 30px;
        border-radius: 12px;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 15px;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.2);
    }
    .btn-send-reply i { color: var(--primary-gold); }
    .btn-send-reply:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(15, 23, 42, 0.3);
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection

@section('content')
<div class="content-wrapper">
    <!-- Header -->
    <div class="page-header-premium">
        <div class="page-title">
            <h2>{{ __('message.complaint_details') }}</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-premium">
                    <li class="breadcrumb-item"><a href="{{ route('driver.dashboard') }}">{{ __('message.dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('driver.complaints.index') }}">{{ __('message.complaints') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('message.details') }}</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex align-items-center gap-2">
            <div class="dropdown d-inline-block">
                <button class="btn dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="background-color: #facc15; color: #0f172a; font-weight: 700; border-radius: 10px;">
                    <i class="zmdi zmdi-download"></i> {{ __('message.export') }}
                </button>
                <div class="dropdown-menu dropdown-menu-right shadow border-0" style="min-width: 180px; border-radius: 12px; z-index: 1050;">
                    <a class="dropdown-item" href="{{ route('driver.complaints.export_detail', ['id' => $complaint->id, 'type' => 'pdf']) }}">
                        <i class="zmdi zmdi-collection-pdf mr-2 text-danger"></i> PDF
                    </a>
                    <a class="dropdown-item" href="{{ route('driver.complaints.export_detail', ['id' => $complaint->id, 'type' => 'doc']) }}">
                        <i class="zmdi zmdi-file-text mr-2 text-primary"></i> Word
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="{{ route('driver.complaints.export_detail', ['id' => $complaint->id, 'type' => 'html']) }}" target="_blank">
                        <i class="zmdi zmdi-code mr-2 text-info"></i> HTML View
                    </a>
                    <a class="dropdown-item" href="{{ route('driver.complaints.export_detail', ['id' => $complaint->id, 'type' => 'print']) }}" target="_blank">
                        <i class="zmdi zmdi-print mr-2 text-success"></i> Print
                    </a>
                </div>
            </div>
            <a href="{{ route('driver.complaints.index') }}" class="btn btn-light" style="border-radius: 10px; font-weight: 600; color: #64748b;">
                <i class="zmdi zmdi-arrow-left"></i> {{ __('message.back') }}
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="complaint-card">
                <!-- Card Header -->
                <div class="complaint-header">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="subject-line">
                                {{ $complaint->subject }}
                                @if($complaint->status == 'pending')
                                    <span class="status-badge status-pending">{{ __('message.pending') }}</span>
                                @elseif($complaint->status == 'resolved')
                                    <span class="status-badge status-resolved">{{ __('message.resolved') }}</span>
                                @else
                                    <span class="status-badge status-in_progress">{{ __('message.in_progress') }}</span>
                                @endif
                            </div>
                            <div class="meta-info">
                                <span><i class="zmdi zmdi-calendar-alt"></i> {{ $complaint->created_at->format('M d, Y') }} at {{ $complaint->created_at->format('h:i A') }}</span>
                                <span><i class="zmdi zmdi-label"></i> {{ ucfirst($complaint->priority) }} Priority</span>
                            </div>
                        </div>
                        <div class="text-right">
                             <div style="width: 40px; height: 40px; background: rgba(255,255,255,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="zmdi zmdi-comment-alt-text" style="color: #facc15; font-size: 20px;"></i>
                             </div>
                        </div>
                    </div>
                </div>

                <!-- Chat Thread -->
                <div class="thread-container">
                    <!-- Original Complaint -->
                    <div class="message-item is-me">
                        <div class="avatar-box">
                            <i class="zmdi zmdi-account"></i>
                        </div>
                        <div class="message-content-box">
                            <span class="message-sender">{{ __('message.you') }}</span>
                            <p class="message-text">{{ $complaint->message }}</p>
                            <span class="message-time">{{ $complaint->created_at->diffForHumans() }}</span>
                        </div>
                    </div>

                    <!-- Replies -->
                    @foreach($complaint->replies as $reply)
                        @php
                            $isMe = $reply->replier_id == Auth::guard('driver')->id();
                            $isAdmin = str_contains($reply->replier_type, 'Admin') || str_contains($reply->replier_type, 'Director') || str_contains($reply->replier_type, 'DeptHead'); 
                        @endphp
                        <div class="message-item {{ $isMe ? 'is-me' : ($isAdmin ? 'is-admin' : '') }}">
                            <div class="avatar-box">
                                @if($isMe)
                                    <i class="zmdi zmdi-account"></i>
                                @elseif($isAdmin)
                                    <i class="zmdi zmdi-shield-security"></i>
                                @else
                                    <i class="zmdi zmdi-face"></i>
                                @endif
                            </div>
                            <div class="message-content-box">
                                <span class="message-sender">
                                    {{ $isMe ? __('message.you') : ($reply->replier->name ?? 'System User') }}
                                    @if($isAdmin) <span class="badge badge-danger ml-1" style="font-size: 8px;">ADMIN</span> @endif
                                </span>
                                <p class="message-text">{{ $reply->message }}</p>
                                <span class="message-time">{{ $reply->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Reply Input -->
                <div class="reply-area">
                    <form action="{{ route('driver.complaints.reply', $complaint->id) }}" method="POST">
                        @csrf
                        <div class="form-group mb-0">
                            <textarea name="message" class="reply-input" rows="3" placeholder="{{ __('message.type_your_reply_here') }}..." required></textarea>
                        </div>
                        <div class="text-right">
                            <button type="submit" class="btn-send-reply">
                                <i class="zmdi zmdi-mail-send"></i> {{ __('message.send_reply') }}
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
