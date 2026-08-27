<!DOCTYPE html>
<html class="no-js" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=Edge" />
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport" />
    <meta name="description" content="Responsive Bootstrap 4 and web Application ui kit." />
    <title>@yield('title')</title>
    <link rel="icon" href="favicon.ico" type="image/x-icon" />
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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lato:wght@400;700&family=Montserrat:wght@400;500;600;700&family=Open+Sans:wght@400;500;600;700&family=Oswald:wght@400;500;600&family=Poppins:wght@400;500;600;700&family=Raleway:wght@400;500;600;700&family=Roboto:wght@400;500;700&family=Ubuntu:wght@400;500;700&display=swap" rel="stylesheet">
    
    @yield('css')
    <link rel="stylesheet" href="/Smart/Admin/assets/css/style.min.css" />
    <link rel="stylesheet" href="{{ asset('css/admin_custom.css') }}?v=2" />
    <link rel="stylesheet" href="{{ asset('css/datatable_custom.css') }}?v=2" />
    @stack('css')
    <style>
        /* Shared CSS governs the layout - manual margins removed to prevent double-shifting */
        body {
            font-family: 'Inter', sans-serif !important;
        }
    </style>
</head>

<body class="theme-blush" data-role="super">
    <!-- Page Loader (Disabled) -->
    <!-- <div class="page-loader-wrapper"> ... </div> -->

    <!-- Overlay For Sidebars -->
    <div class="overlay"></div>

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

    <!-- Global Shared Settings Panel -->
    @include('layouts.partials._settings_panel')

    <!-- New Premium Header -->
    @include('layouts.partials.super._header')

    <div class="page-container">
        <!-- Left Sidebar -->
        @include('layouts.partials.super._sidebar')

        <!-- Sidebar Overlay for Mobile -->
        <div class="sidebar-overlay" onclick="document.body.classList.add('sidebar-closed'); document.body.classList.remove('sidebar-open'); document.getElementById('sidebarToggle')?.classList.remove('active');"></div>

        <!-- Main Content -->
        <section class="content">
            <!-- Page Content -->
            @yield('content')
        </section>
    </div>

    <!-- Core JavaScript -->
    <script src="/Smart/Admin/assets/bundles/libscripts.bundle.js"></script>
    <script src="/Smart/Admin/assets/bundles/vendorscripts.bundle.js"></script>
    <script src="/Smart/Admin/assets/bundles/mainscripts.bundle.js"></script>

    @yield('javascript')

    <style>
        /* Super Admin Layout Overrides - Ensure proper spacing */
        body {
            font-family: 'Inter', sans-serif !important;
            padding-top: 0 !important;
            margin: 0 !important;
            transition: all 0.3s ease;
        }
        
        /* Force correct positioning for super admin */
        section.content {
            margin-top: 70px !important;
            margin-left: 280px !important;
            padding: 20px !important;
            min-height: calc(100vh - 70px) !important;
            position: relative !important;
            z-index: 1 !important;
            background: #f9fafb !important;
            transition: all 0.3s ease;
        }
        
        .sidebar {
            top: 70px !important;
            position: fixed !important;
            left: 0 !important;
            width: 280px !important;
            z-index: 999 !important;
            height: calc(100vh - 70px) !important;
            overflow-y: auto;
            transition: transform 0.3s ease;
        }
        
        .page-container {
            margin: 0 !important;
            padding: 0 !important;
        }
        
        /* Sidebar States */
        body.sidebar-mobile section.content {
            margin-left: 0 !important;
        }

        body.sidebar-mobile .sidebar {
            transform: translateX(-100%);
        }

        body.sidebar-mobile.sidebar-open .sidebar {
            transform: translateX(0);
        }

        body.sidebar-mobile.sidebar-closed .sidebar {
            transform: translateX(-100%);
        }

        /* Desktop: Always show sidebar */
        @media (min-width: 1200px) {
            body.sidebar-closed section.content {
                margin-left: 0 !important;
            }

            body.sidebar-closed .sidebar {
                transform: translateX(-100%);
            }

            body:not(.sidebar-closed) section.content {
                margin-left: 280px !important;
            }

            body:not(.sidebar-closed) .sidebar {
                transform: translateX(0);
            }
        }
        
        /* Mobile responsive */
        @media (max-width: 1199px) {
            section.content {
                margin-left: 0 !important;
            }

            .sidebar {
                transform: translateX(-100%);
                box-shadow: 5px 0 15px rgba(0,0,0,0.1);
            }
        }
        
        /* Overlay for mobile */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 998;
        }

        @media (max-width: 1199px) {
            body.sidebar-open .sidebar-overlay {
                display: block;
            }
        }
        
        /* Fix overlapping issues */
        .container-fluid {
            position: relative;
            z-index: 2;
        }
    </style>
    @stack('scripts')

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Global Table Quick Filter Logic
        const filterInput = document.getElementById('page-quick-filter');
        if (filterInput) {
            filterInput.addEventListener('keyup', function() {
                const value = this.value.toLowerCase();
                
                // 1. Filter Tables
                const tableRows = document.querySelectorAll('table tbody tr');
                tableRows.forEach(row => {
                    if (row.classList.contains('empty-state-row')) return;
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.indexOf(value) > -1 ? '' : 'none';
                });


// 2. Filter Cards (Bureaus, Reports, Dashboard, etc.)
                const cards = document.querySelectorAll('.card.project_widget, .card.info-box-2, .card.report-card');
                cards.forEach(card => {
                    const text = card.textContent.toLowerCase();
                    // Find the outermost col wrapper if it exists (for grid layouts)
                    const wrapper = card.closest('[class*="col-"]');
                    if (wrapper && !card.closest('.row.clearfix.mb-5')) { // Avoid filtering main dashboard stats if not desired, or include them
                        wrapper.style.display = text.indexOf(value) > -1 ? '' : 'none';
                    } else {
                        card.style.display = text.indexOf(value) > -1 ? '' : 'none';
                    }
                });
            });
        }
    });
    </script>
    @include('admin.partials._datatable_export')
    @include('layouts.partials.trip_alarm')
</body>
</html>