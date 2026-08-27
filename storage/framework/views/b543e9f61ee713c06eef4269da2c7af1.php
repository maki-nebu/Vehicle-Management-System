

<?php $__env->startSection('title', __('message.login')); ?>

<?php $__env->startSection('content'); ?>
<style>
    .login-section {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        padding: 60px 20px;
        overflow: hidden;
    }
    .login-section::before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background-image: url('<?php echo e($setting->carousel_bg_1 ? asset("uploads/Setting/".$setting->carousel_bg_1) : asset("img/carousel-bg-1.jpg")); ?>');
        background-size: cover;
        background-position: center;
        filter: blur(10px) brightness(0.8);
        z-index: 1;
        transform: scale(1.1);
    }
    .login-card-premium {
        background: rgba(18, 18, 18, 0.98);
        border-radius: 12px;
        box-shadow: 0 25px 50px rgba(0,0,0,0.5);
        overflow: hidden;
        width: 100%;
        max-width: 450px;
        border: 1px solid rgba(241, 196, 15, 0.3);
        position: relative;
        z-index: 2;
        backdrop-filter: blur(5px);
    }
    .login-card-header {
        background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
        padding: 40px;
        text-align: center;
        border-bottom: 5px solid #f1c40f; /* Gold accent */
    }
    .login-card-header i {
        font-size: 40px;
        color: #f1c40f;
        margin-bottom: 15px;
    }
    .login-card-header h3 {
        color: #fff;
        font-size: 24px;
        font-weight: 700;
        margin: 0;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .login-card-body {
        padding: 40px;
        background: rgba(18, 18, 18, 0.98);
    }
    .form-label-premium {
        font-weight: 700;
        text-transform: uppercase;
        font-size: 13px;
        color: #f1c40f;
        letter-spacing: 0.5px;
        margin-bottom: 10px;
    }
    .form-control-premium {
        height: 55px;
        border: 2px solid #444;
        border-radius: 8px;
        padding-left: 20px;
        font-size: 15px;
        transition: 0.3s;
        background: rgba(40, 40, 40, 0.8);
        color: #fff;
    }
    .form-control-premium::placeholder {
        color: #999;
    }
    .form-control-premium:focus {
        border-color: #f1c40f;
        box-shadow: 0 0 0 0.2rem rgba(241, 196, 15, 0.25);
        background: rgba(50, 50, 50, 0.9);
        color: #fff;
    }
    .btn-login-premium {
        background: linear-gradient(135deg, #f1c40f 0%, #f39c12 100%);
        color: #000;
        height: 55px;
        border-radius: 8px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 15px;
        border: none;
        transition: 0.3s;
        width: 100%;
        margin-top: 10px;
    }
    .btn-login-premium:hover {
        background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
        color: #000;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(241, 196, 15, 0.5);
    }
    .forgot-link-premium {
        color: #f1c40f;
        font-weight: 600;
        text-decoration: none;
        font-size: 14px;
        transition: 0.3s;
    }
    .forgot-link-premium:hover {
        color: #fff;
    }
    .form-check-label {
        color: #ccc !important;
    }
    .text-muted {
        color: #999 !important;
    }
    .alert-danger {
        background: rgba(231, 76, 60, 0.2) !important;
        border: 1px solid rgba(231, 76, 60, 0.5) !important;
        color: #ff6b6b !important;
    }
    .border-top {
        border-color: #444 !important;
    }
    .fw-bold {
        color: #f1c40f !important;
    }
</style>

<div class="login-section animated fadeIn">
    <div class="login-card-premium">
        <div class="login-card-header">
            <i class="fa fa-car-side"></i>
            <h3><?php echo e(__('message.login')); ?></h3>
            <p class="text-white-50 small mb-0"><?php echo e(__('message.comprehensive_vms_desc')); ?></p>
        </div>

        <div class="login-card-body">
            <?php if(session('error')): ?>
                <div class="alert alert-danger border-0 rounded-3 small mb-4">
                    <i class="fa fa-exclamation-circle me-2"></i> <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>
            
            <?php echo $__env->make('layouts.msg', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

            <form action="<?php echo e(route('do.login')); ?>" method="post">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="login_type" value="admin">
                
                <div class="form-group mb-4">
                    <label class="form-label-premium"><?php echo e(__('message.email')); ?></label>
                    <input type="email" name="email" class="form-control form-control-premium" placeholder="<?php echo e(__('message.enter_email_placeholder')); ?>" required autofocus>
                </div>

                <div class="form-group mb-4">
                    <label class="form-label-premium"><?php echo e(__('message.password')); ?></label>
                    <input type="password" name="password" class="form-control form-control-premium" placeholder="<?php echo e(__('message.enter_password_placeholder')); ?>" required>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember" name="remember">
                        <label class="form-check-label text-muted small" for="remember"><?php echo e(__('message.remember_me')); ?></label>
                    </div>
                    <a href="<?php echo e(route('security.identify')); ?>" class="forgot-link-premium"><?php echo e(__('message.forgot_password')); ?>?</a>
                </div>

                <button type="submit" class="btn btn-login-premium">
                    <?php echo e(__('message.login')); ?> <i class="fa fa-arrow-right ms-2"></i>
                </button>
            </form>

            <div class="mt-4 pt-4 text-center border-top">
                <p class="text-muted small mb-0">
                    <?php echo e(__('message.dont_have_account')); ?> 
                    <a href="<?php echo e(route('request.form')); ?>" class="fw-bold text-decoration-none" style="color: #275449;"><?php echo e(__('message.register_now')); ?></a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\user\Desktop\complaints\Vehicle Management System\Vehicle Management System\Vehicle Management System\resources\views/global/login.blade.php ENDPATH**/ ?>