@extends('layouts.employee')

@section('title', __('message.edit_request'))

@section('content')

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
    /* Premium Aesthetic Styles */
    :root {
        --primary-dark: #0f172a;
        --accent-gold: #facc15;
        --bg-light: #f8fafc;
        --border-color: #e2e8f0;
    }

    /* Map Picker Styles */
    #map-picker {
        height: 350px;
        width: 100%;
        border-radius: 12px;
        margin-top: 15px;
        display: none;
        border: 2px solid var(--border-color);
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
    }
    .map-controls {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 10px;
        display: none;
    }
    .btn-pick-map {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 4px 12px;
        font-size: 11px;
        font-weight: 700;
        color: #475569;
        display: flex;
        align-items: center;
        gap: 5px;
        transition: all 0.2s;
        text-transform: uppercase;
    }
    .btn-pick-map:hover {
        background: #e2e8f0;
        color: #0f172a;
    }
    .btn-pick-map.active {
        background: var(--primary-dark);
        color: #fff;
        border-color: var(--primary-dark);
    }

    /* Form Section Headers */
    .section-header {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #2563eb;
        font-weight: 800;
        font-size: 14px;
        text-transform: uppercase;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 12px;
        margin-bottom: 25px;
        letter-spacing: 0.5px;
    }
    .section-header i { font-size: 18px; }

    /* Form Labels & Controls */
    .form-group label { 
        font-weight: 700; 
        color: #1e293b; 
        margin-bottom: 8px; 
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 0.5px;
        display: block;
    }
    .form-control { 
        border-radius: 12px; 
        border: 1px solid #e2e8f0; 
        padding: 0 15px; 
        height: 50px; 
        font-size: 14px;
        background: #fff !important;
        color: #1e293b !important;
        transition: all 0.2s;
        width: 100% !important;
        box-sizing: border-box;
    }
    .ec-picker-trigger {
        text-align: left;
    }
    .form-control:focus { 
        border-color: #2563eb; 
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.05); 
    }
    
    .card {
        border-radius: 20px;
        border: 1px solid #f1f5f9;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        overflow: visible !important;
    }
    .card .header {
        background: #000 !important;
        padding: 20px 30px !important;
        border-bottom: none !important;
        border-left: 5px solid var(--accent-gold);
    }
    .card .header h2 {
        color: #fff !important;
        font-size: 16px !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        margin: 0 !important;
    }

    /* Tab Switcher Styles */
    .tab-switcher {
        background: #f1f5f9;
        padding: 5px;
        border-radius: 12px;
        display: inline-flex;
        width: 100%;
    }
    .tab-btn {
        flex: 1;
        padding: 10px 15px;
        border-radius: 10px;
        border: none;
        background: transparent;
        color: #64748b;
        font-weight: 700;
        font-size: 12px;
        text-transform: uppercase;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.2s;
        cursor: pointer;
    }
    .tab-btn.active {
        background: var(--primary-dark);
        color: #fff;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
    }
    .tab-btn i { font-size: 14px; }

    /* Info Alert Style */
    .info-badge-box {
        background: #e0f2fe;
        border: 1px solid #bae6fd;
        border-radius: 12px;
        padding: 12px 18px;
        display: flex;
        align-items: center;
        gap: 10px;
        color: #0369a1;
        font-weight: 600;
        font-size: 13px;
        margin-bottom: 0;
    }

    .btn-premium {
        background: var(--primary-dark);
        color: #fff;
        border-radius: 12px;
        padding: 12px 30px;
        font-weight: 700;
        border: none;
        transition: all 0.3s;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 13px;
        cursor: pointer;
    }
    .btn-premium:hover {
        background: #334155;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    /* Ethiopian Picker Styling */
    .ec-picker-popup {
        position: absolute !important;
        z-index: 999999 !important;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 12px 40px rgba(0,0,0,0.25);
        display: none;
        width: 440px;
        padding: 0;
        overflow: hidden;
        font-family: 'Inter', sans-serif;
        border: 1px solid #ced4da;
    }
    .ec-picker-content { display: flex; }
    .ec-cal-part { width: 250px; padding: 12px; border-right: 1px solid #dee2e6; display: flex; flex-direction: column; }
    .ec-cal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
    .ec-cal-month-year { font-weight: 700; color: #333; font-size: 13px; }
    .ec-cal-nav { display: flex; gap: 10px; }
    .ec-cal-nav i { cursor: pointer; font-size: 14px; color: #555; }
    .ec-cal-grid { display: grid; grid-template-columns: repeat(7, 1fr); text-align: center; }
    .ec-cal-weekday { font-size: 11px; color: #6c757d; font-weight: 500; padding-bottom: 8px; }
    .ec-cal-day { font-size: 12px; color: #333; padding: 6px 0; cursor: pointer; border-radius: 2px; }
    .ec-cal-day:hover { background: #f8f9fa; }
    .ec-cal-day.active { background: #2563eb !important; color: #fff !important; font-weight: 600; }
    .ec-cal-day.muted { color: #dee2e6; }
    
    .ec-time-part { display: none; }
    .ec-time-body { display: none; }
    .ec-time-col { display: none; }
    .ec-ampm-btn.active { background: #2563eb; color: #fff; }
    .ec-picker-footer { display: flex; justify-content: space-between; padding: 10px 12px; border-top: 1px solid #dee2e6; margin-top: auto; }
    .ec-footer-link { color: #2563eb; font-weight: 600; font-size: 12px; cursor: pointer; }

    /* Spacing Fix */
    .block-header { padding: 0 !important; margin-bottom: 20px !important; }
    .container-fluid { padding-top: 0 !important; }
    section.content { overflow: visible !important; }
    </style>

    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Edit Request #{{ $request->id }}</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('employee.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('employee.requests') }}">{{ __('message.my_requests') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('message.edit_request') }}</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        @include('layouts.msg')

        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>{{ __('message.edit') }} {{ __('message.vehicle_requests') }}</h2>
                    </div>
                    <div class="body" style="padding: 30px;">
                        <form action="{{ route('employee.requests.update', $request->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row clearfix">
                                <!-- SECTION 1: ROUTE DETAILS -->
                                <div class="col-md-12">
                                    <div class="section-header">
                                        <i class="zmdi zmdi-pin"></i> 1. ROUTE DETAILS
                                    </div>
                                    <div class="row">
                                        <!-- Start Location -->
                                        <div class="col-md-6">
                                            <div class="form-group pb-0">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <label class="mb-0">{{ __('message.start_location_label') }} *</label>
                                                    <button type="button" class="btn-pick-map" data-target="start_location" style="height: 30px;">
                                                        <i class="zmdi zmdi-pin"></i> Pick Map
                                                    </button>
                                                </div>
                                                <input type="text" name="start_location" id="start_location" class="form-control" value="{{ old('start_location', $request->start_location) }}" placeholder="{{ __('message.enter_start_location_placeholder') }}" required>
                                            </div>
                                        </div>

                                        <!-- Destination -->
                                        <div class="col-md-6">
                                            <div class="form-group pb-0">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <label class="mb-0">{{ __('message.destination_end_location') }} *</label>
                                                    <button type="button" class="btn-pick-map" data-target="end_location" style="height: 30px;">
                                                        <i class="zmdi zmdi-pin-drop"></i> Pick Map
                                                    </button>
                                                </div>
                                                <input type="text" name="end_location" id="end_location" class="form-control" value="{{ old('end_location', $request->end_location) }}" placeholder="{{ __('message.enter_destination_placeholder') }}" required>
                                            </div>
                                        </div>

                                        <!-- Map Picker Container -->
                                        <div class="col-12">
                                            <div id="map-picker"></div>
                                            <div class="map-controls mt-2">
                                                <small class="text-muted"><i class="zmdi zmdi-info-outline"></i> Click on the map to select the exact location.</small>
                                                <button type="button" class="btn btn-sm btn-dark" id="close-map" style="border-radius: 8px;">Done Selecting</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- SECTION 2: PASSENGER DETAILS -->
                                <div class="col-md-12">
                                    <div class="section-header">
                                        <i class="zmdi zmdi-accounts"></i> 2. PASSENGER DETAILS
                                    </div>
                                <div class="row mb-5">
                                    @php
                                        $isSelf = $request->passenger_name === Auth::guard('employee')->user()->name;
                                    @endphp
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label>{{ __('message.passenger_type') ?? 'Passenger Type' }}</label>
                                            <div class="tab-switcher">
                                                <button type="button" class="tab-btn passenger-toggle {{ $isSelf ? 'active' : '' }}" data-value="self">
                                                    <i class="zmdi zmdi-account"></i> {{ __('message.self') ?? 'Self' }}
                                                </button>
                                                <button type="button" class="tab-btn passenger-toggle {{ !$isSelf ? 'active' : '' }}" data-value="group">
                                                    <i class="zmdi zmdi-accounts"></i> {{ __('message.group') ?? 'Group' }}
                                                </button>
                                                <input type="hidden" name="passenger_type" id="passenger_type_input" value="{{ $isSelf ? 'self' : 'group' }}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-7">
                                        <div id="self-display-box" style="display: {{ $isSelf ? 'flex' : 'none' }}; margin-top: 15px;">
                                            <div class="info-badge-box w-100">
                                                <i class="zmdi zmdi-info-outline"></i>
                                                <span>{{ __('message.passenger') ?? 'Passenger' }}: <strong>{{ Auth::guard('employee')->user()->name }}</strong></span>
                                            </div>
                                            <input type="hidden" name="passenger_name" id="self-passenger-name" value="{{ Auth::guard('employee')->user()->name }}" {{ !$isSelf ? 'disabled' : '' }}>
                                        </div>
                                        <div id="group-input-box" style="display: {{ !$isSelf ? 'block' : 'none' }}; margin-top: 5px;">
                                            <div class="form-group mb-0">
                                                <label>{{ __('message.passenger_name') }} *</label>
                                                <input type="text" name="passenger_name" id="group-passenger-name" class="form-control" value="{{ !$isSelf ? $request->passenger_name : '' }}" placeholder="Enter passenger names" {{ $isSelf ? 'disabled' : '' }}>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- SECTION 3: SCHEDULE -->
                                <div class="col-md-12">
                                    <div class="section-header">
                                        <i class="zmdi zmdi-calendar"></i> 3. SCHEDULE
                                    </div>
                                <div class="row mb-5">
                                    <div class="col-md-12 mb-4">
                                        <div class="form-group">
                                            <label>{{ __('message.calendar_type') ?? 'Calendar Type' }}</label>
                                            <div class="tab-switcher" style="max-width: 400px;">
                                                <button type="button" class="tab-btn calendar-toggle {{ $request->calendar_mode != 'ec' ? 'active' : '' }}" data-value="gc">
                                                    <i class="zmdi zmdi-globe"></i> {{ __('message.gregorian') ?? 'Gregorian (GC)' }}
                                                </button>
                                                <button type="button" class="tab-btn calendar-toggle {{ $request->calendar_mode == 'ec' ? 'active' : '' }}" data-value="ec">
                                                    <i class="zmdi zmdi-flag"></i> {{ __('message.ethiopian') ?? 'Ethiopian (EC)' }}
                                                </button>
                                                <input type="hidden" name="calendar_mode" id="calendar_mode_input" value="{{ $request->calendar_mode ?? 'gc' }}">
                                            </div>
                                        </div>
                                    </div>

                                        <!-- Start Date -->
                                        <div class="col-md-6">
                                            <div class="form-group mb-4">
                                                <label>{{ __('message.start_date') }} *</label>
                                                
                                                <div id="gc-start-container" style="{{ $request->calendar_mode == 'ec' ? 'display:none' : '' }}">
                                                    <input type="date" id="start_time_gc" class="form-control date-input-gc" value="{{ $request->start_at ? \Carbon\Carbon::parse($request->start_at)->format('Y-m-d') : '' }}">
                                                </div>

                                                <div id="ec-start-container" class="ec-input-wrapper" style="{{ $request->calendar_mode == 'gc' ? 'display:none' : '' }}; position: relative;">
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-white border-right-0" style="border-radius: 12px 0 0 12px; border: 1px solid #cbd5e1;">
                                                                <i class="zmdi zmdi-calendar-note text-warning"></i>
                                                            </span>
                                                        </div>
                                                        <input type="text" id="start_time_ec_trigger" class="form-control ec-picker-trigger border-left-0" 
                                                               placeholder="የቀን ምርጫ..." readonly 
                                                               style="border-radius: 0 12px 12px 0; border: 1px solid #cbd5e1; font-weight: 600;">
                                                    </div>
                                                </div>

                                                <input type="hidden" name="start_time" id="real_start_time" value="{{ old('start_time', $request->start_at) }}" required>
                                                <input type="hidden" name="start_at_ec" id="real_start_at_ec" value="{{ old('start_at_ec', $request->start_at_ec) }}">
                                            </div>
                                        </div>

                                        <!-- Return/End Date -->
                                        <div class="col-md-6">
                                            <div class="form-group mb-4">
                                                <label>{{ __('message.return_date') }} *</label>
                                                
                                                <div id="gc-end-container" style="{{ $request->calendar_mode == 'ec' ? 'display:none' : '' }}">
                                                    <input type="date" id="end_time_gc" class="form-control date-input-gc" value="{{ $request->end_at ? \Carbon\Carbon::parse($request->end_at)->format('Y-m-d') : '' }}">
                                                </div>

                                                <div id="ec-end-container" class="ec-input-wrapper" style="{{ $request->calendar_mode == 'gc' ? 'display:none' : '' }}; position: relative;">
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-white border-right-0" style="border-radius: 12px 0 0 12px; border: 1px solid #cbd5e1;">
                                                                <i class="zmdi zmdi-calendar-note text-warning"></i>
                                                            </span>
                                                        </div>
                                                        <input type="text" id="end_time_ec_trigger" class="form-control ec-picker-trigger border-left-0" 
                                                               placeholder="የቀን ምርጫ..." readonly 
                                                               style="border-radius: 0 12px 12px 0; border: 1px solid #cbd5e1; font-weight: 600;">
                                                    </div>
                                                </div>

                                                <input type="hidden" name="end_time" id="real_end_time" value="{{ old('end_time', $request->end_at) }}" required>
                                                <input type="hidden" name="end_at_ec" id="real_end_at_ec" value="{{ old('end_at_ec', $request->end_at_ec) }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- SECTION 4: ADDITIONAL INFO -->
                                <div class="col-md-12">
                                    <div class="section-header">
                                        <i class="zmdi zmdi-info-outline"></i> 4. ADDITIONAL INFO
                                    </div>
                                    <div class="form-group">
                                        <label>{{ __('message.purpose') }} *</label>
                                        <textarea name="purpose" class="form-control" rows="3" placeholder="{{ __('message.describe_purpose_placeholder') }}" required>{{ old('purpose', $request->purpose) }}</textarea>
                                    </div>

                                    <div class="custom-control custom-checkbox border p-3 mt-3 mb-4" style="border-radius: 12px; border-color: #fca5a5 !important; background-color: #fef2f2;">
                                        <input type="checkbox" class="custom-control-input" id="is_urgent" name="is_urgent" value="1" {{ $request->is_urgent ? 'checked' : '' }}>
                                        <label class="custom-control-label font-weight-bold text-danger" for="is_urgent" style="cursor: pointer;">
                                            <i class="zmdi zmdi-alert-circle mr-1"></i> Send Directly to Vehicle Manager (Emergency / DH Unavailable)
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="row clearfix">
                                <div class="col-sm-12">
                                    <button type="submit" class="btn btn-premium px-5">
                                        <i class="zmdi zmdi-check"></i> {{ __('message.update') }}
                                    </button>
                                    <a href="{{ route('employee.requests') }}" class="btn btn-default btn-round btn-simple ml-2">
                                        {{ __('message.cancel') }}
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Ethiopian Date Picker Popup -->
    <div id="ec-picker-popup" class="ec-picker-popup">
        <div class="ec-picker-content">
            <!-- Calendar Part -->
            <div class="ec-cal-part">
                <div class="ec-cal-header">
                    <div class="ec-cal-month-year">
                        <span id="ec-current-label"></span>
                        <i class="zmdi zmdi-chevron-down"></i>
                    </div>
                    <div class="ec-cal-nav">
                        <i class="zmdi zmdi-chevron-up" id="ec-prev-month"></i>
                        <i class="zmdi zmdi-chevron-down" id="ec-next-month"></i>
                    </div>
                </div>
                <div class="ec-cal-grid">
                    <div class="ec-cal-weekday">Su</div>
                    <div class="ec-cal-weekday">Mo</div>
                    <div class="ec-cal-weekday">Tu</div>
                    <div class="ec-cal-weekday">We</div>
                    <div class="ec-cal-weekday">Th</div>
                    <div class="ec-cal-weekday">Fr</div>
                    <div class="ec-cal-weekday">Sa</div>
                </div>
                <div id="ec-cal-days" class="ec-cal-grid"></div>
                <div class="ec-picker-footer">
                    <span class="ec-footer-link" id="ec-clear-btn">Clear</span>
                    <span class="ec-footer-link" id="ec-today-btn">Today</span>
                </div>
            </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
$(document).ready(function() {
    const amharicMonths = [
        "መስከረም", "ጥቅምት", "ህዳር", "ታህሳስ", "ጥር", "የካቲት", 
        "መጋቢት", "ሚያዝያ", "ግንቦት", "ሰኔ", "ሐምሌ", "ነሐሴ", "ጳጉሜ"
    ];

    let activePickerId = null; 
    let currentViewMonth = 1;
    let currentViewYear = 2017;
    let selectedDate = { year: 0, month: 0, day: 0 };
    let selectedTime = { hour: 12, minute: 0, ampm: 'AM' };

    // Move EC picker to BODY
    if (!$('#ec-picker-popup').parent().is('body')) {
        $('body').append($('#ec-picker-popup'));
    }

    // Passenger Type Toggle (Premium Switcher)
    $('.passenger-toggle').on('click', function() {
        const val = $(this).data('value');
        $('.passenger-toggle').removeClass('active');
        $(this).addClass('active');
        $('#passenger_type_input').val(val);

        if (val === 'self') {
            $('#self-display-box').show();
            $('#group-input-box').hide();
            $('#self-passenger-name').prop('disabled', false);
            $('#group-passenger-name').prop('disabled', true);
        } else {
            $('#self-display-box').hide();
            $('#group-input-box').show();
            $('#self-passenger-name').prop('disabled', true);
            $('#group-passenger-name').prop('disabled', false);
        }
    });

    // Calendar Mode Toggle (Premium Switcher)
    $('.calendar-toggle').on('click', function() {
        const mode = $(this).data('value');
        $('.calendar-toggle').removeClass('active');
        $(this).addClass('active');
        $('#calendar_mode_input').val(mode);

        if (mode === 'ec') {
            $('#gc-start-container, #gc-end-container').hide();
            $('#ec-start-container, #ec-end-container').fadeIn();
        } else {
            $('#ec-start-container, #ec-end-container').hide();
            $('#gc-start-container, #gc-end-container').fadeIn();
            // Sync GC values to real hidden inputs
            $('#real_start_time').val($('#start_time_gc').val());
            $('#real_end_time').val($('#end_time_gc').val());
        }
    });

    // Core Ethiopian Logic
    function getDaysInECMonth(month, year) { if (month < 13) return 30; return (year % 4 === 3) ? 6 : 5; }
    function ethiopianToGregorian(y, m, d) {
        const era = 1723856;
        const jdn = (y - 1) * 365 + Math.floor(y / 4) + (m - 1) * 30 + d + era;
        let l = jdn + 68569;
        let n = Math.floor((4 * l) / 146097);
        l = l - Math.floor((146097 * n + 3) / 4);
        let i = Math.floor((4000 * (l + 1)) / 1461001);
        l = l - Math.floor((1461 * i) / 4) + 31;
        let j = Math.floor((80 * l) / 2447);
        let day = l - Math.floor((2447 * j) / 80);
        l = Math.floor(j / 11);
        let month = j + 2 - 12 * l;
        let year = 100 * (n - 49) + i + l;
        return new Date(year, month - 1, day);
    }
    function gregorianToEthiopian(gcDate) {
        let year = gcDate.getFullYear();
        let month = gcDate.getMonth() + 1;
        let day = gcDate.getDate();
        let ey, em, ed;
        if (month > 9 || (month === 9 && day >= 11)) { ey = year - 7; } else { ey = year - 8; }
        let meso = new Date(year, 8, 11);
        if ((year) % 4 === 3) meso = new Date(year, 8, 12); 
        let diff = Math.floor((gcDate - meso) / (1000 * 60 * 60 * 24));
        if (diff < 0) {
            let prevMeso = new Date(year - 1, 8, 11);
            if ((year-1) % 4 === 3) prevMeso = new Date(year-1, 8, 12);
            diff = Math.floor((gcDate - prevMeso) / (1000 * 60 * 60 * 24));
        }
        em = Math.floor(diff / 30) + 1;
        ed = (diff % 30) + 1;
        return { year: ey, month: em, day: ed };
    }

    function initFromExisting() {
        $('.ec-picker-trigger').each(function() {
            const $trigger = $(this);
            const isStart = $trigger.attr('id').includes('start');
            const isoVal = $(`#real_${isStart?'start':'end'}_at_ec`).val();

            if (isoVal && isoVal.includes('-')) {
                const parts = isoVal.split(' ');
                const dateParts = parts[0].split('-');
                const ey = parseInt(dateParts[0]), em = parseInt(dateParts[1]), ed = parseInt(dateParts[2]);
                $trigger.val(`${amharicMonths[em-1]} ${ed}, ${ey}`);
            }
        });
    }
    initFromExisting();

    function renderECPicker() {
        $('#ec-current-label').text(`${amharicMonths[currentViewMonth - 1]} ${currentViewYear}`);
        const $daysGrid = $('#ec-cal-days').empty();
        const startDay = ethiopianToGregorian(currentViewYear, currentViewMonth, 1).getDay();
        for (let b = 0; b < startDay; b++) $daysGrid.append('<div class="ec-cal-day muted"></div>');
        const daysInMonth = getDaysInECMonth(currentViewMonth, currentViewYear);
        for (let d = 1; d <= daysInMonth; d++) {
            const isActive = (selectedDate.year === currentViewYear && selectedDate.month === currentViewMonth && selectedDate.day === d);
            const $dayEl = $(`<div class="ec-cal-day ${isActive ? 'active' : ''}">${d}</div>`);
            $dayEl.on('click', function() { selectedDate = { year: currentViewYear, month: currentViewMonth, day: d }; renderECPicker(); updateInputs(); });
            $daysGrid.append($dayEl);
        }
    }

    function initTimeCols() {
        const $hCol = $('#ec-hour-col').empty();
        const $mCol = $('#ec-min-col').empty();
        for (let h = 1; h <= 12; h++) {
            const $el = $(`<div class="ec-time-item ${selectedTime.hour == h ? 'active' : ''}">${h.toString().padStart(2, '0')}</div>`);
            $el.on('click', function() { selectedTime.hour = h; $hCol.find('.ec-time-item').removeClass('active'); $(this).addClass('active'); updateInputs(); });
            $hCol.append($el);
        }
        for (let m = 0; m < 60; m += 5) {
            const $el = $(`<div class="ec-time-item ${selectedTime.minute == m ? 'active' : ''}">${m.toString().padStart(2, '0')}</div>`);
            $el.on('click', function() { selectedTime.minute = m; $mCol.find('.ec-time-item').removeClass('active'); $(this).addClass('active'); updateInputs(); });
            $mCol.append($el);
        }
    }

    $('.ec-ampm-btn').on('click', function() {
        $('.ec-ampm-btn').removeClass('active'); $(this).addClass('active');
        selectedTime.ampm = $(this).data('value'); updateInputs();
    });

    function updateInputs() {
        if (!activePickerId) return;
        const isStart = activePickerId.includes('start');
        if (selectedDate.year && selectedDate.day) {
            $(`#${activePickerId}_trigger`).val(`${amharicMonths[selectedDate.month - 1]} ${selectedDate.day}, ${selectedDate.year}`);
            const gc = ethiopianToGregorian(selectedDate.year, selectedDate.month, selectedDate.day);
            const gcStr = `${gc.getFullYear()}-${String(gc.getMonth()+1).padStart(2, '0')}-${String(gc.getDate()).padStart(2, '0')}`;
            $(`#real_${isStart ? 'start' : 'end'}_time`).val(gcStr);
            $(`#real_${isStart ? 'start' : 'end'}_at_ec`).val(`${selectedDate.year}-${String(selectedDate.month).padStart(2, '0')}-${String(selectedDate.day).padStart(2, '0')}`);
        }
    }

    $('.ec-picker-trigger').on('click', function(e) {
        e.stopPropagation();
        const trigger = $(this);
        activePickerId = trigger.attr('id').replace('_trigger', '');
        const isStart = activePickerId.includes('start');
        const isoVal = $(`#real_${isStart?'start':'end'}_at_ec`).val();
        
        if (isoVal && isoVal.includes('-')) {
            const p = isoVal.split(' ')[0].split('-');
            selectedDate = { year: parseInt(p[0]), month: parseInt(p[1]), day: parseInt(p[2]) };
            currentViewMonth = selectedDate.month; currentViewYear = selectedDate.year;
            const t = isoVal.split(' ')[1].split(':');
            const h24 = parseInt(t[0]);
            selectedTime = { hour: h24 % 12 || 12, minute: parseInt(t[1]), ampm: h24 >= 12 ? 'PM' : 'AM' };
        } else {
            const t = gregorianToEthiopian(new Date());
            currentViewMonth = t.month; currentViewYear = t.year;
        }

        const triggerOffset = trigger.offset();
        const popup = $('#ec-picker-popup');
        const popupHeight = popup.outerHeight();
        const windowHeight = $(window).height();
        const scrollTop = $(window).scrollTop();
        
        let leftPos = triggerOffset.left;
        let topPos = triggerOffset.top + trigger.outerHeight() + 6;

        if (topPos + popupHeight > scrollTop + windowHeight) {
            topPos = triggerOffset.top - popupHeight - 6;
        }

        popup.css({ top: topPos, left: leftPos }).fadeIn(120);
        renderECPicker(); initTimeCols();
        $('.ec-ampm-btn').removeClass('active').filter(`[data-value="${selectedTime.ampm}"]`).addClass('active');
    });

    $('#ec-prev-month').on('click', function() { currentViewMonth--; if (currentViewMonth < 1) { currentViewMonth = 13; currentViewYear--; } renderECPicker(); });
    $('#ec-next-month').on('click', function() { currentViewMonth++; if (currentViewMonth > 13) { currentViewMonth = 1; currentViewYear++; } renderECPicker(); });
    $('#ec-today-btn').on('click', function() { const t = gregorianToEthiopian(new Date()); selectedDate = t; currentViewMonth = t.month; currentViewYear = t.year; renderECPicker(); updateInputs(); });
    $('#ec-clear-btn').on('click', function() { selectedDate = {year:0,month:0,day:0}; $(`#${activePickerId}_trigger`).val(''); renderECPicker(); });

    $(document).on('click', function(e) { if (!$(e.target).closest('#ec-picker-popup, .ec-picker-trigger').length) $('#ec-picker-popup').fadeOut(200); });



    $('#start_time_gc, #end_time_gc').on('change', function() { const isS = $(this).attr('id')==='start_time_gc'; $(`#real_${isS?'start':'end'}_time`).val($(this).val()); });

    // Map Picker Logic
    var map, marker, activeTarget;
    $('.btn-pick-map').on('click', function(e) {
        e.preventDefault(); activeTarget = $('#'+$(this).data('target')); $('.btn-pick-map').removeClass('active'); $(this).addClass('active'); $('#map-picker, .map-controls').fadeIn();
        if (!map) {
            map = L.map('map-picker').setView([9.03, 38.74], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
            map.on('click', function(e) {
                if (marker) marker.setLatLng(e.latlng); else marker = L.marker(e.latlng).addTo(map);
                fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${e.latlng.lat}&lon=${e.latlng.lng}`).then(r => r.json()).then(d => { activeTarget.val(d.display_name || `${e.latlng.lat}, ${e.latlng.lng}`); });
            });
        }
        setTimeout(() => map.invalidateSize(), 150);
    });
    $('#close-map').on('click', function() { $('#map-picker, .map-controls').fadeOut(); $('.btn-pick-map').removeClass('active'); });
});
</script>
@endsection
