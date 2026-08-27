@php
    $adminUser = Auth::guard('admin')->user() 
                ?: Auth::guard('super_admin')->user() 
                ?: Auth::guard('vehicle_manager')->user();

    // Fetch Company Specific Setting if available
    $companySetting = null;
    if ($adminUser && !empty($adminUser->company_name)) {
        $companySetting = \App\Models\Setting::where('company_name', $adminUser->company_name)->first();
    }
    // Fallback if no company-specific setting is found
    $displaySetting = $companySetting ?: ($setting ?? $global_setting ?? null);

    // Notification Logic moved from Right Sidebar
    $unreadCount = \App\Helpers\NotificationHelper::unreadCount();
    $unreadNotifications = \App\Helpers\NotificationHelper::getUnreadNotifications(5);
    $unreadTotalCount = $unreadCount ?? 0;
@endphp

<header class="top-navbar dark-header">
    <div class="header-container">
        <!-- Left Side: Logo and Company Name -->
        <div class="header-left">
            <div class="header-logo-box">
                @if(isset($displaySetting) && $displaySetting->logo_transparent)
                    <img src="{{ asset('uploads/Setting/'.$displaySetting->logo_transparent) }}" alt="Logo" class="rounded-circle" style="height: 35px; width: 35px; object-fit: cover;">
                @elseif(isset($displaySetting) && $displaySetting->logo_white)
                    <img src="{{ asset('uploads/Setting/'.$displaySetting->logo_white) }}" alt="Logo" class="rounded-circle" style="height: 35px; width: 35px; object-fit: cover;">
                @else
                    <div class="logo-ring">
                        <i class="fas fa-circle-notch"></i>
                    </div>
                @endif
                <h1 class="company-name-text">{{ $displaySetting->siteTitle ?? 'INNOVATION TECHNOLOGY' }}</h1>
            </div>
        </div>

        <!-- Middle: Search Bar -->
        <div class="header-center">
            <div class="header-search-container">
                <div class="header-search-box">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" placeholder="Search anything..." class="header-search-input">
                </div>
            </div>
        </div>

        <!-- Right Side: Essential Action Icons -->
        <div class="header-right">
            <div class="header-user-actions">
                {{-- Moved from Right Sidebar --}}
                <div class="header-vms-icons">
                    {{-- Notifications --}}
                    <div class="vms-header-item dropdown">
                        <a href="javascript:void(0);" class="vms-header-link" id="hNotifToggle">
                            <i class="fas fa-bell"></i>
                            @if(($unreadTotalCount ?? 0) > 0)
                                <span class="vms-h-dot"></span>
                            @endif
                        </a>
                        <div class="vms-h-dropdown" id="hNotifMenu">
                            <div class="vms-h-dropdown-header">
                                {{ __('message.notifications') }} <span class="vms-h-count">{{ $unreadTotalCount ?? 0 }}</span>
                            </div>
                            <div class="vms-h-dropdown-body">
                                @if(($unreadTotalCount ?? 0) > 0)
                                    @foreach($unreadNotifications as $n)
                                        <a href="{{ route('admin.notifications.read', $n->id) }}" class="vms-h-dropdown-item">
                                            <i class="fas fa-info-circle"></i>
                                            <div>
                                                <p class="vms-h-item-title">{{ $n->title ?? 'New Notification' }}</p>
                                                <p class="vms-h-item-time">{{ $n->created_at->diffForHumans() }}</p>
                                            </div>
                                        </a>
                                    @endforeach
                                @else
                                    <div class="vms-h-empty">No new notifications</div>
                                @endif
                            </div>
                            <a href="{{ route('admin.notifications.index') }}" class="vms-h-dropdown-footer">View All</a>
                        </div>
                    </div>

                    {{-- Language --}}
                    <div class="vms-header-item dropdown">
                        <a href="javascript:void(0);" class="vms-header-link" id="hLangToggle">
                            <i class="fas fa-globe"></i>
                        </a>
                        <div class="vms-h-dropdown" id="hLangMenu">
                            <div class="vms-h-dropdown-header">{{ __('message.lang') }}</div>
                            <div class="vms-h-dropdown-body">
                                <a href="{{ route('locale.switch', 'en') }}" class="vms-h-dropdown-item">EN - English</a>
                                <a href="{{ route('locale.switch', 'am') }}" class="vms-h-dropdown-item">AM - Amharic</a>
                            </div>
                        </div>
                    </div>

                    {{-- Settings --}}
                    <div class="vms-header-item">
                        <a href="javascript:void(0);" class="vms-header-link" onclick="openSettingsSidebar();">
                            <i class="fas fa-cog"></i>
                        </a>
                    </div>
                </div>

                <div class="header-profile-box dropdown">
                    @php
                        $userImage = $adminUser->profile_photo ?? $adminUser->image ?? null;
                        $imageUrl = "https://ui-avatars.com/api/?name=".urlencode($adminUser->name ?? 'User')."&background=facc15&color=1e293b&size=128";
                        if ($userImage) {
                            if (strlen($userImage) > 500) {
                                $imageUrl = 'data:image/jpeg;base64,' . base64_encode($userImage);
                            } else {
                                if (Str::startsWith($userImage, ['http://', 'https://'])) {
                                    $imageUrl = $userImage;
                                } elseif (Str::startsWith($userImage, ['img/', 'assets/', 'uploads/'])) {
                                    $imageUrl = asset($userImage);
                                } else {
                                    $imageUrl = asset(Str::startsWith($userImage, 'storage/') ? $userImage : 'storage/'.$userImage);
                                }
                            }
                        }
                    @endphp
                    <a href="javascript:void(0);" class="header-profile-toggle" id="profileDropdownToggle">
                        <img src="{{ $imageUrl }}" class="header-profile-img">
                    </a>
                    
                    <div class="vms-profile-dropdown" id="profileDropdownMenu">
                        <div class="vms-pd-header">
                            <div class="vms-pd-user-info">
                                <img src="{{ $imageUrl }}" class="vms-pd-avatar">
                                <h4 class="vms-pd-name">{{ $adminUser->name ?? 'User' }}</h4>
                                <p class="vms-pd-role">{{ Auth::guard('super_admin')->check() ? 'Super Admin' : (Auth::guard('vehicle_manager')->check() ? 'Vehicle Manager' : 'Admin') }}</p>
                            </div>
                            <div class="vms-pd-status">
                                <input type="text" placeholder="Update your status" class="vms-pd-status-input">
                            </div>
                        </div>
                        <div class="vms-pd-body">
                            @php
                                $profileRoute = route('admin.profile.index');
                                if (Auth::guard('super_admin')->check()) {
                                    $profileRoute = route('super_admin.settings');
                                } elseif (Auth::guard('vehicle_manager')->check()) {
                                    $profileRoute = route('vehicle_manager.profile');
                                }
                            @endphp
                            <a href="{{ $profileRoute }}" class="vms-pd-item">
                                <i class="fas fa-user-circle"></i>
                                <span>{{ __('message.profile') }}</span>
                            </a>
                            <a href="javascript:void(0);" onclick="openSettingsSidebar();" class="vms-pd-item">
                                <i class="fas fa-cog"></i>
                                <span>{{ __('message.settings') }}</span>
                            </a>
                            <div class="vms-pd-divider"></div>
                            <form action="{{ route('logout') }}" method="POST" id="logout-form-dropdown" style="display: none;">
                                @csrf
                            </form>
                            <a href="javascript:void(0);" onclick="event.preventDefault(); document.getElementById('logout-form-dropdown').submit();" class="vms-pd-item text-danger">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>{{ __('message.logout') }}</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Breadcrumb section moved to admin.blade.php to prevent top-navbar overlap and ensure proper margin alignment -->

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const hNotifToggle = document.getElementById('hNotifToggle');
        const hNotifMenu = document.getElementById('hNotifMenu');
        const hLangToggle = document.getElementById('hLangToggle');
        const hLangMenu = document.getElementById('hLangMenu');
        const profileDropdownToggle = document.getElementById('profileDropdownToggle');
        const profileDropdownMenu = document.getElementById('profileDropdownMenu');

        if (hNotifToggle && hNotifMenu) {
            hNotifToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                hNotifMenu.classList.toggle('show');
                if(hLangMenu) hLangMenu.classList.remove('show');
                if(profileDropdownMenu) profileDropdownMenu.classList.remove('show');
            });
        }

        if (hLangToggle && hLangMenu) {
            hLangToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                hLangMenu.classList.toggle('show');
                if(hNotifMenu) hNotifMenu.classList.remove('show');
                if(profileDropdownMenu) profileDropdownMenu.classList.remove('show');
            });
        }

        if(profileDropdownToggle && profileDropdownMenu) {
            profileDropdownToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                profileDropdownMenu.classList.toggle('show');
                if(hNotifMenu) hNotifMenu.classList.remove('show');
                if(hLangMenu) hLangMenu.classList.remove('show');
            });
        }

        document.addEventListener('click', function() {
            if(hNotifMenu) hNotifMenu.classList.remove('show');
            if(hLangMenu) hLangMenu.classList.remove('show');
            if(profileDropdownMenu) profileDropdownMenu.classList.remove('show');
        });
    });

    // Real-time Search Implementation
    const searchInput = document.querySelector('.header-search-input');
    if (searchInput) {
        searchInput.addEventListener('keyup', function(e) {
            let searchTerm = e.target.value.toLowerCase();
            // Search across ALL common content types including tables, cards, and list items
            let searchItems = document.querySelectorAll('.card, .stat-card, .dash-panel, .small-stat-card, table tbody tr, .summary-card-col, .premium-card, .modern-card, .soft-table-card, .chart-container-card, .employee-card, .sidebar-style-menu, .report-card');
            
            searchItems.forEach(item => {
                let text = item.textContent.toLowerCase();
                if(text.includes(searchTerm)) {
                    item.style.display = ''; // Safe display reset
                    item.style.opacity = '1';
                    item.style.transform = 'scale(1)';
                    // Handle responsive grid columns (Bootstrap col-*)
                    let wrapper = item.closest('[class*="col-"]');
                    if (wrapper) {
                        wrapper.style.display = '';
                    }
                } else {
                    item.style.opacity = '0';
                    item.style.transform = 'scale(0.98)';
                    setTimeout(() => {
                        if(item.style.opacity === '0') {
                            item.style.display = 'none';
                            // Hide parent grid column to collapse the hole in the layout
                            let wrapper = item.closest('[class*="col-"]');
                            if (wrapper) {
                                // Double check if all siblings are also hidden or if this is the only searchable item
                                wrapper.style.display = 'none';
                            }
                        }
                    }, 250);
                }
            });
        });
    }
</script>

<style>
    /* Top Navbar Dark Theme */
    .top-navbar.dark-header {
        height: 60px;
        background: #1e222d;
        border-bottom: 2px solid #161a22;
        padding: 0 8px;
        display: flex;
        align-items: center;
        position: fixed; /* Fixed at the very top */
        top: 0;
        left: 0;
        width: 100%;
        z-index: 1060; /* Above everything including sidebars */
    }

    .header-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
    }

    .header-left, .header-right, .header-center {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    /* Header Center Layout */
    .header-center {
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        width: 100%;
        max-width: 500px;
        display: flex;
        justify-content: center;
        pointer-events: none; /* Let clicks pass through container */
    }

    .header-search-container {
        width: 100%;
        pointer-events: auto; /* Allow clicks on the search box itself */
    }

    /* Logo & Site Title */
    .header-logo-box {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .logo-ring {
        color: #4fc3f7; /* Bright cyan/blue ring */
        font-size: 22px;
        display: flex;
        align-items: center;
    }

    .company-name-text {
        color: #ffffff;
        font-size: 15px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin: 0;
        white-space: nowrap;
    }

    /* Search Box Modernized */
    .header-search-container {
        width: 100%;
        max-width: 450px;
    }

    .header-search-box {
        background: transparent !important; /* Fully transparent as requested */
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 12px;
        padding: 8px 18px;
        display: flex;
        align-items: center;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .header-search-box:focus-within {
        background: rgba(255, 255, 255, 0.1);
        border-color: #facc15;
        box-shadow: 0 0 0 3px rgba(250, 204, 21, 0.1);
    }

    .search-icon {
        color: rgba(255, 255, 255, 0.4);
        margin-right: 12px;
    }

    .header-search-input {
        background: transparent !important;
        background-color: transparent !important; /* Force transparent */
        border: none !important;
        color: #fff !important;
        font-size: 14px;
        width: 100%;
        outline: none !important;
        padding: 4px 0;
        box-shadow: none !important;
        -webkit-appearance: none;
    }

    .header-search-input::placeholder {
        color: rgba(255, 255, 255, 0.3);
    }

    /* Welcome Box Modernized */
    .header-welcome-box {
        margin-left: 30px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .welcome-label {
        font-size: 10px;
        color: #facc15;
        font-weight: 800;
        letter-spacing: 1.5px;
        margin-bottom: 2px;
    }

    .user-name-header {
        font-size: 15px;
        color: #ffffff;
        font-weight: 700;
        white-space: nowrap;
    }

    /* New Action Styles */
    .header-user-actions {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .logout-link-new {
        display: flex;
        align-items: center;
        gap: 8px;
        color: rgba(255, 255, 255, 0.85);
        text-decoration: none !important;
        font-size: 13.5px;
        font-weight: 500;
    }

    .vms-cp-btn {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #fff;
        padding: 5px 18px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .header-more-menu {
        color: rgba(255, 255, 255, 0.7);
        font-size: 16px;
        cursor: pointer;
    }

    /* Header Icons moved from Right Sidebar */
    .header-vms-icons {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-right: 10px;
    }

    .vms-header-item {
        position: relative;
    }

    .vms-header-link {
        color: rgba(255, 255, 255, 0.7) !important;
        font-size: 18px;
        text-decoration: none !important;
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .vms-header-link:hover {
        background: rgba(255, 255, 255, 0.15);
        color: #facc15 !important;
        transform: translateY(-2px);
    }

    /* Motion Animations */
    .vms-header-link:hover .fa-bell {
        animation: ringBell 0.5s ease;
    }

    .vms-header-link:hover .fa-globe {
        animation: spinOnce 0.6s ease-in-out;
    }

    .vms-header-link:hover .fa-cog {
        animation: spinInfinite 2s linear infinite;
    }

    @keyframes ringBell {
        0%, 100% { transform: rotate(0); }
        20% { transform: rotate(15deg); }
        40% { transform: rotate(-15deg); }
        60% { transform: rotate(10deg); }
        80% { transform: rotate(-10deg); }
    }

    @keyframes spinOnce {
        0% { transform: rotate(0); }
        100% { transform: rotate(360deg); }
    }

    @keyframes spinInfinite {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .vms-h-dot {
        position: absolute;
        top: 8px;
        right: 8px;
        width: 8px;
        height: 8px;
        background: #ef4444;
        border-radius: 50%;
        border: 2px solid #1e222d;
        box-shadow: 0 0 0 rgba(239, 68, 68, 0.7);
        animation: pulseDot 2s infinite;
    }

    @keyframes pulseDot {
        0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
        70% { box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
        100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
    }

    .vms-h-dropdown {
        display: none;
        position: absolute;
        right: 0;
        top: 45px;
        width: 280px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        z-index: 1100;
        overflow: hidden;
    }

    .vms-h-dropdown.show { display: block; animation: dropdownScale 0.2s ease; }

    @keyframes dropdownScale {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }

    .vms-h-dropdown-header {
        padding: 12px 15px;
        background: #f8fafc;
        border-bottom: 1px solid #eee;
        font-weight: 700;
        font-size: 13px;
        color: #334155;
        display: flex;
        justify-content: space-between;
    }

    .vms-h-count {
        background: #1e222d;
        color: #fff;
        padding: 1px 6px;
        border-radius: 10px;
        font-size: 10px;
    }

    .vms-h-dropdown-body { max-height: 250px; overflow-y: auto; }

    .vms-h-dropdown-item {
        display: flex;
        gap: 12px;
        padding: 12px 15px;
        color: #334155 !important;
        text-decoration: none !important;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
    }

    .vms-h-dropdown-item:hover { background: #f8fafc; }

    .vms-h-item-title { margin: 0; font-weight: 600; line-height: 1.3; }
    .vms-h-item-time { margin: 4px 0 0; font-size: 11px; color: #94a3b8; }

    .vms-h-dropdown-footer {
        display: block;
        padding: 10px;
        text-align: center;
        background: #f8fafc;
        color: #3b82f6 !important;
        font-weight: 600;
        font-size: 12px;
        text-decoration: none !important;
    }

    .vms-h-empty { padding: 20px; text-align: center; color: #94a3b8; font-size: 12px; }

    .header-profile-img {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        object-fit: cover;
        border: 2px solid rgba(255, 255, 255, 0.1);
    }

    /* Action Buttons */
    .header-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .vms-control-panel-btn {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #e4e6eb;
        padding: 6px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .vms-control-panel-btn:hover {
        background: rgba(255, 255, 255, 0.15);
        color: #ffffff;
        border-color: rgba(255, 255, 255, 0.2);
    }

    .more-actions-btn {
        background: transparent;
        border: none;
        color: #b0b3b8;
        font-size: 16px;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: color 0.2s;
    }

    .more-actions-btn:hover {
        color: #ffffff;
    }

    /* Sub-Header Section handled in admin_custom.css */

    .sub-header-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .sub-header-left {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .page-title-main {
        font-size: 16px;
        font-weight: 700;
        color: #1e222d;
        margin: 0;
        padding-right: 15px;
    }

    .bc-home { color: #64748b; font-weight: 500; font-size: 13px; }
    .bc-sep { font-size: 10px; color: #cbd5e1; margin: 0 8px; }
    .bc-active { color: #1e222d; font-size: 13px; font-weight: 600; }

    .sub-header-right {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .date-range-picker {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        color: #475569;
    }

    .vms-filter-btn {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        color: #475569;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .vms-filter-btn:hover {
        background: #4f46e5;
        color: white;
        border-color: #4f46e5;
    }

    @media (max-width: 768px) {
        .page-title-main { border: none; }
        .vms-breadcrumb { display: none; }
    }

    /* Profile Dropdown Premium Styles */
    .header-profile-box {
        position: relative;
    }

    .header-profile-toggle {
        display: block;
        cursor: pointer;
    }

    .header-profile-img {
        width: 40px !important;
        height: 40px !important;
        border-radius: 50% !important;
        border: 2px solid rgba(255,255,255,0.2) !important;
        transition: all 0.3s;
    }

    .header-profile-toggle:hover .header-profile-img {
        border-color: #ffb300 !important;
        transform: scale(1.05);
    }

    .vms-profile-dropdown {
        display: none;
        position: absolute;
        right: 0;
        top: 55px;
        width: 320px;
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 15px 45px rgba(0,0,0,0.15);
        z-index: 1200;
        overflow: hidden;
        border: 1px solid rgba(0,0,0,0.05);
    }

    .vms-profile-dropdown.show {
        display: block;
        animation: pdSlideUp 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    @keyframes pdSlideUp {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .vms-pd-header {
        padding: 25px;
        background: #f8fafc;
        text-align: center;
        border-bottom: 1px solid #f1f5f9;
        display: block !important;
    }

    .vms-pd-user-info {
        margin-bottom: 15px;
    }

    .vms-pd-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        border: 4px solid #fff;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        margin: 0 auto 12px;
        display: block;
    }

    .vms-pd-name {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    .vms-pd-role {
        font-size: 13px;
        color: #64748b;
        margin: 4px 0 0;
    }

    .vms-pd-status-input {
        width: 100%;
        padding: 10px 15px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        font-size: 13.5px;
        color: #475569;
        outline: none;
        transition: all 0.3s;
    }

    .vms-pd-status-input:focus {
        border-color: #ffb300;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(255, 179, 0, 0.1);
    }

    .vms-pd-body {
        padding: 10px;
    }

    .vms-pd-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 15px;
        color: #475569 !important;
        text-decoration: none !important;
        font-size: 14.5px;
        font-weight: 500;
        border-radius: 12px;
        transition: all 0.2s;
    }

    .vms-pd-item i {
        font-size: 18px;
        width: 25px;
        color: #94a3b8;
        text-align: center;
    }

    .vms-pd-item:hover {
        background: #f1f5f9;
        color: #1e293b !important;
    }

    .vms-pd-item:hover i {
        color: #ffb300;
    }

    .vms-pd-divider {
        height: 1px;
        background: #f1f5f9;
        margin: 8px 15px;
    }

    .vms-pd-item.text-danger:hover {
        background: #fef2f2;
        color: #dc2626 !important;
    }
    .vms-pd-item.text-danger:hover i { color: #dc2626; }
</style>
