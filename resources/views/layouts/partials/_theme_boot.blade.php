{{-- Apply the saved appearance before the page paints, so a menu click does not flash the light theme. --}}
@php $themeRole = $themeRole ?? 'admin'; @endphp
<script>
(function () {
    var role = @json($themeRole);
    try {
        var mode = localStorage.getItem('app_mode_' + role) || 'light';
        var theme = localStorage.getItem('app_theme_' + role) || 'blush';
        var font = localStorage.getItem('app_font_' + role) || 'default';
        var color = localStorage.getItem('app_font_color_' + role);
        var bright = parseInt(localStorage.getItem('app_brightness_' + role) || '100', 10);
        var colors = {purple:'#7c3aed',blue:'#2563eb',cyan:'#0891b2',green:'#16a34a',orange:'#ea580c',blush:'#facc15',brown:'#92400e',teal:'#0f766e'};
        var fontStacks = {roboto:"'Roboto', sans-serif",poppins:"'Poppins', sans-serif",inter:"'Inter', sans-serif",opensans:"'Open Sans', sans-serif",montserrat:"'Montserrat', sans-serif",ubuntu:"'Ubuntu', sans-serif",raleway:"'Raleway', sans-serif",lato:"'Lato', sans-serif",oswald:"'Oswald', sans-serif"};
        var accent = colors[theme] || '#facc15';
        if (!color || color.toLowerCase() === '#1e293b' || color.toLowerCase() === '#e5e7eb') {
            color = mode === 'dark' ? '#e5e7eb' : '#1e293b';
        }
        var root = document.documentElement;
        root.setAttribute('data-theme-role', role);
        root.style.setProperty('--ui-font-color', color);
        root.style.setProperty('--ui-brightness', String(Math.max(60, Math.min(140, bright)) / 100));
        root.style.setProperty('--admin-accent', accent);
        root.style.setProperty('--admin-primary', accent);
        root.style.setProperty('--admin-hover-gradient', 'linear-gradient(135deg, ' + accent + ', ' + accent + ')');
        if (mode === 'dark') root.classList.add('dark-mode');
        root.className = root.className.replace(/theme-\S+/g, '').trim();
        root.classList.add('theme-' + theme);
        if (font && font !== 'default' && fontStacks[font]) {
            root.classList.add('font-' + font);
            root.classList.add('has-custom-font');
            root.style.setProperty('--vms-font', fontStacks[font]);
        }
        window.__vmsPaint = function () {
            if (!document.body) return;
            if (mode === 'dark') document.body.classList.add('dark-mode');
            else document.body.classList.add('light-mode');
            if (font && font !== 'default') document.body.classList.add('font-' + font);
            document.body.className = document.body.className.replace(/theme-\S+/g, '').trim();
            document.body.classList.add('theme-' + theme);
        };
        if (document.body) window.__vmsPaint();
    } catch (e) {}
})();
</script>
<style>
html.dark-mode,
html.dark-mode body,
html.dark-mode section.content,
html.dark-mode .sub-header-bar,
html.dark-mode .card,
html.dark-mode .card .body,
html.dark-mode .card .header,
html.dark-mode .block-header,
html.dark-mode .widget,
html.dark-mode .info-box,
html.dark-mode .stat-card,
html.dark-mode .dashboard-card,
html.dark-mode .modern-soft-card,
html.dark-mode .container-fluid > .card {
    background: #0b1220 !important;
    color: var(--ui-font-color, #e5e7eb) !important;
}
html.dark-mode .sub-header-bar {
    border-bottom-color: #1f2937 !important;
}
html.dark-mode .card,
html.dark-mode .modern-soft-card,
html.dark-mode .stat-card,
html.dark-mode .dashboard-card {
    border: 1px solid #1f2937 !important;
    box-shadow: none !important;
}
html.dark-mode table tbody tr,
html.dark-mode table tbody td {
    background: #111827 !important;
    color: var(--ui-font-color, #e5e7eb) !important;
    border-color: #1f2937 !important;
}
html.dark-mode table thead th {
    background: #020617 !important;
    color: var(--admin-accent, #facc15) !important;
}
html.dark-mode .form-control,
html.dark-mode input,
html.dark-mode select,
html.dark-mode textarea {
    background: #111827 !important;
    color: #e5e7eb !important;
    border-color: #334155 !important;
}
html.dark-mode .badge,
html.dark-mode .nav-badge,
html.dark-mode .status-pill,
html.dark-mode .status-pill-admin,
html.dark-mode .label {
    background: #facc15 !important;
    color: #0f172a !important;
}
html.dark-mode .badge-danger,
html.dark-mode .bg-danger,
html.dark-mode .nav-badge.bg-danger,
html.dark-mode .status-pill.status-rejected,
html.dark-mode .spa-danger {
    background: #dc2626 !important;
    color: #ffffff !important;
}
html.dark-mode .badge-success,
html.dark-mode .bg-success,
html.dark-mode .status-pill.status-approved,
html.dark-mode .spa-approved {
    background: #15803d !important;
    color: #ffffff !important;
}
html.dark-mode .badge-info,
html.dark-mode .bg-info,
html.dark-mode .spa-info {
    background: #1d4ed8 !important;
    color: #ffffff !important;
}
html.dark-mode .badge-warning,
html.dark-mode .bg-warning,
html.dark-mode .status-pill.status-pending,
html.dark-mode .spa-pending {
    background: #facc15 !important;
    color: #0f172a !important;
}
html.dark-mode .badge-primary,
html.dark-mode .bg-primary {
    background: #4f46e5 !important;
    color: #ffffff !important;
}
html.dark-mode .modern-card,
html.dark-mode .settings-index-card,
html.dark-mode section.content .box,
html.dark-mode section.content .panel,
html.dark-mode section.content .widget {
    background: #111827 !important;
    color: #e5e7eb !important;
    border-color: #1f2937 !important;
    box-shadow: none !important;
}
html.dark-mode .modern-card h3,
html.dark-mode .modern-card h2,
html.dark-mode .section-header h2,
html.dark-mode .block-header h2 {
    color: #f8fafc !important;
}
html.dark-mode .modern-card p,
html.dark-mode .section-header p {
    color: #cbd5e1 !important;
}
html.dark-mode .btn-soft-blue,
html.dark-mode .btn-soft-green,
html.dark-mode .btn-soft-orange,
html.dark-mode .btn-soft-pink,
html.dark-mode .btn-soft-purple,
html.dark-mode .btn-action {
    background: #1e293b !important;
    color: #f8fafc !important;
}
html.dark-mode .dash-panel,
html.dark-mode .welcome-banner {
    background: #111827 !important;
    border-color: #1f2937 !important;
    color: #e5e7eb !important;
}
html.dark-mode .dash-panel-title,
html.dark-mode .fleet-big-number,
html.dark-mode .fleet-breakdown-value,
html.dark-mode .welcome-title {
    color: #f8fafc !important;
}
html.dark-mode .dash-panel-subtitle,
html.dark-mode .fleet-big-label,
html.dark-mode .fleet-breakdown-label,
html.dark-mode .fleet-breakdown-extra,
html.dark-mode .donut-legend-label {
    color: #cbd5e1 !important;
}
html.dark-mode .fleet-breakdown-row {
    border-bottom-color: #1f2937 !important;
}
html.dark-mode .apexcharts-canvas,
html.dark-mode .apexcharts-svg,
html.dark-mode .apexcharts-inner,
html.dark-mode .apexcharts-graphical {
    background: transparent !important;
}
html.dark-mode .apexcharts-text,
html.dark-mode .apexcharts-legend-text {
    fill: #e5e7eb !important;
    color: #e5e7eb !important;
}
html.dark-mode .apexcharts-gridline,
html.dark-mode .apexcharts-xaxis-tick,
html.dark-mode .apexcharts-yaxis line {
    stroke: #334155 !important;
}
html.dark-mode .vms-profile-dropdown,
html.dark-mode .premium-dropdown-menu,
html.dark-mode .vms-h-dropdown {
    background: #111827 !important;
    color: #e5e7eb !important;
    border: 1px solid #1f2937 !important;
}
html.dark-mode .vms-pd-header,
html.dark-mode .p-dropdown-header,
html.dark-mode .vms-h-dropdown-header {
    background: #0f172a !important;
    border-bottom-color: #1f2937 !important;
}
html.dark-mode .vms-pd-name,
html.dark-mode .vms-pd-item,
html.dark-mode .p-dropdown-item,
html.dark-mode .vms-h-dropdown-item,
html.dark-mode .vms-h-item-title {
    color: #e5e7eb !important;
}
html.dark-mode .vms-pd-role,
html.dark-mode .vms-h-item-time {
    color: #94a3b8 !important;
}
html.dark-mode .vms-pd-item:hover,
html.dark-mode .p-dropdown-item:hover,
html.dark-mode .vms-h-dropdown-item:hover {
    background: #1e293b !important;
    color: #f8fafc !important;
}
html.dark-mode .vms-pd-divider {
    background: #1f2937 !important;
}
html.dark-mode .vms-pd-status-input,
html.dark-mode .btn-icon,
html.dark-mode .btn-default,
html.dark-mode .btn-light {
    background: #1e293b !important;
    color: #e5e7eb !important;
    border-color: #334155 !important;
}
html.dark-mode .btn-icon i {
    color: #e5e7eb !important;
}
html.dark-mode td .btn,
html.dark-mode td a[class*="btn"],
html.dark-mode td button[class*="btn"],
html.dark-mode .btn-action-admin,
html.dark-mode .btn-icon-mini {
    background: #1e293b !important;
    border-color: #475569 !important;
    color: #f8fafc !important;
}
html.dark-mode td .btn i,
html.dark-mode td a i,
html.dark-mode td button i,
html.dark-mode .btn-action-admin i {
    color: #f8fafc !important;
}
html.dark-mode .btn-admin-view,
html.dark-mode td .btn-info {
    background: #1e3a8a !important;
    border-color: #60a5fa !important;
    color: #dbeafe !important;
}
html.dark-mode .btn-admin-edit,
html.dark-mode td .btn-warning {
    background: #78350f !important;
    border-color: #fbbf24 !important;
    color: #fde68a !important;
}
html.dark-mode .btn-admin-danger,
html.dark-mode td .btn-danger {
    background: #7f1d1d !important;
    border-color: #f87171 !important;
    color: #fecaca !important;
}
html.dark-mode .btn-admin-success,
html.dark-mode td .btn-success {
    background: #7c2d12 !important;
    border-color: #fb923c !important;
    color: #ffedd5 !important;
}
html.dark-mode .btn-admin-view i,
html.dark-mode .btn-admin-edit i,
html.dark-mode .btn-admin-danger i,
html.dark-mode .btn-admin-success i,
html.dark-mode td .btn-info i,
html.dark-mode td .btn-warning i,
html.dark-mode td .btn-danger i,
html.dark-mode td .btn-success i {
    color: inherit !important;
}
html.has-custom-font body,
html.has-custom-font section.content,
html.has-custom-font .card,
html.has-custom-font .modern-soft-card,
html.has-custom-font .dash-panel,
html.has-custom-font .sidebar,
html.has-custom-font .menu-link,
html.has-custom-font h1,
html.has-custom-font h2,
html.has-custom-font h3,
html.has-custom-font h4,
html.has-custom-font h5,
html.has-custom-font h6,
html.has-custom-font p,
html.has-custom-font span,
html.has-custom-font td,
html.has-custom-font th,
html.has-custom-font label,
html.has-custom-font input,
html.has-custom-font textarea,
html.has-custom-font select,
html.has-custom-font button,
html.has-custom-font a,
html.has-custom-font li,
html.has-custom-font small,
html.has-custom-font div {
    font-family: var(--vms-font) !important;
}
html.has-custom-font .zmdi,
html.has-custom-font i.zmdi {
    font-family: 'Material-Design-Iconic-Font' !important;
}
html.has-custom-font .fas,
html.has-custom-font i.fas,
html.has-custom-font .fa-solid {
    font-family: 'Font Awesome 6 Free' !important;
    font-weight: 900 !important;
}
html.has-custom-font .far,
html.has-custom-font i.far,
html.has-custom-font .fa-regular {
    font-family: 'Font Awesome 6 Free' !important;
    font-weight: 400 !important;
}
html.has-custom-font .fab,
html.has-custom-font i.fab,
html.has-custom-font .fa-brands {
    font-family: 'Font Awesome 6 Brands' !important;
}
html.dark-mode .page-title-main,
html.dark-mode .bc-home,
html.dark-mode .bc-active,
html.dark-mode .card h2,
html.dark-mode .card h2 small,
html.dark-mode .card .header h2 {
    color: var(--ui-font-color, #e5e7eb) !important;
}
.vms-menu-toggle {
    display: none;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    margin-right: 8px;
    border: 0;
    border-radius: 10px;
    background: #334155;
    color: #f8fafc;
    cursor: pointer;
}
@media (max-width: 991px) {
    .vms-menu-toggle { display: inline-flex !important; }
    .sidebar { transform: translateX(-105%) !important; }
    .sidebar.open { transform: translateX(0) !important; }
    section.content { margin-left: 0 !important; width: 100% !important; max-width: 100% !important; }
    .header-center { display: none !important; }
    .company-name-text {
        max-width: 38vw !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
    }
    .header-container, .header-left, .header-right { gap: 8px !important; min-width: 0 !important; }
    .card .body, .table-responsive, .dataTables_wrapper { overflow-x: auto !important; }
    .dash-row, .welcome-banner { flex-direction: column !important; align-items: stretch !important; }
    .vms-profile-dropdown, .vms-h-dropdown, .premium-dropdown-menu {
        max-width: calc(100vw - 16px) !important;
        right: 8px !important;
    }
    #sidebarOverlay.open, .overlay.open {
        display: block !important;
        position: fixed !important;
        inset: 0 !important;
        background: rgba(15, 23, 42, 0.55) !important;
        z-index: 1050 !important;
    }
}
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var sidebar = document.querySelector('.sidebar');
    var left = document.querySelector('.header-left, .navbar-left, .navbar-brand');
    if (!sidebar || !left || document.getElementById('vmsMenuToggle')) return;
    var btn = document.createElement('button');
    btn.type = 'button';
    btn.id = 'vmsMenuToggle';
    btn.className = 'vms-menu-toggle';
    btn.setAttribute('aria-label', 'Open menu');
    btn.innerHTML = '<i class="fas fa-bars"></i>';
    left.insertBefore(btn, left.firstChild);
    var overlay = document.getElementById('sidebarOverlay') || document.querySelector('.overlay');
    function closeMenu() {
        sidebar.classList.remove('open');
        if (overlay) overlay.classList.remove('open');
    }
    btn.addEventListener('click', function () {
        sidebar.classList.toggle('open');
        if (overlay) overlay.classList.toggle('open');
    });
    if (overlay) overlay.addEventListener('click', closeMenu);
    sidebar.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            if (window.innerWidth <= 991) closeMenu();
        });
    });
});
</script>
