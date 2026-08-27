@extends('layouts.super')

@section('title', 'Global Site Settings')

@section('css')
<style>
    /* Modern Design System */
    :root {
        --primary-gradient: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        --secondary-gradient: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        --success-gradient: linear-gradient(135deg, #10b981 0%, #059669 100%);
        --warning-gradient: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        --info-gradient: linear-gradient(135deg, #06b6d4 0%, #0284c7 100%);
        --glass-bg: rgba(255, 255, 255, 0.25);
        --glass-border: rgba(255, 255, 255, 0.18);
        --shadow-soft: 0 8px 32px 0 rgba(59, 130, 246, 0.15);
        --shadow-hover: 0 15px 40px 0 rgba(59, 130, 246, 0.25);
    }

    /* Glassmorphism Container */
    .settings-card {
        background: linear-gradient(145deg, rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0.8));
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-radius: 25px;
        border: 1px solid var(--glass-border);
        box-shadow: var(--shadow-soft);
        overflow: hidden;
        position: relative;
    }

    .settings-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: var(--primary-gradient);
        z-index: 1;
    }

    /* Animated Header */
    .settings-card .header {
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        color: white;
        padding: 30px;
        position: relative;
        overflow: hidden;
    }

    .settings-card .header::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: repeating-linear-gradient(
            45deg,
            transparent,
            transparent 10px,
            rgba(255, 255, 255, 0.1) 10px,
            rgba(255, 255, 255, 0.1) 20px
        );
        animation: shimmer 3s linear infinite;
    }

    @keyframes shimmer {
        0% { transform: translateX(-100%) translateY(-100%); }
        100% { transform: translateX(100%) translateY(100%); }
    }

    .header-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
    }

    .header-icon {
        width: 60px;
        height: 60px;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: white;
        margin-right: 20px;
        animation: pulse 2s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    .header-text h2 {
        margin: 0;
        font-size: 28px;
        font-weight: 800;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }

    .header-text small {
        opacity: 0.9;
        font-size: 14px;
        display: block;
        margin-top: 5px;
    }

    /* Modern Tab Navigation */
    .nav-tabs-custom {
        background: linear-gradient(145deg, #f8faff, #e8f2ff);
        padding: 15px;
        border-radius: 20px;
        margin: 20px 30px;
        display: flex;
        gap: 8px;
        overflow-x: auto;
        box-shadow: inset 0 2px 10px rgba(0,0,0,0.1);
    }

    .nav-tabs-custom .nav-link {
        background: rgba(255, 255, 255, 0.7);
        border: none;
        padding: 15px 25px;
        border-radius: 15px;
        font-weight: 700;
        color: #64748b;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        white-space: nowrap;
        text-align: center;
        min-width: 140px;
    }

    .nav-tabs-custom .nav-link::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: var(--primary-gradient);
        transition: left 0.4s ease;
        z-index: -1;
    }

    .nav-tabs-custom .nav-link:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
        color: white;
    }

    .nav-tabs-custom .nav-link:hover::before,
    .nav-tabs-custom .nav-link.active::before {
        left: 0;
    }

    .nav-tabs-custom .nav-link.active {
        background: var(--primary-gradient);
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
    }

    /* Enhanced Section Titles */
    .section-title {
        font-size: 20px;
        font-weight: 900;
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 25px;
        padding: 15px 20px;
        border-radius: 15px;
        background-color: rgba(59, 130, 246, 0.1);
        background-image: var(--primary-gradient);
        color: #3b82f6;
        position: relative;
        text-transform: uppercase;
        letter-spacing: 2px;
    }

    .section-title::before {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        height: 4px;
        width: 60px;
        background: var(--primary-gradient);
        border-radius: 2px;
    }

    /* Floating Input Groups */
    .form-group {
        position: relative;
        margin-bottom: 25px;
    }

    .form-group label {
        font-weight: 700;
        color: #374151;
        margin-bottom: 8px;
        display: block;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .form-control, textarea.form-control {
        border: 2px solid rgba(59, 130, 246, 0.2);
        border-radius: 15px;
        padding: 15px 20px;
        font-size: 14px;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(10px);
    }

    .form-control:focus, textarea.form-control:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 8px rgba(59, 130, 246, 0.1);
        background: white;
        transform: translateY(-2px);
    }

    /* Enhanced Color Config Cards */
    .color-config-card {
        background: linear-gradient(145deg, rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.7));
        backdrop-filter: blur(15px);
        border-radius: 20px;
        padding: 25px;
        border: 1px solid rgba(59, 130, 246, 0.2);
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
        height: 100%;
    }

    .color-config-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 3px;
        background: var(--primary-gradient);
        transition: left 0.4s ease;
    }

    .color-config-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(59, 130, 246, 0.2);
        border-color: #3b82f6;
    }

    .color-config-card:hover::before {
        left: 0;
    }

    /* Enhanced Color Picker */
    .color-input-group {
        display: flex;
        align-items: center;
        background: rgba(59, 130, 246, 0.05);
        border: 2px solid rgba(59, 130, 246, 0.2);
        border-radius: 15px;
        padding: 12px 15px;
        transition: all 0.3s ease;
    }

    .color-input-group:focus-within {
        border-color: #3b82f6;
        background: rgba(59, 130, 246, 0.1);
        box-shadow: 0 0 0 6px rgba(59, 130, 246, 0.1);
    }

    .color-picker-wrapper {
        width: 50px;
        height: 40px;
        border-radius: 10px;
        overflow: hidden;
        border: 3px solid white;
        margin-right: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        transition: transform 0.3s ease;
    }

    .color-picker-wrapper:hover {
        transform: scale(1.1);
    }

    .color-hex-input {
        background: transparent !important;
        border: none !important;
        font-family: 'Monaco', 'Consolas', monospace;
        font-weight: 800;
        color: #374151;
        letter-spacing: 2px;
        font-size: 16px;
        text-transform: uppercase;
    }

    /* Enhanced Asset Preview */
    .asset-preview-wrapper {
        background: linear-gradient(145deg, #f8f9ff, #e8ecff);
        border: 2px dashed rgba(102, 126, 234, 0.3);
        border-radius: 15px;
        padding: 20px;
        text-align: center;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .asset-preview-wrapper:hover {
        border-color: #667eea;
        background: linear-gradient(145deg, #e8ecff, #d8e2ff);
        transform: translateY(-3px);
    }

    .asset-preview-wrapper::before {
        content: '📁';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 40px;
        opacity: 0.3;
        z-index: 0;
    }

    .preview-img {
        max-height: 80px;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        position: relative;
        z-index: 1;
        transition: transform 0.3s ease;
    }

    .preview-img:hover {
        transform: scale(1.05);
    }

    /* Enhanced Statistics Cards */
    .stats-card {
        background: linear-gradient(145deg, rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.7));
        backdrop-filter: blur(15px);
        border-radius: 20px;
        padding: 20px;
        border: 2px solid transparent;
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
    }

    .stats-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--success-gradient);
        transform: scaleX(0);
        transition: transform 0.4s ease;
    }

    .stats-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        border-color: rgba(67, 233, 123, 0.5);
    }

    .stats-card:hover::before {
        transform: scaleX(1);
    }

    /* Enhanced Success Alert */
    .alert-success {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        border: none;
        border-radius: 15px;
        color: white;
        font-weight: 600;
        box-shadow: 0 8px 25px rgba(67, 233, 123, 0.3);
        animation: slideInDown 0.5s ease;
    }

    @keyframes slideInDown {
        from { transform: translateY(-100%); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    /* Enhanced Save Button */
    .btn-premium {
        background: var(--primary-gradient);
        border: none;
        border-radius: 20px;
        padding: 18px 40px;
        font-weight: 800;
        font-size: 16px;
        color: white;
        text-transform: uppercase;
        letter-spacing: 2px;
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
    }

    .btn-premium::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        background: rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        transform: translate(-50%, -50%);
        transition: all 0.6s ease;
    }

    .btn-premium:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
    }

    .btn-premium:hover::before {
        width: 300px;
        height: 300px;
    }

    /* Enhanced Social Media Icons */
    .social-icon {
        width: 20px;
        margin-right: 8px;
        opacity: 0.8;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .nav-tabs-custom {
            flex-direction: column;
            margin: 15px;
        }
        
        .nav-tabs-custom .nav-link {
            min-width: unset;
            margin-bottom: 5px;
        }
        
        .settings-card .header {
            padding: 20px;
        }
        
        .header-icon {
            width: 50px;
            height: 50px;
            font-size: 24px;
        }
    }

    /* Add smooth scroll */
    html {
        scroll-behavior: smooth;
    }

    /* Enhanced body background */
    body {
        background: linear-gradient(135deg, #e8f2ff 0%, #f0f8ff 50%, #e8f2ff 100%);
        min-height: 100vh;
    }

    /* Content wrapper */
    .container-fluid {
        position: relative;
        z-index: 1;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Global Configuration</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('super_admin.dashboard') }}"><i class="zmdi zmdi-home"></i> Home</a></li>
                    <li class="breadcrumb-item active">Global Settings</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="row clearfix">
        <div class="col-lg-12">
            <div class="card settings-card">
                <div class="header">
                    <div class="header-content">
                        <div class="header-icon">
                            <i class="zmdi zmdi-globe-alt"></i>
                        </div>
                        <div class="header-text">
                            <h2>Global Configuration</h2>
                            <small>Configure platform branding, content, and strategic information across all bureaus</small>
                        </div>
                    </div>
                </div>
                <div class="body p-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>Success!</strong> {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <form action="{{ route('super_admin.site_settings.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <ul class="nav nav-tabs nav-tabs-custom" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#general" role="tab">General & Branding</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#content_en" role="tab">English Content</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#content_am" role="tab">አማርኛ (Amharic)</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#home_content" role="tab">Home Cards & Welcome</a>
                            </li>
                          
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#appearance" role="tab">Colors & Theme</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#strategic" role="tab">Vision & Mission + Stats</a>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <!-- General & Branding -->
                            <div class="tab-pane fade show active" id="general" role="tabpanel">
                                <h6 class="section-title">Global Identification</h6>
                                <div class="row clearfix mb-4">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-dark">Portal Name (English)</label>
                                            <input type="text" name="siteTitle" class="form-control" value="{{ old('siteTitle', $setting->siteTitle) }}" placeholder="e.g. Master Fleet Platform">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-dark">የፖርታል ስም (Amharic)</label>
                                            <input type="text" name="siteTitle_am" class="form-control" value="{{ old('siteTitle_am', $setting->siteTitle_am) }}" placeholder="ለምሳሌ፡ ማስተር ፍሊት ፕላትፎርም">
                                        </div>
                                    </div>
                                </div>
                                <div class="row clearfix mb-4">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-dark">Portal Tagline (English)</label>
                                            <input type="text" name="SiteMoto" class="form-control" value="{{ old('SiteMoto', $setting->SiteMoto) }}" placeholder="e.g. Unified Vehicle Management">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-dark">የፖርታል መፈክር (Amharic)</label>
                                            <input type="text" name="siteMoto_am" class="form-control" value="{{ old('siteMoto_am', $setting->siteMoto_am) }}" placeholder="ለምሳሌ፡ የተዋሃደ የተሽከርካሪ አስተዳደር">
                                        </div>
                                    </div>
                                </div>

                                <h6 class="section-title">Visual Branding</h6>
                                <div class="row clearfix mb-5">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="small font-weight-bold">Logo Transparent</label>
                                            <input type="file" name="logo_transparent" class="form-control-file mb-2">
                                            <div class="asset-preview-wrapper">
                                                @if($setting->logo_transparent)
                                                    <img src="{{ asset('uploads/Setting/'.$setting->logo_transparent) }}" class="preview-img">
                                                @else
                                                    <div class="py-2 text-muted small">No Logo</div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="small font-weight-bold">Big Logo (White)</label>
                                            <input type="file" name="logo_white" class="form-control-file mb-2">
                                            <div class="asset-preview-wrapper">
                                                @if($setting->logo_white)
                                                    <img src="{{ asset('uploads/Setting/'.$setting->logo_white) }}" class="preview-img">
                                                @else
                                                    <div class="py-2 text-muted small">No Logo</div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="small font-weight-bold">Footer Logo</label>
                                            <input type="file" name="logo_footer" class="form-control-file mb-2">
                                            <div class="asset-preview-wrapper">
                                                @if($setting->logo_footer)
                                                    <img src="{{ asset('uploads/Setting/'.$setting->logo_footer) }}" class="preview-img">
                                                @else
                                                    <div class="py-2 text-muted small">No Logo</div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="small font-weight-bold">Favicon</label>
                                            <input type="file" name="favicon" class="form-control-file mb-2">
                                            <div class="asset-preview-wrapper">
                                                @if($setting->favicon)
                                                    <img src="{{ asset('uploads/Setting/'.$setting->favicon) }}" class="preview-img" style="max-height: 40px;">
                                                @else
                                                    <div class="py-2 text-muted small">No Icon</div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <h6 class="section-title">Home Page Assets</h6>
                                <div class="row clearfix mb-5">
                                <h6 class="section-title">Home Page Assets (Carousel 1 & About)</h6>
                                <div class="row clearfix mb-4">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="small font-weight-bold">Slider 1 BG</label>
                                            <input type="file" name="carousel_bg_1" class="form-control-file mb-2">
                                            <div class="asset-preview-wrapper">
                                                @if($setting->carousel_bg_1)
                                                    <img src="{{ asset('uploads/Setting/'.$setting->carousel_bg_1) }}" class="preview-img">
                                                @else
                                                    <div class="py-2 text-muted small">No Image</div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="small font-weight-bold">Slider 1 Car</label>
                                            <input type="file" name="carousel_img_1" class="form-control-file mb-2">
                                            <div class="asset-preview-wrapper">
                                                @if($setting->carousel_img_1)
                                                    <img src="{{ asset('uploads/Setting/'.$setting->carousel_img_1) }}" class="preview-img">
                                                @else
                                                    <div class="py-2 text-muted small">No Image</div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="small font-weight-bold">About Section Image</label>
                                            <input type="file" name="about_image" class="form-control-file mb-2">
                                            <div class="asset-preview-wrapper">
                                                @if($setting->about_image)
                                                    <img src="{{ asset('uploads/Setting/'.$setting->about_image) }}" class="preview-img">
                                                @else
                                                    <div class="py-2 text-muted small">No Image</div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="small font-weight-bold">Fact Background</label>
                                            <input type="file" name="fact_bg_image" class="form-control-file mb-2">
                                            <div class="asset-preview-wrapper">
                                                @if($setting->fact_bg_image)
                                                    <img src="{{ asset('uploads/Setting/'.$setting->fact_bg_image) }}" class="preview-img">
                                                @else
                                                    <div class="py-2 text-muted small">No Image</div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <h6 class="section-title">Home Page Assets (Carousel 2)</h6>
                                <div class="row clearfix mb-5">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="small font-weight-bold">Slider 2 BG</label>
                                            <input type="file" name="carousel_bg_2" class="form-control-file mb-2">
                                            <div class="asset-preview-wrapper">
                                                @if($setting->carousel_bg_2)
                                                    <img src="{{ asset('uploads/Setting/'.$setting->carousel_bg_2) }}" class="preview-img">
                                                @else
                                                    <div class="py-2 text-muted small">No Image</div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="small font-weight-bold">Slider 2 Car</label>
                                            <input type="file" name="carousel_img_2" class="form-control-file mb-2">
                                            <div class="asset-preview-wrapper">
                                                @if($setting->carousel_img_2)
                                                    <img src="{{ asset('uploads/Setting/'.$setting->carousel_img_2) }}" class="preview-img">
                                                @else
                                                    <div class="py-2 text-muted small">No Image</div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                </div>

                                <h6 class="section-title">Connectivity & SEO</h6>
                                <div class="row clearfix mb-4">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Main Support Phone</label>
                                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $setting->phone) }}">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Global Info Email</label>
                                            <input type="email" name="emailInfo" class="form-control" value="{{ old('emailInfo', $setting->emailInfo) }}">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold">SEO Keywords</label>
                                            <input type="text" name="keywords" class="form-control" value="{{ old('keywords', $setting->keywords) }}">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Google Map Embed Code</label>
                                            <textarea name="google_map" class="form-control" rows="3" placeholder="Paste <iframe> embed code here">{{ old('google_map', $setting->google_map) }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                <h6 class="section-title">Social Media Ecosystem</h6>
                                <div class="row clearfix mb-4">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-primary"><i class="fab fa-facebook social-icon"></i>Facebook URL</label>
                                            <input type="url" name="facebook" class="form-control border-primary" value="{{ old('facebook', $setting->facebook) }}" placeholder="https://facebook.com/yourpage">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-danger"><i class="fab fa-instagram social-icon"></i>Instagram URL</label>
                                            <input type="url" name="instagram" class="form-control border-danger" value="{{ old('instagram', $setting->instagram) }}" placeholder="https://instagram.com/yourhandle">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-info"><i class="fab fa-twitter social-icon"></i>Twitter (X) URL</label>
                                            <input type="url" name="twitter" class="form-control border-info" value="{{ old('twitter', $setting->twitter) }}" placeholder="https://twitter.com/yourhandle">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-danger"><i class="fab fa-youtube social-icon"></i>YouTube Channel</label>
                                            <input type="url" name="youtube" class="form-control border-danger" value="{{ old('youtube', $setting->youtube) }}" placeholder="https://youtube.com/c/yourchannel">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-info"><i class="fab fa-telegram social-icon"></i>Telegram Link</label>
                                            <input type="url" name="telegram" class="form-control border-info" value="{{ old('telegram', $setting->telegram) }}" placeholder="https://t.me/yourchannel">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-success"><i class="fab fa-whatsapp social-icon"></i>WhatsApp Business</label>
                                            <input type="text" name="whatsapp" class="form-control border-success" value="{{ old('whatsapp', $setting->whatsapp) }}" placeholder="e.g. +251 9...">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- English Content -->
                            <div class="tab-pane fade" id="content_en" role="tabpanel">
                                <h6 class="section-title">English Website Content</h6>
                                <div class="row clearfix mb-4">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="font-weight-bold">About Statement</label>
                                            <textarea name="about_note" class="form-control" rows="4">{{ old('about_note', $setting->about_note) }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Footer Description</label>
                                            <textarea name="footer_note" class="form-control" rows="2">{{ old('footer_note', $setting->footer_note) }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Meta Description</label>
                                            <textarea name="sitedescription" class="form-control" rows="2">{{ old('sitedescription', $setting->sitedescription) }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Appearance & Theme -->
                            <div class="tab-pane fade" id="appearance" role="tabpanel">
                                <h6 class="section-title">Color Configuration</h6>
                                <p class="text-muted mb-5 small">Choose colors using the color picker or enter hex codes directly (e.g., #14A68B)</p>
                                
                                <div class="row">
                                    <!-- Primary Style -->
                                    <div class="col-md-4 mb-4">
                                        <div class="color-config-card">
                                            <h6 class="font-weight-bold mb-4 text-dark">Primary Style</h6>
                                            <div class="color-input-group mb-3">
                                                <div class="color-picker-wrapper">
                                                    <input type="color" id="primary_color_picker" value="{{ old('primary_color', $setting->primary_color ?? '#1a1a2e') }}">
                                                </div>
                                                <input type="text" name="primary_color" id="primary_color_text" class="form-control color-hex-input text-uppercase" value="{{ old('primary_color', $setting->primary_color ?? '#1a1a2e') }}">
                                            </div>
                                            <small class="text-muted d-block">Used for sidebar and main backgrounds</small>
                                        </div>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="col-md-4 mb-4">
                                        <div class="color-config-card">
                                            <h6 class="font-weight-bold mb-4 text-dark">Action Buttons</h6>
                                            <div class="color-input-group mb-3">
                                                <div class="color-picker-wrapper">
                                                    <input type="color" id="secondary_color_picker" value="{{ old('secondary_color', $setting->secondary_color ?? '#f59e0b') }}">
                                                </div>
                                                <input type="text" name="secondary_color" id="secondary_color_text" class="form-control color-hex-input text-uppercase" value="{{ old('secondary_color', $setting->secondary_color ?? '#f59e0b') }}">
                                            </div>
                                            <small class="text-muted d-block">Used for buttons and highlights</small>
                                        </div>
                                    </div>

                                    <!-- Header Background -->
                                    <div class="col-md-4 mb-4">
                                        <div class="color-config-card">
                                            <h6 class="font-weight-bold mb-4 text-dark">Header Background</h6>
                                            <div class="color-input-group mb-3">
                                                <div class="color-picker-wrapper">
                                                    <input type="color" id="header_color_picker" value="{{ old('header_color', $setting->header_color ?? '#1a1a2e') }}">
                                                </div>
                                                <input type="text" name="header_color" id="header_color_text" class="form-control color-hex-input text-uppercase" value="{{ old('header_color', $setting->header_color ?? '#1a1a2e') }}">
                                            </div>
                                            <small class="text-muted d-block">Top navigation bar color</small>
                                        </div>
                                    </div>

                                    <!-- Footer Background -->
                                    <div class="col-md-4 mb-4">
                                        <div class="color-config-card">
                                            <h6 class="font-weight-bold mb-4 text-dark">Footer Background</h6>
                                            <div class="color-input-group mb-3">
                                                <div class="color-picker-wrapper">
                                                    <input type="color" id="footer_color_picker" value="{{ old('footer_color', $setting->footer_color ?? '#1a1a2e') }}">
                                                </div>
                                                <input type="text" name="footer_color" id="footer_color_text" class="form-control color-hex-input text-uppercase" value="{{ old('footer_color', $setting->footer_color ?? '#1a1a2e') }}">
                                            </div>
                                            <small class="text-muted d-block">Bottom footer section color</small>
                                        </div>
                                    </div>

                                    <!-- Main Font Color -->
                                    <div class="col-md-4 mb-4">
                                        <div class="color-config-card">
                                            <h6 class="font-weight-bold mb-4 text-dark">Main Font Color</h6>
                                            <div class="color-input-group mb-3">
                                                <div class="color-picker-wrapper">
                                                    <input type="color" id="font_color_picker" value="{{ old('font_color', $setting->font_color ?? '#334155') }}">
                                                </div>
                                                <input type="text" name="font_color" id="font_color_text" class="form-control color-hex-input text-uppercase" value="{{ old('font_color', $setting->font_color ?? '#334155') }}">
                                            </div>
                                            <small class="text-muted d-block">Primary text color</small>
                                        </div>
                                    </div>

                                    <!-- Success / Accent -->
                                    <div class="col-md-4 mb-4">
                                        <div class="color-config-card">
                                            <h6 class="font-weight-bold mb-4 text-dark">Success / Accent</h6>
                                            <div class="color-input-group mb-3">
                                                <div class="color-picker-wrapper">
                                                    <input type="color" id="accent_color_picker" value="{{ old('accent_color', $setting->accent_color ?? '#9da975') }}">
                                                </div>
                                                <input type="text" name="accent_color" id="accent_color_text" class="form-control color-hex-input text-uppercase" value="{{ old('accent_color', $setting->accent_color ?? '#9da975') }}">
                                            </div>
                                            <small class="text-muted d-block">Teal accent for success states</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Home Content (Cards & Welcome) -->
                            <div class="tab-pane fade" id="home_content" role="tabpanel">
                                <h6 class="section-title">Welcome Section Configuration</h6>
                                <div class="row clearfix mb-4">
                                     <div class="col-md-12">
                                         <div class="form-group">
                                             <label class="font-weight-bold">Welcome Title</label>
                                             <input type="text" name="welcome_title" class="form-control" value="{{ $setting->welcome_title ?? 'Vehicle Management System Platform' }}">
                                         </div>
                                     </div>
                                     <div class="col-md-12">
                                         <div class="form-group">
                                             <label class="font-weight-bold">Welcome Description</label>
                                             <textarea name="welcome_desc" class="form-control" rows="3">{{ $setting->welcome_desc }}</textarea>
                                         </div>
                                     </div>
                                </div>

                                <h6 class="section-title">Platform Testimonials (4 Featured)</h6>
                                <div class="row clearfix mb-4">
                                    <!-- Testimonial 1 -->
                                    <div class="col-md-3">
                                        <div class="card p-3 border mb-3">
                                            <h6 class="text-primary border-bottom pb-2">Testimonial 1</h6>
                                            
                                            <!-- English -->
                                            <div class="form-group mb-2">
                                                <label class="small font-weight-bold text-muted">Author Name (En)</label>
                                                <input type="text" name="feature_1_title" class="form-control" value="{{ $setting->feature_1_title }}" placeholder="e.g. John Doe">
                                            </div>
                                            <div class="form-group mb-2">
                                                <label class="small font-weight-bold text-muted">Feedback (En)</label>
                                                <textarea name="feature_1_desc" class="form-control" rows="2" placeholder="Excellent system!">{{ $setting->feature_1_desc }}</textarea>
                                            </div>

                                            <!-- Amharic -->
                                            <div class="form-group mb-2">
                                                <label class="small font-weight-bold text-info">ስም (Am)</label>
                                                <input type="text" name="feature_1_title_am" class="form-control" value="{{ $setting->feature_1_title_am }}" placeholder="ለምሳሌ፡ ዮሐንስ አበበ">
                                            </div>
                                            <div class="form-group mb-2">
                                                <label class="small font-weight-bold text-info">አስተያየት (Am)</label>
                                                <textarea name="feature_1_desc_am" class="form-control" rows="2" placeholder="በጣም ግሩም ሥርዓት ነው!">{{ $setting->feature_1_desc_am }}</textarea>
                                            </div>

                                            <div class="form-group">
                                                <label class="small font-weight-bold">Author Photo</label>
                                                <input type="file" name="feature_1_icon" class="form-control-file mb-2">
                                                @if($setting->feature_1_icon)
                                                    <div class="asset-preview-wrapper p-2">
                                                        <img src="{{ asset('uploads/Setting/'.$setting->feature_1_icon) }}" class="preview-img" style="max-height: 40px;">
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Testimonial 2 -->
                                    <div class="col-md-3">
                                        <div class="card p-3 border mb-3">
                                            <h6 class="text-primary border-bottom pb-2">Testimonial 2</h6>

                                            <!-- English -->
                                            <div class="form-group mb-2">
                                                <label class="small font-weight-bold text-muted">Author Name (En)</label>
                                                <input type="text" name="feature_2_title" class="form-control" value="{{ $setting->feature_2_title }}" placeholder="e.g. Jane Smith">
                                            </div>
                                            <div class="form-group mb-2">
                                                <label class="small font-weight-bold text-muted">Feedback (En)</label>
                                                <textarea name="feature_2_desc" class="form-control" rows="2" placeholder="Highly reliable.">{{ $setting->feature_2_desc }}</textarea>
                                            </div>

                                            <!-- Amharic -->
                                            <div class="form-group mb-2">
                                                <label class="small font-weight-bold text-info">ስም (Am)</label>
                                                <input type="text" name="feature_2_title_am" class="form-control" value="{{ $setting->feature_2_title_am }}" placeholder="ለምሳሌ፡ ዘነበች አስፋው">
                                            </div>
                                            <div class="form-group mb-2">
                                                <label class="small font-weight-bold text-info">አስተያየት (Am)</label>
                                                <textarea name="feature_2_desc_am" class="form-control" rows="2" placeholder="አስተማማኝ ሥርዓት።">{{ $setting->feature_2_desc_am }}</textarea>
                                            </div>

                                            <div class="form-group">
                                                <label class="small font-weight-bold">Author Photo</label>
                                                <input type="file" name="feature_2_icon" class="form-control-file mb-2">
                                                @if($setting->feature_2_icon)
                                                    <div class="asset-preview-wrapper p-2">
                                                        <img src="{{ asset('uploads/Setting/'.$setting->feature_2_icon) }}" class="preview-img" style="max-height: 40px;">
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Testimonial 3 -->
                                    <div class="col-md-3">
                                        <div class="card p-3 border mb-3">
                                            <h6 class="text-primary border-bottom pb-2">Testimonial 3</h6>

                                            <!-- English -->
                                            <div class="form-group mb-2">
                                                <label class="small font-weight-bold text-muted">Author Name (En)</label>
                                                <input type="text" name="feature_3_title" class="form-control" value="{{ $setting->feature_3_title }}" placeholder="e.g. Samuel T.">
                                            </div>
                                            <div class="form-group mb-2">
                                                <label class="small font-weight-bold text-muted">Feedback (En)</label>
                                                <textarea name="feature_3_desc" class="form-control" rows="2" placeholder="Superb platform.">{{ $setting->feature_3_desc }}</textarea>
                                            </div>

                                            <!-- Amharic -->
                                            <div class="form-group mb-2">
                                                <label class="small font-weight-bold text-info">ስም (Am)</label>
                                                <input type="text" name="feature_3_title_am" class="form-control" value="{{ $setting->feature_3_title_am }}" placeholder="ለምሳሌ፡ ሳሙኤል ተሰማ">
                                            </div>
                                            <div class="form-group mb-2">
                                                <label class="small font-weight-bold text-info">አስተያየት (Am)</label>
                                                <textarea name="feature_3_desc_am" class="form-control" rows="2" placeholder="ድንቅ መድረክ!">{{ $setting->feature_3_desc_am }}</textarea>
                                            </div>

                                            <div class="form-group">
                                                <label class="small font-weight-bold">Author Photo</label>
                                                <input type="file" name="feature_3_icon" class="form-control-file mb-2">
                                                @if($setting->feature_3_icon)
                                                    <div class="asset-preview-wrapper p-2">
                                                        <img src="{{ asset('uploads/Setting/'.$setting->feature_3_icon) }}" class="preview-img" style="max-height: 40px;">
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Testimonial 4 -->
                                    <div class="col-md-3">
                                        <div class="card p-3 border mb-3">
                                            <h6 class="text-primary border-bottom pb-2">Testimonial 4</h6>

                                            <!-- English -->
                                            <div class="form-group mb-2">
                                                <label class="small font-weight-bold text-muted">Author Name (En)</label>
                                                <input type="text" name="feature_4_title" class="form-control" value="{{ $setting->feature_4_title }}" placeholder="e.g. Alex M.">
                                            </div>
                                            <div class="form-group mb-2">
                                                <label class="small font-weight-bold text-muted">Feedback (En)</label>
                                                <textarea name="feature_4_desc" class="form-control" rows="2" placeholder="Revolutionary tool!">{{ $setting->feature_4_desc }}</textarea>
                                            </div>

                                            <!-- Amharic -->
                                            <div class="form-group mb-2">
                                                <label class="small font-weight-bold text-info">ስም (Am)</label>
                                                <input type="text" name="feature_4_title_am" class="form-control" value="{{ $setting->feature_4_title_am }}" placeholder="ለምሳሌ፡ አበበ ብሩ">
                                            </div>
                                            <div class="form-group mb-2">
                                                <label class="small font-weight-bold text-info">አስተያየት (Am)</label>
                                                <textarea name="feature_4_desc_am" class="form-control" rows="2" placeholder="አዲስ ዓይነት መሣሪያ!">{{ $setting->feature_4_desc_am }}</textarea>
                                            </div>

                                            <div class="form-group">
                                                <label class="small font-weight-bold">Author Photo</label>
                                                <input type="file" name="feature_4_icon" class="form-control-file mb-2">
                                                @if($setting->feature_4_icon)
                                                    <div class="asset-preview-wrapper p-2">
                                                        <img src="{{ asset('uploads/Setting/'.$setting->feature_4_icon) }}" class="preview-img" style="max-height: 40px;">
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Amharic Content -->
                            <div class="tab-pane fade" id="content_am" role="tabpanel">
                                <h6 class="section-title">የአማርኛ ድህረ ገጽ ይዘት (Amharic)</h6>
                                <div class="row clearfix mb-4">
                                    <div class="col-md-12 mb-3">
                                        <div class="alert alert-info py-2">
                                            <small><i class="fas fa-info-circle mr-1"></i> የፖርታል ስም እና መፈክር በ "General & Branding" ታብ ስር ይገኛሉ (Portal Name and Tagline are managed under the General tab).</small>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="font-weight-bold">ስለ እኛ (About Us)</label>
                                            <textarea name="about_note_am" class="form-control" rows="4">{{ $setting->about_note_am }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="font-weight-bold">የግርጌ ማስታወሻ (Footer Note)</label>
                                            <textarea name="footer_note_am" class="form-control" rows="2">{{ $setting->footer_note_am }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="font-weight-bold">SEO ቁልፍ ቃላት (SEO Keywords)</label>
                                            <input type="text" name="keywords_am" class="form-control" value="{{ $setting->keywords_am }}" placeholder="ለምሳሌ፡ የተሽከርካሪ አስተዳደር, ፍሊት አስተዳደር">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="font-weight-bold">ሜታ መግለጫ (Meta Description)</label>
                                            <textarea name="sitedescription_am" class="form-control" rows="2">{{ $setting->sitedescription_am }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                           
                            <!-- Strategic & Platform Stats Combined -->
                            <div class="tab-pane fade" id="strategic" role="tabpanel">
                                <h6 class="section-title">Strategic Statements (English)</h6>
                                <div class="row clearfix mb-4">
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-primary">Vision</label>
                                            <textarea name="vision" class="form-control" rows="3">{{ $setting->vision }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-primary">Mission</label>
                                            <textarea name="mission" class="form-control" rows="3">{{ $setting->mission }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-primary">Objectives</label>
                                            <textarea name="objectives" class="form-control" rows="3">{{ $setting->objectives }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-primary">Core Values</label>
                                            <textarea name="values" class="form-control" rows="3">{{ $setting->values }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-primary">Focus Areas</label>
                                            <textarea name="focuses" class="form-control" rows="3">{{ $setting->focuses }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                <hr class="my-4">

                                <h6 class="section-title">Strategic Statements (Amharic)</h6>
                                <div class="row clearfix mb-4">
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-warning">ራዕይ (Vision)</label>
                                            <textarea name="vision_am" class="form-control" rows="3">{{ $setting->vision_am }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-warning">ተልዕኮ (Mission)</label>
                                            <textarea name="mission_am" class="form-control" rows="3">{{ $setting->mission_am }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-warning">ግብ (Objectives)</label>
                                            <textarea name="objectives_am" class="form-control" rows="3">{{ $setting->objectives_am }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-warning">ጣና እሴቶች (Core Values)</label>
                                            <textarea name="values_am" class="form-control" rows="3">{{ $setting->values_am }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-warning">የትኩረት መስኮች (Focus Areas)</label>
                                            <textarea name="focuses_am" class="form-control" rows="3">{{ $setting->focuses_am }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                <hr class="my-5">

                                <h6 class="section-title">Platform Statistics</h6>
                                <p class="text-muted mb-4 small">Configure the numbers displayed on the global landing page counters.</p>
                                
                                <div class="row clearfix mb-4">
                                    <div class="col-md-3 mb-3">
                                        <div class="form-group stats-card">
                                            <label class="font-weight-bold text-success"><i class="fas fa-sitemap mr-2"></i>Total Departments</label>
                                            <input type="number" name="no_departments" class="form-control" value="{{ $setting->no_departments ?? 0 }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <div class="form-group stats-card">
                                            <label class="font-weight-bold text-success"><i class="fas fa-users mr-2"></i>Total Personnel</label>
                                            <input type="number" name="no_employees" class="form-control" value="{{ $setting->no_employees ?? 0 }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <div class="form-group stats-card">
                                            <label class="font-weight-bold text-success"><i class="fas fa-id-card mr-2"></i>Active Drivers</label>
                                            <input type="number" name="no_driver" class="form-control" value="{{ $setting->no_driver ?? 0 }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <div class="form-group stats-card">
                                            <label class="font-weight-bold text-success"><i class="fas fa-car mr-2"></i>Global Fleet Size</label>
                                            <input type="number" name="no_vehicles" class="form-control" value="{{ $setting->no_vehicles ?? 0 }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="row clearfix mb-4">
                                    <div class="col-md-3 mb-3">
                                        <div class="form-group stats-card">
                                            <label class="font-weight-bold text-info"><i class="fas fa-user-shield mr-2"></i>Platform Admins</label>
                                            <input type="number" name="no_technicians" class="form-control" value="{{ $setting->no_technicians ?? 0 }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <div class="form-group stats-card">
                                            <label class="font-weight-bold text-info"><i class="fas fa-building mr-2"></i>Registered Bureaus</label>
                                            <input type="number" name="no_clients" class="form-control" value="{{ $setting->no_clients ?? 0 }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <div class="form-group stats-card">
                                            <label class="font-weight-bold text-info"><i class="fas fa-tasks mr-2"></i>Completed Projects</label>
                                            <input type="number" name="no_projects" class="form-control" value="{{ $setting->no_projects ?? 0 }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <div class="form-group stats-card">
                                            <label class="font-weight-bold text-info"><i class="fas fa-calendar-alt mr-2"></i>Years of Experience</label>
                                            <input type="number" name="no_experience" class="form-control" value="{{ $setting->no_experience ?? 0 }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="row clearfix">
                                    <div class="col-md-3 mb-3">
                                        <div class="form-group stats-card">
                                            <label class="font-weight-bold text-secondary"><i class="fas fa-handshake mr-2"></i>Social Activities</label>
                                            <input type="number" name="no_social" class="form-control" value="{{ $setting->no_social ?? 0 }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <div class="form-group stats-card">
                                            <label class="font-weight-bold text-secondary"><i class="fas fa-user-tie mr-2"></i>Department Heads</label>
                                            <input type="number" name="no_departmenheads" class="form-control" value="{{ $setting->no_departmenheads ?? 0 }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class="mt-4 pt-3 border-top">
                            <button type="submit" class="btn btn-premium btn-lg">
                                <i class="zmdi zmdi-check-circle"></i> Save All Global Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        function syncColorInput(pickerId, textId) {
            var picker = document.getElementById(pickerId);
            var text = document.getElementById(textId);
            if(!picker || !text) return;
            
            picker.addEventListener('input', function() {
                text.value = this.value.toUpperCase();
            });
            
            text.addEventListener('input', function() {
                var val = this.value;
                if(/^#[0-9A-F]{6}$/i.test(val)) {
                    picker.value = val;
                }
            });
        }
        
        syncColorInput('primary_color_picker', 'primary_color_text');
        syncColorInput('secondary_color_picker', 'secondary_color_text');
        syncColorInput('header_color_picker', 'header_color_text');
        syncColorInput('footer_color_picker', 'footer_color_text');
        syncColorInput('font_color_picker', 'font_color_text');
        syncColorInput('accent_color_picker', 'accent_color_text');
    });
</script>
@endsection

