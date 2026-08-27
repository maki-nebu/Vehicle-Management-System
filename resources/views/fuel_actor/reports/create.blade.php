@extends('layouts.fuel_actor')

@section('title', 'Generate Fuel Report')

@section('content')
    <div class="block-header">
        <div class="row align-items-center">
            <div class="col-md-6 col-sm-12">
                <h2 class="mb-0 font-weight-bold" style="color: #1a1a1a; font-size: 24px;">Generate Fuel Report</h2>
                <ul class="breadcrumb" style="background: transparent; padding: 0; margin-top: 5px;">
                    <li class="breadcrumb-item"><a href="{{ route('fuel.dashboard') }}"><i class="zmdi zmdi-home"></i> Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('fuel.reports.index') }}">Reports</a></li>
                    <li class="breadcrumb-item active">Generate</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card shadow-lg border-0" style="border-radius: 20px; overflow: hidden;">
                    <div class="header" style="background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%); padding: 30px; border: none;">
                        <h2 class="text-white mb-0"><i class="zmdi zmdi-gas-station mr-2"></i> Fuel Report Filters</h2>
                    </div>
                    <div class="body p-4">
                        <form action="{{ route('fuel.reports.generate') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-12 mb-4">
                                    <label class="font-weight-bold">Date From</label>
                                    <input type="date" name="date_from" class="form-control" value="{{ date('Y-m-01') }}">
                                </div>
                                <div class="col-md-12 mb-4">
                                    <label class="font-weight-bold">Date To</label>
                                    <input type="date" name="date_to" class="form-control" value="{{ date('Y-m-d') }}">
                                </div>
                                
                                <div class="col-md-6 mb-4">
                                    <label class="font-weight-bold">Search Name</label>
                                    <input type="text" name="employee_name" class="form-control" placeholder="Search by name...">
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="font-weight-bold">Select Employee</label>
                                    <select name="employee_id" class="form-control">
                                        <option value="">All Employees</option>
                                        @foreach($employees as $emp)
                                            <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-12 mb-4">
                                    <label class="font-weight-bold">Select Department</label>
                                    <select name="department" class="form-control">
                                        <option value="">All Department</option>
                                        @foreach(\App\Models\Employee::distinct('department')->pluck('department') as $dept)
                                            <option value="{{ $dept }}">{{ $dept }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-12 mb-4">
                                    <label class="font-weight-bold">Request Status</label>
                                    <select name="status" class="form-control">
                                        <option value="">All Statuses</option>
                                        <option value="pending">Pending</option>
                                        <option value="accepted">Accepted</option>
                                        <option value="completed">Completed</option>
                                    </select>
                                </div>

                                <div class="col-md-12 mb-4">
                                    <label class="font-weight-bold">Destination Search</label>
                                    <input type="text" name="destination" class="form-control" placeholder="Search by destination...">
                                </div>

                                <div class="col-md-6 mb-4 text-left">
                                    <label class="font-weight-bold">Driver</label>
                                    <select name="driver_id" class="form-control">
                                        <option value="">All Drivers</option>
                                        @foreach($drivers as $driver)
                                            <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 mb-4 text-left">
                                    <label class="font-weight-bold">Vehicle</label>
                                    <select name="car_id" class="form-control">
                                        <option value="">All Vehicles</option>
                                        @foreach($vehicles as $vehicle)
                                            <option value="{{ $vehicle->id }}">{{ $vehicle->plate_number }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-secondary btn-round btn-lg btn-block shadow-lg" style="background: #888; border: none;">
                                    <i class="zmdi zmdi-layers mr-2"></i> Preview Request Report
                                </button>
                                <a href="{{ route('fuel.reports.index') }}" class="btn btn-link text-muted mt-2">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
