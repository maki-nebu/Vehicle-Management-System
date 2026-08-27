@extends(Auth::guard('vehicle_manager')->check() ? 'layouts.vehicle_manager' : 'layouts.admin')

@php
    $routePrefix = Auth::guard('vehicle_manager')->check() ? 'vehicle_manager' : 'admin';
@endphp

@section('title', 'Communication Hub')

@section('breadcrumb')
    <a href="{{ route($routePrefix . '.setting.index') }}" class="bc-home">{{ __('message.settings') ?? 'Settings' }}</a>
    <i class="fas fa-chevron-right bc-sep"></i>
    <span class="bc-active">Contact Hub</span>
@endsection

@section('css')
<style>
    .settings-card {
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    }
    .section-title {
        font-size: 13px;
        font-weight: 800;
        color: #6366f1;
        margin-bottom: 25px;
        padding-left: 12px;
        border-left: 4px solid #6366f1;
        text-transform: uppercase;
        letter-spacing: 1px;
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
    .input-group-text {
        border-radius: 10px 0 0 10px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #64748b;
        min-width: 45px;
        justify-content: center;
    }
    .input-group .form-control {
        border-radius: 0 10px 10px 0;
    }
    /* Premium Spacing Extension */
    section.content {
        padding: 30px 40px !important;
        background: #f9fafb !important;
    }

    .block-header {
        margin-bottom: 35px;
        padding-left: 0;
    }

    .card {
        border-radius: 20px;
        border: none !important;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05) !important;
    }
</style>
@endsection

@section('content')    <div class="container-fluid">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>Contact Settings</h2>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route($routePrefix . '.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.dashboard') ?? 'Dashboard' }}</a></li>
                        <li class="breadcrumb-item"><a href="{{ route($routePrefix . '.setting.index') }}">{{ __('message.settings') ?? 'Settings' }}</a></li>
                        <li class="breadcrumb-item active" style="color: #6366f1; font-weight: 600;">Contact</li>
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
                <div class="card">
                    <div class="header">
                        <h2>
                            <strong>Communication</strong> Channels
                            <small>Manage official contact information and digital presence</small>
                        </h2>
                    </div>
                    <div class="body">
                        @include('layouts.msg')
                        <form action="{{ route($routePrefix . '.set.contactsettings') }}" method="POST">
                            @csrf
                            
                            <!-- Official Contacts -->
                            <h6 class="section-title">Official Direct Channels</h6>
                            <div class="row clearfix mb-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Primary Phone</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="zmdi zmdi-phone"></i></span>
                                            </div>
                                            <input type="text" class="form-control" name="phone" value="{{ old('phone', $setting->phone) }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Official Email (Contact/Support)</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="zmdi zmdi-email"></i></span>
                                            </div>
                                            <input type="email" class="form-control" name="emailInfo" value="{{ old('emailInfo', $setting->emailInfo) }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Location Section -->
                            <h6 class="section-title">Geographical Presence</h6>
                            <div class="row clearfix mb-5">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Google Maps Embed Code</label>
                                        <textarea class="form-control" name="google_map" rows="4" placeholder='Paste iframe code here...'>{{ old('google_map', $setting->google_map) }}</textarea>
                                        <small class="form-text text-muted mt-2">
                                            <i class="zmdi zmdi-info mr-1"></i> Optional: Paste Google Maps iframe here to show your location on the contact page.
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <!-- Social Hub -->
                            <h6 class="section-title">Digital Presence (Optional)</h6>
                            <div class="row clearfix mb-2">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="small font-weight-bold">Facebook URL</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-indigo text-white shadow-sm" style="background:#1877F2; border:none;"><i class="zmdi zmdi-facebook"></i></span>
                                            </div>
                                            <input type="text" class="form-control" name="facebook" value="{{ old('facebook', $setting->facebook) }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="small font-weight-bold">Instagram URL</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text text-white shadow-sm" style="background:linear-gradient(45deg, #f09433 0%,#e6683c 25%,#dc2743 50%,#cc2366 75%,#bc1888 100%); border:none;"><i class="zmdi zmdi-instagram"></i></span>
                                            </div>
                                            <input type="text" class="form-control" name="instagram" value="{{ old('instagram', $setting->instagram) }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="small font-weight-bold">Twitter (X) URL</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-dark text-white shadow-sm" style="border:none;"><i class="zmdi zmdi-twitter"></i></span>
                                            </div>
                                            <input type="text" class="form-control" name="twitter" value="{{ old('twitter', $setting->twitter) }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row clearfix mb-5">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="small font-weight-bold">YouTube Channel</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text text-white shadow-sm" style="background:#FF0000; border:none;"><i class="zmdi zmdi-youtube-play"></i></span>
                                            </div>
                                            <input type="text" class="form-control" name="youtube" value="{{ old('youtube', $setting->youtube) }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="small font-weight-bold">Telegram Link</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text text-white shadow-sm" style="background:#0088cc; border:none;"><i class="zmdi zmdi-mail-send"></i></span>
                                            </div>
                                            <input type="text" class="form-control" name="telegram" value="{{ old('telegram', $setting->telegram) }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="small font-weight-bold">WhatsApp Number/Link</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text text-white shadow-sm" style="background:#25D366; border:none;"><i class="zmdi zmdi-whatsapp"></i></span>
                                            </div>
                                            <input type="text" class="form-control" name="whatsapp" value="{{ old('whatsapp', $setting->whatsapp) }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-4 pt-4 border-top">
                                <button type="submit" class="btn btn-premium shadow-sm">
                                    <i class="zmdi zmdi-check-circle"></i> Save Communication Channels
                                </button>
                                <a href="{{ route($routePrefix . '.setting.index') }}" class="btn btn-default btn-round btn-simple btn-lg ml-2">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
