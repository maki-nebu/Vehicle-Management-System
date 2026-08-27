

<?php $__env->startSection('content'); ?>
<style>
    /* Premium Contact Page Styling */
    .contact-page-modern {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        padding: 80px 0;
    }
    
    .contact-header {
        text-align: center;
        margin-bottom: 60px;
    }
    
    .contact-header h6 {
        color: var(--primary);
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 3px;
        margin-bottom: 15px;
    }
    
    .contact-header h1 {
        font-size: 48px;
        font-weight: 900;
        color: #1a1a1a;
        margin-bottom: 20px;
        line-height: 1.2;
    }
    
    /* Map Container */
    .map-container {
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        transition: all 0.6s ease;
        height: 100%;
        min-height: 500px;
    }
    
    .map-container:hover {
        transform: translateY(-10px);
        box-shadow: 0 30px 80px rgba(212, 175, 55, 0.3);
    }
    
    .map-container iframe {
        width: 100%;
        height: 100%;
        min-height: 500px;
        border: none;
    }
    
    .map-placeholder {
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        border: 2px dashed rgba(212, 175, 55, 0.3);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 500px;
    }
    
    .map-placeholder i {
        font-size: 80px;
        color: var(--primary);
        margin-bottom: 20px;
        animation: pulse-icon 3s ease-in-out infinite;
    }
    
    /* Contact Info Cards */
    .contact-info-wrapper {
        display: flex;
        flex-direction: column;
        gap: 20px;
        height: 100%;
    }
    
    .contact-card {
        background: #000;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        transition: all 0.4s ease;
        border: 2px solid rgba(212, 175, 55, 0.3);
        position: relative;
        overflow: hidden;
    }
    
    .contact-card:nth-child(1) {
        animation: float-card-1 6s ease-in-out infinite;
    }
    
    .contact-card:nth-child(2) {
        animation: float-card-2 7s ease-in-out infinite;
    }
    
    .contact-card:nth-child(3) {
        animation: float-card-3 8s ease-in-out infinite;
    }
    
    .contact-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: linear-gradient(180deg, var(--primary) 0%, #b8860b 100%);
        transform: scaleY(1);
        transition: transform 0.4s ease;
    }
    
    .contact-card:hover::before {
        width: 100%;
        opacity: 0.1;
    }
    
    .contact-card:hover {
        transform: translateY(-10px) scale(1.02);
        border-color: var(--primary);
        box-shadow: 0 20px 50px rgba(212, 175, 55, 0.5);
    }
    
    .contact-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, var(--primary) 0%, #b8860b 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        box-shadow: 0 10px 30px rgba(212, 175, 55, 0.3);
        animation: pulse-icon 3s ease-in-out infinite;
    }
    
    .contact-icon i {
        font-size: 28px;
        color: #fff;
    }
    
    .contact-card h5 {
        font-size: 20px;
        font-weight: 900;
        color: var(--primary);
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .contact-card p {
        font-size: 16px;
        color: #fff;
        margin-bottom: 0;
        line-height: 1.6;
    }
    
    .contact-card a {
        color: var(--primary);
        text-decoration: none;
        transition: color 0.3s ease;
    }
    
    .contact-card a:hover {
        color: #fff;
    }
    
    /* Social Media Buttons */
    .social-buttons {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 15px;
    }
    
    .social-btn {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, var(--primary) 0%, #b8860b 100%);
        color: #fff;
        text-decoration: none;
        transition: all 0.4s ease;
        box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
    }
    
    .social-btn:hover {
        transform: translateY(-5px) rotate(360deg);
        box-shadow: 0 10px 30px rgba(212, 175, 55, 0.5);
        color: #fff;
    }
    
    .social-btn i {
        font-size: 18px;
    }
    
    /* Support Note */
    .support-note {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        border-left: 4px solid var(--primary);
        border-radius: 15px;
        padding: 25px;
        margin-top: 20px;
    }
    
    .support-note p {
        font-size: 14px;
        color: #666;
        margin-bottom: 0;
        line-height: 1.8;
    }
    
    /* Animations */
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
    
    @keyframes float-up {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
    
    @keyframes float-card-1 {
        0%, 100% { 
            transform: translateY(0px);
        }
        50% { 
            transform: translateY(-15px);
        }
    }
    
    @keyframes float-card-2 {
        0%, 100% { 
            transform: translateY(0px);
        }
        50% { 
            transform: translateY(-20px);
        }
    }
    
    @keyframes float-card-3 {
        0%, 100% { 
            transform: translateY(0px);
        }
        50% { 
            transform: translateY(-12px);
        }
    }
    
    /* Responsive */
    @media (max-width: 991px) {
        .contact-header h1 {
            font-size: 36px;
        }
        
        .map-container {
            min-height: 400px;
            margin-bottom: 30px;
        }
        
        .contact-card:hover {
            transform: translateY(-5px);
        }
    }
</style>

<div class="contact-page-modern">
    <div class="container">
        <!-- Header -->
        <div class="contact-header wow fadeInUp" data-wow-delay="0.1s">
            <h6>Support & Registration</h6>
            <h1>Get In Touch With Us</h1>
        </div>

        <div class="row g-4">
            <!-- Google Map -->
            <div class="col-lg-7 wow fadeInLeft" data-wow-delay="0.2s">
                <div class="map-container">
                    <?php if($setting && $setting->google_map): ?>
                        <?php echo $setting->google_map; ?>

                    <?php else: ?>
                        <div class="map-placeholder">
                            <div class="text-center">
                                <i class="fa fa-map-marker-alt"></i>
                                <h4 class="text-muted">Map Location</h4>
                                <p class="text-muted">Interactive map will be displayed here</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="col-lg-5 wow fadeInRight" data-wow-delay="0.2s">
                <div class="contact-info-wrapper">
                    <!-- Phone Card -->
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="fa fa-phone-alt"></i>
                        </div>
                        <h5>Phone Number</h5>
                        <p><a href="tel:<?php echo e($setting->phone ?? ''); ?>"><?php echo e($setting->phone ?? 'N/A'); ?></a></p>
                    </div>

                    <!-- Email Card -->
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="fa fa-envelope-open"></i>
                        </div>
                        <h5>Email Address</h5>
                        <p><a href="mailto:<?php echo e($setting->emailInfo ?? 'info@example.com'); ?>"><?php echo e($setting->emailInfo ?? 'info@example.com'); ?></a></p>
                    </div>

                    <!-- Social Media Card -->
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="fa fa-share-alt"></i>
                        </div>
                        <h5>Follow Us</h5>
                        <div class="social-buttons">
                            <?php if(!empty($setting->facebook)): ?>
                                <a class="social-btn" href="<?php echo e($setting->facebook); ?>" target="_blank" title="Facebook">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                            <?php endif; ?>
                            <?php if(!empty($setting->instagram)): ?>
                                <a class="social-btn" href="<?php echo e($setting->instagram); ?>" target="_blank" title="Instagram">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            <?php endif; ?>
                            <?php if(!empty($setting->telegram)): ?>
                                <a class="social-btn" href="<?php echo e($setting->telegram); ?>" target="_blank" title="Telegram">
                                    <i class="fab fa-telegram"></i>
                                </a>
                            <?php endif; ?>
                            <?php if(!empty($setting->twitter)): ?>
                                <a class="social-btn" href="<?php echo e($setting->twitter); ?>" target="_blank" title="Twitter">
                                    <i class="fab fa-twitter"></i>
                                </a>
                            <?php endif; ?>
                            <?php if(!empty($setting->youtube)): ?>
                                <a class="social-btn" href="<?php echo e($setting->youtube); ?>" target="_blank" title="YouTube">
                                    <i class="fab fa-youtube"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Support Note -->
                    <div class="support-note">
                        <p><strong>Need Help?</strong> For any technical difficulties or account registrations, please reach out to our support team during working hours. We're here to assist you!</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\user\Desktop\complaints\Vehicle Management System\Vehicle Management System\Vehicle Management System\resources\views/global/contact.blade.php ENDPATH**/ ?>