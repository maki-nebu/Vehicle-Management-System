@php
    $display_setting = $global_setting ?? $setting;

    $h_url = route('root.home');
    $a_url = route('about');
    $c_url = route('contact');
    $l_url = route('login');

    // Dashboard URL logic - resolve actual dashboard per authenticated guard
    $dashboard_url = '#';
    $activeGuardLabel = '';
    $isSuperAdmin = Auth::guard('super_admin')->check();
    $isAdmin = Auth::guard('admin')->check();

    if ($isSuperAdmin) {
        $dashboard_url = route('super_admin.dashboard');
        $activeGuardLabel = 'SA';
    } elseif ($isAdmin) {
        $adminUser = Auth::guard('admin')->user();
        if ($adminUser && $adminUser->company_name) {
            $dashboard_url = route('admin.dashboard', ['company_name' => $adminUser->company_name]);
            $activeGuardLabel = 'A';
        }
    } else {
        $staffGuardRoutes = [
            'director' => 'director.dashboard',
            'department_head' => 'department.dashboard',
            'vehicle_manager' => 'vehicle_manager.dashboard',
            'driver' => 'driver.dashboard',
            'employee' => 'employee.dashboard',
            'fuel_actor' => 'fuel_actor.dashboard',
        ];
        foreach ($staffGuardRoutes as $guardName => $routeName) {
            if (Auth::guard($guardName)->check()) {
                $guardUser = Auth::guard($guardName)->user();
                if ($guardUser && !empty($guardUser->company_name) && \Illuminate\Support\Facades\Route::has($routeName)) {
                    $dashboard_url = route($routeName, ['company_name' => $guardUser->company_name]);
                    $activeGuardLabel = strtoupper(substr($guardName, 0, 1));
                    break;
                }
            }
        }
    }

    $isAnyAuthenticated = ($dashboard_url !== '#');
@endphp

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>@yield('title') | {{ (app()->getLocale() == 'am' && !empty($display_setting->siteTitle_am)) ? $display_setting->siteTitle_am : ($display_setting->siteTitle ?? 'VMS') }}</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="keywords" content="{{ (app()->getLocale() == 'am' && !empty($display_setting->keywords_am)) ? $display_setting->keywords_am : ($display_setting->keywords ?? '') }}">
    <meta name="description" content="{{ (app()->getLocale() == 'am' && !empty($display_setting->sitedescription_am)) ? $display_setting->sitedescription_am : ($display_setting->sitedescription ?? '') }}">

    <link rel="icon"
          href="{{ $display_setting->favicon
                ? asset('uploads/Setting/'.$display_setting->favicon)
                : asset('img/favicon.ico') }}">

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@600;700&family=Ubuntu:wght@400;500&family=Satisfy&display=swap" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('lib/animate/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('lib/owlcarousel/assets/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    
    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    
    <style>
        :root {
            --primary: #275449; /* Premium Brand Green */
            --secondary: #111111;
            --light: #F2F2F2;
            --dark: #000000;
        }

        body {
            font-family: 'Ubuntu', sans-serif;
            background-color: #ffffff;
            color: #333;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Barlow', sans-serif;
            font-weight: 700;
        }

        /* Top Bar */
        .hero-text h1 {
            font-size: 72px;
            color: #fff;
            line-height: 1.1;
            margin-bottom: 30px;
        }
        .hero-script-title {
            font-family: 'Satisfy', cursive !important;
            text-transform: none !important;
            font-weight: 400 !important;
            letter-spacing: 1px;
        }
        .top-bar {
            background-color: #ffffff;
            color: #555;
            font-size: 13px;
            padding: 10px 0;
            border-bottom: 1px solid #e2e8f0;
        }
        .top-bar a { color: #000; text-decoration: none; transition: 0.3s; }
        .top-bar a:hover { color: var(--primary); }

        /* Navbar */
        .navbar {
            background-color: var(--primary);
            padding: 15px 0;
            transition: 0.5s;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .navbar-brand strong {
            color: #fff;
            font-size: 26px;
            font-family: 'Satisfy', cursive !important;
            text-transform: none;
            font-weight: 400;
            letter-spacing: 1.5px;
            font-style: italic;
        }
        .navbar-nav .nav-link {
            color: #fff !important;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 14px;
            padding: 10px 20px !important;
            transition: 0.3s;
        }
        .navbar-nav .nav-link:hover {
            color: var(--brand-gold) !important;
        }
        .nav-login-btn {
            background: var(--primary);
            color: #fff !important;
            border-radius: 4px;
            margin-left: 15px;
        }

        /* Footer */
        .footer {
            background: #000;
            color: #999;
            border-top: 5px solid var(--primary);
        }
        .footer h4 { color: #fff; margin-bottom: 25px; }
    </style>

    @include('layouts.partials._theme_styles')
    @yield('css')
</head>

<body>

<!-- Top Bar -->
<div class="top-bar d-none d-lg-block">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-12">
                <span class="me-4"><i class="fa fa-phone-alt me-2 text-primary"></i> {{ $display_setting->phone ?? '+987 654 3210' }}</span>
                <span><i class="fa fa-envelope me-2 text-primary"></i> {{ $display_setting->emailInfo ?? 'admin@portal.com' }}</span>
            </div>
        </div>
    </div>
</div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg sticky-top p-0">
    <div class="container">
        <a href="{{ $h_url }}" class="navbar-brand d-flex align-items-center">
            @if(isset($display_setting->logo_white) && $display_setting->logo_white)
                <img src="{{ asset('uploads/Setting/'.$display_setting->logo_white) }}" alt="Logo" style="height: 45px; border-radius: 50%; object-fit: cover;" class="me-2">
            @elseif(isset($display_setting->logo_transparent) && $display_setting->logo_transparent)
                <img src="{{ asset('uploads/Setting/'.$display_setting->logo_transparent) }}" alt="Logo" style="height: 45px; width: 45px; border-radius: 50%; object-fit: cover;" class="me-2">
            @else
                <i class="fa fa-car-side fa-2x text-white me-2"></i>
            @endif
            <strong>{{ (app()->getLocale() == 'am' && !empty($display_setting->siteTitle_am)) ? $display_setting->siteTitle_am : ($display_setting->siteTitle ?? 'PORTAL') }}</strong>
        </a>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="fa fa-bars text-white"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto py-4 py-lg-0 align-items-center">
                <a href="{{ $h_url }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">{{ __('message.home') }}</a>
                <a href="{{ $a_url }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">{{ __('message.about') }}</a>
                <a href="{{ $c_url }}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">{{ __('message.contact') }}</a>

                <!-- Language Switcher -->
                @include('layouts.partials._language_dropdown')

               

                @if($isAnyAuthenticated)
                    <a href="{{ $dashboard_url }}" class="nav-link" id="dashboardLink">{{ __('message.dashboard') }}
                        @if(config('app.debug') && $activeGuardLabel)
                            <small style="font-size:10px;">({{ $activeGuardLabel }})</small>
                        @endif
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline" id="logoutForm">
                        @csrf
                        <button type="submit" class="nav-link text-danger bg-transparent border-0 ms-2">{{ __('message.logout') }}</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="nav-link nav-login-btn">{{ __('message.login') }}</a>
                    <a href="{{ route('request.form') }}" class="nav-link nav-login-btn ms-2 bg-success">{{ __('message.request_access') }}</a>
                @endif
            </div>
        </div>
    </div>
</nav>

@yield('content')
<!-- ===================== FOOTER START ===================== -->
<style>
    /* Cinematic Premium Footer Styles */
    .footer-cinematic {
        background: #000000 !important;
        border-top: 1px solid rgba(255,255,255,0.05);
        color: rgba(255,255,255,0.7);
        position: relative;
        margin-top: 0 !important;
        padding-top: 40px !important;
    }
    .footer-cinematic::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 2px;
        background: linear-gradient(to right, transparent, var(--brand-secondary), transparent);
        opacity: 0.5;
    }
    .footer-cinematic h4 {
        color: #ffffff;
        font-weight: 700;
        letter-spacing: 1px;
        position: relative;
        padding-bottom: 5px;
        margin-bottom: 25px;
    }
    .footer-cinematic h4::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 40px;
        height: 2px;
        background: var(--brand-secondary);
    }
    .footer-link-premium {
        color: rgba(255,255,255,0.6);
        transition: all 0.3s ease;
        display: block;
        margin-bottom: 12px;
        text-decoration: none;
    }
    .footer-link-premium:hover {
        color: white;
        padding-left: 10px;
    }
    .footer-icon-circle {
        width: 40px;
        height: 40px;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: white;
        transition: all 0.4s ease;
        text-decoration: none;
    }
    .footer-icon-circle:hover {
        background: var(--brand-secondary);
        color: #000 !important;
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }
    .copyright-bar {
        background: rgba(255,255,255,0.02);
        border-top: 1px solid rgba(255,255,255,0.05);
    }
    .hover-white:hover { color: #fff !important; }
    
    /* Force NO GAP between content and footer */
    main, section, .container-xxl { margin-bottom: 0 !important; }
</style>
<footer class="footer-cinematic mt-0">
    <div class="container-fluid py-5 px-lg-5">
        <div class="row g-5">
            <!-- Column 1: Contact -->
            <div class="col-lg-3 col-md-6">
                <h4 class="mb-4">{{ __('message.contact_info') }}</h4>
                <div class="d-flex align-items-start mb-3">
                    <i class="fa fa-map-marker-alt text-primary mt-1 me-3"></i>
                    <span class="small">{{ __('message.global_headquarters') }}</span>
                </div>
                <div class="d-flex align-items-center mb-3">
                    <i class="fa fa-phone-alt text-primary me-3"></i>
                    <span class="small">{{ $display_setting->phone ?? '+251 911 223 344' }}</span>
                </div>
                <div class="d-flex align-items-center mb-3">
                    <i class="fa fa-envelope text-primary me-3"></i>
                    <span class="small">{{ $display_setting->emailInfo ?? 'support@vms.gov' }}</span>
                </div>
                <div class="d-flex mt-4">
                    <a class="footer-icon-circle me-2" href="https://www.youtube.com/@ministryoftransportandlogi5137" target="_blank"><i class="fab fa-youtube"></i></a>
                    <a class="footer-icon-circle" href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <!-- Column 2: System Information -->
            <div class="col-lg-3 col-md-6">
                <h4 class="mb-4">{{ __('message.system_logistics') }}</h4>
                <div class="mb-4">
                    <h6 class="text-white mb-2 small fw-bold">{{ __('message.infrastructure') }}:</h6>
                    <p class="small opacity-75">
                        {{ app()->getLocale() == 'am' ? 'ማዕከላዊ የተሽከርካሪ አስተዳደር እና ቁጥጥር ስርዓት።' : 'Centralized fleet management and control system.' }}
                    </p>
                </div>
                <div>
                    <h6 class="text-white mb-2 small fw-bold">{{ __('message.live_monitoring') }}:</h6>
                    <p class="small opacity-75">
                        {{ app()->getLocale() == 'am' ? 'የቀጥታ ተሽከርካሪ ክትትል እና ሪፖርት።' : 'Real-time vehicle tracking and reporting.' }}
                    </p>
                </div>
            </div>

            <!-- Column 3: Sitemap -->
            <div class="col-lg-3 col-md-6">
                <h4 class="mb-4">{{ __('message.sitemap') }}</h4>
                <a class="footer-link-premium" href="{{ route('root.home') }}"><i class="fa fa-angle-right me-2 text-primary"></i>{{ __('message.home') }}</a>
                <a class="footer-link-premium" href="{{ route('about') }}"><i class="fa fa-angle-right me-2 text-primary"></i>{{ __('message.about_us') }}</a>
                <a class="footer-link-premium" href="{{ route('contact') }}"><i class="fa fa-angle-right me-2 text-primary"></i>{{ __('message.contact_us') }}</a>
            </div>

            <!-- Column 4: Platform -->
            <div class="col-lg-3 col-md-6">
                <h4 class="mb-4">{{ __('message.about_platform') }}</h4>
                <div class="d-flex align-items-center mb-3">
                    @if($display_setting && $display_setting->logo_footer)
                        <img src="{{ asset('uploads/Setting/'.$display_setting->logo_footer) }}" alt="Logo" style="width: 45px; height: 45px; object-fit: cover; border-radius: 50%;" class="me-3">
                    @else
                        <i class="fa fa-shield-alt fa-2x text-primary me-3"></i>
                    @endif
                    <h5 class="m-0 text-white fw-bold" style="font-family: 'Outfit', sans-serif !important; letter-spacing: 1.2px; text-transform: uppercase; font-weight: 500 !important;">{{ (app()->getLocale() == 'am' && !empty($display_setting->siteTitle_am)) ? $display_setting->siteTitle_am : ($display_setting->siteTitle ?? 'VMS PLATFORM') }}</h5>
                </div>
                <p class="small opacity-75">
                    {{ __('message.institutional_grade_desc') }}
                </p>
            </div>
        </div>
    </div>
    <div class="copyright-bar py-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0 small opaciy-75">
                    &copy; 2026 <span class="text-primary fw-bold" style="font-family: 'Outfit', sans-serif !important; font-weight: 500 !important;">{{ (app()->getLocale() == 'am' && !empty($display_setting->siteTitle_am)) ? $display_setting->siteTitle_am : ($display_setting->siteTitle ?? 'Vehicle Management System') }}</span>. All Rights Reserved.
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <div class="footer-menu small">
                        <a href="" class="text-decoration-none ms-3 hover-white" style="color: rgba(255,255,255,0.5);">{{ __('message.privacy_policy') }}</a>
                        <a href="" class="text-decoration-none ms-3 hover-white" style="color: rgba(255,255,255,0.5);">{{ __('message.terms') }}</a>
                        <a href="" class="text-decoration-none ms-3 hover-white" style="color: rgba(255,255,255,0.5);">Support</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- ===================== FOOTER END ===================== -->

<!-- SCRIPTS -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Toastr JS - Load before other scripts that might use it -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
    // Toastr Configuration
    toastr.options = {
        "closeButton": true,
        "debug": false,
        "newestOnTop": true,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "preventDuplicates": true,
        "onclick": null,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "5000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    };
</script>

<script src="{{ asset('lib/wow/wow.min.js') }}"></script>
<script src="{{ asset('lib/easing/easing.min.js') }}"></script>
<script src="{{ asset('lib/waypoints/waypoints.min.js') }}"></script>
<script src="{{ asset('lib/counterup/counterup.min.js') }}"></script>
<script src="{{ asset('lib/owlcarousel/owl.carousel.min.js') }}"></script>
<script src="{{ asset('lib/tempusdominus/js/moment.min.js') }}"></script>
<script src="{{ asset('lib/tempusdominus/js/moment-timezone.min.js') }}"></script>
<script src="{{ asset('lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js') }}"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>

<!-- Session Security: Prevent stale bfcache after logout -->
<script>
    window.addEventListener('pageshow', function(event) {
        if (event.persisted) {
            @if(!$isAnyAuthenticated)
                window.location.reload();
            @endif
        }
    });
</script>

<!-- Auto-refresh CSRF token to prevent 419 errors -->
<script>
    setInterval(function() {
        fetch('{{ route('root.home') }}', {
            method: 'GET',
            credentials: 'same-origin'
        }).then(response => response.text())
        .then(html => {
            // Extract new CSRF token from response
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const newToken = doc.querySelector('meta[name="csrf-token"]');
            if (newToken) {
                // Update all CSRF tokens on page
                document.querySelector('meta[name="csrf-token"]').setAttribute('content', newToken.content);
                document.querySelectorAll('input[name="_token"]').forEach(input => {
                    input.value = newToken.content;
                });
            }
        }).catch(err => console.log('CSRF refresh failed:', err));
    }, 1800000); // 30 minutes
</script>

@yield('script')

{{-- Toast Messages - Load at the end of every page --}}
@include('layouts.msg')

</body>
</html>
