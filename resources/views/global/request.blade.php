@extends('layouts.app')

@section('content')

<style>
    /* Premium Request Page Styling */
    .request-page-wrapper {
        min-height: 100vh;
        background: #f8f9fa;
        display: flex;
        align-items: center;
        padding: 50px 0;
        position: relative;
        overflow: hidden;
    }
    
    .request-bg-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: url('{{ $setting->carousel_bg_1 ? asset('uploads/Setting/'.$setting->carousel_bg_1) : asset('img/carousel-bg-1.jpg') }}') center center no-repeat;
        background-size: cover;
        opacity: 0.1;
        z-index: 1;
        filter: grayscale(100%);
    }
    
    .request-container {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 15px;
    }
    
    .request-split-layout {
        display: flex;
        box-shadow: 0 30px 60px rgba(0,0,0,0.1);
        border-radius: 20px;
        overflow: hidden;
        background: #fff;
    }
    
    /* Left Side - Info Panel */
    .request-info-panel {
        flex: 1;
        background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.85)), url('{{ asset("img/white-van-driving-through-city-streets-moving-delivery-concept_191555-7894.jpg") }}');
        background-size: cover;
        background-position: center;
        padding: 60px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
        color: #fff;
    }
    
    .request-info-panel::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 6px;
        background: linear-gradient(90deg, var(--primary) 0%, transparent 100%);
    }
    
    .info-brand {
        margin-bottom: 40px;
        animation: fadeInDown 0.8s ease-out;
    }
    
    .info-brand h6 {
        color: var(--primary);
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 10px;
        font-size: 14px;
    }
    
    .info-brand h1 {
        font-size: 42px;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 20px;
    }
    
    .info-brand p {
        font-size: 16px;
        line-height: 1.6;
    }
    
    .info-features {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .info-features li {
        display: flex;
        align-items: center;
        margin-bottom: 25px;
        animation: fadeInLeft 0.8s ease-out;
    }
    
    .info-features li:nth-child(2) { animation-delay: 0.1s; }
    .info-features li:nth-child(3) { animation-delay: 0.2s; }
    
    .feature-icon-box {
        width: 50px;
        height: 50px;
        background: rgba(212, 175, 55, 0.15);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 20px;
        flex-shrink: 0;
        border: 1px solid rgba(212, 175, 55, 0.3);
    }
    
    .feature-icon-box i {
        color: var(--primary);
        font-size: 20px;
    }
    
    .feature-text h5 {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 5px;
    }
    
    .feature-text p {
        font-size: 14px;
        color: rgba(255, 255, 255, 0.6);
        margin: 0;
        line-height: 1.5;
    }
    
    /* Right Side - Form Panel */
    .request-form-panel {
        flex: 1.2;
        padding: 60px;
        background: #fff;
    }
    
    .form-header {
        margin-bottom: 30px;
    }
    
    .form-header h2 {
        font-size: 28px;
        font-weight: 800;
        color: #1a1a1a;
        margin-bottom: 10px;
    }
    
    .form-header p {
        color: #666;
        font-size: 15px;
    }

    /* Guidelines & Instructions Box */
    .guideline-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-left: 5px solid #275449;
        border-radius: 14px;
        padding: 18px 20px;
        margin-bottom: 26px;
    }

    .guideline-box-title {
        font-size: 14px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #0f172a;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .guideline-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .guideline-list li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 13.5px;
        color: #334155;
        line-height: 1.55;
        margin-bottom: 8px;
    }

    .guideline-list li:last-child {
        margin-bottom: 0;
    }

    .guideline-list li i {
        color: #275449;
        margin-top: 3px;
        flex-shrink: 0;
    }

    .stamp-requirement-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fcd34d;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 700;
        margin-top: 10px;
    }
    
    /* Form Elements */
    .premium-form-group {
        position: relative;
        margin-bottom: 25px;
    }
    
    .premium-label {
        font-size: 13px;
        font-weight: 700;
        color: #1a1a1a;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
        display: block;
    }
    
    .premium-input {
        width: 100%;
        padding: 15px 20px;
        font-size: 15px;
        border: 2px solid #eee;
        border-radius: 12px;
        transition: all 0.3s ease;
        background: #fdfdfd;
        color: #333;
    }
    
    .premium-input:focus {
        border-color: var(--primary);
        box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        background: #fff;
        outline: none;
    }
    
    .premium-input.invalid {
        border-color: #ef4444;
        background: #fff5f5;
    }
    
    .file-upload-box {
        border: 2px dashed #ddd;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        transition: all 0.3s ease;
        position: relative;
        cursor: pointer;
    }
    
    .file-upload-box:hover {
        border-color: var(--primary);
        background: rgba(212, 175, 55, 0.05);
    }
    
    .file-upload-box input[type="file"] {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }
    
    .submit-btn-modern {
        width: 100%;
        padding: 18px;
        background: #000;
        color: #fff;
        font-weight: 700;
        font-size: 16px;
        border: none;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 10px;
    }
    
    .submit-btn-modern:hover {
        background: var(--primary);
        transform: translateY(-2px);
        box-shadow: 0 15px 30px rgba(212, 175, 55, 0.3);
    }
    
    .validation-error {
        color: #ef4444;
        font-size: 12px;
        margin-top: 6px;
        font-weight: 500;
        display: none;
        animation: fadeIn 0.3s ease-out;
    }
    
    .loader-status {
        color: var(--primary);
        font-size: 12px;
        margin-top: 5px;
        display: none;
        font-weight: 500;
    }
    
    /* Animations */
    @keyframes fadeInDown {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes fadeInLeft {
        from { opacity: 0; transform: translateX(-20px); }
        to { opacity: 1; transform: translateX(0); }
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(5px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    /* Responsive */
    @media (max-width: 991px) {
        .request-split-layout {
            flex-direction: column;
        }
        .request-info-panel {
            padding: 40px;
        }
        .request-form-panel {
            padding: 40px;
        }
        .info-brand h1 {
            font-size: 32px;
        }
    }
</style>

<div class="request-page-wrapper">
    <div class="request-bg-overlay"></div>
    
    <div class="request-container">
        <div class="request-split-layout fadeInUp" data-wow-delay="0.1s">
            <!-- Left Info Panel -->
            <div class="request-info-panel">
                <div class="info-brand">
                    <h6>{{ strtoupper($setting->siteTitle ?? 'AdminFleet') }}</h6>
                    <h1>
                        @if(app()->getLocale() == 'am')
                            የተሽከርካሪ አስተዳደር ስርዓት <br> ወደ አውታረመረብ ይቀላቀሉ
                        @else
                            VEHICLE MANAGEMENT SYSTEM <br> Join The Network
                        @endif
                    </h1>
                    <p class="text-white-50">
                        @if(app()->getLocale() == 'am')
                            {{ $setting->SiteMoto_am ?? 'የቢሮዎን የተሽከርካሪ አስተዳደር ዲጂታል ለማድረግ ጉዞዎን ዛሬ ይጀምሩ።' }}
                        @else
                            {{ $setting->SiteMoto ?? 'Start your journey towards digitalizing your bureau\'s fleet management today.' }}
                        @endif
                    </p>
                </div>
                
                <ul class="info-features">
                    <li>
                        <div class="feature-icon-box">
                            <i class="fa fa-shield-alt"></i>
                        </div>
                        <div class="feature-text">
                            <h5>{{ app()->getLocale() == 'am' ? 'ደህንነቱ የተጠበቀ ማረጋገጫ' : 'Secure Verification' }}</h5>
                            <p>{{ app()->getLocale() == 'am' ? 'የመድረክ ደህንነት እና ታማኝነት ለማረጋገጥ እያንዳንዱን ጥያቄ በእጅ እንረጋገጣለን።' : 'We verify every request manually to ensure platform security and integrity.' }}</p>
                        </div>
                    </li>
                    <li>
                        <div class="feature-icon-box">
                            <i class="fa fa-bolt"></i>
                        </div>
                        <div class="feature-text">
                            <h5>{{ app()->getLocale() == 'am' ? 'ፈጣን ሂደት' : 'Fast Processing' }}</h5>
                            <p>{{ app()->getLocale() == 'am' ? 'ጥያቄዎች በተለምዶ በ2-3 የስራ ሰዓት ውስጥ ይገመገማሉ እና ይፀድቃሉ።' : 'Requests are typically reviewed and approved within 2-3 business hours.' }}</p>
                        </div>
                    </li>
                    <li>
                        <div class="feature-icon-box">
                            <i class="fa fa-chart-line"></i>
                        </div>
                        <div class="feature-text">
                            <h5>{{ app()->getLocale() == 'am' ? 'ፈጣን መዳረሻ' : 'Instant Access' }}</h5>
                            <p>{{ app()->getLocale() == 'am' ? 'ከፀደቀ በኋላ፣ ወዲያውኑ ወደ ሙሉ መድረክ ባህሪዎች መዳረሻ ያገኛሉ።' : 'Once approved, you\'ll get immediate access to the full platform features.' }}</p>
                        </div>
                    </li>
                </ul>
            </div>
            
            <!-- Right Form Panel -->
            <div class="request-form-panel">
                <div class="form-header">
                    <h2>{{ app()->getLocale() == 'am' ? 'ጥያቄ ያስገቡ' : 'Submit Request' }}</h2>
                    <p>{{ app()->getLocale() == 'am' ? 'ለድርጅትዎ መዳረሻ ለመጠየቅ ከዚህ በታች ያለውን ቅጽ ይሙሉ።' : 'Fill out the form below to request access for your organization.' }}</p>
                </div>

                <!-- Guidelines & Approval Instructions -->
                <div class="guideline-box" id="submissionGuidelines">
                    <div class="guideline-box-title">
                        <i class="fa fa-clipboard-check text-success"></i>
                        {{ app()->getLocale() == 'am' ? 'ከማስገባትዎ በፊት መመሪያዎች እና የማጽደቂያ መስፈርቶች' : 'Submission Guidelines & Approval Instructions' }}
                    </div>
                    <ul class="guideline-list">
                        @if(app()->getLocale() == 'am')
                            <li><i class="fa fa-stamp"></i><span><strong>ኦፊሴላዊ ማኅተም ያለው PDF ደብዳቤ፡</strong> የሚሰቀለው የፈቃድ ሰነድ (.pdf) የተቋሙን <strong>ኦፊሴላዊ ማኅተም</strong> እና <strong>የተፈቀደለት ኃላፊ ፊርማ</strong> የያዘ መሆን አለበት። ማኅተም የሌለው ሰነድ አይፀድቅም።</span></li>
                            <li><i class="fa fa-file-pdf"></i><span><strong>የፋይል ዓይነት እና ግልጽነት፡</strong> ግልጽና የሚነበብ <strong>.pdf</strong> ፋይል ብቻ ይስቀሉ። ማኅተሙና የቢሮው ስም በግልጽ መታየት አለባቸው።</span></li>
                            <li><i class="fa fa-envelope-open-text"></i><span><strong>ትክክለኛ የቢሮ መረጃ፡</strong> ያስገቡት የድርጅት ስም፣ ኦፊሴላዊ ኢሜይል እና የአስተዳዳሪ ስም ከማኅተሙ ደብዳቤ ጋር መመሳሰል አለባቸው።</span></li>
                            <li><i class="fa fa-check-double"></i><span><strong>የማጽደቅ ሂደት፡</strong> ጥያቄዎ በዋናው አስተዳዳሪ ከተረጋገጠ በኋላ የመግቢያ መለያ እና የይለፍ ቃል ወደ ኦፊሴላዊ ኢሜይልዎ ይላካል።</span></li>
                        @else
                            <li><i class="fa fa-stamp"></i><span><strong>Official Stamp &amp; Signature Required:</strong> Your authorization PDF letter <strong>must contain your bureau's official stamp/seal</strong> and an <strong>authorized signature</strong> on official letterhead. Applications without an official stamp will not be approved.</span></li>
                            <li><i class="fa fa-file-pdf"></i><span><strong>Legible PDF Format Only:</strong> Upload a clear, readable <strong>.pdf</strong> scan where the stamp, letterhead, and approval text are clearly visible.</span></li>
                            <li><i class="fa fa-envelope-open-text"></i><span><strong>Matching Official Details:</strong> Organization Name, Official Email (used to receive login credentials), and Admin Full Name must match the stamped authorization letter.</span></li>
                            <li><i class="fa fa-check-double"></i><span><strong>Approval &amp; Account Delivery:</strong> After verification by the Super Admin, your bureau account will be activated and login credentials sent to your email.</span></li>
                        @endif
                    </ul>
                </div>

                @if(session('success'))
                    <div class="alert alert-success border-0 rounded-3 mb-4 p-3 d-flex align-items-center bg-success text-white">
                        <i class="fa fa-check-circle fa-2x me-3"></i>
                        <div>
                            <h6 class="mb-0 fw-bold">{{ app()->getLocale() == 'am' ? 'ጥያቄ በተሳካ ሁኔታ ተልኳል!' : 'Request Sent Successfully!' }}</h6>
                            <small>{{ session('success') }}</small>
                        </div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger border-0 rounded-3 mb-4 bg-danger text-white">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('request.store') }}" enctype="multipart/form-data" id="adminRequestForm">
                    @csrf

                    <div class="premium-form-group">
                        <label class="premium-label">{{ app()->getLocale() == 'am' ? 'የድርጅት ስም' : 'Organization Name' }}</label>
                        <input type="text" name="company_name" id="company_name" class="premium-input" placeholder="{{ app()->getLocale() == 'am' ? 'ሙሉ የድርጅት ስም ያስገቡ' : 'Enter full organization name' }}" required>
                        <span id="company_name_error" class="validation-error">{{ app()->getLocale() == 'am' ? 'የድርጅት ስም ከኢሜይል ጋር ተመሳሳይ መሆን አይችልም' : 'Company name cannot be the same as the email' }}</span>
                        <span id="company_unique_error" class="validation-error">{{ app()->getLocale() == 'am' ? 'ይህ የድርጅት ስም ቀድሞውኑ ተጠይቋል' : 'This company name is already requested' }}</span>
                        <span id="company_registered_error" class="validation-error">{{ app()->getLocale() == 'am' ? 'ይህ ኩባንያ ቀድሞውኑ ተመዝግቧል' : 'This company is already registered' }}</span>
                        <div id="checking_loader" class="loader-status">
                            <i class="fa fa-spinner fa-spin me-1"></i> {{ app()->getLocale() == 'am' ? 'መገኘት በማረጋገጥ ላይ...' : 'Checking availability...' }}
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="premium-form-group">
                                <label class="premium-label">{{ app()->getLocale() == 'am' ? 'ኦፊሴላዊ ኢሜይል' : 'Official Email' }}</label>
                                <input type="email" name="company_email" id="company_email" class="premium-input" placeholder="admin@example.com" required>
                                <span id="company_email_error" class="validation-error">{{ app()->getLocale() == 'am' ? 'ልክ ያልሆነ የኢሜይል አድራሻ' : 'Invalid email address' }}</span>
                                <span id="email_unique_error" class="validation-error">{{ app()->getLocale() == 'am' ? 'ኢሜይል ቀድሞውኑ ተጠይቋል' : 'Email already requested' }}</span>
                                <span id="email_registered_error" class="validation-error">{{ app()->getLocale() == 'am' ? 'ኢሜይል ቀድሞውኑ ተመዝግቧል' : 'Email already registered' }}</span>
                                <div id="email_checking_loader" class="loader-status">
                                    <i class="fa fa-spinner fa-spin me-1"></i> {{ app()->getLocale() == 'am' ? 'መገኘት በማረጋገጥ ላይ...' : 'Checking availability...' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="premium-form-group">
                                <label class="premium-label">{{ app()->getLocale() == 'am' ? 'የአስተዳዳሪ ስም' : 'Admin Name' }}</label>
                                <input type="text" name="admin_name" id="admin_name" class="premium-input" placeholder="{{ app()->getLocale() == 'am' ? 'ሙሉ ስም' : 'Full Name' }}" required pattern="[a-zA-Z\s]+" title="{{ app()->getLocale() == 'am' ? 'ፊደላት እና ክፍተቶች ብቻ ይፈቀዳሉ' : 'Only letters and spaces are allowed' }}">
                                <span id="admin_name_error" class="validation-error">{{ app()->getLocale() == 'am' ? 'ፊደላት እና ክፍተቶች ብቻ ይፈቀዳሉ' : 'Only letters and spaces are allowed' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="premium-form-group">
                        <label class="premium-label">{{ app()->getLocale() == 'am' ? 'የፈቃድ ሰነድ PDF' : 'Authorization PDF' }}</label>
                        <div class="file-upload-box">
                            <input type="file" name="auth_document" id="auth_document" accept=".pdf" required onchange="updateFileName(this)">
                            <i class="fa fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                            <h6 id="file-label" class="mb-0 text-muted">{{ app()->getLocale() == 'am' ? 'የፈቃድ ሰነድ ለመስቀል ጠቅ ያድርጉ' : 'Click to upload authorization document' }}</h6>
                            <small class="text-muted text-xs d-block">{{ app()->getLocale() == 'am' ? '.pdf ፋይሎች ብቻ ይፈቀዳሉ' : 'Only .pdf files allowed' }}</small>
                            <span class="stamp-requirement-badge">
                                <i class="fa fa-stamp"></i>
                                {{ app()->getLocale() == 'am' ? 'ኦፊሴላዊ ማኅተምና ፊርማ ያለው PDF ያስፈልጋል' : 'Must include official bureau stamp & signature to approve' }}
                            </span>
                        </div>
                    </div>

                    <button type="submit" id="submitBtn" class="submit-btn-modern">
                        <span>{{ app()->getLocale() == 'am' ? 'ጥያቄ ያስገቡ' : 'SUBMIT REQUEST' }}</span>
                        <i class="fa fa-arrow-right ms-2"></i>
                    </button>
                    
                    <p class="text-center mt-3 text-muted small" style="font-size: 13px;">
                        {{ app()->getLocale() == 'am' ? 'በደህንነቱ የተጠበቀ SSL ምስጠራ የተጠበቀ። መረጃዎ ደህንነቱ የተጠበቀ ነው።' : 'Protected by secure SSL encryption. Your data is safe.' }}
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function updateFileName(input) {
        if (input.files && input.files[0]) {
            document.getElementById('file-label').textContent = input.files[0].name;
            document.getElementById('file-label').style.color = '#000';
            document.getElementById('file-label').style.fontWeight = 'bold';
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        // [Existing validation script logic remains the same, adjusted for new classes]
        const form = document.getElementById('adminRequestForm');
        const companyName = document.getElementById('company_name');
        const companyEmail = document.getElementById('company_email');
        const adminName = document.getElementById('admin_name');
        const submitBtn = document.getElementById('submitBtn');

        let nameIsUnique = true;
        let emailIsUnique = true;
        let debounceTimer;
        let emailDebounceTimer;

        function debounce(func, delay) {
            return function() {
                const context = this;
                const args = arguments;
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => func.apply(context, args), delay);
            };
        }

        async function checkNameUniqueness() {
            const name = companyName.value.trim();
            
            if (name.length < 2) {
                nameIsUnique = true;
                hideError(companyName, 'company_unique_error');
                hideError(companyName, 'company_registered_error');
                validate();
                return;
            }

            const loader = document.getElementById('checking_loader');
            if (loader) loader.style.display = 'block';

            try {
                const response = await fetch("{{ route('request.check_name') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ company_name: name })
                });
                
                if (!response.ok) throw new Error('Network response was not ok');
                
                const data = await response.json();
                nameIsUnique = !data.exists;
                
                hideError(companyName, 'company_unique_error');
                hideError(companyName, 'company_registered_error');

                if (!nameIsUnique) {
                    if (data.reason === 'already_registered') {
                        showError(companyName, 'company_registered_error');
                    } else {
                        showError(companyName, 'company_unique_error');
                    }
                }
                validate();
            } catch (error) {
                console.error('Error checking name:', error);
                nameIsUnique = true; 
                validate();
            } finally {
                if (loader) loader.style.display = 'none';
            }
        }

        async function checkEmailUniqueness() {
            const email = companyEmail.value.trim();
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            if (email.length < 5 || !emailRegex.test(email)) {
                emailIsUnique = true;
                hideError(companyEmail, 'email_unique_error');
                hideError(companyEmail, 'email_registered_error');
                validate();
                return;
            }

            const loader = document.getElementById('email_checking_loader');
            if (loader) loader.style.display = 'block';

            try {
                const response = await fetch("{{ route('request.check_email') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ company_email: email })
                });
                
                if (!response.ok) throw new Error('Network response was not ok');
                
                const data = await response.json();
                emailIsUnique = !data.exists;
                
                hideError(companyEmail, 'email_unique_error');
                hideError(companyEmail, 'email_registered_error');

                if (!emailIsUnique) {
                    if (data.reason === 'already_registered') {
                        showError(companyEmail, 'email_registered_error');
                    } else {
                        showError(companyEmail, 'email_unique_error');
                    }
                }
                validate();
            } catch (error) {
                console.error('Error checking email:', error);
                emailIsUnique = true; 
                validate();
            } finally {
                if (loader) loader.style.display = 'none';
            }
        }

        function validate() {
            let hasCustomErrors = false;

            const nameVal = companyName.value.trim().toLowerCase();
            const emailVal = companyEmail.value.trim().toLowerCase();
            
            if (nameVal === emailVal && nameVal !== '') {
                showError(companyName, 'company_name_error');
                hasCustomErrors = true;
            } else {
                hideError(companyName, 'company_name_error');
            }

            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (emailVal !== '' && !emailRegex.test(emailVal)) {
                showError(companyEmail, 'company_email_error');
                hasCustomErrors = true;
            } else {
                hideError(companyEmail, 'company_email_error');
            }

            const adminVal = adminName.value.trim();
            const nameRegex = /^[a-zA-Z\s]+$/;
            if (adminVal !== '' && !nameRegex.test(adminVal)) {
                showError(adminName, 'admin_name_error');
                hasCustomErrors = true;
            } else {
                hideError(adminName, 'admin_name_error');
            }

            const hasErrors = hasCustomErrors || !nameIsUnique || !emailIsUnique;
            submitBtn.style.opacity = hasErrors ? '0.7' : '1';
            submitBtn.style.cursor = hasErrors ? 'not-allowed' : 'pointer';
            return !hasErrors;
        }

        function showError(input, errorId) {
            input.classList.add('invalid');
            const errorEl = document.getElementById(errorId);
            if (errorEl) errorEl.style.display = 'block';
        }

        function hideError(input, errorId) {
            input.classList.remove('invalid');
            const errorEl = document.getElementById(errorId);
            if (errorEl) errorEl.style.display = 'none';
        }

        form.addEventListener('submit', function(e) {
            const isLocalValid = validate();
            
            if (!isLocalValid || !nameIsUnique || !emailIsUnique) {
                e.preventDefault();
                const firstError = document.querySelector('.invalid');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstError.focus();
                }
                return false;
            }
            
            submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin me-2"></i> SUBMITTING...';
            submitBtn.style.pointerEvents = 'none';
        });

        adminName.addEventListener('input', validate);

        companyEmail.addEventListener('input', () => {
            emailIsUnique = true; 
            hideError(companyEmail, 'email_unique_error');
            hideError(companyEmail, 'email_registered_error');
            validate(); 
            clearTimeout(emailDebounceTimer);
            emailDebounceTimer = setTimeout(checkEmailUniqueness, 400);
        });

        companyName.addEventListener('input', () => {
            nameIsUnique = true; 
            hideError(companyName, 'company_unique_error');
            hideError(companyName, 'company_registered_error');
            validate(); 
            debounce(checkNameUniqueness, 400)(); 
        });

        validate();
    });
</script>

@endsection
