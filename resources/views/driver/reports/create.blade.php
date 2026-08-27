@extends('layouts.driver')

@section('title', 'Generate Performance Report')

@section('content')
    <div class="block-header" style="background: transparent; box-shadow: none; border: none; padding: 0; margin-bottom: 20px;">
        <div class="row align-items-center">
            <div class="col-md-6 col-sm-12">
                <h2 class="mb-0 font-weight-bold" style="color: #000 !important; font-size: 24px;">{{ __('message.performance_report') ?? 'Performance Report' }}</h2>
                <ul class="breadcrumb" style="background: transparent; padding: 0; margin-top: 5px;">
                    <li class="breadcrumb-item"><a href="{{ route('driver.dashboard') }}" style="color: #000 !important; font-weight: 500;"><i class="zmdi zmdi-home" style="color: #000 !important;"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item active" style="color: #000 !important; font-weight: 600;">{{ __('message.performance_report') ?? 'Performance Report' }}</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card shadow-lg border-0" style="border-radius: 20px;">
                    <div class="header" style="background: #111827; padding: 30px; border: none; border-radius: 20px 20px 0 0;">
                        <h2 class="text-white mb-0" style="font-size: 20px;">{{ __('message.generate_report') ?? 'Generate Performance Report' }}</h2>
                        <p class="text-gray-400 small mt-2 mb-0">Select the period for your trip and fuel log</p>
                    </div>
                    <div class="body p-4">
                        <form action="{{ route('driver.reports.generate') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="font-weight-bold small text-muted text-uppercase mb-2">{{ __('message.date_from') ?? 'Date From' }}</label>
                                    <input type="date" name="date_from" class="form-control" value="{{ date('Y-m-01') }}" style="border-radius: 10px; height: 50px;">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="font-weight-bold small text-muted text-uppercase mb-2">{{ __('message.date_to') ?? 'Date To' }}</label>
                                    <input type="date" name="date_to" class="form-control" value="{{ date('Y-m-d') }}" style="border-radius: 10px; height: 50px;">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="font-weight-bold small text-muted text-uppercase mb-2">{{ __('message.request_status') ?? 'Request Status' }}</label>
                                    <select name="trip_status" class="form-control" style="border-radius: 10px; height: 50px;">
                                        <option value="">{{ __('message.all_statuses') ?? 'All Statuses' }}</option>
                                        <option value="pending">{{ __('message.pending') ?? 'Pending' }}</option>
                                        <option value="completed">{{ __('message.completed') ?? 'Completed' }}</option>
                                    </select>
                                </div>
                                
                                <div class="col-md-4 mb-3">
                                    <label class="font-weight-bold small text-muted text-uppercase mb-2">{{ __('message.search_name') ?? 'Search Name' }}</label>
                                    <input type="text" name="employee_name" class="form-control" placeholder="Search by name..." style="border-radius: 10px; height: 50px;">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="font-weight-bold small text-muted text-uppercase mb-2">{{ __('message.select_employee') ?? 'Select Employee' }}</label>
                                    <select name="employee_id" class="form-control" style="border-radius: 10px; height: 50px;">
                                        <option value="">{{ __('message.all_employees') ?? 'All Employees' }}</option>
                                        @foreach($employees as $emp)
                                            <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="font-weight-bold small text-muted text-uppercase mb-2">{{ __('message.select_department') ?? 'Select Department' }}</label>
                                    <select name="department" class="form-control" style="border-radius: 10px; height: 50px;">
                                        <option value="">{{ __('message.all_department') ?? 'All Department' }}</option>
                                        @foreach($departments as $dept)
                                            <option value="{{ $dept }}">{{ $dept }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label class="font-weight-bold small text-muted text-uppercase mb-2">{{ __('message.destination_search') ?? 'Destination Search' }}</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-white" style="border-radius: 10px 0 0 10px; border-right: none;"><i class="zmdi zmdi-pin"></i></span>
                                        </div>
                                        <input type="text" name="destination" class="form-control" placeholder="Search by destination..." style="border-radius: 0 10px 10px 0; height: 50px; border-left: none;">
                                    </div>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-secondary btn-round btn-lg btn-block shadow-lg mt-3" style="background: #888; border: none;">
                                <i class="zmdi zmdi-layers mr-2"></i> Preview Request Report
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
