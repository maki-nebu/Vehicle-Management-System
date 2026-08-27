@extends('layouts.super')

@section('title', 'Generate System Report')

@push('css')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap');

    :root {
        --dash-bg: #f4f7fe;
        --accent-blue: #ff9800; /* Super admin uses orange mostly, but let's stick to theme */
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
        box-shadow: 0 0 0 4px rgba(255, 152, 0, 0.1) !important;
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
        box-shadow: 0 8px 25px rgba(255, 152, 0, 0.3);
        width: 100%;
    }

    .btn-preview-premium:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(255, 152, 0, 0.4);
        background: #e68a00;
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
@endpush

@section('content')
    <div class="no-print mb-4">
        <div class="row align-items-end">
            <div class="col-md-7">
                <h2 class="font-weight-800" style="font-size: 32px; color: #1a202c; letter-spacing: -1px;">Generate System Report</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb p-0 bg-transparent mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('super_admin.dashboard') }}"><i class="zmdi zmdi-home mr-1"></i> Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('super_admin.reports.index') }}">Reports</a></li>
                        <li class="breadcrumb-item active font-weight-bold" style="color: var(--accent-blue);">Generate</li>
                    </ol>
                </nav>
            </div>
            <div class="col-md-5 text-right">
                <div class="d-inline-flex align-items-center bg-white px-4 py-3 shadow-sm rounded-pill border" style="min-width: 180px;">
                    <i class="zmdi zmdi-calendar-note mr-3" style="font-size: 24px; color: var(--accent-blue);"></i>
                    <div class="text-left">
                        <span class="d-block font-weight-800 text-dark" style="font-size: 15px; line-height: 1.2;">{{ date('l, F d') }}</span>
                        <span class="text-muted font-weight-bold" style="font-size: 12px;">{{ date('Y') }}</span>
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
                        <h2 class="text-white font-weight-bold mb-1" style="font-size: 24px;">Report Filters</h2>
                        <p style="color: rgba(255,255,255,0.6); font-size: 14px; font-weight: 500;">Select criteria to generate a system-wide report</p>
                    </div>

                    <div class="p-5">
                        <form action="{{ route('super_admin.reports.generate') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label class="form-label-premium">Date From</label>
                                        <input type="date" name="date_from" class="form-control custom-input-premium" value="{{ date('Y-m-01') }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label class="form-label-premium">Date To</label>
                                        <input type="date" name="date_to" class="form-control custom-input-premium" value="{{ date('Y-m-d') }}">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label class="form-label-premium">Select Bureau / Company</label>
                                        <select name="company_name" class="form-control custom-input-premium">
                                            <option value="">All Bureaus</option>
                                            @foreach($companies as $cmp)
                                                <option value="{{ $cmp }}">{{ $cmp }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                            </div>

                            <button type="submit" class="btn-preview-premium">
                                <i class="zmdi zmdi-collection-pdf" style="font-size: 20px;"></i>
                                Preview Report
                            </button>

                            <div class="text-center mt-4">
                                <a href="{{ route('super_admin.reports.index') }}" class="text-muted font-weight-700" style="font-size: 13px; transition: color 0.2s;">
                                    Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
