@extends('layouts.super')

@section('title', 'Notifications')

@section('content')
<div class="main-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="page-header-content d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="page-title text-white mb-1">
                            <i class="fas fa-bell text-warning mr-2"></i>
                            System Notifications
                        </h1>
                        <p class="text-muted mb-0">Manage all system alerts and notifications</p>
                    </div>
                    <div class="d-flex gap-2">
                        @if($notifications->where('is_read', false)->count() > 0)
                            <a href="{{ route('super_admin.notifications.markAllRead') }}" 
                               class="btn btn-warning btn-sm">
                                <i class="fas fa-check-double mr-1"></i>
                                Mark All Read ({{ $notifications->where('is_read', false)->count() }})
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Notifications List -->
        <div class="row">
            <div class="col-12">
                <div class="premium-card">
                    <div class="card-header bg-dark">
                        <h5 class="card-title mb-0 text-white">
                            <i class="fas fa-inbox mr-2"></i>
                            All Notifications
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        @forelse($notifications as $notification)
                            <div class="notification-item {{ !$notification->is_read ? 'unread' : '' }}" 
                                 data-notification-id="{{ $notification->id }}">
                                <div class="notification-content">
                                    <div class="notification-icon notif-type-{{ $notification->type }}">
                                        @switch($notification->type)
                                            @case('request')
                                                <i class="fas fa-file-alt"></i>
                                                @break
                                            @case('complaint')
                                                <i class="fas fa-exclamation-triangle"></i>
                                                @break
                                            @case('approval')
                                                <i class="fas fa-check-circle"></i>
                                                @break
                                            @case('system')
                                                <i class="fas fa-cog"></i>
                                                @break
                                            @case('fuel_request')
                                                <i class="fas fa-gas-pump"></i>
                                                @break
                                            @case('trip_overdue')
                                                <i class="fas fa-clock"></i>
                                                @break
                                            @case('bureau_request')
                                                <i class="fas fa-building"></i>
                                                @break
                                            @case('user_created')
                                                <i class="fas fa-user-plus"></i>
                                                @break
                                            @case('report_submitted')
                                                <i class="fas fa-file-alt"></i>
                                                @break
                                            @default
                                                <i class="fas fa-bell"></i>
                                        @endswitch
                                    </div>
                                    <div class="notification-details">
                                        <div class="notification-header">
                                            <h6 class="notification-title mb-1">
                                                {{ $notification->title ?: 'System Notification' }}
                                            </h6>
                                            <span class="notification-time text-muted">
                                                {{ $notification->created_at->diffForHumans() }}
                                            </span>
                                        </div>
                                        <p class="notification-message mb-2 text-muted">
                                            {{ \App\Services\JsonTranslation::translate($notification->message) }}
                                        </p>
                                        @if($notification->data)
                                            <div class="notification-meta">
                                                @foreach($notification->data as $key => $value)
                                                    <span class="badge badge-light mr-1">
                                                        {{ ucfirst($key) }}: {{ $value }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                    <div class="notification-actions">
                                        @if(!$notification->is_read)
                                            <span class="unread-indicator"></span>
                                        @endif
                                        @if($notification->link)
                                            <a href="{{ route('super_admin.notifications.read', $notification->id) }}" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye mr-1"></i>
                                                View Details
                                            </a>
                                        @else
                                            <a href="{{ route('super_admin.notifications.read', $notification->id) }}" 
                                               class="btn btn-sm btn-outline-secondary">
                                                <i class="fas fa-check mr-1"></i>
                                                Mark Read
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state text-center py-5">
                                <div class="empty-icon mb-3">
                                    <i class="fas fa-bell-slash text-muted" style="font-size: 3rem;"></i>
                                </div>
                                <h5 class="text-muted mb-2">No Notifications</h5>
                                <p class="text-muted">You're all caught up! No new notifications at this time.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Pagination -->
                @if($notifications->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $notifications->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.premium-card {
    background: rgba(255, 255, 255, 0.98);
    border-radius: 16px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    overflow: hidden;
}

.notification-item {
    border-bottom: 1px solid #f1f5f9;
    transition: all 0.3s ease;
}

.notification-item:hover {
    background-color: #f8fafc;
}

.notification-item.unread {
    background-color: rgba(59, 130, 246, 0.02);
    border-left: 4px solid #3b82f6;
}

.notification-content {
    display: flex;
    align-items: flex-start;
    padding: 20px;
    gap: 15px;
}

.notification-icon {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8fafc;
    border-radius: 10px;
    font-size: 16px;
    flex-shrink: 0;
}

/* Notification type specific colors */
.notification-icon.notif-type-bureau_request { background: rgba(168, 85, 247, 0.1); color: #a855f7; }
.notification-icon.notif-type-user_created { background: rgba(34, 197, 94, 0.1); color: #22c55e; }
.notification-icon.notif-type-report_submitted { background: rgba(249, 115, 22, 0.1); color: #f97316; }
.notification-icon.notif-type-complaint { background: rgba(234, 179, 8, 0.1); color: #eab308; }
.notification-icon.notif-type-fuel_request { background: rgba(99, 102, 241, 0.1); color: #6366f1; }
.notification-icon.notif-type-approval { background: rgba(16, 185, 129, 0.1); color: #10b981; }
.notification-icon.notif-type-system { background: rgba(107, 114, 128, 0.1); color: #6b7280; }
.notification-icon.notif-type-request { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
.notification-icon.notif-type-trip_overdue { background: rgba(239, 68, 68, 0.1); color: #ef4444; }

.notification-details {
    flex: 1;
}

.notification-header {
    display: flex;
    justify-content: between;
    align-items: flex-start;
    margin-bottom: 8px;
}

.notification-title {
    color: #1e293b;
    font-weight: 600;
    font-size: 15px;
    margin: 0;
    flex: 1;
}

.notification-time {
    font-size: 12px;
    white-space: nowrap;
    margin-left: 10px;
}

.notification-message {
    color: #64748b;
    font-size: 14px;
    line-height: 1.5;
    margin: 0;
}

.notification-meta {
    margin-top: 8px;
}

.notification-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
}

.unread-indicator {
    width: 8px;
    height: 8px;
    background: #3b82f6;
    border-radius: 50%;
    display: inline-block;
}

.empty-state {
    padding: 60px 20px;
}

.page-header-content {
    background: rgba(15, 23, 42, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 24px;
}

.page-title {
    font-size: 28px;
    font-weight: 800;
    margin: 0;
}

@media (max-width: 768px) {
    .notification-content {
        flex-direction: column;
        gap: 10px;
    }
    
    .notification-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .notification-time {
        margin-left: 0;
        margin-top: 4px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-refresh notifications every 30 seconds
    setInterval(function() {
        // Only refresh if there are unread notifications
        const unreadCount = document.querySelectorAll('.notification-item.unread').length;
        if (unreadCount > 0) {
            // Optional: Add a subtle refresh mechanism
            console.log('Checking for new notifications...');
        }
    }, 30000);
});
</script>
@endsection