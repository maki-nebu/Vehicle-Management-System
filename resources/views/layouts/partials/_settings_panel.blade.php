<aside id="custom_settings_sidebar" class="right-sidebar">
    <div class="sidebar-header-settings">
        <div class="d-flex align-items-center gap-2">
            @if(isset($global_setting->logo_white) && $global_setting->logo_white)
                <img src="{{ asset('uploads/Setting/'.$global_setting->logo_white) }}" alt="Logo" style="height: 30px; width: auto;">
            @else
                <i class="zmdi zmdi-settings"></i>
            @endif
            <h5>{{ $global_setting->siteTitle ?? 'Settings' }}</h5>
        </div>
        <button class="close-sidebar" onclick="closeSettingsSidebar()">
            <i class="zmdi zmdi-close"></i>
        </button>
    </div>
    
    <div class="settings-content">
        <!-- Theme Mode -->
        <div class="settings-card">
            <h6><i class="zmdi zmdi-brightness-6"></i> Theme Mode</h6>
            <div class="theme-mode-options">
                <div class="mode-option">
                    <input type="radio" name="themeMode" id="lighttheme" value="light" checked>
                    <label for="lighttheme">
                        <i class="zmdi zmdi-brightness-5"></i>
                        <span>Light</span>
                    </label>
                </div>
                <div class="mode-option">
                    <input type="radio" name="themeMode" id="darktheme" value="dark">
                    <label for="darktheme">
                        <i class="zmdi zmdi-brightness-3"></i>
                        <span>Dark</span>
                    </label>
                </div>
            </div>
        </div>
        
        <!-- Color Skins - 8 colors, 2 rows x 4 columns -->
        <div class="settings-card">
            <h6><i class="zmdi zmdi-palette"></i> Color Theme</h6>
            <ul class="choose-skin list-unstyled">
                <li data-theme="purple"><div class="color-circle purple"></div><span>Purple</span></li>
                <li data-theme="blue"><div class="color-circle blue"></div><span>Blue</span></li>
                <li data-theme="cyan"><div class="color-circle cyan"></div><span>Cyan</span></li>
                <li data-theme="green"><div class="color-circle green"></div><span>Green</span></li>
                <li data-theme="orange"><div class="color-circle orange"></div><span>Orange</span></li>
                <li data-theme="blush" class="active"><div class="color-circle yellow"></div><span>Yellow</span></li>
                <li data-theme="brown"><div class="color-circle brown"></div><span>Brown</span></li>
                <li data-theme="teal"><div class="color-circle teal"></div><span>Teal</span></li>
            </ul>
        </div>
        
        <!-- Font color -->
        <div class="settings-card">
            <h6><i class="zmdi zmdi-format-color-text"></i> Font Color</h6>
            <div style="display:flex;align-items:center;gap:12px;">
                <input type="color" id="fontColorPicker" value="#1e293b" style="width:52px;height:40px;border:none;background:transparent;cursor:pointer;">
                <span id="fontColorValue" style="font-weight:700;letter-spacing:0.4px;">#1E293B</span>
            </div>
        </div>

        <!-- Brightness -->
        <div class="settings-card">
            <h6><i class="zmdi zmdi-brightness-6"></i> Brightness</h6>
            <input type="range" id="brightnessRange" min="60" max="140" value="100" style="width:100%;">
            <div style="margin-top:8px;font-weight:700;"><span id="brightnessValue">100</span>%</div>
        </div>

        <!-- Font Style -->
        <div class="settings-card">
            <h6><i class="zmdi zmdi-format-size"></i> Font Style</h6>
            <ul class="choose-font list-unstyled">
                <li data-font="default" class="active"><span style="font-family: 'Segoe UI', sans-serif;">Default</span></li>
                <li data-font="roboto"><span style="font-family: 'Roboto', sans-serif;">Roboto</span></li>
                <li data-font="poppins"><span style="font-family: 'Poppins', sans-serif;">Poppins</span></li>
                <li data-font="inter"><span style="font-family: 'Inter', sans-serif;">Inter</span></li>
                <li data-font="opensans"><span style="font-family: 'Open Sans', sans-serif;">Open Sans</span></li>
                <li data-font="montserrat"><span style="font-family: 'Montserrat', sans-serif;">Montserrat</span></li>
                <li data-font="ubuntu"><span style="font-family: 'Ubuntu', sans-serif;">Ubuntu</span></li>
                <li data-font="raleway"><span style="font-family: 'Raleway', sans-serif;">Raleway</span></li>
                <li data-font="lato"><span style="font-family: 'Lato', sans-serif;">Lato</span></li>
                <li data-font="oswald"><span style="font-family: 'Oswald', sans-serif;">Oswald</span></li>
            </ul>
        </div>
        
        <!-- Save Button -->
        <div class="settings-actions">
            <button type="button" class="btn-save-settings" onclick="saveSettings()">
                <i class="zmdi zmdi-check"></i> Save Settings
            </button>
        </div>
    </div>
</aside>

{{-- Single unique overlay for settings --}}
<div id="settings-overlay" class="settings-overlay" onclick="closeSettingsSidebar()"></div>

<style>
/* ========================== */
/* SETTINGS SIDEBAR STYLES    */
/* ========================== */
/* ========================== */
/* SETTINGS SIDEBAR STYLES    */
/* ========================== */
.right-sidebar {
    width: 340px;
    position: fixed;
    right: -340px;
    top: 0;
    height: 100vh;
    background: #000000 !important; /* Pure Black Background */
    z-index: 1000000 !important;
    transition: right 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: -5px 0 30px rgba(0,0,0,0.5);
    overflow-y: auto;
    display: block !important;
    color: #e5e7eb;
}
.right-sidebar.open {
    right: 0 !important;
}

.sidebar-header-settings {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    background: #000000; /* Pure Black header */
    border-bottom: 1px solid rgba(255,255,255,0.1);
    color: #fff;
}
.sidebar-header-settings h5 {
    margin: 0;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}
.sidebar-header-settings h5 i {
    font-size: 20px;
    color: #fbbf24; /* Gold Icon */
}
.close-sidebar {
    background: rgba(255,255,255,0.1);
    border: none;
    color: #fff;
    width: 35px;
    height: 35px;
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.3s;
}
.close-sidebar:hover {
    background: rgba(255,255,255,0.2);
    transform: rotate(90deg);
    color: #ef4444;
}

.settings-content {
    padding: 20px;
}

.settings-card {
    background: #0a0a0a; /* Obsidian Dark Box */
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    border: 1px solid rgba(255,255,255,0.05);
}
.settings-card h6 {
    font-weight: 600;
    margin-bottom: 15px;
    color: #fff; /* White Title */
    display: flex;
    align-items: center;
    gap: 8px;
}
.settings-card h6 i {
    color: #fbbf24; /* Gold Icon */
    font-size: 18px;
}

/* Theme Mode Options */
.theme-mode-options {
    display: flex;
    gap: 10px;
}
.mode-option {
    flex: 1;
}
.mode-option input {
    display: none;
}
.mode-option label {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 15px;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s;
    background: #f8f9fa;
}
.mode-option label i {
    font-size: 24px;
    margin-bottom: 8px;
    color: #666;
}
.mode-option label span {
    font-size: 13px;
    font-weight: 500;
    color: #666;
}
.mode-option input:checked + label {
    border-color: #667eea;
    background: linear-gradient(135deg, rgba(102,126,234,0.1), rgba(118,75,162,0.1));
}
.mode-option input:checked + label i,
.mode-option input:checked + label span {
    color: #667eea;
}

/* Color Skin Options - 4 columns, fits sidebar width */
/* Updated by USER REQUEST: 2 rows x 4 columns */
.choose-skin {
    display: grid !important;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 15px;
.choose-skin li.active {
    border-color: #333;
    background: #fff;
}
.color-circle {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    margin-bottom: 4px;
    transition: transform 0.3s;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}
.choose-skin li:hover .color-circle,
.choose-skin li.active .color-circle {
    transform: scale(1.15);
}
.choose-skin li span {
    font-size: 9px;
    color: #666;
    font-weight: 500;
    text-align: center;
}
.choose-skin li.active span {
    color: #333;
    font-weight: 600;
}

    margin-top: 10px;
}
.btn-save-settings {
    width: 100%;
    padding: 14px 20px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
.btn-save-settings:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(102,126,234,0.4);
}
.btn-save-settings i {
    font-size: 18px;
}

/* Overlay */
.overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 1040;
    display: none;
}
/* Dedicated Settings Overlay */
.settings-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.4);
    z-index: 999999 !important; /* Just below sidebar (1000000) */
    display: none;
    backdrop-filter: blur(2px);
}
.settings-overlay.active {
    display: block !important;
}

/* ========================== */
/* DARK MODE STYLES           */
/* ========================== */
body.dark-mode,
body.dark-mode html {
    background-color: #0d1117 !important;
    color: #e6edf3 !important;
}

body.dark-mode * {
    border-color: #30363d !important;
}

/* Main Content Areas */
body.dark-mode .sidebar {
    background: #161b22 !important;
}

body.dark-mode .sidebar-header .employee-name,
body.dark-mode .sidebar-header .employee-role {
    color: #e6edf3 !important;
}

body.dark-mode .main-content,
body.dark-mode .content-wrapper,
body.dark-mode section,
body.dark-mode .container-fluid {
    background-color: #0d1117 !important;
    color: #e6edf3 !important;
}

/* Cards & Panels */
body.dark-mode .card,
body.dark-mode .panel,
body.dark-mode .box,
body.dark-mode .widget {
    background-color: #161b22 !important;
    color: #e6edf3 !important;
    border-color: #30363d !important;
    box-shadow: 0 4px 20px rgba(0,0,0,0.3) !important;
}

body.dark-mode .card-header,
body.dark-mode .panel-heading,
body.dark-mode .box-header {
    background-color: #21262d !important;
    border-color: #30363d !important;
    color: #e6edf3 !important;
}

/* Tables */
body.dark-mode .table {
    color: #e6edf3 !important;
    background: #161b22 !important;
}

body.dark-mode .table thead th {
    background-color: #21262d !important;
    color: #fff !important;
    border-color: #30363d !important;
}

body.dark-mode .table tbody tr {
    background-color: #161b22 !important;
    border-color: #30363d !important;
}

body.dark-mode .table tbody tr:nth-child(even) {
    background-color: #1c2128 !important;
}

body.dark-mode .table tbody tr:hover {
    background-color: #21262d !important;
}

body.dark-mode .table td,
body.dark-mode .table th {
    border-color: #30363d !important;
    color: #e6edf3 !important;
}

/* Navbar & Top Bar */
body.dark-mode .navbar-right,
body.dark-mode .navbar-custom,
body.dark-mode .top-navbar,
body.dark-mode nav {
    background-color: #161b22 !important;
    color: #e6edf3 !important;
}

/* Right Sidebar (Settings) */
body.dark-mode .right-sidebar {
    background: linear-gradient(180deg, #161b22 0%, #0d1117 100%) !important;
    color: #e6edf3 !important;
}

body.dark-mode .sidebar-header-settings {
    background: linear-gradient(135deg, #21262d 0%, #30363d 100%) !important;
}

body.dark-mode .settings-card {
    background: #21262d !important;
    box-shadow: 0 2px 10px rgba(0,0,0,0.3) !important;
}

body.dark-mode .settings-card h6 {
    color: #e6edf3 !important;
}

body.dark-mode .mode-option label {
    background: #161b22 !important;
    border-color: #30363d !important;
}

body.dark-mode .mode-option input:checked + label {
    background: linear-gradient(135deg, rgba(102,126,234,0.2), rgba(118,75,162,0.2)) !important;
    border-color: #667eea !important;
}

body.dark-mode .choose-skin li {
    background: #161b22 !important;
    border-color: #30363d !important;
}

body.dark-mode .choose-skin li.active {
    border-color: #e6edf3 !important;
    background: #21262d !important;
}

body.dark-mode .choose-skin li span {
    color: #8b949e !important;
}

body.dark-mode .choose-skin li.active span {
    color: #e6edf3 !important;
}

/* Form Elements */
body.dark-mode .form-control,
body.dark-mode input,
body.dark-mode select,
body.dark-mode textarea {
    background-color: #21262d !important;
    border-color: #30363d !important;
    color: #e6edf3 !important;
}

body.dark-mode .form-control:focus {
    background-color: #161b22 !important;
    border-color: #667eea !important;
}

body.dark-mode .btn-default,
body.dark-mode .btn-secondary {
    background-color: #21262d !important;
    border-color: #30363d !important;
    color: #e6edf3 !important;
}

/* Text & Headings */
body.dark-mode h1, body.dark-mode h2, body.dark-mode h3,
body.dark-mode h4, body.dark-mode h5, body.dark-mode h6 {
    color: #e6edf3 !important;
}

body.dark-mode p,
body.dark-mode span,
body.dark-mode label,
body.dark-mode td,
body.dark-mode th {
    color: #e6edf3 !important;
}

body.dark-mode .text-muted {
    color: #8b949e !important;
}

body.dark-mode a {
    color: #58a6ff !important;
}

/* Icons */
body.dark-mode i,
body.dark-mode .zmdi,
body.dark-mode .material-icons,
body.dark-mode .fa,
body.dark-mode .icon {
    color: #e6edf3 !important;
}

body.dark-mode .menu-link i,
body.dark-mode .sidebar i {
    color: #8b949e !important;
}

body.dark-mode .menu-link:hover i,
body.dark-mode .menu-link.active i {
    color: inherit !important;
}

/* Dropdowns */
body.dark-mode .dropdown-menu {
    background-color: #21262d !important;
    border-color: #30363d !important;
    box-shadow: 0 8px 24px rgba(0,0,0,0.4) !important;
}

body.dark-mode .dropdown-menu a,
body.dark-mode .dropdown-item {
    color: #e6edf3 !important;
}

body.dark-mode .dropdown-menu a:hover,
body.dark-mode .dropdown-item:hover {
    background-color: #30363d !important;
}

/* Modals */
body.dark-mode .modal-content {
    background-color: #161b22 !important;
    border-color: #30363d !important;
}

body.dark-mode .modal-header,
body.dark-mode .modal-footer {
    border-color: #30363d !important;
}

/* Alerts & Badges */
body.dark-mode .alert {
    background-color: #21262d !important;
    border-color: #30363d !important;
    color: #e6edf3 !important;
}

/* Menu Links in Dark Mode */
body.dark-mode .menu-link {
    color: #8b949e !important;
}

body.dark-mode .menu-link:hover {
    color: #e6edf3 !important;
    background: rgba(255,255,255,0.1) !important;
}

/* Scrollbar in Dark Mode */
body.dark-mode ::-webkit-scrollbar {
    width: 8px;
    background: #0d1117;
}

body.dark-mode ::-webkit-scrollbar-thumb {
    background: #30363d;
    border-radius: 4px;
}

body.dark-mode ::-webkit-scrollbar-thumb:hover {
    background: #484f58;
}

/* ====================================== */
/* FORCE ALL TEXT WHITE IN DARK MODE      */
/* ====================================== */

/* Universal text color for dark mode */
body.dark-mode,
body.dark-mode div,
body.dark-mode span,
body.dark-mode p,
body.dark-mode h1, body.dark-mode h2, body.dark-mode h3,
body.dark-mode h4, body.dark-mode h5, body.dark-mode h6,
body.dark-mode label,
body.dark-mode td,
body.dark-mode th,
body.dark-mode li,
body.dark-mode a,
body.dark-mode small,
body.dark-mode strong,
body.dark-mode b,
body.dark-mode em,
body.dark-mode i:not(.zmdi):not(.fa):not(.material-icons) {
    color: #e6edf3 !important;
}

/* Card specific - ensure all content inside cards is readable */
body.dark-mode .card *,
body.dark-mode .panel *,
body.dark-mode .box *,
body.dark-mode .widget * {
    color: #e6edf3 !important;
}

body.dark-mode .card,
body.dark-mode .card-body,
body.dark-mode .card-title,
body.dark-mode .card-text,
body.dark-mode .card-footer {
    color: #e6edf3 !important;
    background-color: #161b22 !important;
}

body.dark-mode .card-header {
    color: #ffffff !important;
    background-color: #21262d !important;
}

/* Table specific - ensure all table content is readable */
body.dark-mode table,
body.dark-mode table *,
body.dark-mode .table,
body.dark-mode .table *,
body.dark-mode .table-responsive,
body.dark-mode .table-responsive * {
    color: #e6edf3 !important;
}

body.dark-mode .table thead,
body.dark-mode .table thead tr,
body.dark-mode .table thead th {
    background-color: #21262d !important;
    color: #ffffff !important;
}

body.dark-mode .table tbody td,
body.dark-mode .table tbody tr {
    background-color: #161b22 !important;
    color: #e6edf3 !important;
}

body.dark-mode .table-striped tbody tr:nth-of-type(odd) {
    background-color: #1c2128 !important;
}

body.dark-mode .table-hover tbody tr:hover {
    background-color: #21262d !important;
}

/* Stat cards / Dashboard widgets */
body.dark-mode .stat-card,
body.dark-mode .info-box,
body.dark-mode .small-box,
body.dark-mode .dashboard-card {
    background-color: #161b22 !important;
}

body.dark-mode .stat-card *,
body.dark-mode .info-box *,
body.dark-mode .small-box *,
body.dark-mode .dashboard-card * {
    color: #e6edf3 !important;
}

/* Numbers and values in cards */
body.dark-mode .count,
body.dark-mode .number,
body.dark-mode .value,
body.dark-mode .stat-number,
body.dark-mode .card-number {
    color: #ffffff !important;
}

/* Body and main areas */
body.dark-mode body,
body.dark-mode .body,
body.dark-mode .wrapper,
body.dark-mode #wrapper,
body.dark-mode .page-content,
body.dark-mode .content {
    background-color: #0d1117 !important;
    color: #e6edf3 !important;
}

/* Override any inline styles or specific classes */
body.dark-mode [style*="color: #"],
body.dark-mode [style*="color:#"],
body.dark-mode [style*="color: rgb"] {
    color: #e6edf3 !important;
}

/* List items */
body.dark-mode ul li,
body.dark-mode ol li,
body.dark-mode .list-group-item {
    color: #e6edf3 !important;
    background-color: #161b22 !important;
}

/* Breadcrumbs */
body.dark-mode .breadcrumb,
body.dark-mode .breadcrumb-item,
body.dark-mode .breadcrumb a {
    color: #8b949e !important;
}

body.dark-mode .breadcrumb-item.active {
    color: #e6edf3 !important;
}

/* Pagination */
body.dark-mode .pagination .page-link {
    background-color: #21262d !important;
    border-color: #30363d !important;
    color: #e6edf3 !important;
}

body.dark-mode .pagination .page-item.active .page-link {
    background-color: #667eea !important;
    border-color: #667eea !important;
    color: #fff !important;
}

/* Badges */
body.dark-mode .badge {
    color: #fff !important;
}

/* Status badges - keep their colors but ensure text is visible */
body.dark-mode .badge-success,
body.dark-mode .bg-success {
    background-color: #238636 !important;
    color: #fff !important;
}

body.dark-mode .badge-danger,
body.dark-mode .bg-danger {
    background-color: #da3633 !important;
    color: #fff !important;
}

body.dark-mode .badge-warning,
body.dark-mode .bg-warning {
    background-color: #9e6a03 !important;
    color: #fff !important;
}

body.dark-mode .badge-info,
body.dark-mode .bg-info {
    background-color: #1f6feb !important;
    color: #fff !important;
}

body.dark-mode .badge-primary,
body.dark-mode .bg-primary {
    background-color: #667eea !important;
    color: #fff !important;
}

/* Buttons - Comprehensive Dark Mode Styling */
body.dark-mode .btn {
    border-color: #30363d !important;
}

body.dark-mode .btn-default,
body.dark-mode .btn-light {
    background-color: #21262d !important;
    color: #e6edf3 !important;
}

/* ========================== */
/* THEME COLOR STYLES         */
/* ========================== */

/* Purple Theme */
body.theme-purple .sidebar .menu-link.active {
    background: linear-gradient(135deg, #9c27b0, #7b1fa2) !important;
    color: #fff !important;
}
body.theme-purple .sidebar .profile-photo {
    border-color: #9c27b0 !important;
}
body.theme-purple .sidebar .menu-link:hover {
    background: rgba(156, 39, 176, 0.15) !important;
    color: #9c27b0 !important;
}
body.theme-purple .sidebar .menu-link:hover i {
    color: #9c27b0 !important;
}
body.theme-purple .sidebar .menu-link.active i {
    color: #fff !important;
}
body.theme-purple .sidebar .menu-link::before {
    background: #9c27b0 !important;
}
body.theme-purple .sidebar .badge {
    background: #9c27b0 !important;
    box-shadow: 0 4px 12px rgba(156, 39, 176, 0.4) !important;
}
body.theme-purple .btn-primary {
    background: linear-gradient(135deg, #9c27b0, #7b1fa2) !important;
    border-color: #9c27b0 !important;
}
body.theme-purple .sidebar-header-settings {
    background: linear-gradient(135deg, #9c27b0, #7b1fa2) !important;
}
body.theme-purple .settings-card h6 i {
    color: #9c27b0 !important;
}
body.theme-purple .btn-save-settings {
    background: linear-gradient(135deg, #9c27b0, #7b1fa2) !important;
}

/* Blue Theme */
body.theme-blue .sidebar .menu-link.active {
    background: linear-gradient(135deg, #2196f3, #1976d2) !important;
    color: #fff !important;
}
body.theme-blue .sidebar .profile-photo {
    border-color: #2196f3 !important;
}
body.theme-blue .sidebar .menu-link:hover {
    background: rgba(33, 150, 243, 0.15) !important;
    color: #2196f3 !important;
}
body.theme-blue .sidebar .menu-link:hover i {
    color: #2196f3 !important;
}
body.theme-blue .sidebar .menu-link.active i {
    color: #fff !important;
}
body.theme-blue .sidebar .menu-link::before {
    background: #2196f3 !important;
}
body.theme-blue .sidebar .badge {
    background: #2196f3 !important;
    box-shadow: 0 4px 12px rgba(33, 150, 243, 0.4) !important;
}
body.theme-blue .btn-primary {
    background: linear-gradient(135deg, #2196f3, #1976d2) !important;
    border-color: #2196f3 !important;
}
body.theme-blue .sidebar-header-settings {
    background: linear-gradient(135deg, #2196f3, #1976d2) !important;
}
body.theme-blue .settings-card h6 i {
    color: #2196f3 !important;
}
body.theme-blue .btn-save-settings {
    background: linear-gradient(135deg, #2196f3, #1976d2) !important;
}

/* Cyan Theme */
body.theme-cyan .sidebar .menu-link.active {
    background: linear-gradient(135deg, #00bcd4, #0097a7) !important;
    color: #fff !important;
}
body.theme-cyan .sidebar .profile-photo {
    border-color: #00bcd4 !important;
}
body.theme-cyan .sidebar .menu-link:hover {
    background: rgba(0, 188, 212, 0.15) !important;
    color: #00bcd4 !important;
}
body.theme-cyan .sidebar .menu-link:hover i {
    color: #00bcd4 !important;
}
body.theme-cyan .sidebar .menu-link.active i {
    color: #fff !important;
}
body.theme-cyan .sidebar .menu-link::before {
    background: #00bcd4 !important;
}
body.theme-cyan .sidebar .badge {
    background: #00bcd4 !important;
    box-shadow: 0 4px 12px rgba(0, 188, 212, 0.4) !important;
}
body.theme-cyan .btn-primary {
    background: linear-gradient(135deg, #00bcd4, #0097a7) !important;
    border-color: #00bcd4 !important;
}
body.theme-cyan .sidebar-header-settings {
    background: linear-gradient(135deg, #00bcd4, #0097a7) !important;
}
body.theme-cyan .settings-card h6 i {
    color: #00bcd4 !important;
}
body.theme-cyan .btn-save-settings {
    background: linear-gradient(135deg, #00bcd4, #0097a7) !important;
}

/* Green Theme */
body.theme-green .sidebar .menu-link.active {
    background: linear-gradient(135deg, #4caf50, #388e3c) !important;
    color: #fff !important;
}
body.theme-green .sidebar .profile-photo {
    border-color: #4caf50 !important;
}
body.theme-green .sidebar .menu-link:hover {
    background: rgba(76, 175, 80, 0.15) !important;
    color: #4caf50 !important;
}
body.theme-green .sidebar .menu-link:hover i {
    color: #4caf50 !important;
}
body.theme-green .sidebar .menu-link.active i {
    color: #fff !important;
}
body.theme-green .sidebar .menu-link::before {
    background: #4caf50 !important;
}
body.theme-green .sidebar .badge {
    background: #4caf50 !important;
    box-shadow: 0 4px 12px rgba(76, 175, 80, 0.4) !important;
}
body.theme-green .btn-primary {
    background: linear-gradient(135deg, #4caf50, #388e3c) !important;
    border-color: #4caf50 !important;
}
body.theme-green .sidebar-header-settings {
    background: linear-gradient(135deg, #4caf50, #388e3c) !important;
}
body.theme-green .settings-card h6 i {
    color: #4caf50 !important;
}
body.theme-green .btn-save-settings {
    background: linear-gradient(135deg, #4caf50, #388e3c) !important;
}

/* Orange Theme */
body.theme-orange .sidebar .menu-link.active {
    background: linear-gradient(135deg, #ff9800, #f57c00) !important;
    color: #fff !important;
}
body.theme-orange .sidebar .profile-photo {
    border-color: #ff9800 !important;
}
body.theme-orange .sidebar .menu-link:hover {
    background: rgba(255, 152, 0, 0.15) !important;
    color: #ff9800 !important;
}
body.theme-orange .sidebar .menu-link:hover i {
    color: #ff9800 !important;
}
body.theme-orange .sidebar .menu-link.active i {
    color: #fff !important;
}
body.theme-orange .sidebar .menu-link::before {
    background: #ff9800 !important;
}
body.theme-orange .sidebar .badge {
    background: #ff9800 !important;
    box-shadow: 0 4px 12px rgba(255, 152, 0, 0.4) !important;
}
body.theme-orange .btn-primary {
    background: linear-gradient(135deg, #ff9800, #f57c00) !important;
    border-color: #ff9800 !important;
}
body.theme-orange .sidebar-header-settings {
    background: linear-gradient(135deg, #ff9800, #f57c00) !important;
}
body.theme-orange .settings-card h6 i {
    color: #ff9800 !important;
}
body.theme-orange .btn-save-settings {
    background: linear-gradient(135deg, #ff9800, #f57c00) !important;
}

/* Blush Theme (Default - Gold) */
body.theme-blush .sidebar .menu-link.active {
    background: linear-gradient(135deg, #facc15, #f59e0b) !important;
    color: #1e293b !important;
}
body.theme-blush .sidebar .profile-photo {
    border-color: #facc15 !important;
}
body.theme-blush .sidebar .menu-link:hover {
    background: rgba(250, 204, 21, 0.15) !important;
    color: #facc15 !important;
}
body.theme-blush .sidebar .menu-link:hover i {
    color: #facc15 !important;
}
body.theme-blush .sidebar .menu-link.active i {
    color: #1e293b !important;
}
body.theme-blush .sidebar .menu-link::before {
    background: #facc15 !important;
}
body.theme-blush .sidebar .badge {
    background: #ef4444 !important;
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4) !important;
}
body.theme-blush .btn-primary {
    background: linear-gradient(135deg, #facc15, #f59e0b) !important;
    border-color: #facc15 !important;
    color: #1e293b !important;
}
body.theme-blush .sidebar-header-settings {
    background: linear-gradient(135deg, #facc15, #f59e0b) !important;
}
body.theme-blush .sidebar-header-settings h5,
body.theme-blush .sidebar-header-settings i {
    color: #1e293b !important;
}
body.theme-blush .settings-card h6 i {
    color: #f59e0b !important;
}
body.theme-blush .btn-save-settings {
    background: linear-gradient(135deg, #facc15, #f59e0b) !important;
    color: #1e293b !important;
}

/* Brown Theme */
body.theme-brown .sidebar .menu-link.active {
    background: linear-gradient(135deg, #8d6e63, #5d4037) !important;
    color: #fff !important;
}
body.theme-brown .sidebar .profile-photo {
    border-color: #8d6e63 !important;
}
body.theme-brown .sidebar .menu-link:hover {
    background: rgba(141, 110, 99, 0.15) !important;
    color: #8d6e63 !important;
}
body.theme-brown .sidebar .menu-link:hover i {
    color: #8d6e63 !important;
}
body.theme-brown .sidebar .menu-link.active i {
    color: #fff !important;
}
body.theme-brown .sidebar .menu-link::before {
    background: #8d6e63 !important;
}
body.theme-brown .sidebar .badge {
    background: #5d4037 !important;
    box-shadow: 0 4px 12px rgba(93, 64, 55, 0.4) !important;
}
body.theme-brown .btn-primary {
    background: linear-gradient(135deg, #8d6e63, #5d4037) !important;
    border-color: #8d6e63 !important;
}
body.theme-brown .sidebar-header-settings {
    background: linear-gradient(135deg, #8d6e63, #5d4037) !important;
}
body.theme-brown .settings-card h6 i {
    color: #8d6e63 !important;
}
body.theme-brown .btn-save-settings {
    background: linear-gradient(135deg, #8d6e63, #5d4037) !important;
}

/* Yellow Theme */
body.theme-yellow .sidebar .menu-link.active {
    background: linear-gradient(135deg, #ffeb3b, #fbc02d) !important;
    color: #1e293b !important;
}
body.theme-yellow .sidebar .profile-photo {
    border-color: #ffeb3b !important;
}
body.theme-yellow .sidebar .menu-link:hover {
    background: rgba(255, 235, 59, 0.2) !important;
    color: #fbc02d !important;
}
body.theme-yellow .sidebar .menu-link:hover i {
    color: #fbc02d !important;
}
body.theme-yellow .sidebar .menu-link.active i {
    color: #1e293b !important;
}
body.theme-yellow .sidebar .menu-link::before {
    background: #ffeb3b !important;
}
body.theme-yellow .sidebar .badge {
    background: #f57f17 !important;
    box-shadow: 0 4px 12px rgba(245, 127, 23, 0.4) !important;
}
body.theme-yellow .btn-primary {
    background: linear-gradient(135deg, #ffeb3b, #fbc02d) !important;
    border-color: #ffeb3b !important;
    color: #1e293b !important;
}
body.theme-yellow .sidebar-header-settings {
    background: linear-gradient(135deg, #ffeb3b, #fbc02d) !important;
}
body.theme-yellow .sidebar-header-settings h5,
body.theme-yellow .sidebar-header-settings i {
    color: #1e293b !important;
}
body.theme-yellow .settings-card h6 i {
    color: #fbc02d !important;
}
body.theme-yellow .btn-save-settings {
    background: linear-gradient(135deg, #ffeb3b, #fbc02d) !important;
    color: #1e293b !important;
}

/* Red Theme */
body.theme-red .sidebar .menu-link.active {
    background: linear-gradient(135deg, #f44336, #c62828) !important;
    color: #fff !important;
}
body.theme-red .sidebar .profile-photo {
    border-color: #f44336 !important;
}
body.theme-red .sidebar .menu-link:hover {
    background: rgba(244, 67, 54, 0.15) !important;
    color: #f44336 !important;
}
body.theme-red .sidebar .menu-link:hover i {
    color: #f44336 !important;
}
body.theme-red .sidebar .menu-link.active i {
    color: #fff !important;
}
body.theme-red .sidebar .menu-link::before {
    background: #f44336 !important;
}
body.theme-red .sidebar .badge {
    background: #c62828 !important;
    box-shadow: 0 4px 12px rgba(198, 40, 40, 0.4) !important;
}
body.theme-red .btn-primary {
    background: linear-gradient(135deg, #f44336, #c62828) !important;
    border-color: #f44336 !important;
}
body.theme-red .sidebar-header-settings {
    background: linear-gradient(135deg, #f44336, #c62828) !important;
}
body.theme-red .settings-card h6 i {
    color: #f44336 !important;
}
body.theme-red .btn-save-settings {
    background: linear-gradient(135deg, #f44336, #c62828) !important;
}

/* Teal Theme */
body.theme-teal .sidebar .menu-link.active {
    background: linear-gradient(135deg, #009688, #00695c) !important;
    color: #fff !important;
}
body.theme-teal .sidebar .profile-photo {
    border-color: #009688 !important;
}
body.theme-teal .sidebar .menu-link:hover {
    background: rgba(0, 150, 136, 0.15) !important;
    color: #009688 !important;
}
body.theme-teal .sidebar .menu-link:hover i {
    color: #009688 !important;
}
body.theme-teal .sidebar .menu-link.active i {
    color: #fff !important;
}
body.theme-teal .sidebar .menu-link::before {
    background: #009688 !important;
}
body.theme-teal .sidebar .badge {
    background: #00695c !important;
    box-shadow: 0 4px 12px rgba(0, 105, 92, 0.4) !important;
}
body.theme-teal .btn-primary {
    background: linear-gradient(135deg, #009688, #00695c) !important;
    border-color: #009688 !important;
}
body.theme-teal .sidebar-header-settings {
    background: linear-gradient(135deg, #009688, #00695c) !important;
}
body.theme-teal .settings-card h6 i {
    color: #009688 !important;
}
body.theme-teal .btn-save-settings {
    background: linear-gradient(135deg, #009688, #00695c) !important;
}

/* Theme specific overrides for save button */
body.theme-purple .btn-save-settings {
    background: linear-gradient(135deg, #9c27b0, #7b1fa2) !important;
}
body.theme-blue .btn-save-settings {
    background: linear-gradient(135deg, #2196f3, #1976d2) !important;
}
body.theme-cyan .btn-save-settings {
    background: linear-gradient(135deg, #00bcd4, #0097a7) !important;
}
body.theme-green .btn-save-settings {
    background: linear-gradient(135deg, #4caf50, #388e3c) !important;
}
body.theme-orange .btn-save-settings {
    background: linear-gradient(135deg, #ff9800, #f57c00) !important;
}
body.theme-blush .btn-save-settings {
    background: linear-gradient(135deg, #facc15, #f59e0b) !important;
}
body.theme-brown .btn-save-settings {
    background: linear-gradient(135deg, #8d6e63, #5d4037) !important;
}
body.theme-teal .btn-save-settings {
    background: linear-gradient(135deg, #009688, #00695c) !important;
}

/* ================================================ */
/* DASHBOARD SPECIFIC DARK MODE FIXES               */
/* ================================================ */

/* Dashboard Content Area */
body.dark-mode .dashboard-content {
    background: #0d1117 !important;
}

/* Welcome Section */
body.dark-mode .welcome-greeting h1 {
    color: #e6edf3 !important;
}
body.dark-mode .welcome-subtitle {
    color: #8b949e !important;
}
body.dark-mode .date-day {
    color: #8b949e !important;
}
body.dark-mode .date-full {
    color: #e6edf3 !important;
}

/* Stat Cards */
body.dark-mode .stat-card {
    background: #161b22 !important;
    box-shadow: 0 4px 12px rgba(0,0,0,0.3) !important;
}
body.dark-mode .stat-number {
    color: #ffffff !important;
}
body.dark-mode .stat-label {
    color: #8b949e !important;
}

/* Stat Card Arrow Links - Brown color as requested */
body.dark-mode .stat-link {
    background: #5d4037 !important;
    color: #fff !important;
}
body.dark-mode .stat-link:hover {
    background: #8d6e63 !important;
    color: #fff !important;
}
body.dark-mode .stat-link i {
    color: #fff !important;
}

/* Dashboard Cards */
body.dark-mode .dashboard-card {
    background: #161b22 !important;
    box-shadow: 0 4px 12px rgba(0,0,0,0.3) !important;
}
body.dark-mode .dashboard-card .card-header {
    background: #21262d !important;
    border-color: #30363d !important;
}
body.dark-mode .dashboard-card .card-header h2 {
    color: #e6edf3 !important;
}
body.dark-mode .view-all-link {
    color: #58a6ff !important;
}
body.dark-mode .view-all-link:hover {
    color: #79c0ff !important;
}

/* Table in Dashboard */
body.dark-mode .table-modern-dashboard thead th {
    background: #21262d !important;
    color: #e6edf3 !important;
    border-color: #30363d !important;
}
body.dark-mode .table-modern-dashboard tbody td {
    background: #161b22 !important;
    color: #e6edf3 !important;
    border-color: #30363d !important;
}
body.dark-mode .table-modern-dashboard tbody tr:hover {
    background: #21262d !important;
}
body.dark-mode .employee-name {
    color: #e6edf3 !important;
}
body.dark-mode .employee-avatar {
    background: #30363d !important;
    color: #e6edf3 !important;
}
body.dark-mode .destination-text {
    color: #8b949e !important;
}
body.dark-mode .date-text {
    color: #8b949e !important;
}

/* Status Pills - Keep colorful but visible */
body.dark-mode .status-pill.status-pending {
    background: rgba(245, 158, 11, 0.2) !important;
    color: #fbbf24 !important;
}
body.dark-mode .status-pill.status-approved {
    background: rgba(16, 185, 129, 0.2) !important;
    color: #34d399 !important;
}
body.dark-mode .status-pill.status-rejected {
    background: rgba(239, 68, 68, 0.2) !important;
    color: #f87171 !important;
}

/* Action Button in Table */
body.dark-mode .action-btn-sm {
    background: #667eea !important;
    color: #fff !important;
}
body.dark-mode .action-btn-sm:hover {
    background: #5a6fd6 !important;
}

/* Quick Actions Section */
body.dark-mode .quick-action-item {
    border-color: #30363d !important;
}
body.dark-mode .quick-action-item:hover {
    background: #21262d !important;
}

/* Quick Action Icons */
body.dark-mode .action-icon {
    background: #30363d !important;
}
body.dark-mode .action-icon i {
    color: #79c0ff !important;
}
body.dark-mode .quick-action-item:hover .action-icon {
    background: #3b82f6 !important;
}
body.dark-mode .quick-action-item:hover .action-icon i {
    color: #fff !important;
}

/* Quick Action Text */
body.dark-mode .action-title {
    color: #e6edf3 !important;
}
body.dark-mode .action-desc {
    color: #8b949e !important;
}

/* Quick Action Arrow - Brown as requested */
body.dark-mode .action-arrow {
    color: #8d6e63 !important;
}
body.dark-mode .quick-action-item:hover .action-arrow {
    color: #a1887f !important;
}

/* Empty State */
body.dark-mode .empty-state {
    color: #8b949e !important;
}
body.dark-mode .empty-state i {
    color: #484f58 !important;
}

/* ================================================ */
/* REPORTS / PAPER FORMAT - ALWAYS WHITE            */
/* ================================================ */

/* Paper Sheet - Main report container - MUST stay white */
body.dark-mode .paper-sheet,
body.dark-mode .report-paper,
body.dark-mode .paper-format,
body.dark-mode .print-area,
body.dark-mode .invoice,
body.dark-mode .receipt,
body.dark-mode .document-preview,
body.dark-mode #print-area {
    background: #ffffff !important;
    background-color: #ffffff !important;
    color: #1a1a2e !important;
    box-shadow: 0 0 20px rgba(0,0,0,0.3) !important;
}

/* All text inside paper sheet must be dark */
body.dark-mode .paper-sheet *,
body.dark-mode .report-paper *,
body.dark-mode .paper-format *,
body.dark-mode .print-area *,
body.dark-mode #print-area * {
    color: #1a1a2e !important;
    background-color: transparent !important;
}

/* Specific elements inside paper */
body.dark-mode .paper-sheet h1,
body.dark-mode .paper-sheet h2,
body.dark-mode .paper-sheet h3,
body.dark-mode .paper-sheet h4,
body.dark-mode .paper-sheet p,
body.dark-mode .paper-sheet span,
body.dark-mode .paper-sheet td,
body.dark-mode .paper-sheet th {
    color: #1a1a2e !important;
}

/* Tables inside paper */
body.dark-mode .paper-sheet table,
body.dark-mode .paper-sheet .report-table,
body.dark-mode .paper-sheet .summary-table {
    background: #ffffff !important;
    background-color: #ffffff !important;
}

body.dark-mode .paper-sheet table th {
    background: #f8f9fa !important;
    background-color: #f8f9fa !important;
    color: #000 !important;
}

body.dark-mode .paper-sheet table td {
    background: #ffffff !important;
    background-color: #ffffff !important;
    color: #333 !important;
}

/* Stat boxes in reports */
body.dark-mode .paper-sheet .stat-box {
    background: #f8f9fa !important;
    background-color: #f8f9fa !important;
    border-color: #ddd !important;
}

/* Report page background can stay dark */
body.dark-mode .report-page {
    background: #0d1117 !important;
}

/* Keep header/breadcrumb readable in dark mode */
body.dark-mode .report-page .block-header h2 {
    color: #e6edf3 !important;
}

body.dark-mode .report-page .breadcrumb-item a {
    color: #8b949e !important;
}

body.dark-mode .report-page .breadcrumb-item.active {
    color: #e6edf3 !important;
}

/* Font Styles Dark Mode */
body.dark-mode .choose-font li {
    background: #161b22 !important;
    border-color: #30363d !important;
}
body.dark-mode .choose-font li.active {
    border-color: #667eea !important;
    background: rgba(102,126,234,0.2) !important;
}
body.dark-mode .choose-font li span {
    color: #e6edf3 !important;
}

/* ================================================ */
/* REQUESTS PAGE DARK MODE                          */
/* ================================================ */

/* Requests Page Background */
body.dark-mode .requests-page {
    background: #0d1117 !important;
}

/* Requests Card */
body.dark-mode .requests-card {
    background: #161b22 !important;
    box-shadow: 0 4px 12px rgba(0,0,0,0.3) !important;
}

body.dark-mode .requests-card .header {
    background: #21262d !important;
    border-color: #30363d !important;
}

body.dark-mode .requests-card .header h2 {
    color: #e6edf3 !important;
}

/* ID Badge - Dark Background as requested */
body.dark-mode .id-badge {
    background: #000000 !important;
    color: #ffffff !important;
    border: 1px solid #30363d;
}

/* Employee Info */
body.dark-mode .employee-avatar {
    background: #30363d !important;
    color: #e6edf3 !important;
}

body.dark-mode .employee-text .name {
    color: #e6edf3 !important;
}

body.dark-mode .employee-text .role {
    color: #8b949e !important;
}

/* Route Info */
body.dark-mode .route-point .location {
    color: #e6edf3 !important;
}

/* Date Info */
body.dark-mode .date-info .date {
    color: #e6edf3 !important;
}

body.dark-mode .date-info .time {
    color: #8b949e !important;
}

/* Purpose Text */
body.dark-mode .purpose-text {
    color: #8b949e !important;
}

/* Table Modern */
body.dark-mode .table-modern thead th {
    background: #21262d !important;
    color: #8b949e !important;
    border-color: #30363d !important;
}

body.dark-mode .table-modern tbody td {
    background: #161b22 !important;
    color: #e6edf3 !important;
    border-color: #30363d !important;
}

body.dark-mode .table-modern tbody tr:hover {
    background-color: #21262d !important;
}

/* Action Buttons */
body.dark-mode .btn-action.btn-review {
    background: #667eea !important;
    color: #fff !important;
}

body.dark-mode .btn-action.btn-review:hover {
    background: #5a6fd6 !important;
}

body.dark-mode .btn-action.btn-view {
    background: #21262d !important;
    border-color: #30363d !important;
    color: #e6edf3 !important;
}

body.dark-mode .btn-action.btn-view:hover {
    background: #30363d !important;
    color: #fff !important;
}

/* Status Dots text */
body.dark-mode .status-dot + * {
    color: #e6edf3 !important;
}

/* ================================================ */
/* AVAILABLE CARS DARK MODE                         */
/* ================================================ */

/* Car Card - BLACK as requested */
body.dark-mode .car-card {
    background: #000000 !important;
    border-color: #30363d !important;
    box-shadow: 0 4px 12px rgba(255,255,255,0.05) !important;
}

body.dark-mode .car-card:hover {
    box-shadow: 0 8px 24px rgba(255,255,255,0.1) !important;
    transform: translateY(-5px);
    border-color: #555 !important;
}

body.dark-mode .car-image {
    background: #111 !important;
    border-color: #333 !important;
}

body.dark-mode .car-info h6 {
    color: #ffffff !important;
}

body.dark-mode .car-info .plate {
    background: #222 !important;
    color: #e6edf3 !important;
    border: 1px solid #333;
}

body.dark-mode .car-info .capacity {
    color: #aaa !important;
}

body.dark-mode .car-info .capacity i {
    color: #aaa !important;
}

body.dark-mode .status-badge {
    background: rgba(16, 185, 129, 0.2) !important;
    color: #34d399 !important;
}

/* Block Header */
body.dark-mode .block-header h2 {
    color: #e6edf3 !important;
}

body.dark-mode .breadcrumb-item a {
    color: #8b949e !important;
}

body.dark-mode .breadcrumb-item.active {
    color: #e6edf3 !important;
}

/* Filter Badge */
body.dark-mode .status-filter-badge {
    color: #8b949e !important;
}

body.dark-mode .clear-filter {
    color: #f87171 !important;
}


/* ========================== */
/* NAVBAR ICONS HOVER STYLES  */
/* ========================== */

/* Purple */
body.theme-purple .navbar-nav .nav-link:hover,
body.theme-purple .navbar-nav .nav-link:hover i {
    color: #9c27b0 !important;
    background: transparent !important;
}

/* Blue */
body.theme-blue .navbar-nav .nav-link:hover,
body.theme-blue .navbar-nav .nav-link:hover i {
    color: #2196f3 !important;
    background: transparent !important;
}

/* Cyan */
body.theme-cyan .navbar-nav .nav-link:hover,
body.theme-cyan .navbar-nav .nav-link:hover i {
    color: #00bcd4 !important;
    background: transparent !important;
}

/* Green */
body.theme-green .navbar-nav .nav-link:hover,
body.theme-green .navbar-nav .nav-link:hover i {
    color: #4caf50 !important;
    background: transparent !important;
}

/* Orange */
body.theme-orange .navbar-nav .nav-link:hover,
body.theme-orange .navbar-nav .nav-link:hover i {
    color: #ff9800 !important;
    background: transparent !important;
}

/* Blush (Gold) */
body.theme-blush .navbar-nav .nav-link:hover,
body.theme-blush .navbar-nav .nav-link:hover i {
    color: #facc15 !important;
    background: transparent !important;
}

/* Brown */
body.theme-brown .navbar-nav .nav-link:hover,
body.theme-brown .navbar-nav .nav-link:hover i {
    color: #8d6e63 !important;
    background: transparent !important;
}

/* Teal */
body.theme-teal .navbar-nav .nav-link:hover,
body.theme-teal .navbar-nav .nav-link:hover i {
    color: #009688 !important;
    background: transparent !important;
}

/* Yellow */
body.theme-yellow .navbar-nav .nav-link:hover,
body.theme-yellow .navbar-nav .nav-link:hover i {
    color: #ffeb3b !important;
    background: transparent !important;
}

/* Red */
body.theme-red .navbar-nav .nav-link:hover,
body.theme-red .navbar-nav .nav-link:hover i {
    color: #f44336 !important;
    background: transparent !important;
}

/* Empty State */
body.dark-mode .empty-icon {
    color: #30363d !important;
}

body.dark-mode .empty-state h4 {
    color: #e6edf3 !important;
}

body.dark-mode .empty-state p {
    color: #8b949e !important;
}
/* Font Style Selector */
.choose-font {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    padding: 0;
    margin: 0;
}
.choose-font li {
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    padding: 10px 15px;
    border-radius: 8px;
    transition: all 0.3s;
    border: 2px solid transparent;
    background: #f8f9fa;
}
.choose-font li:hover {
    background: #e8e8e8;
}
.choose-font li.active {
    border-color: #667eea;
    background: rgba(102,126,234,0.1);
}
.choose-font li span {
    font-size: 13px;
    color: #333;
    font-weight: 500;
}

/* ========================================================== */
/* DARK MODE NAVBAR ICONS (Right Side)                        */
/* ========================================================== */
body.dark-mode .navbar-right .navbar-nav > li > a {
    color: #e6edf3 !important;
}
body.dark-mode .navbar-right .navbar-nav > li > a:hover {
    color: #fff !important;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 8px;
}
body.dark-mode .navbar-right .navbar-nav > li > a i {
    color: #e6edf3 !important;
}
body.dark-mode .navbar-right .navbar-nav > li > a:hover i {
    color: #fff !important;
}

/* Fix Dropdown menus in dark mode specifically for top navbar */
body.dark-mode .navbar-right .dropdown-menu {
    background: #21262d !important;
    border: 1px solid #30363d !important;
}
body.dark-mode .navbar-right .dropdown-menu .header {
    color: #e6edf3 !important;
    border-bottom: 1px solid #30363d;
}
body.dark-mode .navbar-right .dropdown-menu .menu li a {
    color: #c9d1d9 !important;
}
body.dark-mode .navbar-right .dropdown-menu .menu li a:hover {
    background: #161b22 !important;
    color: #58a6ff !important;
}

html.dark-mode span.badge,
html.dark-mode .badge,
html.dark-mode .nav-badge,
body.dark-mode span.badge,
body.dark-mode .nav-badge,
body.dark-mode .status-pill,
body.dark-mode .status-pill-admin {
    background: #facc15 !important;
    color: #0f172a !important;
}
body.dark-mode span.badge.badge-danger,
body.dark-mode .badge-danger,
body.dark-mode .bg-danger,
body.dark-mode .nav-badge.bg-danger {
    background: #dc2626 !important;
    color: #ffffff !important;
}
body.dark-mode span.badge.badge-success,
body.dark-mode .badge-success,
body.dark-mode .bg-success {
    background: #15803d !important;
    color: #ffffff !important;
}
body.dark-mode span.badge.badge-info,
body.dark-mode .badge-info,
body.dark-mode .bg-info {
    background: #1d4ed8 !important;
    color: #ffffff !important;
}
body.dark-mode span.badge.badge-primary,
body.dark-mode .badge-primary,
body.dark-mode .bg-primary {
    background: #4f46e5 !important;
    color: #ffffff !important;
}
body.dark-mode .card,
body.dark-mode .card .body,
body.dark-mode .card .header,
body.dark-mode section.content,
body.dark-mode .sub-header-bar,
body.dark-mode .stat-card,
body.dark-mode .dashboard-card,
body.dark-mode .modern-soft-card {
    background: #0b1220 !important;
    color: var(--ui-font-color, #e5e7eb) !important;
}

</style>
<script>
// ✅ DETECT ACTIVE ROLE FROM <body data-role="...">
const role = document.body.getAttribute('data-role') || 'guest';

// ✅ GLOBAL STORAGE KEYS (SHARED ACROSS ACTORS)
const THEME_KEY = 'app_theme_' + role;
const MODE_KEY  = 'app_mode_' + role;
const FONT_KEY  = 'app_font_' + role;
const FONT_COLOR_KEY = 'app_font_color_' + role;
const BRIGHTNESS_KEY = 'app_brightness_' + role;

const themeColors = {
    purple: '#7c3aed',
    blue: '#2563eb',
    cyan: '#0891b2',
    green: '#16a34a',
    orange: '#ea580c',
    blush: '#facc15',
    brown: '#92400e',
    teal: '#0f766e'
};

// Pending settings (preview only)
let pendingTheme = null;
let pendingMode = null;
let pendingFont = null;
let pendingFontColor = null;
let pendingBrightness = 100;

// ✅ GLOBAL FUNCTIONS FOR SIDEBAR TOGGLE
window.openSettingsSidebar = function() {
    const rightSidebar = document.getElementById('custom_settings_sidebar');
    const settingsOverlay = document.getElementById('settings-overlay');
    
    if(rightSidebar) {
        rightSidebar.classList.add('open');
        console.log('Sidebar opened');
    }
    
    if(settingsOverlay) {
        settingsOverlay.style.display = 'block';
        settingsOverlay.classList.add('active');
    }
    
    // Lock body scroll
    document.body.style.overflow = 'hidden';
};

window.closeSettingsSidebar = function() {
    const rightSidebar = document.getElementById('custom_settings_sidebar');
    const settingsOverlay = document.getElementById('settings-overlay');
    const generalOverlay = document.querySelector('.overlay');
    
    if(rightSidebar) {
        rightSidebar.classList.remove('open');
    }
    
    // Hide our specific overlay
    if(settingsOverlay) {
        settingsOverlay.style.display = 'none';
        settingsOverlay.classList.remove('active');
    }
    
    // Also hide general overlay just in case theme triggered it
    if(generalOverlay) {
        generalOverlay.style.display = 'none';
        generalOverlay.classList.remove('active');
    }
    
    // Force allow scrolling on body if theme locked it
    document.body.style.overflow = '';
    document.body.classList.remove('overlay-open');
};

window.saveSettings = function() {
    if(pendingTheme) localStorage.setItem(THEME_KEY, pendingTheme);
    if(pendingMode)  localStorage.setItem(MODE_KEY,  pendingMode);
    if(pendingFont)  localStorage.setItem(FONT_KEY,  pendingFont);
    if(pendingFontColor) localStorage.setItem(FONT_COLOR_KEY, pendingFontColor);
    localStorage.setItem(BRIGHTNESS_KEY, String(pendingBrightness));

    const btn = document.querySelector('.btn-save-settings');
    if(!btn) return;

    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="zmdi zmdi-check-circle"></i> Saved!';
    btn.style.background = 'linear-gradient(135deg, #4caf50, #388e3c)';

    setTimeout(() => {
        btn.innerHTML = originalText;
        btn.style.background = '';
        closeSettingsSidebar();
    }, 1500);
};

// ✅ INITIALIZATION
document.addEventListener('DOMContentLoaded', function() {
    console.log('Settings Script Loaded');

    // Load Saved Settings
    const savedTheme = localStorage.getItem(THEME_KEY) || 'blush';
    const savedMode  = localStorage.getItem(MODE_KEY)  || 'light';
    const savedFont  = localStorage.getItem(FONT_KEY)  || 'default';
    const savedFontColor = localStorage.getItem(FONT_COLOR_KEY) || (savedMode === 'dark' ? '#e5e7eb' : '#1e293b');
    const savedBrightness = parseInt(localStorage.getItem(BRIGHTNESS_KEY) || '100', 10);

    applyTheme(savedTheme);
    applyMode(savedMode);
    applyFont(savedFont);
    applyFontColor(savedFontColor);
    applyBrightness(savedBrightness);

    // Sync UI with saved settings
    if(savedMode === 'dark' && document.getElementById('darktheme')) {
        document.getElementById('darktheme').checked = true;
    } else if(document.getElementById('lighttheme')) {
        document.getElementById('lighttheme').checked = true;
    }

    markActiveTheme(savedTheme);
    markActiveFont(savedFont);

    pendingTheme = savedTheme;
    pendingMode  = savedMode;
    pendingFont  = savedFont;
    pendingFontColor = savedFontColor;
    pendingBrightness = savedBrightness;

    const fontColorPicker = document.getElementById('fontColorPicker');
    const fontColorValue = document.getElementById('fontColorValue');
    if (fontColorPicker) {
        fontColorPicker.value = savedFontColor;
        if (fontColorValue) fontColorValue.textContent = savedFontColor.toUpperCase();
        fontColorPicker.addEventListener('input', function () {
            applyFontColor(this.value);
            pendingFontColor = this.value;
            if (fontColorValue) fontColorValue.textContent = this.value.toUpperCase();
        });
    }

    const brightnessRange = document.getElementById('brightnessRange');
    const brightnessValue = document.getElementById('brightnessValue');
    if (brightnessRange) {
        brightnessRange.value = savedBrightness;
        if (brightnessValue) brightnessValue.textContent = savedBrightness;
        brightnessRange.addEventListener('input', function () {
            const level = parseInt(this.value, 10);
            applyBrightness(level);
            pendingBrightness = level;
            if (brightnessValue) brightnessValue.textContent = level;
        });
    }

    // Attach Click Event to Sidebar Toggle Buttons (Fallback for onclick)
    const toggleBtns = document.querySelectorAll('.js-right-sidebar');
    toggleBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            openSettingsSidebar();
        });
    });

    // Close on Overlay Click
    const overlay = document.querySelector('.overlay');
    if(overlay) {
        overlay.addEventListener('click', closeSettingsSidebar);
    }

    // Theme Preview Listeners
    document.querySelectorAll('.choose-skin li').forEach(skin => {
        skin.addEventListener('click', function() {
            const theme = this.getAttribute('data-theme');
            markActiveTheme(theme);
            applyTheme(theme);
            pendingTheme = theme;
        });
    });

    // Font Preview Listeners
    document.querySelectorAll('.choose-font li').forEach(font => {
        font.addEventListener('click', function() {
            const fontName = this.getAttribute('data-font');
            markActiveFont(fontName);
            applyFont(fontName);
            pendingFont = fontName;
        });
    });

    // Light/Dark Mode Listeners
    const lightTheme = document.getElementById('lighttheme');
    const darkTheme  = document.getElementById('darktheme');

    if(lightTheme) {
        lightTheme.addEventListener('change', function() {
            applyMode('light');
            pendingMode = 'light';
            syncDefaultFontColor('light');
        });
    }

    if(darkTheme) {
        darkTheme.addEventListener('change', function() {
            applyMode('dark');
            pendingMode = 'dark';
            syncDefaultFontColor('dark');
        });
    }
});

// ✅ APPLY HELPERS
function applyTheme(theme) {
    document.body.className = document.body.className.replace(/theme-\S+/g, '').trim();
    document.body.classList.add('theme-' + theme);
    document.documentElement.className = document.documentElement.className.replace(/theme-\S+/g, '').trim();
    document.documentElement.classList.add('theme-' + theme);
    const color = themeColors[theme] || '#facc15';
    document.documentElement.style.setProperty('--admin-accent', color);
    document.documentElement.style.setProperty('--admin-primary', color);
    document.documentElement.style.setProperty('--admin-hover-gradient', 'linear-gradient(135deg, ' + color + ', ' + color + ')');
    try { localStorage.setItem(THEME_KEY, theme); } catch (e) {}
}

function applyMode(mode) {
    if(mode === 'dark') {
        document.body.classList.add('dark-mode');
        document.body.classList.remove('light-mode');
        document.documentElement.classList.add('dark-mode');
    } else {
        document.body.classList.remove('dark-mode');
        document.body.classList.add('light-mode');
        document.documentElement.classList.remove('dark-mode');
    }
    try { localStorage.setItem(MODE_KEY, mode); } catch (e) {}
}

function applyFont(font) {
    const fonts = ['default','roboto','poppins','inter','opensans','montserrat','ubuntu','raleway','lato','oswald'];
    const stacks = {roboto:"'Roboto', sans-serif",poppins:"'Poppins', sans-serif",inter:"'Inter', sans-serif",opensans:"'Open Sans', sans-serif",montserrat:"'Montserrat', sans-serif",ubuntu:"'Ubuntu', sans-serif",raleway:"'Raleway', sans-serif",lato:"'Lato', sans-serif",oswald:"'Oswald', sans-serif"};
    fonts.forEach(f => {
        document.body.classList.remove('font-' + f);
        document.documentElement.classList.remove('font-' + f);
    });
    if (font && font !== 'default' && stacks[font]) {
        document.body.classList.add('font-' + font);
        document.documentElement.classList.add('font-' + font);
        document.documentElement.classList.add('has-custom-font');
        document.documentElement.style.setProperty('--vms-font', stacks[font]);
    } else {
        document.documentElement.classList.remove('has-custom-font');
        document.documentElement.style.removeProperty('--vms-font');
    }
    try { localStorage.setItem(FONT_KEY, font); } catch (e) {}
}

function applyFontColor(color) {
    document.documentElement.style.setProperty('--ui-font-color', color);
    try { localStorage.setItem(FONT_COLOR_KEY, color); } catch (e) {}
}

function applyBrightness(level) {
    const value = Math.max(60, Math.min(140, Number(level) || 100)) / 100;
    document.documentElement.style.setProperty('--ui-brightness', String(value));
    try { localStorage.setItem(BRIGHTNESS_KEY, String(level)); } catch (e) {}
}

function syncDefaultFontColor(mode) {
    const current = (pendingFontColor || '').toLowerCase();
    if (current && current !== '#1e293b' && current !== '#e5e7eb') return;
    const next = mode === 'dark' ? '#e5e7eb' : '#1e293b';
    pendingFontColor = next;
    applyFontColor(next);
    const picker = document.getElementById('fontColorPicker');
    const label = document.getElementById('fontColorValue');
    if (picker) picker.value = next;
    if (label) label.textContent = next.toUpperCase();
}

function markActiveTheme(theme) {
    document.querySelectorAll('.choose-skin li').forEach(skin => {
        skin.classList.toggle('active', skin.getAttribute('data-theme') === theme);
    });
}

function markActiveFont(font) {
    document.querySelectorAll('.choose-font li').forEach(f => {
        f.classList.toggle('active', f.getAttribute('data-font') === font);
    });
}
</script>
