@extends('layouts.super')

@section('title', __('message.view_message'))

@section('css')
<style>
    /* Header & Breadcrumb Styling */
    .block-header { 
        padding: 0 !important; 
        margin-bottom: 25px !important; 
    }
    
    .block-header h2 {
        color: #1a1a1a;
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 5px;
    }
    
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
</style>
@endsection

@section('content')

<div class="block-header">
    <div class="row">
        <div class="col-lg-7 col-md-6 col-sm-12">
            <h2>{{ __('message.chat_view') }}</h2>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('super_admin.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('super_admin.complaints.index') }}">{{ __('message.complaints') }}</a></li>
                <li class="breadcrumb-item active">{{ __('message.chat') }}</li>
            </ul>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-md-12">
            <div class="card modern-card chat-card-premium">
                <div class="card-header-styled d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="chat-avatar-premium">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                        <div class="chat-info-header ml-3">
                            <h4 class="mb-0 text-gold">{{ $complaint->complainer->name ?? 'Unknown' }}</h4>
                            <span class="text-white-50"><i class="fas fa-tag mr-1"></i> {{ $complaint->subject }}</span>
                        </div>
                    </div>
                    <div class="chat-actions d-flex align-items-center">
                        <div class="status-badge-wrapper mr-3">
                            <span class="badge badge-premium badge-pill {{ $complaint->status == 'resolved' ? 'badge-success' : ($complaint->status == 'in_progress' ? 'badge-info' : 'badge-warning') }}">
                                {{ strtoupper($complaint->status) }}
                            </span>
                        </div>
                        @if($complaint->status !== 'resolved')
                        <form action="{{ route('super_admin.complaints.resolve', $complaint->id) }}" method="POST" class="mr-2">
                            @csrf
                            <button type="submit" class="btn btn-outline-success btn-sm btn-round">
                                <i class="fas fa-check-circle mr-1"></i> {{ __('message.mark_as_resolved') }}
                            </button>
                        </form>
                        @endif
                        <div class="dropdown d-inline-block mr-2">
                            <button class="btn btn-outline-gold dropdown-toggle btn-sm btn-round" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-download mr-1"></i> {{ __('message.export') }}
                            </button>
                            <div class="dropdown-menu dropdown-menu-right shadow border-0" style="min-width: 200px; border-radius: 12px; z-index: 1050;">
                                <a class="dropdown-item" href="{{ route('super_admin.complaints.export_detail', ['id' => $complaint->id, 'type' => 'pdf']) }}">
                                    <i class="fas fa-file-pdf mr-2 text-danger"></i> PDF Document
                                </a>
                                <a class="dropdown-item" href="{{ route('super_admin.complaints.export_detail', ['id' => $complaint->id, 'type' => 'doc']) }}">
                                    <i class="fas fa-file-word mr-2 text-primary"></i> Word Document
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{ route('super_admin.complaints.export_detail', ['id' => $complaint->id, 'type' => 'html']) }}" target="_blank">
                                    <i class="fas fa-eye mr-2 text-info"></i> HTML Viewer
                                </a>
                                <a class="dropdown-item" href="{{ route('super_admin.complaints.export_detail', ['id' => $complaint->id, 'type' => 'print']) }}" target="_blank">
                                    <i class="fas fa-print mr-2 text-dark"></i> Print Directly
                                </a>
                            </div>
                        </div>
                        <a href="{{ route('super_admin.complaints.index') }}" class="btn btn-outline-gold btn-sm btn-round">
                            <i class="fas fa-arrow-left mr-1"></i> {{ __('message.back') }}
                        </a>
                    </div>
                </div>
                
                <div class="chat-history-wrapper">
                    <div class="chat-history-premium" id="chat-history">
                        <ul class="message-list-premium p-4 mb-0">
                            <!-- Initial Complaint Message (Incoming) -->
                            <li class="message-item-premium mb-4 message-left">
                                <div class="message-bubble-wrapper">
                                    <div class="message-bubble shadow-sm bg-white border">
                                        <p class="mb-0 message-text">{{ $complaint->message }}</p>
                                    </div>
                                    <div class="message-meta d-flex align-items-center mt-1">
                                        <span class="message-time">{{ $complaint->created_at->format('h:i A, M d') }}</span>
                                        <span class="ml-2 badge badge-light text-muted small">{{ __('Complaint') }}</span>
                                    </div>
                                </div>
                            </li>

                            @foreach($complaint->replies as $reply)
                                @php
                                    $isMe = $reply->replier_id == Auth::guard('super_admin')->id() && $reply->replier_type == get_class(Auth::guard('super_admin')->user());
                                @endphp
                                <li class="message-item-premium mb-4 {{ $isMe ? 'message-right' : 'message-left' }}">
                                    <div class="message-bubble-wrapper">
                                        <div class="message-bubble shadow-sm {{ $isMe ? 'bg-dark text-white' : 'bg-white border' }}">
                                            <p class="mb-0 message-text">{{ $reply->message }}</p>
                                        </div>
                                        <div class="message-meta d-flex align-items-center mt-1 {{ $isMe ? 'justify-content-end' : '' }}">
                                            @if(!$isMe)
                                                <span class="message-author mr-2 text-primary small font-weight-bold">{{ $reply->replier->name ?? 'Staff' }}</span>
                                            @endif
                                            <span class="message-time">{{ $reply->created_at->format('h:i A, M d') }}</span>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="chat-footer-premium p-3 border-top bg-light">
                    <form action="{{ route('super_admin.complaints.reply', $complaint->id) }}" method="POST">
                        @csrf
                        <div class="input-group input-group-modern shadow-sm">
                            <input type="text" name="message" class="form-control px-3" placeholder="{{ __('message.enter_text_here') }}" required autofocus autocomplete="off">
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-premium px-4">
                                    <i class="fas fa-paper-plane mr-1"></i> {{ __('message.reply') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('css')
<style>
/* Chat Container Styles */
.chat-card-premium {
    border: none;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    background: #fff;
    display: flex;
    flex-direction: column;
    height: 700px;
}

.card-header-styled {
    background: #0f172a; /* Dark Slate */
    padding: 20px 30px;
    border-bottom: 3px solid #facc15; /* Gold Accent */
}

.text-gold {
    color: #facc15 !important;
    font-weight: 700;
}

.chat-avatar-premium {
    width: 45px;
    height: 45px;
    background: rgba(250, 204, 21, 0.1);
    border: 2px solid #facc15;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #facc15;
    font-size: 20px;
}

/* Chat History Area */
.chat-history-wrapper {
    flex: 1;
    background-color: #f1f5f9;
    background-image: radial-gradient(#cbd5e1 0.5px, transparent 0.5px);
    background-size: 20px 20px;
    overflow: hidden;
    position: relative;
}

.chat-history-premium {
    height: 100%;
    overflow-y: auto;
    padding: 10px;
    scroll-behavior: smooth;
}

/* Custom Scrollbar */
.chat-history-premium::-webkit-scrollbar {
    width: 6px;
}
.chat-history-premium::-webkit-scrollbar-track {
    background: transparent;
}
.chat-history-premium::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}

/* Message Styles */
.message-list-premium {
    list-style: none;
    display: flex;
    flex-direction: column;
}

.message-item-premium {
    display: flex;
    max-width: 80%;
}

.message-left { align-self: flex-start; }
.message-right { align-self: flex-end; }

.message-bubble {
    padding: 12px 18px;
    border-radius: 18px;
    position: relative;
    font-size: 14.5px;
    line-height: 1.5;
}

.message-left .message-bubble {
    background: #fff;
    color: #1e293b;
    border-bottom-left-radius: 4px;
}

.message-right .message-bubble {
    background: #0f172a;
    color: #fff;
    border-bottom-right-radius: 4px;
}

.message-meta {
    font-size: 11px;
    color: #64748b;
    margin-top: 4px;
}

/* Form Styles */
.input-group-modern {
    background: #fff;
    border-radius: 30px;
    padding: 5px;
    border: 1px solid #e2e8f0;
    transition: all 0.3s;
}

.input-group-modern:focus-within {
    border-color: #facc15;
    box-shadow: 0 0 0 3px rgba(250, 204, 21, 0.2);
}

.input-group-modern .form-control {
    border: none;
    background: transparent;
}

.input-group-modern .form-control:focus { box-shadow: none; }

.btn-premium {
    background: #0f172a;
    color: #facc15;
    border: none;
    border-radius: 25px;
    font-weight: 600;
}

.btn-premium:hover { background: #1e293b; color: #facc15; }

.btn-outline-gold {
    border: 1px solid #facc15;
    color: #facc15;
    transition: all 0.3s;
}

.btn-outline-gold:hover { background: #facc15; color: #0f172a; }

.badge-pill {
    padding: 6px 12px;
    font-weight: 700;
    letter-spacing: 0.5px;
}
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const chatHistory = document.getElementById('chat-history');
        if (chatHistory) {
            chatHistory.scrollTop = chatHistory.scrollHeight;
        }
    });
</script>
@endpush
