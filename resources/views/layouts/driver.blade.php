<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=Edge" />
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport" />
    <meta name="description" content="Driver Dashboard" />
    <title>@yield('title') - Driver Panel</title>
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
    @yield('css')
    
    <style>
        /* Global Content Layout Spacing - Matching Super Admin */
        section.content {
            margin-left: 280px !important;
            margin-top: 70px !important;
            padding: 0 !important;
            background: #f8fafc !important;
            min-height: calc(100vh - 70px);
            border-top: none !important;
            transition: margin-left 0.3s ease;
        }
        
        /* Remove default Bootstrap gap inside the content */
        section.content .container-fluid {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        @media (max-width: 991px) {
            section.content { margin-left: 0 !important; }
        }

        /* Language Switcher Styles */
        .language-option {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            transition: all 0.3s ease;
            position: relative;
        }

        .language-option:hover {
            background: #f8fafc;
            transform: translateX(3px);
        }

        .language-option.active {
            background: #fffbeb;
            border-left: 3px solid #facc15;
        }

        .language-option .menu-info h4 {
            font-size: 14px;
            font-weight: 600;
            color: #0f172a;
            margin: 0;
        }

        .language-option .menu-info p {
            font-size: 12px;
            color: #64748b;
            margin: 0;
        }

        .language-option .zmdi-check {
            position: absolute;
            right: 15px;
            font-size: 18px;
        }

        .zmdi-globe {
            font-size: 20px;
        }
    </style>
    @include('layouts.partials._theme_boot', ['themeRole' => 'driver'])
</head>

<body class="theme-blush" data-role="driver">
<script>window.__vmsPaint && window.__vmsPaint();</script>
    
    <!-- Overlay For Sidebars -->
    <div class="overlay" style="display: none;"></div>

    <!-- Global Shared Settings Panel -->
    @include('layouts.partials._settings_panel')
    
    <!-- New Universal Header -->
    @include('layouts.partials._general_header')

    <!-- Left Sidebar -->
    @include('layouts.partials.driver._sidebar')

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
    @yield('js')
    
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
    @include('layouts.partials.trip_alarm')
    
    <style>
        /* Spacing Fix for Top Header */
        section.content {
            margin-top: 60px !important;
            min-height: calc(100vh - 60px) !important;
        }
        .sidebar {
            top: 60px !important;
            bottom: 0 !important;
            height: auto !important;
        }
    </style>
@include('layouts.partials._prevent_back_after_logout')
</body>
</html>
