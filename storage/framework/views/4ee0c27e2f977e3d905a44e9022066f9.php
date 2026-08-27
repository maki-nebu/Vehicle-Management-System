<div class="sidebar">
    <!-- Header -->
    <div class="sidebar-header">
        <div class="avatar-wrapper">
            <a href="<?php echo e(route('driver.profile')); ?>">
                <?php if(Auth::guard('driver')->user()->image): ?>
                    <?php
                        $userImage = Auth::guard('driver')->user()->image;
                        $imageUrl = null;
                        if (strlen($userImage) > 500) {
                             $imageUrl = 'data:image/jpeg;base64,' . base64_encode($userImage);
                        } else {
                            if (Str::startsWith($userImage, ['http://', 'https://'])) {
                                $imageUrl = $userImage;
                            } elseif (Str::startsWith($userImage, ['img/', 'assets/', 'uploads/'])) {
                                $imageUrl = asset($userImage);
                            } elseif (Str::startsWith($userImage, 'storage/')) {
                                $imageUrl = asset($userImage);
                            } else {
                                $imageUrl = asset('storage/' . $userImage);
                            }
                        }
                    ?>
                    <img src="<?php echo e($imageUrl); ?>" alt="Profile Photo" class="profile-photo">
                <?php else: ?>
                    <img src="<?php echo e(asset('img/testimonial-3.jpg')); ?>" alt="Profile Photo" class="profile-photo">
                <?php endif; ?>
            </a>
        </div>
        <h2 class="employee-name"><?php echo e(Auth::guard('driver')->user()->name); ?></h2>
        <p class="employee-role"><?php echo e(__('message.driver')); ?></p>
    </div>

    <!-- Navigation Menu -->
    <nav class="sidebar-nav">
        <ul class="menu-list">

            <!-- Dashboard -->
            <li>
                <a href="<?php echo e(route('driver.dashboard')); ?>"
                   class="menu-link <?php echo e(request()->routeIs('driver.dashboard') ? 'active' : ''); ?>">
                    <i class="zmdi zmdi-home"></i>
                    <span><?php echo e(__('message.dashboard')); ?></span>
                </a>
            </li>

            <!-- Assigned Work -->
            <li>
                <a href="<?php echo e(route('driver.assigned_work')); ?>"
                   class="menu-link <?php echo e(request()->routeIs('driver.assigned_work') ? 'active' : ''); ?>">
                    <i class="zmdi zmdi-assignment"></i>
                    <span><?php echo e(__('message.assigned_work')); ?></span>
                    <?php
                        $assignedCount = \App\Helpers\NotificationHelper::driverUnreadCount('trip_assigned');
                    ?>
                    <?php if($assignedCount > 0): ?>
                        <span class="badge"><?php echo e($assignedCount); ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <!-- Request Fuel -->
            <li>
                <a href="<?php echo e(route('driver.fuel.create')); ?>"
                   class="menu-link <?php echo e(request()->routeIs('driver.fuel.create') ? 'active' : ''); ?>">
                    <i class="zmdi zmdi-gas-station"></i>
                    <span><?php echo e(__('message.request_fuel')); ?></span>
                </a>
            </li>

            <!-- My Fuel Requests -->
            <li>
                <a href="<?php echo e(route('driver.fuel.index')); ?>"
                   class="menu-link <?php echo e(request()->routeIs('driver.fuel.index') ? 'active' : ''); ?>">
                    <i class="zmdi zmdi-file-text"></i>
                    <span><?php echo e(__('message.my_fuel_requests')); ?></span>
                    <?php
                        // Only show badge if there is an unread notification about fuel (Approved/Rejected)
                        // Do NOT count pending requests here.
                        $fuelNotifCount = \App\Helpers\NotificationHelper::driverUnreadCount('fuel_approved') + 
                                          \App\Helpers\NotificationHelper::driverUnreadCount('fuel_rejected');
                    ?>
                    <?php if($fuelNotifCount > 0): ?>
                        <span class="badge"><?php echo e($fuelNotifCount); ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <!-- Trip History -->
            <li>
                <a href="<?php echo e(route('driver.trips')); ?>"
                   class="menu-link <?php echo e(request()->routeIs('driver.trips') ? 'active' : ''); ?>">
                    <i class="zmdi zmdi-directions-car"></i>
                    <span><?php echo e(__('message.trip_history')); ?></span>
                </a>
            </li>

            <!-- Complaints -->
            <li>
                <a href="<?php echo e(route('driver.complaints.index')); ?>"
                   class="menu-link <?php echo e(request()->routeIs('driver.complaints.*') ? 'active' : ''); ?>">
                    <i class="zmdi zmdi-alert-circle-o"></i>
                    <span><?php echo e(__('message.complaints')); ?></span>
                </a>
            </li>

            <!-- Reports -->
            <li>
                <a href="<?php echo e(route('driver.reports.index')); ?>"
                   class="menu-link <?php echo e(request()->routeIs('driver.reports.*') ? 'active' : ''); ?>">
                    <i class="zmdi zmdi-file-text"></i>
                    <span><?php echo e(__('message.reports')); ?></span>
                </a>
            </li>

            <!-- Profile -->
            <li>
                <a href="<?php echo e(route('driver.profile')); ?>"
                   class="menu-link <?php echo e(request()->routeIs('driver.profile') ? 'active' : ''); ?>">
                    <i class="zmdi zmdi-account"></i>
                    <span><?php echo e(__('message.profile')); ?></span>
                </a>
            </li>

        </ul>

        <!-- Logout -->
  <!-- Logout -->
        <div class="logout-section">
            <form method="POST" action="<?php echo e(route('company.logout')); ?>" id="logout-form">
                <?php echo csrf_field(); ?>
                <button type="submit" class="logout-link">
                    <i class="zmdi zmdi-power"></i>
                    <span><?php echo e(__('message.logout')); ?></span>
                </button>
            </form>
        </div>
    </nav>
</div>

<style>
    .sidebar {
        width: 280px;
        background: #0f172a;
        color: #e2e8f0;
        height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        padding: 30px 22px;
        display: flex;
        flex-direction: column;
        box-shadow: 8px 0 30px rgba(0, 0, 0, 0.25);
        z-index: 100;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        overflow-y: auto;
        pointer-events: auto;
        max-width: 280px;
    }

    /* Header */
    .sidebar-header {
        text-align: center;
        margin-bottom: 50px;
        padding: 0 12px;
    }

    .avatar-wrapper {
        margin-bottom: 18px;
    }

    .profile-photo {
        width: 96px;
        height: 96px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid #48bb78;
        padding: 4px;
        background: #fff;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
        transition: all 0.3s ease;
    }

    .profile-photo:hover {
        transform: scale(1.08);
        box-shadow: 0 15px 40px rgba(72, 187, 120, 0.3);
    }

    .employee-name {
        font-size: 21px;
        font-weight: 700;
        color: #ffffff;
        margin: 14px 0 6px;
        letter-spacing: 0.5px;
    }

    .employee-role {
        font-size: 13.5px;
        color: #a0aec0;
        margin: 0;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 1.5px;
    }

    /* Menu */
    .menu-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .menu-link {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 15px 20px;
        color: #cbd5e1;
        text-decoration: none;
        border-radius: 14px;
        margin-bottom: 10px;
        transition: all 0.35s ease;
        font-size: 15.5px;
        font-weight: 500;
        position: relative;
        overflow: hidden;
    }

    .menu-link i {
        font-size: 23px;
        width: 28px;
        text-align: center;
        transition: all 0.3s ease;
    }

    /* Hover Effect */
    .menu-link:hover {
        background: rgba(72, 187, 120, 0.15);
        color: #48bb78;
        transform: translateX(10px);
    }

    .menu-link:hover i {
        color: #48bb78;
        transform: scale(1.2);
    }

    /* Active State - Green */
    .menu-link.active {
        background: linear-gradient(135deg, #48bb78, #38a169);
        color: #ffffff;
        font-weight: 700;
        box-shadow: 0 8px 25px rgba(72, 187, 120, 0.45);
        transform: translateX(6px);
    }

    .menu-link.active i {
        color: #ffffff;
        transform: scale(1.15);
    }

    /* Left Accent Bar */
    .menu-link::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        width: 5px;
        height: 100%;
        background: #48bb78;
        transform: scaleY(0);
        transition: transform 0.3s ease;
    }

    .menu-link:hover::before,
    .menu-link.active::before {
        transform: scaleY(1);
    }

    .menu-link.active::before {
        background: #fff;
        width: 6px;
    }

    /* Badge Style */
    .badge {
        background: #f56565;
        color: white;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        margin-left: auto;
        box-shadow: 0 4px 12px rgba(245, 101, 101, 0.4);
    }

   /* Logout Button - Red */
    .logout-section {
        margin-top: auto;
        padding-top: 28px;
        padding-bottom: 20px;
        border-top: 1px solid #334155;
    }

    .logout-link {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 15px 20px;
        background: rgba(239, 68, 68, 0.15);
        border: 1px solid rgba(239, 68, 68, 0.3);
        color: #fca5a5;
        font-size: 15.5px;
        font-weight: 600;
        cursor: pointer;
        border-radius: 14px;
        transition: all 0.35s ease;
    }

    .logout-link:hover {
        background: #dc2626;
        color: white;
        transform: translateX(10px);
        border-color: #dc2626;
        box-shadow: 0 8px 25px rgba(220, 38, 38, 0.4);
    }

    .logout-link i {
        font-size: 23px;
    }

    .logout-link:hover i {
        transform: scale(1.2);
    }



    /* Scrollbar */
    .sidebar::-webkit-scrollbar {
        width: 6px;
    }
    .sidebar::-webkit-scrollbar-thumb {
        background: #4a5568;
        border-radius: 3px;
    }
</style>
<?php /**PATH C:\Users\user\Desktop\complaints\Vehicle Management System\Vehicle Management System\Vehicle Management System\resources\views/layouts/partials/driver/_sidebar.blade.php ENDPATH**/ ?>