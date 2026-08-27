<?php $__env->startSection('title', 'Home'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $h_url = route('home');
    $a_url = route('about');
    $c_url = route('contact');
    $l_url = route('login');
    
    $locale = app()->getLocale();
    $welcomeTitle = ($locale == 'am' && !empty($setting->welcome_title_am)) ? $setting->welcome_title_am : ($setting->welcome_title ?? 'Vehicle Management System Platform');
    $welcomeDesc = ($locale == 'am' && !empty($setting->welcome_desc_am)) ? $setting->welcome_desc_am : ($setting->welcome_desc ?? 'Manage vehicles easily with a system that handles tracking, maintenance, fuel use, reports, and overall fleet efficiency.');
    $siteTitle = ($locale == 'am' && !empty($setting->siteTitle_am)) ? $setting->siteTitle_am : ($setting->siteTitle ?? 'VMS');
?>

<!-- Link AOS Library -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
    :root {
        --brand-green: <?php echo e($setting->primary_color ?? '#275449'); ?>;
        --brand-gold: <?php echo e($setting->secondary_color ?? '#fcc05d'); ?>;
        --brand-dark: #0f172a;
    }

    /* Hero Carousel & Floating Car */
    .hero-carousel-wrapper {
        position: relative;
        height: 750px;
        background: #111;
        overflow: hidden;
    }

    .hero-slide {
        position: relative;
        height: 750px;
        display: flex;
        align-items: center;
        background-size: cover;
        background-position: center;
        z-index: 5;
    }

    .hero-slide::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(to right, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.1) 60%, rgba(0,0,0,0) 100%);
        z-index: 1;
    }

    .hero-content {
        position: relative;
        z-index: 10;
        color: #ffffff !important;
        padding-right: 30px;
    }

    .hero-content h1 {
        font-size: 72px;
        font-weight: 800;
        margin-bottom: 25px;
        line-height: 1.1;
        text-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }

    .hero-content h1 .highlight {
        color: var(--brand-gold);
    }

    .hero-content p {
        font-size: 20px;
        color: #dddddd;
        margin-bottom: 35px;
        line-height: 1.6;
    }

    .btn-gold-hero {
        background: var(--brand-gold);
        color: #000;
        font-weight: 800;
        padding: 16px 45px;
        border-radius: 30px;
        border: none;
        font-size: 16px;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .btn-gold-hero:hover {
        background: #e5ab52;
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(252, 192, 93, 0.4);
        color: #000;
    }

    .floating-img-container {
        position: relative;
        z-index: 5;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .floating-car {
        width: 135%;
        max-width: none;
        height: auto;
        filter: drop-shadow(0 30px 50px rgba(0,0,0,0.6)) brightness(1.1);
        animation: floatAnimation 7s ease-in-out infinite;
    }

    @keyframes floatAnimation {
        0%, 100% { transform: translateY(0) rotate(0deg) scale(1); }
        50% { transform: translateY(-35px) rotate(1deg) scale(1.03); }
    }

    /* Stats Boxes at Bottom of Hero */
    .hero-stats-row {
        position: absolute;
        bottom: 80px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 15;
        width: 90%;
        max-width: 1200px;
    }

    .stat-box-hero {
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255,255,255,0.2);
        border-radius: 15px;
        padding: 20px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .stat-box-hero:hover {
        background: rgba(255,255,255,0.15);
        border-color: var(--brand-gold);
        transform: translateY(-5px);
    }

    .stat-box-hero i {
        font-size: 32px;
        color: var(--brand-gold);
        margin-bottom: 10px;
    }

    .stat-box-hero h3 {
        font-size: 14px;
        color: #fff;
        font-weight: 700;
        margin: 0;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .stat-box-hero p {
        font-size: 24px;
        color: var(--brand-gold);
        font-weight: 800;
        margin: 5px 0 0 0;
    }

    /* Wave Divider */
    .custom-shape-divider {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        overflow: hidden;
        line-height: 0;
        z-index: 8;
        transform: rotate(180deg);
    }

    .custom-shape-divider svg {
        position: relative;
        display: block;
        width: calc(100% + 1.3px);
        height: 80px;
    }

    .custom-shape-divider .shape-fill {
        fill: #ffffff;
    }

    /* About Section */
    .about-section {
        padding: 100px 0;
        background: #fff;
    }

    .section-badge {
        background: var(--brand-gold);
        color: #000;
        font-weight: 800;
        padding: 8px 25px;
        border-radius: 20px;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 1.5px;
        display: inline-block;
        margin-bottom: 20px;
    }

    .section-title-main {
        font-size: 48px;
        font-weight: 800;
        color: var(--brand-green);
        margin-bottom: 25px;
        line-height: 1.2;
    }

    .section-description {
        font-size: 16px;
        color: #666;
        line-height: 1.8;
        margin-bottom: 30px;
    }

    .about-features {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-top: 30px;
    }

    .feature-item {
        display: flex;
        align-items: flex-start;
        gap: 15px;
    }

    .feature-item i {
        font-size: 24px;
        color: var(--brand-gold);
        flex-shrink: 0;
        margin-top: 3px;
    }

    .feature-item div h5 {
        font-size: 18px;
        font-weight: 700;
        color: var(--brand-green);
        margin-bottom: 5px;
    }

    .feature-item div p {
        font-size: 14px;
        color: #666;
        margin: 0;
    }

    /* Service Cards */
    .services-section {
        padding: 100px 0;
        background: #f8f9fa;
    }

    .service-card {
        background: #fff;
        border-radius: 20px;
        padding: 40px 30px;
        text-align: center;
        transition: all 0.3s ease;
        border: 2px solid transparent;
        height: 100%;
    }

    .service-card:hover {
        transform: translateY(-10px);
        border-color: var(--brand-gold);
        box-shadow: 0 15px 40px rgba(0,0,0,0.1);
    }

    .service-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, var(--brand-green), #1e3a34);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
        box-shadow: 0 10px 25px rgba(39, 84, 73, 0.3);
    }

    .service-icon i {
        font-size: 35px;
        color: var(--brand-gold);
    }

    .service-card h4 {
        font-size: 22px;
        font-weight: 700;
        color: var(--brand-green);
        margin-bottom: 15px;
    }

    .service-card p {
        font-size: 15px;
        color: #666;
        margin: 0;
        line-height: 1.6;
    }

    /* Statistics Section */
    .stats-section {
        padding: 100px 0;
        background: var(--brand-green);
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .stats-section::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><rect width="100" height="100" fill="%23275449"/><circle cx="50" cy="50" r="40" fill="%231e3a34" opacity="0.1"/></svg>');
        opacity: 0.5;
    }

    .stat-item {
        text-align: center;
        position: relative;
        z-index: 1;
    }

    .stat-item i {
        font-size: 50px;
        color: var(--brand-gold);
        margin-bottom: 15px;
    }

    .stat-item h3 {
        font-size: 48px;
        font-weight: 800;
        color: #fff;
        margin-bottom: 10px;
    }

    .stat-item p {
        font-size: 16px;
        color: rgba(255,255,255,0.8);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin: 0;
    }

    /* Footer Copyright */
    .footer-copyright {
        text-align: center;
        padding: 20px 0;
        color: #999;
        font-size: 14px;
    }

    @media (max-width: 768px) {
        .hero-content h1 { font-size: 42px; }
        .floating-car { width: 100%; }
        .hero-stats-row { bottom: 20px; }
        .about-features { grid-template-columns: 1fr; }
    }
</style>

<!-- Hero Carousel Section -->
<div class="hero-carousel-wrapper">
    <div class="hero-slide" style="background-image: url('<?php echo e($setting->carousel_bg_1 ? asset('uploads/Setting/'.$setting->carousel_bg_1) : asset('img/carousel-bg-1.jpg')); ?>');">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="hero-content">
                        <h1>
                            <?php echo e(__('message.welcome_to') ?? 'ወደ'); ?> <span class="highlight"><?php echo e($siteTitle); ?></span>
                        </h1>
                        <p><?php echo e($welcomeDesc); ?></p>
                        <a href="<?php echo e($l_url); ?>" class="btn-gold-hero">
                            <?php echo e(__('message.login') ?? 'ግባ'); ?>

                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
                    <div class="floating-img-container">
                        <?php if($setting->carousel_img_1): ?>
                            <img src="<?php echo e(asset('uploads/Setting/'.$setting->carousel_img_1)); ?>" class="floating-car" alt="Vehicle">
                        <?php else: ?>
                            <img src="<?php echo e(asset('img/car-1.png')); ?>" class="floating-car" alt="Vehicle">
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Boxes -->
        <div class="hero-stats-row">
            <div class="row g-3">
                <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="300">
                    <div class="stat-box-hero">
                        <i class="fas fa-chart-line"></i>
                        <h3><?php echo e(__('message.tracking') ?? 'Tracking'); ?></h3>
                        <p>Active</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="400">
                    <div class="stat-box-hero">
                        <i class="fas fa-car"></i>
                        <h3><?php echo e($setting->no_vehicles ?? '48'); ?></h3>
                        <p><?php echo e(__('message.vehicles') ?? 'Vehicles'); ?></p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="500">
                    <div class="stat-box-hero">
                        <i class="fas fa-gas-pump"></i>
                        <h3><?php echo e(__('message.fuel_saved') ?? 'Fuel Saved'); ?></h3>
                        <p>15%</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="600">
                    <div class="stat-box-hero">
                        <i class="fas fa-building"></i>
                        <h3><?php echo e($setting->no_clients ?? '12'); ?></h3>
                        <p><?php echo e(__('message.bureaus') ?? 'Bureaus'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Wave Divider -->
    <div class="custom-shape-divider">
        <svg viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V95.8C89.71,123.63,205.15,78.23,321.39,56.44Z" class="shape-fill"></path>
        </svg>
    </div>
</div>

<!-- About Section -->
<section class="about-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right">
                <?php if($setting->about_image): ?>
                    <img src="<?php echo e(asset('uploads/Setting/'.$setting->about_image)); ?>" class="img-fluid rounded-3 shadow-lg" alt="About">
                <?php else: ?>
                    <img src="<?php echo e(asset('img/about.jpg')); ?>" class="img-fluid rounded-3 shadow-lg" alt="About">
                <?php endif; ?>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <span class="section-badge"><?php echo e(__('message.about_us') ?? 'About Us'); ?></span>
                <h2 class="section-title-main"><?php echo e(__('message.about_title') ?? 'Comprehensive Fleet Management Solution'); ?></h2>
                <p class="section-description">
                    <?php echo e($setting->about_note ?? 'Our Vehicle Management System is designed to streamline your fleet operations, from tracking vehicles in real-time to managing maintenance schedules and fuel consumption. We provide the tools you need for complete transparency and control.'); ?>

                </p>

                <div class="about-features">
                    <div class="feature-item" data-aos="fade-up" data-aos-delay="100">
                        <i class="fas fa-check-circle"></i>
                        <div>
                            <h5><?php echo e(__('message.real_time_tracking') ?? 'Real-Time Tracking'); ?></h5>
                            <p><?php echo e(__('message.track_desc') ?? 'Monitor vehicle location and status'); ?></p>
                        </div>
                    </div>
                    <div class="feature-item" data-aos="fade-up" data-aos-delay="200">
                        <i class="fas fa-check-circle"></i>
                        <div>
                            <h5><?php echo e(__('message.fuel_management') ?? 'Fuel Management'); ?></h5>
                            <p><?php echo e(__('message.fuel_desc') ?? 'Track consumption and optimize costs'); ?></p>
                        </div>
                    </div>
                    <div class="feature-item" data-aos="fade-up" data-aos-delay="300">
                        <i class="fas fa-check-circle"></i>
                        <div>
                            <h5><?php echo e(__('message.maintenance') ?? 'Maintenance Tracking'); ?></h5>
                            <p><?php echo e(__('message.maintenance_desc') ?? 'Schedule and track vehicle maintenance'); ?></p>
                        </div>
                    </div>
                    <div class="feature-item" data-aos="fade-up" data-aos-delay="400">
                        <i class="fas fa-check-circle"></i>
                        <div>
                            <h5><?php echo e(__('message.reports') ?? 'Detailed Reports'); ?></h5>
                            <p><?php echo e(__('message.reports_desc') ?? 'Generate comprehensive analytics'); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="services-section">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-badge" data-aos="fade-up"><?php echo e(__('message.our_services') ?? 'Our Services'); ?></span>
            <h2 class="section-title-main" data-aos="fade-up"><?php echo e(__('message.what_we_offer') ?? 'What We Offer'); ?></h2>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-route"></i>
                    </div>
                    <h4><?php echo e(__('message.vehicle_tracking') ?? 'Vehicle Tracking'); ?></h4>
                    <p><?php echo e(__('message.tracking_desc') ?? 'Real-time GPS tracking and route optimization for your entire fleet'); ?></p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h4><?php echo e(__('message.maintenance_mgmt') ?? 'Maintenance Management'); ?></h4>
                    <p><?php echo e(__('message.maintenance_mgmt_desc') ?? 'Schedule preventive maintenance and track repair history'); ?></p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-gas-pump"></i>
                    </div>
                    <h4><?php echo e(__('message.fuel_monitoring') ?? 'Fuel Monitoring'); ?></h4>
                    <p><?php echo e(__('message.fuel_monitoring_desc') ?? 'Track fuel consumption and identify cost-saving opportunities'); ?></p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <h4><?php echo e(__('message.driver_mgmt') ?? 'Driver Management'); ?></h4>
                    <p><?php echo e(__('message.driver_mgmt_desc') ?? 'Monitor driver performance and ensure safety compliance'); ?></p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h4><?php echo e(__('message.analytics') ?? 'Analytics & Reports'); ?></h4>
                    <p><?php echo e(__('message.analytics_desc') ?? 'Generate detailed reports and insights for better decision making'); ?></p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-bell"></i>
                    </div>
                    <h4><?php echo e(__('message.alerts') ?? 'Smart Alerts'); ?></h4>
                    <p><?php echo e(__('message.alerts_desc') ?? 'Receive instant notifications for critical events and issues'); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="stats-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="100">
                <div class="stat-item">
                    <i class="fas fa-building"></i>
                    <h3><?php echo e($setting->no_clients ?? '12'); ?>+</h3>
                    <p><?php echo e(__('message.registered_bureaus') ?? 'Registered Bureaus'); ?></p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="200">
                <div class="stat-item">
                    <i class="fas fa-car"></i>
                    <h3><?php echo e($setting->no_vehicles ?? '500'); ?>+</h3>
                    <p><?php echo e(__('message.vehicles_managed') ?? 'Vehicles Managed'); ?></p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="300">
                <div class="stat-item">
                    <i class="fas fa-users"></i>
                    <h3><?php echo e($setting->no_employees ?? '1000'); ?>+</h3>
                    <p><?php echo e(__('message.active_users') ?? 'Active Users'); ?></p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="400">
                <div class="stat-item">
                    <i class="fas fa-calendar-alt"></i>
                    <h3><?php echo e($setting->no_experience ?? '5'); ?>+</h3>
                    <p><?php echo e(__('message.years_experience') ?? 'Years of Experience'); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer Copyright -->
<div class="footer-copyright">
    <div class="container">
        <p>&copy; <?php echo e(date('Y')); ?> <?php echo e($setting->siteTitle ?? 'VMS'); ?>. All Rights Reserved. | <a href="<?php echo e(route('about')); ?>"><?php echo e(__('message.about')); ?></a> | <a href="<?php echo e(route('contact')); ?>"><?php echo e(__('message.contact')); ?></a></p>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<!-- AOS Library -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,
        once: true,
        offset: 100
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\user\Desktop\complaints\Vehicle Management System\Vehicle Management System\Vehicle Management System\resources\views/global/home.blade.php ENDPATH**/ ?>