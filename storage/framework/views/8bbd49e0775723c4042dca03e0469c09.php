

<?php $__env->startSection('title', __('message.driver_dashboard')); ?>

<?php $__env->startSection('content'); ?>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

    :root {
        --dashboard-bg: #f9fafb;
        --card-bg: #ffffff;
        --primary-blue: #6366f1;
        --accent-blue: #4f46e5;
        --text-dark: #111827;
        --text-muted: #6b7280;
        --success-green: #10b981;
        --danger-red: #ef4444;
        --border-color: #f3f4f6;
    }

    section.content {
        background-color: var(--dashboard-bg) !important;
        font-family: 'Inter', sans-serif;
        padding-top: 20px !important;
    }

    .premium-card {
        background: var(--card-bg);
        border-radius: 16px;
        border: 1px solid var(--border-color);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.01);
        padding: 24px;
        height: 100%;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .premium-card:hover {
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.01);
    }

    .summary-card { padding: 20px; }

    .icon-box-lite {
        width: 40px;
        height: 40px;
        background: #f3f4f6;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-muted);
        margin-bottom: 20px;
    }

    .summary-label {
        font-size: 14px;
        font-weight: 500;
        color: var(--text-muted);
        margin-bottom: 8px;
    }

    .summary-value-row {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
    }

    .summary-value {
        font-size: 28px;
        font-weight: 800;
        color: var(--text-dark);
        line-height: 1;
    }

    .trend-indicator {
        font-size: 12px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 4px;
        padding: 4px 8px;
        border-radius: 6px;
        background: #f0fdf4;
        color: var(--success-green);
    }

    .summary-card-black {
        background: #0f172a !important;
        border: none !important;
        box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important;
        position: relative;
        overflow: hidden;
    }

    .summary-card-black .summary-label { color: rgba(255,255,255,0.6) !important; }
    .summary-card-black .summary-value { color: #ffffff !important; }
    .summary-card-black .icon-box-lite { background: rgba(255,255,255,0.1) !important; color: #facc15 !important; }

    .summary-card-black::after {
        content: '';
        position: absolute;
        width: 100px;
        height: 100px;
        background: radial-gradient(circle, rgba(250, 204, 21, 0.05) 0%, transparent 70%);
        top: 0; right: 0;
        transform: translate(30%, -30%);
    }

    .welcome-header {
    background: #0f172a !important;
    padding: 30px;
    border-radius: 12px;
    margin-bottom: 40px;
    border-left: 5px solid #facc15;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    color: #ffffff !important;
}
.welcome-header h2 {
    font-size: 28px;
    font-weight: 800;
    color: #ffffff !important;
    margin-bottom: 10px;
}

    .ai-hero-card {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        color: #fff;
        border: none;
        position: relative;
        overflow: hidden;
    }

    .ai-hero-card::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(250, 204, 21, 0.1) 0%, transparent 70%);
        border-radius: 50%;
    }
</style>
<div class="container-fluid">
    <div class="welcome-header">
        <h2><?php echo e(__('message.welcome_back')); ?>, <?php echo e(explode(' ', Auth::guard('driver')->user()->name)[0]); ?>! 🚛</h2>
        <p class="text-muted">Managed oversight on your assignments and driving performance.</p>
    </div>

    <!-- AI Hero Row -->
    <div class="row mb-4">
        <div class="col-lg-8 mb-4">
            <div class="premium-card ai-hero-card">
                <h1 style="font-weight: 800; margin-bottom: 15px;">Smart Fleet Assistant 🤖</h1>
                <p style="color: #94a3b8;">"Your current efficiency is 12% better than last week! Keep maintaining smooth acceleration to improve your Safety Score."</p>
                <div class="mt-4">
                    <span class="badge badge-warning py-2 px-3">SMART TIP: Ensure tire pressure is optimal for better fuel economy.</span>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-4">
            <div class="premium-card summary-card-black d-flex flex-column justify-content-center align-items-center text-center">
                <span style="color: #94a3b8; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">AI Safety Score</span>
                <h2 style="color: #10b981; font-weight: 800; font-size: 48px; margin: 10px 0;"><?php echo e($safetyScore); ?>%</h2>
                <div class="progress w-100" style="height: 8px; background: rgba(255,255,255,0.1); border-radius: 10px;">
                    <div class="progress-bar bg-success" style="width:<?php echo e($safetyScore); ?>%"></div>
                </div>
                <p class="small text-muted mt-3 mb-0">Based on on-time arrivals and trip completion rates.</p>
            </div>
        </div>
    </div>

    <!-- Summary Row -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-4">
            <a href="<?php echo e(route('driver.assigned_work')); ?>" class="text-decoration-none">
                <div class="premium-card summary-card summary-card-black">
                    <div class="icon-box-lite"><i class="fas fa-tasks"></i></div>
                    <div class="summary-label"><?php echo e(__('message.assigned_missions')); ?></div>
                    <div class="summary-value-row">
                        <div class="summary-value"><?php echo e($assignedTrips); ?></div>
                        <div class="trend-indicator"><i class="fas fa-clock"></i> New</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <a href="<?php echo e(route('driver.trips')); ?>" class="text-decoration-none">
                <div class="premium-card summary-card summary-card-black">
                    <div class="icon-box-lite"><i class="fas fa-check-double"></i></div>
                    <div class="summary-label"><?php echo e(__('message.completed_trips')); ?></div>
                    <div class="summary-value-row">
                        <div class="summary-value"><?php echo e($completedTrips); ?></div>
                        <div class="trend-indicator" style="background: rgba(16, 185, 129, 0.2); color: #10b981;">Done</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <a href="<?php echo e(route('driver.fuel.index')); ?>" class="text-decoration-none">
                <div class="premium-card summary-card summary-card-black">
                    <div class="icon-box-lite"><i class="fas fa-gas-pump"></i></div>
                    <div class="summary-label"><?php echo e(__('message.fuel_requests')); ?></div>
                    <div class="summary-value-row">
                        <div class="summary-value"><?php echo e($pendingFuel); ?></div>
                        <div class="trend-indicator" style="background: rgba(245, 158, 11, 0.2); color: #f59e0b;">Waiting</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <a href="<?php echo e(route('driver.trips')); ?>" class="text-decoration-none">
                <div class="premium-card summary-card summary-card-black">
                    <div class="icon-box-lite"><i class="fas fa-history"></i></div>
                    <div class="summary-label"><?php echo e(__('message.total_trips')); ?></div>
                    <div class="summary-value-row">
                        <div class="summary-value"><?php echo e($totalTrips); ?></div>
                        <div class="trend-indicator" style="background: rgba(59, 130, 246, 0.2); color: #3b82f6;">All</div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Performance Graph -->
    <div class="row">
        <div class="col-12 mb-4">
            <div class="premium-card">
                <h4 style="font-weight: 800; color: #0f172a; margin-bottom: 25px;">Driving Performance Trends</h4>
                <div id="driver-performance-chart" style="min-height: 300px;"></div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var options = {
            series: [{ name: 'Performance Score', data: [45, 52, 38, 45, 19, 23, 10, 31, 22, 12, 15, 25] }],
            chart: { height: 320, type: 'area', toolbar: { show: false } },
            stroke: { curve: 'smooth', width: 4 },
            colors: ['#10b981'],
            fill: { type: 'gradient', gradient: { opacityFrom: 0.45, opacityTo: 0.05 } },
            xaxis: { categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'] }
        };
        new ApexCharts(document.querySelector("#driver-performance-chart"), options).render();
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.driver', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\user\Desktop\complaints\Vehicle Management System\Vehicle Management System\Vehicle Management System\resources\views/driver/dashboard.blade.php ENDPATH**/ ?>