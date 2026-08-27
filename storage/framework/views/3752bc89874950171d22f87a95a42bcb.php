

<?php $__env->startSection('title', ($setting->siteTitle ?? 'Vehicle Management System') . ' | Contact Us'); ?>

<?php $__env->startSection('content'); ?>

<!-- ===================== CONTACT START ===================== -->
<div class="container-xxl py-5">
    <div class="container">

        <!-- ================= PAGE HEADER ================= -->
        <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
            <h6 class="text-primary text-uppercase">// <?php echo e(__('message.internal_communication')); ?> //</h6>

            <h1 class="mb-4">
                <?php echo e($setting->siteTitle ?? 'Vehicle Management System'); ?> – <?php echo e(__('message.contact_support')); ?>

            </h1>

            <?php
                $locale = app()->getLocale();
                $contactNote = $setting->contact_note ?? '';

                if ($locale === 'am' && !empty($setting->contact_note_am)) {
                    $contactNote = $setting->contact_note_am;
                }
            ?>

            <p class="mb-5">
                <?php echo e(strip_tags($contactNote ?: __('message.contact_note_default'))); ?>

            </p>
        </div>
        <!-- ================= PAGE HEADER END ================= -->

        <div class="row g-4">
            <!-- Google Map -->
            <div class="col-lg-8 wow fadeInUp" data-wow-delay="0.1s">
                <div class="h-100" style="min-height: 450px;">
                    <?php if(!empty($setting->google_map)): ?>
                        <div style="width: 100%; height: 100%; min-height: 450px;" class="rounded shadow-sm overflow-hidden border">
                            <?php if(strpos($setting->google_map, '<iframe') !== false): ?>
                                <?php echo $setting->google_map; ?>

                            <?php else: ?>
                                <!-- Fallback/Specific map for the user -->
                                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126115.115264359!2d38.74668237367808!3d9.01416669104646!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x164b85c14115166b%3A0x6436324634432247!2sAddis%20Ababa%2C%20Ethiopia!5e0!3m2!1sen!2set!4v1703666666666!5m2!1sen!2set" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="bg-light d-flex align-items-center justify-content-center rounded h-100 border" style="min-height: 450px;">
                            <div class="text-center">
                                <i class="fa fa-map-marker-alt fa-3x text-primary mb-3"></i>
                                <p class="text-muted mb-0"><?php echo e(__('message.bureau_map_placeholder')); ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                <div class="bg-light p-4 rounded h-100 shadow-sm border">
                    <div class="mb-4">
                        <h5 class="text-primary mb-3"><?php echo e(__('message.contact_details')); ?></h5>
                        <p class="text-muted small"><?php echo e(__('message.contact_details_desc')); ?></p>
                    </div>

                    <div class="d-flex align-items-start mb-4">
                        <div class="bg-white p-2 rounded shadow-sm">
                            <i class="fa fa-phone-alt text-primary"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="mb-1"><?php echo e(__('message.office_phone')); ?></h6>
                            <p class="mb-0 text-dark font-weight-bold"><?php echo e($setting->phone ?? __('message.not_available')); ?></p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-4">
                        <div class="bg-white p-2 rounded shadow-sm">
                            <i class="fa fa-envelope text-primary"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="mb-1"><?php echo e(__('message.official_email')); ?></h6>
                            <p class="mb-0 text-dark font-weight-bold"><?php echo e($setting->emailInfo ?? __('message.email_info_default')); ?></p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-4">
                        <div class="bg-white p-2 rounded shadow-sm">
                            <i class="fa fa-hashtag text-primary"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="mb-1"><?php echo e(__('message.social_channels')); ?></h6>
                            <div class="d-flex gap-2 mt-2">
                                <?php if(!empty($setting->facebook)): ?>
                                    <a class="btn btn-sm btn-primary btn-circle" href="<?php echo e($setting->facebook); ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                                <?php endif; ?>
                                <?php if(!empty($setting->instagram)): ?>
                                    <a class="btn btn-sm btn-primary btn-circle" href="<?php echo e($setting->instagram); ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                                <?php endif; ?>
                                <?php if(!empty($setting->telegram)): ?>
                                    <a class="btn btn-sm btn-primary btn-circle" href="<?php echo e($setting->telegram); ?>" target="_blank"><i class="fab fa-telegram"></i></a>
                                <?php endif; ?>
                                <?php if(!empty($setting->twitter)): ?>
                                    <a class="btn btn-sm btn-primary btn-circle" href="<?php echo e($setting->twitter); ?>" target="_blank"><i class="fab fa-twitter"></i></a>
                                <?php endif; ?>
                                <?php if(!empty($setting->youtube)): ?>
                                    <a class="btn btn-sm btn-primary btn-circle" href="<?php echo e($setting->youtube); ?>" target="_blank"><i class="fab fa-youtube"></i></a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-info py-2 mt-4" style="border-left: 4px solid #0dcaf0;">
                        <small><i class="fa fa-info-circle me-1"></i> <?php echo e(__('message.support_available_hours')); ?></small>
                    </div>
                </div>
            </div>
        </div>
        <!-- ================= CONTACT INFORMATION END ================= -->

    </div>
</div>
<!-- ===================== CONTACT END ===================== -->

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.interface', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\user\Desktop\complaints\Vehicle Management System\Vehicle Management System\Vehicle Management System\resources\views/user/contact.blade.php ENDPATH**/ ?>