@extends('layouts.super')

@section('title', (__('message.chat') ?? 'Chat') . ' - ' . __('message.select_company_to_message'))

@section('breadcrumb')
    <span class="bc-active">{{ __('message.chat') ?? 'Chat' }}</span>
@endsection

@push('css')
<style>
    .bureau-chat-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 20px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
    }

    .bureau-chat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 26px rgba(15, 23, 42, 0.1);
        border-color: #facc15;
    }

    .bureau-chat-logo {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
    }

    .bureau-chat-logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 4px;
    }

    .bureau-chat-logo i {
        font-size: 24px;
        color: #1e293b;
    }

    .bureau-chat-name {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 3px;
    }

    .bureau-admin-meta {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 2px;
    }

    .btn-start-chat {
        background: #0f172a;
        color: #facc15 !important;
        border: none;
        border-radius: 12px;
        padding: 9px 16px;
        font-weight: 700;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        transition: all 0.2s ease;
    }

    .btn-start-chat:hover {
        background: #1e293b;
        color: #fde047 !important;
        text-decoration: none;
    }

    .chat-search-box {
        max-width: 320px;
        width: 100%;
    }

    .chat-search-input {
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.25);
        color: #ffffff;
        border-radius: 12px;
        padding: 8px 14px;
        font-size: 13px;
    }

    .chat-search-input::placeholder {
        color: rgba(255, 255, 255, 0.7);
    }

    .chat-search-input:focus {
        background: rgba(255, 255, 255, 0.22);
        border-color: #facc15;
        color: #ffffff;
        box-shadow: none;
        outline: none;
    }
</style>
@endpush

@section('content')
<div class="container-fluid" style="padding-top: 10px;">
    <div class="row clearfix">
        <div class="col-lg-12">
            <div class="card">
                <div class="header">
                    <h2>
                        <div class="header-icon"><i class="fas fa-comments"></i></div>
                        <div>
                            <strong>{{ __('message.chat') ?? 'Chat' }}</strong> With Bureau Admin
                            <small>{{ __('message.select_company_to_message') ?? 'Select a bureau / company to open direct chat with its admin' }}</small>
                        </div>
                    </h2>

                    <div class="chat-search-box">
                        <input type="text" id="bureauChatSearch" class="form-control chat-search-input" placeholder="Search company or admin name...">
                    </div>
                </div>

                <div class="body">
                    <div class="row" id="bureauChatGrid">
                        @forelse($admins as $admin)
                            <div class="col-xl-4 col-md-6 mb-4 bureau-chat-col" data-search="{{ strtolower(($admin->company_name ?? '') . ' ' . ($admin->name ?? '') . ' ' . ($admin->email ?? '')) }}">
                                <div class="bureau-chat-card">
                                    <div class="d-flex align-items-center mb-3" style="gap: 14px;">
                                        <div class="bureau-chat-logo">
                                            @if(!empty($admin->company_logo_url))
                                                <img src="{{ $admin->company_logo_url }}" alt="{{ $admin->company_name }}">
                                            @else
                                                <i class="fas fa-building"></i>
                                            @endif
                                        </div>
                                        <div style="min-width: 0;">
                                            <div class="bureau-chat-name text-truncate">{{ $admin->company_name }}</div>
                                            <div class="bureau-admin-meta text-truncate">
                                                <i class="fas fa-user-shield text-primary mr-1"></i> {{ $admin->name }}
                                            </div>
                                            @if($admin->email)
                                                <div class="bureau-admin-meta text-truncate" style="font-size: 12px;">
                                                    <i class="fas fa-envelope text-muted mr-1"></i> {{ $admin->email }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <a href="{{ route('super_admin.complaints.chat', $admin->id) }}" class="btn-start-chat">
                                        <i class="fas fa-comments"></i> {{ __('message.chat') ?? 'Chat' }} with Admin
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-5 text-muted">
                                <i class="fas fa-building fa-3x mb-3 opacity-50"></i>
                                <h6 class="mb-0">{{ __('message.no_companies_found') ?? 'No companies found.' }}</h6>
                            </div>
                        @endforelse
                    </div>

                    <div id="bureauChatNoResults" class="text-center py-4 text-muted" style="display: none;">
                        <i class="fas fa-search fa-2x mb-2 opacity-50"></i>
                        <p class="mb-0">No matching company or admin found.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('javascript')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('bureauChatSearch');
    const items = Array.from(document.querySelectorAll('.bureau-chat-col'));
    const noResults = document.getElementById('bureauChatNoResults');

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const q = this.value.trim().toLowerCase();
            let visible = 0;

            items.forEach(item => {
                const hay = item.getAttribute('data-search') || '';
                const show = !q || hay.includes(q);
                item.style.display = show ? '' : 'none';
                if (show) visible++;
            });

            if (noResults) {
                noResults.style.display = (items.length > 0 && visible === 0) ? 'block' : 'none';
            }
        });
    }
});
</script>
@endsection
