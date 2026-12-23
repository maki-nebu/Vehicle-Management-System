@extends('layouts.interface')

@section('title', 'Home')

@section('content')
@php
    $params = ['company_name' => $company_name];
    $h_url = route('company.home', $params);
    $a_url = route('company.about', $params);
    $c_url = route('company.contact', $params);
    $l_url = route('company.login', $params);
@endphp
<style>
    /* Hero Carousel & Floating Car */
    .hero-carousel-wrapper {
        position: relative;
        height: 750px;
        background: #111;
        overflow: hidden;
    }

    /* Failsafe: Show first slide if JS fails or library is loading */
    .header-carousel:not(.owl-loaded) .hero-slide {
        display: none;
    }
    .header-carousel:not(.owl-loaded) .hero-slide:first-child {
        display: flex !important;
    }

    .hero-slide {
        position: relative;
        height: 750px;
        display: flex;
        align-items: center;
        background-size: cover;
        background-position: center;
        z-index: 5;
    }

    .hero-slide::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(to right, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.1) 60%, rgba(0,0,0,0) 100%);
        z-index: 1;
    }

    .hero-content {
        position: relative;
        z-index: 10;
        color: #ffffff !important;
        animation: fadeInLeft 1s ease-out;
        padding-right: 30px;
    }

    .hero-content h1 {
        font-size: 72px; /* Increased size */
        font-weight: 800;
        margin-bottom: 25px;
        line-height: 1.1;
        font-family: 'Barlow', sans-serif;
        text-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }

    .floating-img-container {
        position: relative;
        z-index: 5;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 0;
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        transition: transform 0.4s ease;
    }

    .floating-car {
        width: 135%; /* Heroic size */
        max-width: none;
        height: auto;
        filter: drop-shadow(0 30px 50px rgba(0,0,0,0.6)) brightness(1.1);
        animation: floatAnimation 7s ease-in-out infinite;
        pointer-events: none; /* Prevents overlap issues */
    }

    .floating-img-container:hover {
        transform: scale(1.08) translateX(15px);
    }

    @keyframes floatAnimation {
        0%, 100% { transform: translateY(0) rotate(0deg) scale(1); }
        50% { transform: translateY(-35px) rotate(1deg) scale(1.03); }
    }

    .owl-nav {
        position: absolute;
        top: 50%;
        width: 100%;
        display: flex;
        justify-content: space-between;
        padding: 0 30px;
        transform: translateY(-50%);
        z-index: 20;
    }

    .owl-prev, .owl-next {
        width: 60px;
        height: 60px;
        background: rgba(255,255,255,0.1) !important;
        color: #fff !important;
        border-radius: 50% !important;
        display: flex !important;
        align-items: center;
        justify-content: center;
        transition: 0.3s !important;
        font-size: 24px !important;
    }

    .owl-prev:hover, .owl-next:hover {
        background: #f1c40f !important;
        color: #000 !important;
    }

    .btn-hero {
        background: var(--brand-gold);
        color: #000;
        padding: 18px 45px;
        border-radius: 5px;
        text-decoration: none;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 15px;
        transition: 0.3s;
        text-transform: uppercase;
        font-size: 14px;
        margin-top: 10px;
    }

    .btn-hero:hover {
        background: #fff;
        transform: translateY(-5px);
    }

    /* Search Section */
    .search-section {
        margin-top: -100px;
        padding-bottom: 80px;
        position: relative;
        z-index: 10;
    }

    .search-box {
        background: var(--brand-green);
        padding: 45px;
        border-radius: 15px;
        border: 1px solid rgba(255,255,255,0.1);
        box-shadow: 0 25px 70px rgba(0,0,0,0.5);
    }

    .search-title {
        font-size: 32px;
        font-weight: 800;
        margin-bottom: 10px;
        color: #ffffff;
        font-family: 'Barlow', sans-serif;
    }

    .search-subtitle {
        color: rgba(255,255,255,0.6);
        margin-bottom: 35px;
        font-size: 15px;
    }

    .search-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-bottom: 0;
    }

    .search-select, .search-input {
        height: 60px;
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 4px;
        padding: 0 20px;
        font-size: 14px;
        background: rgba(255,255,255,0.05);
        color: #ffffff;
        width: 100%;
        cursor: pointer;
        transition: 0.3s;
    }

    .search-select:focus {
        background: rgba(255,255,255,0.1);
        border-color: #f1c40f;
        outline: none;
    }

    .search-select option {
        background: #111;
        color: #fff;
    }

    .btn-search {
        width: 100%;
        height: 60px;
        background: #f1c40f;
        color: #000;
        border: none;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
    }

    .btn-search:hover {
        background: #ffffff;
        transform: translateY(-3px);
    }

    /* Welcome Section */
    .welcome-section {
        padding: 100px 0;
        background: #ffffff;
    }

    .section-title {
        text-align: center;
        margin-bottom: 60px;
    }

    .section-title h2 {
        font-size: 42px;
        font-weight: 800;
        margin-bottom: 20px;
        font-family: 'Barlow', sans-serif;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .section-title h2 span {
        color: #f1c40f;
    }

    .section-description {
        color: #000000;
        max-width: 800px;
        margin: 0 auto 60px;
        text-align: center;
        line-height: 1.8;
        font-size: 18px;
    }

    /* Design Grid Layout */
    .design-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        margin-top: 60px;
        background: #fff;
    }

    .design-col {
        display: flex;
        flex-direction: column;
        border: 1px solid #eee; /* Subtle grid separation if needed, or remove for clean look */
    }

    .design-image {
        width: 100%;
        padding-bottom: 75%; /* 4:3 Aspect Ratio */
        background-size: cover;
        background-position: center;
    }

    .design-content {
        padding: 50px 30px;
        text-align: center;
        background: #fff;
        flex: 1; /* Ensure equal height text blocks */
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .design-content h3 {
        font-family: 'Barlow', sans-serif;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #000;
        font-size: 24px;
        margin-bottom: 20px;
    }

    .design-content p {
        font-size: 15px;
        color: #666;
        line-height: 1.6;
        margin-bottom: 30px;
        max-width: 90%;
    }

    .btn-learn-more {
        display: inline-block;
        padding: 12px 25px;
        border: 1px solid #000;
        color: #000;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        transition: all 0.3s ease;
    }

    .btn-learn-more:hover {
        background: #000;
        color: #fff;
    }
    
    @media (max-width: 991px) {
        /* On tablet/mobile, stack naturally but maybe keep image/text order consistent? 
           The current HTML structure handles this naturally (Col 2 puts text first).
           To ensure consistent Image->Text flow on mobile, we can use order property.
        */
         .design-col:nth-child(2) {
            flex-direction: column-reverse; /* Force image to top on mobile for Col 2 */
         }
    }

    /* New Stats Section Layout */
    .stats-section {
        padding: 0;
        background: #ffffff;
        overflow: hidden;
    }

    .stats-container {
        display: flex;
        flex-wrap: wrap;
        width: 100%;
    }

    .stats-left {
        flex: 1;
        min-width: 50%;
        padding: 100px 8%;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .stats-left h2 {
        font-size: 52px;
        font-weight: 800;
        color: #000;
        margin-bottom: 30px;
        line-height: 1.1;
        font-family: 'Barlow', sans-serif;
    }

    .stats-left p {
        font-size: 16px;
        color: #555;
        line-height: 1.8;
        margin-bottom: 40px;
        max-width: 500px;
    }

    .btn-learn-more {
        display: inline-block;
        padding: 12px 25px;
        background: var(--brand-green);
        color: #fff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        transition: all 0.3s ease;
        border: none;
    }

    .btn-learn-more:hover {
        background: #1a3c1f;
        color: var(--brand-gold);
    }
    
    @media (max-width: 991px) {
         .design-col:nth-child(2) {
            flex-direction: column-reverse;
         }
    }

    /* Stats Button */
    .btn-stats {
        display: inline-block;
        width: fit-content;
        padding: 15px 40px;
        background: var(--brand-green);
        color: #fff;
        border-radius: 50px;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 14px;
        text-decoration: none;
        transition: 0.3s;
        border: none;
    }

    .btn-stats:hover {
        background: #1a3c1f;
        color: var(--brand-gold);
    }

    /* Fleet View Details Button */
    .btn-follow {
        display: inline-block;
        padding: 10px 30px;
        background: var(--brand-green);
        color: #fff;
        border-radius: 50px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: 0.3s;
        border: none;
    }

    .btn-follow:hover {
        background: #1a3c1f;
        color: var(--brand-gold);
        transform: translateY(-2px);
    }
    
    .social-card:hover .car-overlay {
        opacity: 1 !important;
    }
</style>

<!-- Tiya-Style Hero with Background Slider -->
<section class="hero-section text-center d-flex align-items-center justify-content-center" style="position: relative; height: 85vh; overflow: hidden;">
    
    <!-- Moving Background Images Overlay -->
    <div class="hero-bg-slider" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 1;">
        <!-- Image 1 -->
        <div class="hero-bg-slide" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; 
            background: url('{{ $setting->carousel_bg_1 ? asset('uploads/Setting/'.$setting->carousel_bg_1) : asset('img/carousel-bg-1.jpg') }}') center/cover no-repeat; 
            animation: fadeZoom 15s infinite 0s;"></div>
        <!-- Image 2 -->
        <div class="hero-bg-slide" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; 
            background: url('{{ $setting->carousel_bg_2 ? asset('uploads/Setting/'.$setting->carousel_bg_2) : asset('img/carousel-bg-2.jpg') }}') center/cover no-repeat; 
            opacity: 0; animation: fadeZoom 15s infinite 7.5s;"></div>
    </div>
    
    <!-- Dark Overlay -->
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to bottom, color-mix(in srgb, var(--brand-green) 78%, transparent), rgba(0,0,0,0.6)); z-index: 2;"></div>

    <!-- Centered Content -->
    <div class="container position-relative" style="z-index: 3;">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <!-- Animated Title -->
                @php
                    $bureauName = trim((string) ($setting->siteTitle ?? '')) !== '' ? $setting->siteTitle : strtoupper((string) $company_name);
                @endphp
                <h1 class="text-white fw-bold mb-4" data-aos="fade-down" data-aos-delay="200" style="font-size: 80px; line-height: 1.1; font-family: 'Barlow', sans-serif; text-shadow: 0 10px 30px rgba(0,0,0,0.5); letter-spacing: -2px;">
                    {!! __('message.welcome_to_company', ['company' => '<span style="color: var(--brand-gold); position: relative; display: inline-block;">'.e($bureauName).'<svg width="100%" height="10" viewBox="0 0 100 10" preserveAspectRatio="none" style="position: absolute; bottom: 5px; left: 0; opacity: 0.6;"><path d="M0 5 Q 50 10 100 5" stroke="var(--brand-gold)" stroke-width="3" fill="none" /></svg></span>']) !!}
                </h1>
                
                <!-- Animated Description -->
                <p class="text-white-50 fs-4 mb-5" data-aos="fade-up" data-aos-delay="400" style="max-width: 800px; margin: 0 auto; font-weight: 300; letter-spacing: 0.5px;">
                    {{ $setting->sitedescription ?? 'Experience modern fleet management solutions tailored for efficiency, control, and excellence.' }}
                </p>
                
                <!-- Modern Button -->
                <div data-aos="fade-up" data-aos-delay="600">
                    <a href="{{ $l_url }}" class="btn-modern">
                        <span>Login</span>
                        <i class="fa fa-arrow-right ms-2"></i>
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

<!-- Animation & Button Styles -->
<style>
@keyframes fadeZoom {
    0% { opacity: 0; transform: scale(1); }
    10% { opacity: 1; }
    45% { opacity: 1; }
    55% { opacity: 0; transform: scale(1.1); }
    100% { opacity: 0; }
}

/* Modern Button Style */
.btn-modern {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 15px 50px;
    font-size: 16px;
    font-weight: 700;
    /* text-transform: uppercase; Removed for "Go Now" casing */
    color: #fff;
    background: transparent;
    border: 2px solid var(--brand-gold);
    border-radius: 50px;
    overflow: hidden;
    transition: all 0.4s ease;
    text-decoration: none;
    letter-spacing: 2px;
    z-index: 1;
}

.btn-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 0%;
    height: 100%;
    background: var(--brand-gold);
    transition: all 0.4s ease;
    z-index: -1;
}

.btn-modern:hover {
    color: #000;
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(252, 192, 93, 0.4);
}

.btn-modern:hover::before {
    width: 100%;
}
</style>

<!-- ======================== ABOUT US - DIAMOND IMAGE GRID ======================== -->
<style>
    /* ===== ABOUT US DIAMOND GRID SECTION ===== */
    .about-diamond-section {
        padding: 120px 0;
        background: #f8fbff;
        position: relative;
        overflow: hidden;
    }

    /* Subtle decorative circles behind diamond grid */
    .about-diamond-section::before {
        content: '';
        position: absolute;
        top: -80px;
        left: -80px;
        width: 350px;
        height: 350px;
        border-radius: 50%;
        background: rgba(39, 84, 73, 0.04);
        z-index: 0;
    }
    .about-diamond-section::after {
        content: '';
        position: absolute;
        bottom: -60px;
        left: 30%;
        width: 250px;
        height: 250px;
        border-radius: 50%;
        background: rgba(252, 192, 93, 0.06);
        z-index: 0;
    }

    /* DIAMOND GRID - 4 rotated image squares */
    .diamond-grid-container {
        position: relative;
        width: 100%;
        max-width: 520px;
        height: 580px;
        margin: 0 auto;
    }

    .diamond-img {
        position: absolute;
        overflow: hidden;
        transform: rotate(45deg);
        border-radius: 20px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.15);
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 2;
    }

    .diamond-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transform: rotate(-45deg) scale(1.42);
        transition: transform 0.6s ease;
    }

    .diamond-img:hover {
        box-shadow: 0 30px 70px rgba(39, 84, 73, 0.25);
        z-index: 5;
    }

    .diamond-img:hover img {
        transform: rotate(-45deg) scale(1.6);
    }

    /* Diamond 1 - Top Center (largest) */
    .diamond-1 {
        width: 220px;
        height: 220px;
        top: 0;
        left: 50%;
        margin-left: -110px;
        animation: floatDiamond1 6s ease-in-out infinite;
    }

    /* Diamond 2 - Left Center */
    .diamond-2 {
        width: 180px;
        height: 180px;
        top: 180px;
        left: 20px;
        animation: floatDiamond2 7s ease-in-out infinite 0.5s;
    }

    /* Diamond 3 - Right Center */
    .diamond-3 {
        width: 160px;
        height: 160px;
        top: 160px;
        right: 30px;
        animation: floatDiamond3 5.5s ease-in-out infinite 1s;
    }

    /* Diamond 4 - Bottom Center */
    .diamond-4 {
        width: 190px;
        height: 190px;
        bottom: 20px;
        left: 50%;
        margin-left: -95px;
        animation: floatDiamond4 6.5s ease-in-out infinite 1.5s;
    }

    /* Floating Animations for each diamond */
    @keyframes floatDiamond1 {
        0%, 100% { transform: rotate(45deg) translateY(0); }
        50% { transform: rotate(45deg) translateY(-12px); }
    }
    @keyframes floatDiamond2 {
        0%, 100% { transform: rotate(45deg) translate(0, 0); }
        50% { transform: rotate(45deg) translate(8px, -10px); }
    }
    @keyframes floatDiamond3 {
        0%, 100% { transform: rotate(45deg) translate(0, 0); }
        50% { transform: rotate(45deg) translate(-6px, -14px); }
    }
    @keyframes floatDiamond4 {
        0%, 100% { transform: rotate(45deg) translateY(0); }
        50% { transform: rotate(45deg) translateY(-10px); }
    }

    /* Decorative dot behind diamond grid */
    .diamond-deco-dot {
        position: absolute;
        border-radius: 50%;
        z-index: 1;
        opacity: 0.15;
    }
    .diamond-deco-dot.dot-1 {
        width: 12px; height: 12px;
        background: var(--brand-green);
        top: 100px; left: 0;
    }
    .diamond-deco-dot.dot-2 {
        width: 8px; height: 8px;
        background: var(--brand-gold);
        bottom: 80px; right: 0;
    }
    .diamond-deco-dot.dot-3 {
        width: 18px; height: 18px;
        background: var(--brand-green);
        top: 40%; right: 10px;
        animation: pulseDot 3s ease-in-out infinite;
    }

    @keyframes pulseDot {
        0%, 100% { transform: scale(1); opacity: 0.15; }
        50% { transform: scale(1.5); opacity: 0.3; }
    }

    /* ===== ABOUT US TEXT COLUMN ===== */
    .about-label {
        font-size: 15px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 3px;
        color: var(--brand-green);
        margin-bottom: 12px;
        display: inline-block;
        position: relative;
        padding-left: 35px;
    }
    .about-label::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        width: 25px;
        height: 3px;
        background: var(--brand-gold);
        transform: translateY(-50%);
        border-radius: 2px;
    }

    .about-heading {
        font-family: 'Barlow', sans-serif;
        font-size: 38px;
        font-weight: 800;
        color: #111;
        line-height: 1.2;
        margin-bottom: 25px;
        position: relative;
    }
    .about-heading .highlight-gold {
        color: var(--brand-gold);
        position: relative;
    }

    .about-desc-text {
        font-size: 15px;
        color: #555;
        line-height: 1.85;
        margin-bottom: 30px;
    }

    /* Checkmark List */
    .about-check-list {
        list-style: none;
        padding: 0;
        margin: 0 0 35px 0;
    }
    .about-check-list li {
        display: flex;
        align-items: center;
        padding: 10px 0;
        font-size: 15px;
        color: #333;
        font-weight: 600;
        border-bottom: 1px solid rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }
    .about-check-list li:hover {
        padding-left: 10px;
        color: var(--brand-green);
    }
    .about-check-list li:last-child {
        border-bottom: none;
    }
    .about-check-icon {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: rgba(39, 84, 73, 0.1);
        color: var(--brand-green);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        margin-right: 14px;
        flex-shrink: 0;
        transition: all 0.3s ease;
    }
    .about-check-list li:hover .about-check-icon {
        background: var(--brand-green);
        color: #fff;
        transform: scale(1.1);
    }

    /* Quote / Testimonial Box */
    .about-quote-box {
        display: flex;
        align-items: flex-start;
        padding: 25px;
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #eee;
        box-shadow: 0 8px 25px rgba(0,0,0,0.06);
        margin-bottom: 30px;
        transition: all 0.4s ease;
    }
    .about-quote-box:hover {
        box-shadow: 0 15px 40px rgba(39, 84, 73, 0.12);
        border-color: var(--brand-gold);
        transform: translateY(-3px);
    }
    .quote-avatar {
        width: 55px;
        height: 55px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid var(--brand-gold);
        margin-right: 18px;
        flex-shrink: 0;
    }
    .quote-text {
        font-size: 14px;
        color: #333;
        font-style: italic;
        line-height: 1.7;
        margin-bottom: 8px;
    }
    .quote-author {
        font-size: 14px;
        font-weight: 800;
        color: var(--brand-green);
    }
    .quote-role {
        font-size: 12px;
        color: #999;
    }

    /* CTA Button */
    .btn-about-cta {
        display: inline-flex;
        align-items: center;
        padding: 14px 40px;
        background: var(--brand-green);
        color: #fff;
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        border-radius: 50px;
        text-decoration: none;
        transition: all 0.4s ease;
        border: 2px solid var(--brand-green);
        box-shadow: 0 8px 20px rgba(39, 84, 73, 0.2);
    }
    .btn-about-cta:hover {
        background: transparent;
        color: var(--brand-green);
        transform: translateY(-4px);
        box-shadow: 0 15px 30px rgba(39, 84, 73, 0.15);
    }
    .btn-about-cta i {
        margin-left: 10px;
        transition: transform 0.3s;
    }
    .btn-about-cta:hover i {
        transform: translateX(5px);
    }

    /* Responsive */
    @media (max-width: 991px) {
        .diamond-grid-container {
            max-width: 380px;
            height: 450px;
            margin-bottom: 60px;
        }
        .diamond-1 { width: 180px; height: 180px; margin-left: -90px; }
        .diamond-2 { width: 140px; height: 140px; left: 10px; }
        .diamond-3 { width: 130px; height: 130px; right: 10px; }
        .diamond-4 { width: 150px; height: 150px; margin-left: -75px; }
        .about-heading { font-size: 30px; }
    }
</style>

<section class="about-diamond-section">
    <div class="container position-relative" style="z-index: 2;">
        <div class="row align-items-center">
            <!-- LEFT: Diamond Image Grid -->
            <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right" data-aos-duration="1000">
                <div class="diamond-grid-container">
                    <!-- Decorative dots -->
                    <div class="diamond-deco-dot dot-1"></div>
                    <div class="diamond-deco-dot dot-2"></div>
                    <div class="diamond-deco-dot dot-3"></div>

                    <!-- Diamond 1: Top -->
                    <div class="diamond-img diamond-1" data-aos="zoom-in" data-aos-delay="200">
                        <img src="{{ $setting->carousel_bg_1 ? asset('uploads/Setting/'.$setting->carousel_bg_1) : asset('img/carousel-bg-1.jpg') }}" alt="Fleet Management">
                    </div>

                    <!-- Diamond 2: Left -->
                    <div class="diamond-img diamond-2" data-aos="zoom-in" data-aos-delay="400">
                        <img src="{{ $setting->carousel_bg_2 ? asset('uploads/Setting/'.$setting->carousel_bg_2) : asset('img/carousel-bg-2.jpg') }}" alt="Operations">
                    </div>

                    <!-- Diamond 3: Right -->
                    <div class="diamond-img diamond-3" data-aos="zoom-in" data-aos-delay="600">
                        <img src="{{ $setting->about_image ? asset('uploads/Setting/'.$setting->about_image) : asset('img/about.jpg') }}" alt="Technology">
                    </div>

                    <!-- Diamond 4: Bottom -->
                    <div class="diamond-img diamond-4" data-aos="zoom-in" data-aos-delay="800">
                        <img src="{{ $setting->logo ?? '' ? asset('uploads/Setting/'.$setting->logo) : asset('img/office-7853103_640.jpg') }}" alt="Innovation">
                    </div>
                </div>
            </div>

            <!-- RIGHT: About Us Content -->
            <div class="col-lg-6">
                <div class="ps-lg-4">
                    <!-- Label -->
                    <div data-aos="fade-up" data-aos-delay="100">
                        <span class="about-label">{{ __('message.about_us') }}</span>
                    </div>

                    <!-- Heading -->
                    <h2 class="about-heading" data-aos="fade-up" data-aos-delay="200">
                        {!! __('message.welcome_to_company', ['company' => '<span class="highlight-gold">'.strtoupper($company_name).'</span>']) !!}
                    </h2>

                    <!-- Description -->
                    <div class="about-desc-text" data-aos="fade-up" data-aos-delay="300">
                        @php
                            $locale = app()->getLocale();
                            $aboutNote = $setting->about_note ?? 'Our comprehensive vehicle management system provides streamlined operations for fleet management, fuel tracking, and request workflows. Each department gets access to powerful tools for efficient vehicle operations and monitoring.';
                            if($locale == 'am' && !empty($setting->about_note_am)) {
                                $aboutNote = $setting->about_note_am;
                            }
                        @endphp
                        {!! Str::limit(strip_tags($aboutNote), 300) !!}
                    </div>

                    <!-- Checkmark List -->
                    <ul class="about-check-list" data-aos="fade-up" data-aos-delay="400">
                        <li>
                            <span class="about-check-icon"><i class="fas fa-check"></i></span>
                            {{ __('message.optimized_fleet') ?? 'Optimized fleet control across the city' }}
                        </li>
                        <li>
                            <span class="about-check-icon"><i class="fas fa-check"></i></span>
                            {{ __('message.real_time_tracking') ?? 'Real-time vehicle tracking & monitoring' }}
                        </li>
                        <li>
                            <span class="about-check-icon"><i class="fas fa-check"></i></span>
                            {{ __('message.fuel_management') ?? 'Comprehensive fuel management system' }}
                        </li>
                        <li>
                            <span class="about-check-icon"><i class="fas fa-check"></i></span>
                            {{ __('message.accountability') ?? 'Full accountability & transparency' }}
                        </li>
                    </ul>

                    <!-- Quote Box -->
                    <div class="about-quote-box" data-aos="fade-up" data-aos-delay="500">
                        @if($setting->logo_transparent)
                            <img src="{{ asset('uploads/Setting/'.$setting->logo_transparent) }}" alt="Logo" class="quote-avatar">
                        @else
                            <div class="quote-avatar d-flex align-items-center justify-content-center" style="background: var(--brand-green); border-color: var(--brand-gold);">
                                <i class="fas fa-quote-left text-white"></i>
                            </div>
                        @endif
                        <div>
                            <p class="quote-text mb-1">"{{ Str::limit(strip_tags($setting->mission ?? 'There are two ways of spreading light: to be the candle or the mirror that reflects it.'), 150) }}"</p>
                            <span class="quote-author">{{ $setting->siteTitle ?? strtoupper($company_name) }}</span>
                            <span class="quote-role d-block">{{ __('message.organization') ?? 'Organization' }}</span>
                        </div>
                    </div>

                    <!-- CTA Button -->
                    <div data-aos="fade-up" data-aos-delay="600">
                        <a href="{{ $l_url }}" class="btn-about-cta">
                            {{ __('message.learn_more') ?? 'Learn More' }}
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ======================== OUR SERVICES INFOGRAPHIC SECTION ======================== -->
<style>
    /* Icon Cluster Styling */
    .icon-cluster-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
        width: 250px;
        height: 250px;
        margin: 0 auto;
        transform: none; 
        width: fit-content;
    }
    
    .icon-item {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        transition: all 0.3s ease;
        position: relative;
        z-index: 1;
        animation: floatIcon 4s ease-in-out infinite;
    }

    .icon-item:nth-child(1) { animation-duration: 4s; }
    .icon-item:nth-child(2) { animation-duration: 5s; animation-delay: 0.5s; }
    .icon-item:nth-child(3) { animation-duration: 4.5s; animation-delay: 1s; }
    .icon-item:nth-child(4) { animation-duration: 5.5s; animation-delay: 1.5s; }
    
    .icon-item:hover {
        transform: scale(1.1);
        z-index: 2;
        animation-play-state: paused;
    }
    
    @keyframes floatIcon {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    
    .bg-gold { background: var(--brand-gold); color: var(--brand-green); border: 4px solid rgba(255,255,255,0.2); }
    .bg-mint { background: color-mix(in srgb, var(--brand-gold) 45%, white); color: var(--brand-green); border: 4px solid rgba(255,255,255,0.4); }
    .bg-green-dark { background: var(--brand-green); color: #fff; border: 4px solid rgba(255,255,255,0.1); }
    .bg-green-medium { background: #4A9C8C; color: #fff; border: 4px solid rgba(255,255,255,0.2); }
    .bg-green-light { background: #3e7e6f; color: #fff; border: 4px solid rgba(255,255,255,0.1); }
</style>

<section class="services-infographic-section" style="position: relative; padding: 100px 0; background: linear-gradient(rgba(39, 84, 73, 0.92), rgba(39, 84, 73, 0.95)), url('{{ asset('img/office-7853103_640.jpg') }}') center/cover fixed;">
    <!-- Top Curve -->
    <div class="custom-shape-divider-top-1" style="position: absolute; top: 0; left: 0; width: 100%; overflow: hidden; line-height: 0;">
        <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none" style="position: relative; display: block; width: calc(100% + 1.3px); height: 80px;">
            <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".25" class="shape-fill" fill="#f8fbff"></path>
            <path d="M0,0V15.81C13,36.92,47.64,50.79,98.28,60.47c13.11,2.5,27.53,4.48,43.23,5.69,82,6.32,159.26-17.47,235-37.06,128.53-33.26,244.68-12.28,348.69,7.69,63.14,12.12,125.68,17.42,189.7,11.52,73.18-6.74,138.9-39.75,200.74-68.42,28.86-13.38,55.19-27.18,84.34-39.94V0Z" opacity=".5" class="shape-fill" fill="#f8fbff"></path>
            <path d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z" class="shape-fill" fill="#f8fbff"></path>
        </svg>
    </div>

    <div class="container text-center text-white mb-5" style="position: relative; z-index: 2;">
        <h2 class="fw-bold text-uppercase mb-2" style="font-size: 42px; font-family: 'Barlow', sans-serif; color: var(--brand-gold);">{{ __('message.our_services') }}</h2>
        <p class="mx-auto" style="max-width: 600px; color: rgba(255,255,255,0.7);">
            We provide a comprehensive ecosystem for vehicle management, ensuring efficiency, safety, and accountability across your entire fleet.
        </p>
    </div>

    <div class="container position-relative" style="z-index: 2;">
        @php
            $locale = app()->getLocale();
            $features = [
                'mission' => [
                    'title' => __('message.mission'),
                    'desc'  => $locale == 'am' ? ($setting->mission_am ?? $setting->mission) : ($setting->mission ?? ''),
                    'icon'  => 'fa-bullseye',
                    'color' => 'bg-mint'
                ],
                'vision' => [
                    'title' => __('message.vision'),
                    'desc'  => $locale == 'am' ? ($setting->vision_am ?? $setting->vision) : ($setting->vision ?? ''),
                    'icon'  => 'fa-eye',
                    'color' => 'bg-green-dark'
                ],
                'objectives' => [
                    'title' => __('message.objectives'),
                    'desc'  => $locale == 'am' ? ($setting->objectives_am ?? $setting->objectives) : ($setting->objectives ?? ''),
                    'icon'  => 'fa-tasks',
                    'color' => 'bg-green-dark'
                ],
                'values' => [
                    'title' => __('message.values') ?? 'Values',
                    'desc'  => $locale == 'am' ? ($setting->values_am ?? $setting->values) : ($setting->values ?? 'Integrity, Efficiency, and Safety.'),
                    'icon'  => 'fa-gem',
                    'color' => 'bg-green-medium'
                ]
            ];
        @endphp

        <div class="row align-items-center">
            <!-- Left Column Text -->
            <div class="col-lg-4 text-lg-end text-center mb-5 mb-lg-0">
                <div class="mb-5" data-aos="fade-right" data-aos-delay="100">
                    <h4 class="fw-bold mb-3" style="color: #fff;">{{ $features['mission']['title'] }}</h4>
                    <p class="text-white-50" style="font-size: 14px; line-height: 1.6;">
                        {!! Str::limit(strip_tags($features['mission']['desc']), 120) !!}
                    </p>
                </div>
                <div data-aos="fade-right" data-aos-delay="200">
                    <h4 class="fw-bold mb-3" style="color: #fff;">{{ $features['objectives']['title'] }}</h4>
                    <p class="text-white-50" style="font-size: 14px; line-height: 1.6;">
                        {!! Str::limit(strip_tags($features['objectives']['desc']), 120) !!}
                    </p>
                </div>
            </div>

            <!-- Center Icons Cluster -->
            <div class="col-lg-4 mb-5 mb-lg-0">
                <div class="icon-cluster-grid">
                    <div class="icon-item item-tl {{ $features['mission']['color'] }}" data-aos="zoom-in" data-aos-delay="300">
                        <i class="fas {{ $features['mission']['icon'] }}"></i>
                    </div>
                    <div class="icon-item item-tr {{ $features['vision']['color'] }}" data-aos="zoom-in" data-aos-delay="400">
                        <i class="fas {{ $features['vision']['icon'] }}"></i>
                    </div>
                    <div class="icon-item item-bl {{ $features['objectives']['color'] }}" data-aos="zoom-in" data-aos-delay="500">
                        <i class="fas {{ $features['objectives']['icon'] }}"></i>
                    </div>
                    <div class="icon-item item-br {{ $features['values']['color'] }}" data-aos="zoom-in" data-aos-delay="600">
                        <i class="fas {{ $features['values']['icon'] }}"></i>
                    </div>
                </div>
            </div>

            <!-- Right Column Text -->
            <div class="col-lg-4 text-lg-start text-center">
                <div class="mb-5" data-aos="fade-left" data-aos-delay="100">
                    <h4 class="fw-bold mb-3" style="color: #fff;">{{ $features['vision']['title'] }}</h4>
                    <p class="text-white-50" style="font-size: 14px; line-height: 1.6;">
                        {!! Str::limit(strip_tags($features['vision']['desc']), 120) !!}
                    </p>
                </div>
                <div data-aos="fade-left" data-aos-delay="200">
                    <h4 class="fw-bold mb-3" style="color: #fff;">{{ $features['values']['title'] }}</h4>
                    <p class="text-white-50" style="font-size: 14px; line-height: 1.6;">
                        {!! Str::limit(strip_tags($features['values']['desc']), 120) !!}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ======================== FEATURES SECTION ======================== -->
<style>
    .features-showcase {
        padding: 120px 0;
        background: #ffffff;
        position: relative;
        overflow: hidden;
    }

    /* Subtle background decoration */
    .features-showcase::before {
        content: '';
        position: absolute;
        top: 50%;
        right: -100px;
        width: 400px;
        height: 400px;
        border-radius: 50%;
        background: rgba(39, 84, 73, 0.02);
        transform: translateY(-50%);
    }

    /* Section Header */
    .features-header {
        text-align: center;
        margin-bottom: 80px;
    }

    .features-header-title {
        display: inline-flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 20px;
    }

    .features-header-title .line-deco {
        width: 40px;
        height: 3px;
        background: var(--brand-gold);
        border-radius: 2px;
    }

    .features-header-title h2 {
        font-family: 'Barlow', sans-serif;
        font-size: 42px;
        font-weight: 800;
        color: #111;
        margin: 0;
        text-transform: capitalize;
    }

    .features-header p {
        font-size: 16px;
        color: #777;
        max-width: 650px;
        margin: 0 auto;
        line-height: 1.7;
    }

    /* Feature Block */
    .feature-block {
        margin-bottom: 100px;
        position: relative;
    }

    .feature-block:last-child {
        margin-bottom: 0;
    }

    /* Feature Text */
    .feature-text-col {
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding-right: 50px;
    }

    .feature-block.reversed .feature-text-col {
        padding-right: 0;
        padding-left: 50px;
    }

    .feature-text-col h3 {
        font-family: 'Barlow', sans-serif;
        font-size: 30px;
        font-weight: 800;
        color: #111;
        line-height: 1.3;
        margin-bottom: 20px;
    }

    .feature-text-col p {
        font-size: 15px;
        color: #666;
        line-height: 1.85;
        margin-bottom: 30px;
    }

    .btn-feature {
        display: inline-block;
        padding: 13px 35px;
        background: var(--brand-green);
        color: #fff;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        border-radius: 6px;
        text-decoration: none;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 2px solid var(--brand-green);
        box-shadow: 0 4px 15px rgba(39, 84, 73, 0.2);
        width: fit-content;
    }

    .btn-feature:hover {
        background: transparent;
        color: var(--brand-green);
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(39, 84, 73, 0.15);
    }

    /* Creative Overlapping Images */
    .feature-images-col {
        position: relative;
        min-height: 420px;
    }

    .feature-img-main {
        position: absolute;
        right: 0;
        top: 0;
        width: 70%;
        height: 100%;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(0,0,0,0.12);
        z-index: 2;
    }

    .feature-img-main img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .feature-img-main:hover img {
        transform: scale(1.05);
    }

    .feature-img-secondary {
        position: absolute;
        left: 0;
        bottom: -30px;
        width: 55%;
        height: 70%;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        z-index: 3;
        border: 5px solid #fff;
    }

    .feature-img-secondary img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .feature-img-secondary:hover img {
        transform: scale(1.05);
    }

    /* Reversed block images (mirror) */
    .feature-block.reversed .feature-img-main {
        right: auto;
        left: 0;
    }

    .feature-block.reversed .feature-img-secondary {
        left: auto;
        right: 0;
    }

    /* Decorative accent element */
    .feature-accent-dots {
        position: absolute;
        z-index: 1;
        opacity: 0.15;
    }

    .feature-accent-dots.dots-top {
        top: -15px;
        right: 10%;
        width: 80px;
        height: 80px;
        background-image: radial-gradient(circle, var(--brand-green) 2px, transparent 2px);
        background-size: 12px 12px;
    }

    .feature-accent-dots.dots-bottom {
        bottom: -25px;
        left: 15%;
        width: 60px;
        height: 60px;
        background-image: radial-gradient(circle, var(--brand-gold) 2px, transparent 2px);
        background-size: 10px 10px;
    }

    /* Responsive */
    @media (max-width: 991px) {
        .feature-text-col,
        .feature-block.reversed .feature-text-col {
            padding: 0 0 40px 0;
            text-align: center;
        }

        .feature-images-col {
            min-height: 350px;
        }

        .feature-img-main {
            width: 80%;
            right: 10%;
        }

        .feature-img-secondary {
            width: 50%;
            left: 5%;
        }

        .feature-block.reversed .feature-img-main {
            left: 10%;
        }

        .feature-block.reversed .feature-img-secondary {
            right: 5%;
        }

        .btn-feature {
            margin: 0 auto;
        }

        .feature-block {
            margin-bottom: 80px;
        }
    /* Image Labels */
    .img-label {
        position: absolute;
        padding: 8px 18px;
        background: var(--brand-gold);
        color: var(--brand-green);
        font-weight: 800;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-radius: 4px;
        z-index: 5;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .label-top {
        top: 20px;
        right: 20px;
    }

    .label-bottom {
        bottom: 20px;
        left: 20px;
    }

    .feature-block.reversed .label-top {
        right: auto;
        left: 20px;
    }

    .feature-block.reversed .label-bottom {
        left: auto;
        right: 20px;
    }

    /* Note Box */
    .feature-note-box {
        background: #f8fbff;
        border-left: 4px solid var(--brand-gold);
        padding: 25px 30px;
        border-radius: 0 12px 12px 0;
        display: flex;
        align-items: center;
        gap: 20px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.03);
    }

    .note-badge {
        background: var(--brand-green);
        color: #fff;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        flex-shrink: 0;
    }

    .feature-note-box p {
        margin: 0;
        font-size: 14px;
        color: #555;
        font-style: italic;
        text-align: left;
    }
    }
</style>

<section class="features-showcase">
    <!-- Section Header -->
    <div class="features-header" data-aos="fade-up">
        <div class="features-header-title">
            <span class="line-deco"></span>
            <h2>{{ __('message.features') ?? 'Features' }}</h2>
            <span class="line-deco"></span>
        </div>
        <p>{{ __('message.features_desc') ?? 'Discover the powerful tools and capabilities that make our vehicle management system the preferred choice for organizations' }}</p>
    </div>

    <div class="container">
        <!-- Feature Block 1 -->
        <div class="feature-block">
            <div class="row align-items-center">
                <div class="col-lg-5 order-lg-1 order-2" data-aos="fade-right" data-aos-duration="800">
                    <div class="feature-text-col">
                        <h3>{{ __('message.feature_fleet_title') ?? 'Smart Fleet Operations & Real-Time Monitoring' }}</h3>
                        <p>{{ __('message.feature_fleet_desc') ?? 'Track every vehicle in your fleet with precision. Our intelligent dashboard provides real-time status updates, automated scheduling, and predictive maintenance alerts to keep your operations running smoothly and efficiently.' }}</p>
                        <a href="{{ $l_url }}" class="btn-feature">
                            {{ __('message.get_started') ?? 'Get Started' }}
                        </a>
                    </div>
                </div>
                <div class="col-lg-7 order-lg-2 order-1 mb-4 mb-lg-0" data-aos="fade-left" data-aos-duration="800" data-aos-delay="200">
                    <div class="feature-images-col">
                        <div class="feature-accent-dots dots-top"></div>
                        <div class="feature-img-main">
                            <img src="{{ $setting->carousel_bg_1 ? asset('uploads/Setting/'.$setting->carousel_bg_1) : asset('img/carousel-bg-1.jpg') }}" alt="Fleet Monitoring">
                            <div class="img-label label-top">{{ __('message.fleet_monitoring') ?? 'Fleet Monitoring' }}</div>
                        </div>
                        <div class="feature-img-secondary">
                            <img src="{{ $setting->carousel_bg_2 ? asset('uploads/Setting/'.$setting->carousel_bg_2) : asset('img/carousel-bg-2.jpg') }}" alt="Dashboard">
                            <div class="img-label label-bottom">{{ __('message.dashboard') ?? 'Dashboard' }}</div>
                        </div>
                        <div class="feature-accent-dots dots-bottom"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section Note (requested) -->
        <div class="row justify-content-center mb-5" data-aos="fade-up">
            <div class="col-lg-8">
                <div class="feature-note-box">
                    <span class="note-badge">{{ __('message.note') ?? 'Note' }}</span>
                    <p>{{ __('message.features_note') ?? 'All features are integrated into a single unified platform, allowing for seamless data flow between departments, drivers, and management.' }}</p>
                </div>
            </div>
        </div>

        <!-- Feature Block 2 (Reversed) -->
        <div class="feature-block reversed">
            <div class="row align-items-center">
                <div class="col-lg-7 order-lg-1 order-1 mb-4 mb-lg-0" data-aos="fade-right" data-aos-duration="800" data-aos-delay="200">
                    <div class="feature-images-col">
                        <div class="feature-accent-dots dots-top"></div>
                        <div class="feature-img-main">
                            <img src="{{ $setting->about_image ? asset('uploads/Setting/'.$setting->about_image) : asset('img/about.jpg') }}" alt="Fuel Management">
                            <div class="img-label label-top">{{ __('message.fuel_management_label') ?? 'Fuel Management' }}</div>
                        </div>
                        <div class="feature-img-secondary">
                            <img src="{{ $setting->logo ?? '' ? asset('uploads/Setting/'.$setting->logo) : asset('img/office-7853103_640.jpg') }}" alt="Reports">
                            <div class="img-label label-bottom">{{ __('message.reports') ?? 'Reports' }}</div>
                        </div>
                        <div class="feature-accent-dots dots-bottom"></div>
                    </div>
                </div>
                <div class="col-lg-5 order-lg-2 order-2" data-aos="fade-left" data-aos-duration="800">
                    <div class="feature-text-col">
                        <h3>{{ __('message.feature_fuel_title') ?? 'Comprehensive Reporting & Fuel Management' }}</h3>
                        <p>{{ __('message.feature_fuel_desc') ?? 'Generate detailed reports with a single click. Monitor fuel consumption patterns, track expenses across departments, and gain actionable insights through our advanced analytics engine that helps you make data-driven decisions.' }}</p>
                        <a href="{{ $l_url }}" class="btn-feature">
                            {{ __('message.get_started') ?? 'Get Started' }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ======================== MODERN STATS COUNTER SECTION ======================== -->
<style>
    .stats-counter-modern {
        background: linear-gradient(160deg, var(--brand-footer, var(--brand-green)) 0%, var(--brand-green) 40%, var(--brand-footer, var(--brand-green)) 100%);
        padding: 120px 0 100px;
        position: relative;
        overflow: hidden;
    }

    /* Animated background particles */
    .stats-counter-modern::before {
        content: '';
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background:
            radial-gradient(circle at 20% 50%, rgba(252, 192, 93, 0.08) 0%, transparent 50%),
            radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.04) 0%, transparent 40%),
            radial-gradient(circle at 60% 80%, rgba(252, 192, 93, 0.06) 0%, transparent 45%);
        pointer-events: none;
        animation: bgShimmer 10s ease-in-out infinite alternate;
    }

    @keyframes bgShimmer {
        0% { opacity: 0.6; }
        100% { opacity: 1; }
    }

    /* Floating geometric shapes */
    .stats-bg-shape {
        position: absolute;
        border-radius: 50%;
        border: 1px solid rgba(252, 192, 93, 0.1);
        z-index: 0;
    }
    .stats-bg-shape.shape-1 {
        width: 200px; height: 200px;
        top: -40px; right: 10%;
        animation: floatShape 8s ease-in-out infinite;
    }
    .stats-bg-shape.shape-2 {
        width: 120px; height: 120px;
        bottom: -30px; left: 5%;
        animation: floatShape 6s ease-in-out infinite 2s;
    }
    .stats-bg-shape.shape-3 {
        width: 80px; height: 80px;
        top: 30%; left: 15%;
        border-color: rgba(255,255,255,0.05);
        animation: floatShape 10s ease-in-out infinite 1s;
    }

    @keyframes floatShape {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(180deg); }
    }

    /* Section Header */
    .stats-header {
        text-align: center;
        margin-bottom: 70px;
        position: relative;
        z-index: 2;
    }
    .stats-header .stats-subtitle {
        font-size: 14px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 4px;
        color: var(--brand-gold);
        margin-bottom: 15px;
        display: block;
    }
    .stats-header h2 {
        font-family: 'Barlow', sans-serif;
        font-size: 42px;
        font-weight: 800;
        color: #fff;
        line-height: 1.2;
    }
    .stats-header .header-line {
        width: 60px;
        height: 4px;
        background: var(--brand-gold);
        margin: 20px auto 0;
        border-radius: 2px;
    }

    /* Stats Grid */
    .stats-grid-modern {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 40px;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
        position: relative;
        z-index: 2;
    }

    /* Individual Stat Card */
    .stat-card-modern {
        background: rgba(255, 255, 255, 0.06);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 24px;
        padding: 40px 25px 35px;
        text-align: center;
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .stat-card-modern::before {
        content: '';
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: linear-gradient(135deg, rgba(252, 192, 93, 0) 0%, rgba(252, 192, 93, 0.05) 100%);
        opacity: 0;
        transition: opacity 0.5s ease;
    }

    .stat-card-modern:hover {
        transform: translateY(-12px);
        border-color: rgba(252, 192, 93, 0.4);
        box-shadow:
            0 25px 60px rgba(0, 0, 0, 0.3),
            0 0 40px rgba(252, 192, 93, 0.1);
    }

    .stat-card-modern:hover::before {
        opacity: 1;
    }

    /* SVG Ring Container */
    .stat-ring-container {
        position: relative;
        width: 110px;
        height: 110px;
        margin: 0 auto 20px;
    }

    .stat-ring-bg {
        fill: none;
        stroke: rgba(255, 255, 255, 0.08);
        stroke-width: 4;
    }

    .stat-ring-progress {
        fill: none;
        stroke: var(--brand-gold);
        stroke-width: 4;
        stroke-linecap: round;
        stroke-dasharray: 314;
        stroke-dashoffset: 314;
        transform: rotate(-90deg);
        transform-origin: center;
        transition: stroke-dashoffset 2s cubic-bezier(0.4, 0, 0.2, 1);
        filter: drop-shadow(0 0 6px rgba(252, 192, 93, 0.4));
    }

    .stat-ring-progress.animated {
        stroke-dashoffset: 0;
    }

    /* Icon inside ring */
    .stat-icon-inner {
        position: absolute;
        top: 50%; left: 50%;
        transform: translate(-50%, -50%);
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: linear-gradient(135deg, rgba(252, 192, 93, 0.15), rgba(252, 192, 93, 0.05));
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.4s ease;
    }

    .stat-icon-inner i {
        font-size: 22px;
        color: var(--brand-gold);
        transition: all 0.4s ease;
    }

    .stat-card-modern:hover .stat-icon-inner {
        background: var(--brand-gold);
        transform: translate(-50%, -50%) scale(1.1);
        box-shadow: 0 8px 20px rgba(252, 192, 93, 0.3);
    }

    .stat-card-modern:hover .stat-icon-inner i {
        color: var(--brand-green);
    }

    /* Number */
    .stat-count-value {
        font-family: 'Barlow', sans-serif;
        font-size: 48px;
        font-weight: 900;
        color: #fff;
        margin-bottom: 6px;
        line-height: 1;
        display: flex;
        align-items: baseline;
        justify-content: center;
        gap: 2px;
    }

    .stat-count-value .count-num {
        display: inline-block;
    }

    .stat-count-value .count-plus {
        font-size: 28px;
        color: var(--brand-gold);
        font-weight: 700;
    }

    /* Label */
    .stat-label-text {
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2.5px;
        color: rgba(255, 255, 255, 0.6);
        margin: 0;
        transition: color 0.3s;
    }

    .stat-card-modern:hover .stat-label-text {
        color: var(--brand-gold);
    }

    /* Divider dot between cards (desktop only) */
    .stat-card-modern + .stat-card-modern::after {
        content: '';
        position: absolute;
        left: -23px;
        top: 50%;
        width: 6px;
        height: 6px;
        background: rgba(252, 192, 93, 0.3);
        border-radius: 50%;
        transform: translateY(-50%);
    }

    /* Responsive */
    @media (max-width: 991px) {
        .stats-grid-modern {
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        .stat-card-modern + .stat-card-modern::after { display: none; }
        .stats-header h2 { font-size: 32px; }
    }

    @media (max-width: 575px) {
        .stats-grid-modern {
            grid-template-columns: 1fr;
            max-width: 320px;
        }
        .stats-counter-modern { padding: 80px 0 60px; }
    }
</style>

<section class="stats-counter-modern">
    <!-- Floating Background Shapes -->
    <div class="stats-bg-shape shape-1"></div>
    <div class="stats-bg-shape shape-2"></div>
    <div class="stats-bg-shape shape-3"></div>

    <!-- Section Header -->
    <div class="stats-header" data-aos="fade-up">
        <span class="stats-subtitle">{{ __('message.our_numbers') ?? 'Our Numbers' }}</span>
        <h2>{{ __('message.stats_heading') ?? 'Driving Excellence in Numbers' }}</h2>
        <div class="header-line"></div>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid-modern">
        <!-- Departments -->
        <div class="stat-card-modern" data-aos="fade-up" data-aos-delay="100">
            <div class="stat-ring-container">
                <svg width="110" height="110" viewBox="0 0 110 110">
                    <circle class="stat-ring-bg" cx="55" cy="55" r="50" />
                    <circle class="stat-ring-progress" cx="55" cy="55" r="50" />
                </svg>
                <div class="stat-icon-inner">
                    <i class="fas fa-building"></i>
                </div>
            </div>
            <div class="stat-count-value">
                <span class="count-num" data-target="{{ $setting->no_departments ?? 0 }}">0</span>
                <span class="count-plus">+</span>
            </div>
            <p class="stat-label-text">{{ __('message.departments') }}</p>
        </div>

        <!-- Employees -->
        <div class="stat-card-modern" data-aos="fade-up" data-aos-delay="200">
            <div class="stat-ring-container">
                <svg width="110" height="110" viewBox="0 0 110 110">
                    <circle class="stat-ring-bg" cx="55" cy="55" r="50" />
                    <circle class="stat-ring-progress" cx="55" cy="55" r="50" />
                </svg>
                <div class="stat-icon-inner">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <div class="stat-count-value">
                <span class="count-num" data-target="{{ $setting->no_employees ?? 0 }}">0</span>
                <span class="count-plus">+</span>
            </div>
            <p class="stat-label-text">{{ __('message.employees') }}</p>
        </div>

        <!-- Drivers -->
        <div class="stat-card-modern" data-aos="fade-up" data-aos-delay="300">
            <div class="stat-ring-container">
                <svg width="110" height="110" viewBox="0 0 110 110">
                    <circle class="stat-ring-bg" cx="55" cy="55" r="50" />
                    <circle class="stat-ring-progress" cx="55" cy="55" r="50" />
                </svg>
                <div class="stat-icon-inner">
                    <i class="fas fa-id-card"></i>
                </div>
            </div>
            <div class="stat-count-value">
                <span class="count-num" data-target="{{ $setting->no_driver ?? 0 }}">0</span>
                <span class="count-plus">+</span>
            </div>
            <p class="stat-label-text">{{ __('message.drivers') }}</p>
        </div>

        <!-- Vehicles -->
        <div class="stat-card-modern" data-aos="fade-up" data-aos-delay="400">
            <div class="stat-ring-container">
                <svg width="110" height="110" viewBox="0 0 110 110">
                    <circle class="stat-ring-bg" cx="55" cy="55" r="50" />
                    <circle class="stat-ring-progress" cx="55" cy="55" r="50" />
                </svg>
                <div class="stat-icon-inner">
                    <i class="fas fa-car"></i>
                </div>
            </div>
            <div class="stat-count-value">
                <span class="count-num" data-target="{{ $setting->no_vehicles ?? 0 }}">0</span>
                <span class="count-plus">+</span>
            </div>
            <p class="stat-label-text">{{ __('message.vehicles') }}</p>
        </div>
    </div>
</section>

<style>
    .pricing-card {
        background: #fff;
        border-radius: 8px; /* Clean rounded corners */
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08); /* Soft shadow */
        transition: transform 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .pricing-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.12);
    }

    .pricing-header {
        height: 220px;
        background-size: cover;
        background-position: center;
        /* Removed overlay/position relative requirements since image is clean */
    }

    /* .pricing-overlay removed */

    .pricing-body {
        padding: 30px 20px;
        text-align: center;
        background: #fdfdfd;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center; /* Center content vertically if space permits */
        align-items: center;
    }
    
    .pricing-title {
        font-family: 'Barlow', sans-serif;
        font-weight: 700;
        font-size: 24px;
        color: #000;
        margin-bottom: 5px;
        text-transform: uppercase;
    }
    
    .pricing-subtitle {
        color: #666;
        font-size: 14px;
        margin-bottom: 25px;
    }

    .btn-pricing {
        display: inline-block;
        padding: 12px 35px;
        background: var(--brand-green);
        color: #fff;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 14px;
        transition: 0.3s;
        border: none;
        margin-top: auto; /* Push to bottom if needed */
    }

    .btn-pricing:hover {
        background: #1a3c1f;
        color: var(--brand-gold);
    }

    /* Modern Fleet Search Bar */
    .fleet-search-container {
        max-width: 1200px;
        margin: -60px auto 60px;
        background: var(--brand-green);
        border-radius: 20px;
        padding: 40px 50px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        position: relative;
        z-index: 10;
        color: #fff;
    }

    .search-flex {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 30px;
    }

    .search-title-area {
        flex: 0 0 250px;
        text-align: left;
    }

    .search-title-area h3 {
        font-size: 32px;
        font-weight: 800;
        margin-bottom: 5px;
        font-family: 'Barlow', sans-serif;
    }

    .search-title-area p {
        font-size: 14px;
        opacity: 0.7;
        margin: 0;
    }

    .search-form-area {
        flex: 1;
    }

    .search-form-row {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr 160px;
        gap: 15px;
    }

    .search-input-group {
        position: relative;
    }

    .search-input-group label {
        display: none;
    }

    .search-input-group input, 
    .search-input-group select {
        width: 100%;
        height: 55px;
        border-radius: 12px;
        border: none;
        padding: 0 20px;
        font-size: 14px;
        background: #f8f9fa;
        color: #333;
        font-weight: 500;
    }

    .search-input-group select {
        cursor: pointer;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%23666' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: calc(100% - 15px) center;
    }

    .btn-search-fleet {
        height: 55px;
        background: #b6d4cc; /* Light green-mint from screenshot */
        color: var(--brand-green);
        border-radius: 12px;
        border: none;
        font-weight: 800;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 1px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: 0.3s;
        width: 100%;
    }

    .btn-search-fleet:hover {
        background: var(--brand-gold);
        color: #000;
        transform: translateY(-2px);
    }

    @media (max-width: 991px) {
        .search-flex {
            flex-direction: column;
            text-align: center;
        }
        .search-title-area {
            flex: auto;
            text-align: center;
        }
        .search-form-row {
            grid-template-columns: 1fr;
        }
        .fleet-search-container {
            margin-top: -30px;
            padding: 30px;
        }
    }

    /* Fleet Hero Search Style */
    .fleet-hero-banner {
        position: relative;
        width: 100%;
        height: 500px;
        border-radius: 30px;
        overflow: hidden;
        margin-bottom: 40px;
        background-color: #111;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 20px 50px rgba(0,0,0,0.2);
    }

    .fleet-hero-banner::after {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(to bottom, rgba(39, 84, 73, 0.4), rgba(0,0,0,0.7));
        z-index: 1;
    }

    .fleet-hero-img {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        object-fit: cover;
        z-index: 0;
        filter: brightness(0.8);
    }

    .fleet-hero-content {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 900px;
        padding: 0 30px;
    }

    .fleet-hero-content h2 {
        color: #fff;
        font-size: 56px;
        font-weight: 800;
        margin-bottom: 40px;
        font-family: 'Barlow', sans-serif;
        text-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }

    .fleet-hero-content .fleet-search-container {
        margin: 0;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 15px 35px rgba(0,0,0,0.3);
    }

    .fleet-hero-content .search-title-area {
        display: none; /* Hide title in hero mode to save space */
    }

    .fleet-hero-content .search-form-area {
        flex: 1;
    }
    
    .fleet-hero-content .search-input-group input,
    .fleet-hero-content .search-input-group select {
        background: rgba(255, 255, 255, 0.9);
    }

    /* Adjust Search Container for Standard Results Mode */
    .results-search-bar .fleet-search-container {
        margin-top: 0;
        margin-bottom: 60px;
        background: var(--brand-green);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    }
</style>

<!-- DRIVER & FLEET DISPLAY SECTION -->
<section id="premium-fleet" class="social-promotion text-center py-5">
    <div class="container">
        
        @if(request()->anyFilled(['search_brand', 'search_type', 'search_availability']))
            {{-- RESULTS MODE: Show Search Bar at top and then results --}}
            <div class="results-search-bar" data-aos="fade-down">
                <div class="fleet-search-container">
                    <div class="search-flex">
                        <div class="search-title-area">
                            <h3>{{ __('message.our_vehicles') ?? 'Premium Fleet' }}</h3>
                        </div>
                        <div class="search-form-area">
                            @include('user.partials._fleet_search_form')
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-5">
                <h6 class="text-uppercase fw-bold mb-2" style="color: var(--brand-gold); letter-spacing: 3px;">Search Results</h6>
                <h2 class="display-4 fw-800 text-dark mb-4" style="font-family: 'Barlow', sans-serif;">Matching Vehicles</h2>
                <div class="d-flex justify-content-center">
                    <a href="{{ request()->url() }}#premium-fleet" class="btn btn-sm btn-outline-dark rounded-pill px-4">
                        <i class="fas fa-times me-2"></i>Clear Search
                    </a>
                </div>
            </div>
            
            <div class="row g-4 justify-content-center">
                @if($cars->count() > 0)
                    @foreach($cars as $car)
                    <div class="col-lg-3 col-md-6" data-aos="fade-up">
                        <div class="pricing-card">
                            @php
                                if($car->image) {
                                    if(Str::startsWith($car->image, 'cars/')) $imgUrl = asset('storage/'.$car->image);
                                    elseif(Str::startsWith($car->image, 'img/')) $imgUrl = asset($car->image);
                                    else $imgUrl = asset('uploads/Car/'.$car->image);
                                } else { $imgUrl = ''; }
                            @endphp
                            <div class="pricing-header" style="{{ $imgUrl ? "background-image: url('$imgUrl');" : "background-color: #333;" }}">
                                 @if(!$imgUrl)
                                    <div class="h-100 d-flex align-items-center justify-content-center">
                                        <i class="fas fa-car" style="font-size: 3rem; color: #555;"></i>
                                    </div>
                                 @endif
                            </div>
                            <div class="pricing-body">
                                <h3 class="pricing-title">{{ $car->name }}</h3>
                                <a href="{{ $l_url }}" class="btn-pricing">{{ __('message.view_details') }}</a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="col-12 py-5 text-muted">
                        <i class="fas fa-search-minus mb-3" style="font-size: 3rem; opacity: 0.3;"></i>
                        <p class="fs-4">No vehicles found matching your criteria.</p>
                    </div>
                @endif
            </div>

        @else
            {{-- HERO SEARCH MODE: Show Big Image with Search Box --}}
            <div class="fleet-hero-banner" data-aos="zoom-in">
                <img src="{{ $setting->carousel_bg_1 ? asset('uploads/Setting/'.$setting->carousel_bg_1) : asset('img/carousel-bg-1.jpg') }}" alt="Premium Fleet" class="fleet-hero-img">
                <div class="fleet-hero-content">
                    <h6 class="text-uppercase fw-bold mb-2 text-white-50" style="letter-spacing: 4px;">Exclusive Access</h6>
                    <h2>Explore Our <span style="color: var(--brand-gold);">Premium Fleet</span></h2>
                    
                    <div class="fleet-search-container">
                        <div class="search-form-area">
                            @include('user.partials._fleet_search_form')
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mt-4 text-muted" data-aos="fade-up">
                <p>{{ __('message.vehicles_desc') ?? 'Find your perfect fleet match from our exclusive collection.' }}</p>
            </div>
        @endif

    </div>
</section>

@push('scripts')
<!-- AOS Animate On Scroll -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        easing: 'ease-out-cubic',
        once: true,
        offset: 80
    });
</script>
<script>
    // Initialize Header Carousel
    jQuery(document).ready(function($) {
        $(".header-carousel").owlCarousel({
            autoplay: true,
            smartSpeed: 1500,
            items: 1,
            dots: true,
            loop: true,
            nav : true,
            navText : [
                '<i class="bi bi-chevron-left"></i>',
                '<i class="bi bi-chevron-right"></i>'
            ]
        });
    });

    // Counter animation + SVG Ring Animation
    document.addEventListener('DOMContentLoaded', function() {
        const statsSection = document.querySelector('.stats-counter-modern');
        if (!statsSection) return;

        let hasAnimated = false;

        const animateStats = () => {
            if (hasAnimated) return;
            hasAnimated = true;

            // Animate SVG rings
            const rings = document.querySelectorAll('.stat-ring-progress');
            rings.forEach((ring, index) => {
                setTimeout(() => {
                    ring.classList.add('animated');
                }, index * 200);
            });

            // Animate count-up numbers
            const counters = document.querySelectorAll('.count-num[data-target]');
            counters.forEach((counter, index) => {
                const target = parseInt(counter.getAttribute('data-target')) || 0;
                if (target === 0) { counter.textContent = '0'; return; }

                let current = 0;
                const duration = 2000; // 2 seconds
                const steps = 60;
                const increment = target / steps;
                const stepTime = duration / steps;

                setTimeout(() => {
                    const updateCount = () => {
                        current += increment;
                        if (current < target) {
                            counter.textContent = Math.ceil(current);
                            setTimeout(updateCount, stepTime);
                        } else {
                            counter.textContent = target;
                        }
                    };
                    updateCount();
                }, index * 150);
            });
        };

        // Intersection Observer
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateStats();
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.3 });

        observer.observe(statsSection);
    });
</script>
@endpush

@endsection
