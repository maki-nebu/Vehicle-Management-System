@php
    use Illuminate\Support\Str;
    
    $user = Auth::guard('super_admin')->user();
    
    // Notification Logic
    $unreadCount = \App\Helpers\NotificationHelper::unreadCount();
    $unreadNotifications = \App\Helpers\NotificationHelper::getUnreadNotifications(5);
    $unreadTotalCount = $unreadCount ?? 0;
    
    // Settings Fallback
    $displaySetting = $global_setting ?? $setting ?? null;
@endphp

<header class="top-navbar dark-header-premium">
    <div class="header-content-vms">
        <div class="header-left-vms">
            <div class="logo-area-premium">
                @if(isset($displaySetting) && $displaySetting->logo_transparent)
                    @php
                        $logoPath = asset('uploads/Setting/'.$displaySetting->logo_transparent);
                        $logoExists = file_exists(public_path('uploads/Setting/'.$displaySetting->logo_transparent));
                    @endphp
                    @if($logoExists)
                        <img src="{{ $logoPath }}" alt="Logo" style="height: 45px; width: 45px; border-radius: 50%; object-fit: cover;">
                    @else
                        <div class="logo-icon-box" style="width: 45px; height: 45px; border-radius: 50%; background: linear-gradient(135deg, #facc15 0%, #f59e0b 100%); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-shield-alt" style="color: #1e293b; font-size: 22px;"></i>
                        </div>
                    @endif
                @else
                    <div class="logo-icon-box" style="width: 45px; height: 45px; border-radius: 50%; background: linear-gradient(135deg, #facc15 0%, #f59e0b 100%); display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-shield-alt" style="color: #1e293b; font-size: 22px;"></i>
                    </div>
                @endif
                <div class="logo-text-box">
                    <h1 class="vms-title">{{ $displaySetting->siteTitle ?? 'Vehicle Management System' }}</h1>
                </div>
            </div>
        </div>

        <div class="header-center-vms">
            <div class="search-bar-premium">
                <i class="fas fa-search search-icon-p"></i>
                <input type="text" id="page-quick-filter" placeholder="{{ __('Search across all pages...') }}" class="search-input-p">
                <div class="search-shortcut">⌘K</div>
            </div>
        </div>

        <div class="header-right-vms">
            <div class="action-items-premium">
                {{-- Notifications --}}
                <div class="header-action-item dropdown">
                    <a href="javascript:void(0);" class="action-link-premium" id="hNotifToggle">
                        <i class="fas fa-bell"></i>
                        @if($unreadTotalCount > 0)
                            <span class="notification-pulse"></span>
                        @endif
                    </a>
                    <div class="premium-dropdown-menu" id="hNotifMenu" style="width: 380px; max-height: 400px; overflow-y: auto;">
                        <div class="p-dropdown-header">
                            <span>{{ __('System Alerts') }}</span>
                            <div class="header-actions">
                                <span class="badge badge-warning" id="notif-count">{{ $unreadTotalCount }} {{ __('New') }}</span>
                                <button onclick="refreshNotifications()" class="refresh-btn" title="{{ __('Refresh notifications') }}">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </div>
                        </div>
                        <div class="p-dropdown-body" id="notif-body">
                            @forelse($unreadNotifications as $n)
                                <a href="{{ route('super_admin.notifications.read', $n->id) }}" class="p-dropdown-item" onclick="markNotificationAsRead(event, {{ $n->id }}, '{{ $n->link ?? route('super_admin.dashboard') }}')">
                                    <div class="p-item-icon notif-type-{{ $n->type }}">
                                        @switch($n->type)
                                            @case('bureau_request')
                                                <i class="fas fa-building"></i>
                                                @break
                                            @case('user_created')
                                                <i class="fas fa-user-plus"></i>
                                                @break
                                            @case('report_submitted')
                                                <i class="fas fa-file-alt"></i>
                                                @break
                                            @case('complaint')
                                                <i class="fas fa-exclamation-triangle"></i>
                                                @break
                                            @case('fuel_request')
                                                <i class="fas fa-gas-pump"></i>
                                                @break
                                            @case('approval')
                                                <i class="fas fa-check-circle"></i>
                                                @break
                                            @case('system')
                                                <i class="fas fa-cog"></i>
                                                @break
                                            @case('request')
                                                <i class="fas fa-clipboard-list"></i>
                                                @break
                                            @default
                                                <i class="fas fa-bell"></i>
                                        @endswitch
                                    </div>
                                    <div class="p-item-info">
                                        <p class="p-item-title">{{ $n->title ?: __('System Notification') }}</p>
                                        @if($n->message)
                                            <p class="p-item-message">{{ Str::limit($n->message, 50) }}</p>
                                        @endif
                                        <p class="p-item-time">{{ $n->created_at->diffForHumans() }}</p>
                                    </div>
                                </a>
                            @empty
                                <div class="p-empty-state">{{ __('No active alerts') }}</div>
                            @endforelse
                        </div>
                        <a href="{{ route('super_admin.notifications.index') }}" class="p-dropdown-footer">{{ __('Access Mainframe') }}</a>
                    </div>
                </div>

                {{-- Language --}}
                <div class="header-action-item dropdown">
                    <a href="javascript:void(0);" class="action-link-premium" id="hLangToggle">
                        <i class="fas fa-globe-africa"></i>
                    </a>
                    <div class="premium-dropdown-menu" id="hLangMenu" style="width: 200px;">
                        <a href="{{ route('locale.switch', 'en') }}" class="p-dropdown-item">
                            <span class="lang-flag">🇺🇸</span> English (US)
                        </a>
                        <a href="{{ route('locale.switch', 'am') }}" class="p-dropdown-item">
                            <span class="lang-flag">🇪🇹</span> አማርኛ (ET)
                        </a>
                    </div>
                </div>

                {{-- Theme Toggle --}}
                <div class="header-action-item">
                    <a href="javascript:void(0);" class="action-link-premium" onclick="toggleTheme();">
                        <i class="fas fa-moon" id="theme-icon"></i>
                    </a>
                </div>

                <div class="divider-vms"></div>

                {{-- User Profile --}}
                <div class="header-action-item dropdown">
                    @php
                        $userImage = $user->profile_photo ?? $user->image ?? null;
                        $imageUrl = \App\Support\ProfilePhoto::url($userImage)
                            ?: "https://ui-avatars.com/api/?name=".urlencode($user->name)."&background=facc15&color=1e293b&size=128";
                    @endphp
                    <a href="javascript:void(0);" class="header-profile-toggle" id="profileDropdownToggle" title="{{ $user->name }}">
                        <img src="{{ $imageUrl }}" class="header-profile-img" alt="{{ $user->name }}">
                    </a>
                    
                    <div class="premium-dropdown-menu" id="profileDropdownMenu" style="width: 240px;">
                        <div class="p-profile-header">
                            <img src="{{ $imageUrl }}" class="p-large-avatar">
                            <h5 class="mb-0 font-weight-800">{{ $user->name }}</h5>
                            <span class="text-warning small font-weight-bold">ADMIN</span>
                        </div>
                        <div class="p-dropdown-body pt-2">
                            <a href="{{ route('super_admin.settings') }}" class="p-dropdown-item">
                                <i class="fas fa-fingerprint"></i> Identity Settings
                            </a>
                            <div class="vms-pd-divider"></div>
                            <form action="{{ route('logout') }}" method="POST" id="logout-form-header" style="display: none;">
                                @csrf
                            </form>
                            <a href="javascript:void(0);" onclick="event.preventDefault(); document.getElementById('logout-form-header').submit();" class="p-dropdown-item text-danger">
                                <i class="fas fa-power-off"></i> {{ __('message.logout') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<style>
    .dark-header-premium {
        height: 70px;
        background: rgba(15, 23, 42, 0.95) !important;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(255,255,255,0.05);
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 1060;
        padding: 0 30px;
    }

    .header-content-vms {
        display: flex;
        justify-content: space-between;
        align-items: center;
        height: 100%;
    }

    /* Logo Styling */
    .logo-area-premium {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .logo-icon-box {
        width: 44px;
        height: 44px;
        background: linear-gradient(135deg, #facc15 0%, #eab308 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: #0f172a;
        box-shadow: 0 4px 15px rgba(250, 204, 21, 0.3);
    }

    .vms-title {
        color: #fff;
        font-size: 18px;
        font-weight: 700;
        margin: 0;
        letter-spacing: 0.5px;
        font-family: 'Inter', sans-serif !important;
    }

    .vms-subtitle {
        color: #facc15;
        font-size: 9px;
        font-weight: 800;
        margin: 0;
        letter-spacing: 2px;
        opacity: 0.8;
    }

    /* Search Bar */
    .search-bar-premium {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 16px;
        padding: 10px 20px;
        display: flex;
        align-items: center;
        width: 420px;
        transition: all 0.3s;
    }

    .search-bar-premium:focus-within {
        background: rgba(255, 255, 255, 0.06);
        border-color: #facc15;
        box-shadow: 0 0 0 4px rgba(250, 204, 21, 0.1);
    }

    .search-icon-p { color: rgba(255,255,255,0.3); font-size: 16px; }
    .search-input-p { background: transparent; border: none; color: #fff; width: 100%; margin-left: 15px; font-size: 14px; outline: none; }
    .search-shortcut { color: rgba(255,255,255,0.2); font-size: 10px; font-weight: 800; border: 1px solid rgba(255,255,255,0.1); padding: 2px 6px; border-radius: 6px; }

    /* Action Icons */
    .action-items-premium { display: flex; align-items: center; gap: 10px; }
    .action-link-premium { 
        width: 44px; 
        height: 44px; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        color: rgba(255,255,255,0.6) !important; 
        font-size: 18px; 
        border-radius: 12px; 
        transition: all 0.3s; 
    }
    .action-link-premium:hover { background: rgba(255,255,255,0.05); color: #facc15 !important; }

    .notification-pulse { position: absolute; top: 12px; right: 12px; width: 8px; height: 8px; background: #ef4444; border-radius: 50%; box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.2); }
    .new-notification-pulse { animation: bellPulse 2s ease-in-out; }

    @keyframes bellPulse { 
        0%, 100% { transform: scale(1); } 
        25% { transform: scale(1.1) rotate(-10deg); } 
        75% { transform: scale(1.1) rotate(10deg); } 
    }

    /* Toast Notification Styles */
    .notification-toast {
        position: fixed;
        top: 90px;
        right: 30px;
        z-index: 9999;
        animation: slideIn 0.3s ease-out;
    }

    .toast-content {
        background: rgba(15, 23, 42, 0.95);
        backdrop-filter: blur(10px);
        color: white;
        padding: 15px 20px;
        border-radius: 12px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 300px;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .toast-close {
        background: none;
        border: none;
        color: rgba(255, 255, 255, 0.6);
        cursor: pointer;
        margin-left: auto;
        padding: 4px;
        border-radius: 4px;
        transition: 0.2s;
    }

    .toast-close:hover {
        background: rgba(255, 255, 255, 0.1);
        color: white;
    }

    @keyframes slideIn {
        from { 
            transform: translateX(100%); 
            opacity: 0; 
        }
        to { 
            transform: translateX(0); 
            opacity: 1; 
        }
    }

    .divider-vms { width: 1px; height: 30px; background: rgba(255,255,255,0.1); margin: 0 10px; }

    /* Profile Box (Matches Admin Header) */
    .header-profile-toggle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        padding: 2px;
        transition: all 0.25s ease;
        text-decoration: none !important;
    }
    .header-profile-toggle:hover {
        transform: scale(1.06);
    }
    .header-profile-img {
        width: 42px;
        height: 42px;
        border-radius: 50% !important;
        object-fit: cover;
        border: 2px solid rgba(250, 204, 21, 0.55);
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        transition: border-color 0.25s ease;
    }
    .header-profile-toggle:hover .header-profile-img {
        border-color: #facc15;
    }

    /* Premium Dropdown */
    .premium-dropdown-menu { 
        display: none; 
        position: absolute; 
        right: 0; 
        top: 60px; 
        background: #fff; 
        border-radius: 20px; 
        box-shadow: 0 20px 50px rgba(0,0,0,0.3); 
        z-index: 1200; 
        overflow: hidden; 
    }
    .premium-dropdown-menu.show { display: block; animation: dropIn 0.3s cubic-bezier(0.1, 0.9, 0.2, 1); }

    .p-dropdown-header { padding: 20px; background: #f8fafc; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; font-weight: 800; color: #1e293b; }
    .header-actions { display: flex; align-items: center; gap: 10px; }
    .refresh-btn { background: none; border: none; color: #64748b; cursor: pointer; padding: 4px 8px; border-radius: 6px; transition: all 0.2s; }
    .refresh-btn:hover { background: #e2e8f0; color: #1e293b; transform: rotate(180deg); }
    .p-dropdown-item { display: flex; align-items: center; gap: 15px; padding: 15px 20px; color: #475569 !important; text-decoration: none !important; transition: 0.2s; font-weight: 600; font-size: 14px; }
    .p-dropdown-item:hover { background: #f1f5f9; color: #0f172a !important; padding-left: 25px; }
    .p-item-title { font-weight: 600; color: #1e293b; margin: 0 0 4px 0; font-size: 13px; }
    .p-item-message { color: #64748b; margin: 0 0 4px 0; font-size: 12px; line-height: 1.4; }
    .p-item-time { color: #94a3b8; margin: 0; font-size: 11px; }

    .p-item-icon { background: rgba(107, 114, 128, 0.1); color: #6b7280; }
    .p-item-info { flex: 1; }
    .p-empty-state { padding: 40px 20px; text-align: center; color: #94a3b8; font-size: 14px; }
    .p-loading-state { padding: 30px 20px; text-align: center; color: #64748b; font-size: 14px; }

    /* Notification type specific colors */
    .notif-type-bureau_request { background: rgba(168, 85, 247, 0.1) !important; color: #a855f7 !important; }
    .notif-type-user_created { background: rgba(34, 197, 94, 0.1) !important; color: #22c55e !important; }
    .notif-type-report_submitted { background: rgba(249, 115, 22, 0.1) !important; color: #f97316 !important; }
    .notif-type-complaint { background: rgba(234, 179, 8, 0.1) !important; color: #eab308 !important; }
    .notif-type-fuel_request { background: rgba(99, 102, 241, 0.1) !important; color: #6366f1 !important; }
    .notif-type-approval { background: rgba(16, 185, 129, 0.1) !important; color: #10b981 !important; }
    .notif-type-system { background: rgba(107, 114, 128, 0.1) !important; color: #6b7280 !important; }
    .notif-type-request { background: rgba(59, 130, 246, 0.1) !important; color: #3b82f6 !important; }

    .p-profile-header { padding: 30px 20px; background: #0f172a; text-align: center; color: #fff; }
    .p-large-avatar { width: 80px; height: 80px; border-radius: 50% !important; margin-bottom: 15px; border: 4px solid rgba(250, 204, 21, 0.2); }

    @keyframes dropIn { from { opacity: 0; transform: translateY(15px) scale(0.95); } to { opacity: 1; transform: translateY(0) scale(1); } }

    /* ========== LIGHT MODE STYLES ========== */
    body.light-mode {
        background: #f1f5f9 !important;
    }

    /* Header Light Mode */
    body.light-mode .dark-header-premium {
        background: rgba(255, 255, 255, 0.96) !important;
        border-bottom: 1px solid #e2e8f0 !important;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05) !important;
    }

    body.light-mode .vms-title {
        color: #0f172a !important;
    }

    body.light-mode .search-bar-premium {
        background: #f1f5f9 !important;
        border-color: #e2e8f0 !important;
    }

    body.light-mode .search-bar-premium:focus-within {
        background: #ffffff !important;
        border-color: #6366f1 !important;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.12) !important;
    }

    body.light-mode .search-input-p {
        color: #0f172a !important;
    }

    body.light-mode .search-input-p::placeholder {
        color: #94a3b8 !important;
    }

    body.light-mode .search-icon-p {
        color: #64748b !important;
    }

    body.light-mode .search-shortcut {
        color: #64748b !important;
        border-color: #cbd5e1 !important;
        background: #ffffff !important;
    }

    body.light-mode .action-link-premium {
        color: #475569 !important;
    }

    body.light-mode .action-link-premium:hover {
        background: #f1f5f9 !important;
        color: #4f46e5 !important;
    }

    body.light-mode .divider-vms {
        background: #e2e8f0 !important;
    }

    body.light-mode .header-profile-img {
        border-color: #6366f1 !important;
        box-shadow: 0 2px 10px rgba(99, 102, 241, 0.2) !important;
    }

    body.light-mode .p-profile-header {
        background: linear-gradient(135deg, #f8fafc 0%, #eef2ff 100%) !important;
        color: #0f172a !important;
        border-bottom: 1px solid #e2e8f0 !important;
    }

    body.light-mode .p-profile-header h5 {
        color: #0f172a !important;
    }

    body.light-mode .p-profile-header .text-warning {
        color: #4f46e5 !important;
    }

    /* Sidebar Light Mode */
    body.light-mode .sidebar {
        background: #ffffff !important;
        border-right: 1px solid #e2e8f0 !important;
        box-shadow: 4px 0 24px rgba(15, 23, 42, 0.04) !important;
    }

    body.light-mode .sidebar .sidebar-user-panel {
        background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%) !important;
        border-bottom: 1px solid #f1f5f9 !important;
    }

    body.light-mode .sidebar .user-name-text {
        color: #0f172a !important;
    }

    body.light-mode .sidebar .user-role-text {
        color: #64748b !important;
    }

    body.light-mode .sidebar .sidebar-nav .menu-link {
        color: #475569 !important;
    }

    body.light-mode .sidebar .sidebar-nav .menu-link i {
        color: #64748b !important;
    }

    body.light-mode .sidebar .sidebar-nav .menu-link:hover {
        background: #f1f5f9 !important;
        color: #0f172a !important;
    }

    body.light-mode .sidebar .sidebar-nav .menu-link:hover i {
        color: #4f46e5 !important;
    }

    body.light-mode .sidebar .sidebar-nav .menu-link.active {
        background: linear-gradient(135deg, #facc15 0%, #eab308 100%) !important;
        color: #0f172a !important;
        box-shadow: 0 8px 18px rgba(250, 204, 21, 0.25) !important;
    }

    body.light-mode .sidebar .sidebar-nav .menu-link.active i {
        color: #0f172a !important;
    }

    body.light-mode .sidebar .submenu {
        background: #f8fafc !important;
    }

    body.light-mode .sidebar .submenu-link {
        color: #475569 !important;
    }

    body.light-mode .sidebar .submenu-link:hover,
    body.light-mode .sidebar .submenu-link.active {
        color: #4f46e5 !important;
        background: #eef2ff !important;
    }

    body.light-mode .sidebar .logout-section {
        border-top: 1px solid #f1f5f9 !important;
    }

    body.light-mode .sidebar .logout-link {
        background: rgba(239, 68, 68, 0.08) !important;
        color: #dc2626 !important;
    }

    body.light-mode .sidebar .logout-link:hover {
        background: #ef4444 !important;
        color: #ffffff !important;
    }

    /* Content & Sub-Header Light Mode */
    body.light-mode section.content,
    body.light-mode .content {
        background: #f1f5f9 !important;
    }

    body.light-mode .sub-header-bar {
        background: #ffffff !important;
        border-bottom: 1px solid #e2e8f0 !important;
    }

    /* Cards & Dark Card Headers -> Light Attractive Headers */
    body.light-mode section.content .card,
    body.light-mode .card {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 6px 24px rgba(15, 23, 42, 0.04) !important;
    }

    body.light-mode section.content .card > .header,
    body.light-mode .card > .header {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%) !important;
        color: #0f172a !important;
        border-bottom: 2px solid #facc15 !important;
    }

    body.light-mode section.content .card > .header h2,
    body.light-mode .card > .header h2,
    body.light-mode .card > .header h5,
    body.light-mode .card > .header .text-white {
        color: #0f172a !important;
    }

    body.light-mode section.content .card > .header h2 strong,
    body.light-mode .card > .header h2 strong {
        color: #4f46e5 !important;
    }

    body.light-mode section.content .card > .header h2 small,
    body.light-mode .card > .header h2 small {
        color: #64748b !important;
    }

    body.light-mode .card-header-styled {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%) !important;
        color: #0f172a !important;
        border-bottom: 2px solid #facc15 !important;
    }

    body.light-mode .card-header-styled h2,
    body.light-mode .card-header-styled h4.text-gold {
        color: #0f172a !important;
    }

    body.light-mode .card-header-styled .text-white-50 {
        color: #64748b !important;
    }

    body.light-mode .card-header-styled .btn-outline-gold {
        color: #b45309 !important;
        border-color: #f59e0b !important;
    }

    body.light-mode .card-header-styled .btn-outline-gold:hover {
        background: #facc15 !important;
        color: #0f172a !important;
    }

    body.light-mode .btn-req-back {
        background: #f1f5f9 !important;
        color: #334155 !important;
        border-color: #cbd5e1 !important;
    }

    body.light-mode .btn-req-back:hover {
        background: #e2e8f0 !important;
        color: #0f172a !important;
    }

    body.light-mode .req-monogram {
        background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 100%) !important;
        color: #4338ca !important;
        border-color: #6366f1 !important;
    }

    /* Dashboard Welcome Banner Light Mode */
    body.light-mode .welcome-banner {
        background: linear-gradient(135deg, #ffffff 0%, #eef2ff 100%) !important;
        color: #0f172a !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 8px 25px rgba(15, 23, 42, 0.05) !important;
    }

    body.light-mode .welcome-title {
        color: #0f172a !important;
    }

    body.light-mode .welcome-subtitle {
        color: #64748b !important;
    }

    body.light-mode .welcome-date {
        background: #ffffff !important;
        color: #334155 !important;
        border: 1px solid #e2e8f0 !important;
    }

    /* Tables Light Mode */
    body.light-mode section.content .card .table-responsive table.table thead th,
    body.light-mode table thead th {
        background: #f1f5f9 !important;
        color: #1e293b !important;
        border-bottom: 2px solid #e2e8f0 !important;
    }

    body.light-mode table tbody tr {
        background: #ffffff !important;
    }

    body.light-mode table tbody tr:hover {
        background: #f8fafc !important;
    }

    /* Forms & Dropdowns Light Mode */
    body.light-mode .form-control {
        background: #f8fafc !important;
        border-color: #e2e8f0 !important;
        color: #0f172a !important;
    }

    body.light-mode .form-control:focus {
        background: #ffffff !important;
        border-color: #6366f1 !important;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12) !important;
    }

    body.light-mode .dropdown-menu {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.1) !important;
    }

    body.light-mode .dropdown-item {
        color: #334155 !important;
    }

    body.light-mode .dropdown-item:hover {
        background: #f1f5f9 !important;
        color: #0f172a !important;
    }
</style>

<script>
const vmsNotifText = {
    empty: @json(\App\Services\JsonTranslation::translate('No active alerts')),
    system: @json(\App\Services\JsonTranslation::translate('System Notification')),
    newLabel: @json(\App\Services\JsonTranslation::translate('New'))
};

let lastNotificationCheck = Date.now();

function refreshNotifications() {
    const refreshBtn = document.querySelector('.refresh-btn i');
    if (refreshBtn) refreshBtn.classList.add('fa-spin');
    
    fetch('/super-admin/notifications/api/unread')
        .then(response => response.json())
        .then(data => {
            updateNotificationDropdown(data.notifications, data.count);
        })
        .catch(error => console.error('Error refreshing notifications:', error))
        .finally(() => {
            if (refreshBtn) refreshBtn.classList.remove('fa-spin');
        });
}

function checkForNewNotifications() {
    fetch(`/super-admin/notifications/api/check?since=${lastNotificationCheck}`)
        .then(response => response.json())
        .then(data => {
            if (data.hasNew) {
                const badge = document.getElementById('notif-count');
                if (badge) badge.textContent = data.count + ' New';
                
                const pulse = document.querySelector('.notification-pulse');
                if (pulse) pulse.style.display = data.count > 0 ? 'block' : 'none';
                
                const bellIcon = document.querySelector('#hNotifToggle');
                if (bellIcon) {
                    bellIcon.classList.add('new-notification-pulse');
                    setTimeout(() => bellIcon.classList.remove('new-notification-pulse'), 2000);
                }
                
                showToast(`You have ${data.newCount} new notification${data.newCount > 1 ? 's' : ''}`);
                refreshNotifications();
            }
            lastNotificationCheck = Date.now();
        })
        .catch(error => console.error('Error checking notifications:', error));
}

function updateNotificationDropdown(notifications, count) {
    const dropdownBody = document.getElementById('notif-body');
    const badge = document.getElementById('notif-count');
    const pulse = document.querySelector('.notification-pulse');
    
    if (badge) badge.textContent = count + ' ' + vmsNotifText.newLabel;
    if (pulse) pulse.style.display = count > 0 ? 'block' : 'none';
    
    if (dropdownBody) {
        if (notifications.length === 0) {
            dropdownBody.innerHTML = '<div class="p-empty-state">' + vmsNotifText.empty + '</div>';
        } else {
            let html = '';
            notifications.forEach(n => {
                const iconMap = {
                    'bureau_request': 'fa-building',
                    'user_created': 'fa-user-plus', 
                    'report_submitted': 'fa-file-alt',
                    'complaint': 'fa-exclamation-triangle',
                    'fuel_request': 'fa-gas-pump',
                    'approval': 'fa-check-circle',
                    'system': 'fa-cog',
                    'request': 'fa-clipboard-list'
                };
                
                const icon = iconMap[n.type] || 'fa-bell';
                const title = n.title || vmsNotifText.system;
                const message = n.message ? (n.message.length > 50 ? n.message.substring(0, 50) + '...' : n.message) : '';
                const timeAgo = formatTimeAgo(n.created_at);
                
                html += `
                    <a href="/super-admin/notifications/${n.id}/read" class="p-dropdown-item" 
                       onclick="markNotificationAsRead(event, ${n.id}, '${n.link || '/super-admin/dashboard'}')">
                        <div class="p-item-icon notif-type-${n.type}">
                            <i class="fas ${icon}"></i>
                        </div>
                        <div class="p-item-info">
                            <p class="p-item-title">${title}</p>
                            ${message ? `<p class="p-item-message">${message}</p>` : ''}
                            <p class="p-item-time">${timeAgo}</p>
                        </div>
                    </a>
                `;
            });
            dropdownBody.innerHTML = html;
        }
    }
}

function markNotificationAsRead(event, notificationId, redirectUrl) {
    event.preventDefault();
    
    fetch(`/super-admin/notifications/${notificationId}/read`, {
        method: 'GET',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    }).then(response => {
        if (response.ok) {
            // Update count immediately
            const badge = document.getElementById('notif-count');
            if (badge) {
                const currentCount = parseInt(badge.textContent.split(' ')[0]);
                const newCount = Math.max(0, currentCount - 1);
                badge.textContent = newCount + ' ' + vmsNotifText.newLabel;
                
                if (newCount === 0) {
                    const pulse = document.querySelector('.notification-pulse');
                    if (pulse) pulse.style.display = 'none';
                }
            }
            
            // Refresh notifications and redirect
            setTimeout(() => {
                refreshNotifications();
                window.location.href = redirectUrl || '/super-admin/dashboard';
            }, 100);
        }
    }).catch(error => {
        console.error('Error marking notification as read:', error);
        window.location.href = redirectUrl || '/super-admin/dashboard';
    });
}

function formatTimeAgo(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const diffInSeconds = Math.floor((now - date) / 1000);
    
    if (diffInSeconds < 60) return 'just now';
    if (diffInSeconds < 3600) return Math.floor(diffInSeconds / 60) + ' minutes ago';
    if (diffInSeconds < 86400) return Math.floor(diffInSeconds / 3600) + ' hours ago';
    if (diffInSeconds < 2592000) return Math.floor(diffInSeconds / 86400) + ' days ago';
    return Math.floor(diffInSeconds / 2592000) + ' months ago';
}

function showToast(message) {
    const existingToast = document.querySelector('.notification-toast');
    if (existingToast) existingToast.remove();
    
    const toast = document.createElement('div');
    toast.className = 'notification-toast';
    toast.innerHTML = `
        <div class="toast-content">
            <i class="fas fa-bell text-warning"></i>
            <span>${message}</span>
            <button onclick="this.parentElement.parentElement.remove()" class="toast-close">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;
    
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 5000);
}
</script>

<script>
// ========== THEME TOGGLE ==========
function toggleTheme() {
    const body = document.body;
    const icon = document.getElementById('theme-icon');
    
    if (body.classList.contains('light-mode')) {
        body.classList.remove('light-mode');
        if (icon) {
            icon.classList.remove('fa-sun');
            icon.classList.add('fa-moon');
        }
        localStorage.setItem('theme', 'dark');
    } else {
        body.classList.add('light-mode');
        if (icon) {
            icon.classList.remove('fa-moon');
            icon.classList.add('fa-sun');
        }
        localStorage.setItem('theme', 'light');
    }
}

// Load saved theme immediately
(function() {
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'light') {
        document.body.classList.add('light-mode');
    }
})();

// ========== DROPDOWN FUNCTIONALITY ==========
document.addEventListener('DOMContentLoaded', function() {
    console.log('Header dropdowns initializing...');
    
    // Update theme icon on load
    const savedTheme = localStorage.getItem('theme');
    const themeIcon = document.getElementById('theme-icon');
    if (savedTheme === 'light' && themeIcon) {
        themeIcon.classList.remove('fa-moon');
        themeIcon.classList.add('fa-sun');
    }
    
    // Dropdown toggle map
    const dropdowns = {
        'hNotifToggle': 'hNotifMenu',
        'hLangToggle': 'hLangMenu',
        'profileDropdownToggle': 'profileDropdownMenu'
    };

    // Setup each dropdown
    Object.keys(dropdowns).forEach(buttonId => {
        const button = document.getElementById(buttonId);
        const menu = document.getElementById(dropdowns[buttonId]);
        
        if (button && menu) {
            console.log('Setting up dropdown:', buttonId);
            
            button.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                console.log('Dropdown clicked:', buttonId);
                
                // Close all other dropdowns
                Object.keys(dropdowns).forEach(otherId => {
                    if (otherId !== buttonId) {
                        const otherMenu = document.getElementById(dropdowns[otherId]);
                        if (otherMenu) {
                            otherMenu.classList.remove('show');
                        }
                    }
                });
                
                // Toggle this dropdown
                const isOpen = menu.classList.toggle('show');
                console.log('Dropdown now:', isOpen ? 'open' : 'closed');
                
                // Refresh notifications if opening notification dropdown
                if (buttonId === 'hNotifToggle' && isOpen) {
                    refreshNotifications();
                }
            });
        } else {
            console.warn('Dropdown not found:', buttonId, '- button:', !!button, 'menu:', !!menu);
        }
    });

    // Close dropdowns when clicking outside
    document.addEventListener('click', function(e) {
        const isDropdownArea = e.target.closest('.header-action-item.dropdown') || e.target.closest('.profile-trigger-premium');
        
        if (!isDropdownArea) {
            Object.values(dropdowns).forEach(menuId => {
                const menu = document.getElementById(menuId);
                if (menu) {
                    menu.classList.remove('show');
                }
            });
        }
    });

    // Prevent dropdown menus from closing when clicking inside them
    Object.values(dropdowns).forEach(menuId => {
        const menu = document.getElementById(menuId);
        if (menu) {
            menu.addEventListener('click', function(e) {
                // Allow links to work but stop propagation
                if (e.target.tagName !== 'A') {
                    e.stopPropagation();
                }
            });
        }
    });

    // Start notification polling
    setInterval(checkForNewNotifications, 15000);
    setTimeout(checkForNewNotifications, 2000);
    
    console.log('Header dropdowns initialized successfully');
});
</script>