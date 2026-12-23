@php
    // Detect if we are in a branded context (Company URL)
    $is_branded = !empty($company_name);
    
    // The system-wide default UI (Global record)
    $sys = isset($global_setting) ? $global_setting : (isset($setting) ? $setting : null);
    
    // The context-specific branding (Company record)
    // ONLY use company branding if we are actually on a company-specific route
    $brand = $is_branded ? (isset($display_setting) ? $display_setting : (isset($setting) ? $setting : $sys)) : $sys;
@endphp

@if($sys || $brand)
<style>
    :root {
        /* System Defaults (Sidebar, Global Layout) - Fixed to System Record */
        --system-primary: {{ $sys->primary_color ?? '#1a1a2e' }};
        --system-secondary: {{ $sys->secondary_color ?? '#f59e0b' }};
        --system-header: {{ $sys->header_color ?? '#1a1a2e' }};
        --system-footer: {{ $sys->footer_color ?? '#1a1a2e' }};
        
        /* Brand Specifics (Buttons, Highlights, Public Pages).
           A bureau page uses only that bureau's colors. */
        --brand-primary: {{ $is_branded ? ($brand->primary_color ?? '#1a1a2e') : ($sys->primary_color ?? '#1a1a2e') }};
        --brand-secondary: {{ $is_branded ? ($brand->secondary_color ?? '#f59e0b') : ($sys->secondary_color ?? '#f59e0b') }};
        --brand-header: {{ $is_branded ? ($brand->header_color ?? '#1a1a2e') : ($sys->header_color ?? '#1a1a2e') }};
        --brand-footer: {{ $is_branded ? ($brand->footer_color ?? '#1a1a2e') : ($sys->footer_color ?? '#1a1a2e') }};
        --brand-font: #000000;
        
        --brand-green: var(--brand-primary);
        --brand-gold: var(--brand-secondary);
        
        /* Compatibility aliases */
        --primary-color: var(--brand-primary);
        --secondary-color: var(--brand-secondary);
    }

    /* Base Typography */
    body { color: var(--brand-font) !important; }

    /* ========================================================== */
    /* ADMIN LAYOUT COMPONENTS (Locked to System/Global Theme)   */
    /* ========================================================== */
    .admin-sidebar, 
    aside.sidebar, 
    .sidebar,
    .user-info { 
        background-color: var(--system-primary) !important; 
    }
    
    .navbar-admin, 
    .sidebar-header { 
        background-color: var(--system-header) !important; 
    }

    /* ========================================================== */
    /* PUBLIC / BRANDED COMPONENTS (Follows Context)            */
    /* ========================================================== */
    
    /* Global Landing Page Navbar must remain System-Themed unless in Company URL */
    .navbar { 
        background-color: var(--brand-header) !important; 
    }
    
    .footer, 
    footer,
    .bg-dark.footer,
    .container-fluid.footer { 
        background-color: var(--brand-footer) !important;
        background-image: none !important;
    }

    /* Nav Link Readability */
    .navbar .navbar-brand h2,
    .navbar .brand-text small,
    .navbar .nav-link,
    .navbar .dropdown-toggle {
        color: #ffffff !important;
        transition: all 0.3s ease;
    }
    
    .navbar .nav-link:hover,
    .navbar .nav-link.active {
        color: var(--brand-secondary) !important;
    }
    
    @if(!$is_branded)
    .navbar .navbar-toggler {
        border-color: rgba(255,255,255,0.1) !important;
        background-color: rgba(255,255,255,0.05);
    }
    .navbar .navbar-toggler-icon {
        filter: invert(1);
    }
    @endif
    
    .navbar-light .navbar-nav .nav-link:hover,
    .navbar-light .navbar-nav .nav-link.active {
        color: var(--brand-secondary) !important;
    }

    /* Buttons & Interactive Elements */
    .btn-primary, .btn-warning, .btn-premium, .btn-login,
    input[type="submit"], button[type="submit"], .back-to-top { 
        background-color: var(--brand-secondary) !important; 
        border-color: var(--brand-secondary) !important; 
        color: #000000 !important; 
        transition: all 0.3s ease !important;
    }
    
    .btn-primary:hover, .btn-warning:hover, .btn-premium:hover, .btn-login:hover, .back-to-top:hover { 
        filter: brightness(1.2) !important; 
        transform: translateY(-2px) scale(1.02) !important;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2) !important;
    }

    /* Accent Highlights */
    .text-primary, .text-warning, .fa-3x.text-primary, .fa-2x.text-primary,
    h1.text-primary, h2.text-primary, h3.text-primary, h4.text-primary,
    h5.text-primary, h6.text-primary, .text-secondary, small.text-secondary { 
        color: var(--brand-secondary) !important; 
    }
    
    .bg-primary, .bg-warning { background-color: var(--brand-secondary) !important; }

    /* Forms */
    .form-control:focus {
        border-color: var(--brand-primary) !important;
        box-shadow: 0 0 0 0.2rem rgba(26, 26, 46, 0.15) !important;
    }

    /* Ethiopian & Material UI */
    .ethiopian-datepicker-container .ethiopian-datepicker-header { background: var(--brand-primary) !important; }
    .dtp > .dtp-content > .dtp-date-view > header.dtp-header { background: var(--brand-primary) !important; }
    .dtp div.dtp-date, .dtp div.dtp-time { background: var(--brand-primary) !important; }
    
    nav .nav-item form button.nav-link {
        background: transparent;
        border: none;
        height: 100%;
        display: flex;
        align-items: center;
    }

    /* Login Page Theme Support */
    .login-card { border-top: 5px solid var(--brand-secondary) !important; }
    .card-header-custom { background: var(--brand-header) !important; color: #ffffff !important; }
    .icon-box { background: var(--brand-secondary) !important; color: #ffffff !important; }
    .login-card h3 { color: #ffffff !important; }
    .btn-login { background-color: var(--brand-secondary) !important; border-color: var(--brand-secondary) !important; }
    .input-icon i { color: var(--brand-secondary) !important; }
    .forgot-link { color: var(--brand-secondary) !important; }
    .forgot-link:hover { color: var(--brand-primary) !important; }
    .custom-checkbox .form-check-input:checked { background-color: var(--brand-secondary) !important; border-color: var(--brand-secondary) !important; }
</style>
@endif
