@extends('layouts.admin')

@section('title', __('message.notifications'))

@section('css')
<style>
    .notif-feed {
        display: grid;
        gap: 15px;
    }
    .notif-item {
        background: #ffffff;
        border-radius: 12px;
        padding: 20px;
        display: flex;
        gap: 20px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid #edf2f7;
        text-decoration: none !important;
        position: relative;
        overflow: hidden;
    }
    .notif-item:hover {
        transform: translateX(8px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        border-color: #facc15;
    }
    .unread-item {
        border-left: 4px solid #facc15;
        background: #fffdf5;
    }
    .notif-icon-box {
        width: 55px;
        height: 55px;
        border-radius: 14px;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        color: #64748b;
        flex-shrink: 0;
        transition: all 0.3s;
    }
    .notif-item:hover .notif-icon-box {
        background: #facc15;
        color: #1e293b;
        transform: scale(1.05);
    }
    .notif-content {
        flex: 1;
    }
    .notif-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 5px;
    }
    .notif-title {
        font-size: 16px;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }
    .notif-time {
        font-size: 12px;
        color: #94a3b8;
        font-weight: 500;
    }
    .notif-msg {
        font-size: 14px;
        color: #64748b;
        line-height: 1.6;
        margin: 0;
    }
    .unread-indicator {
        position: absolute;
        top: 20px;
        right: 20px;
        width: 10px;
        height: 10px;
        background: #ef4444;
        border-radius: 50%;
        box-shadow: 0 0 10px rgba(239, 68, 68, 0.4);
    }

    /* Filters Section */
    .notif-filter-bar {
        background: #ffffff;
        padding: 15px 25px;
        border-radius: 16px;
        margin-bottom: 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.02);
    }
    .filter-btn-group {
        display: flex;
        gap: 10px;
    }
    .f-btn {
        padding: 8px 18px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        cursor: pointer;
        transition: all 0.3s;
    }
    .f-btn.active {
        background: #1e293b;
        color: #ffffff;
        border-color: #1e293b;
    }
    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: #fff;
        border-radius: 20px;
        border: 2px dashed #e2e8f0;
    }
    .empty-icon {
        font-size: 60px;
        color: #cbd5e1;
        margin-bottom: 20px;
        display: block;
    }

    /* Premium Pagination Fix */
    .premium-pagination nav {
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .premium-pagination svg {
        width: 16px !important;
        height: 16px !important;
        display: inline-block;
        vertical-align: middle;
    }
    .premium-pagination .flex.justify-between {
        display: none !important; /* Hide the detailed "Showing X to Y" part on mobile usually */
    }
    .premium-pagination nav > div:first-child {
        display: none !important; /* Hide tailwind extra wrapper */
    }
    /* Simple but clean styling for the links if they are text-based or standard */
    .premium-pagination a, .premium-pagination span {
        padding: 10px 18px;
        margin: 0 4px;
        border-radius: 8px;
        background: #fff;
        border: 1px solid #e2e8f0;
        color: #1e293b;
        font-weight: 600;
        text-decoration: none !important;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
    }
    .premium-pagination a:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
    }
    .premium-pagination span[aria-current="page"] {
        background: #1e293b !important;
        color: #fff !important;
        border-color: #1e293b !important;
    }
    /* Premium Pagination Force Fix */
    .premium-pagination .pagination {
        display: flex !important;
        list-style: none;
        padding: 0;
        margin: 0;
        justify-content: center;
        gap: 8px;
    }
    .page-item .page-link {
        padding: 10px 20px !important;
        border-radius: 10px !important;
        color: #1e293b !important;
        font-weight: 700 !important;
        border: 1px solid #e2e8f0 !important;
        background: #fff !important;
        transition: all 0.3s ease !important;
        box-shadow: 0 4px 6px rgba(0,0,0,0.02) !important;
    }
    .page-item.active .page-link {
        background: #1e293b !important;
        color: #facc15 !important;
        border-color: #1e293b !important;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.2) !important;
    }
    .page-item.disabled .page-link {
        opacity: 0.5;
        background: #f8fafc !important;
    }
    .page-link:hover {
        background: #facc15 !important;
        color: #1e293b !important;
        border-color: #facc15 !important;
        transform: translateY(-2px);
    }
</style>
@endsection

@section('content')
<div class="notif-filter-bar">
    <div class="filter-left">
        <h2 class="section-title" style="margin: 0; border: none; padding: 0;">{{ __('message.notifications') }}</h2>
    </div>
    <div class="filter-right">
        <form id="mark-all-notifications" action="{{ route('notifications.inbox.read_all') }}" method="POST" style="display:inline;">
            @csrf
        </form>
        <a href="{{ route('notifications.inbox.read_all') }}" class="btn-premium" style="padding: 10px 20px; font-size: 13px;" onclick="event.preventDefault(); document.getElementById('mark-all-notifications').submit();">
            <i class="fas fa-check-double"></i> {{ __('message.mark_all_read') }}
        </a>
    </div>
</div>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="notif-feed">
                @forelse($notifications as $notification)
                    @php
                        $iconClass = 'fa-bell';
                        $colorClass = 'primary';
                        if(Str::contains(strtolower($notification->message), ['trip', 'mission', 'car'])) {
                            $iconClass = 'fa-car';
                        } elseif(Str::contains(strtolower($notification->message), ['fuel', 'station'])) {
                            $iconClass = 'fa-gas-pump';
                        } elseif(Str::contains(strtolower($notification->message), ['complaint', 'problem'])) {
                            $iconClass = 'fa-exclamation-triangle';
                        }
                    @endphp
                    <a href="{{ route('notification.open', $notification->id) }}" class="notif-item {{ !$notification->is_read ? 'unread-item' : '' }}">
                        <div class="notif-icon-box">
                            <i class="fas {{ $iconClass }}"></i>
                        </div>
                        <div class="notif-content">
                            <div class="notif-meta">
                                <h4 class="notif-title">{{ ucfirst(str_replace('_', ' ', $notification->type)) }}</h4>
                                <span class="notif-time">{{ $notification->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="notif-msg">{!! nl2br(e(\App\Services\JsonTranslation::translate($notification->message))) !!}</p>
                        </div>
                        @if(!$notification->is_read)
                            <div class="unread-indicator"></div>
                        @endif
                    </a>
                @empty
                    <div class="empty-state">
                        <i class="fas fa-bell-slash empty-icon"></i>
                        <h3 style="color: #1e293b; font-weight: 700;">{{ __('message.no_notifications') }}</h3>
                        <p style="color: #64748b;">{{ __('message.all_caught_up') }}</p>
                    </div>
                @endforelse
            </div>

            <div class="premium-pagination mt-5">
                {{ $notifications->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
