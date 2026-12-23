<footer class="vms-shell-footer">
    <div class="vms-shell-footer-brand">
        <span class="vms-shell-mark">VMS</span>
        <div>
            <strong>{{ $setting->siteTitle ?? ($global_setting->siteTitle ?? 'Vehicle Management System') }}</strong>
            <small>Fleet, fuel, and assignments</small>
        </div>
    </div>
    <div class="vms-shell-footer-meta">
        <span>© {{ date('Y') }}</span>
        <span>All rights reserved</span>
    </div>
</footer>
