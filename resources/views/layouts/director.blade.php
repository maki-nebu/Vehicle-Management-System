<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=Edge" />
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport" />
    <meta name="description" content="Director Dashboard" />
    <title>@yield('title') - Director Panel</title>
    <link rel="icon" href="favicon.ico" type="image/x-icon" />
    
    <!-- Stylesheets -->
    <link rel="stylesheet" href="/Smart/Admin/assets/plugins/bootstrap/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/material-design-iconic-font/2.2.0/css/material-design-iconic-font.min.css" />
    <link rel="stylesheet" href="/Smart/Admin/assets/css/style.min.css" />
    <link rel="stylesheet" href="{{ asset('css/admin_custom.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/datatable_custom.css') }}?v=1" />

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <!-- Ethiopian Datepicker CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/rabbiraa/ethiopian-datepicker@master/dist/ethiopian-datepicker.min.css">
    
    <!-- Google Fonts for Font Style Options -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lato:wght@400;700&family=Montserrat:wght@400;500;600;700&family=Open+Sans:wght@400;500;600;700&family=Oswald:wght@400;500;600&family=Poppins:wght@400;500;600;700&family=Raleway:wght@400;500;600;700&family=Roboto:wght@400;500;700&family=Ubuntu:wght@400;500;700&display=block" rel="stylesheet">
    
    @yield('styles')
    
    <style>
        /* Global Content Layout Spacing */
        section.content {
            margin-left: 280px !important; /* Sidebar Width */
            margin-top: 70px !important;
            padding: 30px !important;
            background: #f8fafc !important; /* Standardized Light Background */
            min-height: calc(100vh - 60px) !important;
            transition: margin-left 0.3s ease;
        }

        @media (max-width: 991px) {
            section.content { margin-left: 0 !important; }
        }

        .sidebar {
            top: 60px !important;
            bottom: 0 !important;
            height: auto !important;
            width: 280px !important;
            background: #0f172a !important;
        }

        /* Standardized Block Header */
        .block-header {
            background: transparent;
            padding: 0 !important;
            margin-bottom: 25px !important;
            border-left: 5px solid #facc15;
            padding-left: 20px !important;
        }

        .block-header h2 {
            color: #000 !important;
            font-weight: 800;
            margin: 0;
            font-size: 26px;
        }

        .block-header small {
            color: #64748b !important;
            font-size: 14px;
            display: block;
            margin-top: 5px;
        }

        .block-header .breadcrumb {
            background: transparent;
            padding: 0;
            margin: 8px 0 0 0;
        }

        .block-header .breadcrumb-item, 
        .block-header .breadcrumb-item a {
            color: #94a3b8 !important;
            font-size: 13px;
        }

        .block-header .breadcrumb-item a:hover {
            color: #facc15 !important;
        }

        .block-header .breadcrumb-item.active {
            color: #facc15 !important;
            font-weight: 600;
        }
    </style>
    @include('layouts.partials._theme_boot', ['themeRole' => 'director'])
</head>

<body class="theme-blush" data-role="director">
<script>window.__vmsPaint && window.__vmsPaint();</script>
    
    <!-- Overlay For Sidebars -->
    <div class="overlay" style="display: none;"></div>

    <!-- Global Shared Settings Panel -->
    @include('layouts.partials._settings_panel')
    
    <!-- New Universal Header -->
    @include('layouts.partials._general_header')

    <!-- Left Sidebar -->
    @include('layouts.partials.director._sidebar')

    <!-- Main Content Wrapped in Section -->
    <section class="content">
        <div class="vms-page-container">
        @yield('content')
        </div>
        @include('layouts.partials._shell_footer')
    </section>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="/Smart/Admin/assets/bundles/libscripts.bundle.js"></script>
    <script src="/Smart/Admin/assets/bundles/vendorscripts.bundle.js"></script>
    <script src="/Smart/Admin/assets/bundles/mainscripts.bundle.js"></script>
    @yield('scripts')
    
    <script>
    // Override the form preventDefault to allow actual form submissions
    $(document).ready(function() {
        // Remove the global form submit prevention
        $('form').off('submit');
        
        // Only prevent the search form from submitting
        $('form#search-form, form[action="#"]').on('submit', function(e) {
            e.preventDefault();
            return false;
        });
    });
    </script>
    
    <!-- Ethiopian Datepicker JS -->
    <!-- Ethiopian Datepicker JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/arefathi/AmharicDatepickerCalendar@master/css/jquery.calendars.picker.css">
    <script src="https://cdn.jsdelivr.net/gh/arefathi/AmharicDatepickerCalendar@master/js/jquery.calendars.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/arefathi/AmharicDatepickerCalendar@master/js/jquery.calendars.plus.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/arefathi/AmharicDatepickerCalendar@master/js/jquery.calendars.picker.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/arefathi/AmharicDatepickerCalendar@master/js/jquery.calendars.ethiopian.js"></script>
    <script>
        $(document).ready(function() {
            if ($('.eth-datepicker').length > 0) {
                $('.eth-datepicker').calendarsPicker({
                    calendar: $.calendars.instance('ethiopian'),
                    dateFormat: "dd/mm/yyyy"
                });
            }
        });
    </script>
    @include('admin.partials._datatable_export')
    @include('layouts.partials.trip_alarm')
    

@include('layouts.partials._prevent_back_after_logout')
</body>
</html>

