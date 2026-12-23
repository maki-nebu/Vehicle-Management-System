{{-- Language Switcher Dropdown --}}
@php
    $currentLocale = app()->getLocale();
@endphp
<li class="nav-item dropdown lang-dropdown">
    <a href="javascript:void(0);" class="nav-link" title="{{ __('message.lang') }}" onclick="toggleLangDropdown(event)">
        <i class="fa fa-globe" style="font-size: 22px;"></i>
    </a>
    <ul class="dropdown-menu lang-menu">
        <li class="lang-header">{{ __('message.lang') }}</li>
        <li>
            <a href="{{ route('locale.switch', 'en') }}#preserve-scroll" class="lang-option {{ $currentLocale == 'en' ? 'active' : '' }}" onclick="preserveScroll(event, '{{ route('locale.switch', 'en') }}')">
                <span class="lang-flag">🇺🇸</span>
                <span class="lang-name">{{ __('message.eng') }}</span>
                @if($currentLocale == 'en')
                <i class="fa fa-check lang-check"></i>
                @endif
            </a>
        </li>
        <li>
            <a href="{{ route('locale.switch', 'am') }}#preserve-scroll" class="lang-option {{ $currentLocale == 'am' ? 'active' : '' }}" onclick="preserveScroll(event, '{{ route('locale.switch', 'am') }}')">
                <span class="lang-flag">🇪🇹</span>
                <span class="lang-name">{{ __('message.am') }}</span>
                @if($currentLocale == 'am')
                <i class="fa fa-check lang-check"></i>
                @endif
            </a>
        </li>
    </ul>
</li>

<style>
/* Unique Glassmorphism Language Switcher */
.lang-dropdown { 
    position: relative; 
}

/* Globe Icon - Subtle Rotation on Hover */
.lang-dropdown .nav-link i.fa-globe {
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    color: #fff; /* Assumes dark navbar, adjust if needed */
    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
}

.lang-dropdown .nav-link:hover i.fa-globe {
    transform: rotate(180deg) scale(1.1);
    color: var(--primary);
    filter: drop-shadow(0 0 8px var(--primary));
}

/* Dropdown Menu - Frosted Glass Glassmorphism */
.lang-menu {
    display: none;
    position: absolute;
    top: 100%;
    right: -10px;
    min-width: 200px;
    padding: 10px;
    margin-top: 15px;
    border-radius: 16px;
    /* Glass Effect */
    background: rgba(20, 20, 20, 0.85);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
    z-index: 1000;
    list-style: none;
}

/* Dropdown Arrow/Triangle */
.lang-menu::before {
    content: '';
    position: absolute;
    top: -6px;
    right: 20px;
    width: 12px;
    height: 12px;
    background: rgba(20, 20, 20, 0.85);
    transform: rotate(45deg);
    border-left: 1px solid rgba(255, 255, 255, 0.1);
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}

/* Show dropdown animation */
.lang-dropdown.open .lang-menu {
    display: block;
    animation: glassFadeIn 0.3s ease forwards;
}

@keyframes glassFadeIn {
    from { 
        opacity: 0; 
        transform: translateY(-10px) scale(0.95); 
    }
    to { 
        opacity: 1; 
        transform: translateY(0) scale(1); 
    }
}

.lang-header {
    display: none; /* Hidden for cleaner look, or style if desired */
}

/* Language Option Item */
.lang-option {
    display: flex !important;
    align-items: center;
    padding: 12px 16px !important;
    margin-bottom: 5px;
    border-radius: 12px;
    text-decoration: none;
    transition: all 0.3s ease;
    border: 1px solid transparent;
    background: transparent;
}

.lang-option:last-child {
    margin-bottom: 0;
}

/* Hover State */
.lang-option:hover {
    background: rgba(255, 255, 255, 0.08);
    border-color: rgba(255, 255, 255, 0.1);
    transform: translateX(5px);
}

/* Active State - Neumorphic highlighted */
.lang-option.active {
    background: linear-gradient(135deg, rgba(212, 175, 55, 0.2) 0%, rgba(212, 175, 55, 0.05) 100%);
    border: 1px solid rgba(212, 175, 55, 0.3);
}

.lang-flag {
    font-size: 20px;
    margin-right: 15px;
    filter: drop-shadow(0 2px 3px rgba(0,0,0,0.3));
    transition: transform 0.3s ease;
}

.lang-option:hover .lang-flag {
    transform: scale(1.1);
}

.lang-name {
    flex: 1;
    font-size: 14px;
    font-weight: 600;
    color: rgba(255, 255, 255, 0.8);
    letter-spacing: 0.5px;
    transition: color 0.3s;
}

.lang-option:hover .lang-name,
.lang-option.active .lang-name {
    color: #fff;
}

/* Custom Check Indicator (Glowing Dot) */
.lang-check {
    display: none; /* Hide default check */
}

.lang-option.active::after {
    content: '';
    width: 8px;
    height: 8px;
    background: var(--primary);
    border-radius: 50%;
    box-shadow: 0 0 10px var(--primary);
    animation: pulseDot 2s infinite;
}

@keyframes pulseDot {
    0% { box-shadow: 0 0 0 0 rgba(212, 175, 55, 0.7); }
    70% { box-shadow: 0 0 0 6px rgba(212, 175, 55, 0); }
    100% { box-shadow: 0 0 0 0 rgba(212, 175, 55, 0); }
}

/* Remove default list styles inside dropdown */
.lang-menu li {
    list-style: none;
}
</style>

<script>
// Preserve scroll position when switching language
function preserveScroll(event, url) {
    event.preventDefault();
    // Save current scroll position
    sessionStorage.setItem('scrollPosition', window.scrollY);
    // Navigate to language switch URL
    window.location.href = url;
}

// Restore scroll position after page load
window.addEventListener('load', function() {
    const scrollPos = sessionStorage.getItem('scrollPosition');
    if (scrollPos) {
        window.scrollTo(0, parseInt(scrollPos));
        sessionStorage.removeItem('scrollPosition');
    }
});

// Toggle language dropdown
function toggleLangDropdown(event) {
    event.preventDefault();
    event.stopPropagation();
    
    const dropdown = event.target.closest('.lang-dropdown');
    
    // Close any other open dropdowns
    document.querySelectorAll('.lang-dropdown.open').forEach(function(el) {
        if (el !== dropdown) {
            el.classList.remove('open');
        }
    });
    
    // Toggle current dropdown
    dropdown.classList.toggle('open');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    if (!event.target.closest('.lang-dropdown')) {
        document.querySelectorAll('.lang-dropdown.open').forEach(function(el) {
            el.classList.remove('open');
        });
    }
});
</script>

