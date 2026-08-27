<!-- ======================== SMART MOBILITY HERO SECTION ======================== -->
<style>
    .smart-mobility-section {
        padding: 80px 0 120px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        position: relative;
        overflow: hidden;
    }

    .smart-mobility-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 800px;
        height: 800px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(39, 84, 73, 0.03) 0%, transparent 70%);
    }

    /* Hero Content Left */
    .smart-hero-content {
        position: relative;
        z-index: 2;
    }

    .smart-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 20px;
        background: rgba(13, 148, 136, 0.1);
        border: 1px solid rgba(13, 148, 136, 0.2);
        border-radius: 50px;
        font-size: 13px;
        font-weight: 700;
        color: #0d9488;
        margin-bottom: 20px;
        letter-spacing: 0.5px;
    }

    .smart-hero-badge i {
        color: #0d9488;
        font-size: 14px;
    }

    .smart-hero-title {
        font-family: 'Barlow', sans-serif;
        font-size: 52px;
        font-weight: 800;
        line-height: 1.15;
        color: #1a202c;
        margin-bottom: 25px;
    }

    .smart-hero-title .highlight {
        color: #0d9488;
        position: relative;
        display: inline-block;
    }

    .smart-hero-subtitle {
        font-size: 17px;
        line-height: 1.7;
        color: #64748b;
        margin-bottom: 35px;
        max-width: 580px;
    }

    /* CTA Buttons */
    .smart-hero-buttons {
        display: flex;
        gap: 15px;
        align-items: center;
        flex-wrap: wrap;
        margin-bottom: 50px;
    }

    .btn-smart-primary {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 16px 40px;
        background: #0d9488;
        color: #fff;
        font-size: 15px;
        font-weight: 700;
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.3s ease;
        border: 2px solid #0d9488;
        box-shadow: 0 4px 15px rgba(13, 148, 136, 0.3);
    }

    .btn-smart-primary:hover {
        background: #0f766e;
        border-color: #0f766e;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(13, 148, 136, 0.35);
        color: #fff;
    }

    .btn-smart-secondary {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 16px 40px;
        background: transparent;
        color: #0d9488;
        font-size: 15px;
        font-weight: 700;
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.3s ease;
        border: 2px solid #0d9488;
    }

    .btn-smart-secondary:hover {
        background: rgba(13, 148, 136, 0.05);
        transform: translateY(-2px);
        color: #0f766e;
    }

    /* Trust Badge */
    .smart-trust-badge {
        display: inline-flex;
        align-items: center;
        gap: 15px;
        padding: 20px 28px;
        background: #0d9488;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(13, 148, 136, 0.25);
    }

    .trust-icon-wrapper {
        width: 50px;
        height: 50px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .trust-icon-wrapper i {
        font-size: 24px;
        color: #fbbf24;
    }

    .trust-details {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .trust-title {
        font-size: 14px;
        font-weight: 700;
        color: #fff;
        line-height: 1.2;
    }

    .trust-rating-wrapper {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .trust-avatars {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .trust-avatar {
        width: 28px;
        height: 28px;
        background: rgba(255, 255, 255, 0.2);
        border: 2px solid #0d9488;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
    }

    .trust-avatar-more {
        padding: 4px 10px;
        background: rgba(255, 255, 255, 0.95);
        color: #0d9488;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 700;
    }

    .trust-stars-group {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .trust-rating-text {
        font-size: 12px;
        color: rgba(255, 255, 255, 0.9);
        font-weight: 600;
    }

    .trust-stars {
        display: flex;
        gap: 2px;
    }

    .trust-stars i {
        color: #fbbf24;
        font-size: 12px;
    }

    /* Right Side - Dashboard Mockup */
    .smart-dashboard-wrapper {
        position: relative;
        z-index: 2;
    }

    .smart-dashboard-card {
        position: relative;
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        overflow: hidden;
    }

    .smart-dashboard-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><defs><linearGradient id="g"><stop offset="0%" stop-color="%230d9488" stop-opacity="0.1"/><stop offset="100%" stop-color="%230d9488" stop-opacity="0"/></linearGradient></defs><path d="M0,500 Q250,400 500,450 T1000,500 L1000,1000 L0,1000 Z" fill="url(%23g)"/></svg>') no-repeat bottom;
        background-size: cover;
        opacity: 0.3;
        pointer-events: none;
    }

    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        position: relative;
        z-index: 2;
    }

    .dashboard-title {
        font-size: 18px;
        font-weight: 700;
        color: #fff;
        margin: 0;
    }

    .live-badge {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        background: rgba(13, 148, 136, 0.2);
        border-radius: 50px;
        border: 1px solid rgba(13, 148, 136, 0.3);
    }

    .live-badge .pulse-dot {
        width: 8px;
        height: 8px;
        background: #0d9488;
        border-radius: 50%;
        animation: pulseLive 2s infinite;
    }

    @keyframes pulseLive {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.5; transform: scale(1.2); }
    }

    .live-badge span {
        font-size: 12px;
        font-weight: 600;
        color: #0d9488;
    }

    /* Dashboard Stats Grid */
    .dashboard-stats-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
        margin-bottom: 20px;
        position: relative;
        z-index: 2;
    }

    .stat-card {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 18px;
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        background: rgba(255, 255, 255, 0.08);
        border-color: rgba(13, 148, 136, 0.3);
        transform: translateY(-2px);
    }

    .stat-icon-box {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .stat-icon-box.fuel {
        background: rgba(251, 191, 36, 0.2);
        color: #fbbf24;
    }

    .stat-icon-box.health {
        background: rgba(34, 197, 94, 0.2);
        color: #22c55e;
    }

    .stat-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .stat-label {
        font-size: 12px;
        color: rgba(255, 255, 255, 0.6);
        font-weight: 500;
    }

    .stat-value {
        font-size: 18px;
        color: #fff;
        font-weight: 700;
    }

    .stat-trend {
        font-size: 11px;
        color: #22c55e;
        font-weight: 600;
    }

    /* Map Visual */
    .dashboard-map {
        position: relative;
        height: 180px;
        background: rgba(13, 148, 136, 0.05);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .map-pin-marker {
        width: 45px;
        height: 45px;
        background: #0d9488;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 20px;
        box-shadow: 0 0 0 10px rgba(13, 148, 136, 0.2), 0 0 0 20px rgba(13, 148, 136, 0.1);
        animation: bounceMarker 2.5s infinite ease-in-out;
        position: relative;
        z-index: 3;
    }

    @keyframes bounceMarker {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-12px); }
    }

    .map-route-line {
        position: absolute;
        width: 70%;
        height: 2px;
        background: linear-gradient(to right, transparent, rgba(13, 148, 136, 0.6), transparent);
        top: 50%;
        left: 15%;
        opacity: 0.4;
    }

    .map-grid {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: 
            linear-gradient(rgba(13, 148, 136, 0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(13, 148, 136, 0.03) 1px, transparent 1px);
        background-size: 30px 30px;
        opacity: 0.5;
    }

    /* Feature Cards Grid Below Hero */
    .smart-features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 25px;
        margin-top: 80px;
    }

    .smart-feature-card {
        background: #fff;
        padding: 35px 30px;
        border-radius: 16px;
        border: 1px solid #e5e7eb;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .smart-feature-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: #0d9488;
        transform: scaleY(0);
        transition: transform 0.3s ease;
    }

    .smart-feature-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        border-color: #0d9488;
    }

    .smart-feature-card:hover::before {
        transform: scaleY(1);
    }

    .feature-card-icon {
        width: 60px;
        height: 60px;
        background: rgba(13, 148, 136, 0.1);
        color: #0d9488;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        margin-bottom: 20px;
        transition: all 0.3s ease;
    }

    .smart-feature-card:hover .feature-card-icon {
        background: #0d9488;
        color: #fff;
        transform: scale(1.05);
    }

    .feature-card-title {
        font-size: 19px;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 12px;
        font-family: 'Barlow', sans-serif;
    }

    .feature-card-desc {
        font-size: 14px;
        line-height: 1.7;
        color: #64748b;
        margin-bottom: 18px;
    }

    .feature-card-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #0d9488;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .feature-card-link:hover {
        color: #0f766e;
        gap: 12px;
    }

    .feature-card-link i {
        font-size: 12px;
        transition: transform 0.3s ease;
    }

    .feature-card-link:hover i {
        transform: translateX(4px);
    }

    /* Responsive */
    @media (max-width: 991px) {
        .smart-hero-title {
            font-size: 38px;
        }

        .smart-hero-buttons {
            justify-content: center;
        }

        .smart-hero-content {
            text-align: center;
            margin-bottom: 60px;
        }

        .smart-hero-subtitle {
            margin-left: auto;
            margin-right: auto;
        }

        .smart-trust-badge {
            display: flex;
            flex-direction: column;
            text-align: center;
        }

        .dashboard-stats-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 767px) {
        .smart-hero-title {
            font-size: 32px;
        }

        .smart-hero-buttons {
            flex-direction: column;
            width: 100%;
        }

        .btn-smart-primary,
        .btn-smart-secondary {
            width: 100%;
            justify-content: center;
        }

        .smart-features-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<section class="smart-mobility-section">
    <div class="container">
        <!-- Hero Content Row -->
        <div class="row align-items-center mb-5">
            <!-- LEFT: Content -->
            <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right">
                <div class="smart-hero-content">
                    <!-- Badge -->
                    <div class="smart-hero-badge">
                        <i class="fas fa-bolt"></i>
                        <span>AI-Powered Fleet Management</span>
                    </div>

                    <!-- Title -->
                    <h1 class="smart-hero-title">
                        Driving the Future of <span class="highlight">Smart Mobility</span>
                    </h1>

                    <!-- Subtitle -->
                    <p class="smart-hero-subtitle">
                        Intelligent technology and real-time insights to help you manage vehicles efficiently, reduce costs, and drive smarter decisions.
                    </p>

                    <!-- CTA Buttons -->
                    <div class="smart-hero-buttons">
                        <a href="<?php echo e(route('company.login', ['company_name' => $company_name])); ?>" class="btn-smart-primary">
                            <span>Get Started</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                        <a href="#features" class="btn-smart-secondary">
                            <i class="fas fa-play"></i>
                            <span>View Live Demo</span>
                        </a>
                    </div>

                    <!-- Trust Badge -->
                    <div class="smart-trust-badge" data-aos="fade-up" data-aos-delay="200">
                        <div class="trust-icon-wrapper">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="trust-details">
                            <div class="trust-title">Trusted by 10,000+ Fleet Operators Worldwide</div>
                            <div class="trust-rating-wrapper">
                                <div class="trust-avatars">
                                    <span class="trust-avatar">👤</span>
                                    <span class="trust-avatar">👤</span>
                                    <span class="trust-avatar">👤</span>
                                    <span class="trust-avatar-more">+10K</span>
                                </div>
                                <div class="trust-stars-group">
                                    <span class="trust-rating-text">4.9/5 Customer Rating</span>
                                    <div class="trust-stars">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT: Dashboard Mockup -->
            <div class="col-lg-6" data-aos="fade-left">
                <div class="smart-dashboard-wrapper">
                    <div class="smart-dashboard-card">
                        <!-- Header -->
                        <div class="dashboard-header">
                            <h4 class="dashboard-title">Live Tracking</h4>
                            <div class="live-badge">
                                <span class="pulse-dot"></span>
                                <span>MH 12 AB 1234 • 45 km/h</span>
                            </div>
                        </div>

                        <!-- Stats Grid -->
                        <div class="dashboard-stats-grid">
                            <div class="stat-card">
                                <div class="stat-icon-box fuel">
                                    <i class="fas fa-gas-pump"></i>
                                </div>
                                <div class="stat-info">
                                    <span class="stat-label">Fuel Efficiency</span>
                                    <span class="stat-value">18.6 <small style="font-size: 13px; font-weight: 500;">km/l</small></span>
                                    <span class="stat-trend">↑ 6.2%</span>
                                </div>
                            </div>

                            <div class="stat-card">
                                <div class="stat-icon-box health">
                                    <i class="fas fa-heart-pulse"></i>
                                </div>
                                <div class="stat-info">
                                    <span class="stat-label">Vehicle Health</span>
                                    <span class="stat-value">92% <small style="font-size: 13px; font-weight: 500;">Healthy</small></span>
                                    <span class="stat-trend">Excellent</span>
                                </div>
                            </div>
                        </div>

                        <!-- Map Visual -->
                        <div class="dashboard-map">
                            <div class="map-grid"></div>
                            <div class="map-route-line"></div>
                            <div class="map-pin-marker">
                                <i class="fas fa-location-dot"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Feature Cards Grid -->
        <div class="smart-features-grid">
            <!-- AI Triage -->
            <div class="smart-feature-card" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-card-icon">
                    <i class="fas fa-brain"></i>
                </div>
                <h4 class="feature-card-title">AI Triage</h4>
                <p class="feature-card-desc">
                    Intelligent vehicle health monitoring and predictive issue detection.
                </p>
                <a href="#" class="feature-card-link">
                    <span>Learn More</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <!-- Secure Fleet -->
            <div class="smart-feature-card" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-card-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h4 class="feature-card-title">Secure Fleet</h4>
                <p class="feature-card-desc">
                    Enterprise-grade security for your entire vehicle network.
                </p>
                <a href="#" class="feature-card-link">
                    <span>Learn More</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <!-- GPS Control -->
            <div class="smart-feature-card" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-card-icon">
                    <i class="fas fa-location-dot"></i>
                </div>
                <h4 class="feature-card-title">GPS Control</h4>
                <p class="feature-card-desc">
                    Real-time GPS tracking and geo-fencing for complete visibility.
                </p>
                <a href="#" class="feature-card-link">
                    <span>Learn More</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <!-- Live Tracking -->
            <div class="smart-feature-card" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-card-icon">
                    <i class="fas fa-wifi"></i>
                </div>
                <h4 class="feature-card-title">Live Tracking</h4>
                <p class="feature-card-desc">
                    Track vehicles in real-time and optimize routes efficiently.
                </p>
                <a href="#" class="feature-card-link">
                    <span>Learn More</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <!-- Analytics -->
            <div class="smart-feature-card" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-card-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h4 class="feature-card-title">Analytics</h4>
                <p class="feature-card-desc">
                    Powerful analytics and reports to drive better decisions.
                </p>
                <a href="#" class="feature-card-link">
                    <span>Learn More</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <!-- 24/7 Support -->
            <div class="smart-feature-card" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-card-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h4 class="feature-card-title">24/7 Support</h4>
                <p class="feature-card-desc">
                    Dedicated support team available around the clock.
                </p>
                <a href="#" class="feature-card-link">
                    <span>Learn More</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>
<?php /**PATH C:\Users\user\Desktop\complaints\Vehicle Management System\Vehicle Management System\Vehicle Management System\resources\views/user/partials/smart-mobility-section.blade.php ENDPATH**/ ?>