<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=Edge" />
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport" />
    <meta name="description" content="Fuel Actor Dashboard" />
    <title>@yield('title') - Fuel Management</title>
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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Open+Sans:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    @yield('css')
    <style>
        /* Global Content Layout Spacing - Matching Super Admin */
        section.content {
            margin-left: 295px !important; /* Sidebar Width (280px) + 15px gap */
            margin-right: 15px !important;
            margin-top: 15px !important;
            padding: 25px !important;
            background: #ffffff !important;
            min-height: 100vh;
            border-radius: 20px 20px 0 0;
            box-shadow: 0 10px 40px rgba(0,0,0,0.03);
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

        /* Fuel Actor Page Header - Plain White Theme */
        .block-header {
            background: transparent;
            padding: 15px 0;
            border-radius: 0;
            margin-bottom: 20px;
            box-shadow: none;
            border-left: none;
        }

        .block-header h2 {
            color: #1a1a1a !important;
            font-weight: 700;
            margin: 0;
            font-size: 26px;
            text-shadow: none;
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
            margin: 5px 0 0 0;
        }

        .block-header .breadcrumb-item {
            color: #64748b;
        }

        .block-header .breadcrumb-item a {
            color: #64748b;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .block-header .breadcrumb-item a:hover {
            color: #0f172a;
            text-decoration: underline;
        }

        .block-header .breadcrumb-item.active {
            color: #0f172a;
            font-weight: 600;
        }

        .block-header .breadcrumb-item + .breadcrumb-item::before {
            color: #cbd5e1;
        }
    </style>
</head>

<body class="theme-blush" data-role="fuel_actor">
    
    <!-- Overlay For Sidebars -->
    <div class="overlay"></div>

    <!-- Global Shared Settings Panel -->
    @include('layouts.partials._settings_panel')
    
    <!-- New Universal Header -->
    @include('layouts.partials._general_header')

    <!-- Left Sidebar -->
    @include('layouts.partials.fuel_actor._sidebar')

    <!-- Main Content -->
    <section class="content">
        @yield('content')
    </section>

    <!-- Core JavaScript -->
    <script src="/Smart/Admin/assets/bundles/libscripts.bundle.js"></script>
    <script src="/Smart/Admin/assets/bundles/vendorscripts.bundle.js"></script>
    <script src="/Smart/Admin/assets/bundles/mainscripts.bundle.js"></script>
    @yield('javascript')
    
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
</body>
</html>
