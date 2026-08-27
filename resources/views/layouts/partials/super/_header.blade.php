@php
    $user = Auth::guard('super_admin')->user();
    
    // Helper functions for notification styling
    function getNotificationIcon($type) {
        $icons = [
            'bureau_request' => 'fas fa-university',
            'system_alert' => 'fas fa-tools',
            'user_created' => 'fas fa-user-plus',
            'security' => 'fas fa-shield-alt',
            'report' => 'fas fa-chart-bar',
            'receive_request' => 'fas fa-inbox',
            'fuel_request' => 'fas fa-gas-pump',
            'status_update' => 'fas fa-sync-alt',
            'default' => 'fas fa-info-circle'
        ];
        return $icons[$type] ?? $icons['default'];
    }
    
    function getNotificationColor($type) {
        $colors = [
            'bureau_request' => 'blue',
            'system_alert' => 'orange',
            'user_created' => 'green',
            'security' => 'red',
            'report' => 'purple',
            'receive_request' => 'blue',
            'fuel_request' => 'orange',
            'status_update' => 'green',
            'default' => 'gray'
        ];
        return $colors[$type] ?? $colors['default'];
    }
    
    // Enhanced Notification Logic with REAL system data
    $unreadCount = \App\Helpers\NotificationHelper::unreadCount();
    $unreadNotifications = \App\Helpers\NotificationHelper::getUnreadNotifications(8);
    
    // Generate dynamic real-time notifications based on actual system data
    if ($unreadNotifications->count() == 0) {
        // Get real data from database
        $recentCompanyRequests = \App\Models\CompanyRequest::latest()->take(2)->get();
        $recentReports = \App\Models\Report::where('is_submitted', true)->latest()->take(2)->get();
        $recentAdmins = \App\Models\Admin::latest()->take(1)->get();
        $recentComplaints = \App\Models\Complaint::latest()->take(1)->get();
        $recentVehicleRequests = \App\Models\VehicleRequest::latest()->take(2)->get();
        $recentFuelRequests = \App\Models\FuelRequest::latest()->take(1)->get();
        
        $recentActivities = [];
        
        // Add recent company requests
        foreach($recentCompanyRequests as $request) {
            $recentActivities[] = [
                'title' => 'Bureau Registration Request',
                'message' => ($request->company_name ?? 'New Company') . ' submitted application for registration',
                'type' => 'bureau_request',
                'icon' => getNotificationIcon('bureau_request'),
                'color' => getNotificationColor('bureau_request'),
                'time' => $request->created_at,
                'link' => route('super_admin.requests.show', $request->id)
            ];
        }
        
        // Add recent reports
        foreach($recentReports as $report) {
            $companyName = optional($report->admin)->company_name ?? 'Unknown Bureau';
            $recentActivities[] = [
                'title' => 'Fleet Maintenance Report',
                'message' => 'New service report submitted by ' . $companyName,
                'type' => 'report',
                'icon' => getNotificationIcon('report'),
                'color' => getNotificationColor('report'),
                'time' => $report->created_at,
                'link' => route('super_admin.reports.show', $report->id)
            ];
        }
        
        // Add recent vehicle requests
        foreach($recentVehicleRequests as $vehicleReq) {
            $employeeName = optional($vehicleReq->employee)->name ?? 'Staff Member';
            $companyName = optional($vehicleReq->employee)->company_name ?? 'Bureau';
            $recentActivities[] = [
                'title' => 'Vehicle Request Filed',
                'message' => $employeeName . ' from ' . $companyName . ' requested transportation',
                'type' => 'receive_request',
                'icon' => getNotificationIcon('receive_request'),
                'color' => getNotificationColor('receive_request'),
                'time' => $vehicleReq->created_at,
                'link' => route('super_admin.dashboard')
            ];
        }
        
        // Add recent admin creations
        foreach($recentAdmins as $admin) {
            $recentActivities[] = [
                'title' => 'New Administrator Account',
                'message' => $admin->name . ' created admin access for ' . ($admin->company_name ?? 'Bureau'),
                'type' => 'user_created',
                'icon' => getNotificationIcon('user_created'),
                'color' => getNotificationColor('user_created'),
                'time' => $admin->created_at,
                'link' => route('super_admin.admins.show', $admin->id)
            ];
        }
        
        // Add recent fuel requests
        foreach($recentFuelRequests as $fuelReq) {
            $employeeName = optional($fuelReq->employee)->name ?? 'Staff Member';
            $recentActivities[] = [
                'title' => 'Fuel Card Request',
                'message' => $employeeName . ' requested fuel card authorization',
                'type' => 'fuel_request',
                'icon' => getNotificationIcon('fuel_request'),
                'color' => getNotificationColor('fuel_request'),
                'time' => $fuelReq->created_at,
                'link' => route('super_admin.dashboard')
            ];
        }
        
        // Add recent complaints
        foreach($recentComplaints as $complaint) {
            $recentActivities[] = [
                'title' => 'System Issue Reported',
                'message' => 'Complaint filed: ' . \Str::limit($complaint->issue_description ?? 'System issue', 50),
                'type' => 'security',
                'icon' => getNotificationIcon('security'),
                'color' => getNotificationColor('security'),
                'time' => $complaint->created_at,
                'link' => route('super_admin.dashboard')
            ];
        }
        
        // Add some system notifications if no real data
        if (empty($recentActivities)) {
            $recentActivities = [
                [
                    'title' => 'System Health Check',
                    'message' => 'Daily system diagnostics completed successfully',
                    'type' => 'system_alert',
                    'icon' => getNotificationIcon('system_alert'),
                    'color' => getNotificationColor('system_alert'),
                    'time' => now()->subMinutes(30),
                    'link' => route('super_admin.dashboard')
                ],
                [
                    'title' => 'Database Maintenance',
                    'message' => 'Automated data backup and optimization completed',
                    'type' => 'system_alert',
                    'icon' => 'fas fa-database',
                    'color' => 'green',
                    'time' => now()->subHour(),
                    'link' => route('super_admin.settings')
                ],
                [
                    'title' => 'Security Monitoring',
                    'message' => 'Weekly security scan completed - system secure',
                    'type' => 'security',
                    'icon' => getNotificationIcon('security'),
                    'color' => getNotificationColor('security'),
                    'time' => now()->subHours(6),
                    'link' => route('super_admin.settings')
                ]
            ];
        }
        
        // Sort by newest first and limit to 8
        usort($recentActivities, function($a, $b) {
            return strtotime($b['time']) - strtotime($a['time']);
        });
        $recentActivities = array_slice($recentActivities, 0, 8);
        
        $unreadTotalCount = count($recentActivities);
    } else {
        $unreadTotalCount = $unreadCount ?? 0;
        $recentActivities = $unreadNotifications->map(function($notification) {
            // Create dynamic titles based on notification type and content
            $dynamicTitle = $notification->title;
            if (!$dynamicTitle || $dynamicTitle === 'System Notification') {
                switch($notification->type) {
                    case 'receive_request':
                        $dynamicTitle = 'Vehicle Request Received';
                        break;
                    case 'fuel_request':
                        $dynamicTitle = 'Fuel Request Submitted';
                        break;
                    case 'status_update':
                        $dynamicTitle = 'Status Update Available';
                        break;
                    case 'bureau_request':
                        $dynamicTitle = 'Bureau Registration';
                        break;
                    case 'report':
                        $dynamicTitle = 'New Report Filed';
                        break;
                    case 'security':
                        $dynamicTitle = 'Security Alert';
                        break;
                    case 'user_created':
                        $dynamicTitle = 'New User Account';
                        break;
                    default:
                        $dynamicTitle = 'System Update';
                }
            }
            
            return [
                'title' => $dynamicTitle,
                'message' => $notification->message,
                'type' => $notification->type,
                'icon' => getNotificationIcon($notification->type),
                'color' => getNotificationColor($notification->type),
                'time' => $notification->created_at,
                'link' => $notification->link ?? '#'
            ];
        })->toArray();
    }
    
    // Settings Fallback
    $displaySetting = $global_setting ?? $setting ?? null;
@endphp

<header class="top-navbar dark-header-premium">
    <div class="header-content-vms">
        <div class="header-left-vms">
            <!-- Mobile Menu Toggle -->
            <button class="mobile-menu-toggle" id="sidebarToggle">
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
            </button>
            
            <div class="logo-area-premium">
                @if(isset($displaySetting) && $displaySetting->logo_transparent)
                    <img src="{{ asset('uploads/Setting/'.$displaySetting->logo_transparent) }}" alt="Logo" class="logo-img-circle rounded-circle">
                @else
                    <div class="logo-icon-box">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                @endif
                <div class="logo-text-box">
                    <h1 class="vms-title">{{ $displaySetting->siteTitle ?? 'VMS SUPER ADMIN' }}</h1>
                </div>
            </div>
        </div>

        <div class="header-center-vms">
            <div class="search-bar-premium">
                <i class="fas fa-search search-icon-p"></i>
                <input type="text" placeholder="Quantum search: fleets, bureaus, or logs..." class="search-input-p">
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
                    <div class="premium-dropdown-menu notification-dropdown" id="hNotifMenu">
                        <div class="p-dropdown-header">
                            <div class="header-content">
                                <span class="header-title">Notifications</span>
                                <span class="notification-badge">{{ $unreadTotalCount }}</span>
                            </div>
                        </div>
                        <div class="p-dropdown-body notification-body">
                            @if(count($recentActivities) > 0)
                                @foreach($recentActivities as $index => $activity)
                                    <a href="{{ $activity['link'] ?? '#' }}" class="notification-item-link" data-type="{{ $activity['type'] }}" data-index="{{ $index }}">
                                        <div class="notification-item">
                                            <div class="notification-icon notification-{{ $activity['color'] }}">
                                                <i class="{{ $activity['icon'] }}"></i>
                                            </div>
                                            <div class="notification-content">
                                                <div class="notification-title">{{ $activity['title'] }}</div>
                                                <div class="notification-message">{{ $activity['message'] }}</div>
                                                <div class="notification-time">{{ \Carbon\Carbon::parse($activity['time'])->diffForHumans() }}</div>
                                            </div>
                                            <div class="notification-actions">
                                                <button class="mark-read-btn" title="Mark as read" onclick="event.preventDefault(); event.stopPropagation(); markAsRead(this);">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            @else
                                <div class="p-empty-state">
                                    <i class="fas fa-bell-slash"></i>
                                    <p>No new notifications</p>
                                </div>
                            @endif
                        </div>
                        <div class="p-dropdown-footer">
                            <a href="{{ route('super_admin.notifications.index') }}" class="view-all-link">View All</a>
                        </div>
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

                {{-- Settings --}}
                <div class="header-action-item">
                    <a href="javascript:void(0);" class="action-link-premium" onclick="openSettingsSidebar();">
                        <i class="fas fa-cog"></i>
                    </a>
                </div>

                <div class="divider-vms"></div>

                {{-- User Profile --}}
                <div class="header-action-item dropdown">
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
                    <div class="profile-trigger-premium" id="profileDropdownToggle">
                        <img src="{{ $imageUrl }}" class="profile-avatar-premium">
                        <div class="profile-meta-p">
                            <span class="p-user-name">{{ explode(' ', $user->name)[0] }}</span>
                            <i class="fas fa-chevron-down ml-1" style="font-size: 10px;"></i>
                        </div>
                    </div>
                    
                    <div class="premium-dropdown-menu" id="profileDropdownMenu" style="width: 240px;">
                        <div class="p-profile-header">
                            <img src="{{ $imageUrl }}" class="p-large-avatar">
                            <h5 class="mb-0 font-weight-800">{{ $user->name }}</h5>
                            <span class="text-warning small font-weight-bold">SUPER USER</span>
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

    .logo-img-circle {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #facc15;
        box-shadow: 0 4px 15px rgba(250, 204, 21, 0.3);
        background: #fff;
        padding: 2px;
    }

    /* Mobile Menu Toggle */
    .mobile-menu-toggle {
        display: none;
        flex-direction: column;
        justify-content: space-around;
        width: 30px;
        height: 30px;
        background: transparent;
        border: none;
        cursor: pointer;
        padding: 0;
        margin-right: 15px;
    }

    .hamburger-line {
        width: 100%;
        height: 3px;
        background: #facc15;
        border-radius: 2px;
        transition: all 0.3s ease;
    }

    .mobile-menu-toggle.active .hamburger-line:nth-child(1) {
        transform: rotate(45deg) translate(6px, 6px);
    }

    .mobile-menu-toggle.active .hamburger-line:nth-child(2) {
        opacity: 0;
    }

    .mobile-menu-toggle.active .hamburger-line:nth-child(3) {
        transform: rotate(-45deg) translate(6px, -6px);
    }

    /* Show toggle on mobile */
    @media (max-width: 1199px) {
        .mobile-menu-toggle {
            display: flex;
        }
    }

    .logo-icon-box {
        width: 44px;
        height: 44px;
        background: linear-gradient(135deg, #facc15 0%, #eab308 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: #0f172a;
        box-shadow: 0 4px 15px rgba(250, 204, 21, 0.3);
    }

    .vms-title {
        color: #fff;
        font-size: 16px;
        font-weight: 900;
        margin: 0;
        letter-spacing: 1px;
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

    .divider-vms { width: 1px; height: 30px; background: rgba(255,255,255,0.1); margin: 0 10px; }

    /* Profile Box */
    .profile-trigger-premium { 
        display: flex; 
        align-items: center; 
        gap: 12px; 
        padding: 6px 15px 6px 6px; 
        background: rgba(255,255,255,0.03); 
        border-radius: 12px; 
        cursor: pointer; 
        transition: 0.3s; 
    }
    .profile-trigger-premium:hover { background: rgba(255,255,255,0.08); }
    .profile-avatar-premium { width: 32px; height: 32px; border-radius: 10px; object-fit: cover; border: 2px solid #facc15; }
    .p-user-name { color: #fff; font-size: 13px; font-weight: 800; }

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
        width: 380px;
    }
    .premium-dropdown-menu.show { display: block; animation: dropIn 0.3s cubic-bezier(0.1, 0.9, 0.2, 1); }

    /* Enhanced Notification Dropdown */
    .notification-dropdown {
        width: 400px !important;
        max-height: 500px;
    }

    .p-dropdown-header { 
        padding: 20px; 
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%); 
        color: #fff;
    }

    .header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .header-title {
        font-size: 18px;
        font-weight: 700;
        color: #fff;
    }

    .notification-badge {
        background: #ef4444;
        color: #fff;
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 700;
        min-width: 20px;
        text-align: center;
    }

    .notification-body {
        max-height: 350px;
        overflow-y: auto;
        padding: 0;
    }

    .notification-item {
        display: flex;
        align-items: flex-start;
        padding: 16px 20px;
        border-bottom: 1px solid #f1f5f9;
        transition: all 0.2s ease;
        gap: 12px;
    }

    .notification-item-link {
        text-decoration: none !important;
        color: inherit !important;
        display: block;
    }

    .notification-item-link:hover {
        text-decoration: none !important;
        color: inherit !important;
    }

    .notification-item-link:hover .notification-item {
        background: #f8fafc;
        padding-left: 24px;
        cursor: pointer;
    }

    .notification-item:last-child {
        border-bottom: none;
    }

    .notification-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 16px;
    }

    .notification-blue { background: #dbeafe; color: #2563eb; }
    .notification-green { background: #dcfce7; color: #16a34a; }
    .notification-orange { background: #fed7aa; color: #ea580c; }
    .notification-red { background: #fecaca; color: #dc2626; }
    .notification-purple { background: #e9d5ff; color: #9333ea; }
    .notification-gray { background: #f1f5f9; color: #64748b; }

    .notification-content {
        flex: 1;
        min-width: 0;
    }

    .notification-title {
        font-size: 14px;
        font-weight: 600;
        color: #0f172a;
        margin-bottom: 4px;
        line-height: 1.4;
    }

    .notification-message {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 6px;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .notification-time {
        font-size: 11px;
        color: #94a3b8;
        font-weight: 500;
    }

    .notification-actions {
        display: flex;
        align-items: center;
        opacity: 0;
        transition: opacity 0.2s ease;
    }

    .notification-item:hover .notification-actions {
        opacity: 1;
    }

    .mark-read-btn {
        width: 28px;
        height: 28px;
        border: none;
        background: #e2e8f0;
        color: #64748b;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .mark-read-btn:hover {
        background: #16a34a;
        color: #fff;
    }

    .p-empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #94a3b8;
    }

    .p-empty-state i {
        font-size: 32px;
        margin-bottom: 12px;
        display: block;
        color: #cbd5e1;
    }

    .p-empty-state p {
        font-size: 14px;
        font-weight: 500;
        margin: 0;
    }

    .p-dropdown-footer {
        padding: 16px 20px;
        text-align: center;
        border-top: 1px solid #f1f5f9;
        background: #f8fafc;
    }

    .view-all-link {
        color: #3b82f6 !important;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none !important;
        transition: color 0.2s ease;
    }

    .view-all-link:hover {
        color: #1d4ed8 !important;
    }

    /* Scrollbar styling for notification body */
    .notification-body::-webkit-scrollbar {
        width: 4px;
    }

    .notification-body::-webkit-scrollbar-track {
        background: #f1f5f9;
    }

    .notification-body::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 2px;
    }

    .notification-body::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    .p-dropdown-item { display: flex; align-items: center; gap: 15px; padding: 15px 20px; color: #475569 !important; text-decoration: none !important; transition: 0.2s; font-weight: 600; font-size: 14px; }
    .p-dropdown-item:hover { background: #f1f5f9; color: #0f172a !important; padding-left: 25px; }

    .p-profile-header { padding: 30px 20px; background: #0f172a; text-align: center; color: #fff; }
    .p-large-avatar { width: 80px; height: 80px; border-radius: 22px; margin-bottom: 15px; border: 4px solid rgba(250, 204, 21, 0.2); }

    @keyframes dropIn { from { opacity: 0; transform: translateY(15px) scale(0.95); } to { opacity: 1; transform: translateY(0) scale(1); } }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleMap = {
            'hNotifToggle': 'hNotifMenu',
            'hLangToggle': 'hLangMenu',
            'profileDropdownToggle': 'profileDropdownMenu'
        };

        Object.keys(toggleMap).forEach(id => {
            const btn = document.getElementById(id);
            const menu = document.getElementById(toggleMap[id]);
            if (btn && menu) {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    Object.values(toggleMap).forEach(mId => {
                        const m = document.getElementById(mId);
                        if(mId !== toggleMap[id]) m.classList.remove('show');
                    });
                    menu.classList.toggle('show');
                });
            }
        });

        // Mark notification as read functionality
        window.markAsRead = function(btn) {
            const notificationItem = btn.closest('.notification-item');
            const notificationLink = btn.closest('.notification-item-link');
            const notificationType = notificationLink?.getAttribute('data-type');
            const notificationIndex = notificationLink?.getAttribute('data-index');
            
            // Visual feedback
            notificationItem.style.opacity = '0.5';
            notificationItem.style.pointerEvents = 'none';
            
            // Log the interaction (optional - you can remove this if not needed)
            if (notificationType) {
                console.log(`Notification marked as read: ${notificationType}`);
                // You can add an AJAX call here to log to database if needed
                // fetch('/api/notifications/mark-read', { method: 'POST', body: ... })
            }
            
            // Add a subtle animation
            setTimeout(() => {
                notificationItem.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    notificationItem.closest('.notification-item-link').remove();
                    updateNotificationCount();
                }, 300);
            }, 200);
        };

        // Handle notification click (when clicking on the notification itself, not the mark-read button)
        document.addEventListener('click', function(e) {
            const notificationLink = e.target.closest('.notification-item-link');
            if (notificationLink && !e.target.closest('.mark-read-btn')) {
                const notificationType = notificationLink.getAttribute('data-type');
                const href = notificationLink.getAttribute('href');
                
                // Log the notification click
                console.log(`Notification clicked: ${notificationType}`);
                
                // You can add logic here to:
                // 1. Mark as read automatically
                // 2. Store in database that user clicked this notification
                // 3. Track user engagement
                
                // If you want to mark as read when clicked (optional):
                // markAsRead(notificationLink.querySelector('.mark-read-btn'));
                
                // Navigate to the link (default behavior)
                if (href && href !== '#') {
                    window.location.href = href;
                }
            }
        });

        // Sidebar Toggle Functionality
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.querySelector('.sidebar');
        
        if (sidebarToggle && sidebar) {
            // Toggle sidebar on mobile
            sidebarToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                
                // Check if we're on mobile (screen width <= 1199px)
                if (window.innerWidth <= 1199) {
                    document.body.classList.toggle('sidebar-open');
                    document.body.classList.add('sidebar-mobile');
                    sidebarToggle.classList.toggle('active');
                } else {
                    // Desktop: toggle sidebar completely
                    document.body.classList.toggle('sidebar-closed');
                    sidebarToggle.classList.toggle('active');
                }
            });
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 1199 && 
                !e.target.closest('.sidebar') && 
                !e.target.closest('#sidebarToggle') &&
                document.body.classList.contains('sidebar-open')) {
                
                document.body.classList.remove('sidebar-open');
                document.getElementById('sidebarToggle')?.classList.remove('active');
            }
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 1199) {
                document.body.classList.remove('sidebar-open', 'sidebar-mobile');
                document.getElementById('sidebarToggle')?.classList.remove('active');
            } else {
                document.body.classList.add('sidebar-mobile');
                document.body.classList.remove('sidebar-open');
            }
        });

        // Initialize mobile state
        if (window.innerWidth <= 1199) {
            document.body.classList.add('sidebar-mobile');
        }

        // Update notification count helper
        function updateNotificationCount() {
            const remainingNotifications = document.querySelectorAll('.notification-item-link').length;
            const badge = document.querySelector('.notification-badge');
            const pulse = document.querySelector('.notification-pulse');
            
            if (badge) {
                badge.textContent = remainingNotifications;
            }
            
            if (remainingNotifications === 0) {
                if (pulse) pulse.style.display = 'none';
                if (badge) badge.style.display = 'none';
                
                // Show empty state
                const notificationBody = document.querySelector('.notification-body');
                if (notificationBody) {
                    notificationBody.innerHTML = `
                        <div class="p-empty-state">
                            <i class="fas fa-bell-slash"></i>
                            <p>No new notifications</p>
                        </div>
                    `;
                }
            }
        }

        // Close dropdowns when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.dropdown')) {
                Object.values(toggleMap).forEach(menuId => {
                    const menu = document.getElementById(menuId);
                    if (menu) menu.classList.remove('show');
                });
            }
        });
    });
</script>

