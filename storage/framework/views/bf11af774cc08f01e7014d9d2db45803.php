

<?php $__env->startSection('title', ($setting->siteTitle ?? 'Vehicle Management System') . ' | About Us'); ?>

<?php $__env->startSection('content'); ?>

<style>
    /* Custom About Layout Styles */
    .about-wrapper {
        background: #fff;
        padding: 50px 0;
        overflow: hidden;
    }

    /* Header Section */
    .about-header {
        text-align: center;
        margin-bottom: 60px;
    }

    .about-header h1 {
        font-size: 56px;
        color: #000; /* Black */
        font-weight: 700; 
        margin-bottom: 10px;
    }

    .about-header p {
        font-size: 18px;
        color: #000;
        font-weight: 400;
    }

    .page-number-badge {
        position: absolute;
        top: 40px;
        right: 40px;
        width: 40px;
        height: 40px;
        background: #f0f0f0;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #999;
        font-weight: bold;
    }

    /* Middle Section Layout */
    .polygon-row {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0; /* Gap handled by clip-paths or padding */
        margin-bottom: 80px;
        position: relative;
    }

    /* Left Image Polygon: Arrow pointing Right */
    .polygon-left {
        width: 35%;
        height: 350px;
        background-size: cover;
        background-position: center;
        /* Trapezoid pointing right: TopLeft, TopRight(Inset), BottomRight(Inset), BottomLeft */
        clip-path: polygon(0% 0%, 85% 0%, 100% 50%, 85% 100%, 0% 100%);
        background-image: url('<?php echo e(asset("img/clboodjtg006m804995x5932y.jpg")); ?>');
    }

    /* Center Content */
    .center-content {
        width: 30%;
        text-align: center;
        padding: 0 20px;
        z-index: 2;
    }

    .center-icon-circle {
        width: 100px;
        height: 100px;
        background: #205c6d; /* Teal Blue matching screenshot */
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
        box-shadow: 0 0 0 5px rgba(32, 92, 109, 0.2); /* Outer Ring Effect */
    }

    .center-icon-circle i {
        font-size: 40px;
        color: #fff;
    }

    .center-title {
        font-size: 20px;
        font-weight: 700;
        color: #000; /* Grey Title */
        text-transform: uppercase;
        margin-bottom: 15px;
        letter-spacing: 1px;
    }

    .center-desc {
        font-size: 14px;
        color: #000;
        line-height: 1.6;
        max-width: 300px;
        margin: 0 auto;
    }

    /* Right Image Polygon: Arrow pointing Left */
    .polygon-right {
        width: 35%;
        height: 350px;
        background-size: cover;
        background-position: center;
        /* Trapezoid pointing left: TopLeft(Inset), TopRight, BottomRight, BottomLeft(Inset) */
        clip-path: polygon(15% 0%, 100% 0%, 100% 100%, 15% 100%, 0% 50%);
        background-image: url('<?php echo e(asset("img/office-7853103_640.jpg")); ?>');
    }

    /* Bottom Text Section */
    .bottom-content {
        text-align: center;
        max-width: 900px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .bottom-title {
        font-size: 24px;
        font-weight: 700;
        color: #000;
        text-transform: uppercase;
        margin-bottom: 30px;
        letter-spacing: 1px;
    }

    .bottom-text {
        font-size: 14px;
        color: #000;
        line-height: 1.8;
        margin-bottom: 20px;
    }

    /* Featured Section */
    .about-feature-img-box {
        position: relative;
        padding-right: 30px;
        padding-bottom: 30px;
        z-index: 2;
    }

    .about-feature-img-box img {
        width: 100%;
        border-radius: 20px;
        object-fit: cover;
        height: 450px;
        transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    
    .about-feature-img-box:hover img {
        transform: scale(1.02) rotate(-1deg);
    }

    .experience-badge {
        position: absolute;
        bottom: 0;
        right: 0;
        background: var(--brand-gold);
        padding: 30px;
        border-radius: 20px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        min-width: 150px;
        z-index: 3;
        animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    .experience-badge span {
        display: block;
        font-size: 38px;
        font-weight: 800;
        color: #000;
        line-height: 1;
    }

    .experience-badge small {
        font-size: 14px;
        color: #000;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Unique Feature Cards */
    .feature-point-card {
        background: #fdfdfd;
        border: 1px solid #eee;
        padding: 25px;
        border-radius: 15px;
        transition: all 0.3s ease;
        height: 100%;
        position: relative;
        overflow: hidden;
    }

    .feature-point-card:hover {
        border-color: var(--brand-gold);
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.05);
    }

    .feature-point-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; width: 4px; height: 0;
        background: var(--brand-gold);
        transition: height 0.3s ease;
    }

    .feature-point-card:hover::before {
        height: 100%;
    }

    .feature-point-card i {
        font-size: 28px;
        color: var(--brand-green);
        margin-bottom: 15px;
        display: block;
    }

    .feature-point-card h5 {
        color: #000;
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    /* Decorative Background Elements */
    .bg-circle-1 {
        position: absolute;
        top: -100px;
        right: -100px;
        width: 400px;
        height: 400px;
        background: rgba(39, 84, 73, 0.03);
        border-radius: 50%;
        z-index: -1;
    }

    .bg-circle-2 {
        position: absolute;
        bottom: 10%;
        left: -50px;
        width: 250px;
        height: 250px;
        background: rgba(252, 192, 93, 0.05);
        border-radius: 50%;
        z-index: -1;
    }

    /* Responsive */
    @media (max-width: 991px) {
        .polygon-row {
            flex-direction: column;
            gap: 40px;
        }
        .polygon-left, .polygon-right {
            width: 100%;
            height: 250px;
            clip-path: none; /* Remove clip path on mobile for cleaner look */
            border-radius: 10px;
        }
        .center-content {
            width: 100%;
        }
        .about-feature-img-box {
            padding: 0;
        }
        .about-feature-img-box img {
            height: 300px;
        }
    }
</style>

<div class="about-wrapper position-relative overflow-hidden">
    <div class="bg-circle-1"></div>
    <div class="bg-circle-2"></div>

    <div class="container position-relative">
        
        <!-- Page Number Badge (From Screenshot) -->


        <!-- 1. Header -->
        <div class="about-header wow fadeInDown">
            <h6 class="text-uppercase fw-bold mb-3" style="color: var(--brand-gold); letter-spacing: 5px;">Our Journey</h6>
            <h1>Excellence in Motion</h1>
            <p><?php echo e($setting->SiteMoto ?? 'Driven by Excellence'); ?></p>
        </div>

        <!-- 2. Middle Polygon Section -->
        <div class="polygon-row">
            <!-- Left Image -->
            <div class="polygon-left wow fadeInLeft" data-wow-delay="0.2s"></div>

            <!-- Center Content -->
            <div class="center-content wow zoomIn">
                <div class="center-icon-circle">
                    <i class="fa fa-gem"></i>
                </div>
                <h2 class="center-title h4"><?php echo e($setting->siteTitle ?? 'VMS'); ?></h2>
                <p class="center-desc">
                    <?php echo e(Str::limit(strip_tags($setting->sitedescription), 120) ?? 'Redefining the standards of fleet management through precision and passion.'); ?>

                </p>
            </div>

            <!-- Right Image -->
            <div class="polygon-right wow fadeInRight" data-wow-delay="0.2s"></div>
        </div>

        <!-- 3. Bottom Description -->
        <div class="bottom-content wow fadeInUp" data-wow-delay="0.3s">
            <h4 class="bottom-title">Our Story & Legacy</h4>
            
            <?php
                $locale = app()->getLocale();
                $aboutNote = $setting->about_note ?? '';
                if ($locale === 'am' && !empty($setting->about_note_am)) {
                    $aboutNote = $setting->about_note_am;
                }
                if(empty($aboutNote)) {
                    $aboutNote = "Founded on the principles of reliability and innovation, our company has grown from a local fleet provider into a regional leader in integrated vehicle management. We combine high-performance vehicles with cutting-edge AI logistics to ensure that every journey is safe, efficient, and perfectly managed.";
                }
            ?>

            <div class="bottom-text px-lg-5">
                <?php echo $aboutNote; ?>

            </div>
        </div>

        <!-- 4. Featured Image & Detail Section -->
        <div class="row align-items-center mt-5 py-5 g-5">
            <div class="col-lg-6 wow fadeInLeft">
                <div class="about-feature-img-box">
                    <img src="<?php echo e(asset('img/carousel-bg-2.jpg')); ?>" alt="Our Operations" class="img-fluid rounded-3 shadow-lg">
                    <div class="experience-badge">
                        <span class="vms-counter" data-target="<?php echo e(filter_var($setting->no_experience ?? '15', FILTER_SANITIZE_NUMBER_INT)); ?>">0</span>
                        <small>Years Excellence</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 wow fadeInRight">
                <div class="ps-lg-4">
                    <h2 class="display-5 fw-bold mb-4 text-dark" style="font-family: 'Barlow', sans-serif;">Our Mission & <span style="color: var(--brand-green);">Expertise</span></h2>
                    
                    <div class="row g-4 mb-4 mt-2">
                        <div class="col-sm-6">
                            <div class="feature-point-card">
                                <i class="fas fa-brain"></i>
                                <h5>AI Triage</h5>
                                <p class="small mb-0 text-dark">Intelligent vehicle health and predictive triage analysis.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="feature-point-card">
                                <i class="fas fa-shield-alt"></i>
                                <h5>Secure Fleet</h5>
                                <p class="small mb-0 text-dark">Enterprise-grade security for your entire vehicle network.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="feature-point-card">
                                <i class="fas fa-headset"></i>
                                <h5>24/7 Support</h5>
                                <p class="small mb-0 text-dark">Dedicated expert assistance available around the clock.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="feature-point-card">
                                <i class="fas fa-satellite-dish"></i>
                                <h5>GPS Control</h5>
                                <p class="small mb-0 text-dark">Precision real-time tracking and geo-fencing control.</p>
                            </div>
                        </div>
                    </div>

                    <p class="text-dark fw-bold">
                        <?php echo e($setting->mission ?? 'Our mission is to provide seamless, sustainable, and secure transport solutions that empower businesses to reach their full potential.'); ?>

                    </p>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Smart Mobility Section -->
<?php echo $__env->make('user.partials.smart-mobility-section', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const counters = document.querySelectorAll('.vms-counter');
        const animateCounter = (el) => {
            const target = +el.getAttribute('data-target');
            let count = 0;
            const step = target / 40;
            const update = () => {
                if(count < target) {
                    count += step;
                    el.innerText = Math.ceil(count) + '+';
                    setTimeout(update, 50);
                } else {
                    el.innerText = target + '+';
                }
            }
            update();
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if(entry.isIntersecting) {
                    animateCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.8 });

        counters.forEach(c => observer.observe(c));
    });
</script>
<?php $__env->stopPush(); ?>



<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.interface', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\user\Desktop\complaints\Vehicle Management System\Vehicle Management System\Vehicle Management System\resources\views/user/about.blade.php ENDPATH**/ ?>