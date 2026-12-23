@php
    $unreadCount = \App\Helpers\NotificationHelper::driverUnreadCount('trip_assigned');
    $notifications = \App\Helpers\NotificationHelper::getDriverUnreadNotifications(5);
@endphp

<div class="navbar-right navbar-custom bg-info">
    <ul class="navbar-nav">
        {{-- Language Switcher --}}
        @include('layouts.partials._language_dropdown')

        {{-- Notifications --}}
        <li class="nav-item dropdown">
            <a href="javascript:void(0);" class="nav-link dropdown-toggle" title="Notifications" data-toggle="dropdown" role="button">
                <i class="zmdi zmdi-notifications"></i>
                @if($unreadCount > 0)
                <div class="notify">
                    <span class="heartbit"></span>
                    <span class="point"></span>
                </div>
                @endif
            </a>
            <ul class="dropdown-menu slideUp2">
                <li class="header">Notifications</li>
                <li class="body">
                    <ul class="menu list-unstyled">
                        @forelse($notifications as $notif)
                        <li>
                            <a href="{{ route('notification.open', $notif->id) }}">
                                <div class="icon-circle bg-green">
                                    <i class="zmdi zmdi-car"></i>
                                </div>
                                <div class="menu-info">
                                    <h4>{{ $notif->message }}</h4>
                                    <p><i class="zmdi zmdi-time"></i> {{ $notif->created_at->diffForHumans() }}</p>
                                </div>
                            </a>
                        </li>
                        @empty
                        <li>
                            <a href="javascript:void(0);">
                                <div class="menu-info">
                                    <h4>No New Notifications</h4>
                                </div>
                            </a>
                        </li>
                        @endforelse
                    </ul>
                </li>
                <li class="footer">
                    <a href="{{ route('notifications.inbox') }}">View All</a>
                </li>
            </ul>
        </li>

        {{-- Settings --}}
        <li class="nav-item">
            <a href="javascript:void(0);" class="nav-link js-right-sidebar" title="Settings">
                <i class="zmdi zmdi-settings zmdi-hc-spin"></i>
            </a>
        </li>

        {{-- User Logout --}}
        <li class="nav-item">
            <a href="{{ route('company.logout') }}" 
               class="nav-link"
               onclick="event.preventDefault(); document.getElementById('logout-form-nav').submit();" 
               title="Sign Out">
                <i class="zmdi zmdi-power"></i>
            </a>
            <form id="logout-form-nav" action="{{ route('company.logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </li>
    </ul>
</div>
