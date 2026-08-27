@extends('layouts.employee')

@section('title', 'Generate Request History')

@section('content')
    <div class="block-header" style="margin-bottom: 20px;">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2 class="mb-0 font-weight-bold" style="color: #1a1a1a; font-size: 24px;">Generate Request History</h2>
                <ul class="breadcrumb" style="background: transparent; padding: 0; margin-top: 5px;">
                    <li class="breadcrumb-item"><a href="{{ route('employee.dashboard') }}"><i class="zmdi zmdi-home"></i> Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('employee.reports.index') }}">Reports</a></li>
                    <li class="breadcrumb-item active">Generate</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card premium-card">
                    <div class="header premium-header">
                        <h2>
                            <div class="header-icon"><i class="zmdi zmdi-filter-list"></i></div>
                            <div>
                                <strong>Request</strong> History Filters
                                <small>Filter your vehicle usage history for the report</small>
                            </div>
                        </h2>
                    </div>
                    <div class="body">
                        <form action="{{ route('employee.reports.generate') }}" method="POST">
                            @csrf
                            <div class="row clearfix">
                                <!-- Date Range -->
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group mb-4">
                                        <label>Date From</label>
                                        <input type="date" name="date_from" class="form-control bg-light" value="{{ date('Y-m-01') }}">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group mb-4">
                                        <label>Date To</label>
                                        <input type="date" name="date_to" class="form-control bg-light" value="{{ date('Y-m-d') }}">
                                    </div>
                                </div>
                            </div>

                            <hr>
                            
                            <div class="row clearfix">
                                <div class="col-lg-4 col-md-6">
                                    <div class="form-group mb-4">
                                        <label>Search Name (Optional)</label>
                                        <input type="text" name="employee_name" class="form-control bg-light" placeholder="Search by name...">
                                    </div>
                                </div>
                                
                                <div class="col-lg-4 col-md-6">
                                    <div class="form-group mb-4">
                                        <label>Select Employee (Optional)</label>
                                        <select name="employee_id" class="form-control bg-light">
                                            <option value="">All Employees</option>
                                            @foreach($employees as $emp)
                                                <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="col-lg-4 col-md-6">
                                    <div class="form-group mb-4">
                                        <label>Select Department (Optional)</label>
                                        <select name="department" class="form-control bg-light">
                                            <option value="">All Department</option>
                                            @foreach($departments as $dept)
                                                <option value="{{ $dept }}">{{ $dept }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="col-lg-4 col-md-6">
                                    <div class="form-group mb-4">
                                        <label>Request Status</label>
                                        <select name="status" class="form-control bg-light">
                                            <option value="">All Statuses</option>
                                            <option value="pending">{{ __('message.pending') ?? 'Pending' }}</option>
                                            <option value="approved">{{ __('message.approved') ?? 'Approved' }}</option>
                                            <option value="completed">{{ __('message.completed') ?? 'Completed' }}</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="col-lg-4 col-md-6">
                                    <div class="form-group mb-4">
                                        <label>Destination Search (Optional)</label>
                                        <input type="text" name="destination" class="form-control bg-light" placeholder="Search by destination...">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mt-4">
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary btn-round px-4">
                                        <i class="zmdi zmdi-play"></i> PREVIEW REQUEST REPORT
                                    </button>
                                    <button type="reset" class="btn btn-default btn-round btn-simple ml-2">RESET FILTERS</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')
<style>
    /* Premium Form Styling to Match Admin Dashboard */
    .premium-card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }
    .premium-card .premium-header {
        padding: 30px;
        background: #f8fafc;
        border-bottom: 1px solid #edf2f7;
    }
    .premium-card .body {
        padding: 40px;
    }
    .header-icon {
        float: left;
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #0f172a, #1e293b);
        color: #facc15;
        text-align: center;
        line-height: 50px;
        border-radius: 12px;
        margin-right: 20px;
        font-size: 24px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.3);
    }
    .form-group label {
        font-weight: 700;
        color: #475569;
        font-size: 13px;
        margin-bottom: 10px;
        display: block;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .form-control {
        border-radius: 12px;
        padding: 12px 18px;
        height: auto;
        border: 1px solid #e2e8f0;
        background-color: #f8fafc;
        font-size: 15px;
        color: #1e293b;
        transition: all 0.2s ease;
    }
    .form-control:focus {
        background-color: #fff;
        border-color: #0f172a;
        box-shadow: 0 0 0 4px rgba(15, 23, 42, 0.1);
        color: #000;
    }
    .btn-primary {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: #facc15;
        border: none !important;
        padding: 14px 28px !important;
        border-radius: 12px !important;
        font-weight: 700;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        box-shadow: 0 10px 20px rgba(15, 23, 42, 0.2);
    }
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 25px rgba(15, 23, 42, 0.3);
        color: #fff;
    }
    .btn-simple {
        border-radius: 12px !important;
        padding: 14px 28px !important;
        font-weight: 700;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 1px;
        border: 2px solid #e2e8f0 !important;
        color: #64748b !important;
        transition: all 0.3s ease;
    }
    .btn-simple:hover {
        background: #f1f5f9;
        color: #1e293b;
    }
    hr {
        border-top: 1px solid #edf2f7;
        margin: 30px 0;
    }
</style>
@endsection
