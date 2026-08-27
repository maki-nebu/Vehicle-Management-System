@php
    $directorId = Auth::guard('director')->id();
    $pendingAssignments = \App\Models\VehicleRequest::where('director_id', $directorId)
        ->where('director_accepted', false)
        ->count();
@endphp

<div class="sidebar">
    <!-- Header -->
    <div class="sidebar-header">
        <div class="avatar-wrapper">
            <a href="{{ route('director.profile') }}">
                @if(Auth::guard('director')->user()->profile_photo)
                    @php
                        $userImage = Auth::guard('director')->user()->profile_photo;
                        $imageUrl = null;
                        if (strlen($userImage) > 500) {
                             $imageUrl = 'data:image/jpeg;base64,' . base64_encode($userImage);
                        } else {
                            if (Str::startsWith($userImage, ['http://', 'https://'])) {
                                $imageUrl = $userImage;
                            } elseif (Str::startsWith($userImage, ['img/', 'assets/', 'uploads/'])) {
                                $imageUrl = asset($userImage);
                            } elseif (Str::startsWith($userImage, 'storage/')) {
                                $imageUrl = asset($userImage);
                            } else {
                                $imageUrl = asset('storage/' . $userImage);
                            }
                        }
                    @endphp
                    <img src="{{ $imageUrl }}" alt="Profile Photo" class="profile-photo">
                @else
                    <img src="{{ asset('images/default-user.png') }}" alt="Profile Photo" class="profile-photo">
                @endif
            </a>
        </div>
        <h2 class="employee-name">{{ Auth::guard('director')->user()->director_name }}</h2>
        <p class="employee-role">{{ __('message.director') }}</p>
    </div>

    <!-- Navigation Menu -->
    <nav class="sidebar-nav">
        <ul class="menu-list">

            <!-- Dashboard -->
            <li>
                <a href="{{ route('director.dashboard') }}"
                   class="menu-link {{ request()->routeIs('director.dashboard') ? 'active' : '' }}">
                    <i class="zmdi zmdi-home"></i>
                    <span>{{ __('message.dashboard') }}</span>
                </a>
            </li>



            <!-- Card History -->
            <li>
                <a href="{{ route('director.fuel-cards.history') }}"
                   class="menu-link {{ request()->routeIs('director.fuel-cards.history') ? 'active' : '' }}">
                    <i class="zmdi zmdi-time-restore"></i>
                    <span>{{ __('message.fuel_card_history') ?? 'Card History' }}</span>
                </a>
            </li>

            <!-- Fuel Card Pickups -->
            @php
                $pendingFuelCards = \App\Models\FuelCardPickup::where('director_id', $directorId)
                    ->where('status', 'pending')
                    ->count();
            @endphp
            <li>
                <a href="{{ route('director.fuel-cards.index') }}"
                   class="{{ (request()->routeIs('director.fuel-cards.*') && !request()->routeIs('director.fuel-cards.history')) ? 'active' : '' }} menu-link">
                    <i class="zmdi zmdi-card"></i>
                    <span>{{ __('message.fuel_card_pickups') }}</span>
                    @if($pendingFuelCards > 0)
                        <span class="badge">{{ $pendingFuelCards }}</span>
                    @endif
                </a>
            </li>

            <!-- Complaints -->
            <li>
                <a href="{{ route('director.complaints.index') }}"
                   class="menu-link {{ request()->routeIs('director.complaints.*') ? 'active' : '' }}">
                    <i class="zmdi zmdi-comment-alert"></i>
                    <span>{{ __('message.complaints') }}</span>
                </a>
            </li>

            <!-- Reports -->
            <li>
                <a href="{{ route('director.reports.index') }}"
                   class="menu-link {{ request()->routeIs('director.reports.*') ? 'active' : '' }}">
                    <i class="zmdi zmdi-file-text"></i>
                    <span>{{ __('message.reports') }}</span>
                </a>
            </li>



            <!-- Profile -->
            <li>
                <a href="{{ route('director.profile') }}"
                   class="menu-link {{ request()->routeIs('director.profile') ? 'active' : '' }}">
                    <i class="zmdi zmdi-account"></i>
                    <span>{{ __('message.profile') }}</span>
                </a>
            </li>

        </ul>

        <!-- Logout -->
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
        z-index: 100;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        overflow-y: auto;
        pointer-events: auto;
        max-width: 280px;
    }

    /* Header */
    .sidebar-header {
        text-align: center;
        margin-bottom: 50px;
        padding: 0 12px;
    }

    .avatar-wrapper {
        margin-bottom: 18px;
    }

    .profile-photo {
        width: 96px;
        height: 96px;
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
        font-size: 21px;
        font-weight: 700;
        color: #ffffff;
        margin: 14px 0 6px;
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

    /* Active State - Gold */
    .menu-link.active {
        background: linear-gradient(135deg, #facc15, #f59e0b);
        color: #0f172a;
        font-weight: 700;
        box-shadow: 0 8px 25px rgba(250, 204, 21, 0.45);
        transform: translateX(6px);
    }

    .menu-link.active i {
        color: #0f172a;
        transform: scale(1.15);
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

    /* Badge Style */
    .badge {
        background: #ef4444;
        color: white;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        margin-left: auto;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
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
    .sidebar::-webkit-scrollbar {
        width: 6px;
    }
    .sidebar::-webkit-scrollbar-thumb {
        background: #334155;
        border-radius: 3px;
    }
</style>
