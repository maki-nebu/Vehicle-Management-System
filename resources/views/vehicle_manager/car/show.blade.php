@extends('layouts.vehicle_manager')

@section('title', 'Car Details')

@section('css')
<style>
    /* Premium Dark Styling */
    .card .header {
        background: #1a1a2e;
        padding: 20px 25px;
        border-bottom: 1px solid #252542;
        border-radius: 4px 4px 0 0;
        position: relative;
    }

    .card .header::before {
        content: '';
        position: absolute;
        left: 0;
        top: 20%;
        bottom: 20%;
        width: 4px;
        background: #f1c40f;
        border-radius: 0 4px 4px 0;
    }

    .card .header h2 {
        margin: 0;
        font-weight: 400;
        font-size: 20px;
        color: #fff;
        display: flex;
        align-items: center;
    }

    .card .header h2 strong {
        font-weight: 700;
        color: #f1c40f;
        margin-right: 5px;
    }

    .header-icon {
        background: rgba(255, 255, 255, 0.1);
        color: #f1c40f;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        text-align: center;
        line-height: 38px;
        margin-right: 12px;
        font-size: 18px;
    }

    .section-title {
        color: #1a1a2e;
        border-bottom: 2px solid #f1c40f;
        padding-bottom: 8px;
        margin-bottom: 20px;
        margin-top: 10px;
        font-size: 1.1rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .detail-item {
        margin-bottom: 20px;
        padding: 15px;
        background: #f8f9fa;
        border-left: 3px solid #1a1a2e;
        border-radius: 0 4px 4px 0;
    }

    .detail-label {
        color: #666;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 5px;
    }

    .detail-value {
        color: #1a1a2e;
        font-size: 16px;
        font-weight: 700;
    }

    .car-image-container {
        text-align: center;
        padding: 20px;
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 8px;
        margin-bottom: 25px;
    }

    .car-image-container img {
        max-width: 100%;
        height: auto;
        border-radius: 4px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .badge-status {
        padding: 8px 15px;
        border-radius: 50px;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 1px;
    }

    .btn-round {
        border-radius: 30px;
        padding: 10px 25px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .info-box-2 {
        cursor: default;
        position: relative;
        overflow: hidden;
        margin-bottom: 30px;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        display: flex;
        align-items: center;
        padding: 20px;
    }

    .info-box-2 .icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: #1a1a2e;
        color: #f1c40f;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-right: 20px;
    }

    .info-box-2 .content {
        flex: 1;
    }

    .info-box-2 .text {
        font-size: 13px;
        color: #666;
        margin-bottom: 5px;
    }

    .info-box-2 .number {
        font-size: 20px;
        font-weight: 700;
        color: #1a1a2e;
    }

    .requests-table th {
        background: #1a1a2e;
        color: #fff;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 0.5px;
    }

    .badge-trip {
        padding: 5px 10px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 600;
    }

    .badge-pending { background: #fff3cd; color: #856404; }
    .badge-approved { background: #d4edda; color: #155724; }
    .badge-rejected { background: #f8d7da; color: #721c24; }
    .badge-completed { background: #d1ecf1; color: #0c5460; }
</style>
@endsection

@section('content')
    <div class="block-header">

        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Car Details
                    <small>Comprehensive overview of vehicle specifications and status</small>
                </h2>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12">
                <a href="{{ route('vehicle_manager.cars.index') }}" class="btn btn-primary btn-icon btn-round hidden-sm-down float-right m-l-10">
                    <i class="zmdi zmdi-arrow-left"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row clearfix">
            <!-- Left Side: Basic Info & Requirements -->
            <div class="col-lg-8 col-md-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            <div class="header-icon">
                                <i class="zmdi zmdi-info-outline"></i>
                            </div>
                            <div>
                                <strong>Vehicle</strong> Information
                            </div>
                        </h2>
                    </div>
                    <div class="body">
                        <h5 class="section-title">Identity & Plate</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="detail-item">
                                    <div class="detail-label">Vehicle Name</div>
                                    <div class="detail-value">{{ $car->name }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="detail-item">
                                    <div class="detail-label">Full Plate Number</div>
                                    <div class="detail-value">
                                        @if($car->plate_country)
                                            <span class="badge badge-info">{{ $car->plate_country }}</span>
                                            <span class="badge badge-warning">{{ $car->plate_code }}</span>
                                        @endif
                                        {{ $car->plate_number }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h5 class="section-title">Driving Compatibility</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="detail-item">
                                    <div class="detail-label">Required Category</div>
                                    <div class="detail-value">{{ ucfirst($car->required_category) }} Use</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="detail-item">
                                    <div class="detail-label">Required Driving Stage</div>
                                    <div class="detail-value">Stage {{ $car->required_stage }}</div>
                                </div>
                            </div>
                        </div>

                        <h5 class="section-title">Technical Specifications</h5>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="detail-item">
                                    <div class="detail-label">Vehicle Type</div>
                                    <div class="detail-value">{{ $car->type }}</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="detail-item">
                                    <div class="detail-label">Passenger Capacity</div>
                                    <div class="detail-value">{{ $car->capacity }} Persons</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="detail-item">
                                    <div class="detail-label">Mileage</div>
                                    <div class="detail-value">{{ number_format($car->mileage) }} KM</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="detail-item">
                                    <div class="detail-label">Fuel Capacity</div>
                                    <div class="detail-value">{{ $car->fuel_capacity }} Liters</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="detail-item">
                                    <div class="detail-label">Average Consumption</div>
                                    <div class="detail-value">{{ $car->fuel_consumption }} KM/L</div>
                                </div>
                            </div>
                        </div>

                        @if($car->notes)
                        <h5 class="section-title">Additional Notes</h5>
                        <div class="detail-item" style="border-left-color: #f1c40f;">
                            <div class="detail-value" style="font-weight: 400; font-style: italic;">"{{ $car->notes }}"</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Side: Image, Status & Quick Stats -->
            <div class="col-lg-4 col-md-12">
                <!-- Vehicle Image -->
                <div class="card">
                    <div class="header">
                        <h2><strong>Vehicle</strong> Image</h2>
                    </div>
                    <div class="body car-image-container">
                        @if($car->image)
                            <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->name }}">
                        @else
                            <div class="p-t-20 p-b-20">
                                <i class="zmdi zmdi-car-taxi" style="font-size: 80px; color: #eee;"></i>
                                <p class="text-muted">No Image Available</p>
                            </div>
                        @endif
                    </div>
                    <div class="body text-center" style="padding-top: 0;">
                        <div class="m-b-20">
                            @if($car->maintenance_status == 'in_progress')
                                <span class="badge-status badge-warning">Maintenance In Progress</span>
                            @elseif($car->maintenance_status == 'scheduled')
                                <span class="badge-status badge-danger">Scheduled Maintenance</span>
                            @elseif(!$car->is_available)
                                <span class="badge-status badge-danger">Vehicle In Use</span>
                            @else
                                <span class="badge-status badge-success">Available for Duty</span>
                            @endif
                        </div>
                        <hr>
                        <div class="d-flex justify-content-center">
                            <a href="{{ route('vehicle_manager.cars.edit', $car->id) }}" class="btn btn-warning btn-round m-r-10">
                                <i class="zmdi zmdi-edit m-r-5"></i> EDIT
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Status Summary -->
                <div class="info-box-2">
                    <div class="icon"><i class="zmdi zmdi-settings"></i></div>
                    <div class="content">
                        <div class="text">System Status</div>
                        <div class="number">{{ $car->is_active ? 'ACTIVE' : 'DEACTIVATED' }}</div>
                    </div>
                </div>

                <div class="info-box-2">
                    <div class="icon"><i class="zmdi zmdi-calendar"></i></div>
                    <div class="content">
                        <div class="text">Registration Date</div>
                        <div class="number">{{ $car->created_at->format('M d, Y') }}</div>
                    </div>
                </div>
            </div>
        <!-- Request Details Section -->
        <div class="row clearfix mt-4">
            <div class="col-lg-12">
                <div class="card shadow-sm">
                    <div class="header d-flex justify-content-between align-items-center" style="background: #fdfdfd;">
                        <h2 class="mb-0">
                            <div class="header-icon"><i class="zmdi zmdi-assignment"></i></div>
                            <div>
                                <strong>Request</strong> Details
                                <small>Historical log of trip assignments for this vehicle</small>
                            </div>
                        </h2>
                        <a href="{{ route('vehicle_manager.cars.requests.pdf', $car->id) }}" class="btn btn-info btn-round">
                            <i class="zmdi zmdi-collection-pdf m-r-5"></i> DOWNLOAD PDF
                        </a>
                    </div>
                    <div class="body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover requests-table mb-0">
                                <thead>
                                    <tr>
                                        <th>Ref No</th>
                                        <th>Requester</th>
                                        <th>Purpose</th>
                                        <th>Destination</th>
                                        <th>Start Date</th>
                                        <th>Status</th>
                                        <th>Trip</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($requests as $req)
                                    <tr>
                                        <td>
                                            <strong>{{ $req->employee_id ? 'EREQ' : 'VREQ' }}-{{ $req->id }}</strong>
                                        </td>
                                        <td>
                                            {{ $req->departmentHead->director_name ?? $req->employee->name ?? 'N/A' }}
                                            <br><small class="text-muted">{{ $req->departmentHead->department ?? $req->employee->department ?? '' }}</small>
                                        </td>
                                        <td>{{ Str::limit($req->purpose, 30) }}</td>
                                        <td>{{ Str::limit($req->end_location, 30) }}</td>
                                        <td>{{ $req->start_at->format('M d, Y') }}</td>
                                        <td>
                                            <span class="badge-trip badge-{{ $req->status }}">
                                                {{ ucfirst($req->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($req->trip_status)
                                                <span class="badge badge-info">{{ ucfirst($req->trip_status) }}</span>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center p-5">
                                            <i class="zmdi zmdi-info-outline zmdi-hc-3x text-muted mb-3 d-block"></i>
                                            <p class="text-muted mb-0">No historical requests found for this vehicle.</p>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

