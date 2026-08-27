@extends('layouts.super')

@section('title', __('message.chat_with') . ' ' . $admin->company_name)

@section('content')

<div class="block-header">
    <div class="row">
        <div class="col-lg-7 col-md-6 col-sm-12">
            <h2>{{ __('message.chat') }} - {{ $admin->company_name }}</h2>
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
                            <i class="fas fa-building"></i>
                        </div>
                        <div class="chat-info-header ml-3">
                            <h4 class="mb-0 text-gold">{{ $admin->company_name }}</h4>
                            <span class="text-white-50"><i class="fas fa-user-circle mr-1"></i> {{ $admin->name }}</span>
                        </div>
                    </div>
                    <div class="chat-actions">
                        <a href="{{ route('super_admin.complaints.index') }}" class="btn btn-outline-gold btn-sm btn-round">
                            <i class="fas fa-arrow-left mr-1"></i> {{ __('message.back') }}
                        </a>
                    </div>
                </div>
                
                <div class="chat-history-wrapper">
                    <div class="chat-history-premium" id="chat-history">
                        <ul class="message-list-premium p-4 mb-0">
                            @forelse($messages as $msg)
                                <li class="message-item-premium mb-4 {{ $msg->type == 'sent' ? 'message-right' : 'message-left' }}">
                                    <div class="message-bubble-wrapper">
                                        <div class="message-bubble shadow-sm">
                                            @if(!empty($msg->image))
                                                <div class="message-image-container mb-2">
                                                    <a href="{{ asset('storage/' . $msg->image) }}" target="_blank">
                                                        <img src="{{ asset('storage/' . $msg->image) }}" alt="attachment" class="img-fluid rounded-lg">
                                                    </a>
                                                </div>
                                            @endif
                                            
                                            @if(!empty($msg->message))
                                                <p class="mb-0 message-text">{{ $msg->message }}</p>
                                            @endif
                                            
                                            @if(!empty($msg->subject) && $msg->subject != 'No Subject' && $msg->type != 'sent')
                                                <div class="message-meta-subject mt-2">
                                                    <small><i class="fas fa-tag mr-1"></i> {{ $msg->subject }}</small>
                                                </div>
                                            @endif
                                        </div>
                                        
                                        <div class="message-meta d-flex align-items-center mt-1 {{ $msg->type == 'sent' ? 'justify-content-end' : '' }}">
                                            <span class="message-time">{{ $msg->created_at->format('h:i A') }}</span>
                                            
                                            @if($msg->type == 'sent')
                                                <div class="message-actions-inline ml-2">
                                                    <a href="javascript:void(0);" class="edit-msg-btn text-muted" data-id="{{ $msg->id }}" data-message="{{ $msg->message }}" title="Edit">
                                                        <i class="fas fa-edit fa-xs"></i>
                                                    </a>
                                                    <form action="{{ route('super_admin.complaints.destroy', $msg->id) }}" method="POST" onsubmit="return confirm('Delete this message?');" style="display:inline;" class="ml-1">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-danger border-0 bg-transparent p-0" title="Delete">
                                                            <i class="fas fa-trash-alt fa-xs"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </li>
                            @empty
                                <div class="empty-chat-state text-center py-5">
                                    <div class="empty-chat-icon mb-3">
                                        <i class="fas fa-comments fa-4x text-muted opacity-25"></i>
                                    </div>
                                    <p class="text-muted">{{ __('message.no_messages_yet') }}</p>
                                </div>
                            @endforelse
                        </ul>
                    </div>
                </div>

                <div class="chat-footer-premium p-3 border-top bg-light">
                    <form action="{{ route('super_admin.complaints.store') }}" method="POST" enctype="multipart/form-data" id="chat-form">
                        @csrf
                        <input type="hidden" name="admin_id" value="{{ $admin->id }}">
                        <div class="input-group input-group-modern shadow-sm">
                            <div class="input-group-prepend">
                                <label for="image-upload" class="input-group-text bg-white border-right-0" style="cursor: pointer;">
                                    <i class="fas fa-paperclip text-muted"></i>
                                </label>
                                <input type="file" name="image" id="image-upload" style="display: none;" onchange="this.form.submit()">
                            </div>
                            <input type="text" name="message" class="form-control border-left-0 border-right-0 px-2" placeholder="{{ __('message.enter_text_here') }}" autofocus autocomplete="off">
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-premium px-4">
                                    <i class="fas fa-paper-plane mr-1"></i> {{ __('message.send_message') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Message Modal -->
<div class="modal fade" id="editMessageModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="editMessageForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h4 class="title" id="defaultModalLabel">{{ __('message.edit_message') }}</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <textarea name="message" id="edit_message_input" class="form-control" rows="4"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-premium btn-round">{{ __('message.save_changes') }}</button>
                    <button type="button" class="btn btn-default btn-simple btn-round" data-dismiss="modal">{{ __('message.cancel') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('javascript')
<script>
    document.addEventListener('click', function(e) {
        // Find the closest element with the class 'edit-msg-btn'
        const btn = e.target.closest('.edit-msg-btn');
        if (btn) {
            e.preventDefault(); // Prevent default anchor behavior
            
            const id = btn.getAttribute('data-id');
            const message = btn.getAttribute('data-message');
            const form = document.querySelector('#editMessageForm');
            const textarea = document.querySelector('#edit_message_input');
            
            // Construct URL
            // Using a dummy ID to leverage route helper safely
            const baseUrl = "{{ route('super_admin.complaints.update', '0') }}";
            const finalUrl = baseUrl.replace('/0', '/' + id);
            
            form.action = finalUrl;
            textarea.value = message;
            
            // Open Modal using jQuery if available, otherwise fallback (assuming Bootstrap is mostly jQuery based)
            if (typeof $ !== 'undefined') {
                $('#editMessageModal').modal('show');
            } else {
                // If jQuery is somehow missing but Bootstrap is there? unlikely but logs it
                console.error('jQuery is not loaded to open modal');
            }
        }
    });
</script>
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
    height: 700px; /* Fixed height for the chat card */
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
    padding: 5px;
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

.message-left {
    align-self: flex-start;
}

.message-right {
    align-self: flex-end;
}

.message-bubble-wrapper {
    max-width: 100%;
}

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
    border: 1px solid #e2e8f0;
}

.message-right .message-bubble {
    background: #0f172a;
    color: #fff;
    border-bottom-right-radius: 4px;
}

.message-text {
    white-space: pre-wrap;
    word-break: break-word;
}

.message-meta {
    font-size: 11px;
    color: #64748b;
    margin-top: 4px;
}

.message-rights .message-meta {
    text-align: right;
}

.message-meta-subject {
    padding-top: 8px;
    border-top: 1px solid rgba(0,0,0,0.05);
    color: #1e293b;
    font-style: italic;
    opacity: 0.8;
}

.message-left .message-meta-subject {
     border-top: 1px solid #f1f5f9;
}

/* Image in Chat */
.message-image-container img {
    border-radius: 12px;
    cursor: pointer;
    transition: transform 0.2s;
    max-height: 250px;
    object-fit: cover;
}

.message-image-container img:hover {
    transform: scale(1.02);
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

.input-group-modern .form-control:focus {
    box-shadow: none;
}

.btn-premium {
    background: #0f172a;
    color: #facc15;
    border: none;
    border-radius: 25px;
    font-weight: 600;
}

.btn-premium:hover {
    background: #1e293b;
    color: #facc15;
}

.btn-outline-gold {
    border: 1px solid #facc15;
    color: #facc15;
    transition: all 0.3s;
}

.btn-outline-gold:hover {
    background: #facc15;
    color: #0f172a;
}

/* Actions Inline */
.message-actions-inline a, .message-actions-inline button {
    opacity: 0;
    transition: opacity 0.2s;
}

.message-item-premium:hover .message-actions-inline a, 
.message-item-premium:hover .message-actions-inline button {
    opacity: 1;
}

@media (max-width: 768px) {
    .chat-card-premium {
        height: 80vh;
    }
    .message-item-premium {
        max-width: 90%;
    }
}
</style>

<script>
    // Auto-scroll to bottom of chat
    document.addEventListener('DOMContentLoaded', function() {
        const chatHistory = document.getElementById('chat-history');
        if (chatHistory) {
            chatHistory.scrollTop = chatHistory.scrollHeight;
        }
    });
</script>
@endpush
