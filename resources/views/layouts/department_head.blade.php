<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=Edge" />
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport" />
    <meta name="description" content="Department Head Dashboard" />
    <title>@yield('title') - Department Head</title>
    <link rel="icon" href="favicon.ico" type="image/x-icon" />
    
    <!-- Stylesheets -->
    <link rel="stylesheet" href="/Smart/Admin/assets/plugins/bootstrap/css/bootstrap.min.css" />
    <link rel="stylesheet" href="/Smart/Admin/assets/plugins/jvectormap/jquery-jvectormap-2.0.3.min.css" />
    <link rel="stylesheet" href="/Smart/Admin/assets/plugins/charts-c3/plugin.css" />
    <link rel="stylesheet" href="/Smart/Admin/assets/plugins/morrisjs/morris.min.css" />
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <!-- Material Design Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/material-design-iconic-font/2.2.0/css/material-design-iconic-font.min.css" />
    
    <!-- Main CSS -->
    <link rel="stylesheet" href="/Smart/Admin/assets/css/style.min.css" />
    <link rel="stylesheet" href="{{ asset('css/admin_custom.css') }}?v={{ time() }}" />
    <link rel="stylesheet" href="{{ asset('css/datatable_custom.css') }}?v=1" />
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=Lato:wght@400;700&family=Montserrat:wght@400;500;600;700&family=Open+Sans:wght@400;500;600;700&family=Oswald:wght@400;500;600&family=Poppins:wght@400;500;600;700&family=Raleway:wght@400;500;600;700&family=Roboto:wght@400;500;700&family=Ubuntu:wght@400;500;700&display=block" rel="stylesheet">
    
    <!-- Ethiopian Datepicker & Material DateTimePicker -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/arefathi/AmharicDatepickerCalendar@master/css/jquery.calendars.picker.css">
    <link rel="stylesheet" href="/Smart/Admin/assets/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" />
    
    @yield('css')
    @include('layouts.partials._theme_boot', ['themeRole' => 'department_head'])
</head>

<body class="theme-blush" data-role="department_head">
<script>window.__vmsPaint && window.__vmsPaint();</script>
    
    <!-- Page Loader --> <!-- Removed to match admin optimization -->

    <!-- Mobile Menu Toggle Removed -->

    <!-- Overlay -->
    <div class="overlay" id="sidebarOverlay"></div>

    <!-- Global Shared Settings Panel -->
    @include('layouts.partials._settings_panel')

    <!-- New Universal Header -->
    @include('layouts.partials._general_header')

    <div class="page-container">
        <!-- Left Sidebar (Navigation) -->
        @include('layouts.partials.department_head._sidebar')

        <!-- Main Content -->
        <section class="content">
            <!-- Breadcrumb / Sub-Header Bar -->
            <div class="sub-header-bar">
                <div class="sub-header-left">
                    <h4 class="page-title-main">@yield('title', 'Dashboard')</h4>
                    <i class="fas fa-chevron-right bc-sep"></i>
                    <div class="vms-breadcrumb">
                        <a href="{{ route('department.dashboard') }}" class="bc-home">{{ __('message.home') }}</a>
                        <i class="fas fa-chevron-right bc-sep"></i>
                        @yield('breadcrumb')
                        @if(!View::hasSection('breadcrumb'))
                            <span class="bc-active">{{ __('message.dashboard') }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="vms-page-container">
            @yield('content')
            </div>
            @include('layouts.partials._shell_footer')
        </section>
    </div>

    <!-- JavaScript Libraries -->
    <script src="/Smart/Admin/assets/bundles/libscripts.bundle.js"></script>
    <script src="/Smart/Admin/assets/bundles/vendorscripts.bundle.js"></script>
    <script src="/Smart/Admin/assets/bundles/mainscripts.bundle.js"></script>
    
    <!-- Datepicker Scripts -->
    <script src="https://cdn.jsdelivr.net/gh/arefathi/AmharicDatepickerCalendar@master/js/jquery.calendars.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/arefathi/AmharicDatepickerCalendar@master/js/jquery.calendars.plus.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/arefathi/AmharicDatepickerCalendar@master/js/jquery.calendars.picker.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/arefathi/AmharicDatepickerCalendar@master/js/jquery.calendars.ethiopian.js"></script>
    <script src="/Smart/Admin/assets/plugins/momentjs/moment.js"></script>
    <script src="/Smart/Admin/assets/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>

    @yield('javascript')
    
    <style>
        /* Global Content Layout Spacing - Matching Employee (310px = 280px sidebar + 30px gap) */
        section.content {
            margin-left: 310px !important; 
            margin-right: 15px !important;
            margin-top: 75px !important; /* Header Height (60px) + 15px gap */
            padding: 25px !important;
            background: #ffffff !important;
            min-height: 100vh;
            border-radius: 20px 20px 0 0;
            box-shadow: 0 10px 40px rgba(0,0,0,0.03);
            transition: margin-left 0.3s ease;
        }

        @media (max-width: 991px) {
            section.content { margin-left: 0 !important; }
        }

        .sidebar {
            top: 60px !important;
            bottom: 0 !important;
            height: auto !important;
        }

        /* Page Header - Premium Dark Slate & Gold Theme */
        .block-header {
            background: linear-gradient(135deg, #0f172a 0%, #334155 100%);
            padding: 25px 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 8px 25px rgba(15, 23, 42, 0.2);
            border-left: 5px solid #facc15;
            overflow: visible !important;
        }

        .block-header h2 {
            color: #ffffff !important;
            font-weight: 700;
            margin: 0;
            font-size: 24px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .block-header .breadcrumb {
            background: transparent;
            padding: 0;
            margin: 8px 0 0 0;
        }

        .block-header .breadcrumb-item {
            color: #94a3b8;
        }

        .block-header .breadcrumb-item a {
            color: #cbd5e1;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .block-header .breadcrumb-item a:hover {
            color: #facc15;
        }

        .block-header .breadcrumb-item.active {
            color: #facc15;
            font-weight: 600;
        }
    </style>
    <!-- Mobile Sidebar Script -->
    <script>
        // Mobile Sidebar Toggle
        var mobileMenuToggle = document.getElementById('mobileMenuToggle');
        var sidebar = document.querySelector('.sidebar'); // Assuming standard sidebar class
        if (!sidebar) sidebar = document.querySelector('aside'); // Fallback

        var overlay = document.getElementById('sidebarOverlay');

        if (mobileMenuToggle && sidebar && overlay) {
            mobileMenuToggle.addEventListener('click', function() {
                sidebar.classList.toggle('open');
                if (sidebar.classList.contains('open')) {
                    // Start overlay animation
                    overlay.style.display = 'block';
                    setTimeout(() => overlay.classList.add('active'), 10);
                    mobileMenuToggle.classList.add('active');
                    sidebar.style.left = '0'; // Ensure it slides in
                } else {
                    sidebar.classList.remove('open');
                    overlay.classList.remove('active');
                    setTimeout(() => overlay.style.display = 'none', 300);
                    mobileMenuToggle.classList.remove('active');
                     sidebar.style.left = '-280px'; // Hide
                }
            });

            overlay.addEventListener('click', function() {
                sidebar.classList.remove('open');
                overlay.classList.remove('active');
                setTimeout(() => overlay.style.display = 'none', 300);
                mobileMenuToggle.classList.remove('active');
                sidebar.style.left = '-280px';
            });
        }
    </script>
    @include('admin.partials._datatable_export')
    @include('layouts.partials.trip_alarm')
@include('layouts.partials._prevent_back_after_logout')
</body>
</html>
