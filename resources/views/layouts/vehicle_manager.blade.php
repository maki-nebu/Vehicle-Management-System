<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=Edge" />
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport" />
    <meta name="description" content="Vehicle Manager Dashboard" />
    <title>@yield('title') - Vehicle Manager</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="favicon.ico" type="image/x-icon" />


    <!-- Stylesheets -->
    <link rel="stylesheet" href="/Smart/Admin/assets/plugins/bootstrap/css/bootstrap.min.css" />
    <link rel="stylesheet" href="/Smart/Admin/assets/css/style.min.css" />
    <link rel="stylesheet" href="{{ asset('css/admin_custom.css') }}?v={{ time() }}" />
    <link rel="stylesheet" href="{{ asset('css/datatable_custom.css') }}?v=1" />
    
    <!-- Modern Vehicle Manager Styles -->
    <link rel="stylesheet" href="{{ asset('css/vehicle_manager_modern.css') }}?v={{ time() }}" />
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lato:wght@400;700&family=Montserrat:wght@400;500;600;700&family=Open+Sans:wght@400;500;600;700&family=Oswald:wght@400;500;600&family=Poppins:wght@400;500;600;700&family=Raleway:wght@400;500;600;700&family=Roboto:wght@400;500;700&family=Ubuntu:wght@400;500;700&display=block" rel="stylesheet">
    
    @yield('css')
    @stack('css')
    
    <style>
        /* Shared CSS governs the layout - manual margins removed to prevent double-shifting */
        body {
            font-family: 'Inter', sans-serif !important;
        }

        /* CRITICAL LAYOUT OVERRIDE - Cannot be cached - Applied last */
        .sidebar {
            position: fixed !important;
            top: 60px !important;
            left: 0 !important;
            bottom: 0 !important;
            width: 280px !important;
            z-index: 1055 !important;
        }
        section.content {
            margin-left: 280px !important;
            margin-top: 60px !important;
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
    </style>
    @include('layouts.partials._theme_boot', ['themeRole' => 'vehicle-manager'])
</head>

<body class="theme-blush" data-role="vehicle-manager">
<script>window.__vmsPaint && window.__vmsPaint();</script>

    <!-- Mobile Menu Toggle Button Removed for Header Redesign -->

    <!-- Overlay For Sidebars -->
    <div class="overlay" id="sidebarOverlay"></div>

    <!-- Global Shared Settings Panel -->
    @include('layouts.partials._settings_panel')

    <!-- New Universal Header -->
    @include('layouts.partials._general_header')

    <div class="page-container">
        <!-- Left Sidebar -->
        @include('layouts.partials.vehicle_manager._sidebar')

        <!-- Main Content -->
        <section class="content">
            <!-- Breadcrumb / Sub-Header Bar -->
            <div class="sub-header-bar">
                <div class="sub-header-left">
                    <h4 class="page-title-main">@yield('title', 'Dashboard')</h4>
                    <i class="fas fa-chevron-right bc-sep"></i>
                    <div class="vms-breadcrumb">
                        <a href="{{ route('vehicle_manager.dashboard') }}" class="bc-home">{{ __('message.home') }}</a>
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

    <!-- JavaScript Libraries -->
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

    @include('admin.partials._datatable_export')
    @include('layouts.partials.trip_alarm')
@include('layouts.partials._prevent_back_after_logout')
</body>

</html>
