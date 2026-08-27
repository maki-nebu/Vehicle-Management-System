<?php
    $display_setting = $setting;
    $params = ['company_name' => $company_name];

    $h_url = route('company.home', $params);
    $a_url = route('company.about', $params);
    $c_url = route('company.contact', $params);
    $l_url = route('company.login', $params);

    $dashboard_url = '#';
    if(Auth::guard('super_admin')->check()) $dashboard_url = route('super_admin.dashboard');
    elseif(Auth::guard('admin')->check()) $dashboard_url = route('admin.dashboard', ['company_name' => Auth::guard('admin')->user()->company_name]);
    elseif(Auth::guard('director')->check()) $dashboard_url = route('director.dashboard', $params);
    elseif(Auth::guard('employee')->check()) $dashboard_url = route('company.home', $params);
    elseif(Auth::guard('driver')->check()) $dashboard_url = route('driver.dashboard', $params);
    elseif(Auth::guard('department_head')->check()) $dashboard_url = route('department.dashboard', $params);

    elseif(Auth::guard('vehicle_manager')->check()) $dashboard_url = route('vehicle_manager.dashboard', $params);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title><?php echo $__env->yieldContent('title'); ?> | <?php echo e(strtoupper($company_name)); ?></title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
        $locale = app()->getLocale();
        $metaKeywords = ($locale == 'am' && $display_setting->keywords_am) ? $display_setting->keywords_am : ($display_setting->keywords ?? '');
        $metaDesc = ($locale == 'am' && $display_setting->sitedescription_am) ? $display_setting->sitedescription_am : ($display_setting->sitedescription ?? '');
    ?>
    <meta name="keywords" content="<?php echo e($metaKeywords); ?>">
    <meta name="description" content="<?php echo e($metaDesc); ?>">

    <link rel="icon"
          href="<?php echo e($display_setting->favicon
                ? asset('uploads/Setting/'.$display_setting->favicon)
                : asset('img/favicon.ico')); ?>">

    <!-- SAME CSS & FONTS (UNCHANGED) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@600;700&family=Ubuntu:wght@400;500&family=Dancing+Script:wght@400;600;700&display=swap" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo e(asset('lib/animate/animate.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('lib/owlcarousel/assets/owl.carousel.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('lib/owlcarousel/assets/owl.theme.default.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/bootstrap.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">

    <style>
        :root {
            /* Restoring Green Theme */
            --brand-green: #275449;
            --brand-green-rgb: 39, 84, 73;
            --brand-gold: #fcc05d; 
            --nav-bg: #275449; /* Green Background */
        }
        
        /* Wave Shape Divider */
        .custom-shape-divider-bottom-1689 {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            overflow: hidden;
            line-height: 0;
            transform: rotate(180deg);
            z-index: 2; 
        }

        .custom-shape-divider-bottom-1689 svg {
            position: relative;
            display: block;
            width: calc(100% + 1.3px);
            height: 150px;
            transform: rotateY(180deg);
        }

        .custom-shape-divider-bottom-1689 .shape-fill {
            fill: #FFFFFF;
        }

        /* Branding Text Color Fix */
        .brand-name {
            color: #ffffff !important;
        }

        /* Logo Circle Styles */
        .logo-circle-interface {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #facc15;
            background: #fff;
            padding: 2px;
            box-shadow: 0 4px 15px rgba(250, 204, 21, 0.3);
        }
        
        .logo-circle-footer-interface {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--brand-gold);
            background: #fff;
            padding: 2px;
        }

        body {
            font-family: 'Barlow', sans-serif; 
            overflow-x: hidden;
        }
        
        /* Navbar Styles Matches Screenshot */
        .navbar {
            padding: 0 !important;
            height: 80px; /* Specific height */
        }
        
        .navbar .nav-link {
            text-transform: uppercase;
            font-weight: 700;
            font-size: 13px;
            color: #fff !important;
            padding: 28px 18px !important;
            font-family: 'Inter', 'Segoe UI', 'Roboto', sans-serif;
            letter-spacing: 0.8px;
            transition: all 0.3s ease;
            font-style: normal;
        }
        
        .navbar .nav-link:hover, .navbar .nav-link.active {
            color: var(--brand-gold) !important;
        }

        /* Force Navbar Colors */
        nav.navbar {
            background-color: var(--brand-green) !important;
        }

        .navbar .nav-link {
            color: #ffffff !important;
        }

        .navbar .brand-name {
            color: #ffffff !important;
            font-family: 'Inter', 'Segoe UI', 'Roboto', sans-serif;
            font-weight: 600;
            letter-spacing: 0.5px;
            font-style: normal;
            font-size: 24px;
        }

        .navbar .dropdown-menu {
            background-color: var(--brand-green);
            border: 1px solid rgba(255,255,255,0.1);
        }

        .navbar .dropdown-item {
            color: #ffffff !important;
        }

        .navbar .dropdown-item:hover {
            background-color: rgba(255,255,255,0.1);
            color: var(--brand-gold) !important;
        }

        /* Navbar Buttons */
        .btn-navbar-login {
            border: 1px solid var(--brand-gold);
            color: var(--brand-gold) !important;
            transition: 0.3s;
        }

        .btn-navbar-login:hover {
            background-color: var(--brand-gold);
            color: #275449 !important;
        }
        
        .nav-contact-box {
            display: flex;
            align-items: center;
            background: rgba(0,0,0,0.2);
            padding: 5px 15px;
            margin-right: 15px;
            border-radius: 50px;
        }
        
        .nav-contact-icon {
            width: 35px;
            height: 35px;
            background: #a9d6c8;
            color: #275449;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            margin-right: 10px;
        }

        /* Premium Footer Redesign */
        footer.footer {
            background-color: #1a3c33 !important; /* Deep Green */
            color: #ffffff;
            font-family: 'Ubuntu', sans-serif;
            position: relative;
            overflow: hidden;
        }

        footer.footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(to right, var(--brand-gold), #e67e22, var(--brand-gold));
            z-index: 5;
        }

        .footer h4 {
            color: var(--brand-gold);
            font-family: 'Barlow', sans-serif;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 30px;
            font-size: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer h4::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 3px;
            background: var(--brand-gold);
            border-radius: 2px;
        }

        .footer p {
            color: rgba(255,255,255,0.7);
            line-height: 1.8;
            font-size: 15px;
        }

        .footer .contact-item {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            gap: 15px;
        }

        .footer .contact-item i {
            width: 35px;
            height: 35px;
            background: rgba(252, 192, 93, 0.15);
            color: var(--brand-gold);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            transition: 0.3s;
        }

        .footer .contact-item:hover i {
            background: var(--brand-gold);
            color: #1a3c33;
            transform: translateY(-3px);
        }

        .footer .btn-link {
            display: block;
            color: rgba(255,255,255,0.7) !important;
            text-decoration: none;
            margin-bottom: 12px;
            transition: 0.3s;
            font-size: 15px;
            padding: 0;
            border: none;
            background: none;
        }

        .footer .btn-link i {
            font-size: 10px;
            margin-right: 10px;
            color: var(--brand-gold);
        }

        .footer .btn-link:hover {
            color: var(--brand-gold) !important;
            padding-left: 8px;
        }

        .footer .btn-social {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.05);
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            transition: 0.3s;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .footer .btn-social:hover {
            background: var(--brand-gold);
            color: #1a3c33;
            transform: translateY(-5px);
            border-color: var(--brand-gold);
        }

        .footer-bottom {
            background: rgba(0,0,0,0.2);
            padding: 25px 0;
            margin-top: 50px;
            border-top: 1px solid rgba(255,255,255,0.05);
        }

        .copyright-text {
            color: rgba(255,255,255,0.5);
            font-size: 14px;
            margin: 0;
        }

        .footer-menu a {
            color: rgba(255,255,255,0.5);
            text-decoration: none;
            margin-left: 25px;
            font-size: 14px;
            transition: 0.3s;
        }

        .footer-menu a:hover {
            color: var(--brand-gold);
        }

        .footer-logo-box {
            background: rgba(255,255,255,0.03);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 25px;
            display: inline-block;
        }

    <?php echo $__env->make('layouts.partials._theme_styles', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body>

    <!-- Top Bar Start -->
    <div class="container-fluid top-bar bg-white px-0 wow fadeIn" data-wow-delay="0.1s" style="border-bottom: 1px solid #eee;">
        <div class="row gx-0 align-items-center d-none d-lg-flex" style="height: 40px;">
            <div class="col-lg-4 px-5 text-start">
                <div class="top-bar-info" style="font-size: 13px; color: #555; font-weight: 600;">
                    <span class="me-4"><i class="fa fa-phone-alt me-2" style="color: var(--brand-green);"></i><?php echo e($display_setting->phone ?? '0912345464'); ?></span>
                </div>
            </div>
            <div class="col-lg-8 px-5 text-end">
                 <div class="top-bar-info" style="font-size: 13px; color: #555; font-weight: 600;">
                    <span class="me-4"><i class="fa fa-envelope me-2" style="color: var(--brand-green);"></i><?php echo e($display_setting->email ?? 'itdse@gmail.com'); ?></span>
                    <span><i class="fa fa-map-marker-alt me-2" style="color: var(--brand-green);"></i><?php echo e($display_setting->address ?? 'Main Office, Ethiopia'); ?></span>
                </div>
            </div>
        </div>
    </div>
    <!-- Top Bar End -->

    <!-- Navbar Starts -->
    <nav class="navbar navbar-expand-lg sticky-top shadow-sm p-0" style="background-color: var(--nav-bg); top: 0;">
        <div class="container-fluid px-4">
            <a href="<?php echo e($h_url); ?>" class="navbar-brand d-flex align-items-center">
                <?php
                    $logoPath = 'img/logo.png'; // Default Fallback

                    // Check for Transparent Logo first (Preferred)
                    if (isset($display_setting->logo_transparent) && !empty($display_setting->logo_transparent)) {
                        if (file_exists(public_path('uploads/Setting/' . $display_setting->logo_transparent))) {
                            $logoPath = 'uploads/Setting/' . $display_setting->logo_transparent;
                        }
                    } 
                    // Check for White Logo as backup
                    elseif (isset($display_setting->logo_white) && !empty($display_setting->logo_white)) {
                        if (file_exists(public_path('uploads/Setting/' . $display_setting->logo_white))) {
                            $logoPath = 'uploads/Setting/' . $display_setting->logo_white;
                        }
                    }
                    $locale = app()->getLocale();
                    $displayTitle = ($locale == 'am' && $display_setting->siteTitle_am) ? $display_setting->siteTitle_am : ($display_setting->siteTitle ?? strtoupper($company_name));
                ?>
                <img src="<?php echo e(asset($logoPath)); ?>" alt="Logo" class="m-0 logo-circle-interface">
                <strong class="brand-name ms-2" style="font-size: 24px;"><?php echo e($displayTitle); ?></strong>
            </a>

            <button class="navbar-toggler me-4" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars" style="color: #fff; font-size: 24px;"></span>
            </button> 

            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto align-items-center">
                    <a href="<?php echo e($h_url); ?>" class="nav-item nav-link <?php echo e(Request::routeIs('company.home') ? 'active' : ''); ?>"><?php echo e(__('message.home')); ?></a>
                    <a href="<?php echo e($a_url); ?>" class="nav-item nav-link <?php echo e(Request::routeIs('company.about') ? 'active' : ''); ?>"><?php echo e(__('message.about')); ?></a>
                    
                    <?php if(Auth::guard('admin')->check() || Auth::guard('super_admin')->check() || Auth::guard('vehicle_manager')->check() || Auth::guard('driver')->check() || Auth::guard('employee')->check()): ?>
                        <a href="<?php echo e($dashboard_url); ?>" class="nav-item nav-link"><?php echo e(__('message.dashboard')); ?></a>
                    <?php endif; ?>

                    <a href="<?php echo e($c_url); ?>" class="nav-item nav-link <?php echo e(Request::routeIs('company.contact') ? 'active' : ''); ?>"><?php echo e(__('message.contact')); ?></a>
                    
                    <!-- Language Dropdown -->
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fa fa-globe me-1"></i> 
                            <?php if(session()->get('locale') == 'am'): ?> አማርኛ <?php else: ?> English <?php endif; ?>
                        </a>
                        <div class="dropdown-menu m-0">
                            <a href="<?php echo e(route('locale.switch', ['locale' => 'en'])); ?>" class="dropdown-item">English</a>
                            <a href="<?php echo e(route('locale.switch', ['locale' => 'am'])); ?>" class="dropdown-item">አማርኛ</a>
                        </div>
                    </div>
                </div>

                <!-- Logout/Login Section -->
                <div class="d-flex align-items-center ms-3" style="border-left: 1px solid rgba(255,255,255,0.2); padding-left: 20px; height: 100%;">
                   
                    <?php if(Auth::guard('admin')->check() || Auth::guard('super_admin')->check() || Auth::guard('vehicle_manager')->check() || Auth::guard('driver')->check() || Auth::guard('employee')->check()): ?>
                         <form method="POST" action="<?php echo e(route('company.logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button class="btn btn-outline-warning px-3 py-1 ms-3" style="border-radius: 4px; font-weight: 600; text-transform: uppercase; font-size: 14px; border-color: var(--brand-gold); color: #fff;">
                                <?php echo e(__('message.logout')); ?>

                            </button>
                        </form>
                    <?php else: ?>
                        <a href="<?php echo e($l_url); ?>" class="btn btn-navbar-login px-4 py-1 ms-3" style="border-radius: 4px; font-weight: 700; text-transform: uppercase; font-size: 13px;">
                            <?php echo e(__('message.login')); ?>

                        </a>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </nav>
    
    <!-- Undo fixed CSS overrides for navbar -->
    <style>
        .navbar {
            height: auto !important;
            padding-top: 0 !important;
            position: sticky !important; /* Force sticky */
        }
    </style>

    <!-- Content Wrapper -->
    <div class="content-wrapper" style="margin-top: 0 !important; padding-top: 0 !important;"> 
    <!-- Set margin/padding top to 0 to fix gap -->
        <?php echo $__env->yieldContent('content'); ?>
    </div>

    <!-- Scripts -->
    <!-- Removed scroll script since sticky-top handles the positioning -->
    <script>
       // Optional: Add specific behaviors if needed, but sticky-top does the job.
    </script>

<!-- ===================== FOOTER START ===================== -->
<footer class="footer pt-5">
    <div class="container py-5">
        <div class="row g-5">
            <!-- Column 1: Brand & About -->
            <div class="col-lg-4 col-md-6">
                <div class="footer-logo-box">
                    <?php if($display_setting && $display_setting->logo_footer): ?>
                        <img src="<?php echo e(asset('uploads/Setting/'.$display_setting->logo_footer)); ?>" alt="Logo" class="logo-circle-footer-interface">
                    <?php else: ?>
                        <div class="d-flex align-items-center">
                            <i class="fa fa-car-side fa-2x text-warning me-3"></i>
                            <?php
                                $footerTitle = ($locale == 'am' && $display_setting->siteTitle_am) ? $display_setting->siteTitle_am : ($display_setting->siteTitle ?? ($company_name ? strtoupper($company_name) : 'ITDSE'));
                            ?>
                            <h4 class="m-0" style="padding-bottom: 0;"><?php echo e($footerTitle); ?></h4>
                        </div>
                    <?php endif; ?>
                </div>
                <p class="pe-lg-4">
                    <?php
                        $locale = app()->getLocale();
                        $footerNote = $display_setting->footer_note ?? '';
                        if($locale == 'am' && !empty($display_setting->footer_note_am)) {
                            $footerNote = $display_setting->footer_note_am;
                        }
                    ?>
                    <?php echo $footerNote ?: 'Empowering organizations with state-of-the-art vehicle management and real-time fleet intelligence for a smarter, more connected future.'; ?>

                </p>
                <?php if(Request::routeIs('company.home') || Request::routeIs('home')): ?>
                <div class="d-flex pt-3">
                    <?php if($display_setting->twitter): ?> <a class="btn-social" href="<?php echo e($display_setting->twitter); ?>" target="_blank"><i class="fab fa-twitter"></i></a> <?php endif; ?>
                    <?php if($display_setting->facebook): ?> <a class="btn-social" href="<?php echo e($display_setting->facebook); ?>" target="_blank"><i class="fab fa-facebook-f"></i></a> <?php endif; ?>
                    <?php if($display_setting->youtube): ?> <a class="btn-social" href="<?php echo e($display_setting->youtube); ?>" target="_blank"><i class="fab fa-youtube"></i></a> <?php endif; ?>
                    <?php if($display_setting->telegram): ?> <a class="btn-social" href="<?php echo e($display_setting->telegram); ?>" target="_blank"><i class="fab fa-telegram-plane"></i></a> <?php endif; ?>
                    <?php if($display_setting->instagram): ?> <a class="btn-social" href="<?php echo e($display_setting->instagram); ?>" target="_blank"><i class="fab fa-instagram"></i></a> <?php endif; ?>
                    <?php if($display_setting->whatsapp): ?> <a class="btn-social" href="https://wa.me/<?php echo e(preg_replace('/[^0-9]/', '', $display_setting->whatsapp)); ?>" target="_blank"><i class="fab fa-whatsapp"></i></a> <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Column 2: Contact Info -->
            <div class="col-lg-3 col-md-6">
                <h4><?php echo e(__('message.contact_us') ?? 'Get In Touch'); ?></h4>
                <div class="contact-item">
                    <i class="fa fa-map-marker-alt"></i>
                    <span><?php echo e($display_setting->address ?? 'Main Office, Addis Ababa, Ethiopia'); ?></span>
                </div>
                <div class="contact-item">
                    <i class="fa fa-phone-alt"></i>
                    <span><?php echo e($display_setting->phone ?? '+251 912 345 464'); ?></span>
                </div>
                <div class="contact-item">
                    <i class="fa fa-envelope"></i>
                    <span><?php echo e($display_setting->emailInfo ?? 'info@itdse.gov.et'); ?></span>
                </div>
            </div>

            <!-- Column 3: Navigation -->
            <div class="col-lg-2 col-md-6">
                <h4><?php echo e(__('message.quick_links') ?? 'Navigation'); ?></h4>
                <a class="btn-link" href="<?php echo e($h_url); ?>"><i class="fa fa-chevron-right"></i> <?php echo e(__('message.home')); ?></a>
                <a class="btn-link" href="<?php echo e($a_url); ?>"><i class="fa fa-chevron-right"></i> <?php echo e(__('message.about_us')); ?></a>
                <a class="btn-link" href="<?php echo e($c_url); ?>"><i class="fa fa-chevron-right"></i> <?php echo e(__('message.contact')); ?></a>
                <a class="btn-link" href="<?php echo e($l_url); ?>"><i class="fa fa-chevron-right"></i> <?php echo e(__('message.login')); ?></a>
            </div>

            <!-- Column 4: Newsletter/Updates -->
            <div class="col-lg-3 col-md-6">
                <h4><?php echo e(__('message.office_hours') ?? 'Office Hours'); ?></h4>
                <p class="mb-4">Our dedicated support team is available during the following hours to assist you.</p>
                <div class="d-flex flex-column gap-2">
                    <div class="d-flex justify-content-between border-bottom border-secondary pb-2">
                        <span>Mon - Fri:</span>
                        <span class="text-warning">08:30 AM - 05:30 PM</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Sat:</span>
                        <span class="text-warning">09:00 AM - 12:30 PM</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="copyright-text">
                        &copy; <?php echo e(date('Y')); ?> <strong><?php echo e(($locale == 'am' && $display_setting->siteTitle_am) ? $display_setting->siteTitle_am : ($display_setting->siteTitle ?? strtoupper($company_name))); ?></strong>. All Rights Reserved.
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <div class="footer-menu">
                        <a href="#">Privacy Policy</a>
                        <a href="#">Terms & Conditions</a>
                        <a href="#">Support</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer><!-- SAME SCRIPTS -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo e(asset('lib/wow/wow.min.js')); ?>"></script>
<script src="<?php echo e(asset('lib/easing/easing.min.js')); ?>"></script>
<script src="<?php echo e(asset('lib/waypoints/waypoints.min.js')); ?>"></script>
<script src="<?php echo e(asset('lib/counterup/counterup.min.js')); ?>"></script>
<script src="<?php echo e(asset('lib/owlcarousel/owl.carousel.min.js')); ?>"></script>
<script src="<?php echo e(asset('lib/tempusdominus/js/moment.min.js')); ?>"></script>
<script src="<?php echo e(asset('lib/tempusdominus/js/moment-timezone.min.js')); ?>"></script>
<script src="<?php echo e(asset('lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/js/main.js')); ?>"></script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\user\Desktop\complaints\Vehicle Management System\Vehicle Management System\Vehicle Management System\resources\views/layouts/interface.blade.php ENDPATH**/ ?>