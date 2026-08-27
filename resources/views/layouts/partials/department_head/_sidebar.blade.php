@php
use App\Helpers\NotificationHelper;

// Count unread notifications
$employeeRequestCount = NotificationHelper::departmentHeadUnreadCount('new_employee_request');
$myRequestUpdateCount = NotificationHelper::departmentHeadUnreadCount('request_status_update');
$deptHead = Auth::guard('department_head')->user();
@endphp

<div class="sidebar">
    <!-- Header -->
    <div class="sidebar-user-panel">
        <div class="user-panel-content">
            <div class="user-avatar-box">
                @php
                    $profileRoute = route('department.profile');
                    
                    // Avatar Logic
                    $userImage = $deptHead->profile_photo;
                    $imageUrl = "https://ui-avatars.com/api/?name=".urlencode($deptHead->name ?? 'User')."&background=facc15&color=1e293b&size=128";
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
                <h4 class="user-name-text">{{ $deptHead->name ?? 'Department Head' }}</h4>
                <p class="user-role-text">{{ __('message.department_head') }}</p>
            </div>
        </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="sidebar-nav">
        <ul class="menu-list">

            <!-- Dashboard -->
            <li>
                <a href="{{ route('department.dashboard') }}"
                   class="menu-link {{ request()->routeIs('department.dashboard') ? 'active' : '' }}">
                    <i class="zmdi zmdi-home"></i>
                    <span>{{ __('message.dashboard') }}</span>
                </a>
            </li>

            <!-- My Requests -->
            <li>
                <a href="{{ route('department.my_requests') }}"
                   class="menu-link {{ request()->routeIs('department.my_requests') ? 'active' : '' }}">
                    <i class="zmdi zmdi-file-text"></i>
                    <span>{{ __('message.my_requests') }}</span>
                    @if(isset($myRequestUpdateCount) && $myRequestUpdateCount > 0)
                        <span class="badge">{{ $myRequestUpdateCount }}</span>
                    @endif
                </a>
            </li>

            <!-- New Request -->
            @if(Auth::guard('department_head')->user()->can('create_vehicle_req'))
            <li>
                <a href="{{ route('department.request.create') }}"
                   class="menu-link menu-link-special {{ request()->routeIs('department.request.create') ? 'active' : '' }}">
                    <i class="zmdi zmdi-plus-circle"></i>
                    <span>{{ __('message.new_request') }}</span>
                </a>
            </li>
            @endif

            <!-- Available Vehicle -->
            @if(Auth::guard('department_head')->user()->can('view_available_cars'))
            <li>
                <a href="{{ route('department.available_cars') }}"
                   class="menu-link {{ request()->routeIs('department.available_cars') ? 'active' : '' }}">
                    <i class="zmdi zmdi-car"></i>
                    <span>{{ __('message.available_vehicle') ?? 'Available Vehicle' }}</span>
                </a>
            </li>
            @endif

            <!-- Employee Requests -->
            <li>
                <a href="{{ route('department.requests') }}"
                   class="menu-link {{ request()->routeIs('department.requests') ? 'active' : '' }}">
                    <i class="zmdi zmdi-notifications"></i>
                    <span>{{ __('message.employee_requests') ?? 'Employee Requests' }}</span>
                    @if(isset($employeeRequestCount) && $employeeRequestCount > 0)
                        <span class="badge">{{ $employeeRequestCount }}</span>
                    @endif
                </a>
            </li>

            <!-- Employees Dropdown -->
            <li class="sidebar-dropdown {{ request()->routeIs('department.employees.*') || request()->routeIs('department.roles.*') || request()->routeIs('department.staff.*') ? 'open' : '' }}">
                <a href="#" class="menu-link dropdown-toggle">
                    <i class="zmdi zmdi-accounts-list-alt"></i>
                    <span>{{ __('message.employees') ?? 'Employees' }}</span>
                    <i class="zmdi zmdi-chevron-down dropdown-icon"></i>
                </a>
                <ul class="submenu">
                    <li><a href="{{ route('department.employees.index') }}" class="submenu-link {{ request()->routeIs('department.employees.*') ? 'active' : '' }}"><i class="zmdi zmdi-accounts"></i> {{ __('message.view_employees') }}</a></li>
                    <li><a href="{{ route('department.roles.index') }}" class="submenu-link {{ request()->routeIs('department.roles.*') ? 'active' : '' }}"><i class="zmdi zmdi-key"></i> {{ __('message.roles') }}</a></li>
                    <li><a href="{{ route('department.staff.index') }}" class="submenu-link {{ request()->routeIs('department.staff.*') ? 'active' : '' }}"><i class="zmdi zmdi-account-box"></i> {{ __('message.staff') }}</a></li>
                </ul>
            </li>

            <!-- Reports -->
            <li>
                <a href="{{ route('department.reports.index') }}"
                   class="menu-link {{ request()->routeIs('department.reports.*') ? 'active' : '' }}">
                    <i class="zmdi zmdi-chart"></i>
                    <span>{{ __('message.reports') }}</span>
                </a>
            </li>

            <!-- Complaints -->
            @if(Auth::guard('department_head')->user()->can('view_department_complaints'))
            <li>
                <a href="{{ route('department.complaints.index') }}"
                   class="menu-link {{ request()->routeIs('department.complaints.*') ? 'active' : '' }}">
                    <i class="zmdi zmdi-alert-circle-o"></i>
                    <span>{{ __('message.complaints') }}</span>
                </a>
            </li>
            @endif

            <!-- Profile -->
            <li>
                <a href="{{ route('department.profile') }}"
                   class="menu-link {{ request()->routeIs('department.profile') ? 'active' : '' }}">
                    <i class="zmdi zmdi-account"></i>
                    <span>{{ __('message.profile') ?? 'Profile' }}</span>
                </a>
            </li>

            <li class="menu-divider"></li>

        </ul>

        <!-- Logout Section -->
        <div class="logout-section">
            <form method="POST" action="{{ route('company.logout', ['company_name' => Auth::guard('department_head')->user()->company_name]) }}" id="logout-side-form">
                @csrf
                <button type="submit" class="logout-link">
                    <i class="zmdi zmdi-power"></i>
                    <span>{{ __('message.logout') }}</span>
                </button>
            </form>
        </div>
    </nav>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Dropdown Toggle
        const dropdownToggles = document.querySelectorAll('.dropdown-toggle');
        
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
                link.style.color = '#facc15';
                // Open parent dropdown
                link.closest('.sidebar-dropdown').classList.add('open');
            }
        });
    });
</script>

