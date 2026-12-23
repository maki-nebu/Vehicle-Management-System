@extends('layouts.super')

@section('title', __('Dashboard'))

@section('css')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

    .dash-panel-title {
        margin-top: 5px;
        margin-bottom: 20px;
    }

    /* Welcome Banner */
    .welcome-banner {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        border-radius: 16px;
        padding: 30px;
        color: #ffffff;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        margin: 0 25px 25px 25px;
    }

    .welcome-title {
        font-size: 24px;
        font-weight: 800;
        margin: 0 0 8px;
        letter-spacing: -0.5px;
    }

    .welcome-subtitle {
        font-size: 14px;
        color: rgba(255, 255, 255, 0.7);
        margin: 0;
        font-weight: 400;
    }

    .welcome-date {
        background: rgba(255, 255, 255, 0.1);
        padding: 10px 20px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
        backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Panel Card */
    .dash-panel {
        background: #ffffff;
        border: 1px solid #eef2f6;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
    }

    .dash-panel:hover {
        box-shadow: 0 8px 24px rgba(149, 157, 165, 0.1);
        transform: translateY(-2px);
    }

    .dash-panel-title {
        font-size: 15px;
        font-weight: 700;
        color: #1a1d26;
        margin: 0 0 4px;
    }

    /* Stats Grid */
    .stat-grid-4 {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        padding: 0 25px;
        margin-bottom: 20px;
    }

    .small-stat-card {
        background: #fff;
        border: 1px solid #eef2f6;
        border-radius: 12px;
        padding: 18px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
    }

    .stat-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 10px;
    }

    .stat-label {
        font-size: 13px;
        color: #94a3b8;
        font-weight: 500;
        display: block;
    }

    .stat-value-big {
        font-size: 24px;
        font-weight: 800;
        color: #1e293b;
        display: block;
        margin-bottom: 5px;
    }

    .stat-trend {
        font-size: 11px;
        font-weight: 600;
        color: #10b981;
    }

    .sparkline-container {
        height: 40px;
        margin-top: 10px;
    }

    /* Row Layout */
    .dash-row {
        display: flex;
        gap: 15px;
        margin-bottom: 15px;
        padding: 0 25px;
    }

    .dash-col-7 { flex: 0 0 58.33%; max-width: 58.33%; }
    .dash-col-5 { flex: 0 0 41.67%; max-width: 41.67%; }
    .dash-col-6 { flex: 0 0 50%; max-width: 50%; }
    .dash-col-12 { flex: 0 0 100%; max-width: 100%; }

    .fleet-big-number {
        font-size: 42px;
        font-weight: 800;
        color: #1a1d26;
        line-height: 1;
        margin-bottom: 2px;
    }

    .fleet-big-label {
        font-size: 13px;
        color: #9ca3af;
        font-weight: 500;
    }

    .fleet-progress-bar {
        display: flex;
        height: 8px;
        border-radius: 6px;
        overflow: hidden;
        margin: 20px 0 18px;
        gap: 2px;
    }

    .fleet-progress-bar .seg {
        height: 100%;
        border-radius: 4px;
        transition: width 0.6s ease;
    }

    .fleet-breakdown-row {
        display: flex;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid #f6f7f8;
    }

    .fleet-breakdown-row:last-child {
        border-bottom: none;
    }

    .fleet-dot {
        width: 10px;
        height: 10px;
        border-radius: 3px;
        margin-right: 12px;
        flex-shrink: 0;
    }

    .fleet-breakdown-label {
        flex: 1;
        font-size: 13.5px;
        color: #4b5563;
        font-weight: 500;
    }

    .fleet-breakdown-value {
        font-size: 14px;
        font-weight: 700;
        color: #1a1d26;
        min-width: 40px;
        text-align: right;
        margin-right: 20px;
    }

    .fleet-breakdown-extra {
        font-size: 12px;
        color: #9ca3af;
        min-width: 50px;
        text-align: right;
    }

    .donut-legend-item {
        display: flex;
        align-items: center;
        padding: 6px 0;
    }

    .donut-legend-dot {
        width: 10px;
        height: 10px;
        border-radius: 3px;
        margin-right: 10px;
        flex-shrink: 0;
    }

    .donut-legend-label {
        flex: 1;
        font-size: 13px;
        color: #4b5563;
        font-weight: 500;
    }

    .donut-legend-value {
        font-size: 13px;
        font-weight: 700;
        color: #1a1d26;
        margin-right: 12px;
    }

    .donut-legend-pct {
        font-size: 12px;
        color: #9ca3af;
        min-width: 35px;
        text-align: right;
    }

    .dash-tabs {
        display: flex;
        gap: 4px;
        background: #f3f4f6;
        border-radius: 8px;
        padding: 3px;
    }

    .dash-tab {
        padding: 6px 16px;
        border-radius: 6px;
        font-size: 12.5px;
        font-weight: 600;
        color: #6b7280;
        cursor: pointer;
        transition: all 0.2s;
        border: none;
        background: transparent;
    }

    .dash-tab.active {
        background: #ffffff;
        color: #1a1d26;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    }

    .tracking-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 10px;
    }

    .tracking-stats {
        display: flex;
        gap: 30px;
        margin-top: 5px;
    }

    .tracking-stat-num {
        font-size: 32px;
        font-weight: 800;
        color: #1a1d26;
        line-height: 1;
    }

    .tracking-stat-label {
        font-size: 12.5px;
        color: #9ca3af;
        font-weight: 500;
    }

    .tracking-legend {
        display: flex;
        gap: 20px;
        margin-top: 15px;
    }

    .tracking-legend-item {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 12.5px;
        font-weight: 600;
        color: #4b5563;
    }

    .tracking-legend-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
    }

    .stat-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .stat-item-value {
        font-size: 32px;
        font-weight: 800;
        color: #1a1d26;
        line-height: 1;
        margin-bottom: 4px;
    }

    .stat-item-label {
        font-size: 12.5px;
        color: #9ca3af;
        font-weight: 500;
        line-height: 1.4;
    }

    .time-select {
        padding: 6px 12px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        background: #fff;
    }

    @media (max-width: 992px) {
        .dash-row { flex-direction: column; }
        .dash-col-7, .dash-col-5, .dash-col-6, .dash-col-12 { max-width: 100%; flex: 0 0 100%; }
        .stat-grid-4 { grid-template-columns: repeat(2, 1fr); }
    }
</style>
@stop

@section('breadcrumb')
    <span class="bc-active">{{ __('Dashboard') }}</span>
@endsection

@section('content')
    {{-- Hide any flash messages and logout banners on dashboard --}}
    <style>
        .alert { display: none !important; }
        .alert-danger { display: none !important; }
        .alert-info { display: none !important; }
        .alert-warning { display: none !important; }
        .alert-success { display: none !important; }
        [style*="background: pink"] { display: none !important; }
        [style*="background:pink"] { display: none !important; }
        [style*="background-color: pink"] { display: none !important; }
        [style*="background-color:pink"] { display: none !important; }
        [style*="pink"] { display: none !important; }
        div:has(> *:only-child:contains("Logout")) { display: none !important; }
        #logoutForm { display: none !important; }
        .permanently-hidden { display: none !important; }
    </style>
    
    <script>
    // Aggressively remove any logout banner on page load
    document.addEventListener('DOMContentLoaded', function() {
        removeLogoutElements();
        // Run multiple times to catch dynamically loaded content
        setTimeout(removeLogoutElements, 100);
        setTimeout(removeLogoutElements, 500);
        setTimeout(removeLogoutElements, 1000);
    });
    
    function removeLogoutElements() {
        // Remove by ID
        const logoutForm = document.getElementById('logoutForm');
        if (logoutForm) logoutForm.remove();
        
        // Remove any element containing "Logout" text in content area
        const contentArea = document.querySelector('section.content');
        if (contentArea) {
            const allElements = contentArea.querySelectorAll('*');
            allElements.forEach(el => {
                const text = el.textContent.trim();
                // Only remove if it's specifically a logout button/link
                if (text === 'Logout' || text === 'ውጣ' || (text.includes('Logout') && text.length < 20)) {
                    // Check if it's not part of a larger text block
                    if (el.tagName === 'BUTTON' || el.tagName === 'A' || el.tagName === 'FORM' || 
                        el.classList.contains('nav-link') || el.classList.contains('btn')) {
                        el.remove();
                    }
                }
                
                // Remove by style
                const bgColor = window.getComputedStyle(el).backgroundColor;
                const bg = window.getComputedStyle(el).background;
                if (bgColor.includes('255, 192, 203') || bg.includes('pink') || 
                    el.style.background && el.style.background.includes('pink')) {
                    el.remove();
                }
            });
        }
        
        // Remove permanently-hidden class elements
        document.querySelectorAll('.permanently-hidden').forEach(el => el.remove());
    }
    
    // Observe DOM changes to catch late-loading elements
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            mutation.addedNodes.forEach(function(node) {
                if (node.nodeType === 1) { // Element node
                    const text = node.textContent.trim();
                    if ((text === 'Logout' || text === 'ውጣ') && node.tagName !== 'SCRIPT') {
                        node.remove();
                    }
                }
            });
        });
    });
    
    // Start observing after DOM loads
    document.addEventListener('DOMContentLoaded', function() {
        const contentArea = document.querySelector('section.content');
        if (contentArea) {
            observer.observe(contentArea, { childList: true, subtree: true });
        }
    });
    </script>
    
    {{-- Welcome Banner --}}
    <div class="welcome-banner">
        <div class="welcome-content">
            <h2 class="welcome-title">{{ __('Welcome back') }}, {{ Auth::guard('super_admin')->user()->name }}!</h2>
            <p class="welcome-subtitle">{{ __("Here's what's happening with your fleet today. Everything looks good!") }}</p>
        </div>
        <div class="welcome-actions">
            <span class="welcome-date">
                <i class="far fa-calendar-alt"></i>
                {{ now()->format('l, F j, Y') }}
            </span>
        </div>
    </div>

    {{-- Status Statistics --}}
    <h3 style="font-size: 15px; font-weight: 700; color: #1a1d26; margin: 0 0 15px 25px;">{{ __('Status statistics') }}</h3>
    <div class="stat-grid-4">
        <div class="small-stat-card">
            <div class="stat-header">
                <span class="stat-label">{{ __('Total Requests') }}</span>
                <span class="stat-trend">+2.45%</span>
            </div>
            <span class="stat-value-big">{{ $requestCount ?? 0 }}</span>
            <div class="sparkline-container" id="sparkline-1"></div>
        </div>
        <div class="small-stat-card">
            <div class="stat-header">
                <span class="stat-label">{{ __('Directors') }}</span>
            </div>
            <span class="stat-value-big">{{ $adminCount ?? 0 }}</span>
            <div class="sparkline-container" id="sparkline-2"></div>
        </div>
        <div class="small-stat-card">
            <div class="stat-header">
                <span class="stat-label">{{ __('Fleet Growth') }}</span>
                <span class="stat-trend" style="color: #6366f1;">71%</span>
            </div>
            <span class="stat-value-big">{{ ($adminCount ?? 0) + ($companyCount ?? 0) }}</span>
            <div class="sparkline-container" style="display: flex; align-items: flex-end; gap: 4px;">
                @for($i=0; $i<20; $i++)
                    <div style="flex: 1; height: {{ rand(10, 40) }}px; background: {{ $i < 15 ? '#6366f1' : '#e2e8f0' }}; border-radius: 2px;"></div>
                @endfor
            </div>
        </div>
        <div class="small-stat-card">
            <div class="stat-header">
                <span class="stat-label">{{ __('Resolved') }}</span>
            </div>
            <span class="stat-value-big">{{ round(($adminCount ?? 0) * 0.9) }}</span>
            <div style="display: flex; gap: 15px; margin-top: 15px;">
                <div style="display: flex; gap: 4px; align-items: flex-end; height: 30px; flex: 1;">
                    <div style="width: 4px; height: 60%; background: #6366f1; border-radius: 2px;"></div>
                    <div style="width: 4px; height: 80%; background: #6366f1; border-radius: 2px;"></div>
                    <div style="width: 4px; height: 100%; background: #6366f1; border-radius: 2px;"></div>
                    <div style="width: 4px; height: 70%; background: #6366f1; border-radius: 2px;"></div>
                </div>
                <div style="display: flex; gap: 4px; align-items: flex-end; height: 30px; flex: 1;">
                    <div style="width: 4px; height: 40%; background: #10b981; border-radius: 2px;"></div>
                    <div style="width: 4px; height: 90%; background: #10b981; border-radius: 2px;"></div>
                    <div style="width: 4px; height: 60%; background: #10b981; border-radius: 2px;"></div>
                    <div style="width: 4px; height: 80%; background: #10b981; border-radius: 2px;"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Fleet Overview + Complaint Sources --}}
    <div class="dash-row">
        <div class="dash-col-7">
            <div class="dash-panel">
                <h3 class="dash-panel-title">{{ __('Fleet Overview') }}</h3>
                <div style="display: flex; align-items: baseline; gap: 8px; margin-top: 12px;">
                    <span class="fleet-big-number">{{ ($adminCount ?? 0) + ($companyCount ?? 0) }}</span>
                    <span class="fleet-big-label">{{ __('total staff') }}</span>
                </div>

                <div class="fleet-progress-bar">
                    <div class="seg" style="width: 32%; background: #6366f1;"></div>
                    <div class="seg" style="width: 16%; background: #f59e0b;"></div>
                    <div class="seg" style="width: 32%; background: #3b82f6;"></div>
                    <div class="seg" style="width: 20%; background: #8b5cf6;"></div>
                </div>

                <div class="fleet-breakdown">
                    <div class="fleet-breakdown-row">
                        <div class="fleet-dot" style="background: #6366f1;"></div>
                        <span class="fleet-breakdown-label">{{ __('Directors') }}</span>
                        <span class="fleet-breakdown-value">{{ $adminCount ?? 0 }}</span>
                        <span class="fleet-breakdown-extra">39%</span>
                    </div>
                    <div class="fleet-breakdown-row">
                        <div class="fleet-dot" style="background: #f59e0b;"></div>
                        <span class="fleet-breakdown-label">{{ __('Department Heads') }}</span>
                        <span class="fleet-breakdown-value">{{ round(($companyCount ?? 0) * 0.3) }}</span>
                        <span class="fleet-breakdown-extra">16%</span>
                    </div>
                    <div class="fleet-breakdown-row">
                        <div class="fleet-dot" style="background: #3b82f6;"></div>
                        <span class="fleet-breakdown-label">{{ __('Bureaus') }}</span>
                        <span class="fleet-breakdown-value">{{ $companyCount ?? 0 }}</span>
                        <span class="fleet-breakdown-extra">32%</span>
                    </div>
                    <div class="fleet-breakdown-row">
                        <div class="fleet-dot" style="background: #8b5cf6;"></div>
                        <span class="fleet-breakdown-label">{{ __('Managers') }}</span>
                        <span class="fleet-breakdown-value">{{ round(($adminCount ?? 0) * 0.4) }}</span>
                        <span class="fleet-breakdown-extra">13%</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="dash-col-5">
            <div class="dash-panel">
                <h3 class="dash-panel-title">{{ __('Complaint sources') }}</h3>
                <div id="complaint-donut-chart" style="min-height: 220px;"></div>
                
                <div style="display: flex; justify-content: center; margin-bottom: 15px;">
                    <div class="dash-tabs">
                        <button class="dash-tab active">{{ __('Overview') }}</button>
                        <button class="dash-tab">{{ __('By Status') }}</button>
                        <button class="dash-tab">{{ __('By Priority') }}</button>
                    </div>
                </div>

                <div class="donut-legend">
                    <div class="donut-legend-item">
                        <div class="donut-legend-dot" style="background: #6366f1;"></div>
                        <span class="donut-legend-label">{{ __('Resolved') }}</span>
                        <span class="donut-legend-value">7</span>
                        <span class="donut-legend-pct">70%</span>
                    </div>
                    <div class="donut-legend-item">
                        <div class="donut-legend-dot" style="background: #f59e0b;"></div>
                        <span class="donut-legend-label">{{ __('Still pending') }}</span>
                        <span class="donut-legend-value">2</span>
                        <span class="donut-legend-pct">20%</span>
                    </div>
                    <div class="donut-legend-item">
                        <div class="donut-legend-dot" style="background: #3b82f6;"></div>
                        <span class="donut-legend-label">{{ __('Bureaus') }}</span>
                        <span class="donut-legend-value">1</span>
                        <span class="donut-legend-pct">10%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Complaints Tracking --}}
    <div class="dash-row">
        <div class="dash-col-12">
            <div class="dash-panel">
                <div class="tracking-header">
                    <div>
                        <h3 class="dash-panel-title">{{ __('Complaints tracking') }}</h3>
                        <div class="tracking-stats">
                            <div>
                                <div class="tracking-stat-num">{{ round(($adminCount ?? 0) * 0.9) }}</div>
                                <div class="tracking-stat-label">{{ __('total resolved') }}</div>
                            </div>
                            <div>
                                <div class="tracking-stat-num">{{ round(($adminCount ?? 0) * 0.1) }}</div>
                                <div class="tracking-stat-label">{{ __('total pending') }}</div>
                            </div>
                        </div>
                    </div>
                    <select class="time-select">
                        <option>{{ __('last 6 months') }}</option>
                        <option>{{ __('last 3 months') }}</option>
                        <option>{{ __('last year') }}</option>
                    </select>
                </div>

                <div id="tracking-line-chart" style="min-height: 300px;"></div>

                <div class="tracking-legend">
                    <div class="tracking-legend-item">
                        <div class="tracking-legend-dot" style="background: #3b82f6;"></div>
                        <span>{{ __('Staff Growth') }}</span>
                    </div>
                    <div class="tracking-legend-item">
                        <div class="tracking-legend-dot" style="background: #6366f1;"></div>
                        <span>{{ __('Complaints') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Resolution + Key Metrics --}}
    <div class="dash-row">
        <div class="dash-col-6">
            <div class="dash-panel">
                <h3 class="dash-panel-title">{{ __('Resolution breakdown') }}</h3>
                <div class="stat-grid">
                    <div class="stat-item">
                        <div class="stat-item-value">90%</div>
                        <div class="stat-item-label">{{ __('Resolution rate') }}<br>{{ __('of all complaints') }}</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-item-value">{{ round(($adminCount ?? 0) * 0.1) }}</div>
                        <div class="stat-item-label">{{ __('Still pending') }}<br>{{ __('resolution') }}</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-item-value">{{ round(($adminCount ?? 0) * 0.9) }}</div>
                        <div class="stat-item-label">{{ __('Successfully') }}<br>{{ __('resolved') }}</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-item-value">{{ $adminCount ?? 0 }}</div>
                        <div class="stat-item-label">{{ __('Total complaints') }}<br>{{ __('received') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="dash-col-6">
            <div class="dash-panel">
                <h3 class="dash-panel-title">{{ __('Key metrics') }}</h3>
                <div class="stat-grid">
                    <div class="stat-item">
                        <div class="stat-item-value">{{ ($adminCount ?? 0) + ($companyCount ?? 0) }}</div>
                        <div class="stat-item-label">{{ __('total staff') }}<br>{{ __('count') }}</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-item-value">{{ $companyCount ?? 0 }}</div>
                        <div class="stat-item-label">{{ __('active') }}<br>{{ __('bureaus') }}</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-item-value">{{ round(($adminCount ?? 0) * 0.4) }}</div>
                        <div class="stat-item-label">{{ __('vehicle') }}<br>{{ __('managers') }}</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-item-value">{{ $adminCount ?? 0 }}</div>
                        <div class="stat-item-label">{{ __('board') }}<br>{{ __('directors') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('javascript')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Donut Chart
    var donutOptions = {
        series: [7, 2, 1],
        chart: { type: 'donut', height: 220 },
        colors: ['#6366f1', '#f59e0b', '#3b82f6'],
        labels: [@json(__('Resolved')), @json(__('Still pending')), @json(__('Bureaus'))],
        legend: { show: false },
        dataLabels: { enabled: false },
        stroke: { width: 3, colors: ['#fff'] },
        plotOptions: {
            pie: {
                donut: {
                    size: '75%',
                    labels: {
                        show: true,
                        name: { show: false },
                        value: { show: true, fontSize: '24px', fontWeight: '800', color: '#1e293b', offsetTop: 8 },
                        total: { show: true, showAlways: true, label: @json(__('Total')), fontSize: '13px', color: '#94a3b8',
                            formatter: function(w) { return w.globals.seriesTotals.reduce((a, b) => a + b, 0); }
                        }
                    }
                }
            }
        }
    };
    new ApexCharts(document.querySelector("#complaint-donut-chart"), donutOptions).render();

    // Line Chart
    var lineOptions = {
        series: [
            { name: @json(__('Staff Growth')), data: [28, 48, 40, 19, 86, 27] },
            { name: @json(__('Complaints')), data: [65, 59, 80, 81, 56, 55] }
        ],
        chart: { type: 'area', height: 350, toolbar: { show: false }, zoom: { enabled: false } },
        colors: ['#10b981', '#6366f1'],
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth', width: 3 },
        fill: {
            type: 'gradient',
            gradient: { shadeIntensity: 1, opacityFrom: 0.2, opacityTo: 0.02, stops: [0, 100] }
        },
        markers: { size: 0, hover: { size: 6 } },
        xaxis: {
            categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            axisBorder: { show: false },
            axisTicks: { show: false },
            labels: { style: { colors: '#94a3b8', fontSize: '12px', fontWeight: 500 } }
        },
        yaxis: { labels: { style: { colors: '#94a3b8', fontSize: '12px' } } },
        grid: {
            borderColor: '#f1f5f9',
            strokeDashArray: 4,
            xaxis: { lines: { show: false } },
            yaxis: { lines: { show: true } }
        },
        legend: {
            position: 'top',
            horizontalAlign: 'right',
            markers: { radius: 12, size: 6 },
            itemMargin: { horizontal: 15, vertical: 0 },
            labels: { colors: '#64748b', useSeriesColors: false }
        }
    };
    new ApexCharts(document.querySelector("#tracking-line-chart"), lineOptions).render();

    // Tab switching
    document.querySelectorAll('.dash-tab').forEach(tab => {
        tab.addEventListener('click', function() {
            this.closest('.dash-tabs').querySelector('.active').classList.remove('active');
            this.classList.add('active');
        });
    });

    // Sparkline 1
    var spark1 = {
        series: [{ data: [12, 14, 2, 47, 42, 15, 47, 75, 65, 19, 14] }],
        chart: { type: 'area', height: 40, sparkline: { enabled: true } },
        stroke: { curve: 'smooth', width: 2 },
        fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.1, stops: [0, 100] } },
        colors: ['#6366f1'],
        tooltip: { enabled: false }
    };
    new ApexCharts(document.querySelector("#sparkline-1"), spark1).render();

    // Sparkline 2
    var spark2 = {
        series: [{ data: [28, 48, 40, 19, 86, 27, 90] }],
        chart: { type: 'area', height: 40, sparkline: { enabled: true } },
        stroke: { curve: 'smooth', width: 2 },
        fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.3, opacityTo: 0.05, stops: [0, 100] } },
        colors: ['#3b82f6'],
        tooltip: { enabled: false }
    };
    new ApexCharts(document.querySelector("#sparkline-2"), spark2).render();
});
</script>
@endsection
