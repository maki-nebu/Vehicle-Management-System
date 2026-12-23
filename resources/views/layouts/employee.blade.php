<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=Edge" />
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport" />
    <meta name="description" content="Employee Dashboard" />
    <title>@yield('title') - Employee</title>
    <link rel="icon" href="favicon.ico" type="image/x-icon" />

    <!-- Stylesheets -->
    <link rel="stylesheet" href="/Smart/Admin/assets/plugins/bootstrap/css/bootstrap.min.css" />
    <link rel="stylesheet" href="/Smart/Admin/assets/css/style.min.css" />
    <link rel="stylesheet" href="{{ asset('css/admin_custom.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/datatable_custom.css') }}?v=1" />
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <!-- Google Fonts for Font Style Options -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lato:wght@400;700&family=Montserrat:wght@400;500;600;700&family=Open+Sans:wght@400;500;600;700&family=Oswald:wght@400;500;600&family=Poppins:wght@400;500;600;700&family=Raleway:wght@400;500;600;700&family=Roboto:wght@400;500;700&family=Ubuntu:wght@400;500;700&display=block" rel="stylesheet">
    
    <!-- Material DateTimePicker -->
    <link rel="stylesheet" href="/Smart/Admin/assets/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" />
    
    @yield('css')
    @stack('css')
    
    <style>
        /* Global Content Layout Spacing - Matching Super Admin */
        section.content {
            margin-left: 280px !important;
            margin-right: 0 !important;
            margin-top: 70px !important;
            padding: 0 !important;
            background: #f8fafc !important;
            min-height: calc(100vh - 70px);
            border-radius: 0;
            box-shadow: none;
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

        /* Employee Page Header - Premium Dark Slate & Gold Theme */
        .block-header {
            background: linear-gradient(135deg, #0f172a 0%, #334155 100%);
            padding: 25px 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 8px 25px rgba(15, 23, 42, 0.2);
            border-left: 5px solid #facc15;
        }

        .block-header h2 {
            color: #ffffff !important;
            font-weight: 700;
            margin: 0;
            font-size: 24px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .block-header small {
            color: #94a3b8 !important;
            font-size: 13px;
            display: block;
            margin-top: 5px;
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
            text-decoration: underline;
        }

        .block-header .breadcrumb-item.active {
            color: #ffffff;
            font-weight: 600;
        }

        .block-header .breadcrumb-item + .breadcrumb-item::before {
            color: #475569;
        }
    </style>
    @include('layouts.partials._theme_boot', ['themeRole' => 'employee'])
</head>

<body class="theme-blush" data-role="employee">
<script>window.__vmsPaint && window.__vmsPaint();</script>

    <!-- Overlay For Sidebars -->
    <div class="overlay"></div>

    <!-- Global Shared Settings Panel -->
    @include('layouts.partials._settings_panel')
    
    <!-- New Universal Header -->
    @include('layouts.partials._general_header')

    <!-- Left Sidebar -->
    @include('layouts.partials.employee._sidebar')

    <!-- Main Content -->
    <section class="content">
        <div class="vms-page-container">
        @yield('content')
        </div>
        @include('layouts.partials._shell_footer')
    </section>

    <!-- JavaScript Libraries -->
    <script src="/Smart/Admin/assets/bundles/libscripts.bundle.js"></script>
    <script src="/Smart/Admin/assets/bundles/vendorscripts.bundle.js"></script>
    <script src="/Smart/Admin/assets/bundles/mainscripts.bundle.js"></script>

    <!-- Ethiopian Datepicker & Material DateTimePicker -->
    <!-- Ethiopian Datepicker & Material DateTimePicker -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/arefathi/AmharicDatepickerCalendar@master/css/jquery.calendars.picker.css">
    <script src="https://cdn.jsdelivr.net/gh/arefathi/AmharicDatepickerCalendar@master/js/jquery.calendars.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/arefathi/AmharicDatepickerCalendar@master/js/jquery.calendars.plus.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/arefathi/AmharicDatepickerCalendar@master/js/jquery.calendars.picker.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/arefathi/AmharicDatepickerCalendar@master/js/jquery.calendars.ethiopian.js"></script>
    <script src="/Smart/Admin/assets/plugins/momentjs/moment.js"></script>
    <script src="/Smart/Admin/assets/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>

    @yield('javascript')
    
    <style>
        .sidebar {
            top: 60px !important;
            bottom: 0 !important;
            height: auto !important;
        }
    </style>
@include('layouts.partials._prevent_back_after_logout')
</body>
</html>
