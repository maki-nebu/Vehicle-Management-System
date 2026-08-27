@extends('layouts.department_head')

@section('title', 'Edit My Request')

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
    input[type="datetime-local"].form-control {
        padding-left: 15px;
        padding-right: 10px;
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
    }

    /* Button Colors */
    .btn-update {
        background: var(--primary-dark);
        color: #fff;
        border-radius: 12px;
        padding: 12px 30px;
        font-weight: 700;
        border: none;
        transition: all 0.2s;
    }
    .btn-update:hover {
        background: #1e293b;
        transform: translateY(-2px);
    }

    /* EC Picker Styles (Shared) */
    .ec-picker-popup {
        position: absolute !important;
        z-index: 999999 !important;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 12px 40px rgba(0,0,0,0.2);
        display: none;
        width: 440px;
        padding: 0;
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }
    .ec-picker-content { display: flex; }
    .ec-cal-part { width: 250px; padding: 15px; border-right: 1px solid #f1f5f9; }
    .ec-cal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
    .ec-cal-month-year { font-weight: 800; color: #1e293b; font-size: 14px; }
    .ec-cal-nav i { cursor: pointer; color: #64748b; font-size: 16px; padding: 5px; }
    .ec-cal-grid { display: grid; grid-template-columns: repeat(7, 1fr); text-align: center; }
    .ec-cal-weekday { font-size: 11px; color: #94a3b8; font-weight: 700; padding-bottom: 10px; }
    .ec-cal-day { font-size: 13px; color: #1e293b; padding: 8px 0; cursor: pointer; border-radius: 8px; }
    .ec-cal-day:hover { background: #f1f5f9; }
    .ec-cal-day.active { background: #2563eb !important; color: #fff !important; font-weight: 700; }
    .ec-cal-day.muted { color: #cbd5e1; }
    
    .ec-time-part { display: none; }
    .ec-time-body { display: none; }
    .ec-time-col { display: none; }
    .ec-ampm-btn.active { background: #2563eb; color: #fff; }
    .ec-picker-footer { display: flex; justify-content: space-between; padding: 12px 15px; border-top: 1px solid #f1f5f9; }
    .ec-footer-link { color: #2563eb; font-weight: 700; font-size: 12px; cursor: pointer; }

    .ec-picker-trigger {
        cursor: pointer !important;
        background-color: #fff !important;
        color: #1e293b !important;
        border: 1px solid #e2e8f0 !important;
    }
    </style>

    <div class="block-header" style="background: transparent; padding: 0; margin-bottom: 25px;">
        <div class="row">
            <div class="col-lg-12">
                <h2 style="font-size: 24px; font-weight: 800; color: #0f172a; margin-bottom: 5px;">{{ __('message.edit') }} {{ __('message.my_requests') }} #{{ $request->id }}</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0 m-0" style="font-size: 13px;">
                        <li class="breadcrumb-item"><a href="{{ route('department.dashboard') }}" style="color: #64748b; text-decoration: none;"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('department.my_requests') }}" style="color: #64748b; text-decoration: none;">{{ __('message.my_requests') }}</a></li>
                        <li class="breadcrumb-item active" style="color: #0f172a; font-weight: 700;">Edit Request</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="container-fluid p-0">
        @include('layouts.msg')

        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="body" style="padding: 40px;">
                        <form action="{{ route('department.my_request.update', $request->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <!-- SECTION 1: ROUTE DETAILS -->
                            <div class="section-header">
                                <i class="zmdi zmdi-pin"></i> 1. ROUTE DETAILS
                            </div>
                            <div class="row mb-5">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <label class="mb-0">{{ __('message.start_location_label') }} *</label>
                                            <button type="button" class="btn-pick-map" data-target="start_location">
                                                <i class="zmdi zmdi-pin"></i> Pick Map
                                            </button>
                                        </div>
                                        <input type="text" name="start_location" id="start_location" class="form-control" value="{{ old('start_location', $request->start_location) }}" placeholder="{{ __('message.enter_start_location_placeholder') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <label class="mb-0">{{ __('message.destination_end_location') }} *</label>
                                            <button type="button" class="btn-pick-map" data-target="destination">
                                                <i class="zmdi zmdi-pin-drop"></i> Pick Map
                                            </button>
                                        </div>
                                        <input type="text" name="destination" id="destination" class="form-control" value="{{ old('destination', $request->end_location ?? $request->destination) }}" placeholder="{{ __('message.enter_destination_placeholder') }}" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div id="map-picker"></div>
                                    <div class="map-controls mt-2">
                                        <small class="text-muted"><i class="zmdi zmdi-info-outline"></i> Click on the map to select the exact location.</small>
                                        <button type="button" class="btn btn-sm btn-dark" id="close-map" style="border-radius: 8px;">Done Selecting</button>
                                    </div>
                                </div>
                            </div>

                            <!-- SECTION 2: PASSENGER DETAILS -->
                            <div class="section-header">
                                <i class="zmdi zmdi-accounts"></i> 2. PASSENGER DETAILS
                            </div>
                            <div class="row mb-5">
                                @php
                                    $isSelf = $request->passenger_name === Auth::guard('department_head')->user()->name;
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
                                            <span>{{ __('message.passenger') ?? 'Passenger' }}: <strong>{{ Auth::guard('department_head')->user()->name }}</strong></span>
                                        </div>
                                        <input type="hidden" name="passenger_name" id="self-passenger-name" value="{{ Auth::guard('department_head')->user()->name }}" {{ !$isSelf ? 'disabled' : '' }}>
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

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('message.start_date') ?? 'Start Date' }} *</label>
                                        <div id="gc-start-container" style="display: {{ $request->calendar_mode == 'ec' ? 'none' : 'block' }};">
                                            <input type="date" id="start_time_gc" class="form-control" value="{{ \Carbon\Carbon::parse($request->start_at)->format('Y-m-d') }}">
                                        </div>
                                        <div id="ec-start-container" style="display: {{ $request->calendar_mode == 'ec' ? 'block' : 'none' }};">
                                            <input type="text" id="start_at_ec_trigger" class="form-control ec-picker-trigger" placeholder="Select Ethiopian Date" readonly value="{{ explode(' ', $request->start_at_ec)[0] }}">
                                            <input type="hidden" name="start_at_ec" id="start_at_ec" value="{{ $request->start_at_ec }}">
                                        </div>
                                        <input type="hidden" name="start_time" id="real_start_time" value="{{ $request->start_at }}">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>{{ __('message.return_date') ?? 'Return Date' }} *</label>
                                        <div id="gc-end-container" style="display: {{ $request->calendar_mode == 'ec' ? 'none' : 'block' }};">
                                            <input type="date" id="end_time_gc" class="form-control" value="{{ \Carbon\Carbon::parse($request->end_at)->format('Y-m-d') }}">
                                        </div>
                                        <div id="ec-end-container" style="display: {{ $request->calendar_mode == 'ec' ? 'block' : 'none' }};">
                                            <input type="text" id="end_at_ec_trigger" class="form-control ec-picker-trigger" placeholder="Select Ethiopian Date" readonly value="{{ explode(' ', $request->end_at_ec)[0] }}">
                                            <input type="hidden" name="end_at_ec" id="end_at_ec" value="{{ $request->end_at_ec }}">
                                        </div>
                                        <input type="hidden" name="end_time" id="real_end_time" value="{{ $request->end_at }}">
                                    </div>
                                </div>
                            </div>

                            <!-- SECTION 4: ADDITIONAL INFO -->
                            <div class="section-header">
                                <i class="zmdi zmdi-info"></i> 4. ADDITIONAL INFO
                            </div>
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>{{ __('message.purpose') }} *</label>
                                        <textarea name="purpose" class="form-control" rows="4" placeholder="{{ __('message.describe_purpose_placeholder') }}" required style="height: auto; padding: 15px;">{{ old('purpose', $request->purpose) }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <div class="d-flex align-items-center gap-3">
                                <button type="submit" class="btn-update">
                                    <i class="zmdi zmdi-check mr-2"></i> {{ __('message.update') }}
                                </button>
                                <a href="{{ route('department.my_requests') }}" class="btn btn-link text-muted font-weight-bold" style="text-decoration: none;">
                                    {{ __('message.cancel') }}
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- EC Picker Popup Structure (Shared) -->
    <div id="ec-picker-popup" class="ec-picker-popup">
        <div class="ec-picker-content">
            <div class="ec-cal-part">
                <div class="ec-cal-header">
                    <div class="ec-cal-month-year" id="ec-month-year-display">Month Year</div>
                    <div class="ec-cal-nav">
                        <i class="zmdi zmdi-chevron-left" id="ec-prev-month"></i>
                        <i class="zmdi zmdi-chevron-right" id="ec-next-month"></i>
                    </div>
                </div>
                <div class="ec-cal-grid" id="ec-cal-grid">
                    <div class="ec-cal-weekday">ሰ</div><div class="ec-cal-weekday">ማ</div><div class="ec-cal-weekday">ረ</div><div class="ec-cal-weekday">ሐ</div><div class="ec-cal-weekday">ዓ</div><div class="ec-cal-weekday">ቅ</div><div class="ec-cal-weekday">እ</div>
                </div>
            </div>
        </div>
        <div class="ec-picker-footer">
            <span class="ec-footer-link" id="ec-clear-btn">Clear</span>
            <span class="ec-footer-link" id="ec-today-btn">Today</span>
        </div>
    </div>

@endsection

@section('javascript')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
$(document).ready(function() {
    // Passenger Toggle Logic
    $('.passenger-toggle').on('click', function() {
        const val = $(this).data('value');
        $('.passenger-toggle').removeClass('active');
        $(this).addClass('active');
        $('#passenger_type_input').val(val);

        if (val === 'self') {
            $('#self-display-box').css('display', 'flex');
            $('#group-input-box').hide();
            $('#self-passenger-name').prop('disabled', false);
            $('#group-passenger-name').prop('disabled', true);
        } else {
            $('#self-display-box').hide();
            $('#group-input-box').fadeIn();
            $('#self-passenger-name').prop('disabled', true);
            $('#group-passenger-name').prop('disabled', false);
        }
    });

    // Calendar & Mode Selection Logic
    const EC_MONTHS = ["Meskerem", "Tikimt", "Hidar", "Tahsas", "Tir", "Yakatit", "Magabit", "Miyazia", "Ginbot", "Sene", "Hamle", "Nehasa", "Pagume"];
    let activePickerId = null, selectedDate = {year:0,month:0,day:0}, selectedTime = {h:1, m:0, ampm:'AM'};
    let currentViewMonth, currentViewYear;

    function gregorianToEthiopian(date) {
        const jdn = Math.floor(date.getTime() / 86400000) + 2440588 + 0.5;
        const r = (jdn - 1723856) % 1461;
        const n = (r % 365) + 365 * Math.floor(r / 1460);
        const year = 4 * Math.floor((jdn - 1723856) / 1461) + Math.floor(r / 365) - Math.floor(r / 1460);
        const month = Math.floor(n / 30) + 1;
        const day = (n % 30) + 1;
        return { year, month, day };
    }

    function ethiopianToGregorianFixed(ey, em, ed) {
        let jdn = (ey - 1) * 365 + Math.floor(ey / 4) + (em - 1) * 30 + ed + 1723855;
        const date = new Date((jdn - 2440588 - 0.5) * 86400000);
        return date;
    }

    function renderECPicker() {
        $('#ec-month-year-display').text(`${EC_MONTHS[currentViewMonth-1]} ${currentViewYear}`);
        const $grid = $('#ec-cal-grid').find('.ec-cal-day').remove().end();
        const startJDN = (currentViewYear - 1) * 365 + Math.floor(currentViewYear / 4) + (currentViewMonth - 1) * 30 + 1 + 1723855;
        const startDay = (startJDN + 1) % 7;
        for (let i = 0; i < startDay; i++) $grid.append('<div class="ec-cal-day muted"></div>');
        const daysInMonth = (currentViewMonth === 13) ? (currentViewYear % 4 === 3 ? 6 : 5) : 30;
        for (let d = 1; d <= daysInMonth; d++) {
            const isActive = selectedDate.year === currentViewYear && selectedDate.month === currentViewMonth && selectedDate.day === d;
            $grid.append(`<div class="ec-cal-day ${isActive?'active':''}" data-day="${d}">${d}</div>`);
        }
    }

    function updateInputs() {
        if (selectedDate.day === 0) return;
        const ecVal = `${selectedDate.day}/${selectedDate.month}/${selectedDate.year}`;
        $(`#${activePickerId}_trigger`).val(ecVal);
        $(`#${activePickerId}`).val(ecVal);

        const gDate = ethiopianToGregorianFixed(selectedDate.year, selectedDate.month, selectedDate.day);
        $(`#real_${activePickerId.replace('_at_ec','')}_time`).val(gDate.toISOString().slice(0, 10));
    }

    $('.ec-picker-trigger').on('click', function(e) {
        activePickerId = $(this).attr('id').replace('_trigger', '');
        const pos = $(this).offset();
        $('#ec-picker-popup').css({ top: pos.top + 50, left: pos.left }).fadeIn(200);
        const initial = gregorianToEthiopian(new Date());
        currentViewMonth = initial.month; currentViewYear = initial.year;
        renderECPicker();
    });

    $('#ec-hour-col').html([...Array(12).keys()].map(i => `<div class="ec-time-item ${i+1===1?'active':''}" data-val="${i+1}">${i+1}</div>`));
    $('#ec-min-col').html([...Array(60).keys()].map(i => `<div class="ec-time-item ${i===0?'active':''}" data-val="${i}">${i.toString().padStart(2,'0')}</div>`));

    $(document).on('click', '.ec-cal-day:not(.muted)', function() { selectedDate = {year:currentViewYear, month:currentViewMonth, day:parseInt($(this).data('day'))}; renderECPicker(); updateInputs(); });
    $(document).on('click', '#ec-hour-col .ec-time-item', function() { selectedTime.h = parseInt($(this).data('val')); $('#ec-hour-col .ec-time-item').removeClass('active'); $(this).addClass('active'); updateInputs(); });
    $(document).on('click', '#ec-min-col .ec-time-item', function() { selectedTime.m = parseInt($(this).data('val')); $('#ec-min-col .ec-time-item').removeClass('active'); $(this).addClass('active'); updateInputs(); });
    $('.ec-ampm-btn').on('click', function() { selectedTime.ampm = $(this).data('val'); $('.ec-ampm-btn').removeClass('active'); $(this).addClass('active'); updateInputs(); });

    $('#ec-prev-month').on('click', function() { currentViewMonth--; if (currentViewMonth < 1) { currentViewMonth = 13; currentViewYear--; } renderECPicker(); });
    $('#ec-next-month').on('click', function() { currentViewMonth++; if (currentViewMonth > 13) { currentViewMonth = 1; currentViewYear++; } renderECPicker(); });
    $('#ec-today-btn').on('click', function() { const t = gregorianToEthiopian(new Date()); selectedDate = t; currentViewMonth = t.month; currentViewYear = t.year; renderECPicker(); updateInputs(); });
    $('#ec-clear-btn').on('click', function() { selectedDate = {year:0,month:0,day:0}; $(`#${activePickerId}_trigger`).val(''); renderECPicker(); });

    $(document).on('click', function(e) { if (!$(e.target).closest('#ec-picker-popup, .ec-picker-trigger').length) $('#ec-picker-popup').fadeOut(200); });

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
            $('#real_start_time').val($('#start_time_gc').val());
            $('#real_end_time').val($('#end_time_gc').val());
        }
    });

    $('#start_time_gc, #end_time_gc').on('change', function() {
        const isStart = $(this).attr('id') === 'start_time_gc';
        $(`#real_${isStart ? 'start' : 'end'}_time`).val($(this).val());
    });

    // Map Picker Logic
    var map, marker, activeTarget;
    $('.btn-pick-map').on('click', function(e) {
        e.preventDefault();
        activeTarget = $('#' + $(this).data('target'));
        $('.btn-pick-map').removeClass('active');
        $(this).addClass('active');
        $('#map-picker, .map-controls').fadeIn();
        if (!map) {
            map = L.map('map-picker').setView([9.03, 38.74], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
            map.on('click', function(e) {
                if (marker) marker.setLatLng(e.latlng); else marker = L.marker(e.latlng).addTo(map);
                fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${e.latlng.lat}&lon=${e.latlng.lng}`)
                    .then(r => r.json())
                    .then(d => { activeTarget.val(d.display_name || `${e.latlng.lat}, ${e.latlng.lng}`); });
            });
        }
        setTimeout(() => map.invalidateSize(), 150);
    });
    $('#close-map').on('click', function() {
        $('#map-picker, .map-controls').fadeOut();
        $('.btn-pick-map').removeClass('active');
    });
});
</script>
@endsection
