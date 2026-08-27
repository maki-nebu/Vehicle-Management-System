@php
    $deptHead = Auth::guard('department_head')->user();

    // Fetch Company Specific Setting if available
    $companySetting = null;
    if ($deptHead && !empty($deptHead->company_name)) {
        $companySetting = \App\Models\Setting::where('company_name', $deptHead->company_name)->first();
    }
    // Fallback if no company-specific setting is found
    $displaySetting = $companySetting ?: ($setting ?? $global_setting ?? null);

    // Notification Logic from Right Sidebar
    $unreadCount = \App\Helpers\NotificationHelper::unreadCount();
    $unreadNotifications = \App\Helpers\NotificationHelper::getUnreadNotifications(5);
    $unreadTotalCount = ($unreadCount ?? 0);
@endphp

<header class="top-navbar dark-header">
    <div class="header-container">
        <!-- Left Side: Logo and Company Name - Aligned with Sidebar (280px) -->
        <div class="header-left">
            <div class="header-logo-box">
                @if(isset($displaySetting) && ($displaySetting->logo_transparent || $displaySetting->logo_white))
                    <img src="{{ asset('uploads/Setting/'.($displaySetting->logo_transparent ?: $displaySetting->logo_white)) }}" alt="Logo">
                @else
                    <div class="logo-ring">
                        <i class="fas fa-circle-notch fa-spin"></i>
                    </div>
                @endif
                <h1 class="company-name-text">{{ $displaySetting->siteTitle ?? 'INNOVATION TECHNOLOGY' }}</h1>
            </div>
        </div>

        <!-- Middle: Search Bar (Centered) -->
        <div class="header-center">
            <div class="header-search-container">
                <div class="header-search-box">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" placeholder="Search anything..." class="header-search-input">
                </div>
            </div>
        </div>

        <!-- Right Side: Action Icons and User Profile -->
        <div class="header-right">
            <div class="header-user-actions">
                <div class="header-vms-icons">
                    {{-- Notifications --}}
                    <div class="vms-header-item dropdown">
                        <a href="javascript:void(0);" class="vms-header-link" id="hNotifToggle">
                            <i class="fas fa-bell"></i>
                            @if($unreadTotalCount > 0)
                                <span class="vms-h-dot"></span>
                            @endif
                        </a>
                        <div class="vms-h-dropdown" id="hNotifMenu">
                            <div class="vms-h-dropdown-header">
                                {{ __('message.notifications') }} <span class="vms-h-count">{{ $unreadTotalCount }}</span>
                            </div>
                            <div class="vms-h-dropdown-body">
                                @if($unreadTotalCount > 0)
                                    @foreach($unreadNotifications as $n)
                                        <a href="{{ $n->link ?? 'javascript:void(0);' }}" class="vms-h-dropdown-item">
                                            <div class="vms-h-item-icon">
                                                <i class="fas fa-info-circle"></i>
                                            </div>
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
                            <a href="{{ route('department.dashboard') }}" class="vms-h-dropdown-footer">View All</a>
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
                            <i class="fas fa-cog fa-spin-hover"></i>
                        </a>
                    </div>
                </div>

                <div class="header-profile-box dropdown">
                    @php
                        $userImage = $deptHead->profile_photo ?? $deptHead->image ?? null;
                        $imageUrl = "https://ui-avatars.com/api/?name=".urlencode($deptHead->name ?? 'User')."&background=facc15&color=1e293b&size=128";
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
                            <img src="{{ $imageUrl }}" class="vms-pd-avatar">
                            <h4 class="vms-pd-name">{{ $deptHead->name ?? 'User' }}</h4>
                            <p class="vms-pd-role">{{ __('message.department_head') }}</p>
                        </div>
                        <div class="vms-pd-body">
                            <a href="{{ route('department.profile') }}" class="vms-pd-item">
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

<style>
    /* Top Navbar Unified Theme - Institutional Dark */
    .top-navbar.dark-header {
        height: 60px;
        background: #1e222d;
        border-bottom: 1px solid #161a22;
        padding: 0 !important;
        display: flex;
        align-items: center;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 1060;
        font-family: 'Outfit', sans-serif !important;
    }

    .header-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
        height: 100%;
    }

    /* Brand Box: Perfect Alignment with Sidebar (280px) */
    .header-left {
        width: 280px !important; 
        background: #0f172a !important; /* Sidebar Dark Primary */
        height: 100%;
        display: flex;
        align-items: center;
        padding-left: 20px !important;
        border-right: 1px solid rgba(255,255,255,0.05);
        flex-shrink: 0;
    }

    .header-logo-box {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .header-logo-box img {
        height: 35px;
        width: auto;
        border-radius: 4px;
    }

    .company-name-text {
        color: #ffffff;
        font-size: 19px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        margin: 0;
        white-space: nowrap;
    }

    /* Central Search */
    .header-center {
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        width: 100%;
        max-width: 500px;
        display: flex;
        justify-content: center;
        pointer-events: none;
    }

    .header-search-container {
        width: 100%;
        pointer-events: auto;
    }

    .header-search-box {
        background: transparent !important;
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 12px;
        padding: 8px 18px;
        display: flex;
        align-items: center;
        transition: all 0.3s ease;
    }

    .header-search-box:focus-within {
        border-color: #facc15;
        background: rgba(255, 255, 255, 0.05);
        box-shadow: 0 0 0 3px rgba(250, 204, 21, 0.05);
    }

    .header-search-input {
        background: transparent !important;
        border: none !important;
        color: #fff !important;
        font-size: 14px;
        width: 100%;
        outline: none !important;
        padding-left: 12px;
        box-shadow: none !important;
    }

    .header-search-input::placeholder {
        color: rgba(255, 255, 255, 0.3);
    }

    .search-icon {
        color: rgba(255, 255, 255, 0.4);
        font-size: 14px;
    }

    /* Right Action Cluster */
    .header-right {
        display: flex;
        align-items: center;
        gap: 20px;
        padding-right: 25px !important;
    }

    .header-user-actions {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .header-vms-icons {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .vms-header-link {
        color: rgba(255, 255, 255, 0.7) !important;
        font-size: 18px;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.3s;
    }

    .vms-header-link:hover {
        background: rgba(255, 255, 255, 0.1);
        color: #facc15 !important;
    }

    .vms-h-dot {
        position: absolute;
        top: 10px;
        right: 10px;
        width: 8px;
        height: 8px;
        background: #ef4444;
        border: 2px solid #1e222d;
        border-radius: 50%;
    }

    /* Profile Avatar & Dropdown */
    .header-profile-img {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid rgba(255, 255, 255, 0.2);
        transition: all 0.3s;
    }

    .header-profile-toggle:hover .header-profile-img {
        border-color: #facc15;
        transform: scale(1.05);
    }

    .vms-h-dropdown, .vms-profile-dropdown {
        display: none;
        position: absolute;
        top: 65px;
        right: 0;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.25);
        z-index: 1200;
        overflow: hidden;
        border: 1px solid rgba(0,0,0,0.05);
        width: 320px;
    }

    .vms-h-dropdown.show, .vms-profile-dropdown.show {
        display: block;
        animation: dropFadeUp 0.3s ease;
    }

    @keyframes dropFadeUp { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }

    /* Notification Dropdown Specifics */
    .vms-h-dropdown-header {
        padding: 18px 20px;
        background: #f8fafc;
        border-bottom: 1px solid #f1f5f9;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 15px;
    }

    .vms-h-count {
        background: #facc15;
        color: #1e293b;
        padding: 2px 8px;
        border-radius: 8px;
        font-size: 11px;
    }

    .vms-h-dropdown-body {
        max-height: 380px;
        overflow-y: auto;
    }

    .vms-h-dropdown-item {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        padding: 15px 20px;
        border-bottom: 1px solid #f8fafc;
        transition: 0.2s;
        text-decoration: none !important;
    }

    .vms-h-dropdown-item:hover {
        background: #f1f5f9;
    }

    .vms-h-item-icon {
        width: 36px;
        height: 36px;
        background: rgba(250, 204, 21, 0.1);
        color: #f59e0b;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .vms-h-item-title {
        margin: 0;
        font-size: 13.5px;
        font-weight: 600;
        color: #334155;
        line-height: 1.4;
    }

    .vms-h-item-time {
        margin: 3px 0 0;
        font-size: 11px;
        color: #94a3b8;
    }

    .vms-h-dropdown-footer {
        display: block;
        padding: 15px;
        text-align: center;
        background: #fff;
        color: #6366f1 !important;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        border-top: 1px solid #f1f5f9;
    }

    .vms-h-dropdown-footer:hover {
        background: #f8fafc;
    }

    .vms-h-empty {
        padding: 30px 20px;
        text-align: center;
        color: #94a3b8;
        font-size: 13px;
    }

    .vms-header-item {
        position: relative;
    }

    .vms-pd-header { padding: 25px; background: #f8fafc; text-align: center; border-bottom: 1px solid #f1f5f9; }
    .vms-pd-avatar { width: 65px; height: 65px; border-radius: 50%; border: 4px solid #fff; box-shadow: 0 4px 12px rgba(0,0,0,0.1); margin: 0 auto 12px; display: block; }
    .vms-pd-name { font-size: 16px; font-weight: 700; color: #1e293b; margin: 0; }
    .vms-pd-role { font-size: 11px; text-transform: uppercase; color: #94a3b8; letter-spacing: 1px; margin-top: 5px; }
    .vms-pd-body { padding: 12px; }
    .vms-pd-item { display: flex; align-items: center; gap: 12px; padding: 12px 18px; color: #475569 !important; text-decoration: none !important; border-radius: 12px; transition: 0.2s; font-size: 14px; font-weight: 500; }
    .vms-pd-item:hover { background: #f1f5f9; color: #1e293b !important; }
    .vms-pd-item i { color: #94a3b8; width: 22px; text-align: center; font-size: 16px; }
    .vms-pd-item:hover i { color: #facc15; }
    .vms-pd-divider { height: 1px; background: #f1f5f9; margin: 8px 10px; }
    .text-danger { color: #ef4444 !important; }
    .text-danger:hover { background: #fef2f2 !important; }
    .text-danger:hover i { color: #ef4444 !important; }

    .fa-spin-hover:hover { animation: fa-spin 2s infinite linear; }
    @keyframes fa-spin { from { transform: rotate(0deg); } to { transform: rotate(359deg); } }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Dropdown Management
        const config = [
            { id: 'hNotifToggle', menu: 'hNotifMenu' },
            { id: 'hLangToggle', menu: 'hLangMenu' },
            { id: 'profileDropdownToggle', menu: 'profileDropdownMenu' }
        ];

        config.forEach(c => {
            const btn = document.getElementById(c.id);
            const menu = document.getElementById(c.menu);
            if(btn && menu) {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    config.forEach(other => {
                        const m = document.getElementById(other.menu);
                        if(m && other.menu !== c.menu) m.classList.remove('show');
                    });
                    menu.classList.toggle('show');
                });
            }
        });

        document.addEventListener('click', () => {
            config.forEach(c => {
                const m = document.getElementById(c.menu);
                if(m) m.classList.remove('show');
            });
        });

        // Real-time Dashboard Search
        const headerSearch = document.querySelector('.header-search-input');
        if (headerSearch) {
            headerSearch.addEventListener('keyup', function(e) {
                const term = e.target.value.toLowerCase();
                // Target cards and panels on the Department Head dashboard
                const items = document.querySelectorAll('.stat-card, .chart-container-card, .soft-table-card, .sidebar-style-menu');
                
                items.forEach(item => {
                    const content = item.textContent.toLowerCase();
                    if (content.includes(term)) {
                        item.style.display = '';
                        item.parentElement.style.display = ''; // Show column container if exists
                        item.style.opacity = '1';
                        item.style.transform = 'scale(1)';
                    } else {
                        item.style.opacity = '0';
                        item.style.transform = 'scale(0.95)';
                        setTimeout(() => {
                            if (item.style.opacity === '0') {
                                item.style.display = 'none';
                                // if item is inside a col-md-X, we might want to hide that too to avoid empty gaps
                                if (item.parentElement.classList.contains('col-') || item.parentElement.className.includes('col-')) {
                                   item.parentElement.style.display = 'none';
                                }
                            }
                        }, 300);
                    }
                });
            });
        }
    });
</script>
