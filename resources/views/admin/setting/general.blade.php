@extends(Auth::guard('vehicle_manager')->check() ? 'layouts.vehicle_manager' : 'layouts.admin')

@php
    $routePrefix = Auth::guard('vehicle_manager')->check() ? 'vehicle_manager' : 'admin';
@endphp

@section('title', 'Global Identification')

@section('breadcrumb')
    <a href="{{ route($routePrefix . '.setting.index') }}" class="bc-home">{{ __('message.settings') ?? 'Settings' }}</a>
    <i class="fas fa-chevron-right bc-sep"></i>
    <span class="bc-active">Global Identification</span>
@endsection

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
        color: #334155;
        margin-bottom: 30px;
        padding-left: 15px;
        border-left: 5px solid var(--admin-accent);
        text-transform: uppercase;
        letter-spacing: 1px;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 10px;
        display: block;
        white-space: normal !important;
        overflow: visible !important;
    }
    .color-config-card {
        background: #fff;
        border-radius: 16px;
        padding: 25px;
        border: 1px solid #edf2f7;
        box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        height: 100%;
        transition: all 0.3s ease;
    }
    .color-config-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    }
    .color-input-group {
        display: flex;
        align-items: center;
        background: #fbfcfd;
        border: 1.5px solid #eef2f6;
        border-radius: 12px;
        padding: 8px 12px;
        transition: all 0.3s ease;
    }
    .color-input-group:focus-within {
        border-color: #9da975;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(157, 169, 117, 0.1);
    }
    .color-picker-wrapper {
        width: 45px;
        height: 32px;
        border-radius: 6px;
        overflow: hidden;
        border: 1px solid #cbd5e1;
        margin-right: 15px;
        flex-shrink: 0;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .color-picker-wrapper input[type="color"] {
        width: 200%;
        height: 200%;
        margin: -50%;
        cursor: pointer;
        padding: 0;
        border: none;
    }
    .color-hex-input {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
        height: auto !important;
        font-family: 'Monaco', 'Consolas', monospace;
        font-weight: 700;
        color: #1e293b;
        letter-spacing: 1px;
        font-size: 16px;
    }
    .form-control {
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        padding: 12px 15px;
        height: auto;
        transition: all 0.3s;
    }
    .form-control:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    }
    .asset-preview-wrapper {
        background: #f8fafc;
        padding: 20px;
        border-radius: 12px;
        border: 1px dashed #cbd5e1;
        text-align: center;
        margin-top: 10px;
        transition: all 0.3s;
    }
    .asset-preview-wrapper:hover {
        background: #fff;
        border-color: #6366f1;
    }
    .preview-img {
        max-height: 80px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .counter-tile {
        background: #fff;
        padding: 15px 10px;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        text-align: center;
        height: 100%;
    }
    .counter-tile label {
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        color: #64748b;
        margin-bottom: 10px;
        display: block;
        line-height: 1.2;
        min-height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .header-icon {
        float: left;
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #6366f1, #4338ca);
        color: #fff;
        text-align: center;
        line-height: 45px;
        border-radius: 14px;
        margin-right: 15px;
        font-size: 22px;
        box-shadow: 0 8px 15px rgba(99, 102, 241, 0.2);
    }
    
    .block-header {
        margin-bottom: 35px;
        padding-left: 0;
    }

    .card.settings-card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    }
</style>
@endsection

@section('content')
<div class="container-fluid" style="padding-top: 10px;">
    @include('layouts.msg')

    <div class="row clearfix">
        <div class="col-lg-12">
            <div class="card settings-card">
                <div class="header">
                    <h2>
                        <div class="header-icon"><i class="zmdi zmdi-settings"></i></div>
                        <div>
                            <strong>System</strong> Configuration
                            <small>Manage core identification, branding, and platform metadata</small>
                        </div>
                    </h2>
                </div>
                <div class="body p-4">
                        <form action="{{ route($routePrefix . '.set.settings') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- Data Summary Context (Available Data Before Editing) -->
                            <div class="row clearfix mb-4">
                                <div class="col-md-6">
                                    <div class="form-group mb-0">
                                        <label class="text-muted small uppercase font-weight-bold">Current Managing Entity</label>
                                        <div class="d-flex align-items-center">
                                            <div class="header-icon bg-light text-primary shadow-none mb-0" style="width: 35px; height: 35px; line-height: 35px; font-size: 16px;">
                                                <i class="zmdi zmdi-city"></i>
                                            </div>
                                            <h4 class="mb-0 ml-2 font-weight-bold text-dark">{{ auth()->user()->company_name }}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <h6 class="section-title">Platform Statistics (Homepage Counters)</h6>
                            <div class="row clearfix mb-5">
                                <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
                                    <div class="premium-counter-card">
                                        <div class="pcc-icon icon-blue"><i class="zmdi zmdi-city-alt"></i></div>
                                        <div class="pcc-content">
                                            <span class="pcc-label">Departments</span>
                                            <input type="number" name="no_departments" class="pcc-input" value="{{ old('no_departments', $setting->no_departments ?? 0) }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
                                    <div class="premium-counter-card">
                                        <div class="pcc-icon icon-green"><i class="zmdi zmdi-accounts-alt"></i></div>
                                        <div class="pcc-content">
                                            <span class="pcc-label">Employees</span>
                                            <input type="number" name="no_employees" class="pcc-input" value="{{ old('no_employees', $setting->no_employees ?? 0) }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
                                    <div class="premium-counter-card">
                                        <div class="pcc-icon icon-orange"><i class="zmdi zmdi-steering-wheel"></i></div>
                                        <div class="pcc-content">
                                            <span class="pcc-label">Drivers</span>
                                            <input type="number" name="no_driver" class="pcc-input" value="{{ old('no_driver', $setting->no_driver ?? 0) }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
                                    <div class="premium-counter-card">
                                        <div class="pcc-icon icon-teal"><i class="zmdi zmdi-car"></i></div>
                                        <div class="pcc-content">
                                            <span class="pcc-label">Vehicles</span>
                                            <input type="number" name="no_vehicles" class="pcc-input" value="{{ old('no_vehicles', $setting->no_vehicles ?? 0) }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
                                    <div class="premium-counter-card">
                                        <div class="pcc-icon icon-purple"><i class="zmdi zmdi-account-box-phone"></i></div>
                                        <div class="pcc-content">
                                            <span class="pcc-label">Dept. Heads</span>
                                            <input type="number" name="no_departmenheads" class="pcc-input" value="{{ old('no_departmenheads', $setting->no_departmenheads ?? 0) }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr class="mb-5" style="border-top: 2px dashed #e2e8f0;">
                            
                            <!-- Identification Section -->
                            <h6 class="section-title">Global Identification</h6>
                            <div class="row clearfix mb-5">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold text-dark"><i class="zmdi zmdi-label mr-2 text-primary"></i>Platform Display Name</label>
                                        <input type="text" class="form-control form-control-lg" name="siteTitle" value="{{ old('siteTitle', $setting->siteTitle) }}" placeholder="e.g. Smart City Vehicle Management">
                                        <small class="text-muted">This will appear in the browser tab and system headers.</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold text-dark"><i class="zmdi zmdi-comment-text-alt mr-2 text-primary"></i>Platform Tagline (Moto)</label>
                                        <input type="text" class="form-control form-control-lg" name="SiteMoto" value="{{ old('SiteMoto', $setting->SiteMoto) }}" placeholder="e.g. Efficiency at its best">
                                        <small class="text-muted">Main headline shown on the public landing page.</small>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Branding Section -->
                            <h6 class="section-title">Corporate Branding Assets</h6>
                            <div class="row clearfix mb-5">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="small font-weight-bold">Logo Transparent</label>
                                        <input type="file" class="form-control-file mb-2" name="logo_transparent" accept="image/*">
                                        <div class="asset-preview-wrapper">
                                            @if($setting->logo_transparent)
                                                <img src="{{ asset('uploads/Setting/'.$setting->logo_transparent) }}" class="preview-img" />
                                            @else
                                                <div class="py-3 text-muted small"><i class="zmdi zmdi-image-o mr-1"></i> No image</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="small font-weight-bold">Logo Big (White)</label>
                                        <input type="file" class="form-control-file mb-2" name="logo_white" accept="image/*">
                                        <div class="asset-preview-wrapper">
                                            @if($setting->logo_white)
                                                <img src="{{ asset('uploads/Setting/'.$setting->logo_white) }}" class="preview-img" />
                                            @else
                                                <div class="py-3 text-muted small"><i class="zmdi zmdi-image-o mr-1"></i> No image</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="small font-weight-bold">Footer Logo</label>
                                        <input type="file" class="form-control-file mb-2" name="logo_footer" accept="image/*">
                                        <div class="asset-preview-wrapper">
                                            @if($setting->logo_footer)
                                                <img src="{{ asset('uploads/Setting/'.$setting->logo_footer) }}" class="preview-img" />
                                            @else
                                                <div class="py-3 text-muted small"><i class="zmdi zmdi-image-o mr-1"></i> No image</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                     <div class="form-group">
                                         <label class="small font-weight-bold">Browser Favicon</label>
                                         <input type="file" class="form-control-file mb-2" name="favicon" accept="image/*">
                                         <div class="asset-preview-wrapper">
                                             @if($setting->favicon)
                                                 <img src="{{ asset('uploads/Setting/'.$setting->favicon) }}" class="preview-img" />
                                             @else
                                                 <div class="py-3 text-muted small"><i class="zmdi zmdi-image-o mr-1"></i> No image</div>
                                             @endif
                                         </div>
                                     </div>
                                 </div>
                                <div class="col-md-3 mt-3">
                                     <div class="form-group">
                                         <label class="small font-weight-bold text-primary">Official Bureau Stamp</label>
                                         <input type="file" class="form-control-file mb-2" name="official_stamp" accept="image/*">
                                         <div class="asset-preview-wrapper">
                                             @if($setting->official_stamp)
                                                 <img src="{{ asset('uploads/Setting/'.$setting->official_stamp) }}" class="preview-img" />
                                             @else
                                                 <div class="py-3 text-muted small"><i class="zmdi zmdi-image-o mr-1"></i> No official stamp</div>
                                             @endif
                                         </div>
                                     </div>
                                 </div>
                             </div>

                             <!-- Theme Appearance Section -->
                             <h6 class="section-title">Public Landing Page Branding & Colors</h6>
                             <p class="text-muted mb-5 small">Manage the colors that appear on your public website and portal landing page.</p>

                             <div class="row clearfix mb-4">
                                 <div class="col-md-3 mb-4">
                                     <div class="color-config-card">
                                         <h6 class="font-weight-bold mb-4 text-dark">Primary Brand Background</h6>
                                         <div class="color-input-group mb-3">
                                             <div class="color-picker-wrapper">
                                                 <input type="color" id="primary_color_picker" value="{{ old('primary_color', $setting->primary_color ?? '#275449') }}">
                                             </div>
                                             <input type="text" name="primary_color" id="primary_color_text" class="form-control color-hex-input text-uppercase" value="{{ old('primary_color', $setting->primary_color ?? '#275449') }}">
                                         </div>
                                         <small class="text-muted d-block">Used for the search section and statistics background.</small>
                                     </div>
                                 </div>
                                 <div class="col-md-3 mb-4">
                                     <div class="color-config-card">
                                         <h6 class="font-weight-bold mb-4 text-dark">Highlight & Accent Color</h6>
                                         <div class="color-input-group mb-3">
                                             <div class="color-picker-wrapper">
                                                 <input type="color" id="secondary_color_picker" value="{{ old('secondary_color', $setting->secondary_color ?? '#f1c40f') }}">
                                             </div>
                                             <input type="text" name="secondary_color" id="secondary_color_text" class="form-control color-hex-input text-uppercase" value="{{ old('secondary_color', $setting->secondary_color ?? '#f1c40f') }}">
                                         </div>
                                         <small class="text-muted d-block">Used for Buttons, Taglines, and your Company Name.</small>
                                     </div>
                                 </div>
                                 <div class="col-md-3 mb-4">
                                     <div class="color-config-card">
                                         <h6 class="font-weight-bold mb-4 text-dark">Top Navigation (Navbar)</h6>
                                         <div class="color-input-group mb-3">
                                             <div class="color-picker-wrapper">
                                                 <input type="color" id="header_color_picker" value="{{ old('header_color', $setting->header_color ?? '#275449') }}">
                                             </div>
                                             <input type="text" name="header_color" id="header_color_text" class="form-control color-hex-input text-uppercase" value="{{ old('header_color', $setting->header_color ?? '#275449') }}">
                                         </div>
                                         <small class="text-muted d-block">The background color for the top menu bar.</small>
                                     </div>
                                 </div>
                                 <div class="col-md-3 mb-4">
                                     <div class="color-config-card">
                                         <h6 class="font-weight-bold mb-4 text-dark">Site Footer Color</h6>
                                         <div class="color-input-group mb-3">
                                             <div class="color-picker-wrapper">
                                                 <input type="color" id="footer_color_picker" value="{{ old('footer_color', $setting->footer_color ?? '#275449') }}">
                                             </div>
                                             <input type="text" name="footer_color" id="footer_color_text" class="form-control color-hex-input text-uppercase" value="{{ old('footer_color', $setting->footer_color ?? '#275449') }}">
                                         </div>
                                         <small class="text-muted d-block">The background color for the bottom of the page.</small>
                                     </div>
                                 </div>
                             </div>

                             <div class="row clearfix mb-5">
                                 <div class="col-md-3">
                                     <div class="color-config-card">
                                         <h6 class="font-weight-bold mb-4 text-dark">Main Text Color</h6>
                                         <div class="color-input-group mb-3">
                                             <div class="color-picker-wrapper">
                                                 <input type="color" id="font_color_picker" value="{{ old('font_color', $setting->font_color ?? '#ffffff') }}">
                                             </div>
                                             <input type="text" name="font_color" id="font_color_text" class="form-control color-hex-input text-uppercase" value="{{ old('font_color', $setting->font_color ?? '#ffffff') }}">
                                         </div>
                                         <small class="text-muted d-block">Preferred color for primary headings and body text.</small>
                                     </div>
                                 </div>
                             </div>
                            <!-- Interface Content Assets Section -->
                            <h6 class="section-title">Interface Content Assets (Landing Page)</h6>
                            <div class="row clearfix mb-5">
                                <!-- Carousel Slide 1 -->
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="small font-weight-bold">Slider 1 Background</label>
                                        <input type="file" class="form-control-file mb-2" name="carousel_bg_1" accept="image/*">
                                        <div class="asset-preview-wrapper">
                                            @if(!empty($setting->carousel_bg_1))
                                                <img src="{{ asset('uploads/Setting/'.$setting->carousel_bg_1) }}" class="preview-img" />
                                            @else
                                                <div class="py-3 text-muted small"><i class="zmdi zmdi-image-o mr-1"></i> No image</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="small font-weight-bold">Slider 1 Floating Car</label>
                                        <input type="file" class="form-control-file mb-2" name="carousel_img_1" accept="image/*">
                                        <div class="asset-preview-wrapper">
                                            @if(!empty($setting->carousel_img_1))
                                                <img src="{{ asset('uploads/Setting/'.$setting->carousel_img_1) }}" class="preview-img" />
                                            @else
                                                <div class="py-3 text-muted small"><i class="zmdi zmdi-image-o mr-1"></i> No image</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <!-- Carousel Slide 2 -->
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="small font-weight-bold">Slider 2 Background</label>
                                        <input type="file" class="form-control-file mb-2" name="carousel_bg_2" accept="image/*">
                                        <div class="asset-preview-wrapper">
                                            @if(!empty($setting->carousel_bg_2))
                                                <img src="{{ asset('uploads/Setting/'.$setting->carousel_bg_2) }}" class="preview-img" />
                                            @else
                                                <div class="py-3 text-muted small"><i class="zmdi zmdi-image-o mr-1"></i> No image</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="small font-weight-bold">Slider 2 Floating Car</label>
                                        <input type="file" class="form-control-file mb-2" name="carousel_img_2" accept="image/*">
                                        <div class="asset-preview-wrapper">
                                            @if(!empty($setting->carousel_img_2))
                                                <img src="{{ asset('uploads/Setting/'.$setting->carousel_img_2) }}" class="preview-img" />
                                            @else
                                                <div class="py-3 text-muted small"><i class="zmdi zmdi-image-o mr-1"></i> No image</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row clearfix mb-5">
                                <!-- About Hero Image -->
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="small font-weight-bold">About Section Hero</label>
                                        <input type="file" class="form-control-file mb-2" name="about_image" accept="image/*">
                                        <div class="asset-preview-wrapper">
                                            @if(!empty($setting->about_image))
                                                <img src="{{ asset('uploads/Setting/'.$setting->about_image) }}" class="preview-img" />
                                            @else
                                                <div class="py-3 text-muted small"><i class="zmdi zmdi-image-o mr-1"></i> No image</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <!-- Fact Background Image -->
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="small font-weight-bold">Facts Section Background</label>
                                        <input type="file" class="form-control-file mb-2" name="fact_bg_image" accept="image/*">
                                        <div class="asset-preview-wrapper">
                                            @if(!empty($setting->fact_bg_image))
                                                <img src="{{ asset('uploads/Setting/'.$setting->fact_bg_image) }}" class="preview-img" />
                                            @else
                                                <div class="py-3 text-muted small"><i class="zmdi zmdi-image-o mr-1"></i> No image</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- SEO Section -->
                            <h6 class="section-title">SEO & Metadata</h6>
                            <div class="row clearfix mb-4">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Keywords <small class="text-muted">(Separated by commas)</small></label>
                                        <input type="text" class="form-control" name="keywords" value="{{ old('keywords', $setting->keywords) }}" placeholder="vehicle, management, smart city">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Meta Description</label>
                                        <textarea name="sitedescription" class="form-control" rows="3">{{ old('sitedescription', $setting->sitedescription) }}</textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-4 pt-3 border-top">
                                <button type="submit" class="btn btn-premium">
                                    <i class="zmdi zmdi-check-circle"></i> Save System Configuration
                                </button>
                                <a href="{{ route($routePrefix . '.setting.index') }}" class="btn btn-default btn-round btn-simple btn-lg ml-2">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('javascript')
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
    });
</script>
@endsection
