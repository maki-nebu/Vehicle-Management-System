<!DOCTYPE html>
<html class="no-js" lang="en">


<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=Edge" />
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport" />
    <meta name="description" content="Responsive Bootstrap 4 and web Application ui kit." />
    <title>@yield('title') | {{ $setting->siteTitle ?? 'Vehicle Management System' }}</title>
    @if(isset($setting) && $setting->favicon)
        <link rel="icon" href="{{ asset('uploads/Setting/'.$setting->favicon) }}" type="image/x-icon" />
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon" />
    @endif
    <!-- Favicon-->
    <link rel="stylesheet" href="/Smart/Admin/assets/plugins/bootstrap/css/bootstrap.min.css" />
    <link rel="stylesheet" href="/Smart/Admin/assets/plugins/jvectormap/jquery-jvectormap-2.0.3.min.css" />
    <link rel="stylesheet" href="/Smart/Admin/assets/plugins/charts-c3/plugin.css" />

    <link rel="stylesheet" href="/Smart/Admin/assets/plugins/morrisjs/morris.min.css" />
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <!-- Google Fonts for Font Style Options (Expanded) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=Lato:wght@400;700&family=Montserrat:wght@400;500;600;700&family=Open+Sans:wght@400;500;600;700&family=Oswald:wght@400;500;600&family=Poppins:wght@400;500;600;700&family=Raleway:wght@400;500;600;700&family=Roboto:wght@400;500;700&family=Ubuntu:wght@400;500;700&display=block" rel="stylesheet">
    
    @yield('css')
    <link rel="stylesheet" href="/Smart/Admin/assets/css/style.min.css" />
    <link rel="stylesheet" href="{{ asset('css/admin_custom.css') }}?v={{ time() }}" />
    <link rel="stylesheet" href="{{ asset('css/datatable_custom.css') }}?v=2" />

    <!-- Ethiopian Datepicker & Material DateTimePicker -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/rabbiraa/ethiopian-datepicker@master/dist/ethiopian-datepicker.min.css">
    <!-- CRITICAL LAYOUT OVERRIDE - Cannot be cached - Applied last -->
    <style>
        .sidebar {
            position: fixed !important;
            top: 70px !important;
            left: 0 !important;
            bottom: 0 !important;
            width: 280px !important;
            z-index: 1055 !important;
        }
        section.content {
            margin-left: 280px !important;
            margin-top: 70px !important;
            margin-right: 0 !important;
            margin-bottom: 0 !important;
            padding: 0 !important;
            background: #f8fafc !important;
            border-radius: 0 !important;
            border: none !important;
            box-shadow: none !important;
        }
        .sub-header-bar {
            display: flex !important;
            align-items: center !important;
            padding: 0 25px !important;
            height: 60px !important;
            background: #fff !important;
            border-bottom: 2px solid #f1f5f9 !important;
            margin-bottom: 20px !important;
            width: 100% !important;
            box-sizing: border-box !important;
        }
        @media (max-width: 991px) {
            .sidebar { transform: translateX(-105%) !important; }
            .sidebar.open { transform: translateX(0) !important; }
            section.content { margin-left: 0 !important; width: 100% !important; }
            .sub-header-bar { height: auto !important; flex-wrap: wrap !important; padding: 10px 15px !important; }
        }
    </style>
    @include('layouts.partials._theme_boot', ['themeRole' => 'admin'])

</head>

<body class="theme-blush" data-role="admin">
<script>window.__vmsPaint && window.__vmsPaint();</script>
    <!-- Page Loader Removed -->

    <!-- Mobile Menu Toggle Button Removed for Header Redesign -->

    <!-- Overlay For Sidebars -->
    <div class="overlay" id="sidebarOverlay"></div>

    <!-- Main Search -->
    <div id="search">
        <button id="close" type="button" class="close btn btn-primary btn-icon btn-icon-mini btn-round">
            x
        </button>
        <form>
            <input type="search" value="" placeholder="Search..." />
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
    </div>

    {{-- Notifications and Settings moved to Header --}}
    {{-- @include('layouts.partials.admin._sidebar_right') --}}
    <!-- Global Shared Settings Panel -->
    @include('layouts.partials._settings_panel')

    <!-- New Header Partial -->
    @include('layouts.partials.admin._header')

    <div class="page-container">
        <!-- Left Sidebar -->
        @include('layouts.partials.admin._sidebar')

        <!-- Main Content -->
        <section class="content">
            <!-- Breadcrumb / Sub-Header Bar -->
            <div class="sub-header-bar">
                <div class="sub-header-left">
                    <h4 class="page-title-main">@yield('title', 'Dashboard')</h4>
                    <i class="fas fa-chevron-right bc-sep"></i>
                    <div class="vms-breadcrumb">
                        <a href="{{ route('admin.dashboard') }}" class="bc-home">{{ __('message.home') }}</a>
                        <i class="fas fa-chevron-right bc-sep"></i>
                        @yield('breadcrumb')
                        @if(!View::hasSection('breadcrumb'))
                            <span class="bc-active">{{ __('message.dashboard') }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Page Content -->
            <div class="vms-page-container">
            @yield('content')
            </div>
            @include('layouts.partials._shell_footer')
        </section>
    </div>

    <!-- Core JavaScript -->
    <script src="/Smart/Admin/assets/bundles/libscripts.bundle.js"></script>
    <script src="/Smart/Admin/assets/bundles/vendorscripts.bundle.js"></script>
    <script src="/Smart/Admin/assets/bundles/mainscripts.bundle.js"></script>
   
    @yield('javascript')

    <!-- Global script to disable Bootstrap Select on phone prefix -->
    <script>
        // Sidebar Toggle for Mobile & Desktop
        var sidebarToggle = document.getElementById('sidebarToggleBtn');
        var sidebar = document.querySelector('.sidebar');
        var mainWrapper = document.querySelector('.main-wrapper');
        var overlay = document.getElementById('sidebarOverlay');

        if (sidebarToggle && sidebar && overlay) {
            sidebarToggle.addEventListener('click', function() {
                sidebar.classList.toggle('open');
                overlay.classList.toggle('active');
            });

            overlay.addEventListener('click', function() {
                sidebar.classList.remove('open');
                overlay.classList.remove('active');
            });
        }

    </script>
    
    <!-- Ethiopian Datepicker & Material DateTimePicker -->
    <!-- Ethiopian Datepicker & Material DateTimePicker -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/arefathi/AmharicDatepickerCalendar@master/css/jquery.calendars.picker.css">
    <script src="https://cdn.jsdelivr.net/gh/arefathi/AmharicDatepickerCalendar@master/js/jquery.calendars.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/arefathi/AmharicDatepickerCalendar@master/js/jquery.calendars.plus.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/arefathi/AmharicDatepickerCalendar@master/js/jquery.calendars.picker.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/arefathi/AmharicDatepickerCalendar@master/js/jquery.calendars.ethiopian.js"></script>
    <script src="/Smart/Admin/assets/plugins/momentjs/moment.js"></script>
    <script src="/Smart/Admin/assets/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
    @include('admin.partials._datatable_export')
    @include('layouts.partials.trip_alarm')
@include('layouts.partials._prevent_back_after_logout')
</body>

</html>