@php
    use Illuminate\Support\Facades\Auth;
    $employee = Auth::guard('employee')->user();
    $userImage = $employee?->profile_photo;
    $photoUrl = null;
    if ($userImage) {
        if (strlen($userImage) > 500) {
             $photoUrl = 'data:image/jpeg;base64,' . base64_encode($userImage);
        } else {
            if (Str::startsWith($userImage, ['http://', 'https://'])) {
                $photoUrl = $userImage;
            } elseif (Str::startsWith($userImage, ['img/', 'assets/', 'uploads/'])) {
                $photoUrl = asset($userImage);
            } elseif (Str::startsWith($userImage, 'storage/')) {
                $photoUrl = asset($userImage);
            } else {
                $photoUrl = asset('storage/' . $userImage);
            }
        }
    }
    $photo = $photoUrl ?: asset('images/default-user.png');
@endphp

<div class="sidebar">
    <div class="sidebar-user-panel">
        <div class="user-panel-content">
            <div class="user-avatar-box">
                <a href="{{ route('employee.profile') }}">
                    <img src="{{ $photo }}" class="user-avatar-img" alt="Employee">
                    <span class="status-dot"></span>
                </a>
            </div>
            <div class="user-info-box">
                <h4 class="user-name-text">{{ $employee?->name ?? 'Employee' }}</h4>
                <p class="user-role-text">{{ __('message.employee_portal') }}</p>
            </div>
        </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="sidebar-nav">
        <ul class="menu-list">

            <!-- Dashboard -->
            <li>
                <a href="{{ route('employee.dashboard') }}"
                   class="menu-link {{ request()->routeIs('employee.dashboard') ? 'active' : '' }}">
                     <i class="zmdi zmdi-home"></i>
                    <span>{{ __('message.dashboard') }}</span>
                </a>
            </li>

            <!-- My Requests -->
            <li>
                <a href="{{ route('employee.requests') }}"
                   class="menu-link {{ request()->routeIs('employee.requests') ? 'active' : '' }}">
                    <i class="zmdi zmdi-file-text"></i>
                    <span>{{ __('message.my_requests') }}</span>
                    @php
                        $unreadCount = \App\Helpers\NotificationHelper::employeeUnreadCount('request_status_update');
                    @endphp
                    @if($unreadCount > 0)
                        <span class="badge">{{ $unreadCount }}</span>
                    @endif
                </a>
            </li>

            <!-- New Request -->
            <li>
                <a href="{{ route('employee.requests.create') }}"
                   class="menu-link menu-link-special {{ request()->routeIs('employee.requests.create') ? 'active' : '' }}">
                    <i class="zmdi zmdi-plus-circle"></i>
                    <span>{{ __('message.new_request') }}</span>
                </a>
            </li>

            <!-- Available Vehicle -->
            <li>
                <a href="{{ route('employee.available_cars') }}"
                   class="menu-link {{ request()->routeIs('employee.available_cars') ? 'active' : '' }}">
                    <i class="zmdi zmdi-car"></i>
                    <span>{{ __('message.available_vehicle') ?? 'Available Vehicle' }}</span>
                </a>
            </li>

            <!-- Complaints -->
            <li>
                <a href="{{ route('employee.complaints.index') }}"
                   class="menu-link {{ request()->routeIs('employee.complaints.*') ? 'active' : '' }}">
                    <i class="zmdi zmdi-comments"></i>
                    <span>{{ __('message.complaints') }}</span>
                </a>
            </li>

            <!-- Reports -->
            <li>
                <a href="{{ route('employee.reports.index') }}"
                   class="menu-link {{ request()->routeIs('employee.reports.*') ? 'active' : '' }}">
                    <i class="zmdi zmdi-file-text"></i>
                    <span>{{ __('message.reports') }}</span>
                </a>
            </li>

            <!-- Profile -->
            <li>
                <a href="{{ route('employee.profile') }}"
                   class="menu-link {{ request()->routeIs('employee.profile') ? 'active' : '' }}">
                    <i class="zmdi zmdi-account"></i>
                    <span>{{ __('message.profile') }}</span>
                </a>
            </li>

            @if(Auth::guard('employee')->user()->is_fuel_manager)
                <!-- Fuel Requests -->
                <li class="header-divider text-muted small px-4 mb-2 mt-4 text-uppercase font-weight-bold" style="letter-spacing: 1px;">
                    {{ __('message.fuel_management') ?? 'Fuel Management' }}
                </li>
                <li>
                    <a href="{{ route('employee.fuel.assignments') }}"
                       class="menu-link {{ request()->routeIs('employee.fuel.assignments') ? 'active' : '' }}">
                        <i class="zmdi zmdi-assignment-check text-success"></i>
                        <span>{{ __('message.fuel_assignments') ?? 'Fuel Assignments' }}</span>
                    </a>
                </li>
            @endif

        </ul>

        <!-- Logout -->
        <div class="logout-section">
            <form method="POST" action="{{ route('company.logout') }}" id="logout-form">
                @csrf
                <button type="submit" class="logout-link">
                    <i class="zmdi zmdi-power"></i>
                    <span>{{ __('message.logout') }}</span>
                </button>
            </form>
        </div>
    </nav>
</div>

<style>
    .sidebar {
        width: 280px;
        background: #0f172a;
        color: #e2e8f0;
        height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        padding: 30px 22px;
        display: flex;
        flex-direction: column;
        box-shadow: 8px 0 30px rgba(0, 0, 0, 0.25);
        z-index: 999;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        overflow-y: auto;
    }

    /* Header */
    .sidebar-header {
        text-align: center;
        margin-bottom: 50px;
        padding: 0 12px;
    }

    .avatar-wrapper {
        margin-bottom: 20px;
    }

    .profile-photo {
        width: 110px; /* Matching Super Admin Size */
        height: 110px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid #facc15;
        padding: 4px;
        background: #fff;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
        transition: all 0.3s ease;
    }

    .profile-photo:hover {
        transform: scale(1.08);
        box-shadow: 0 15px 40px rgba(250, 204, 21, 0.3);
    }

    .employee-name {
        font-size: 22px; /* Matching Super Admin Size */
        font-weight: 700;
        color: #ffffff;
        margin: 15px 0 6px;
        letter-spacing: 0.5px;
    }

    .employee-role {
        font-size: 13.5px;
        color: #94a3b8;
        margin: 0;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 1.5px;
    }

    /* Menu */
    .menu-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .menu-link {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 15px 20px;
        color: #cbd5e1;
        text-decoration: none;
        border-radius: 14px;
        margin-bottom: 10px;
        transition: all 0.35s ease;
        font-size: 15.5px;
        font-weight: 500;
        position: relative;
        overflow: hidden;
    }

    .menu-link i {
        font-size: 23px;
        width: 28px;
        text-align: center;
        transition: all 0.3s ease;
    }

    /* Hover Effect */
    .menu-link:hover {
        background: rgba(250, 204, 21, 0.15);
        color: #facc15;
        transform: translateX(10px);
    }

    .menu-link:hover i {
        color: #facc15;
        transform: scale(1.2);
    }

    /* Active State - Standout Yellow with Black Text */
    .menu-link.active {
        background: linear-gradient(135deg, #facc15, #f59e0b) !important;
        color: #000000 !important;
        font-weight: 700;
        box-shadow: 0 8px 25px rgba(250, 204, 21, 0.4);
        transform: translateX(6px);
    }
    
    .menu-link.active i,
    .menu-link.active span {
        color: #000000 !important;
        transform: scale(1.1);
    }

    /* Left Accent Bar */
    .menu-link::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        width: 5px;
        height: 100%;
        background: #facc15;
        transform: scaleY(0);
        transition: transform 0.3s ease;
    }

    .menu-link:hover::before,
    .menu-link.active::before {
        transform: scaleY(1);
    }

    .menu-link.active::before {
        background: #000;
        width: 6px;
    }

    /* Logout Button - Red */
    .logout-section {
        margin-top: auto;
        padding-top: 28px;
        border-top: 1px solid #334155;
    }

    .logout-link {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 15px 20px;
        background: rgba(239, 68, 68, 0.15);
        border: 1px solid rgba(239, 68, 68, 0.3);
        color: #fca5a5;
        font-size: 15.5px;
        font-weight: 600;
        cursor: pointer;
        border-radius: 14px;
        transition: all 0.35s ease;
    }

    .logout-link:hover {
        background: #dc2626;
        color: white;
        transform: translateX(10px);
        border-color: #dc2626;
        box-shadow: 0 8px 25px rgba(220, 38, 38, 0.4);
    }

    .logout-link i {
        font-size: 23px;
    }

    .logout-link:hover i {
        transform: scale(1.2);
    }

    /* Scrollbar */
    .sidebar::-webkit-scrollbar-thumb {
        background: #475569;
        border-radius: 3px;
    }

    /* Special Highlight for New Request - Becomes yellow only when Active/Hovered */
    .menu-link-special {
        border: 1.5px dashed rgba(250, 204, 21, 0.4);
        margin-top: 10px;
        margin-bottom: 15px;
    }
    
    .menu-link-special i {
        color: #facc15 !important;
    }

    .menu-link-special:hover, 
    .menu-link-special.active {
        background: linear-gradient(135deg, #facc15, #f59e0b) !important;
        color: #000000 !important;
        border: 1.5px solid transparent;
        box-shadow: 0 6px 20px rgba(250, 204, 21, 0.4);
        transform: translateY(-2px) translateX(5px) !important;
    }

    .menu-link-special:hover i, 
    .menu-link-special.active i {
        color: #000000 !important;
    }
</style>
