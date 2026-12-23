@extends(Auth::guard('vehicle_manager')->check() ? 'layouts.vehicle_manager' : 'layouts.admin')

@php
    $routePrefix = Auth::guard('vehicle_manager')->check() ? 'vehicle_manager' : 'admin';
@endphp

@section('title', 'Website Settings')

@section('breadcrumb')
    <span class="bc-active">Website Settings</span>
@endsection

@section('css')
<style>
    :root {
        --bg-dark: #0f172a;
        --card-dark: #1e293b;
        --text-main: #ffffff;
        --text-muted: #e2e8f0;
        --accent-gold: #facc15;
    }

    /* Modern Unified Cards */
    .modern-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 30px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid rgba(0, 0, 0, 0.05);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        height: 100%;
        position: relative;
        overflow: hidden;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .modern-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    }

    .icon-box {
        width: 70px;
        height: 70px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        margin-bottom: 20px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    /* Gradients */
    .bg-gradient-purple { background: linear-gradient(135deg, #a855f7 0%, #9333ea 100%); color: white; }
    .bg-gradient-blue { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; }
    .bg-gradient-green { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; }
    .bg-gradient-orange { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; }
    .bg-gradient-pink { background: linear-gradient(135deg, #ec4899 0%, #db2777 100%); color: white; }
    .bg-gradient-indigo { background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); color: white; }

    .modern-card h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 12px;
    }

    .modern-card p {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 25px;
        line-height: 1.6;
        flex-grow: 1; /* Pushes button to bottom */
    }

    .btn-action {
        padding: 12px 25px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        text-decoration: none;
        transition: all 0.3s;
        border: none;
        display: inline-flex;
        align-items: center;
    }
    
    .btn-soft-blue { background: #eff6ff; color: #2563eb; }
    .btn-soft-blue:hover { background: #2563eb; color: #fff; }

    .btn-soft-green { background: #ecfdf5; color: #059669; }
    .btn-soft-green:hover { background: #059669; color: #fff; }

    .btn-soft-orange { background: #fffbeb; color: #d97706; }
    .btn-soft-orange:hover { background: #d97706; color: #fff; }

    .btn-soft-pink { background: #fdf2f8; color: #db2777; }
    .btn-soft-pink:hover { background: #db2777; color: #fff; }

    .btn-soft-purple { background: #f5f3ff; color: #7c3aed; }
    .btn-soft-purple:hover { background: #7c3aed; color: #fff; }

    .section-header h2 {
        font-weight: 800;
        color: #1e293b;
        font-size: 28px;
    }
    .section-header p {
        color: #64748b;
        font-size: 15px;
    }

    /* Premium Spacing Extension */

    .block-header {
        margin-bottom: 45px;
        padding-left: 0;
    }
</style>
@endsection

@section('content')
    <div class="container-fluid" style="padding-top: 10px;">

        <div class="row clearfix">
            
            <!-- General Settings -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="modern-card">
                    <div class="icon-box bg-gradient-blue">
                        <i class="zmdi zmdi-settings"></i>
                    </div>
                    <h3>Global Identification</h3>
                    <p>Configure site title, logos, favicon, and primary business counters for the platform.</p>
                    <a href="{{ route($routePrefix . '.setting.general') }}" class="btn-action btn-soft-blue">
                        Manage General
                    </a>
                </div>
            </div>
            
            <!-- English Settings -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="modern-card">
                    <div class="icon-box bg-gradient-green">
                        <i class="zmdi zmdi-format-align-left"></i>
                    </div>
                    <h3>English Content</h3>
                    <p>Manage English localization for footer notes, about statements, and corporate values.</p>
                    <a href="{{ route($routePrefix . '.setting.english') }}" class="btn-action btn-soft-green">
                        Translate English
                    </a>
                </div>
            </div>
            
            <!-- Amharic Settings -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="modern-card">
                    <div class="icon-box bg-gradient-orange">
                        <i class="zmdi zmdi-translate"></i>
                    </div>
                    <h3>Amharic Content</h3>
                    <p>Configure Amharic language content blocks including vision, mission, and footer data.</p>
                    <a href="{{ route($routePrefix . '.setting.amharic') }}" class="btn-action btn-soft-orange">
                        Translate Amharic
                    </a>
                </div>
            </div>
            
            <!-- Contact Settings -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="modern-card">
                    <div class="icon-box bg-gradient-pink">
                        <i class="zmdi zmdi-share"></i>
                    </div>
                    <h3>Digital Presence</h3>
                    <p>Update phone numbers, official emails, social media links, and interactive location maps.</p>
                    <a href="{{ route($routePrefix . '.setting.contact') }}" class="btn-action btn-soft-pink">
                        Connectivity Hub
                    </a>
                </div>
            </div>
            
            <!-- Home Visibility -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="modern-card">
                    <div class="icon-box bg-gradient-purple">
                        <i class="zmdi zmdi-view-web"></i>
                    </div>
                    <h3>Layout Visibility</h3>
                    <p>Toggle section visibility on the public landing page to control user experience.</p>
                    <a href="{{ route($routePrefix . '.setting.home') }}" class="btn-action btn-soft-purple">
                        Section Controller
                    </a>
                </div>
            </div>

        </div>
    </div>

@endsection