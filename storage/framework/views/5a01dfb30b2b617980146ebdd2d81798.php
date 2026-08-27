<?php
    // Detect Current User across all possible guards
    $guards = ['director', 'driver', 'employee', 'department_head', 'vehicle_manager', 'fuel_actor', 'admin', 'super_admin'];
    $user = null;
    $activeGuard = null;
    foreach ($guards as $g) {
        if (Auth::guard($g)->check()) {
            $user = Auth::guard($g)->user();
            $activeGuard = $g;
            break;
        }
    }

    if (!$user) {
        $user = Auth::user();
        $activeGuard = 'web';
    }

    // Role-specific Name and Image handling
    $userName = $user->name ?? $user->director_name ?? $user->email ?? 'User';
    $userImage = $user->profile_photo ?? $user->image ?? null;
    $roleName = ucwords(str_replace('_', ' ', $activeGuard));

    // Notification Logic (Global Helper is Guard-Aware)
    $unreadCount = \App\Helpers\NotificationHelper::unreadCount();
    $unreadNotifications = \App\Helpers\NotificationHelper::getUnreadNotifications(5);
    
    // Display Setting
    $companySetting = null;
    if (isset($user->company_name)) {
        $companySetting = \App\Models\Setting::where('company_name', $user->company_name)->first();
    }
    $displaySetting = $companySetting ?: ($global_setting ?? $setting ?? null);

    // Profile and Logout Routes
    $profileRoute = 'javascript:void(0);';
    if ($activeGuard == 'director') $profileRoute = route('director.profile');
    elseif ($activeGuard == 'driver') $profileRoute = route('driver.profile');
    elseif ($activeGuard == 'employee') $profileRoute = route('employee.profile');
    elseif ($activeGuard == 'admin') $profileRoute = route('admin.profile.index');
    elseif ($activeGuard == 'super_admin') $profileRoute = route('super_admin.settings');
    elseif ($activeGuard == 'vehicle_manager') $profileRoute = route('vehicle_manager.profile');
    elseif ($activeGuard == 'department_head') $profileRoute = route('department.profile');
    elseif ($activeGuard == 'fuel_actor') $profileRoute = route('fuel.profile');

    $logoutUrl = route('logout');
    if (in_array($activeGuard, ['driver', 'employee', 'fuel_actor', 'director', 'department_head', 'vehicle_manager'])) {
        $logoutUrl = route('company.logout');
    }
?>

<header class="top-navbar dark-header">
    <div class="header-container">
        <!-- Left Side: Logo and Company Name -->
        <div class="header-left">
            <div class="header-logo-box">
                <?php if(isset($displaySetting) && $displaySetting->logo_transparent): ?>
                    <img src="<?php echo e(asset('uploads/Setting/'.$displaySetting->logo_transparent)); ?>" alt="Logo" style="height: 35px; width: auto;">
                <?php else: ?>
                    <div class="logo-ring">
                        <i class="fas fa-circle-notch"></i>
                    </div>
                <?php endif; ?>
                <h1 class="company-name-text"><?php echo e($displaySetting->siteTitle ?? 'VMS PLATFORM'); ?></h1>
            </div>
        </div>

        <!-- Middle: Universal Search Bar -->
        <div class="header-center">
            <div class="header-search-container">
                <div class="header-search-box">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" placeholder="Search anything (tables, cards, stats)..." class="header-search-input">
                </div>
            </div>
        </div>

        <!-- Right Side: Action Icons -->
        <div class="header-right">
            <div class="header-user-actions">
                <div class="header-vms-icons">
                    
                    <div class="vms-header-item dropdown">
                        <a href="javascript:void(0);" class="vms-header-link" id="hNotifToggle">
                            <i class="fas fa-bell"></i>
                            <?php if($unreadCount > 0): ?>
                                <span class="vms-h-dot"></span>
                            <?php endif; ?>
                        </a>
                        <div class="vms-h-dropdown" id="hNotifMenu">
                            <div class="vms-h-dropdown-header">
                                Notifications <span class="vms-h-count"><?php echo e($unreadCount); ?></span>
                            </div>
                            <div class="vms-h-dropdown-body">
                                <?php if($unreadCount > 0): ?>
                                    <?php $__currentLoopData = $unreadNotifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <a href="<?php echo e(route('notification.open', $n->id)); ?>" class="vms-h-dropdown-item">
                                            <i class="fas fa-info-circle text-primary"></i>
                                            <div>
                                                <p class="vms-h-item-title"><?php echo e($n->title ?? 'New Alert'); ?></p>
                                                <p class="vms-h-item-time"><?php echo e($n->created_at->diffForHumans()); ?></p>
                                            </div>
                                        </a>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php else: ?>
                                    <div class="vms-h-empty">No new notifications</div>
                                <?php endif; ?>
                            </div>
                            <a href="javascript:void(0);" class="vms-h-dropdown-footer">View All</a>
                        </div>
                    </div>

                    
                    <div class="vms-header-item dropdown">
                        <a href="javascript:void(0);" class="vms-header-link" id="hLangToggle">
                            <i class="fas fa-globe"></i>
                        </a>
                        <div class="vms-h-dropdown" id="hLangMenu">
                            <div class="vms-h-dropdown-header">Language</div>
                            <div class="vms-h-dropdown-body">
                                <a href="<?php echo e(route('locale.switch', 'en')); ?>" class="vms-h-dropdown-item">English</a>
                                <a href="<?php echo e(route('locale.switch', 'am')); ?>" class="vms-h-dropdown-item">Amharic</a>
                            </div>
                        </div>
                    </div>

                    
                    <div class="vms-header-item">
                        <a href="javascript:void(0);" class="vms-header-link" onclick="openSettingsSidebar();">
                            <i class="fas fa-cog"></i>
                        </a>
                    </div>
                </div>

                <div class="header-profile-box dropdown">
                    <?php
                        $imageUrl = "https://ui-avatars.com/api/?name=".urlencode($userName)."&background=facc15&color=1e293b&size=128";
                        if ($userImage) {
                            if (strlen($userImage) > 500) {
                                $imageUrl = 'data:image/jpeg;base64,' . base64_encode($userImage);
                            } else {
                                $imageUrl = asset(Str::startsWith($userImage, 'storage/') ? $userImage : 'storage/'.$userImage);
                            }
                        }
                    ?>
                    <a href="javascript:void(0);" class="header-profile-toggle" id="profileDropdownToggle">
                        <img src="<?php echo e($imageUrl); ?>" class="header-profile-img">
                    </a>
                    
                    <div class="vms-profile-dropdown" id="profileDropdownMenu">
                        <div class="vms-pd-header">
                            <div class="vms-pd-user-info">
                                <img src="<?php echo e($imageUrl); ?>" class="vms-pd-avatar">
                                <h4 class="vms-pd-name"><?php echo e($userName); ?></h4>
                                <p class="vms-pd-role"><?php echo e($roleName); ?></p>
                            </div>
                        </div>
                        <div class="vms-pd-body">
                            <a href="<?php echo e($profileRoute); ?>" class="vms-pd-item">
                                <i class="fas fa-user-circle"></i>
                                <span>My Profile</span>
                            </a>
                            <div class="vms-pd-divider"></div>
                            <form action="<?php echo e($logoutUrl); ?>" method="POST" id="logout-form-header" style="display: none;">
                                <?php echo csrf_field(); ?>
                            </form>
                            <a href="javascript:void(0);" onclick="event.preventDefault(); document.getElementById('logout-form-header').submit();" class="vms-pd-item text-danger">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Logout</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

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

        if (profileDropdownToggle && profileDropdownMenu) {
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

        // Real-time Search Implementation
        const searchInput = document.querySelector('.header-search-input');
        if (searchInput) {
            searchInput.addEventListener('keyup', function(e) {
                let searchTerm = e.target.value.toLowerCase();
                // Search across EVERYTHING: tables, cards, stat panels, list items
                let searchItems = document.querySelectorAll('.card, .stat-card, .dash-panel, .small-stat-card, table tbody tr, .summary-card-col, .premium-card, .modern-card, .soft-table-card, .chart-container-card, .employee-card, .sidebar-style-menu, .dash-panel, .report-card');
                
                searchItems.forEach(item => {
                    let text = item.textContent.toLowerCase();
                    if(text.includes(searchTerm)) {
                        item.style.display = '';
                        item.style.opacity = '1';
                        item.style.transform = 'scale(1)';
                        let wrapper = item.closest('[class*="col-"]');
                        if (wrapper) wrapper.style.display = '';
                    } else {
                        item.style.opacity = '0';
                        item.style.transform = 'scale(0.98)';
                        setTimeout(() => {
                            if(item.style.opacity === '0') {
                                item.style.display = 'none';
                                let wrapper = item.closest('[class*="col-"]');
                                if (wrapper) wrapper.style.display = 'none';
                            }
                        }, 250);
                    }
                });
            });
        }
    });
</script>

<style>
    .top-navbar.dark-header { height: 60px; background: #1e222d; border-bottom: 1px solid #161a22; padding: 0 20px; display: flex; align-items: center; position: fixed; top: 0; left: 0; width: 100%; z-index: 1060; }
    .header-container { display: flex; justify-content: space-between; align-items: center; width: 100%; height: 100%; position: relative; }
    .header-left, .header-right { display: flex; align-items: center; gap: 20px; height: 100%; }
    .header-center { position: absolute; left: 50%; transform: translateX(-50%); width: 450px; display: flex; align-items: center; justify-content: center; height: 100%; }
    .header-logo-box { display: flex; align-items: center; gap: 10px; height: 100%; }
    .logo-ring { color: #facc15; font-size: 22px; display: flex; align-items: center; }
    .company-name-text { color: #fff; font-size: 14px; font-weight: 800; text-transform: uppercase; margin: 0; white-space: nowrap; }
    
    .header-search-container { width: 100%; }
    .header-search-box { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.12); border-radius: 10px; padding: 6px 14px; display: flex; align-items: center; width: 100%; transition: 0.3s; height: 38px; box-sizing: border-box; }
    .header-search-box:focus-within { background: rgba(255,255,255,0.1); border-color: #facc15; }
    .header-search-input { background: transparent !important; border: none !important; color: #fff !important; width: 100%; outline: none !important; margin-left: 10px; font-size: 13.5px; padding: 0 !important; }
    
    .header-user-actions { display: flex; align-items: center; gap: 12px; height: 100%; }
    .header-vms-icons { display: flex; gap: 8px; align-items: center; }
    .vms-header-link { color: rgba(255,255,255,0.6) !important; font-size: 18px; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 50%; transition: 0.3s; position: relative; }
    .vms-header-link:hover { background: rgba(255,255,255,0.1); color: #facc15 !important; }
    .vms-h-dot { position: absolute; top: 6px; right: 6px; width: 7px; height: 7px; background: #ef4444; border-radius: 50%; border: 2px solid #1e222d; box-shadow: 0 0 5px rgba(239, 68, 68, 0.5); }
    
    /* New Premium Dropdown Styles */
    .vms-h-dropdown { display: none; position: absolute; right: 0; top: 55px; width: 320px; background: #fff; border-radius: 16px; box-shadow: 0 15px 50px rgba(0,0,0,0.25); z-index: 1200; overflow: hidden; border: 1px solid rgba(0,0,0,0.05); }
    .vms-h-dropdown.show { display: block; animation: slideUp 0.25s cubic-bezier(0.4, 0, 0.2, 1); }
    
    .vms-h-dropdown-header { padding: 18px 20px; background: #f8fafc; border-bottom: 1px solid #f1f5f9; font-weight: 700; color: #1e293b; font-size: 15px; display: flex; justify-content: space-between; align-items: center; }
    .vms-h-count { background: #facc15; color: #1e293b; padding: 2px 8px; border-radius: 8px; font-size: 11px; }

    .vms-h-dropdown-body { max-height: 400px; overflow-y: auto; }
    .vms-h-dropdown-item { display: flex; align-items: flex-start; gap: 15px; padding: 15px 20px; color: #334155 !important; border-bottom: 1px solid #f8fafc; text-decoration: none !important; transition: background 0.2s; }
    .vms-h-dropdown-item:hover { background: #f1f5f9; }
    .vms-h-dropdown-item i { width: 32px; height: 32px; background: rgba(59, 130, 246, 0.1); color: #3b82f6; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 2px; }
    
    .vms-h-item-title { margin: 0; font-size: 14px; font-weight: 600; color: #1e293b; line-height: 1.4; }
    .vms-h-item-time { font-size: 11.5px; color: #94a3b8; margin: 4px 0 0; }
    
    .vms-h-dropdown-footer { display: block; padding: 15px; text-align: center; color: #4f46e5 !important; font-weight: 700; font-size: 13.5px; background: #f8fafc; text-decoration: none !important; border-top: 1px solid #f1f5f9; transition: color 0.2s; }
    .vms-h-dropdown-footer:hover { color: #3730a3 !important; background: #f1f5f9; }
    .vms-h-empty { padding: 30px 20px; text-align: center; color: #94a3b8; font-size: 14px; }

    .header-profile-box { display: flex; align-items: center; height: 100%; position: relative; }
    .header-profile-img { width: 38px; height: 38px; border-radius: 50%; border: 2px solid rgba(255,255,255,0.1); cursor: pointer; transition: 0.3s; object-fit: cover; background: #2a2f3b; }
    .header-profile-toggle { display: flex; align-items: center; height: 100%; }
    
    .vms-profile-dropdown { display: none; position: absolute; right: 0; top: 55px; width: 280px; background: #fff; border-radius: 16px; box-shadow: 0 15px 50px rgba(0,0,0,0.25); z-index: 1200; overflow: hidden; border: 1px solid rgba(0,0,0,0.05); }
    .vms-profile-dropdown.show { display: block; animation: slideUp 0.25s cubic-bezier(0.4, 0, 0.2, 1); }
    .vms-pd-header { padding: 25px 20px; background: #f8fafc; text-align: center; border-bottom: 1px solid #f1f5f9; }
    .vms-pd-avatar { width: 70px; height: 70px; border-radius: 50%; margin-bottom: 10px; border: 3px solid #fff; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
    .vms-pd-name { margin: 0; font-size: 16px; font-weight: 700; color: #1e293b; }
    .vms-pd-role { font-size: 12px; color: #64748b; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; }
    .vms-pd-body { padding: 10px; }
    .vms-pd-item { display: flex; align-items: center; gap: 12px; padding: 12px 15px; color: #475569 !important; border-radius: 12px; text-decoration: none !important; font-size: 14.5px; transition: all 0.2s; }
    .vms-pd-item:hover { background: #f1f5f9; color: #1e293b !important; }
    .vms-pd-divider { height: 1px; background: #f1f5f9; margin: 8px 0; }
    @keyframes slideUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
</style>
<?php /**PATH C:\Users\user\Desktop\complaints\Vehicle Management System\Vehicle Management System\Vehicle Management System\resources\views/layouts/partials/_general_header.blade.php ENDPATH**/ ?>