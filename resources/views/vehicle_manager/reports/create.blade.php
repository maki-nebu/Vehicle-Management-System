@extends($layout)

@section('title', 'Generate New Report')

@section('content')
<div class="container-fluid" style="padding-top: 10px;">
    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Generate Report</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route($guard . '.dashboard') }}"><i class="zmdi zmdi-home"></i> Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route($routePrefix . '.index') }}">Reports</a></li>
                    <li class="breadcrumb-item active" style="color: #6366f1; font-weight: 600;">Generate</li>
                </ul>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12 text-right">
                <a href="{{ route($routePrefix . '.index') }}" class="btn btn-default btn-round btn-simple">
                    <i class="zmdi zmdi-arrow-left"></i> Back to History
                </a>
            </div>
        </div>
    </div>

    <div class="row clearfix">
        <div class="col-lg-12">
            <div class="card">
                <div class="header">
                    <h2>
                        <div class="header-icon"><i class="zmdi zmdi-file-plus"></i></div>
                        <div>
                            <strong>Report</strong> Configuration
                            <small>Configure filters for your system report</small>
                        </div>
                    </h2>
                </div>
                <div class="body p-4">
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="zmdi zmdi-alert-circle mr-2"></i>
                            <strong>{{ session('error') }}</strong>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <form action="{{ route($routePrefix . '.generate') }}" method="POST">
                        @csrf
                        <div class="row clearfix">
                            <!-- Report Type -->
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group mb-4">
                                    <label class="font-weight-bold">Report Category *</label>
                                    <select name="report_type" id="report_type" class="form-control" required>
                                        <option value="">-- Select Category --</option>
                                        <option value="vehicle_allocation">Vehicle Allocation Report</option>
                                        <option value="vehicle_request">Vehicle Request & Usage Report</option>
                                        <option value="driver_assignment">Driver Assignment Report</option>
                                        <option value="fuel_consumption">Fuel Consumption Report</option>
                                        <option value="complaints">Complaint & Resolution Report</option>
                                        <option value="overall_summary">Overall System Summary Report</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Date Range -->
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group mb-4">
                                    <label class="font-weight-bold">Date From</label>
                                    <input type="date" name="start_date" class="form-control" value="{{ date('Y-m-01') }}">
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group mb-4">
                                    <label class="font-weight-bold">Date To</label>
                                    <input type="date" name="end_date" class="form-control" value="{{ date('Y-m-d') }}">
                                </div>
                            </div>
                        </div>

                        <hr style="border-top: 1px solid #edf2f7; margin: 30px 0;">

                        <div class="row clearfix mt-3" id="additional-filters">
                            <!-- Additional Filters -->
                            <div class="col-lg-4 col-md-6 mb-4 filter-group" data-types="vehicle_allocation,vehicle_request,driver_assignment">
                                <div class="form-group">
                                    <label class="font-weight-bold">Search Name</label>
                                    <input type="text" name="employee_name" class="form-control" placeholder="Search by name...">
                                </div>
                            </div>
                            
                            <div class="col-lg-4 col-md-6 mb-4 filter-group" data-types="vehicle_allocation,vehicle_request,driver_assignment">
                                <div class="form-group">
                                    <label class="font-weight-bold">Select Employee</label>
                                    <select name="employee_id" class="form-control">
                                        <option value="">All Employees</option>
                                        @foreach($employees as $emp)
                                            <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-6 mb-4 filter-group" data-types="vehicle_allocation,vehicle_request,driver_assignment">
                                <div class="form-group">
                                    <label class="font-weight-bold">Select Department</label>
                                    <select name="department" class="form-control">
                                        <option value="">All Departments</option>
                                        @foreach($departments as $dept)
                                            <option value="{{ $dept }}">{{ $dept }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-6 mb-4 filter-group" data-types="vehicle_allocation,vehicle_request,complaints">
                                <div class="form-group">
                                    <label class="font-weight-bold">Request Status</label>
                                    <select name="status" class="form-control">
                                        <option value="">All Statuses</option>
                                        <option value="pending">Pending</option>
                                        <option value="approved">Approved</option>
                                        <option value="completed">Completed</option>
                                        <option value="rejected">Rejected</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-6 mb-4 filter-group" data-types="vehicle_request">
                                <div class="form-group">
                                    <label class="font-weight-bold">Destination Search</label>
                                    <input type="text" name="destination" class="form-control" placeholder="Search by destination...">
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-6 mb-4 filter-group" data-types="vehicle_allocation,vehicle_request,driver_assignment,fuel_consumption">
                                <div class="form-group">
                                    <label class="font-weight-bold">Vehicle</label>
                                    <select name="car_id" class="form-control">
                                        <option value="">All Vehicles</option>
                                        @foreach($vehicles as $vehicle)
                                            <option value="{{ $vehicle->id }}">{{ $vehicle->plate_number }} ({{ $vehicle->name }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-6 mb-4 filter-group" data-types="vehicle_allocation,vehicle_request,driver_assignment,fuel_consumption">
                                <div class="form-group">
                                    <label class="font-weight-bold">Driver</label>
                                    <select name="driver_id" class="form-control">
                                        <option value="">All Drivers</option>
                                        @foreach($drivers as $driver)
                                            <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-12 col-md-12">
                                <div id="filter-hint" class="alert alert-info py-2" style="border-radius: 10px; background: rgba(59, 130, 246, 0.1); color: #1e40af; border: none;">
                                    <i class="zmdi zmdi-info mr-2"></i> <strong>Note:</strong> Filters only apply when relevant to the selected report category.
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary btn-round px-4" style="background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%); color: white; padding: 14px 28px; border-radius: 12px; font-weight: 700;">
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

@section('javascript')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const reportTypeSelect = document.getElementById('report_type');
    const filterGroups = document.querySelectorAll('.filter-group');
    const filterHint = document.getElementById('filter-hint');

    function updateFilters() {
        const selectedType = reportTypeSelect.value;
        
        if (!selectedType || selectedType === 'overall_summary') {
            filterGroups.forEach(group => group.style.display = 'none');
            filterHint.style.display = (selectedType === 'overall_summary') ? 'none' : 'block';
            return;
        }

        filterGroups.forEach(group => {
            const applicableTypes = group.getAttribute('data-types') ? group.getAttribute('data-types').split(',') : [];
            if (applicableTypes.includes(selectedType)) {
                group.style.display = 'block';
            } else {
                group.style.display = 'none';
            }
        });
        filterHint.style.display = 'block';
    }

    reportTypeSelect.addEventListener('change', updateFilters);
    updateFilters();
});
</script>
@endsection

@section('css')
<style>
    /* Premium Form Styling */
    .card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }
    .card .header {
        padding: 30px;
        background: #f8fafc;
        border-bottom: 1px solid #edf2f7;
    }
    .card .body {
        padding: 40px;
    }
    .header-icon {
        float: left;
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #6366f1, #4338ca);
        color: #fff;
        text-align: center;
        line-height: 50px;
        border-radius: 12px;
        margin-right: 20px;
        font-size: 24px;
        box-shadow: 0 8px 20px rgba(99, 102, 241, 0.3);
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
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        color: #000;
    }
</style>
@endsection
