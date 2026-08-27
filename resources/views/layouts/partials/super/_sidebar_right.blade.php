@php
    $unreadCount = \App\Helpers\NotificationHelper::unreadCount();
    $genericNotifications = \App\Helpers\NotificationHelper::getUnreadNotifications(5);
    
    $reqCount = isset($pendingCompanyRequests) ? $pendingCompanyRequests->count() : 0;
    $compCount = isset($pendingComplaints) ? $pendingComplaints->count() : 0;
    $unrepliedReports = \App\Models\Report::whereNull('reply')->latest()->take(5)->get();
    $unrepliedReportsCount = \App\Models\Report::whereNull('reply')->count();
    $totalNotif = $reqCount + $compCount + $unrepliedReportsCount + ($unreadCount ?? 0);
@endphp

<div class="vms-right-sidebar">
    <div class="vms-right-icons">
        {{-- Branding/Logo Small --}}
        @if(isset($global_setting->logo_transparent) && $global_setting->logo_transparent)
        <div class="vms-right-item">
            <img src="{{ asset('uploads/Setting/'.$global_setting->logo_transparent) }}" alt="Logo" style="height: 25px; width: auto; opacity: 0.8;">
        </div>
        @endif

        {{-- Notifications --}}
        <div class="vms-right-item dropdown">
            <a href="javascript:void(0);" class="vms-right-link" id="vmsNotifToggle">
                <i class="fas fa-bell"></i>
                @if($totalNotif > 0)
                    <span class="vms-dot"></span>
                @endif
            </a>
            <div class="vms-right-dropdown" id="vmsNotifMenu">
                <div class="vms-dropdown-header">
                    Notifications <span class="vms-count-badge">{{ $totalNotif }}</span>
                </div>
                <div class="vms-dropdown-body">
                    {{-- Company Requests --}}
                    @if(isset($pendingCompanyRequests))
                        @foreach($pendingCompanyRequests as $request)
                            <a href="{{ route('super_admin.requests.index') }}" class="vms-dropdown-item">
                                <div class="vms-item-icon bg-orange-soft" style="background: #fff7ed; color: #f97316;">
                                    <i class="fas fa-building"></i>
                                </div>
                                <div class="vms-item-text">
                                    <p class="vms-item-title">{{ $request->company_name }}</p>
                                    <p class="vms-item-time">{{ $request->created_at->diffForHumans() }}</p>
                                </div>
                            </a>
                        @endforeach
                    @endif

                    {{-- Reports --}}
                    @if($unrepliedReports->count() > 0)
                        @foreach($unrepliedReports as $report)
                            <a href="{{ route('super_admin.reports.show', $report->company_name) }}" class="vms-dropdown-item">
                                <div class="vms-item-icon bg-green-soft" style="background: #f0fdf4; color: #10b981;">
                                    <i class="fas fa-file-contract"></i>
                                </div>
                                <div class="vms-item-text">
                                    <p class="vms-item-title">Report: {{ $report->reference_no }}</p>
                                    <p class="vms-item-time">{{ $report->created_at->diffForHumans() }}</p>
                                </div>
                            </a>
                        @endforeach
                    @endif

                    {{-- Generic --}}
                    @foreach($genericNotifications as $n)
                        <a href="{{ $n->type == 'trip_overdue' ? 'javascript:void(0);' : ($n->link ?? 'javascript:void(0);') }}" 
                           class="vms-dropdown-item {{ $n->type == 'trip_overdue' ? 'trip-overdue-notif' : '' }}" 
                           @if($n->type == 'trip_overdue') 
                             data-notif-id="{{ $n->id }}" 
                             data-trip='@json($n->data)' 
                           @endif>
                            <div class="vms-item-icon bg-blue-soft">
                                <i class="fas fa-info-circle"></i>
                            </div>
                            <div class="vms-item-text">
                                <p class="vms-item-title">{{ $n->title ?? 'System Alert' }}</p>
                                <p class="vms-item-time">{{ $n->created_at->diffForHumans() }}</p>
                            </div>
                        </a>
                    @endforeach

                    @if($totalNotif == 0)
                        <div class="vms-empty-notif">No new notifications</div>
                    @endif
                </div>
                <a href="{{ route('super_admin.complaints.index') }}" class="vms-dropdown-footer">View All</a>
            </div>
        </div>

        {{-- Language --}}
        <div class="vms-right-item dropdown">
            <a href="javascript:void(0);" class="vms-right-link" id="vmsLangToggle">
                <i class="fas fa-globe"></i>
            </a>
            <div class="vms-right-dropdown" id="vmsLangMenu">
                <div class="vms-dropdown-header">Language</div>
                <div class="vms-dropdown-body">
                    <a href="{{ route('locale.switch', 'en') }}" class="vms-dropdown-item">
                        <span class="vms-flag">🇺🇸</span> English
                    </a>
                    <a href="{{ route('locale.switch', 'am') }}" class="vms-dropdown-item">
                        <span class="vms-flag">🇪🇹</span> Amharic
                    </a>
                </div>
            </div>
        </div>

        {{-- Settings --}}
        <div class="vms-right-item">
            <a href="javascript:void(0);" class="vms-right-link" onclick="openSettingsSidebar();">
                <i class="fas fa-cog fa-spin-hover"></i>
            </a>
        </div>
    </div>
</div>

<style>
    .vms-right-sidebar {
        position: fixed;
        right: 0;
        top: 0;
        bottom: 0;
        width: 70px;
        background: #000000 !important;
        z-index: 1050; 
        border-left: 1px solid rgba(255,255,255,0.1);
        display: flex;
        flex-direction: column;
        align-items: center;
        padding-top: 25px;
    }

    .vms-right-icons {
        display: flex;
        flex-direction: column;
        gap: 25px;
        width: 100%;
        align-items: center;
    }

    .vms-right-item {
        position: relative;
        width: 100%;
        text-align: center;
    }

    .vms-right-link {
        color: #ffffff !important;
        font-size: 20px;
        text-decoration: none !important;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 50px;
        width: 100%;
        transition: background 0.3s;
    }

    .vms-right-link:hover {
        background: rgba(255,255,255,0.1);
    }

    .vms-dot {
        position: absolute;
        top: 12px;
        right: 22px;
        width: 8px;
        height: 8px;
        background: #ef4444;
        border-radius: 50%;
        border: 2px solid #000;
    }

    .vms-right-dropdown {
        display: none;
        position: absolute;
        right: 80px;
        top: 0;
        width: 300px;
        background: #ffffff !important;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        overflow: hidden;
        text-align: left;
        z-index: 1100;
        border: 1px solid #eee;
    }

    .vms-right-dropdown.show {
        display: block;
        animation: slideInRight 0.3s ease;
    }

    @keyframes slideInRight {
        from { transform: translateX(20px); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }

    .vms-dropdown-header {
        background: #f8fafc;
        padding: 15px 20px;
        color: #000000 !important;
        font-weight: 800;
        font-size: 14px;
        border-bottom: 1px solid #eee;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .vms-count-badge {
        background: #000;
        color: #fff;
        padding: 2px 8px;
        border-radius: 20px;
        font-size: 11px;
    }

    .vms-dropdown-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px 20px;
        text-decoration: none !important;
        color: #000000 !important;
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.2s;
        font-weight: 600;
    }

    .vms-dropdown-item:hover {
        background: #f8fafc;
    }

    .vms-item-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eff6ff;
        color: #3b82f6;
    }

    .vms-item-text p { margin: 0; }
    .vms-item-title { font-size: 13px; color: #000; }
    .vms-item-time { font-size: 11px; color: #94a3b8; }

    .vms-dropdown-footer {
        display: block;
        text-align: center;
        padding: 12px;
        background: #f8fafc;
        color: #000000 !important;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none !important;
    }

    .vms-empty-notif {
        padding: 30px;
        text-align: center;
        color: #94a3b8;
        font-size: 13px;
    }

    .fa-spin-hover:hover {
        animation: fa-spin 2s infinite linear;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const notifToggle = document.getElementById('vmsNotifToggle');
        const notifMenu = document.getElementById('vmsNotifMenu');
        const langToggle = document.getElementById('vmsLangToggle');
        const langMenu = document.getElementById('vmsLangMenu');

        if (notifToggle && notifMenu) {
            notifToggle.addEventListener('click', function(e) {
                e.preventDefault();
                notifMenu.classList.toggle('show');
                if(langMenu) langMenu.classList.remove('show');
            });
        }

        if (langToggle && langMenu) {
            langToggle.addEventListener('click', function(e) {
                e.preventDefault();
                langMenu.classList.toggle('show');
                if(notifMenu)notifMenu.classList.remove('show');
            });
        }

        document.addEventListener('click', function(e) {
            if (!e.target.closest('.vms-right-item')) {
                if(notifMenu)notifMenu.classList.remove('show');
                if(langMenu)langMenu.classList.remove('show');
            }
        });

        // Handle Trip Overdue Notification Click
        document.querySelectorAll('.trip-overdue-notif').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const notifId = this.getAttribute('data-notif-id');
                const tripData = JSON.parse(this.getAttribute('data-trip'));
                const readUrl = "{{ route('super_admin.notifications.read', ':id') }}".replace(':id', notifId);

                fetch(readUrl, {
                    method: 'GET',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                }).then(() => {
                    if (window.showTripDetails) {
                        window.showTripDetails(tripData);
                    } else {
                        window.location.href = readUrl;
                    }
                });
            });
        });
    });
</script>