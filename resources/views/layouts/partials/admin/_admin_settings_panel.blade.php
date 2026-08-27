<aside id="admin-settings-sidebar" class="right-sidebar">
    <div class="sidebar-header-settings">
        <h5><i class="zmdi zmdi-settings"></i> Admin Settings</h5>
        <button class="close-sidebar" onclick="closeAdminSettings()">
            <i class="zmdi zmdi-close"></i>
        </button>
    </div>
    
    <div class="settings-content">
        <!-- Theme Mode -->
        <div class="settings-card">
            <h6><i class="zmdi zmdi-brightness-6"></i> Theme Mode</h6>
            <div class="theme-mode-options">
                <div class="mode-option">
                    <input type="radio" name="adminThemeMode" id="adminLighttheme" value="light" checked>
                    <label for="adminLighttheme">
                        <i class="zmdi zmdi-brightness-5"></i>
                        <span>Light</span>
                    </label>
                </div>
                <div class="mode-option">
                    <input type="radio" name="adminThemeMode" id="adminDarktheme" value="dark">
                    <label for="adminDarktheme">
                        <i class="zmdi zmdi-brightness-3"></i>
                        <span>Dark</span>
                    </label>
                </div>
            </div>
        </div>
        
        <!-- Color Skins -->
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
            <button type="button" class="btn-save-settings" onclick="saveAdminSettings()">
                <i class="zmdi zmdi-check"></i> Save Settings
            </button>
        </div>
    </div>
</aside>

<!-- Dedicated Overlay for Admin Settings -->
<div id="admin-settings-overlay" class="admin-settings-overlay" onclick="closeAdminSettings()"></div>

<style>
/* ========================== */
/* ADMIN SETTINGS STYLES      */
/* ========================== */
.right-sidebar {
    width: 340px;
    position: fixed;
    right: -340px;
    top: 0;
    height: 100vh;
    background: linear-gradient(180deg, #ffffff 0%, #f8f9fa 100%);
    z-index: 9999; /* Higher than everything */
    transition: right 0.3s ease;
    box-shadow: -5px 0 30px rgba(0,0,0,0.15);
    overflow-y: auto;
}
.right-sidebar.open {
    right: 0;
}

.admin-settings-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 9998; /* Just below sidebar */
    display: none;
}

.sidebar-header-settings {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
}
.sidebar-header-settings h5 {
    margin: 0;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 18px;
}
.close-sidebar {
    background: rgba(255,255,255,0.2);
    border: none;
    color: #fff;
    width: 35px;
    height: 35px;
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
}
.close-sidebar:hover {
    background: rgba(255,255,255,0.4);
    transform: rotate(90deg);
}

.settings-content { padding: 20px; }

.settings-card {
    background: #fff;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
}
.settings-card h6 {
    font-weight: 600;
    margin-bottom: 15px;
    color: #333;
    display: flex;
    align-items: center;
    gap: 8px;
}
.settings-card h6 i { color: #667eea; font-size: 18px; }

/* Theme Mode Options */
.theme-mode-options { display: flex; gap: 10px; }
.mode-option { flex: 1; }
.mode-option input { display: none; }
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
.mode-option label i { font-size: 24px; margin-bottom: 8px; color: #666; }
.mode-option label span { font-size: 13px; font-weight: 500; color: #666; }
.mode-option input:checked + label {
    border-color: #667eea;
    background: linear-gradient(135deg, rgba(102,126,234,0.1), rgba(118,75,162,0.1));
}
.mode-option input:checked + label i, .mode-option input:checked + label span { color: #667eea; }

/* Color Skin Options */
.choose-skin {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    margin-top: 10px;
}
.choose-skin li {
    display: flex;
    flex-direction: column;
    align-items: center;
    cursor: pointer;
    padding: 10px;
    border-radius: 10px;
    border: 1px solid transparent;
    transition: all 0.3s;
}
.choose-skin li:hover, .choose-skin li.active {
    background: #f8f9fa;
    border-color: #e0e0e0;
}
.color-circle {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    margin-bottom: 4px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}
.choose-skin li span { font-size: 11px; color: #666; font-weight: 500; }

/* Colors */
.purple { background: #9c27b0; }
.blue { background: #2196f3; }
.cyan { background: #00bcd4; }
.green { background: #4caf50; }
.orange { background: #ff9800; }
.yellow { background: #ffeb3b; }
.brown { background: #795548; }
.teal { background: #009688; }

/* Font Options */
.choose-font { display: flex; flex-wrap: wrap; gap: 8px; }
.choose-font li {
    padding: 8px 12px;
    background: #f8f9fa;
    border-radius: 8px;
    cursor: pointer;
    border: 1px solid transparent;
    font-size: 13px;
    color: #333;
}
.choose-font li.active {
    background: rgba(102,126,234,0.1);
    border-color: #667eea;
    color: #667eea;
    font-weight: 600;
}

.btn-save-settings {
    width: 100%;
    padding: 14px;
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
.btn-save-settings:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102,126,234,0.4); }

/* ========================================================== */
/* GLOBAL THEME STYLES (Content & Sidebar)                    */
/* ========================================================== */

/* Mixin-like behavior for themes */
/* Each block targets both sidebar AND main content elements */

/* Purple Theme */
body.theme-purple .admin-sidebar .sidebar-header h2 { background: linear-gradient(135deg, #ab47bc 0%, #8e24aa 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
body.theme-purple .admin-sidebar .menu-item a.active { background: linear-gradient(135deg, #ab47bc 0%, #8e24aa 100%); }
body.theme-purple .admin-sidebar .menu-item a:hover { color: #ab47bc; background: rgba(171, 71, 188, 0.1); }
body.theme-purple .btn-primary { background: #ab47bc; border-color: #ab47bc; }
body.theme-purple .btn-primary:hover { background: #8e24aa; border-color: #8e24aa; }
body.theme-purple .page-item.active .page-link { background-color: #ab47bc; border-color: #ab47bc; }
body.theme-purple .form-control:focus { border-color: #ab47bc; }
body.theme-purple a { color: #ab47bc; }

/* Blue Theme */
body.theme-blue .admin-sidebar .sidebar-header h2 { background: linear-gradient(135deg, #42a5f5 0%, #1e88e5 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
body.theme-blue .admin-sidebar .menu-item a.active { background: linear-gradient(135deg, #42a5f5 0%, #1e88e5 100%); }
body.theme-blue .admin-sidebar .menu-item a:hover { color: #42a5f5; background: rgba(66, 165, 245, 0.1); }
body.theme-blue .btn-primary { background: #42a5f5; border-color: #42a5f5; }
body.theme-blue .btn-primary:hover { background: #1e88e5; border-color: #1e88e5; }
body.theme-blue .page-item.active .page-link { background-color: #42a5f5; border-color: #42a5f5; }
body.theme-blue .form-control:focus { border-color: #42a5f5; }
body.theme-blue a { color: #42a5f5; }

/* Cyan Theme */
body.theme-cyan .admin-sidebar .sidebar-header h2 { background: linear-gradient(135deg, #26c6da 0%, #00acc1 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
body.theme-cyan .admin-sidebar .menu-item a.active { background: linear-gradient(135deg, #26c6da 0%, #00acc1 100%); }
body.theme-cyan .admin-sidebar .menu-item a:hover { color: #26c6da; background: rgba(38, 198, 218, 0.1); }
body.theme-cyan .btn-primary { background: #26c6da; border-color: #26c6da; }
body.theme-cyan .btn-primary:hover { background: #00acc1; border-color: #00acc1; }
body.theme-cyan .page-item.active .page-link { background-color: #26c6da; border-color: #26c6da; }
body.theme-cyan .form-control:focus { border-color: #26c6da; }
body.theme-cyan a { color: #26c6da; }

/* Green Theme */
body.theme-green .admin-sidebar .sidebar-header h2 { background: linear-gradient(135deg, #66bb6a 0%, #43a047 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
body.theme-green .admin-sidebar .menu-item a.active { background: linear-gradient(135deg, #66bb6a 0%, #43a047 100%); }
body.theme-green .admin-sidebar .menu-item a:hover { color: #66bb6a; background: rgba(102, 187, 106, 0.1); }
body.theme-green .btn-primary { background: #66bb6a; border-color: #66bb6a; }
body.theme-green .btn-primary:hover { background: #43a047; border-color: #43a047; }
body.theme-green .page-item.active .page-link { background-color: #66bb6a; border-color: #66bb6a; }
body.theme-green .form-control:focus { border-color: #66bb6a; }
body.theme-green a { color: #66bb6a; }

/* Orange Theme */
body.theme-orange .admin-sidebar .sidebar-header h2 { background: linear-gradient(135deg, #ffa726 0%, #fb8c00 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
body.theme-orange .admin-sidebar .menu-item a.active { background: linear-gradient(135deg, #ffa726 0%, #fb8c00 100%); }
body.theme-orange .admin-sidebar .menu-item a:hover { color: #ffa726; background: rgba(255, 167, 38, 0.1); }
body.theme-orange .btn-primary { background: #ffa726; border-color: #ffa726; }
body.theme-orange .btn-primary:hover { background: #fb8c00; border-color: #fb8c00; }
body.theme-orange .page-item.active .page-link { background-color: #ffa726; border-color: #ffa726; }
body.theme-orange .form-control:focus { border-color: #ffa726; }
body.theme-orange a { color: #ffa726; }

/* Blush (Default/Yellow) Theme */
body.theme-blush .admin-sidebar .sidebar-header h2 { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
body.theme-blush .admin-sidebar .menu-item a.active { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
body.theme-blush .btn-primary { background: #667eea; border-color: #667eea; }
body.theme-blush .btn-primary:hover { background: #764ba2; border-color: #764ba2; }
body.theme-blush .page-item.active .page-link { background-color: #667eea; border-color: #667eea; }
body.theme-blush .form-control:focus { border-color: #667eea; }

/* Brown Theme */
body.theme-brown .admin-sidebar .sidebar-header h2 { background: linear-gradient(135deg, #8d6e63 0%, #6d4c41 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
body.theme-brown .admin-sidebar .menu-item a.active { background: linear-gradient(135deg, #8d6e63 0%, #6d4c41 100%); }
body.theme-brown .admin-sidebar .menu-item a:hover { color: #8d6e63; background: rgba(141, 110, 99, 0.1); }
body.theme-brown .btn-primary { background: #8d6e63; border-color: #8d6e63; }
body.theme-brown .btn-primary:hover { background: #6d4c41; border-color: #6d4c41; }
body.theme-brown .page-item.active .page-link { background-color: #8d6e63; border-color: #8d6e63; }
body.theme-brown .form-control:focus { border-color: #8d6e63; }
body.theme-brown a { color: #8d6e63; }

/* Teal Theme */
body.theme-teal .admin-sidebar .sidebar-header h2 { background: linear-gradient(135deg, #26a69a 0%, #00897b 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
body.theme-teal .admin-sidebar .menu-item a.active { background: linear-gradient(135deg, #26a69a 0%, #00897b 100%); }
body.theme-teal .admin-sidebar .menu-item a:hover { color: #26a69a; background: rgba(38, 166, 154, 0.1); }
body.theme-teal .btn-primary { background: #26a69a; border-color: #26a69a; }
body.theme-teal .btn-primary:hover { background: #00897b; border-color: #00897b; }
body.theme-teal .page-item.active .page-link { background-color: #26a69a; border-color: #26a69a; }
body.theme-teal .form-control:focus { border-color: #26a69a; }
body.theme-teal a { color: #26a69a; }


/* ========================================================== */
/* DARK MODE OVERRIDES (Global)                               */
/* ========================================================== */

/* Body & Layout */
body.dark-mode,
body.dark-mode .content-body,
body.dark-mode .body,
body.dark-mode .main-content,
body.dark-mode section.content {
    background-color: #0d1117 !important;
    color: #c9d1d9 !important;
}

/* Sidebar Dark Mode (Already present but refined) */
body.dark-mode .admin-sidebar {
    background: linear-gradient(180deg, #0d1117 0%, #161b22 100%);
    border-right: 1px solid #30363d;
}
body.dark-mode .sidebar-header {
    background: rgba(255, 255, 255, 0.02);
    border-bottom: 1px solid #30363d;
}
body.dark-mode .menu-item a { color: #c9d1d9; }
body.dark-mode .menu-item a:hover { background: rgba(56, 139, 253, 0.15); color: #58a6ff; }
body.dark-mode .submenu a { color: #8b949e; }
body.dark-mode .submenu a:hover { color: #58a6ff; }

/* Cards & Panels */
body.dark-mode .card,
body.dark-mode .panel,
body.dark-mode .widget {
    background-color: #161b22 !important;
    border-color: #30363d !important;
    color: #c9d1d9 !important;
    box-shadow: 0 1px 3px rgba(0,0,0,0.5);
}
body.dark-mode .card-header,
body.dark-mode .panel-heading {
    background-color: #21262d !important;
    border-bottom: 1px solid #30363d !important;
    color: #c9d1d9 !important;
}
body.dark-mode .card-body,
body.dark-mode .panel-body {
    background-color: #161b22 !important;
    color: #c9d1d9 !important;
}

/* Tables */
body.dark-mode .table {
    background-color: #161b22 !important;
    color: #c9d1d9 !important;
}
body.dark-mode .table thead th {
    background-color: #21262d !important;
    border-bottom: 2px solid #30363d !important;
    color: #fff !important;
}
body.dark-mode .table td, 
body.dark-mode .table th {
    border-top: 1px solid #30363d !important;
    color: #c9d1d9 !important;
}
body.dark-mode .table-striped tbody tr:nth-of-type(odd) {
    background-color: #21262d !important;
}
body.dark-mode .table-hover tbody tr:hover {
    background-color: #30363d !important;
}

/* Forms & Inputs */
body.dark-mode .form-control,
body.dark-mode input[type="text"],
body.dark-mode input[type="email"],
body.dark-mode input[type="password"],
body.dark-mode select,
body.dark-mode textarea {
    background-color: #0d1117 !important;
    border: 1px solid #30363d !important;
    color: #c9d1d9 !important;
}
body.dark-mode .form-control:focus {
    background-color: #0d1117 !important;
    border-color: #58a6ff !important;
}
body.dark-mode label {
    color: #c9d1d9 !important;
}

/* Typography override for dark mode */
body.dark-mode h1, body.dark-mode h2, body.dark-mode h3, 
body.dark-mode h4, body.dark-mode h5, body.dark-mode h6 {
    color: #fff !important;
}
body.dark-mode p, body.dark-mode span, body.dark-mode div {
    color: inherit; /* Inherits #c9d1d9 from body */
}
body.dark-mode .text-muted {
    color: #8b949e !important;
}

/* Buttons in Dark Mode */
/* Keep Colored Primary Buttons but darken borders/shadows */
body.dark-mode .btn-secondary {
    background-color: #21262d !important;
    border-color: #30363d !important;
    color: #c9d1d9 !important;
}
body.dark-mode .btn-secondary:hover {
    background-color: #30363d !important;
    border-color: #8b949e !important;
}
body.dark-mode .btn-default {
    background-color: #21262d !important;
    border-color: #30363d !important;
    color: #c9d1d9 !important;
}

/* Pagination */
body.dark-mode .pagination .page-link {
    background-color: #21262d !important;
    border-color: #30363d !important;
    color: #c9d1d9 !important;
}
body.dark-mode .pagination .page-item.active .page-link {
    /* Uses theme color, ensure text is white */
    color: #fff !important;
    border-color: transparent !important;
}

/* Modals */
body.dark-mode .modal-content {
    background-color: #161b22;
    border: 1px solid #30363d;
}
body.dark-mode .modal-header,
body.dark-mode .modal-footer {
    border-color: #30363d;
}
body.dark-mode .close {
    color: #fff;
    text-shadow: none;
}

/* Admin Settings Sidebar specific for Dark mode */
body.dark-mode .right-sidebar {
    background: linear-gradient(180deg, #161b22 0%, #0d1117 100%) !important;
    color: #e6edf3 !important;
}
body.dark-mode .settings-card {
    background: #21262d !important;
    box-shadow: 0 2px 10px rgba(0,0,0,0.3) !important;
}
body.dark-mode .settings-card h6 {
    color: #e6edf3 !important;
}
body.dark-mode .mode-option label,
body.dark-mode .choose-font li {
    background: #161b22 !important;
    border-color: #30363d !important;
    color: #e6edf3 !important;
}
body.dark-mode .choose-skin li {
    background: #161b22 !important;
    border-color: #30363d !important;
}
body.dark-mode .choose-skin li:hover, .choose-skin li.active {
    background: #30363d !important;
}
body.dark-mode .mode-option input:checked + label {
    background: #21262d !important;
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



</style>

<script>
// ADMIN SETTINGS LOGIC
const ADMIN_THEME_KEY = 'admin_theme_custom';
const ADMIN_MODE_KEY  = 'admin_mode_custom';
const ADMIN_FONT_KEY  = 'admin_font_custom';

let adminPendingTheme = null;
let adminPendingMode  = null;
let adminPendingFont  = null;

window.openAdminSettings = function() {
    document.getElementById('admin-settings-sidebar').classList.add('open');
    document.getElementById('admin-settings-overlay').style.display = 'block';
};

window.closeAdminSettings = function() {
    document.getElementById('admin-settings-sidebar').classList.remove('open');
    document.getElementById('admin-settings-overlay').style.display = 'none';
};

window.saveAdminSettings = function() {
    if(adminPendingTheme) localStorage.setItem(ADMIN_THEME_KEY, adminPendingTheme);
    if(adminPendingMode)  localStorage.setItem(ADMIN_MODE_KEY,  adminPendingMode);
    if(adminPendingFont)  localStorage.setItem(ADMIN_FONT_KEY,  adminPendingFont);

    const btn = document.querySelector('.btn-save-settings');
    const originalContent = btn.innerHTML;
    
    btn.innerHTML = '<i class="zmdi zmdi-check"></i> Saved!';
    btn.style.background = '#4caf50';
    
    setTimeout(() => {
        btn.innerHTML = originalContent;
        btn.style.background = ''; // reset to CSS default
        closeAdminSettings();
    }, 800);
};

// HELPERS
function applyAdminTheme(theme) {
    if(!theme) return;
    document.body.className = document.body.className.replace(/theme-\w+/g, '').trim();
    document.body.classList.add('theme-' + theme);
    document.querySelectorAll('.choose-skin li').forEach(li => {
        li.classList.toggle('active', li.getAttribute('data-theme') === theme);
    });
}

function applyAdminMode(mode) {
    if(!mode) return;
    if(mode === 'dark') {
        document.body.classList.add('dark-mode');
        if(document.getElementById('adminDarktheme')) document.getElementById('adminDarktheme').checked = true;
    } else {
        document.body.classList.remove('dark-mode');
        if(document.getElementById('adminLighttheme')) document.getElementById('adminLighttheme').checked = true;
    }
}

function applyAdminFont(font) {
    if(!font) return;
    const fonts = ['default','roboto','poppins','inter','opensans','montserrat','ubuntu','raleway','lato','oswald'];
    fonts.forEach(f => document.body.classList.remove('font-' + f));
    document.body.classList.add('font-' + font);
    
    document.querySelectorAll('.choose-font li').forEach(li => {
        li.classList.toggle('active', li.getAttribute('data-font') === font);
    });
}

// INITIALIZATION
document.addEventListener('DOMContentLoaded', function() {
    
    // Load Saved
    const savedTheme = localStorage.getItem(ADMIN_THEME_KEY) || 'blush';
    const savedMode  = localStorage.getItem(ADMIN_MODE_KEY)  || 'light';
    const savedFont  = localStorage.getItem(ADMIN_FONT_KEY)  || 'default';
    
    adminPendingTheme = savedTheme;
    adminPendingMode = savedMode;
    adminPendingFont = savedFont;
    
    applyAdminTheme(savedTheme);
    applyAdminMode(savedMode);
    applyAdminFont(savedFont);
    
    // Listeners
    // Theme
    document.querySelectorAll('.choose-skin li').forEach(li => {
        li.addEventListener('click', function() {
            const theme = this.getAttribute('data-theme');
            applyAdminTheme(theme);
            adminPendingTheme = theme;
        });
    });
    
    // Font
    document.querySelectorAll('.choose-font li').forEach(li => {
        li.addEventListener('click', function() {
            const font = this.getAttribute('data-font');
            applyAdminFont(font);
            adminPendingFont = font;
        });
    });
    
    // Mode
    const lightRadio = document.getElementById('adminLighttheme');
    const darkRadio = document.getElementById('adminDarktheme');
    
    if(lightRadio) {
        lightRadio.addEventListener('change', function() {
            applyAdminMode('light');
            adminPendingMode = 'light';
        });
    }
    
    if(darkRadio) {
        darkRadio.addEventListener('change', function() {
            applyAdminMode('dark');
            adminPendingMode = 'dark';
        });
    }

    // ✅ Attach Click Key for Sidebar Toggle (Fix for Admin Layout)
    const toggleBtns = document.querySelectorAll('.js-right-sidebar');
    toggleBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            openAdminSettings();
        });
    });
});
</script>
