@extends('layouts.employee')

@section('title', __('message.request_details'))

@section('content')
<style>
    .show-container {
        padding: 30px 0;
    }
    .detail-card-minimal {
        background: #fff;
        border-radius: 24px;
        overflow: hidden;
        border: 1px solid #f1f5f9;
        box-shadow: 0 10px 25px rgba(0,0,0,0.03);
    }
    .detail-header {
        background: #1e293b;
        padding: 40px;
        color: #fff;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .detail-header h3 {
        margin: 0;
        font-weight: 800;
        letter-spacing: -1px;
    }
    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 40px;
        padding: 40px;
    }
    .detail-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        color: #94a3b8;
        letter-spacing: 1px;
        margin-bottom: 8px;
        display: block;
    }
    .detail-value {
        font-size: 16px;
        font-weight: 600;
        color: #1e293b;
    }
    .purpose-box {
        grid-column: span 2;
        background: #f8fafc;
        padding: 30px;
        border-radius: 16px;
        margin-top: 20px;
    }
    .badge-large {
        padding: 10px 20px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
    }
    .btn-download-pdf {
        background: #ef4444;
        color: #fff;
        border: none;
        padding: 12px 24px;
        border-radius: 12px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: all 0.2s;
        text-decoration: none !important;
    }
    .btn-download-pdf:hover {
        background: #dc2626;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        color: #fff;
    }
</style>

<style>
    /* PREMIUM CARD FOR ASSIGNMENT */
    .driver-card-premium {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    .driver-photo-rim {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        border: 4px solid #facc15;
        overflow: hidden;
        margin-right: 20px;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .driver-photo-rim img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .photo-placeholder {
        font-size: 40px;
        color: #94a3b8;
    }
</style>

<div class="show-container container-fluid">
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="font-weight-bold mb-0">Request Details</h2>
            <p class="text-muted">Viewing information for request #{{ $request->id }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('employee.requests') }}" class="btn btn-outline-secondary" style="border-radius: 10px; padding: 10px 20px;">
                <i class="zmdi zmdi-arrow-left"></i> Back to List
            </a>
            <a href="{{ route('employee.requests.pdf', $request->id) }}" class="btn-download-pdf">
                <i class="zmdi zmdi-collection-pdf"></i> Download PDF
            </a>
        </div>
    </div>

    <div class="detail-card-minimal">
        <div class="detail-header">
            <div>
                <h3>Request #{{ $request->id }}</h3>
                <p class="mb-0 opacity-70">Submitted on {{ $request->created_at->format('M d, Y h:i A') }}</p>
            </div>
            <div>
                @if($request->status == 'approved')
                    <span class="badge badge-success badge-large">Approved</span>
                @elseif($request->status == 'rejected')
                    <span class="badge badge-danger badge-large">Rejected</span>
                @else
                    <span class="badge badge-warning badge-large">Pending</span>
                @endif
            </div>
        </div>

        <div class="detail-grid">
            <div>
                <span class="detail-label">{{ __('message.origin') ?? 'Origin / Start Location' }}</span>
                <div class="detail-value"><i class="zmdi zmdi-pin text-primary mt-1"></i> {{ $request->start_location }}</div>
            </div>
            <div>
                <span class="detail-label">{{ __('message.destination') ?? 'Destination / End Location' }}</span>
                <div class="detail-value"><i class="zmdi zmdi-pin-drop text-danger mt-1"></i> {{ $request->end_location }}</div>
            </div>
            <div>
                <span class="detail-label">{{ __('message.start_time') ?? 'Start Time' }}</span>
                <div class="detail-value">
                    <i class="zmdi zmdi-calendar"></i> {{ $request->calendar_mode == 'ec' ? $request->start_at_ec . ' (EC)' : \Carbon\Carbon::parse($request->start_at)->format('M d, Y') }}
                    <br>
                    <small class="text-muted">{{ \Carbon\Carbon::parse($request->start_at)->format('h:i A') }}</small>
                </div>
            </div>
            <div>
                <span class="detail-label">{{ __('message.end_time_est') ?? 'End Time (Estimated)' }}</span>
                <div class="detail-value">
                    <i class="zmdi zmdi-calendar-check"></i> {{ $request->calendar_mode == 'ec' ? ($request->end_at_ec ?? 'N/A') . ' (EC)' : \Carbon\Carbon::parse($request->end_at)->format('M d, Y') }}
                    <br>
                    <small class="text-muted">{{ \Carbon\Carbon::parse($request->end_at)->format('h:i A') }}</small>
                </div>
            </div>
            <div>
                <span class="detail-label">{{ __('message.passenger_name') }}</span>
                <div class="detail-value"><i class="zmdi zmdi-account"></i> {{ $request->passenger_name }}</div>
            </div>
            <div>
                <span class="detail-label">Calendar Mode</span>
                <div class="detail-value">{{ strtoupper($request->calendar_mode) }}</div>
            </div>

            <div>
                <span class="detail-label">{{ __('message.assign_vehicle') }}</span>
                @if($request->vehicle)
                    <div class="detail-value" style="color: #0369a1;">
                        <i class="zmdi zmdi-car"></i> {{ $request->vehicle->name }} 
                        <span class="ml-2 badge badge-info" style="font-size: 13px; font-weight: 700;">{{ $request->vehicle->plate_number }}</span>
                    </div>
                    <div style="font-size: 12px; color: #64748b; margin-top: 5px;">{{ __('message.type') }}: {{ ucfirst($request->vehicle->type) }}</div>
                @else
                    <div class="detail-value text-warning">{{ __('message.not_assigned') }}</div>
                @endif
            </div>

            <div>
                <span class="detail-label">{{ __('message.assigned_driver') ?? 'Assigned Driver' }}</span>
                @if($request->driver)
                    <div class="detail-value" style="color: #047857;">
                        <i class="zmdi zmdi-account"></i> {{ $request->driver->name }}
                    </div>
                    <div style="font-size: 12px; color: #64748b; margin-top: 5px;">
                        <i class="zmdi zmdi-phone"></i> {{ $request->driver->phone ?? 'N/A' }}
                    </div>
                @else
                    <div class="detail-value text-warning">{{ __('message.not_assigned') }}</div>
                @endif
            </div>

            <div class="purpose-box">
                <span class="detail-label">{{ __('message.purpose') }}</span>
                <div class="detail-value" style="font-weight: 500; font-size: 15px; line-height: 1.6;">
                    {{ $request->purpose }}
                </div>
            </div>

            @if($request->dept_head_rejection_reason)
            <div class="purpose-box" style="background: #fff1f2; border: 1px solid #fda4af;">
                <span class="detail-label" style="color: #e11d48;">Dept Head Rejection Reason</span>
                <div class="detail-value" style="color: #9f1239; font-size: 14px;">
                    {{ $request->dept_head_rejection_reason }}
                </div>
            </div>
            @endif

            @if($request->admin_rejection_reason)
            <div class="purpose-box" style="background: #fff1f2; border: 1px solid #fda4af; margin-top: 15px;">
                <span class="detail-label" style="color: #e11d48;">Admin/Fleet Rejection Reason</span>
                <div class="detail-value" style="color: #9f1239; font-size: 14px;">
                    {{ $request->admin_rejection_reason }}
                </div>
            </div>
            @endif

            @if($connection)
            <div class="col-md-12 mt-4">
                <div class="driver-card-premium">
                    <div class="row align-items-center p-4">
                        <div class="col-md-auto">
                            <div class="driver-photo-rim">
                                @if($connection->driver_photo)
                                    <img src="{{ asset('storage/'.$connection->driver_photo) }}" alt="Driver">
                                @else
                                    <div class="photo-placeholder"><i class="zmdi zmdi-account"></i></div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md">
                            <h5 class="font-weight-bold text-primary mb-3"><i class="zmdi zmdi-card-membership"></i> ASSIGNED DRIVER CARD</h5>
                            <div class="row">
                                <div class="col-md-4">
                                    <span class="detail-label">Driver Name</span>
                                    <div class="detail-value">{{ $connection->driver_name }}</div>
                                </div>
                                <div class="col-md-4">
                                    <span class="detail-label">Driver Phone</span>
                                    <div class="detail-value">
                                        <a href="tel:{{ $connection->driver_phone }}" class="text-primary font-weight-bold">
                                            <i class="zmdi zmdi-phone-in-talk"></i> {{ $connection->driver_phone }}
                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <span class="detail-label">Car Name</span>
                                    <div class="detail-value text-dark">{{ $connection->car_name }}</div>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-4">
                                    <span class="detail-label">Car Code / Plate</span>
                                    <div class="detail-value">
                                        <span class="badge badge-warning text-dark font-weight-bold px-3 py-1" style="border-radius: 6px; font-size: 14px;">
                                            <i class="zmdi zmdi-directions-car"></i> {{ $connection->car_code }}
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <span class="detail-label">Car Type</span>
                                    <div class="detail-value">{{ ucfirst($connection->car_type) }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
