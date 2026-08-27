

<?php $__env->startSection('content'); ?>
<style>
    /* Premium About Page Styling */
    .about-page-modern {
        background: #ffffff;
        padding: 80px 0;
    }
    
    .about-header {
        text-align: center;
        margin-bottom: 80px;
    }
    
    .about-header h6 {
        color: var(--primary);
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 3px;
        margin-bottom: 15px;
    }
    
    .about-header h1 {
        font-size: 48px;
        font-weight: 900;
        color: #1a1a1a;
        margin-bottom: 20px;
    }
    
    .about-header p {
        font-size: 16px;
        color: #666;
        max-width: 700px;
        margin: 0 auto;
        line-height: 1.8;
    }
    
    /* Section Styling */
    .about-section {
        margin-bottom: 100px;
    }
    
    .about-section:last-child {
        margin-bottom: 0;
    }
    
    .section-image {
        position: relative;
        overflow: hidden;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        transition: all 0.6s ease;
    }
    
    /* Different floating animations for each image */
    .about-section:nth-child(2) .section-image {
        animation: float-image-1 6s ease-in-out infinite;
    }
    
    .about-section:nth-child(3) .section-image {
        animation: float-image-2 7s ease-in-out infinite;
    }
    
    .about-section:nth-child(4) .section-image {
        animation: float-image-3 8s ease-in-out infinite;
    }
    
    .section-image:hover {
        transform: translateY(-10px);
        box-shadow: 0 30px 80px rgba(212, 175, 55, 0.3);
    }
    
    .section-image img {
        width: 100%;
        height: 450px;
        object-fit: cover;
        transition: transform 0.8s ease;
    }
    
    .section-image:hover img {
        transform: scale(1.1);
    }
    
    .section-image::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(212, 175, 55, 0.15) 0%, transparent 60%);
        z-index: 1;
        opacity: 0;
        transition: opacity 0.6s ease;
    }
    
    .section-image:hover::before {
        opacity: 1;
    }
    
    .section-content {
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 40px;
    }
    
    /* Floating animations for content sections */
    .about-section:nth-child(2) .section-content {
        animation: float-content-1 7s ease-in-out infinite;
    }
    
    .about-section:nth-child(3) .section-content {
        animation: float-content-2 8s ease-in-out infinite;
    }
    
    .about-section:nth-child(4) .section-content {
        animation: float-content-3 6.5s ease-in-out infinite;
    }
    
    .section-content h2 {
        font-size: 42px;
        font-weight: 900;
        color: #1a1a1a;
        margin-bottom: 25px;
        position: relative;
        display: inline-block;
    }
    
    .section-content h2::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 0;
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, var(--primary) 0%, transparent 100%);
        border-radius: 2px;
    }
    
    .section-content p {
        font-size: 16px;
        color: #555;
        line-height: 1.9;
        margin-bottom: 15px;
    }
    
    .section-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, var(--primary) 0%, #b8860b 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 25px;
        box-shadow: 0 10px 30px rgba(212, 175, 55, 0.3);
        animation: pulse-icon 3s ease-in-out infinite, rotate-icon 10s linear infinite;
    }
    
    .section-icon i {
        font-size: 32px;
        color: #fff;
    }
    
    @keyframes pulse-icon {
        0%, 100% { 
            transform: scale(1);
            box-shadow: 0 10px 30px rgba(212, 175, 55, 0.3);
        }
        50% { 
            transform: scale(1.05);
            box-shadow: 0 15px 40px rgba(212, 175, 55, 0.5);
        }
    }
    
    /* Fade-in animations */
    .fade-in-left {
        animation: fadeInLeft 1s ease-out;
    }
    
    .fade-in-right {
        animation: fadeInRight 1s ease-out;
    }
    
    @keyframes fadeInLeft {
        from {
            opacity: 0;
            transform: translateX(-50px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    @keyframes fadeInRight {
        from {
            opacity: 0;
            transform: translateX(50px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    /* Floating animations for images */
    @keyframes float-image-1 {
        0%, 100% { 
            transform: translateY(0px);
        }
        50% { 
            transform: translateY(-20px);
        }
    }
    
    @keyframes float-image-2 {
        0%, 100% { 
            transform: translateY(0px);
        }
        50% { 
            transform: translateY(-25px);
        }
    }
    
    @keyframes float-image-3 {
        0%, 100% { 
            transform: translateY(0px);
        }
        50% { 
            transform: translateY(-18px);
        }
    }
    
    /* Floating animations for content */
    @keyframes float-content-1 {
        0%, 100% { 
            transform: translateY(0px);
        }
        50% { 
            transform: translateY(15px);
        }
    }
    
    @keyframes float-content-2 {
        0%, 100% { 
            transform: translateY(0px);
        }
        50% { 
            transform: translateY(18px);
        }
    }
    
    @keyframes float-content-3 {
        0%, 100% { 
            transform: translateY(0px);
        }
        50% { 
            transform: translateY(12px);
        }
    }
    
    /* Icon rotation */
    @keyframes rotate-icon {
        0% { 
            transform: rotate(0deg);
        }
        100% { 
            transform: rotate(360deg);
        }
    }
    
    /* Responsive */
    @media (max-width: 991px) {
        .section-content {
            padding: 40px 20px;
        }
        
        .section-image img {
            height: 350px;
        }
        
        .about-section {
            margin-bottom: 60px;
        }
    }
</style>

<div class="about-page-modern">
    <div class="container">
        <!-- Header -->
        <div class="about-header wow fadeInUp" data-wow-delay="0.1s">
            <h6><?php echo e($setting->SiteMoto ?? 'Global Fleet Authority'); ?></h6>
            <h1><?php echo e(__('message.about_us')); ?></h1>
            <p>
                <?php
                    $locale = app()->getLocale();
                    $aboutNote = $setting->about_note;
                    if($locale == 'am' && $setting->about_note_am) $aboutNote = $setting->about_note_am;
                    if($locale == 'or' && $setting->about_note_or) $aboutNote = $setting->about_note_or;
                ?>
                <?php echo e($aboutNote); ?>

            </p>
        </div>

        <?php
            $vision_note = ($locale == 'am' && $setting->vision_am) ? $setting->vision_am : ($setting->vision ?? __('message.to_be_the_best'));
            $mission_note = ($locale == 'am' && $setting->mission_am) ? $setting->mission_am : ($setting->mission ?? __('message.to_serve_clients'));
            $objectives_note = ($locale == 'am' && $setting->objectives_am) ? $setting->objectives_am : ($setting->objectives ?? __('message.efficiency_reliability'));
        ?>

        <!-- Vision Section (Image Right) -->
        <div class="about-section">
            <div class="row align-items-center">
                <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.2s">
                    <div class="section-content">
                        <div class="section-icon">
                            <i class="fa fa-eye"></i>
                        </div>
                        <h2><?php echo e(__('message.our_vision')); ?></h2>
                        <p><?php echo e($vision_note); ?></p>
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.2s">
                    <div class="section-image">
                        <img src="<?php echo e(asset('img/office-7853103_640.jpg')); ?>" alt="Our Vision">
                    </div>
                </div>
            </div>
        </div>

        <!-- Mission Section (Image Left) -->
        <div class="about-section">
            <div class="row align-items-center">
                <div class="col-lg-6 order-lg-2 wow fadeInRight" data-wow-delay="0.3s">
                    <div class="section-content">
                        <div class="section-icon">
                            <i class="fa fa-bullseye"></i>
                        </div>
                        <h2><?php echo e(__('message.our_mission')); ?></h2>
                        <p><?php echo e($mission_note); ?></p>
                    </div>
                </div>
                <div class="col-lg-6 order-lg-1 wow fadeInLeft" data-wow-delay="0.3s">
                    <div class="section-image">
                        <img src="<?php echo e(asset('img/OIP.jpg')); ?>" alt="Our Mission">
                    </div>
                </div>
            </div>
        </div>

        <!-- Objectives Section (Image Right) -->
        <div class="about-section">
            <div class="row align-items-center">
                <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.4s">
                    <div class="section-content">
                        <div class="section-icon">
                            <i class="fa fa-tasks"></i>
                        </div>
                        <h2><?php echo e(__('message.our_objectives')); ?></h2>
                        <p><?php echo e($objectives_note); ?></p>
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.4s">
                    <div class="section-image">
                        <img src="<?php echo e(asset('img/executivechauffeur.jpg')); ?>" alt="Our Objectives">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
        
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\user\Desktop\complaints\Vehicle Management System\Vehicle Management System\Vehicle Management System\resources\views/global/about.blade.php ENDPATH**/ ?>