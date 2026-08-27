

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
        background: #faf8f3;
        border-radius: 12px;
        box-shadow: 0 25px 50px rgba(0,0,0,0.3);
        overflow: hidden;
        width: 100%;
        max-width: 450px;
        border: 2px solid #e8dcc8;
        position: relative;
        z-index: 2;
        backdrop-filter: blur(5px);
    }
    .login-card-header {
        background: var(--brand-green, #275449); 
        padding: 40px;
        text-align: center;
        border-bottom: 5px solid var(--brand-gold, #f1c40f); 
    }
    .company-badge {
        background: rgba(255,255,255,0.1);
        color: #fff;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        display: inline-block;
        margin-bottom: 15px;
        border: 1px solid rgba(255,255,255,0.2);
    }
    .login-card-header i {
        font-size: 30px;
        color: var(--brand-gold, #f1c40f);
        margin-bottom: 10px;
        display: block;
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
        background: #faf8f3;
    }
    .form-label-premium {
        font-weight: 700;
        text-transform: uppercase;
        font-size: 13px;
        color: #5a4a3a;
        letter-spacing: 0.5px;
        margin-bottom: 10px;
    }
    .form-control-premium {
        height: 55px;
        border: 2px solid #e8dcc8;
        border-radius: 8px;
        padding-left: 20px;
        font-size: 15px;
        transition: 0.3s;
        background: #fff;
    }
    .form-control-premium:focus {
        border-color: var(--brand-green, #275449);
        box-shadow: 0 0 0 0.2rem rgba(39, 84, 73, 0.15);
        background: #fff;
    }
    .btn-login-premium {
        background: var(--brand-green, #275449);
        color: #fff;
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
        background: #1e4038;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(39, 84, 73, 0.4);
    }
    .forgot-link-premium {
        color: var(--brand-green, #275449);
        font-weight: 600;
        text-decoration: none;
        font-size: 14px;
        transition: 0.3s;
    }
    .forgot-link-premium:hover {
        color: var(--brand-gold, #f1c40f);
    }
    .form-check-label {
        color: #6a5a4a !important;
    }
    .border-top {
        border-color: #e8dcc8 !important;
    }
</style>

<div class="login-section animated fadeIn">
    <div class="login-card-premium">
        <div class="login-card-header">
            <div class="company-badge"><?php echo e(strtoupper($company_name)); ?></div>
            <i class="fa fa-user-circle"></i>
            <h3><?php echo e(__('message.staff_access')); ?></h3>
        </div>

        <div class="login-card-body">
            <?php if(session('error')): ?>
                <div class="alert alert-danger border-0 rounded-3 small mb-4">
                    <i class="fa fa-exclamation-circle me-2"></i> <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>
            
            <?php echo $__env->make('layouts.msg', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

            <form action="<?php echo e(route('company.login.submit', ['company_name' => $company_name])); ?>" method="post">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="login_type" value="staff">
                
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
                    <a href="<?php echo e(route('company.security.identify', ['company_name' => $company_name])); ?>" class="forgot-link-premium"><?php echo e(__('message.forgot_password')); ?>?</a>
                </div>

                <button type="submit" class="btn btn-login-premium">
                    <?php echo e(__('message.login')); ?> <i class="fa fa-arrow-right ms-2"></i>
                </button>
            </form>

            <div class="mt-4 pt-4 text-center border-top">
                <p class="text-muted small mb-0">
                    &copy; <?php echo e(date('Y')); ?> <?php echo e(strtoupper($company_name)); ?>

                </p>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.interface', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\user\Desktop\complaints\Vehicle Management System\Vehicle Management System\Vehicle Management System\resources\views/user/login.blade.php ENDPATH**/ ?>