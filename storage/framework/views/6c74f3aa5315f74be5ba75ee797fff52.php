<form action="<?php echo e(request()->url()); ?>#premium-fleet" method="GET">
    <div class="search-form-row">
        <div class="search-input-group">
            <input type="text" name="search_brand" value="<?php echo e(request('search_brand')); ?>" placeholder="Vehicle Name / Brand">
        </div>
        <div class="search-input-group">
            <select name="search_type">
                <option value="">All Types</option>
                <?php
                    $companyContext = $company_name ?? request()->company_name;
                    $carTypes = \App\Models\Car::where('company_name', $companyContext)
                        ->distinct()
                        ->pluck('type')
                        ->filter()
                        ->unique();
                ?>
                <?php $__currentLoopData = $carTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($type); ?>" <?php echo e(request('search_type') == $type ? 'selected' : ''); ?>><?php echo e($type); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="search-input-group">
            <select name="search_availability">
                <option value="">All Statuses</option>
                <option value="available" <?php echo e(request('search_availability') == 'available' ? 'selected' : ''); ?>>Available</option>
                <option value="busy" <?php echo e(request('search_availability') == 'busy' ? 'selected' : ''); ?>>Busy</option>
            </select>
        </div>
        <div class="search-btn-group">
            <button type="submit" class="btn-search-fleet">
                <i class="fas fa-search"></i>
                <span>SEARCH</span>
            </button>
        </div>
    </div>
</form>
<?php /**PATH C:\Users\user\Desktop\complaints\Vehicle Management System\Vehicle Management System\Vehicle Management System\resources\views/user/partials/_fleet_search_form.blade.php ENDPATH**/ ?>