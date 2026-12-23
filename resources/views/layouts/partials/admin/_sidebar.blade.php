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
@endphp
<div class="sidebar">
    <!-- Brand Space Removed for Fixed Header -->

    <!-- Header -->
    <div class="sidebar-user-panel">
        @if($adminUser)
        <div class="user-panel-content">
            <div class="user-avatar-box">
                @php
                    $profileRoute = route('admin.profile.index');
                    if(Auth::guard('super_admin')->check()) {
                        $profileRoute = route('super_admin.settings');
                    } elseif(Auth::guard('vehicle_manager')->check()) {
                        $profileRoute = route('vehicle_manager.profile');
                    }
                    
                    // Avatar Logic
                    $userImage = $adminUser->profile_photo ?: $adminUser->image;
                    $imageUrl = "https://ui-avatars.com/api/?name=".urlencode($adminUser->name ?? 'User')."&background=facc15&color=1e293b&size=128";
                    if($userImage) {
                         if (strlen($userImage) > 500) { $imageUrl = 'data:image/jpeg;base64,' . base64_encode($userImage); }
                         else {
                            if (Str::startsWith($userImage, ['http://', 'https://'])) { $imageUrl = $userImage; }
                            else { $imageUrl = asset(Str::startsWith($userImage, 'storage/') ? $userImage : 'storage/'.$userImage); }
                         }
                    }
                @endphp
                <a href="{{ $profileRoute }}">
                    <img src="{{ $imageUrl }}" class="user-avatar-img" alt="User">
                    <span class="status-dot"></span>
                </a>
            </div>
            <div class="user-info-box">
                <h4 class="user-name-text">{{ $adminUser->name ?? 'User' }}</h4>
                <p class="user-role-text">
                    @if(Auth::guard('super_admin')->check()) Super Admin
                    @elseif(Auth::guard('vehicle_manager')->check()) Vehicle Manager
                    @else Admin
                    @endif
                </p>
            </div>
        </div>
        <div class="sidebar-spacer" style="height: 25px;"></div> <!-- Added spacer for the red mark -->
        @else
        <div class="user-panel-content">
            <div class="user-avatar-box">
                <img src="https://ui-avatars.com/api/?name=Guest&background=facc15&color=1e293b&size=128" class="user-avatar-img" alt="Guest">
            </div>
            <div class="user-info-box">
                <h4 class="user-name-text">Guest</h4>
                <p class="user-role-text">User</p>
            </div>
        </div>
        @endif
    </div>

    <!-- Navigation Menu -->
    <nav class="sidebar-nav">
        <ul class="menu-list">

            <!-- Dashboard -->
            <li>
                <a href="{{ route('admin.dashboard') }}"
                   class="menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home"></i>
                    <span>{{ __('message.dashboard') }}</span>
                </a>
            </li>

            <!-- User Management -->
            @if($adminUser && method_exists($adminUser, 'hasAnyPermission') && $adminUser->hasAnyPermission(['directors_view', 'directors_create', 'vehicle_managers_view', 'vehicle_managers_create']))
            <li class="sidebar-dropdown {{ (request()->routeIs('admin.director.*') || request()->routeIs('admin.vehicle_manager.*')) ? 'open' : '' }}">
                <a href="#" class="menu-link dropdown-toggle">
                    <i class="fas fa-users-cog"></i>
                    <span>{{ __('message.user_management') }}</span>
                    <i class="fas fa-caret-down dropdown-icon"></i>
                </a>
                <ul class="submenu">
                    @if($adminUser->hasAnyPermission(['directors_view', 'directors_create']))
                    <li class="submenu-header-text" style="padding: 10px 15px 5px 40px; color: #facc15; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; opacity: 0.8;">{{ __('message.directors') }}</li>
                    @can('directors_create', 'admin')
                    <li>
                        <a href="{{ route('admin.director.create') }}" class="submenu-link {{ request()->routeIs('admin.director.create') ? 'active' : '' }}">
                            <i class="fas fa-plus"></i> {{ __('message.add_director') }}
                        </a>
                    </li>
                    @endcan
                    @can('directors_view', 'admin')
                    <li>
                        <a href="{{ route('admin.director.index') }}" class="submenu-link {{ request()->routeIs('admin.director.index') ? 'active' : '' }}">
                            <i class="fas fa-list"></i> {{ __('message.view_directors') }}
                        </a>
                    </li>
                    @endcan
                    @endif

                    @if($adminUser->hasAnyPermission(['vehicle_managers_view', 'vehicle_managers_create']))
                    <li class="submenu-header-text" style="padding: 15px 15px 5px 50px; color: #facc15; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; opacity: 0.8;">{{ __('message.vehicle_managers') }}</li>
                    @can('vehicle_managers_create', 'admin')
                    <li>
                        <a href="{{ route('admin.vehicle_manager.create') }}" class="submenu-link {{ request()->routeIs('admin.vehicle_manager.create') ? 'active' : '' }}">
                            <i class="fas fa-plus"></i> {{ __('message.add_manager') }}
                        </a>
                    </li>
                    @endcan
                    @can('vehicle_managers_view', 'admin')
                    <li>
                        <a href="{{ route('admin.vehicle_manager.index') }}" class="submenu-link {{ request()->routeIs('admin.vehicle_manager.index') ? 'active' : '' }}">
                            <i class="fas fa-list"></i> {{ __('message.view_managers') }}
                        </a>
                    </li>
                    @endcan
                    @endif
                </ul>
            </li>
            @endif

            <!-- Department Management -->
            @if($adminUser && method_exists($adminUser, 'hasAnyPermission') && $adminUser->hasAnyPermission(['departments_view', 'departments_create', 'department_heads_view', 'department_heads_create']))
            <li class="sidebar-dropdown {{ (request()->routeIs('admin.department_head.*') || request()->routeIs('admin.department.*')) ? 'open' : '' }}">
                <a href="#" class="menu-link dropdown-toggle">
                    <i class="fas fa-sitemap"></i>
                    <span>{{ __('message.department_management') }}</span>
                    <i class="fas fa-caret-down dropdown-icon"></i>
                </a>
                <ul class="submenu">
                    @if($adminUser->hasAnyPermission(['departments_view', 'departments_create']))
                    <li class="submenu-header-text" style="padding: 10px 15px 5px 40px; color: #facc15; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; opacity: 0.8;">{{ __('message.departments') }}</li>
                    @can('departments_create', 'admin')
                    <li>
                        <a href="{{ route('admin.department.create') }}" class="submenu-link {{ request()->routeIs('admin.department.create') ? 'active' : '' }}">
                            <i class="fas fa-plus-square"></i> {{ __('message.add_department') }}
                        </a>
                    </li>
                    @endcan
                    @can('departments_view', 'admin')
                    <li>
                        <a href="{{ route('admin.department.index') }}" class="submenu-link {{ request()->routeIs('admin.department.index') ? 'active' : '' }}">
                            <i class="fas fa-th-list"></i> {{ __('message.view_departments') }}
                        </a>
                    </li>
                    @endcan
                    @endif

                    @if($adminUser->hasAnyPermission(['department_heads_view', 'department_heads_create']))
                    <li class="submenu-header-text" style="padding: 15px 15px 5px 50px; color: #facc15; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; opacity: 0.8;">{{ __('message.department_heads') }}</li>
                    @can('department_heads_create', 'admin')
                    <li>
                        <a href="{{ route('admin.department_head.create') }}" class="submenu-link {{ request()->routeIs('admin.department_head.create') ? 'active' : '' }}">
                            <i class="fas fa-user-plus"></i> {{ __('message.add_new_head') }}
                        </a>
                    </li>
                    @endcan
                    @can('department_heads_view', 'admin')
                    <li>
                        <a href="{{ route('admin.department_head.index') }}" class="submenu-link {{ request()->routeIs('admin.department_head.index') ? 'active' : '' }}">
                            <i class="fas fa-users-view"></i> {{ __('message.view_all_heads') }}
                        </a>
                    </li>
                    @endcan
                    @endif
                </ul>
            </li>
            @endif









            <!-- Website Management -->
            @can('settings_view', 'admin')
            <li>
                <a href="{{ route('admin.setting.index') }}"
                   class="menu-link {{ request()->routeIs('admin.setting.*') ? 'active' : '' }}">
                    <i class="fas fa-globe"></i>
                    <span>{{ __('message.website_management') }}</span>
                </a>
            </li>
            @endcan
            
            <!-- Reports -->
            @if($adminUser && $adminUser->can('view_reports', 'admin'))
            <li>
                <a href="{{ route('admin.reports.index') }}"
                   class="menu-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <i class="fas fa-file-alt"></i>
                    <span>{{ __('message.reports') ?? 'Reports' }}</span>
                </a>
            </li>
            @endif














            @can('complaints_view', 'admin')
            <li class="sidebar-dropdown {{ request()->routeIs('admin.complaints.*') || request()->routeIs('admin.my_complaints.*') ? 'open' : '' }}">
                <a href="#" class="menu-link dropdown-toggle">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>{{ __('message.complaints') ?? 'Complaints' }}</span>
                    <i class="fas fa-caret-down dropdown-icon"></i>
                </a>
                <ul class="submenu">
                    <li>
                        <a href="{{ route('admin.complaints.index') }}" class="submenu-link {{ request()->routeIs('admin.complaints.index') ? 'active' : '' }}">
                            <i class="fas fa-inbox"></i> {{ __('message.received') ?? 'Received' }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.my_complaints.index') }}" class="submenu-link {{ request()->routeIs('admin.my_complaints.index') ? 'active' : '' }}">
                            <i class="fas fa-paper-plane"></i> {{ __('message.to_super_admin') ?? 'To Super Admin' }}
                        </a>
                    </li>
                </ul>
            </li>
            @endcan



            <!-- Roles and Staff Management -->
            @if($adminUser && method_exists($adminUser, 'hasAnyPermission') && $adminUser->hasAnyPermission(['roles_view', 'staff_view']))
            <li class="sidebar-dropdown {{ request()->routeIs('admin.roles.*') || request()->routeIs('admin.staff.*') ? 'open' : '' }}" id="access-control-dropdown">
                <a href="javascript:void(0)" class="menu-link dropdown-toggle">
                    <i class="fas fa-user-lock"></i>
                    <span>{{ __('message.access_control') ?? 'Access Control' }}</span>
                    <i class="fas fa-caret-down dropdown-icon"></i>
                </a>
                <ul class="submenu">
                    @can('roles_view', 'admin')
                    <li>
                        <a href="{{ route('admin.roles.index') }}" class="submenu-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                            <i class="fas fa-shield-alt"></i> {{ __('message.roles') ?? 'Roles' }}
                        </a>
                    </li>
                    @endcan
                    @can('staff_view', 'admin')
                    <li>
                        <a href="{{ route('admin.staff.index') }}" class="submenu-link {{ request()->routeIs('admin.staff.*') ? 'active' : '' }}">
                            <i class="fas fa-users-cog"></i> {{ __('message.staff') ?? 'Staff' }}
                        </a>
                    </li>
                    @endcan
                </ul>
            </li>
            @endif

         
            <!-- Profile -->
            <li>
                <a href="{{ route('admin.profile.index') }}"
                   class="menu-link {{ request()->routeIs('admin.profile.index') ? 'active' : '' }}">
                    <i class="fas fa-user-circle"></i>
                    <span>{{ __('message.profile') }}</span>
                </a>
            </li>



        </ul>

        <!-- Logout -->
        <div class="logout-section">
            <form method="POST" action="{{ isset($adminUser->company_name) ? route('company.logout', ['company_name' => $adminUser->company_name]) : route('logout') }}" id="logout-form">
                @csrf
                <button type="submit" class="logout-link">
                    <i class="fas fa-power-off"></i>
                    <span>{{ __('message.logout') }}</span>
                </button>
            </form>
        </div>
    </nav>

</div>

{{-- Internal styles removed to allow central admin_custom.css to govern layout - prevents double-margin gap --}}

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Dropdown Toggle
        // Scoped to sidebar-nav to avoid conflict with top navbar dropdowns
        const dropdownToggles = document.querySelectorAll('.sidebar-nav .dropdown-toggle');
        
        dropdownToggles.forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const parent = this.parentElement;
                const isOpen = parent.classList.contains('open');
                
                // Close all other dropdowns
                document.querySelectorAll('.sidebar-dropdown').forEach(d => {
                    d.classList.remove('open');
                });
                
                // If it wasn't open, open it
                if (!isOpen) {
                    parent.classList.add('open');
                }
            });
        });

        // Active State for Submenu
        const currentPath = window.location.pathname;
        const submenuLinks = document.querySelectorAll('.submenu-link');
        
        submenuLinks.forEach(link => {
            if (link.getAttribute('href') === currentPath) {
                link.classList.add('active');
                // Removed inline color setting to let CSS handle it (Yellow/White)
                link.closest('.sidebar-dropdown').classList.add('open');
            }
        });

        // Specific fix for Access Control dropdown if generic one fails
        const accessControl = document.getElementById('access-control-dropdown');
        if(accessControl) {
            const toggle = accessControl.querySelector('.dropdown-toggle');
            // Remove existing listeners by cloning (optional but safe) or just add ensures it works
            // Note: We keeping it simple first. The generic one prevents default.
            // If the generic one is attached, it works. If not, we rely on this.
            // But wait, if generic attached, adding another toggles it twice?
            // Let's NOT add a second listener blindly.
            // The issue before was likely referencing 'this' in inline onclick or conflict.
            // Reformatted clean HTML should work with generic JS.
        }
    });
</script>
