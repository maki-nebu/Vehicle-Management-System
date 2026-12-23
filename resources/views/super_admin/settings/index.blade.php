@extends('layouts.super')

@section('title', 'Global Site Settings')

@section('css')
<style>
    .settings-card {
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    }
    .section-title {
        font-size: 16px;
        font-weight: 800;
        color: #5680E9;
        margin-bottom: 30px;
        padding-left: 15px;
        border-left: 5px solid #5680E9;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-bottom: 1px solid #C1C8E4;
        padding-bottom: 10px;
        display: block;
    }
    .color-config-card {
        background: #fff;
        border-radius: 16px;
        padding: 25px;
        border: 1.5px solid #C1C8E4;
        box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        height: 100%;
        transition: all 0.3s ease;
    }
    .color-config-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(86, 128, 233, 0.1);
    }
    .color-input-group {
        display: flex;
        align-items: center;
        background: #fbfcfd;
        border: 1.5px solid #C1C8E4;
        border-radius: 12px;
        padding: 8px 12px;
        transition: all 0.3s ease;
    }
    .color-input-group:focus-within {
        border-color: #5680E9;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(86, 128, 233, 0.1);
    }
    .color-picker-wrapper {
        width: 45px;
        height: 32px;
        border-radius: 6px;
        overflow: hidden;
        border: 1px solid #C1C8E4;
        margin-right: 15px;
        flex-shrink: 0;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    /* ... color picker input ... */
    .color-hex-input {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
        height: auto !important;
        font-family: 'Monaco', 'Consolas', monospace;
        font-weight: 700;
        color: #2D2D2D;
        letter-spacing: 1px;
        font-size: 16px;
    }
    .form-control {
        border-radius: 10px;
        border: 1.5px solid #C1C8E4;
        padding: 12px 15px;
        height: auto;
        transition: all 0.3s;
        overflow: hidden;
        word-wrap: break-word;
        white-space: pre-wrap;
    }
    .form-control:focus {
        border-color: #5680E9;
        box-shadow: 0 0 0 4px rgba(86, 128, 233, 0.1);
    }
    /* Ensure textarea content stays inside */
    textarea.form-control {
        resize: vertical;
        overflow-y: auto;
        overflow-x: hidden;
    }
    .asset-preview-wrapper {
        background: #f8fafc;
        padding: 20px;
        border-radius: 12px;
        border: 1px dashed #C1C8E4;
        text-align: center;
        margin-top: 10px;
        transition: all 0.3s;
    }
    .asset-preview-wrapper:hover {
        background: #fff;
        border-color: #5680E9;
    }
    .preview-img {
        max-height: 80px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .header-icon {
        float: left;
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #5680E9, #5AB9EA);
        color: #fff;
        text-align: center;
        line-height: 45px;
        border-radius: 14px;
        margin-right: 15px;
        font-size: 22px;
        box-shadow: 0 8px 15px rgba(86, 128, 233, 0.2);
    }
    .nav-tabs-custom {
        display: flex;
        gap: 10px;
        margin-bottom: 30px;
        border-bottom: 2px solid #C1C8E4;
        padding-bottom: 5px;
    }
    .nav-tabs-custom .nav-link {
        border: none;
        padding: 12px 20px;
        font-weight: 600;
        color: #64748b;
        border-radius: 10px 10px 0 0;
        transition: all 0.3s;
        cursor: pointer;
    }
    .nav-tabs-custom .nav-link:hover {
        background: #f8fafc;
        color: #5680E9;
    }
    .nav-tabs-custom .nav-link.active {
        color: #5680E9;
        background: #fff;
        border-bottom: 3px solid #5680E9;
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
                    <h2>
                        <div class="header-icon"><i class="zmdi zmdi-globe-alt"></i></div>
                        <div>
                            <strong>Platform</strong> Identity
                            <small>Configure root branding and multi-language public content</small>
                        </div>
                    </h2>
                </div>
                <div class="body p-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>✅ Success!</strong> {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>❌ Error!</strong> {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>❌ Validation Errors:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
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
                                <a class="nav-link" data-toggle="tab" href="#strategic" role="tab">Vision & Mission</a>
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
                                            <label class="font-weight-bold text-dark"><span class="badge badge-info mr-2">አማርኛ</span> Portal Name (Amharic)</label>
                                            <input type="text" name="siteTitle_am" class="form-control" value="{{ old('siteTitle_am', $setting->siteTitle_am) }}" placeholder="">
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
                                            <label class="font-weight-bold text-dark"><span class="badge badge-info mr-2">አማርኛ</span> Portal Tagline (Amharic)</label>
                                            <input type="text" name="siteMoto_am" class="form-control" value="{{ old('siteMoto_am', $setting->siteMoto_am) }}" placeholder="">
                                        </div>
                                    </div>
                                </div>

                                <h6 class="section-title">Visual Branding</h6>
                                <div class="row clearfix mb-5">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="small font-weight-bold">Logo Transparent</label>
                                            <input type="file" name="logo_transparent" id="logo_transparent" class="form-control-file mb-2" accept="image/*" onchange="previewFile(this)">
                                            <small class="text-muted d-block mb-2">Max 2MB (PNG, JPG, SVG)</small>
                                            <div class="asset-preview-wrapper">
                                                @if($setting->logo_transparent)
                                                    <img src="{{ asset('uploads/Setting/'.$setting->logo_transparent) }}" class="preview-img" id="preview_logo_transparent">
                                                @else
                                                    <div class="py-2 text-muted small" id="preview_logo_transparent">No Logo</div>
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
                                    <div class="col-md-3 mt-3">
                                        <div class="form-group">
                                            <label class="small font-weight-bold text-primary"><i class="fas fa-stamp mr-1"></i> Official System / Company Stamp</label>
                                            <input type="file" name="official_stamp" class="form-control-file mb-2" accept="image/*">
                                            <div class="asset-preview-wrapper">
                                                @if($setting->official_stamp)
                                                    <img src="{{ asset('uploads/Setting/'.$setting->official_stamp) }}" class="preview-img" style="max-height: 75px;">
                                                @else
                                                    <div class="py-2 text-muted small">No Official Stamp</div>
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
                                            <label class="font-weight-bold">SEO Keywords (English)</label>
                                            <input type="text" name="keywords" class="form-control" value="{{ old('keywords', $setting->keywords) }}" placeholder="e.g., fleet, vehicle, management">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold"><span class="badge badge-info mr-2">አማርኛ</span> SEO Keywords (Amharic)</label>
                                            <input type="text" name="keywords_am" class="form-control" value="{{ old('keywords_am', $setting->keywords_am) }}" placeholder="">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="font-weight-bold">Google Map Embed Code</label>
                                            <textarea name="google_map" class="form-control" rows="3" placeholder="Paste <iframe> embed code here">{{ old('google_map', $setting->google_map) }}</textarea>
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
                                            <label class="font-weight-bold">Meta Description (English)</label>
                                            <textarea name="sitedescription" class="form-control" rows="2" placeholder="A brief description of your website for search engines">{{ old('sitedescription', $setting->sitedescription) }}</textarea>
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
                                     <div class="col-md-6">
                                         <div class="form-group">
                                             <label class="font-weight-bold">Welcome Title (English)</label>
                                             <input type="text" name="welcome_title" class="form-control" value="{{ old('welcome_title', $setting->welcome_title ?? 'Vehicle Management System Platform') }}" placeholder="e.g. Welcome to VMS">
                                         </div>
                                     </div>
                                     <div class="col-md-6">
                                         <div class="form-group">
                                             <label class="font-weight-bold"><span class="badge badge-info mr-2">አማርኛ</span> Welcome Title (Amharic)</label>
                                             <input type="text" name="welcome_title_am" class="form-control" value="{{ old('welcome_title_am', $setting->welcome_title_am ?? '') }}" placeholder="">
                                         </div>
                                     </div>
                                </div>
                                <div class="row clearfix mb-4">
                                     <div class="col-md-6">
                                         <div class="form-group">
                                             <label class="font-weight-bold">Welcome Description (English)</label>
                                             <textarea name="welcome_desc" class="form-control" rows="3" placeholder="Brief description...">{{ old('welcome_desc', $setting->welcome_desc) }}</textarea>
                                         </div>
                                     </div>
                                     <div class="col-md-6">
                                         <div class="form-group">
                                             <label class="font-weight-bold"><span class="badge badge-info mr-2">አማርኛ</span> Welcome Description (Amharic)</label>
                                             <textarea name="welcome_desc_am" class="form-control" rows="3" placeholder="">{{ old('welcome_desc_am', $setting->welcome_desc_am) }}</textarea>
                                         </div>
                                     </div>
                                </div>

                                <h6 class="section-title">Feature Cards (4 Cards)</h6>
                                <div class="row clearfix mb-4">
                                    <!-- Card 1 -->
                                    <div class="col-md-6 mb-3">
                                        <div class="card p-3 border">
                                            <h6 class="text-primary">Card 1 - Real-time Tracking</h6>
                                            <div class="form-group">
                                                <label class="small font-weight-bold">Title (English)</label>
                                                <input type="text" name="feature_1_title" class="form-control" value="{{ old('feature_1_title', $setting->feature_1_title) }}" placeholder="Real-time Vehicle Tracking System">
                                            </div>
                                            <div class="form-group">
                                                <label class="small font-weight-bold"><span class="badge badge-info mr-1">አማርኛ</span> Title (Amharic)</label>
                                                <input type="text" name="feature_1_title_am" class="form-control" value="{{ old('feature_1_title_am', $setting->feature_1_title_am) }}" placeholder="">
                                            </div>
                                            <div class="form-group">
                                                <label class="small font-weight-bold">Description (English)</label>
                                                <textarea name="feature_1_desc" class="form-control" rows="2">{{ old('feature_1_desc', $setting->feature_1_desc) }}</textarea>
                                            </div>
                                            <div class="form-group">
                                                <label class="small font-weight-bold"><span class="badge badge-info mr-1">አማርኛ</span> Description (Amharic)</label>
                                                <textarea name="feature_1_desc_am" class="form-control" rows="2">{{ old('feature_1_desc_am', $setting->feature_1_desc_am) }}</textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Card 2 -->
                                    <div class="col-md-6 mb-3">
                                        <div class="card p-3 border">
                                            <h6 class="text-primary">Card 2 - Fuel Efficiency</h6>
                                            <div class="form-group">
                                                <label class="small font-weight-bold">Title (English)</label>
                                                <input type="text" name="feature_2_title" class="form-control" value="{{ old('feature_2_title', $setting->feature_2_title) }}" placeholder="Fuel Usage Efficiency">
                                            </div>
                                            <div class="form-group">
                                                <label class="small font-weight-bold"><span class="badge badge-info mr-1">አማርኛ</span> Title (Amharic)</label>
                                                <input type="text" name="feature_2_title_am" class="form-control" value="{{ old('feature_2_title_am', $setting->feature_2_title_am) }}" placeholder="">
                                            </div>
                                            <div class="form-group">
                                                <label class="small font-weight-bold">Description (English)</label>
                                                <textarea name="feature_2_desc" class="form-control" rows="2">{{ old('feature_2_desc', $setting->feature_2_desc) }}</textarea>
                                            </div>
                                            <div class="form-group">
                                                <label class="small font-weight-bold"><span class="badge badge-info mr-1">አማርኛ</span> Description (Amharic)</label>
                                                <textarea name="feature_2_desc_am" class="form-control" rows="2">{{ old('feature_2_desc_am', $setting->feature_2_desc_am) }}</textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Card 3 -->
                                    <div class="col-md-6 mb-3">
                                        <div class="card p-3 border">
                                            <h6 class="text-primary">Card 3 - Role Management</h6>
                                            <div class="form-group">
                                                <label class="small font-weight-bold">Title (English)</label>
                                                <input type="text" name="feature_3_title" class="form-control" value="{{ old('feature_3_title', $setting->feature_3_title) }}" placeholder="Role Management">
                                            </div>
                                            <div class="form-group">
                                                <label class="small font-weight-bold"><span class="badge badge-info mr-1">አማርኛ</span> Title (Amharic)</label>
                                                <input type="text" name="feature_3_title_am" class="form-control" value="{{ old('feature_3_title_am', $setting->feature_3_title_am) }}" placeholder="">
                                            </div>
                                            <div class="form-group">
                                                <label class="small font-weight-bold">Description (English)</label>
                                                <textarea name="feature_3_desc" class="form-control" rows="2">{{ old('feature_3_desc', $setting->feature_3_desc) }}</textarea>
                                            </div>
                                            <div class="form-group">
                                                <label class="small font-weight-bold"><span class="badge badge-info mr-1">አማርኛ</span> Description (Amharic)</label>
                                                <textarea name="feature_3_desc_am" class="form-control" rows="2">{{ old('feature_3_desc_am', $setting->feature_3_desc_am) }}</textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Card 4 -->
                                    <div class="col-md-6 mb-3">
                                        <div class="card p-3 border">
                                            <h6 class="text-primary">Card 4 - Smart Reporting</h6>
                                            <div class="form-group">
                                                <label class="small font-weight-bold">Title (English)</label>
                                                <input type="text" name="feature_4_title" class="form-control" value="{{ old('feature_4_title', $setting->feature_4_title) }}" placeholder="Smart Reporting">
                                            </div>
                                            <div class="form-group">
                                                <label class="small font-weight-bold"><span class="badge badge-info mr-1">አማርኛ</span> Title (Amharic)</label>
                                                <input type="text" name="feature_4_title_am" class="form-control" value="{{ old('feature_4_title_am', $setting->feature_4_title_am) }}" placeholder="">
                                            </div>
                                            <div class="form-group">
                                                <label class="small font-weight-bold">Description (English)</label>
                                                <textarea name="feature_4_desc" class="form-control" rows="2">{{ old('feature_4_desc', $setting->feature_4_desc) }}</textarea>
                                            </div>
                                            <div class="form-group">
                                                <label class="small font-weight-bold"><span class="badge badge-info mr-1">አማርኛ</span> Description (Amharic)</label>
                                                <textarea name="feature_4_desc_am" class="form-control" rows="2">{{ old('feature_4_desc_am', $setting->feature_4_desc_am) }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <h6 class="section-title">Platform Numerical Counters</h6>
                                <p class="text-muted mb-4 small">Configure the 6 numbers displayed on the global landing page counters. <strong>Real database counts are shown below each field.</strong></p>
                                
                                <div class="row clearfix mb-4">
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">1. Total Vehicles</label>
                                            <input type="number" name="no_vehicles" class="form-control" value="{{ $setting->no_vehicles ?? 0 }}">
                                            <small class="text-success"><i class="zmdi zmdi-check-circle"></i> <strong>Real count from database: {{ $realCounts['vehicles'] ?? 0 }}</strong></small><br>
                                            <small class="text-muted">Displayed as "Total Vehicles" / "ጠቅላላ ተሽከርካሪዎች"</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">2. Years Experience</label>
                                            <input type="number" name="no_experience" class="form-control" value="{{ $setting->no_experience ?? 0 }}">
                                            <small class="text-muted"><i class="zmdi zmdi-info"></i> Manual entry (not auto-calculated)</small><br>
                                            <small class="text-muted">Displayed as "Years Experience" / "የስራ ዓመታት"</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">3. Total Bureau Users</label>
                                            <input type="number" name="no_clients" class="form-control" value="{{ $setting->no_clients ?? 0 }}">
                                            <small class="text-success"><i class="zmdi zmdi-check-circle"></i> <strong>Real count from database: {{ $realCounts['clients'] ?? 0 }}</strong></small><br>
                                            <small class="text-muted">Displayed as "Total Bureau Users" / "ጠቅላላ ቢሮ ተጠቃሚዎች"</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="row clearfix mb-4">
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">4. Social Activities</label>
                                            <input type="number" name="no_social" class="form-control" value="{{ $setting->no_social ?? 0 }}">
                                            <small class="text-muted"><i class="zmdi zmdi-info"></i> Manual entry (not auto-calculated)</small><br>
                                            <small class="text-muted">Displayed as "Social Activities" / "ማህበራዊ እንቅስቃሴዎች"</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">5. Total Departments</label>
                                            <input type="number" name="no_departments" class="form-control" value="{{ $setting->no_departments ?? 0 }}">
                                            <small class="text-success"><i class="zmdi zmdi-check-circle"></i> <strong>Real count from database: {{ $realCounts['departments'] ?? 0 }}</strong></small><br>
                                            <small class="text-muted">Displayed as "Total Departments" / "ጠቅላላ ክፍሎች"</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold">6. Total Drivers</label>
                                            <input type="number" name="no_driver" class="form-control" value="{{ $setting->no_driver ?? 0 }}">
                                            <small class="text-success"><i class="zmdi zmdi-check-circle"></i> <strong>Real count from database: {{ $realCounts['drivers'] ?? 0 }}</strong></small><br>
                                            <small class="text-muted">Displayed as "Total Drivers" / "ጠቅላላ አሽከርካሪዎች"</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Amharic Content -->
                            <div class="tab-pane fade" id="content_am" role="tabpanel">
                                <h6 class="section-title">የአማርኛ ድህረ ገጽ ይዘት (Amharic)</h6>
                                <div class="row clearfix mb-4">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="font-weight-bold"><span class="badge badge-info mr-2">አማርኛ</span> About Us</label>
                                            <textarea name="about_note_am" class="form-control" rows="4">{{ old('about_note_am', $setting->about_note_am) }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="font-weight-bold"><span class="badge badge-info mr-2">አማርኛ</span> Footer Note</label>
                                            <textarea name="footer_note_am" class="form-control" rows="2">{{ old('footer_note_am', $setting->footer_note_am) }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="font-weight-bold"><span class="badge badge-info mr-2">አማርኛ</span> Meta Description</label>
                                            <textarea name="sitedescription_am" class="form-control" rows="2" placeholder="">{{ old('sitedescription_am', $setting->sitedescription_am) }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                           
                            <!-- Strategic -->
                            <div class="tab-pane fade" id="strategic" role="tabpanel">
                                <h6 class="section-title">Strategic Statements (English)</h6>
                                <div class="row clearfix mb-4">
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-primary">Vision</label>
                                            <textarea name="vision" class="form-control" rows="3">{{ old('vision', $setting->vision) }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-primary">Mission</label>
                                            <textarea name="mission" class="form-control" rows="3">{{ old('mission', $setting->mission) }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-primary">Objectives</label>
                                            <textarea name="objectives" class="form-control" rows="3">{{ old('objectives', $setting->objectives) }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-primary">Core Values</label>
                                            <textarea name="values" class="form-control" rows="3">{{ old('values', $setting->values) }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-primary">Focus Areas</label>
                                            <textarea name="focuses" class="form-control" rows="3">{{ old('focuses', $setting->focuses) }}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <h6 class="section-title">Strategic Statements (Amharic)</h6>
                                <div class="row clearfix mb-4">
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-warning"><span class="badge badge-info mr-2">አማርኛ</span> Vision</label>
                                            <textarea name="vision_am" class="form-control" rows="3">{{ old('vision_am', $setting->vision_am) }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-warning"><span class="badge badge-info mr-2">አማርኛ</span> Mission</label>
                                            <textarea name="mission_am" class="form-control" rows="3">{{ old('mission_am', $setting->mission_am) }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-warning"><span class="badge badge-info mr-2">አማርኛ</span> Objectives</label>
                                            <textarea name="objectives_am" class="form-control" rows="3">{{ old('objectives_am', $setting->objectives_am) }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-warning"><span class="badge badge-info mr-2">አማርኛ</span> Core Values</label>
                                            <textarea name="values_am" class="form-control" rows="3">{{ old('values_am', $setting->values_am) }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-warning"><span class="badge badge-info mr-2">አማርኛ</span> Focus Areas</label>
                                            <textarea name="focuses_am" class="form-control" rows="3">{{ old('focuses_am', $setting->focuses_am) }}</textarea>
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

    // File upload preview
    function previewFile(input) {
        const file = input.files[0];
        const fieldName = input.name;
        
        console.log('File selected:', file);
        console.log('Field:', fieldName);
        console.log('File size:', file ? file.size : 'none');
        console.log('File type:', file ? file.type : 'none');
        
        if (file) {
            // Check file size (2MB = 2097152 bytes)
            if (file.size > 2097152) {
                alert('⚠️ File is too large! Maximum size is 2MB.\nYour file: ' + (file.size / 1024 / 1024).toFixed(2) + 'MB');
                input.value = '';
                return;
            }
            
            // Check file type
            const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/svg+xml'];
            if (!validTypes.includes(file.type)) {
                alert('⚠️ Invalid file type!\nAllowed: JPG, PNG, GIF, SVG\nYour file: ' + file.type);
                input.value = '';
                return;
            }
            
            // Show preview
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewId = 'preview_' + fieldName;
                const preview = document.getElementById(previewId);
                if (preview) {
                    if (preview.tagName === 'IMG') {
                        preview.src = e.target.result;
                    } else {
                        preview.innerHTML = '<img src="' + e.target.result + '" class="preview-img" style="max-height:80px">';
                    }
                }
            };
            reader.readAsDataURL(file);
            
            // Show success feedback
            console.log('✅ File ready for upload:', file.name);
        }
    }
</script>
@endsection

