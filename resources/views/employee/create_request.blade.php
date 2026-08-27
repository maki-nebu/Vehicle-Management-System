@extends('layouts.employee')

@section('title', __('message.new_request'))

@section('content')

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
    /* Map Picker Styles (Matching Employee) */
    #map-picker {
        height: 350px;
        width: 100%;
        border-radius: 12px;
        margin-top: 15px;
        display: none;
        border: 2px solid #e2e8f0;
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
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        padding: 8px 15px;
        font-size: 12px;
        font-weight: 700;
        color: #475569;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        box-shadow: 0 2px 5px rgba(0,0,0,0.02);
    }
    .btn-pick-map:hover {
        background: #fff;
        border-color: #facc15;
        color: #0f172a;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(250, 204, 21, 0.15);
    }
    .btn-pick-map.active {
        background: #1e293b;
        color: #facc15;
        border-color: #1e293b;
    }

    /* Phase Header Enhancement */
    .form-phase-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin: 40px 0 25px;
        padding-bottom: 12px;
        border-bottom: 1.5px solid #f1f5f9;
        position: relative;
    }
    .form-phase-header::after {
        content: '';
        position: absolute;
        bottom: -1.5px;
        left: 0;
        width: 80px;
        height: 1.5px;
        background: #facc15;
    }
    .phase-badge {
        width: 32px;
        height: 32px;
        background: #0f172a;
        color: #facc15;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 14px;
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.2);
    }
    .phase-title {
        font-weight: 800;
        color: #1e293b;
        font-size: 15px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Tab Switcher Styles */
    .tab-switcher {
        background: #f8fafc;
        padding: 6px;
        border-radius: 16px;
        display: inline-flex;
        width: 100%;
        border: 1px solid #f1f5f9;
        margin-top: 5px;
    }
    .tab-btn {
        flex: 1;
        padding: 12px 20px;
        border-radius: 12px;
        border: none;
        background: transparent;
        color: #94a3b8;
        font-weight: 800;
        font-size: 11px;
        text-transform: uppercase;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
    }
    .tab-btn.active {
        background: #fff;
        color: #0f172a;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        border: 1px solid #f1f5f9;
    }
    .tab-btn.active i { color: #facc15; }
    
    .info-badge-box {
        background: #f0fdf4;
        border: 1px solid #dcfce7;
        border-radius: 16px;
        padding: 15px 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        color: #166534;
        font-weight: 700;
        font-size: 14px;
        box-shadow: 0 4px 10px rgba(22, 101, 52, 0.03);
    }

    /* Premium Ethiopian Picker Styling */
    .ec-picker-popup {
        position: absolute !important;
        z-index: 999999 !important;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.15);
        display: none;
        width: 440px; /* IMPORTANT: Fixed width for grid */
        padding: 0;
        overflow: hidden;
        font-family: 'Inter', sans-serif;
        border: 1px solid #e2e8f0;
    }
    .ec-picker-content { display: flex !important; }
    .ec-cal-part { 
        width: 310px !important; 
        padding: 18px !important; 
        border-right: 1px solid #f1f5f9; 
        display: flex; 
        flex-direction: column; 
    }
    .ec-cal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
    .ec-cal-month-year { font-weight: 800; color: #0f172a; font-size: 14px; text-transform: uppercase; }
    .ec-cal-nav { display: flex; gap: 12px; }
    .ec-cal-nav i { cursor: pointer; font-size: 14px; color: #64748b; transition: color 0.2s; }
    .ec-cal-nav i:hover { color: #facc15; }
    
    .ec-cal-grid { 
        display: grid !important; 
        grid-template-columns: repeat(7, 1fr) !important; 
        text-align: center; 
        gap: 2px;
    }
    .ec-cal-weekday { 
        font-size: 10px; 
        color: #94a3b8; 
        font-weight: 800; 
        padding-bottom: 12px; 
        text-transform: uppercase; 
    }
    .ec-cal-day { 
        font-size: 12px; 
        color: #334155; 
        padding: 8px 0; 
        cursor: pointer; 
        border-radius: 8px; 
        font-weight: 600;
        transition: all 0.2s;
    }
    .ec-cal-day:hover { background: #f8fafc; color: #0f172a; }
    .ec-cal-day.active { background: #0f172a !important; color: #facc15 !important; font-weight: 800; }
    .ec-cal-day.muted { color: #cbd5e1; }
    
    .ec-time-part { 
        width: 160px !important; 
        padding: 18px 10px; 
        background: #f8fafc; 
        display: flex; 
        flex-direction: column; 
        border-radius: 0 16px 16px 0;
    }
    .ec-time-scroll-container {
        display: flex;
        gap: 8px;
        flex: 1;
        overflow: hidden;
        margin-bottom: 15px;
    }
    .ec-time-column-wrapper {
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    .ec-time-label { 
        font-size: 10px; 
        font-weight: 800; 
        color: #94a3b8; 
        text-transform: uppercase; 
        text-align: center;
        margin-bottom: 8px;
    }
    .ec-time-scroll-col {
        height: 180px;
        overflow-y: auto;
        padding-right: 5px;
        scrollbar-width: none; /* Hide scrollbar Firefox */
    }
    .ec-time-scroll-col::-webkit-scrollbar { display: none; } /* Hide scrollbar Chrome */
    
    .ec-time-item {
        padding: 8px 5px;
        text-align: center;
        font-size: 13px;
        font-weight: 700;
        color: #64748b;
        cursor: pointer;
        border-radius: 8px;
        margin-bottom: 2px;
        transition: all 0.2s;
    }
    .ec-time-item:hover { background: #e2e8f0; color: #0f172a; }
    .ec-time-item.active { background: #facc15 !important; color: #0f172a !important; }

    .ec-ampm-switch {
        display: flex;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 4px;
        margin-top: auto;
    }
    .ec-ampm-btn {
        flex: 1;
        padding: 6px 0;
        text-align: center;
        font-size: 11px;
        font-weight: 800;
        color: #94a3b8;
        cursor: pointer;
        border-radius: 7px;
        transition: all 0.2s;
    }
    .ec-ampm-btn.active {
        background: #0f172a;
        color: #facc15;
    }
    
    .ec-picker-footer { 
        display: flex; 
        justify-content: space-between; 
        padding: 15px 18px; 
        border-top: 1px solid #f1f5f9; 
        background: #fff;
    }
    .ec-footer-link { color: #0f172a; font-weight: 800; font-size: 12px; cursor: pointer; text-decoration: none; }
    .ec-footer-link:hover { color: #facc15; }

    /* Date Picker Overflow & Context Fix */
    section.content, .container-fluid, .row, .col-lg-12, .card, .card .body {
        overflow: visible !important;
    }

    /* Spacing Fix */
    .block-header { margin-bottom: 30px !important; }
    .container-fluid { padding: 0 25px !important; }
    .card .body { padding: 40px !important; }
    .form-group label { color: #64748b; font-weight: 800; margin-bottom: 10px; }
    .form-control { 
        border: 1.5px solid #cbd5e1; 
        background: #f8fafc !important; 
        height: 52px;
        border-radius: 14px;
        padding: 0 20px;
        font-size: 14px;
        font-weight: 500;
        color: #1e293b !important;
        transition: all 0.3s ease;
        box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);
    }
    .form-control:focus { 
        border-color: #facc15; 
        box-shadow: 0 0 0 4px rgba(250, 204, 21, 0.1); 
        background: #fff !important;
    }
    </style>

    <div class="block-header">
        <div class="row align-items-center">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>{{ __('message.new_request') }}</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('employee.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('message.new_request') }}</li>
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
                        <h2>{{ __('message.create') }} {{ __('message.vehicle_requests') }}</h2>
                    </div>
                    <div class="body" style="padding: 30px;">
                        @if(isset($hasPending) && $hasPending)
                            <div class="alert alert-warning d-flex align-items-center mb-4" role="alert" style="border-radius: 12px; background-color: #fffbeb; border: 1px solid #fcd34d; color: #92400e;">
                                <i class="zmdi zmdi-alert-triangle mr-3" style="font-size: 28px; color: #d97706;"></i>
                                <div>
                                    <h5 class="alert-heading mb-1" style="font-weight: 700; font-size: 16px;">Pending Request Active</h5>
                                    <p class="mb-0" style="font-size: 14px;">You already have a request waiting for approval. Please wait for a response before submitting a new request.</p>
                                </div>
                            </div>
                        @endif
                        <form action="{{ route('employee.requests.store') }}" method="POST">
                            @csrf
                            <div class="row clearfix">
                                <!-- SECTION 1: ROUTE DETAILS -->
                                <div class="col-md-12">
                                    <div class="form-phase-header">
                                        <div class="phase-badge">01</div>
                                        <div class="phase-title">Route & Destination</div>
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
                                                <input type="text" name="start_location" id="start_location" class="form-control" value="{{ old('start_location', Auth::guard('employee')->user()->company_name) }}" placeholder="{{ __('message.enter_start_location_placeholder') }}" required>
                                            </div>
                                        </div>

                                        <!-- Destination -->
                                        <div class="col-md-6">
                                            <div class="form-group pb-0">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <label class="mb-0">{{ __('message.destination_end_location') }} *</label>
                                                    <button type="button" class="btn-pick-map" data-target="destination" style="height: 30px;">
                                                        <i class="zmdi zmdi-pin-drop"></i> Pick Map
                                                    </button>
                                                </div>
                                                <input type="text" name="end_location" id="destination" class="form-control" value="{{ old('end_location') }}" placeholder="{{ __('message.enter_destination_placeholder') }}" required>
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
                                    <div class="form-phase-header">
                                        <div class="phase-badge">02</div>
                                        <div class="phase-title">Passenger Group</div>
                                    </div>
                                <div class="row mb-5">
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label>{{ __('message.passenger_type') ?? 'Passenger Type' }}</label>
                                            <div class="tab-switcher">
                                                <button type="button" class="tab-btn passenger-toggle active" data-value="self">
                                                    <i class="zmdi zmdi-account"></i> {{ __('message.self') ?? 'Self' }}
                                                </button>
                                                <button type="button" class="tab-btn passenger-toggle" data-value="group">
                                                    <i class="zmdi zmdi-accounts"></i> {{ __('message.group') ?? 'Group' }}
                                                </button>
                                                <input type="hidden" name="passenger_type" id="passenger_type_input" value="self">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-7">
                                        <div id="self-display-box" style="display: flex; margin-top: 15px;">
                                            <div class="info-badge-box w-100">
                                                <i class="zmdi zmdi-info-outline"></i>
                                                <span>{{ __('message.passenger') ?? 'Passenger' }}: <strong>{{ Auth::guard('employee')->user()->name }}</strong></span>
                                            </div>
                                            <!-- This hidden input is for SELF mode -->
                                            <input type="hidden" id="self-passenger-name" value="{{ Auth::guard('employee')->user()->name }}">
                                        </div>
                                        <div id="group-input-box" style="display: none; margin-top: 5px;">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group mb-2">
                                                        <label>Select Department</label>
                                                        <select id="passenger-dept-select" class="form-control" style="height: 40px; font-size: 13px;">
                                                            <option value="">-- Choose Dept --</option>
                                                            @foreach($departments as $dept)
                                                                <option value="{{ $dept->name }}">{{ $dept->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group mb-2">
                                                        <label>Select Employee(s)</label>
                                                        <select id="passenger-emp-select" class="form-control" style="height: 40px; font-size: 13px;">
                                                            <option value="">-- Choose Employee --</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-12 mt-2">
                                                    <div id="selected-passengers-tags" class="d-flex flex-wrap gap-2" style="gap: 8px;">
                                                        <!-- Tags will appear here -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Main Hidden Input that gets submitted -->
                                        <input type="hidden" name="passenger_name" id="main-passenger-name" value="{{ Auth::guard('employee')->user()->name }}">
                                    </div>
                                </div>

                                <!-- SECTION 3: SCHEDULE -->
                                <div class="col-md-12">
                                    <div class="form-phase-header">
                                        <div class="phase-badge">03</div>
                                        <div class="phase-title">Trip Schedule</div>
                                    </div>
                                <div class="row mb-5">
                                    <div class="col-md-12 mb-4">
                                        <div class="form-group">
                                            <label>{{ __('message.calendar_type') ?? 'Calendar Type' }}</label>
                                            <div class="tab-switcher" style="max-width: 400px;">
                                                <button type="button" class="tab-btn calendar-toggle active" data-value="gc">
                                                    <i class="zmdi zmdi-globe"></i> {{ __('message.gregorian') ?? 'Gregorian (GC)' }}
                                                </button>
                                                <button type="button" class="tab-btn calendar-toggle" data-value="ec">
                                                    <i class="zmdi zmdi-flag"></i> {{ __('message.ethiopian') ?? 'Ethiopian (EC)' }}
                                                </button>
                                                <input type="hidden" name="calendar_mode" id="calendar_mode_input" value="gc">
                                            </div>
                                        </div>
                                    </div>

                                        <!-- Start Date -->
                                        <div class="col-md-6">
                                            <div class="form-group mb-4">
                                                <label>{{ __('message.start_date') }} *</label>
                                                
                                                <div id="gc-start-container">
                                                    <input type="date" id="start_time_gc" class="form-control date-input-gc" value="{{ old('start_time', now()->format('Y-m-d')) }}">
                                                </div>

                                                <div id="ec-start-container" class="ec-input-wrapper" style="display: none; position: relative;">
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

                                                <input type="hidden" name="start_time" id="real_start_time" value="{{ old('start_time', now()->format('Y-m-d')) }}" required>
                                                <input type="hidden" name="start_at_ec" id="real_start_at_ec" value="{{ old('start_at_ec') }}">
                                            </div>
                                        </div>

                                        <!-- Return/End Date -->
                                        <div class="col-md-6">
                                            <div class="form-group mb-4">
                                                <label>{{ __('message.return_date') ?? 'Return Date' }} *</label>
                                                
                                                <div id="gc-end-container">
                                                    <input type="date" id="end_time_gc" class="form-control date-input-gc" value="{{ old('end_time', now()->addDays(1)->format('Y-m-d')) }}">
                                                </div>

                                                <div id="ec-end-container" class="ec-input-wrapper" style="display: none; position: relative;">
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

                                                <input type="hidden" name="end_time" id="real_end_time" value="{{ old('end_time', now()->addDays(1)->format('Y-m-d')) }}" required>
                                                <input type="hidden" name="end_at_ec" id="real_end_at_ec" value="{{ old('end_at_ec') }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- SECTION 4: ADDITIONAL INFO -->
                                <div class="col-md-12">
                                    <div class="form-phase-header">
                                        <div class="phase-badge">04</div>
                                        <div class="phase-title">Additional Context</div>
                                    </div>
                                    <div class="form-group">
                                        <label>{{ __('message.purpose') }} *</label>
                                        <textarea name="purpose" class="form-control" rows="3" placeholder="{{ __('message.describe_purpose_placeholder') }}" required>{{ old('purpose', 'Official work trip.') }}</textarea>
                                        @error('purpose')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <!-- URGENT / DIRECT TO VM CHECKBOX -->
                                    <div class="border p-3 mt-3 mb-4" style="border-radius: 12px; border-color: #fca5a5 !important; background-color: #fef2f2;">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="is_urgent" name="is_urgent" value="1">
                                            <label class="custom-control-label font-weight-bold text-danger" for="is_urgent" style="cursor: pointer; display: inline-block; font-size: 14px; padding-top: 2px;">
                                                <i class="zmdi zmdi-alert-circle mr-1" style="font-size: 16px; vertical-align: text-bottom;"></i> Send Directly to Vehicle Manager (Emergency / DH Unavailable)
                                            </label>
                                        </div>
                                        <p class="text-muted mb-0 mt-1" style="padding-left: 24px; font-size: 13px;">Check this if your Department Head is not present or unable to approve. Vehicle Manager will review it directly.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row clearfix mt-3">
                                <div class="col-sm-12">
                                    <button type="submit" class="btn btn-premium px-5" {{ (isset($hasPending) && $hasPending) ? 'disabled' : '' }} style="{{ (isset($hasPending) && $hasPending) ? 'opacity: 0.6; cursor: not-allowed;' : '' }}">
                                        <i class="zmdi zmdi-check"></i> {{ __('message.submit_request') }}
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

    <!-- Cambodian Date Picker Popup -->
    <div id="ec-picker-popup" class="ec-picker-popup">
        <div class="ec-picker-content">
            <!-- Calendar Part -->
            <div class="ec-cal-part">
                <div class="ec-cal-header">
                    <div class="ec-cal-month-year">
                        <span id="ec-current-label">December 2025</span>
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
            <!-- Time Part -->
            <div class="ec-time-part">
                <div class="ec-time-scroll-container">
                    <div class="ec-time-column-wrapper">
                        <span class="ec-time-label">Hour</span>
                        <div id="ec-hour-col" class="ec-time-scroll-col"></div>
                    </div>
                    <div class="ec-time-column-wrapper">
                        <span class="ec-time-label">Min</span>
                        <div id="ec-min-col" class="ec-time-scroll-col"></div>
                    </div>
                </div>
                <div class="ec-ampm-switch">
                    <div class="ec-ampm-btn active" data-value="AM">AM</div>
                    <div class="ec-ampm-btn" data-value="PM">PM</div>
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

    // === FIX: Move EC picker to BODY to avoid clipping ===
    if (!$('#ec-picker-popup').parent().is('body')) {
        $('body').append($('#ec-picker-popup'));
    }

    // --- Core Ethiopian Logic ---
    function getDaysInECMonth(month, year) {
        if (month < 13) return 30;
        return (year % 4 === 3) ? 6 : 5;
    }

    function ethiopianToGregorian(y, m, d) {
        const era = 1723856;
        const jdn = (y - 1) * 365 + Math.floor(y / 4) + (m - 1) * 30 + d + era;
        let l = jdn + 68569;
        let n = Math.floor((4 * n + 3) / 146097); 
        return new Date(100 * (Math.floor((4 * (jdn + 68569)) / 146097) - 49) + Math.floor((4000 * (jdn + 68569 - Math.floor((146097 * Math.floor((4 * (jdn + 68569)) / 146097) + 3) / 4) + 1)) / 1461001), 0, 1);
    }
    
    function ethiopianToGregorianFixed(y, m, d) {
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
        if (month > 9 || (month === 9 && day >= 11)) { ey = year - 7; } 
        else { ey = year - 8; }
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

    // --- Picker UI Logic ---
    function renderECPicker() {
        $('#ec-current-label').text(`${amharicMonths[currentViewMonth - 1]} ${currentViewYear}`);
        const $daysGrid = $('#ec-cal-days');
        $daysGrid.empty();
        const firstGC = ethiopianToGregorianFixed(currentViewYear, currentViewMonth, 1);
        const startDay = firstGC.getDay();
        for (let b = 0; b < startDay; b++) { $daysGrid.append('<div class="ec-cal-day muted"></div>'); }
        const daysInMonth = getDaysInECMonth(currentViewMonth, currentViewYear);
        for (let d = 1; d <= daysInMonth; d++) {
            const isActive = (selectedDate.year === currentViewYear && selectedDate.month === currentViewMonth && selectedDate.day === d);
            const $dayEl = $(`<div class="ec-cal-day ${isActive ? 'active' : ''}">${d}</div>`);
            $dayEl.on('click', function() {
                selectedDate = { year: currentViewYear, month: currentViewMonth, day: d };
                renderECPicker();
                updateInputs();
            });
            $daysGrid.append($dayEl);
        }
        for (let t = (startDay + daysInMonth); t < 42; t++) { $daysGrid.append('<div class="ec-cal-day muted"></div>'); }
    }

    function initTimeCols() {
        const $hCol = $('#ec-hour-col');
        const $mCol = $('#ec-min-col');
        $hCol.empty(); $mCol.empty();
        for (let h = 1; h <= 12; h++) {
            const val = h.toString().padStart(2, '0');
            const $el = $(`<div class="ec-time-item ${selectedTime.hour == h ? 'active' : ''}" data-val="${h}">${val}</div>`);
            $el.on('click', function() {
                selectedTime.hour = h;
                $hCol.find('.ec-time-item').removeClass('active');
                $(this).addClass('active');
                updateInputs();
            });
            $hCol.append($el);
        }
        for (let m = 0; m < 60; m += 5) {
            const val = m.toString().padStart(2, '0');
            const $el = $(`<div class="ec-time-item ${selectedTime.minute == m ? 'active' : ''}" data-val="${m}">${val}</div>`);
            $el.on('click', function() {
                selectedTime.minute = m;
                $mCol.find('.ec-time-item').removeClass('active');
                $(this).addClass('active');
                updateInputs();
            });
            $mCol.append($el);
        }
    }



    $('.ec-ampm-btn').on('click', function() {
        $('.ec-ampm-btn').removeClass('active');
        $(this).addClass('active');
        selectedTime.ampm = $(this).data('value');
        updateInputs();
    });

    function updateInputs() {
        if (!activePickerId) return;
        const isStart = activePickerId.includes('start');
        const targetInput = $(`#${activePickerId}_trigger`);
        if (selectedDate.year && selectedDate.day) {
            const dateStr = `${amharicMonths[selectedDate.month - 1]} ${selectedDate.day}, ${selectedDate.year}`;
            targetInput.val(dateStr);
            const gcDate = ethiopianToGregorianFixed(selectedDate.year, selectedDate.month, selectedDate.day);
            const gcStr = `${gcDate.getFullYear()}-${String(gcDate.getMonth()+1).padStart(2, '0')}-${String(gcDate.getDate()).padStart(2, '0')}`;
            const ecStr = `${selectedDate.year}-${String(selectedDate.month).padStart(2, '0')}-${String(selectedDate.day).padStart(2, '0')}`;
            $(`#real_${isStart ? 'start' : 'end'}_time`).val(gcStr);
            $(`#real_${isStart ? 'start' : 'end'}_at_ec`).val(ecStr);
        }
    }

    $('.ec-picker-trigger').on('click', function(e) {
        e.stopPropagation();
        const trigger = $(this);
        activePickerId = trigger.attr('id').replace('_trigger', '');
        const triggerOffset = trigger.offset();
        const triggerWidth = trigger.outerWidth();
        const popup = $('#ec-picker-popup');
        const popupWidth = popup.outerWidth();
        const popupHeight = popup.outerHeight();
        const windowWidth = $(window).width();
        const windowHeight = $(window).height();
        const scrollTop = $(window).scrollTop();
        
        let leftPos = triggerOffset.left;
        let topPos = triggerOffset.top + trigger.outerHeight() + 6;

        // X-Axis adjustment
        if (leftPos + popupWidth > windowWidth - 20) {
            leftPos = windowWidth - popupWidth - 20;
        }
        leftPos = Math.max(10, leftPos);

        // Y-Axis (Top/Bottom Flip)
        if (topPos + popupHeight > scrollTop + windowHeight) {
            topPos = triggerOffset.top - popupHeight - 6;
        }

        $('#ec-picker-popup').css({
            top: topPos,
            left: leftPos
        }).fadeIn(120);
        
        renderECPicker();
        initTimeCols();
    });

    $('#ec-prev-month').on('click', function() {
        currentViewMonth--;
        if (currentViewMonth < 1) { currentViewMonth = 13; currentViewYear--; }
        renderECPicker();
    });

    $('#ec-next-month').on('click', function() {
        currentViewMonth++;
        if (currentViewMonth > 13) { currentViewMonth = 1; currentViewYear++; }
        renderECPicker();
    });

    $('#ec-today-btn').on('click', function() {
        const today = gregorianToEthiopian(new Date());
        selectedDate = today; currentViewMonth = today.month; currentViewYear = today.year;
        renderECPicker(); updateInputs();
    });

    $('#ec-clear-btn').on('click', function() {
        selectedDate = { year: 0, month: 0, day: 0 };
        $(`#${activePickerId}_trigger`).val('');
        $(`#real_${activePickerId.includes('start') ? 'start' : 'end'}_time`).val('');
        $(`#real_${activePickerId.includes('start') ? 'start' : 'end'}_at_ec`).val('');
        renderECPicker();
        $('#ec-picker-popup').fadeOut(200);
    });

    $(document).on('click', function(e) {
        if (!$(e.target).closest('#ec-picker-popup, .ec-picker-trigger').length) { $('#ec-picker-popup').fadeOut(200); }
    });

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
            // Sync values
            $('#real_start_time').val($('#start_time_gc').val());
            $('#real_end_time').val($('#end_time_gc').val());
        }
    });

    $('#start_time_gc, #end_time_gc').on('change', function() {
        const isStart = $(this).attr('id') === 'start_time_gc';
        $(`#real_${isStart ? 'start' : 'end'}_time`).val($(this).val());
    });

    // --- Map Picker Logic (Matching Employee) ---
    var map, marker;
    var activeLocationField = '';

    function initMap() {
        if (map) return;
        map = L.map('map-picker').setView([9.0192, 38.7525], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        marker = L.marker([9.0192, 38.7525], { draggable: true }).addTo(map);

        map.on('click', function(e) {
            marker.setLatLng(e.latlng);
            updateLocationFromMarker(e.latlng);
        });

        marker.on('dragend', function(e) {
            updateLocationFromMarker(marker.getLatLng());
        });
    }

    function updateLocationFromMarker(latlng) {
        if (!activeLocationField) return;
        
        // Reverse geocoding using Nominatim
        fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${latlng.lat}&lon=${latlng.lng}`)
            .then(response => response.json())
            .then(data => {
                const address = data.display_name;
                $(`#${activeLocationField}`).val(address);
            });
    }

    $('.btn-pick-map').on('click', function() {
        const target = $(this).data('target');
        
        if (activeLocationField === target && $('#map-picker').is(':visible')) {
            $('#map-picker').slideUp();
            $('.map-controls').hide();
            $(this).removeClass('active');
            activeLocationField = '';
        } else {
            $('.btn-pick-map').removeClass('active');
            $(this).addClass('active');
            activeLocationField = target;
            $('#map-picker').slideDown(function() {
                initMap();
                map.invalidateSize();
            });
            $('.map-controls').show();
        }
    });

    $('#close-map').on('click', function() {
        $('#map-picker').slideUp();
        $('.map-controls').hide();
        $('.btn-pick-map').removeClass('active');
        activeLocationField = '';
    });

    // ====== PASSENGER SELECTION LOGIC ======
    let selectedGroupPassengers = [];

    $('.passenger-toggle').on('click', function() {
        const val = $(this).data('value');
        $('.passenger-toggle').removeClass('active');
        $(this).addClass('active');
        $('#passenger_type_input').val(val);

        if (val === 'self') {
            $('#self-display-box').fadeIn();
            $('#group-input-box').hide();
            $('#main-passenger-name').val($('#self-passenger-name').val());
        } else {
            $('#self-display-box').hide();
            $('#group-input-box').fadeIn();
            updateMainPassengerInput();
        }
    });

    $('#passenger-dept-select').on('change', function() {
        const deptName = $(this).val();
        const $empSelect = $('#passenger-emp-select');
        $empSelect.html('<option value="">Loading...</option>');
        
        if(deptName) {
            $.ajax({
                url: "{{ route('employee.get_employees_by_department') }}",
                data: { departments: [deptName] },
                success: function(data) {
                    let opts = '<option value="">-- Choose Employee --</option>';
                    data.forEach(emp => {
                        opts += `<option value="${emp.name}">${emp.name}</option>`;
                    });
                    $empSelect.html(opts);
                },
                error: function() {
                    $empSelect.html('<option value="">Error fetching employees</option>');
                }
            });
        } else {
            $empSelect.html('<option value="">-- Choose Employee --</option>');
        }
    });

    $('#passenger-emp-select').on('change', function() {
        const val = $(this).val();
        if(val && !selectedGroupPassengers.includes(val)) {
            selectedGroupPassengers.push(val);
            renderPassengerTags();
            updateMainPassengerInput();
        }
        $(this).val(''); // Reset
    });

    window.removePassengerTag = function(name) {
        selectedGroupPassengers = selectedGroupPassengers.filter(p => p !== name);
        renderPassengerTags();
        updateMainPassengerInput();
    };

    function renderPassengerTags() {
        const $container = $('#selected-passengers-tags');
        $container.empty();
        selectedGroupPassengers.forEach(p => {
            $container.append(`
                <span class="badge badge-info p-2" style="font-size: 12px; display: inline-flex; align-items: center; gap: 5px;">
                    ${p} <i class="zmdi zmdi-close" style="cursor: pointer;" onclick="removePassengerTag('${p}')"></i>
                </span>
            `);
        });
    }

    function updateMainPassengerInput() {
        if ($('#passenger_type_input').val() === 'group') {
            $('#main-passenger-name').val(selectedGroupPassengers.join(', '));
        } else {
            $('#main-passenger-name').val($('#self-passenger-name').val());
        }
    }

    // Handle initial state if needed (though it defaults to self)
    if ($('#passenger_type_input').val() === 'group') {
        $('.passenger-toggle[data-value="group"]').trigger('click');
    }

    // Initialize EC Date to Today by default if empty
    setTimeout(function() {
        if(!$('#start_time_ec_trigger').val()) {
            const t = gregorianToEthiopian(new Date());
            selectedDate = t; 
            currentViewMonth = t.month; 
            currentViewYear = t.year;
            
            // Render picker to update view state
            renderECPicker();
            
            // Set Start Date
            activePickerId = 'start_time_ec'; 
            updateInputs();
            activePickerId = null; 
        }
    }, 100);

});
</script>
@endsection