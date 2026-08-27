@extends(Auth::guard('vehicle_manager')->check() ? 'layouts.vehicle_manager' : 'layouts.admin')

@php
    $routePrefix = Auth::guard('vehicle_manager')->check() ? 'vehicle_manager' : 'admin';
@endphp

@section('title', 'English Content Localization')

@section('breadcrumb')
    <a href="{{ route($routePrefix . '.setting.index') }}" class="bc-home">{{ __('message.settings') ?? 'Settings' }}</a>
    <i class="fas fa-chevron-right bc-sep"></i>
    <span class="bc-active">English Translation</span>
@endsection

@section('css')
<style>
    .settings-card {
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        margin-bottom: 30px;
    }
    .section-header {
        background: #f8fafc;
        padding: 15px 25px;
        border-bottom: 1px solid #e2e8f0;
        border-radius: 16px 16px 0 0;
    }
    .section-header h5 {
        margin: 0;
        font-size: 14px;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .form-group label {
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 10px;
        display: block;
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
    .cke_chrome {
        border: 1px solid #e2e8f0 !important;
        border-radius: 10px !important;
        overflow: hidden;
    }
    
    /* Premium Spacing */
    section.content {
        padding: 30px 40px !important;
        background: #f9fafb !important;
    }

    .block-header {
        margin-bottom: 35px;
        padding-left: 0;
    }

    .block-header h2 {
        font-size: 26px;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 8px;
    }

    .breadcrumb {
        padding: 0;
        background: transparent;
        margin: 0;
    }

    .card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        background: #fff;
    }

    .card .header {
        padding: 30px 30px 0;
        border: none;
    }

    .card .body {
        padding: 30px !important;
    }

    .form-group label {
        font-size: 14px;
        font-weight: 700;
        color: #475569;
        margin-bottom: 12px;
    }
</style>
@endsection

@section('content')    <div class="container-fluid">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>English Settings</h2>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route($routePrefix . '.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.dashboard') ?? 'Dashboard' }}</a></li>
                        <li class="breadcrumb-item"><a href="{{ route($routePrefix . '.setting.index') }}">{{ __('message.settings') ?? 'Settings' }}</a></li>
                        <li class="breadcrumb-item active" style="color: #6366f1; font-weight: 600;">English</li>
                    </ul>
                </div>
                <div class="col-lg-5 col-md-6 col-sm-12 text-right">
                    <a href="{{ route($routePrefix . '.setting.index') }}" class="btn btn-default btn-round btn-simple">
                        <i class="zmdi zmdi-arrow-left"></i> Back to Main
                    </a>
                </div>
            </div>
        </div>

        <div class="row clearfix">
            <div class="col-lg-12">
                <form action="{{ route($routePrefix . '.seten.settings') }}" method="POST">
                    @csrf
                    
                    <div class="card">
                        <div class="header">
                            <h2>
                                <strong>Content</strong> Localization (English)
                                <small>Manage text blocks and strategic statements for the English site</small>
                            </h2>
                        </div>
                        <div class="body">
                            @include('layouts.msg')

                            <!-- Footer & Contact -->
                            <div class="row mb-5">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Footer Note <small class="text-muted">(Shows in site footer)</small></label>
                                        <textarea class="form-control ckeditor" name="footer_note">{{ $setting->footer_note }}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Contact Page Intro</label>
                                        <textarea class="form-control ckeditor" name="contact_note">{{ $setting->contact_note }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- About & Strategy -->
                            <div class="row mb-5">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>About Us Detailed Content</label>
                                        <textarea class="form-control ckeditor" name="about_note">{{ $setting->about_note }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-5">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Corporate Vision</label>
                                        <textarea class="form-control ckeditor" name="vision">{{ $setting->vision }}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Corporate Mission</label>
                                        <textarea class="form-control ckeditor" name="mission">{{ $setting->mission }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-5">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Strategic Objectives</label>
                                        <textarea class="form-control ckeditor" name="objectives">{{ $setting->objectives }}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Core Values</label>
                                        <textarea class="form-control ckeditor" name="values">{{ $setting->values }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Strategic Focus Areas</label>
                                        <textarea class="form-control ckeditor" name="focuses">{{ $setting->focuses }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 pt-4 border-top">
                                <button type="submit" class="btn btn-premium">
                                    <i class="zmdi zmdi-check-circle"></i> Save English Translation
                                </button>
                                <a href="{{ route($routePrefix . '.setting.index') }}" class="btn btn-default btn-round btn-simple btn-lg ml-2">Cancel</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('javascript')
<script src="//cdn.ckeditor.com/4.14.1/standard/ckeditor.js"></script>
<script>
    $(document).ready(function() {
        CKEDITOR.config.versionCheck = false;
        $('.ckeditor').each(function() {
            CKEDITOR.replace($(this).attr('name'));
        });
    });
</script>
@endsection
