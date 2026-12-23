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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lato:wght@400;700&family=Montserrat:wght@400;500;600;700&family=Open+Sans:wght@400;500;600;700&family=Oswald:wght@400;500;600&family=Poppins:wght@400;500;600;700&family=Raleway:wght@400;500;600;700&family=Roboto:wght@400;500;700&family=Ubuntu:wght@400;500;700&family=Satisfy&display=swap" rel="stylesheet">
    
    @yield('css')
    <link rel="stylesheet" href="/Smart/Admin/assets/css/style.min.css" />
    <link rel="stylesheet" href="{{ asset('css/admin_custom.css') }}?v={{ time() }}" />
    <link rel="stylesheet" href="{{ asset('css/datatable_custom.css') }}?v=2" />
    @stack('css')
    
    <!-- CRITICAL LAYOUT OVERRIDE - Consistent with Admin -->
    <style>
        body {
            font-family: 'Inter', sans-serif !important;
        }
        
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
        @media (max-width: 991px) {
            .sidebar { transform: translateX(-105%) !important; }
            .sidebar.open { transform: translateX(0) !important; }
            section.content { margin-left: 0 !important; width: 100% !important; }
        }
        
        /* Only hide the specific logout-container that was causing issues */
        .logout-container:not(.sidebar .logout-container) {
            display: none !important;
        }
        
        /* Hide alerts */
        section.content > .alert {
            display: none !important;
        }
        
        .sub-header-bar {
            display: flex !important;
            align-items: center !important;
            justify-content: flex-start !important;
            padding: 0 25px !important;
            height: 60px !important;
            background: #fff !important;
            border-bottom: 2px solid #f1f5f9 !important;
            margin-bottom: 20px !important;
            width: 100% !important;
            box-sizing: border-box !important;
            visibility: visible !important;
            opacity: 1 !important;
        }
        
        .sub-header-left {
            display: flex !important;
            align-items: center;
            gap: 15px;
            visibility: visible !important;
        }
        
        .page-title-main {
            font-size: 16px;
            font-weight: 700;
            color: #1e222d;
            margin: 0;
            padding-right: 15px;
            display: inline-block !important;
        }
        
        .bc-sep {
            color: #cbd5e1;
            font-size: 10px;
            margin: 0 8px;
            display: inline-block !important;
        }
        
        .vms-breadcrumb {
            display: flex !important;
            align-items: center;
            gap: 4px;
            font-size: 13px;
        }
        
        .bc-home {
            color: #64748b;
            font-weight: 500;
            font-size: 13px;
            text-decoration: none;
            transition: color 0.2s;
            display: inline-block !important;
        }
        
        .bc-home:hover {
            color: #0f172a;
        }
        
        .bc-active {
            color: #1e222d;
            font-size: 13px;
            font-weight: 600;
            display: inline-block !important;
        }

        /* Uniform Super Admin Card & Table Styling (Consistent with Admin Directors) */
        section.content .card {
            border-radius: 20px !important;
            border: none !important;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04), 0 4px 8px rgba(0, 0, 0, 0.02) !important;
            background: #ffffff !important;
            margin-bottom: 25px !important;
        }

        section.content .card > .header {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            flex-wrap: wrap !important;
            gap: 15px !important;
        }

        section.content .card > .header h2 {
            display: flex !important;
            align-items: center !important;
            margin: 0 !important;
            font-size: 18px !important;
            color: #ffffff !important;
            line-height: 1.3 !important;
        }

        section.content .card > .header h2 strong {
            color: #facc15 !important;
            font-weight: 700 !important;
        }

        section.content .card > .header h2 small {
            display: block !important;
            color: rgba(255, 255, 255, 0.75) !important;
            font-size: 12.5px !important;
            font-weight: 400 !important;
            margin-top: 3px !important;
        }

        section.content .card > .header .header-icon {
            width: 45px !important;
            height: 45px !important;
            background: linear-gradient(135deg, #6366f1, #4338ca) !important;
            color: #ffffff !important;
            border-radius: 14px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            margin-right: 15px !important;
            font-size: 20px !important;
            box-shadow: 0 8px 15px rgba(99, 102, 241, 0.25) !important;
            flex-shrink: 0 !important;
            float: none !important;
        }

        section.content .card > .body {
            padding: 22px 25px !important;
        }

        section.content .card .table-responsive table.table {
            width: 100% !important;
            margin-bottom: 0 !important;
            border-collapse: separate !important;
            border-spacing: 0 10px !important;
        }

        section.content .card .table-responsive table.table thead th {
            background: #1e293b !important;
            color: #ffb300 !important;
            padding: 15px 16px !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            font-size: 11.5px !important;
            letter-spacing: 0.8px !important;
            border: none !important;
            vertical-align: middle !important;
            white-space: nowrap !important;
        }

        section.content .card .table-responsive table.table thead th:first-child {
            border-radius: 10px 0 0 10px !important;
        }

        section.content .card .table-responsive table.table thead th:last-child {
            border-radius: 0 10px 10px 0 !important;
        }

        section.content .card .table-responsive table.table tbody td {
            padding: 14px 16px !important;
            vertical-align: middle !important;
            font-size: 13.5px !important;
            color: #334155 !important;
            border-top: 1px solid #f1f5f9 !important;
            border-bottom: 1px solid #f1f5f9 !important;
            border-left: none !important;
            border-right: none !important;
        }

        section.content .card .table-responsive table.table tbody td:first-child {
            border-left: 1px solid #f1f5f9 !important;
            border-radius: 10px 0 0 10px !important;
        }

        section.content .card .table-responsive table.table tbody td:last-child {
            border-right: 1px solid #f1f5f9 !important;
            border-radius: 0 10px 10px 0 !important;
        }
    </style>
</head>

<body class="theme-blush" data-role="super">
    <!-- Page Loader (Disabled) -->
    <!-- <div class="page-loader-wrapper"> ... </div> -->

    <!-- NUCLEAR OPTION: Remove logout banner before page renders -->
    <style>
        /* Hide ALL potential logout banners */
        div[style*="background"] form[action*="logout"],
        div[style*="pink"] form[action*="logout"],
        .content > div:first-child:has(form[action*="logout"]),
        section.content > div:has(button:contains("Logout")),
        section.content > div:has(span:contains("Logout")) {
            display: none !important;
        }
    </style>
    
    <script>
    // Execute IMMEDIATELY before DOM is fully loaded
    (function() {
        const removeLogout = function() {
            const contentSection = document.querySelector('section.content');
            if (!contentSection) return;
            
            let removed = 0;
            // Get all direct children of content section  
            const children = Array.from(contentSection.children);
            children.forEach((child, index) => {
                const html = child.innerHTML || '';
                const text = child.textContent || '';
                const style = window.getComputedStyle(child);
                const bg = style.backgroundColor;
                const inlineStyle = child.getAttribute('style') || '';
                
                // Check if has pink background (rgb(255, 192, 203) or similar pink tones)
                const isPink = bg.includes('255, 192, 203') || 
                               bg.includes('255,192,203') ||
                               inlineStyle.toLowerCase().includes('pink') ||
                               inlineStyle.includes('rgb(255, 192, 203)') ||
                               inlineStyle.includes('#ffc0cb') ||
                               inlineStyle.includes('ffc0cb');
                
                // Check if contains logout
                const hasLogout = text.toLowerCase().includes('logout');
                
                // Skip sub-header-bar and welcome-banner
                if (child.classList.contains('sub-header-bar') || 
                    child.classList.contains('welcome-banner') ||
                    child.classList.contains('stat-grid-4') ||
                    child.tagName === 'H3' ||
                    child.tagName === 'STYLE' ||
                    child.tagName === 'SCRIPT') {
                    return;
                }
                
                // If it's pink OR has logout in a suspicious way
                if (isPink || (hasLogout && index < 5 && !child.classList.length)) {
                    console.log('🗑️ Removing element:', {
                        index: index,
                        isPink: isPink,
                        hasLogout: hasLogout,
                        classes: child.className,
                        bg: bg,
                        inlineStyle: inlineStyle,
                        text: text.substring(0, 50)
                    });
                    child.remove();
                    removed++;
                    return;
                }
            });
            
            if (removed > 0) {
                console.log(`✅ Removed ${removed} logout element(s)`);
            }
        };
        
        // Run as early as possible
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', removeLogout);
        } else {
            removeLogout();
        }
        
        // Keep checking aggressively
        const timers = [0, 10, 50, 100, 200, 300, 500, 750, 1000, 1500, 2000];
        timers.forEach(delay => setTimeout(removeLogout, delay));
        
        // Set up MutationObserver to catch elements added after page load
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                mutation.addedNodes.forEach(function(node) {
                    if (node.nodeType === 1 && node.parentElement && 
                        node.parentElement.tagName === 'SECTION' && 
                        node.parentElement.classList.contains('content')) {
                        const text = node.textContent || '';
                        if (text.toLowerCase().includes('logout')) {
                            console.log('🚫 MutationObserver caught logout element, removing:', node);
                            node.remove();
                        }
                    }
                });
            });
        });
        
        // Start observing when content section exists
        const startObserving = function() {
            const contentSection = document.querySelector('section.content');
            if (contentSection) {
                observer.observe(contentSection, { 
                    childList: true, 
                    subtree: false // Only watch direct children
                });
                console.log('👀 MutationObserver started watching content section');
            }
        };
        
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', startObserving);
        } else {
            startObserving();
        }
    })();
    </script>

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

    <!-- New Premium Header -->
    @include('layouts.partials.super._header')

    <div class="page-container">
        <!-- Left Sidebar -->
        @include('layouts.partials.super._sidebar')

        <!-- Main Content -->
        <section class="content">
            <!-- Breadcrumb / Sub-Header Bar -->
            <div class="sub-header-bar">
                <div class="sub-header-left">
                    <h4 class="page-title-main">@yield('title', 'Dashboard')</h4>
                    <i class="fas fa-chevron-right bc-sep"></i>
                    <div class="vms-breadcrumb">
                        <a href="{{ route('super_admin.dashboard') }}" class="bc-home">{{ __('message.home') }}</a>
                        <i class="fas fa-chevron-right bc-sep"></i>
                        @yield('breadcrumb')
                        @if(!View::hasSection('breadcrumb'))
                            <span class="bc-active">@yield('title', __('message.dashboard'))</span>
                        @endif
                    </div>
                </div>
                <div class="sub-header-right">
                    <!-- Optional: Add quick actions here -->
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
    @yield('scripts')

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
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var sidebar = document.querySelector('.sidebar');
        var left = document.querySelector('.header-left');
        if (!sidebar || !left || document.getElementById('vmsMenuToggle')) return;
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.id = 'vmsMenuToggle';
        btn.className = 'vms-menu-toggle';
        btn.setAttribute('aria-label', 'Open menu');
        btn.innerHTML = '<i class="fas fa-bars"></i>';
        btn.style.cssText = 'display:none;align-items:center;justify-content:center;width:40px;height:40px;margin-right:8px;border:0;border-radius:10px;background:#334155;color:#f8fafc;';
        left.insertBefore(btn, left.firstChild);
        var overlay = document.getElementById('sidebarOverlay') || document.querySelector('.overlay');
        function closeMenu() {
            sidebar.classList.remove('open');
            if (overlay) overlay.classList.remove('open');
        }
        btn.addEventListener('click', function () {
            sidebar.classList.toggle('open');
            if (overlay) overlay.classList.toggle('open');
        });
        if (overlay) overlay.addEventListener('click', closeMenu);
        var mq = window.matchMedia('(max-width: 991px)');
        function syncBtn() { btn.style.display = mq.matches ? 'inline-flex' : 'none'; if (!mq.matches) closeMenu(); }
        syncBtn();
        mq.addEventListener('change', syncBtn);
    });
    </script>
    @include('admin.partials._datatable_export')
    @include('layouts.partials.trip_alarm')
@include('layouts.partials._prevent_back_after_logout')
</body>
</html>