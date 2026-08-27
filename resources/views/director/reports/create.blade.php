@extends('layouts.director')

@section('title', __('message.generate_report'))

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap');

    :root {
        --dash-bg: #f4f7fe;
        --accent-blue: #435ebe;
        --card-white: #ffffff;
        --text-main: #2d3748;
        --text-muted: #718096;
        --glass-bg: rgba(255, 255, 255, 0.7);
        --premium-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
    }

    section.content {
        background-color: var(--dash-bg) !important;
        font-family: 'Outfit', sans-serif !important;
        padding: 30px !important;
    }

    .premium-form-card {
        background: var(--glass-bg);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-radius: 24px;
        border: 1px solid rgba(255, 255, 255, 0.5);
        box-shadow: var(--premium-shadow);
        overflow: hidden;
        transition: transform 0.3s ease;
    }

    .form-header-gradient {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        padding: 40px;
        position: relative;
    }

    .form-header-gradient::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--accent-blue);
        opacity: 0.6;
    }

    .form-label-premium {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: var(--accent-blue);
        margin-bottom: 12px;
        display: block;
    }

    .custom-input-premium {
        background: rgba(255, 255, 255, 0.8) !important;
        border: 1px solid rgba(226, 232, 240, 0.8) !important;
        border-radius: 14px !important;
        padding: 12px 18px !important;
        height: auto !important;
        font-size: 15px !important;
        font-weight: 500 !important;
        color: var(--text-main) !important;
        transition: all 0.3s !important;
    }

    .custom-input-premium:focus {
        background: #fff !important;
        border-color: var(--accent-blue) !important;
        box-shadow: 0 0 0 4px rgba(67, 94, 190, 0.1) !important;
    }

    .btn-preview-premium {
        background: var(--accent-blue);
        color: #fff !important;
        border: none;
        border-radius: 16px;
        padding: 16px 30px;
        font-weight: 700;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        transition: all 0.3s;
        box-shadow: 0 8px 25px rgba(67, 94, 190, 0.3);
        width: 100%;
    }

    .btn-preview-premium:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(67, 94, 190, 0.4);
        background: #364b9a;
    }

    .breadcrumb-item a {
        color: var(--text-muted);
        font-weight: 600;
        transition: color 0.2s;
    }

    .breadcrumb-item a:hover {
        color: var(--accent-blue);
        text-decoration: none;
    }

    .header-icon-box {
        width: 48px;
        height: 48px;
        background: rgba(255,255,255,0.1);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: #fff;
        margin-bottom: 20px;
    }
</style>
@stop

@section('content')
    <div class="no-print mb-4">
        <div class="row align-items-end">
            <div class="col-md-7">
                <h2 class="font-weight-800" style="font-size: 32px; color: #1a202c; letter-spacing: -1px;">{{ __('message.generate_report') }}</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb p-0 bg-transparent mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('director.dashboard') }}"><i class="zmdi zmdi-home mr-1"></i> {{ __('message.home') }}</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('director.reports.index') }}">{{ __('message.reports') }}</a></li>
                        <li class="breadcrumb-item active font-weight-bold" style="color: var(--accent-blue);">{{ __('message.generate') }}</li>
                    </ol>
                </nav>
            </div>
            <div class="col-md-5 text-right">
                <div class="d-inline-flex align-items-center bg-white px-4 py-3 shadow-sm rounded-pill border">
                    <i class="zmdi zmdi-calendar-note mr-3" style="font-size: 20px; color: var(--accent-blue);"></i>
                    <div class="text-left">
                        <span class="d-block font-weight-bold" style="font-size: 13px; line-height: 1;">{{ date('l, F d') }}</span>
                        <span class="text-muted small" style="font-size: 11px;">{{ date('Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="premium-form-card">
                    <div class="form-header-gradient">
                        <div class="header-icon-box">
                            <i class="zmdi zmdi-collection-text"></i>
                        </div>
                        <h2 class="text-white font-weight-bold mb-1" style="font-size: 24px;">{{ __('message.report_filters') }}</h2>
                        <p style="color: rgba(255,255,255,0.6); font-size: 14px; font-weight: 500;">{{ __('message.select_criteria') }}</p>
                    </div>

                    <div class="p-5">
                        <form action="{{ route('director.reports.generate') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label class="form-label-premium">{{ __('message.date_from') }}</label>
                                        <input type="date" name="date_from" class="form-control custom-input-premium" value="{{ date('Y-m-01') }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label class="form-label-premium">{{ __('message.date_to') }}</label>
                                        <input type="date" name="date_to" class="form-control custom-input-premium" value="{{ date('Y-m-d') }}">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label class="form-label-premium">{{ __('message.search_name') }}</label>
                                        <input type="text" name="employee_name" class="form-control custom-input-premium" placeholder="{{ __('message.search_by_name') }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label class="form-label-premium">{{ __('message.select_employee') }}</label>
                                        <select name="employee_id" class="form-control custom-input-premium">
                                            <option value="">{{ __('message.all_employees') }}</option>
                                            @foreach($employees as $emp)
                                                <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label class="form-label-premium">{{ __('message.select_department') }}</label>
                                        <select name="department" class="form-control custom-input-premium">
                                            <option value="">{{ __('message.all_departments') }}</option>
                                            @foreach($departments as $dept)
                                                <option value="{{ $dept }}">{{ $dept }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label class="form-label-premium">{{ __('message.request_status') }}</label>
                                        <select name="status" class="form-control custom-input-premium">
                                            <option value="">{{ __('message.all_statuses') }}</option>
                                            <option value="pending">{{ __('message.pending') }}</option>
                                            <option value="approved">{{ __('message.approved') }}</option>
                                            <option value="completed">{{ __('message.completed') }}</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group mb-5">
                                        <label class="form-label-premium">{{ __('message.destination_search') }}</label>
                                        <input type="text" name="destination" class="form-control custom-input-premium" placeholder="{{ __('message.search_by_destination') }}">
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn-preview-premium">
                                <i class="zmdi zmdi-collection-pdf" style="font-size: 20px;"></i>
                                {{ __('message.preview_report') }}
                            </button>

                            <div class="text-center mt-4">
                                <a href="{{ route('director.reports.index') }}" class="text-muted font-weight-700" style="font-size: 13px; transition: color 0.2s;">
                                    {{ __('message.cancel') }}
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
