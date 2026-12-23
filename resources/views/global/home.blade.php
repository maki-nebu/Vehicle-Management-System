@extends('layouts.app')

@section('title', ($setting_sups->siteTitle ?? ' Admins') . ' | Home')

@section('css')
    <!-- Libraries Stylesheet -->
    <link href="{{ asset('lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('lib/tempusdominus/css/tempusdominus-bootstrap-5.min.css') }}" rel="stylesheet">
@endsection

@section('content')
    <!-- Carousel Start -->
    <!-- Tiya-Style Hero with Background Slider -->
    <style>
        :root {
            --brand-green: #275449;
            --brand-gold: #fcc05d;
            --nav-bg: #323648;
        }
        
        /* Wave Shape Divider */
        .custom-shape-divider-bottom-1689 {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            overflow: hidden;
            line-height: 0;
            transform: rotate(180deg);
            z-index: 4;
        }

        .custom-shape-divider-bottom-1689 svg {
            position: relative;
            display: block;
            width: calc(100% + 1.3px);
            height: 150px;
            transform: rotateY(180deg);
        }

        .custom-shape-divider-bottom-1689 .shape-fill {
            fill: #FFFFFF;
        }
        
        @keyframes fadeZoom {
            0% { opacity: 0; transform: scale(1); }
            10% { opacity: 1; }
            45% { opacity: 1; }
            55% { opacity: 0; transform: scale(1.1); }
            100% { opacity: 0; }
        }
        
        .hero-section {
            position: relative;
            background-color: var(--nav-bg);
            /* Ensure it pushes down content so nav doesn't overlap if fixed */
            margin-top: -60px; /* Pull up behind transparent nav if needed */
        }
    </style>

    <section class="hero-section text-center d-flex align-items-center justify-content-center" style="position: relative; height: 95vh; overflow: hidden;">
        
        <!-- Moving Background Images Overlay -->
        <div class="hero-bg-slider" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 1;">
            <!-- Image 1 -->
            <div class="hero-bg-slide" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; 
                background: url('{{ $setting_sups->carousel_bg_1 ? asset('uploads/Setting/'.$setting_sups->carousel_bg_1) : asset('img/carousel-bg-1.jpg') }}') center/cover no-repeat; 
                animation: fadeZoom 15s infinite 0s;"></div>
            <!-- Image 2 -->
            <div class="hero-bg-slide" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; 
                background: url('{{ $setting_sups->carousel_bg_2 ? asset('uploads/Setting/'.$setting_sups->carousel_bg_2) : asset('img/carousel-bg-2.jpg') }}') center/cover no-repeat; 
                opacity: 0; animation: fadeZoom 15s infinite 7.5s;"></div>
        </div>
        
        <!-- Dark Overlay for Readability -->
        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(30, 34, 50, 0.4); z-index: 2;"></div>

        <!-- Centered Content -->
        <div class="container position-relative" style="z-index: 3;">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <h1 class="text-white fw-bold mb-4 wow fadeInUp" data-wow-delay="0.1s" style="font-size: 62px; line-height: 1.2; font-family: 'Satisfy', cursive !important; font-weight: 400; text-shadow: 0 10px 30px rgba(0,0,0,0.5);">
                        @if(app()->getLocale() == 'am' && !empty($setting_sups->welcome_title_am))
                            {{ $setting_sups->welcome_title_am }}
                        @else
                            {{ $setting_sups->welcome_title ?? 'Welcome to Vehicle Management System' }}
                        @endif
                    </h1>
                    <p class="text-white-50 fs-4 mb-5 wow fadeInUp" data-wow-delay="0.3s" style="max-width: 800px; margin: 0 auto;">
                        {{ (app()->getLocale() == 'am' && !empty($setting_sups->welcome_desc_am)) ? $setting_sups->welcome_desc_am : ($setting_sups->welcome_desc ?? (app()->getLocale() == 'am' && !empty($setting_sups->sitedescription_am)) ? $setting_sups->sitedescription_am : ($setting_sups->sitedescription ?? 'Experience modern fleet management solutions tailored for efficiency, control, and excellence.')) }}
                    </p>
                    <div class="wow fadeInUp" data-wow-delay="0.5s">
                        <a href="{{ route('request.form') }}" class="btn rounded-pill px-5 py-3 fw-bold shadow-lg" style="background: var(--brand-gold); color: #000; border: none; font-size: 16px; text-transform: uppercase; letter-spacing: 2px; transition: transform 0.3s;">
                            {{ __('message.learn_more') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- The Wave Shape Divider -->
        <div class="custom-shape-divider-bottom-1689" style="z-index: 4;">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="shape-fill"></path>
            </svg>
        </div>
    </section>
    <style>
        /* Premium Hero Button */
        .btn-premium-white {
            background: #ffffff;
            color: #000000 !important;
            font-weight: 700;
            padding: 18px 45px;
            border-radius: 50px;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 10px 25px rgba(255,255,255,0.25);
            border: none;
            transition: all 0.3s ease;
        }
           /* Cinematic Dark Hub */
        .ai-hub-container {
            background: #000000; /* Solid Black */
            border-radius: 40px;
            padding: 80px 60px;
            margin: 60px 0;
            border: 1px solid rgba(255, 255, 255, 0.05);
            position: relative;
            overflow: hidden;
            box-shadow: 0 40px 100px rgba(0,0,0,0.4);
        }
        .ai-hub-container::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at center, rgba(var(--primary-rgb), 0.05) 0%, transparent 60%);
            pointer-events: none;
        }
        .feature-box-compact {
            padding: 25px;
            background: #000000; /* Solid Black */
            backdrop-filter: blur(10px);
            border-radius: 24px;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: flex-start;
            height: 100%;
        }
        /* TESTIMONIAL SECTION - WHITE BACKGROUND */
        .testimonial-grid-final {
            padding: 120px 0;
            background: #ffffff;
            color: #000;
        }
        .header-testi-final {
            text-align: center;
            margin-bottom: 80px;
        }
        .header-testi-final .sub-gold {
            color: var(--primary);
            font-size: 16px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 4px;
            margin-bottom: 20px;
            display: block;
        }
        .header-testi-final .main-white {
            font-size: 48px;
            font-weight: 900;
            color: #000;
            line-height: 1.1;
        }
        
        .testi-card-v5 {
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s ease;
            height: 100%;
            border: 1px solid rgba(0, 0, 0, 0.1);
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
        .testi-card-v5:hover {
            transform: translateY(-15px);
            border-color: var(--primary);
            box-shadow: 0 30px 60px rgba(212, 175, 55, 0.3);
        }
        .v5-img-box {
            width: 100%;
            height: 320px;
            overflow: hidden;
        }
        .v5-img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s ease;
        }
        .testi-card-v5:hover .v5-img-box img {
            transform: scale(1.1);
        }
        .v5-content {
            padding: 35px 25px;
            background: #fff;
            text-align: center;
        }
        .v5-author {
            font-size: 20px;
            font-weight: 900;
            color: #000;
            margin-bottom: 12px;
            display: block;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .v5-quote {
            font-size: 14px;
            color: #666;
            line-height: 1.7;
            margin: 0;
        }
        .feature-box-compact:hover {
            background: rgba(255, 255, 255, 0.07);
            transform: scale(1.05) translateY(-5px);
            border-color: var(--primary);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }
        .hub-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%; /* Circle */
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            flex-shrink: 0;
            font-size: 20px;
            background: #000 !important; /* Black background */
            color: #d4af37 !important; /* Gold icon */
            border: 1px solid rgba(212, 175, 55, 0.3);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        .floating-dashboard {
            animation: floatDashboard 6s ease-in-out infinite;
            filter: drop-shadow(0 0 30px rgba(var(--primary-rgb), 0.3));
            border: 8px solid rgba(255,255,255,0.05);
        }
        @keyframes floatDashboard {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(1deg); }
        }
        .stat-badge-glass {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(15px);
            padding: 15px 30px;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .neon-text-primary {
            color: var(--primary);
            text-shadow: 0 0 10px rgba(var(--primary-rgb), 0.5);
        }
        .text-glass-white {
            color: rgba(255,255,255,0.9);
        }
        .text-glass-muted {
            color: rgba(255,255,255,0.5);
        }
        /* Futuristic Feature Grid */
        .feature-box {
            padding: 30px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: 0.4s;
            height: 100%;
            border-top: 5px solid transparent;
        }

        /* REFINED HOW TO USE SYSTEM - WHITE BG, GOLD SMALL CARDS */
        .how-to-section {
            padding: 100px 0;
            background: #ffffff;
            text-align: center;
            position: relative;
        }
        
        .how-to-header {
            margin-bottom: 80px;
        }
        .how-to-header h2 {
            font-size: 36px;
            font-weight: 800;
            color: #111;
            text-transform: uppercase;
            position: relative;
            display: inline-block;
            padding: 0 60px;
        }
        .how-to-header h2::before, .how-to-header h2::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 50px;
            height: 2px;
            background: #d4af37;
        }
        .how-to-header h2::before { left: 0; }
        .how-to-header h2::after { right: 0; }
        
        .how-to-header p {
            color: #666;
            font-size: 18px;
            margin-top: 15px;
        }
        
        .steps-container {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            position: relative;
            max-width: 1200px;
            margin: 0 auto;
        }
        .step-item {
            flex: 1;
            padding: 0 10px;
            position: relative;
        }
        .step-icon-box {
            width: 90px;
            height: 90px;
            background: #d4af37; /* GOLD BOX from image */
            margin: 0 auto 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
            color: #000; /* BLACK ICON from image */
            border-radius: 12px;
            transition: all 0.4s ease;
            box-shadow: 0 10px 20px rgba(212, 175, 55, 0.2);
        }
        .step-item:hover .step-icon-box {
            transform: translateY(-8px) scale(1.05);
            background: #000;
            color: #d4af37;
        }
        .step-title {
            font-size: 19px;
            font-weight: 800;
            color: #111;
            margin-bottom: 12px;
        }
        .step-desc {
            font-size: 13px;
            color: #666;
            line-height: 1.6;
        }
        
        .step-arrow {
            position: absolute;
            top: 45px;
            right: -20%;
            width: 40%;
            height: 2px;
            border-top: 2px dashed #000; /* Dark dashed arrow */
            z-index: 1;
        }
        .step-arrow::after {
            content: '\f0da';
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            position: absolute;
            right: -5px;
            top: -11px;
            font-size: 18px;
            color: #000;
        }
        
        @media (max-width: 991px) {
            .steps-container { flex-direction: column; align-items: center; }
            .step-item { margin-bottom: 50px; width: 100%; }
            .step-arrow { display: none; }
        }

        /* STATS CLOCK ORBIT - WHITE THEME & BLACK CARDS */
        .stats-creative-grid {
            padding: 150px 0;
            background: #ffffff; /* pure white background */
            overflow: hidden;
            position: relative;
        }
        .stats-visual-container {
            position: relative;
            height: 700px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .stats-circle-main {
            width: 420px;
            height: 420px;
            border-radius: 50%;
            border: 12px solid #000000; /* Circle is black */
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.25);
            position: relative;
            z-index: 10;
            background: #000;
        }
        .stats-circle-main img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.9;
        }
        
        /* The Rotating Path */
        .orbit-system {
            position: absolute;
            width: 740px; 
            height: 740px;
            top: 50%;
            left: 50%;
            margin-top: -370px;
            margin-left: -370px;
            animation: clockRotate 45s linear infinite;
            z-index: 5;
        }
        
        @keyframes clockRotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .counter-card-overlap {
            position: absolute;
            background: #000000; /* black circular cards */
            border: 3px solid #d4af37; /* thick gold border */
            border-radius: 50%; 
            padding: 20px;
            width: 180px;
            height: 180px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
            /* This animation keeps the card text upright while the parent rotates */
            animation: keepUpright 45s linear infinite;
        }
        
        @keyframes keepUpright {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(-360deg); }
        }

        .counter-card-overlap h2 {
            font-size: 42px;
            font-weight: 900;
            color: #d4af37;
            margin-bottom: 8px;
        }
        .counter-card-overlap span {
            font-size: 13px;
            font-weight: 800;
            color: #ffffff; /* white text on black card */
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }
        
        /* 6 Clock Positions on the orbit ring */
        .pos-1 { top: 0; left: 50%; margin-left: -90px; }
        .pos-2 { top: 25%; right: 0; margin-top: -60px; }
        .pos-3 { bottom: 25%; right: 0; margin-bottom: -60px; }
        .pos-4 { bottom: 0; left: 50%; margin-left: -90px; }
        .pos-5 { bottom: 25%; left: 0; margin-bottom: -60px; }
        .pos-6 { top: 25%; left: 0; margin-top: -60px; }

        /* V2 ORBIT REMOVED */

        @media (max-width: 991px) {
            .orbit-system { position: relative; width: 100%; height: auto; top: 0; left: 0; margin: 0; animation: none; display: flex; flex-wrap: wrap; justify-content: center; }
            .stats-visual-container { height: auto; flex-direction: column; padding: 40px 0; }
            .stats-circle-main { width: 300px; height: 300px; margin-bottom: 30px; }
            .counter-card-overlap { position: relative !important; top: 0 !important; left: 0 !important; margin: 10px !important; animation: none; }
        }
    </style>



    <!-- About Section -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
                    <div class="position-relative h-100">
                        <img class="img-fluid position-absolute w-100 h-100" src="{{ $setting->about_image ? asset('uploads/Setting/'.$setting->about_image) : asset('img/about.jpg') }}" style="object-fit: cover;" alt="">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                    <h1 class="mb-4 display-5 fw-bold">{{ __('message.vehicle_management_system') }}</h1>
                    
                    @php
                        $locale = app()->getLocale();
                        $about_note_main = ($locale == 'am' && $setting->about_note_am) ? $setting->about_note_am : ($setting->about_note ?? __('message.vms_help_fleet_needs'));
                    @endphp
                    
                    <div class="about-explanation mb-5">
                        <p class="text-muted fs-5 mb-4" style="line-height: 1.8;">{{ __('message.system_explanation_lead') }}</p>
                        
                        <div class="detailed-system-highlights">
                            <div class="row g-4">
                                <div class="col-sm-6">
                                    <div class="d-flex align-items-start highlight-item">
                                        <div class="icon-sm rounded-circle me-3 flex-shrink-0" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; background: #000; color: #d4af37;">
                                            <i class="fa fa-map-marker-alt"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-1 fw-bold">
                                                @if($locale == 'am' && !empty($setting->feature_1_title_am))
                                                    {{ $setting->feature_1_title_am }}
                                                @else
                                                    {{ $setting->feature_1_title ?? 'Real-time Vehicle Tracking System' }}
                                                @endif
                                            </h6>
                                            <p class="small text-muted mb-0">
                                                @if($locale == 'am' && !empty($setting->feature_1_desc_am))
                                                    {{ $setting->feature_1_desc_am }}
                                                @else
                                                    {{ $setting->feature_1_desc ?? 'Monitor fleet location with precision.' }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="d-flex align-items-start highlight-item">
                                        <div class="icon-sm rounded-circle me-3 flex-shrink-0" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; background: #000; color: #d4af37;">
                                            <i class="fa fa-gas-pump"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-1 fw-bold">
                                                @if($locale == 'am' && !empty($setting->feature_2_title_am))
                                                    {{ $setting->feature_2_title_am }}
                                                @else
                                                    {{ $setting->feature_2_title ?? 'Fuel Usage Efficiency' }}
                                                @endif
                                            </h6>
                                            <p class="small text-muted mb-0">
                                                @if($locale == 'am' && !empty($setting->feature_2_desc_am))
                                                    {{ $setting->feature_2_desc_am }}
                                                @else
                                                    {{ $setting->feature_2_desc ?? 'Automated consumption analytics.' }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="d-flex align-items-start highlight-item">
                                        <div class="icon-sm rounded-circle me-3 flex-shrink-0" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; background: #000; color: #d4af37;">
                                            <i class="fa fa-user-shield"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-1 fw-bold">
                                                @if($locale == 'am' && !empty($setting->feature_3_title_am))
                                                    {{ $setting->feature_3_title_am }}
                                                @else
                                                    {{ $setting->feature_3_title ?? 'Role Management' }}
                                                @endif
                                            </h6>
                                            <p class="small text-muted mb-0">
                                                @if($locale == 'am' && !empty($setting->feature_3_desc_am))
                                                    {{ $setting->feature_3_desc_am }}
                                                @else
                                                    {{ $setting->feature_3_desc ?? 'Secure access for all departments.' }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="d-flex align-items-start highlight-item">
                                        <div class="icon-sm rounded-circle me-3 flex-shrink-0" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; background: #000; color: #d4af37;">
                                            <i class="fa fa-chart-line"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-1 fw-bold">
                                                @if($locale == 'am' && !empty($setting->feature_4_title_am))
                                                    {{ $setting->feature_4_title_am }}
                                                @else
                                                    {{ $setting->feature_4_title ?? 'Smart Reporting' }}
                                                @endif
                                            </h6>
                                            <p class="small text-muted mb-0">
                                                @if($locale == 'am' && !empty($setting->feature_4_desc_am))
                                                    {{ $setting->feature_4_desc_am }}
                                                @else
                                                    {{ $setting->feature_4_desc ?? 'Comprehensive data-driven insights.' }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Vision, Mission, Objectives Section - Full Width inside Container -->
            <div class="row g-4 mt-5">
                @php
                    $vision_note = ($locale == 'am' && $setting->vision_am) ? $setting->vision_am : ($setting->vision ?? __('message.to_be_the_best'));
                    $mission_note = ($locale == 'am' && $setting->mission_am) ? $setting->mission_am : ($setting->mission ?? __('message.to_serve_clients'));
                    $objectives_note = ($locale == 'am' && $setting->objectives_am) ? $setting->objectives_am : ($setting->objectives ?? __('message.efficiency_reliability'));
                @endphp

                <div class="col-md-4 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="feat-card h-100 p-4 text-center border-0 shadow-sm float-slow" style="background: #111; border-top: 4px solid var(--primary) !important; border-radius: 20px;">
                        <div class="hub-icon bg-primary text-white mx-auto mb-3" style="width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: #000 !important; color: #d4af37 !important; border: 1px solid rgba(212,175,55,0.3);">
                            <i class="fa fa-eye"></i>
                        </div>
                        <h6 class="fw-bold text-white mb-2">{{ __('message.vision') }}</h6>
                        <p class="small text-muted mb-0">{{ $vision_note }}</p>
                    </div>
                </div>

                <div class="col-md-4 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="feat-card h-100 p-4 text-center border-0 shadow-sm float-slow" style="background: #111; border-top: 4px solid var(--primary) !important; border-radius: 20px; animation-delay: 0.5s;">
                        <div class="hub-icon bg-primary text-white mx-auto mb-3" style="width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: #000 !important; color: #d4af37 !important; border: 1px solid rgba(212,175,55,0.3);">
                            <i class="fa fa-bullseye"></i>
                        </div>
                        <h6 class="fw-bold text-white mb-2">{{ __('message.mission') }}</h6>
                        <p class="small text-muted mb-0">{{ $mission_note }}</p>
                    </div>
                </div>

                <div class="col-md-4 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="feat-card h-100 p-4 text-center border-0 shadow-sm float-slow" style="background: #111; border-top: 4px solid var(--primary) !important; border-radius: 20px; animation-delay: 1s;">
                        <div class="hub-icon bg-primary text-white mx-auto mb-3" style="width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: #000 !important; color: #d4af37 !important; border: 1px solid rgba(212,175,55,0.3);">
                            <i class="fa fa-tasks"></i>
                        </div>
                        <h6 class="fw-bold text-white mb-2">{{ __('message.objectives') }}</h6>
                        <p class="small text-muted mb-0">{{ $objectives_note }}</p>
                    </div>
                </div>
            </div> <!-- Close row -->

            <div class="row mt-5">
                <div class="col-12 text-center wow fadeInUp" data-wow-delay="1s">
                    <a href="{{ route('about') }}" class="btn btn-primary py-3 px-5 rounded-pill shadow-lg">
                        {{ __('message.learn_more') }} <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>



    <!-- Creative Stats Section Start -->
    <div class="stats-creative-grid">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="stats-visual-container">
                        <!-- Main Central Circle -->
                        <div class="stats-circle-main wow zoomIn">
                            <img src="{{ asset('img/live-fleet-dashboard.png') }}" alt="System Control Center">
                        </div>

                        <!-- Rotating Orbit System -->
                        <div class="orbit-system">
                            <!-- Card 1: Total Vehicles -->
                            <div class="counter-card-overlap pos-1">
                                <h2 class="counter-value" data-target="{{ $setting->no_vehicles ?? 450 }}" style="color: #d4af37; font-size: 28px; font-weight: 900; margin-bottom: 2px;">0</h2>
                                <h3 style="color: #d4af37; font-size: 10px; font-weight: 800; text-transform: uppercase; margin-bottom: 3px;">
                                    {{ App::getLocale() == 'am' ? 'ጠቅላላ ተሽከርካሪዎች' : 'Total Vehicles' }}
                                </h3>
                                <p style="color: #ccc; font-size: 9px; margin: 0; line-height: 1.1;">
                                    {{ App::getLocale() == 'am' ? 'የተሽከርካሪዎችን እንቅስቃሴ በትክክል መከታተያ' : 'Fleet size in operation.' }}
                                </p>
                            </div>

                            <!-- Card 2: Years Experience -->
                            <div class="counter-card-overlap pos-2">
                                <h2 class="counter-value" data-target="{{ $setting->no_experience ?? 15 }}" style="color: #d4af37; font-size: 28px; font-weight: 900; margin-bottom: 2px;">0</h2>
                                <h3 style="color: #d4af37; font-size: 10px; font-weight: 800; text-transform: uppercase; margin-bottom: 3px;">
                                    {{ App::getLocale() == 'am' ? 'የስራ ዓመታት' : 'Years Experience' }}
                                </h3>
                                <p style="color: #ccc; font-size: 9px; margin: 0; line-height: 1.1;">
                                    {{ App::getLocale() == 'am' ? 'የስራ ልምድ' : 'Proven excellence in management.' }}
                                </p>
                            </div>

                            <!-- Card 3: Total Bureau Users -->
                            <div class="counter-card-overlap pos-3">
                                <h2 class="counter-value" data-target="{{ $setting->no_clients ?? 50 }}" style="color: #d4af37; font-size: 28px; font-weight: 900; margin-bottom: 2px;">0</h2>
                                <h3 style="color: #d4af37; font-size: 10px; font-weight: 800; text-transform: uppercase; margin-bottom: 3px;">
                                    {{ App::getLocale() == 'am' ? 'ጠቅላላ ቢሮ ተጠቃሚዎች' : 'Total Bureau Users' }}
                                </h3>
                                <p style="color: #ccc; font-size: 9px; margin: 0; line-height: 1.1;">
                                    {{ App::getLocale() == 'am' ? 'የተመዘገቡ ቢሮዎች' : 'Registered bureaus.' }}
                                </p>
                            </div>

                            <!-- Card 4: Social Activities -->
                            <div class="counter-card-overlap pos-4">
                                <h2 class="counter-value" data-target="{{ $setting->no_social ?? 100 }}" style="color: #d4af37; font-size: 28px; font-weight: 900; margin-bottom: 2px;">0</h2>
                                <h3 style="color: #d4af37; font-size: 10px; font-weight: 800; text-transform: uppercase; margin-bottom: 3px;">
                                    {{ App::getLocale() == 'am' ? 'ማህበራዊ እንቅስቃሴዎች' : 'Social Activities' }}
                                </h3>
                                <p style="color: #ccc; font-size: 9px; margin: 0; line-height: 1.1;">
                                    {{ App::getLocale() == 'am' ? 'የማህበረሰብ ተሳትፎ' : 'Community engagement events.' }}
                                </p>
                            </div>

                            <!-- Card 5: Total Departments -->
                            <div class="counter-card-overlap pos-5">
                                <h2 class="counter-value" data-target="{{ $setting->no_departments ?? 17 }}" style="color: #d4af37; font-size: 28px; font-weight: 900; margin-bottom: 2px;">0</h2>
                                <h3 style="color: #d4af37; font-size: 10px; font-weight: 800; text-transform: uppercase; margin-bottom: 3px;">
                                    {{ App::getLocale() == 'am' ? 'ጠቅላላ ክፍሎች' : 'Total Departments' }}
                                </h3>
                                <p style="color: #ccc; font-size: 9px; margin: 0; line-height: 1.1;">
                                    {{ App::getLocale() == 'am' ? 'የድርጅት ክፍሎች' : 'Organizational units.' }}
                                </p>
                            </div>

                            <!-- Card 6: Total Drivers -->
                            <div class="counter-card-overlap pos-6">
                                <h2 class="counter-value" data-target="{{ $setting->no_driver ?? 12 }}" style="color: #d4af37; font-size: 28px; font-weight: 900; margin-bottom: 2px;">0</h2>
                                <h3 style="color: #d4af37; font-size: 10px; font-weight: 800; text-transform: uppercase; margin-bottom: 3px;">
                                    {{ App::getLocale() == 'am' ? 'ጠቅላላ አሽከርካሪዎች' : 'Total Drivers' }}
                                </h3>
                                <p style="color: #ccc; font-size: 9px; margin: 0; line-height: 1.1;">
                                    {{ App::getLocale() == 'am' ? 'ባለሙያ አሽከርካሪዎች' : 'Professional operators.' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Creative Stats Section End -->

    <!-- How to Use Section Start -->
    <div class="how-to-section">
        <div class="container">
            <div class="how-to-header wow fadeInUp">
                @php $currentLocale = App::getLocale(); @endphp
                <h2>{{ $currentLocale == 'am' ? 'ሲስተሙን እንዴት መጠቀም ይቻላል?' : 'HOW TO USE THE SYSTEM?' }}</h2>
                <p>{{ $currentLocale == 'am' ? 'የእኛን ለተጠቃሚ ምቹ መድረክ ይጠቀሙ' : 'Utilize our user-friendly platform' }}</p>
            </div>
            
            <div class="steps-container">
                <!-- Step 1 -->
                <div class="step-item wow fadeInUp float-slow" data-wow-delay="0.1s">
                    <div class="step-icon-box" style="background: #000 !important; color: #d4af37 !important; border: 1px solid rgba(212,175,55,0.3); border-radius: 50%;">
                        <i class="fas fa-file-signature"></i>
                    </div>
                    <h4 class="step-title">{{ $currentLocale == 'am' ? 'ጥያቄ መላክ' : 'Bureau Send Request' }}</h4>
                    <p class="step-desc">
                        {{ $currentLocale == 'am' ? 'ቢሮዎች ጥያቄ ይልካሉ።' : 'Bureau sends request.' }}
                    </p>
                    <div class="step-arrow"></div>
                </div>
                
                <!-- Step 2 -->
                <div class="step-item wow fadeInUp float-slow" data-wow-delay="0.3s" style="animation-delay: 0.5s;">
                    <div class="step-icon-box" style="background: #000 !important; color: #d4af37 !important; border: 1px solid rgba(212,175,55,0.3); border-radius: 50%;">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <h4 class="step-title">{{ $currentLocale == 'am' ? 'ፈቃድ መስጠት' : 'Approval' }}</h4>
                    <p class="step-desc">
                        {{ $currentLocale == 'am' ? 'ጥያቄው በመመርመር ፈቃድ ይሰጣል ወይም ይከለከላል።' : 'The request is reviewed and approved or rejected.' }}
                    </p>
                    <div class="step-arrow"></div>
                </div>
                
                <!-- Step 3 -->
                <div class="step-item wow fadeInUp float-slow" data-wow-delay="0.5s" style="animation-delay: 1s;">
                    <div class="step-icon-box" style="background: #000 !important; color: #d4af37 !important; border: 1px solid rgba(212,175,55,0.3); border-radius: 50%;">
                        <i class="fas fa-car-side"></i>
                    </div>
                    <h4 class="step-title">{{ $currentLocale == 'am' ? 'ስርዓቱን መጠቀም' : 'Use The System' }}</h4>
                    <p class="step-desc">
                        {{ $currentLocale == 'am' ? 'ስርዓቱ ተሽከርካሪ እና አሽከርካሪ ይመድባል።' : 'System assigns vehicle and driver.' }}
                    </p>
                    <div class="step-arrow"></div>
                </div>
                
                <!-- Step 4 -->
                <div class="step-item wow fadeInUp float-slow" data-wow-delay="0.7s" style="animation-delay: 1.5s;">
                    <div class="step-icon-box" style="background: #000 !important; color: #d4af37 !important; border: 1px solid rgba(212,175,55,0.3); border-radius: 50%;">
                        <i class="fas fa-route"></i>
                    </div>
                    <h4 class="step-title">{{ $currentLocale == 'am' ? 'አሽከርካሪ መከታተል' : 'Tracking The Driver' }}</h4>
                    <p class="step-desc">
                        {{ $currentLocale == 'am' ? 'የአሽከርካሪውን አካባቢ እና ጉዞ በቀጥታ መከታተል።' : 'Track driver location and trip in real-time.' }}
                    </p>
                    <div class="step-arrow"></div>
                </div>
                
                <!-- Step 5 -->
                <div class="step-item wow fadeInUp float-slow" data-wow-delay="0.9s" style="animation-delay: 2s;">
                    <div class="step-icon-box" style="background: #000 !important; color: #d4af37 !important; border: 1px solid rgba(212,175,55,0.3); border-radius: 50%;">
                        <i class="fas fa-gas-pump"></i>
                    </div>
                    <h4 class="step-title">{{ $currentLocale == 'am' ? 'ነዳጅ መቆጣጠር' : 'Control Fuel' }}</h4>
                    <p class="step-desc">
                        {{ $currentLocale == 'am' ? 'የነዳጅ አጠቃቀም እና ትእዛዝ መቆጣጠር።' : 'Control fuel consumption and orders.' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- AI Cinematic Hub (Card Layout) -->
    <div class="container-xxl">
        <div class="container ai-hub-container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.1s">
                    <div class="mb-5">
                        <h6 class="text-primary fw-bold text-uppercase mb-2" style="letter-spacing: 4px;">{{ __('message.excellence_in_motion') }}</h6>
                        <p class="text-glass-white fs-6 opacity-75 mb-4">{{ __('message.centralized_platform_desc') }}</p>
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="feat-card p-3 text-start">
                                <div class="hub-icon mb-3" style="width: 40px; height: 40px; font-size: 16px;">
                                    <i class="fas fa-map-marked-alt"></i>
                                </div>
                                <h6 class="text-white mb-2" style="font-size: 15px;">{{ __('message.live_tracking') }}</h6>
                                <p class="small text-muted mb-0">{{ __('message.live_tracking_desc') }}</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="feat-card p-3 text-start">
                                <div class="hub-icon mb-3" style="width: 40px; height: 40px; font-size: 16px;">
                                    <i class="fas fa-gas-pump"></i>
                                </div>
                                <h6 class="text-white mb-2" style="font-size: 15px;">{{ __('message.fuel_control') }}</h6>
                                <p class="small text-muted mb-0">{{ __('message.fuel_control_desc') }}</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="feat-card p-3 text-start">
                                <div class="hub-icon mb-3" style="width: 40px; height: 40px; font-size: 16px;">
                                    <i class="fas fa-clipboard-check"></i>
                                </div>
                                <h6 class="text-white mb-2" style="font-size: 15px;">{{ __('message.request_hub') }}</h6>
                                <p class="small text-muted mb-0">{{ __('message.request_hub_desc') }}</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="feat-card p-3 text-start">
                                <div class="hub-icon mb-3" style="width: 40px; height: 40px; font-size: 16px;">
                                    <i class="fas fa-user-shield"></i>
                                </div>
                                <h6 class="text-white mb-2" style="font-size: 15px;">{{ __('message.system_security') }}</h6>
                                <p class="small text-muted mb-0">{{ __('message.system_security_desc') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 d-flex align-items-center flex-wrap">
                        <a href="{{ route('about') }}" class="btn btn-primary py-3 px-5 rounded-pill shadow-lg me-4 mb-3">{{ __('message.launch_interface') }}</a>
                    </div>
                </div>
                
                <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.3s">
                    <div class="position-relative">
                        <div class="position-absolute top-50 start-50 translate-middle" style="width: 120%; height: 120%; background: radial-gradient(circle, rgba(var(--primary-rgb), 0.1) 0%, transparent 60%); z-index: -1;"></div>
                        <img src="{{ asset('img/ai-dashboard.png') }}" class="img-fluid rounded-4 floating-dashboard shadow-2-strong" alt="Hub Interface">
                    </div>
                </div>
            </div>
        </div>
    </div>






    <!-- Why Choose Us Section - Dual Image Split -->
    <div class="why-choose-section">
        <div class="container-fluid px-0">
            <div class="row g-0">
                <!-- Left Image Panel -->
                <div class="col-lg-6 position-relative wow fadeInLeft" data-wow-delay="0.1s">
                    <div class="image-panel" style="background-image: url('{{ asset('img/why-choose-us-light.jpg') }}'); height: 700px; background-size: cover; background-position: center;">
                        <div class="overlay-gradient"></div>
                    </div>
                </div>
                
                <!-- Right Image Panel -->
                <div class="col-lg-6 position-relative wow fadeInRight" data-wow-delay="0.1s">
                    <div class="image-panel" style="background-image: url('{{ asset('img/why-choose-us-dark.jpg') }}'); height: 700px; background-size: cover; background-position: center;">
                        <div class="overlay-gradient-dark"></div>
                    </div>
                </div>
            </div>
            
            <!-- Centered Content Overlay -->
            <div class="content-overlay">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-10">
                            <div class="why-choose-card wow zoomIn" data-wow-delay="0.3s">
                                <div class="text-center mb-5">
                                    <span class="badge bg-primary text-white rounded-pill px-4 py-2 shadow-lg mb-3" style="font-weight: 800; letter-spacing: 2px; font-size: 12px;">{{ __('message.why_choose_us') }}</span>
                                    <h2 class="display-4 fw-bold mb-3" style="background: linear-gradient(135deg, #d4af37 0%, #f4e5a1 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">{{ __('message.smart_fleet_management') }}</h2>
                                    <p class="lead text-white mb-5" style="max-width: 700px; margin: 0 auto;">{{ __('message.smart_fleet_desc') }}</p>
                                </div>
                                
                                <div class="row g-4">
                                    <div class="col-md-6 col-lg-3">
                                        <div class="feature-pill float-slow">
                                            <div class="feature-pill-icon">
                                                <i class="fas fa-shield-alt"></i>
                                            </div>
                                            <h6 class="mb-1">{{ __('message.smart_and_secure') }}</h6>
                                            <p class="small mb-0">{{ __('message.smart_secure_desc') }}</p>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6 col-lg-3">
                                        <div class="feature-pill float-slow" style="animation-delay: 0.2s;">
                                            <div class="feature-pill-icon">
                                                <i class="fas fa-server"></i>
                                            </div>
                                            <h6 class="mb-1">{{ __('message.reliable_system') }}</h6>
                                            <p class="small mb-0">{{ __('message.reliable_system_desc') }}</p>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6 col-lg-3">
                                        <div class="feature-pill float-slow" style="animation-delay: 0.4s;">
                                            <div class="feature-pill-icon">
                                                <i class="fas fa-satellite-dish"></i>
                                            </div>
                                            <h6 class="mb-1">{{ __('message.real_time_monitoring') }}</h6>
                                            <p class="small mb-0">{{ __('message.real_time_monitoring_desc') }}</p>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6 col-lg-3">
                                        <div class="feature-pill float-slow" style="animation-delay: 0.6s;">
                                            <div class="feature-pill-icon">
                                                <i class="fas fa-chart-line"></i>
                                            </div>
                                            <h6 class="mb-1">{{ __('message.optimized_operations') }}</h6>
                                            <p class="small mb-0">{{ __('message.optimized_operations_desc') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .why-choose-section {
            position: relative;
            overflow: hidden;
        }
        
        .image-panel {
            position: relative;
        }
        
        .overlay-gradient {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to right, rgba(0,0,0,0.7), rgba(0,0,0,0.3));
        }
        
        .overlay-gradient-dark {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to left, rgba(0,0,0,0.7), rgba(0,0,0,0.3));
        }
        
        .content-overlay {
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            transform: translateY(-50%);
            z-index: 10;
        }
        
        .why-choose-card {
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            padding: 60px 50px;
            border: 2px solid rgba(212, 175, 55, 0.3);
            box-shadow: 0 30px 80px rgba(0,0,0,0.6);
        }
        
        .feature-pill {
            background: linear-gradient(135deg, rgba(212, 175, 55, 0.1) 0%, rgba(0,0,0,0.3) 100%);
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 20px;
            padding: 25px 20px;
            text-align: center;
            transition: all 0.4s ease;
            height: 100%;
        }
        
        .feature-pill:hover {
            background: linear-gradient(135deg, rgba(212, 175, 55, 0.2) 0%, rgba(0,0,0,0.5) 100%);
            border-color: #d4af37;
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(212, 175, 55, 0.3);
        }
        
        .feature-pill-icon {
            width: 60px;
            height: 60px;
            background: #d4af37;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 24px;
            color: #000;
            box-shadow: 0 10px 25px rgba(212, 175, 55, 0.4);
        }
        
        .feature-pill h6 {
            color: #fff;
            font-weight: 700;
            font-size: 15px;
        }
        
        .feature-pill p {
            color: rgba(255,255,255,0.7);
            font-size: 12px;
            line-height: 1.5;
        }
        
        @media (max-width: 991px) {
            .image-panel {
                height: 400px !important;
            }
            .content-overlay {
                position: relative;
                transform: none;
                margin-top: -100px;
            }
            .why-choose-card {
                padding: 40px 30px;
            }
        }
    </style>


<div class="testimonial-grid-final">
    <div class="container">
        <!-- Header Style from About Page -->
        <div class="header-testi-final wow fadeInUp">
            <h6 class="sub-gold">{{ __('message.testimonial_label') }}</h6>
            <h1 class="main-white">{{ __('message.reliable_fleet_solutions') }}</h1>
        </div>
        
        <div class="row g-4">
            @php
                $testimonials = [
                    ['name' => 'Yohannes Alemu', 'quote' => __('message.michael_testimonial'), 'img' => 'team-1.jpg'],
                    ['name' => 'Bereket Tesfaye', 'quote' => __('message.sarah_testimonial'), 'img' => 'team-2.jpg'],
                    ['name' => 'Dr. Tewodros Mekonnen', 'quote' => __('message.peter_testimonial'), 'img' => 'team-3.jpg'],
                    ['name' => 'Selamawit Haile', 'quote' => __('message.emily_testimonial'), 'img' => 'team-4.jpg'],
                ];
            @endphp

            @foreach($testimonials as $test)
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="testi-card-v5">
                    <div class="v5-img-box">
                        <img src="{{ asset('img/' . $test['img']) }}" alt="">
                    </div>
                    <div class="v5-content">
                        <h5 class="v5-author">{{ $test['name'] }}</h5>
                        <p class="v5-quote">{{ $test['quote'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
<!-- Cinematic About-Style Testimonials End -->

@endsection


@section('script')
    <!-- Libraries JS -->
    <script src="{{ asset('lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('lib/tempusdominus/js/moment.min.js') }}"></script>
    <script src="{{ asset('lib/tempusdominus/js/tempusdominus-bootstrap-5.min.js') }}"></script>

    <script>
        new WOW().init();

        // Numerical Counter Logic
        const counters = document.querySelectorAll('.counter-value');
        const speed = 200;

        const startCounters = () => {
            counters.forEach(counter => {
                const updateCount = () => {
                    const target = +counter.getAttribute('data-target');
                    const count = +counter.innerText;
                    const inc = target / speed;

                    if (count < target) {
                        counter.innerText = Math.ceil(count + inc);
                        setTimeout(updateCount, 15);
                    } else {
                        counter.innerText = target;
                    }
                };
                updateCount();
            });
        };

        // Trigger on scroll
        let activated = false;
        window.addEventListener('scroll', () => {
            const statsSection = document.querySelector('.stats-creative-grid');
            if (statsSection) {
                const sectionPos = statsSection.getBoundingClientRect().top;
                const screenPos = window.innerHeight;
                if (sectionPos < screenPos && !activated) {
                    startCounters();
                    activated = true;
                }
            }
        });
    </script>
@endsection
