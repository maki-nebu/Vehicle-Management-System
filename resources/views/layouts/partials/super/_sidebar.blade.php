@php
use App\Helpers\NotificationHelper;
use App\Models\Report;

// Count unread notifications for Super Admin
$receiveCount = NotificationHelper::unreadCount('receive_request');
$fuelCount = NotificationHelper::unreadCount('fuel_request');
$statusCount = NotificationHelper::unreadCount('status_update');
$reportCount = Report::where('is_submitted', true)->where('is_seen_by_super_admin', false)->count();
@endphp

<div class="sidebar">
    <!-- Header -->
    <div class="sidebar-header-premium">
        <div class="avatar-container">
            @if(Auth::guard('super_admin')->check() && Auth::guard('super_admin')->user()->profile_photo)
                @php
                    $userImage = Auth::guard('super_admin')->user()->profile_photo;
                    $imageUrl = null;
                    if (strlen($userImage) > 500) {
                         $imageUrl = 'data:image/jpeg;base64,' . base64_encode($userImage);
                    } else {
                        $imageUrl = asset(Str::startsWith($userImage, 'storage/') ? $userImage : 'storage/'.$userImage);
                    }
                @endphp
                <img src="{{ $imageUrl }}?t={{ time() }}" alt="Super Admin" class="profile-img-premium">
            @else
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::guard('super_admin')->check() ? Auth::guard('super_admin')->user()->name : 'Super Admin') }}&background=facc15&color=1e293b&size=128" alt="Super Admin" class="profile-img-premium">
            @endif
            <div class="online-status"></div>
        </div>
        <div class="user-info-premium">
            <h3 class="user-name">{{ Auth::guard('super_admin')->check() ? Auth::guard('super_admin')->user()->name : 'Super Admin' }}</h3>
            <p class="user-role">System Overseer</p>
        </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="sidebar-nav">
        <div class="menu-category">{{ __('Main Navigation') }}</div>
        <ul class="menu-list">

            <!-- Dashboard -->
            <li>
                <a href="{{ route('super_admin.dashboard') }}"
                   class="menu-link {{ request()->routeIs('super_admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-th-large"></i>
                    <span>{{ __('message.dashboard') }}</span>
                </a>
            </li>

            <div class="menu-category">{{ __('Management') }}</div>

            <!-- Manage Admins -->
            <li>
                <a href="{{ route('super_admin.admins.index') }}"
                   class="menu-link {{ request()->routeIs('super_admin.admins.*') ? 'active' : '' }}">
                    <i class="fas fa-user-shield"></i>
                    <span>{{ __('message.manage_admins') }}</span>
                </a>
            </li>

            <!-- Company Requests -->
            <li>
                <a href="{{ route('super_admin.requests.index') }}"
                   class="menu-link {{ request()->routeIs('super_admin.requests.*') ? 'active' : '' }}">
                    <i class="fas fa-building"></i>
                    <span>{{ __('message.company_requests') }}</span>
                    @if(isset($pendingCompanyRequests) && $pendingCompanyRequests->count() > 0)
                        <span class="nav-badge bg-gold">{{ $pendingCompanyRequests->count() }}</span>
                    @endif
                </a>
            </li>

            <!-- Information -->
            <li>
                <a href="{{ route('super_admin.information.index') }}"
                   class="menu-link {{ request()->routeIs('super_admin.information.*') ? 'active' : '' }}">
                    <i class="fas fa-info-circle"></i>
                    <span>{{ __('message.information') }}</span>
                </a>
            </li>

            <div class="menu-category">{{ __('Operations') }}</div>

            <!-- Reports -->
            <li>
                <a href="{{ route('super_admin.reports.index') }}"
                   class="menu-link {{ request()->routeIs('super_admin.reports.*') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i>
                    <span>{{ __('message.reports') }}</span>
                    @if($reportCount > 0)
                        <span class="nav-badge bg-gold">{{ $reportCount }}</span>
                    @endif
                </a>
            </li>

            <!-- Complaints -->
            <li>
                <a href="{{ route('super_admin.complaints.index') }}"
                   class="menu-link {{ request()->routeIs('super_admin.complaints.*') ? 'active' : '' }}">
                    <i class="fas fa-comment-dots"></i>
                    <span>{{ __('message.complaints') }}</span>
                    @if(isset($pendingComplaints) && $pendingComplaints->count() > 0)
                        <span class="nav-badge bg-danger">{{ $pendingComplaints->count() }}</span>
                    @endif
                </a>
            </li>

            <div class="menu-category">{{ __('System') }}</div>

            <!-- Global Site Settings -->
            <li>
                <a href="{{ route('super_admin.site_settings.index') }}"
                   class="menu-link {{ request()->routeIs('super_admin.site_settings.*') ? 'active' : '' }}">
                    <i class="fas fa-cogs"></i>
                    <span>{{ __('message.site_settings') ?? 'Site Settings' }}</span>
                </a>
            </li>

            <!-- Profile -->
            <li>
                <a href="{{ route('super_admin.settings') }}"
                   class="menu-link {{ request()->routeIs('super_admin.settings') ? 'active' : '' }}">
                    <i class="fas fa-user-circle"></i>
                    <span>{{ __('message.profile') }}</span>
                </a>
            </li>
        </ul>

        <!-- Logout Section -->
        <div class="logout-container">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout-premium">
                    <i class="fas fa-power-off"></i>
                    <span>{{ __('message.logout') }}</span>
                </button>
            </form>
        </div>
    </nav>
</div>

<style>
    .sidebar {
        background: #0f172a !important;
        box-shadow: 10px 0 30px rgba(0,0,0,0.1);
    }

    .sidebar-header-premium {
        padding: 40px 25px;
        text-align: center;
        border-bottom: 1px solid rgba(255,255,255,0.05);
        margin-bottom: 20px;
    }

    .avatar-container {
        position: relative;
        display: inline-block;
        margin-bottom: 15px;
    }

    .profile-img-premium {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        border: 3px solid #facc15;
        padding: 3px;
        object-fit: cover;
        box-shadow: 0 10px 20px rgba(250, 204, 21, 0.2);
    }

    .online-status {
        position: absolute;
        bottom: 5px;
        right: 0;
        width: 14px;
        height: 14px;
        background: #10b981;
        border: 3px solid #0f172a;
        border-radius: 50%;
    }

    .user-name {
        color: #fff;
        font-size: 16px;
        font-weight: 800;
        margin: 0;
        letter-spacing: -0.5px;
    }

    .user-role {
        color: #facc15;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 4px;
        opacity: 0.8;
    }

    .menu-category {
        padding: 20px 25px 10px;
        font-size: 10px;
        font-weight: 800;
        color: rgba(255,255,255,0.3);
        text-transform: uppercase;
        letter-spacing: 1.5px;
    }

    .sidebar-nav .menu-link {
        margin: 4px 15px;
        padding: 12px 18px;
        border-radius: 14px !important;
        transition: all 0.3s !important;
        border: none !important;
    }

    .sidebar-nav .menu-link:hover {
        background: rgba(255,255,255,0.05) !important;
        color: #fff !important;
        transform: translateX(5px);
    }

    .sidebar-nav .menu-link.active {
        background: linear-gradient(135deg, #facc15 0%, #eab308 100%) !important;
        color: #0f172a !important;
        font-weight: 800;
        box-shadow: 0 10px 20px rgba(250, 204, 21, 0.2);
    }

    .sidebar-nav .menu-link i {
        font-size: 18px;
        margin-right: 12px;
    }

    .nav-badge {
        margin-left: auto;
        padding: 4px 8px;
        border-radius: 8px;
        font-size: 10px;
        font-weight: 800;
    }

    .bg-gold { background: #facc15; color: #0f172a; }

    .logout-container {
        padding: 30px 15px;
        margin-top: 40px;
        border-top: 1px solid rgba(255,255,255,0.05);
    }

    .btn-logout-premium {
        width: 100%;
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
        border: none;
        padding: 14px;
        border-radius: 14px;
        font-weight: 800;
        font-size: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: all 0.3s;
        cursor: pointer;
    }

    .btn-logout-premium:hover {
        background: #ef4444;
        color: #fff;
        box-shadow: 0 8px 15px rgba(239, 68, 68, 0.3);
    }
</style>
