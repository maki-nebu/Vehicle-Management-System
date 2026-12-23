<div class="sidebar">
    @php
        $vUser = Auth::guard('admin')->user() 
                 ?: Auth::guard('super_admin')->user() 
                 ?: Auth::guard('vehicle_manager')->user();
    @endphp
    <!-- Header -->
    <div class="sidebar-user-panel">
        @if($vUser)
        <div class="user-panel-content">
            <div class="user-avatar-box">
                @php
                    $profileRoute = route('admin.profile.index');
                    if (Auth::guard('super_admin')->check()) {
                        $profileRoute = route('super_admin.settings');
                    } elseif (Auth::guard('vehicle_manager')->check()) {
                        $profileRoute = route('vehicle_manager.profile');
                    }
                    
                    // Avatar Logic
                    $userImage = $vUser->profile_photo ?: $vUser->image;
                    $imageUrl = "https://ui-avatars.com/api/?name=".urlencode($vUser->name ?? 'User')."&background=facc15&color=1e293b&size=128";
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
                <h4 class="user-name-text">{{ $vUser->name ?? 'Vehicle Manager' }}</h4>
                <p class="user-role-text">{{ Auth::guard('super_admin')->check() ? 'Super Admin' : (Auth::guard('vehicle_manager')->check() ? 'Vehicle Manager' : 'Admin') }}</p>
            </div>
        </div>
        <div class="sidebar-spacer" style="height: 25px;"></div>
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
                <a href="{{ route('vehicle_manager.dashboard') }}"
                   class="menu-link {{ request()->routeIs('vehicle_manager.dashboard') ? 'active' : '' }}">
                    <i class="zmdi zmdi-home"></i>
                    <span>{{ __('message.dashboard') }}</span>
                </a>
            </li>



            <!-- Management Dropdown -->
            <li class="sidebar-dropdown {{ (request()->routeIs('vehicle_manager.driver.*') || request()->routeIs('vehicle_manager.cars.*') || request()->routeIs('vehicle_manager.director.*')) ? 'open' : '' }}">
                <a href="#" class="menu-link dropdown-toggle">
                    <i class="fas fa-users-cog"></i>
                    <span>Management</span>
                    <i class="fas fa-chevron-down dropdown-icon"></i>
                </a>
                <ul class="submenu">
                    <!-- Drivers Subsection -->
                    <li class="submenu-header-text" style="padding: 10px 15px 5px 40px; color: #facc15; font-size: 11px; font-weight: 800; text-transform: uppercase; opacity: 0.8;">Drivers</li>
                    <li>
                        <a href="{{ route('vehicle_manager.driver.index') }}" class="submenu-link {{ request()->routeIs('vehicle_manager.driver.index') ? 'active' : '' }}">
                            <i class="fas fa-list-ul"></i> {{ __('message.view_drivers') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('vehicle_manager.driver.create') }}" class="submenu-link {{ request()->routeIs('vehicle_manager.driver.create') ? 'active' : '' }}">
                            <i class="fas fa-user-plus"></i> {{ __('message.add_driver') }}
                        </a>
                    </li>

                    <!-- Cars Subsection -->
                    <li class="submenu-header-text" style="padding: 15px 15px 5px 40px; color: #facc15; font-size: 11px; font-weight: 800; text-transform: uppercase; opacity: 0.8;">Cars</li>
                    <li>
                        <a href="{{ route('vehicle_manager.cars.index') }}" class="submenu-link {{ request()->routeIs('vehicle_manager.cars.index') ? 'active' : '' }}">
                            <i class="fas fa-th-list"></i> {{ __('message.view_cars') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('vehicle_manager.cars.create') }}" class="submenu-link {{ request()->routeIs('vehicle_manager.cars.create') ? 'active' : '' }}">
                            <i class="fas fa-car-side"></i> {{ __('message.add_car') }}
                        </a>
                    </li>

                    <!-- Director Assignments Subsection -->
                    <li class="submenu-header-text" style="padding: 15px 15px 5px 40px; color: #facc15; font-size: 11px; font-weight: 800; text-transform: uppercase; opacity: 0.8;">Assignments</li>
                    <li>
                        <a href="{{ route('vehicle_manager.director.index') }}" class="submenu-link {{ request()->routeIs('vehicle_manager.director.index') ? 'active' : '' }}">
                            <i class="fas fa-user-tie"></i> Director Car Assign
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Receive Requests -->
             <li class="sidebar-dropdown {{ request()->routeIs('vehicle_manager.requests.*') ? 'open' : '' }}">
                <a href="#" class="menu-link dropdown-toggle">
                    <i class="fas fa-inbox"></i>
                    <span>{{ __('message.receive_requests') }}</span>
                    @if(isset($totalReceiveCount) && $totalReceiveCount > 0)
                        <span class="badge">{{ $totalReceiveCount }}</span>
                    @endif
                    <i class="fas fa-chevron-down dropdown-icon"></i>
                </a>
                <ul class="submenu">
                    <li>
                        <a href="{{ route('vehicle_manager.requests.department_head') }}" class="submenu-link {{ request()->routeIs('vehicle_manager.requests.department_head') ? 'active' : '' }}">
                            <i class="fas fa-user-shield"></i> {{ __('message.department_head') }}
                             @if(isset($deptHeadRequestCount) && $deptHeadRequestCount > 0)
                                <span class="badge">{{ $deptHeadRequestCount }}</span>
                             @endif
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('vehicle_manager.requests.employee') }}" class="submenu-link {{ request()->routeIs('vehicle_manager.requests.employee') ? 'active' : '' }}">
                             <i class="fas fa-user"></i> {{ __('message.employee') }}
                             @if(isset($employeeRequestCount) && $employeeRequestCount > 0)
                                <span class="badge">{{ $employeeRequestCount }}</span>
                             @endif
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Available -->
            <li>
                <a href="{{ route('vehicle_manager.available.index') }}"
                   class="menu-link {{ request()->routeIs('vehicle_manager.available.*') ? 'active' : '' }}">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ __('message.available') ?? 'Available' }}</span>
                </a>
            </li>


            <!-- View Status -->
            <li>
                <a href="{{ route('vehicle_manager.status.index') }}"
                   class="menu-link {{ request()->routeIs('vehicle_manager.status.*') ? 'active' : '' }}">
                    <i class="fas fa-map-marked-alt"></i>
                    <span>Status</span>
                </a>
            </li>

            <!-- AI Mission Control (Live Tracking) -->
            <li>
                <a href="{{ route('vehicle_manager.mission_control') }}"
                   class="menu-link {{ request()->routeIs('vehicle_manager.mission_control') ? 'active' : '' }}">
                    <i class="fas fa-satellite-dish"></i>
                    <span>Live Tracking</span>
                </a>
            </li>

            <li class="menu-divider"></li>

            <!-- Fuel Management Dropdown -->
            <li class="sidebar-dropdown {{ (request()->routeIs('vehicle_manager.fuel.*') || request()->routeIs('vehicle_manager.fuel_cards.*')) ? 'open' : '' }}">
                <a href="#" class="menu-link dropdown-toggle">
                    <i class="fas fa-gas-pump"></i>
                    <span>Fuel</span>
                    <i class="fas fa-chevron-down dropdown-icon"></i>
                </a>
                <ul class="submenu">
                    <!-- Fuel Requests Subsection -->
                    <li class="submenu-header-text" style="padding: 10px 15px 5px 40px; color: #facc15; font-size: 11px; font-weight: 800; text-transform: uppercase; opacity: 0.8;">Requests</li>
                    <li>
                        <a href="{{ route('vehicle_manager.fuel.request') }}" class="submenu-link {{ request()->routeIs('vehicle_manager.fuel.request') ? 'active' : '' }}">
                            <i class="fas fa-burn"></i> {{ __('message.fuel_requests') }}
                            @if(isset($pendingFuelCount) && $pendingFuelCount > 0)
                                <span class="badge">{{ $pendingFuelCount }}</span>
                            @endif
                        </a>
                    </li>

                    <!-- Fuel Cards Subsection -->
                    <li class="submenu-header-text" style="padding: 15px 15px 5px 40px; color: #facc15; font-size: 11px; font-weight: 800; text-transform: uppercase; opacity: 0.8;">Card Pickups</li>
                    <li>
                        <a href="{{ route('vehicle_manager.fuel_cards.index') }}" class="submenu-link {{ request()->routeIs('vehicle_manager.fuel_cards.index') ? 'active' : '' }}">
                            <i class="fas fa-list-ul"></i> {{ __('message.fuel_card_pickups') ?? 'Pickup List' }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('vehicle_manager.fuel_cards.create') }}" class="submenu-link {{ request()->routeIs('vehicle_manager.fuel_cards.create') ? 'active' : '' }}">
                            <i class="fas fa-plus-circle"></i> {{ __('message.add_new') }}
                        </a>
                    </li>
                </ul>
            </li>

            <li class="menu-divider"></li>

            <!-- Service Records -->
            <li>
                <a href="{{ route('vehicle_manager.service.index') }}"
                   class="menu-link {{ request()->routeIs('vehicle_manager.service.*') ? 'active' : '' }}">
                    <i class="fas fa-tools"></i>
                    <span>Service Requests</span>
                </a>
            </li>

            <!-- Maintenance Records -->
            <li>
                <a href="{{ route('vehicle_manager.maintenance.index') }}"
                   class="menu-link {{ request()->routeIs('vehicle_manager.maintenance.*') ? 'active' : '' }}">
                    <i class="fas fa-wrench"></i>
                    <span>Maintenance Records</span>
                </a>
            </li>

            <!-- Accident Information -->
            <li>
                <a href="{{ route('vehicle_manager.accident.index') }}"
                   class="menu-link {{ request()->routeIs('vehicle_manager.accident.*') ? 'active' : '' }}">
                    <i class="fas fa-car-crash"></i>
                    <span>Accident Information</span>
                </a>
            </li>

            <li class="menu-divider"></li>

            <!-- Reports -->
             <li>
                <a href="{{ route('vehicle_manager.reports.index') }}"
                   class="menu-link {{ request()->routeIs('vehicle_manager.reports.*') ? 'active' : '' }}">
                    <i class="fas fa-file-alt"></i>
                    <span>{{ __('message.reports') }}</span>
                    @if(isset($repliedReportsCount) && $repliedReportsCount > 0)
                        <span class="badge">{{ $repliedReportsCount }}</span>
                    @endif
                </a>
            </li>

            <li class="menu-divider"></li>

            <!-- Received Complaints -->
            <li>
                 <a href="{{ route('vehicle_manager.complaints.index') }}"
                    class="menu-link {{ request()->routeIs('vehicle_manager.complaints.index') ? 'active' : '' }}">
                     <i class="fas fa-comments"></i>
                     <span>{{ __('message.complaints') ?? 'Complaints' }}</span>
                     @if(isset($unrepliedComplaintsCount) && $unrepliedComplaintsCount > 0)
                         <span class="badge">{{ $unrepliedComplaintsCount }}</span>
                     @endif
                 </a>
             </li>

            <li class="menu-divider"></li>

            <!-- Profile -->
            <li>
                <a href="{{ route('vehicle_manager.profile') }}"
                   class="menu-link {{ request()->routeIs('vehicle_manager.profile') ? 'active' : '' }}">
                    <i class="zmdi zmdi-account"></i>
                    <span>{{ __('message.profile') }}</span>
                </a>
            </li>

        </ul>

        <!-- Logout -->
        <div class="logout-section">
            <form method="POST" action="{{ isset($vUser->company_name) ? route('company.logout', ['company_name' => $vUser->company_name]) : route('logout') }}" id="logout-form">
                @csrf
                <button type="submit" class="logout-link">
                    <i class="zmdi zmdi-power"></i>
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
        const dropdownToggles = document.querySelectorAll('.sidebar-nav .dropdown-toggle');
        
        dropdownToggles.forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                const parent = this.parentElement;
                parent.classList.toggle('open');
            });
        });

        // Active State for Submenu
        const currentPath = window.location.pathname;
        const submenuLinks = document.querySelectorAll('.submenu-link');
        
        submenuLinks.forEach(link => {
            if (link.getAttribute('href') === currentPath) {
                link.classList.add('active');
                link.style.color = '#3498db';
                link.closest('.sidebar-dropdown').classList.add('open');
            }
        });
    });
</script>
