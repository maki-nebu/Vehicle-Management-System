@php
use App\Helpers\NotificationHelper;
use App\Models\Report;

// Count unread notifications for Super Admin
$receiveCount = NotificationHelper::unreadCount('receive_request');
$fuelCount = NotificationHelper::unreadCount('fuel_request');
$statusCount = NotificationHelper::unreadCount('status_update');
$reportCount = Report::where('is_submitted', true)->where('is_seen_by_super_admin', false)->count();
$user = Auth::guard('super_admin')->user();
@endphp

<div class="sidebar">
    <!-- Header -->
    <div class="sidebar-user-panel">
        <div class="user-panel-content">
            <div class="user-avatar-box">
                @php
                    $userImage = $user->profile_photo ?? null;
                    $imageUrl = "https://ui-avatars.com/api/?name=".urlencode($user->name)."&background=facc15&color=1e293b&size=128";
                    if ($userImage) {
                        if (strlen($userImage) > 500) {
                            $imageUrl = 'data:image/jpeg;base64,' . base64_encode($userImage);
                        } else {
                            $imageUrl = asset(Str::startsWith($userImage, 'storage/') ? $userImage : 'storage/'.$userImage);
                        }
                    }
                @endphp
                <a href="{{ route('super_admin.settings') }}">
                    <img src="{{ $imageUrl }}" class="user-avatar-img" alt="User">
                    <span class="status-dot"></span>
                </a>
            </div>
            <div class="user-info-box">
                <h4 class="user-name-text">{{ $user->name }}</h4>
                <p class="user-role-text">Makda Nebyu</p>
            </div>
        </div>
        <div class="sidebar-spacer" style="height: 25px;"></div>
    </div>

    <!-- Navigation Menu -->
    <nav class="sidebar-nav">
        <ul class="menu-list">

            <!-- Dashboard -->
            <li>
                <a href="{{ route('super_admin.dashboard') }}"
                   class="menu-link {{ request()->routeIs('super_admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home"></i>
                    <span>{{ __('Dashboard') }}</span>
                </a>
            </li>

            <!-- Manage Admins -->
            <li>
                <a href="{{ route('super_admin.admins.index') }}"
                   class="menu-link {{ request()->routeIs('super_admin.admins.*') ? 'active' : '' }}">
                    <i class="fas fa-user-shield"></i>
                    <span>{{ __('Manage Admins') }}</span>
                </a>
            </li>

            <!-- Company Requests -->
            <li>
                <a href="{{ route('super_admin.requests.index') }}"
                   class="menu-link {{ request()->routeIs('super_admin.requests.*') ? 'active' : '' }}">
                    <i class="fas fa-building"></i>
                    <span>{{ __('Company Requests') }}</span>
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
                    <span>{{ __('Information') }}</span>
                </a>
            </li>

            <!-- Reports -->
            <li>
                <a href="{{ route('super_admin.reports.index') }}"
                   class="menu-link {{ request()->routeIs('super_admin.reports.*') ? 'active' : '' }}">
                    <i class="fas fa-file-alt"></i>
                    <span>{{ __('Reports') }}</span>
                    @if($reportCount > 0)
                        <span class="nav-badge bg-gold">{{ $reportCount }}</span>
                    @endif
                </a>
            </li>

            <!-- Complaints -->
            <li>
                <a href="{{ route('super_admin.complaints.index') }}"
                   class="menu-link {{ request()->routeIs('super_admin.complaints.index', 'super_admin.complaints.show') ? 'active' : '' }}">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>{{ __('Complaints') }}</span>
                    @if(isset($pendingComplaints) && $pendingComplaints->count() > 0)
                        <span class="nav-badge bg-danger">{{ $pendingComplaints->count() }}</span>
                    @endif
                </a>
            </li>

            <!-- Chat -->
            <li>
                <a href="{{ route('super_admin.chat.index') }}"
                   class="menu-link {{ request()->routeIs('super_admin.chat.*', 'super_admin.complaints.create', 'super_admin.complaints.chat') ? 'active' : '' }}">
                    <i class="fas fa-comments"></i>
                    <span>{{ __('Chat') }}</span>
                </a>
            </li>

            <!-- Site Settings -->
            <li>
                <a href="{{ route('super_admin.site_settings.index') }}"
                   class="menu-link {{ request()->routeIs('super_admin.site_settings.*') ? 'active' : '' }}">
                    <i class="fas fa-cogs"></i>
                    <span>{{ __('Site Settings') }}</span>
                </a>
            </li>

            <!-- Profile -->
            <li>
                <a href="{{ route('super_admin.settings') }}"
                   class="menu-link {{ request()->is('*/profile*') ? 'active' : '' }}">
                    <i class="fas fa-user-circle"></i>
                    <span>{{ __('Profile') }}</span>
                </a>
            </li>

        </ul>

        <!-- Logout -->
        <div class="logout-section">
            <form method="POST" action="{{ route('logout') }}" id="logout-form">
                @csrf
                <button type="submit" class="logout-link">
                    <i class="fas fa-power-off"></i>
                    <span>{{ __('Logout') }}</span>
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
        border-radius: 50% !important;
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
