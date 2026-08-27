@extends('layouts.admin')

@section('title', 'Generate New Report')

@section('content')
    <div class="container-fluid" style="padding-top: 10px;">

<div class="container-fluid">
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
                <div class="body">
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="zmdi zmdi-alert-circle mr-2"></i>
                            <strong>{{ session('error') }}</strong>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <form action="{{ route('admin.reports.generate') }}" method="POST">
                        @csrf
                        <div class="row clearfix">
                            <!-- Report Type -->
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group mb-4">
                                    <label>Report Category</label>
                                    <select name="report_type" class="form-control" required>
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
                                    <label>Start Date</label>
                                    <input type="date" name="start_date" class="form-control" required value="{{ date('Y-m-01') }}">
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group mb-4">
                                    <label>End Date</label>
                                    <input type="date" name="end_date" class="form-control" required value="{{ date('Y-m-d') }}">
                                </div>
                            </div>
                        </div>

                        <hr>

                         <div class="row clearfix mt-3" id="additional-filters">
                             <!-- Additional Filters -->
                             <div class="col-lg-4 col-md-6 filter-group" data-apply="vehicle_allocation,vehicle_request,driver_assignment">
                                 <div class="form-group mb-4">
                                     <label>Department (Optional)</label>
                                     <select name="department" class="form-control">
                                         <option value="">All Departments</option>
                                         @foreach($departments as $dept)
                                             <option value="{{ $dept }}">{{ $dept }}</option>
                                         @endforeach
                                     </select>
                                 </div>
                             </div>

                             <div class="col-lg-4 col-md-6 filter-group" data-apply="vehicle_allocation,vehicle_request,driver_assignment,fuel_consumption">
                                 <div class="form-group mb-4">
                                     <label>Vehicle / Car (Optional)</label>
                                     <select name="car_id" class="form-control">
                                         <option value="">All Vehicles</option>
                                         @foreach($vehicles as $vehicle)
                                             <option value="{{ $vehicle->id }}">{{ $vehicle->plate_number }} ({{ $vehicle->name }})</option>
                                         @endforeach
                                     </select>
                                 </div>
                             </div>

                             <div class="col-lg-4 col-md-6 filter-group" data-apply="vehicle_allocation,vehicle_request,driver_assignment,fuel_consumption">
                                 <div class="form-group mb-4">
                                     <label>Driver (Optional)</label>
                                     <select name="driver_id" class="form-control">
                                         <option value="">All Drivers</option>
                                         @foreach($drivers as $driver)
                                             <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                                         @endforeach
                                     </select>
                                 </div>
                             </div>

                             <div class="col-lg-4 col-md-6 filter-group" data-apply="vehicle_allocation,vehicle_request,driver_assignment">
                                 <div class="form-group mb-4">
                                     <label>Employee / Requester (Optional)</label>
                                     <select name="employee_id" class="form-control">
                                         <option value="">All Employees</option>
                                         @foreach($employees as $emp)
                                             <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                                         @endforeach
                                     </select>
                                 </div>
                             </div>

                             <div class="col-lg-4 col-md-6 filter-group" data-apply="vehicle_allocation,vehicle_request,complaints">
                                 <div class="form-group mb-4">
                                     <label>Status Filter</label>
                                     <select name="status" class="form-control">
                                         <option value="">All Statuses</option>
                                         <option value="pending">Pending</option>
                                         <option value="approved">Approved</option>
                                         <option value="completed">Completed</option>
                                         <option value="rejected">Rejected</option>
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
                                 <button type="submit" class="btn btn-primary btn-round px-4">
                                     <i class="zmdi zmdi-play"></i> GENERATE PREVIEW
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.querySelector('select[name="report_type"]');
    const filterGroups = document.querySelectorAll('.filter-group');
    const filterHint = document.getElementById('filter-hint');

    function updateFilters() {
        const selectedType = typeSelect.value;
        if (!selectedType || selectedType === 'overall_summary') {
            filterGroups.forEach(group => group.style.display = 'none');
            filterHint.style.display = (selectedType === 'overall_summary') ? 'none' : 'block';
            return;
        }

        filterGroups.forEach(group => {
            const applicableTypes = group.getAttribute('data-apply').split(',');
            if (applicableTypes.includes(selectedType)) {
                group.style.display = 'block';
            } else {
                group.style.display = 'none';
            }
        });
        filterHint.style.display = 'block';
    }

    typeSelect.addEventListener('change', updateFilters);
    updateFilters(); // Run on load
});
</script>
</div>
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
    .btn-primary {
        background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%);
        color: white;
        border: none !important;
        padding: 14px 28px !important;
        border-radius: 12px !important;
        font-weight: 700;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2);
    }
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 25px rgba(99, 102, 241, 0.3);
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
