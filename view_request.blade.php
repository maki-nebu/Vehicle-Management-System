@extends('layouts.department_head')

@section('title', 'View Request Details')

@section('content')
    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Request Details</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('department.dashboard') }}"><i class="zmdi zmdi-home"></i> Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('department.requests') }}">Employee Requests</a></li>
                    <li class="breadcrumb-item active">View Request</li>
                </ul>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12 text-right">
                <a href="{{ route('department.requests') }}" class="btn btn-default btn-round btn-simple">
                    <i class="zmdi zmdi-arrow-left"></i> {{ __('message.back_to_requests') }}
                </a>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        @include('layouts.msg')

        <div class="row clearfix">
            <div class="col-lg-12">
                <!-- Paper-like Document Container -->
                <div class="paper-document">
                    <!-- Document Header -->
                    <div class="document-header">
                        <div class="document-logo">
                            <i class="zmdi zmdi-car"></i>
                        </div>
                        <div class="document-title">
                            <h1>Vehicle Request Form</h1>
                            <p class="document-subtitle">Request #{{ $request->id }}</p>
                        </div>
                        <div class="document-date">
                            <span class="label">Date Submitted:</span>
                            <span class="value">{{ $request->created_at ? $request->created_at->format('M d, Y') : 'N/A' }}</span>
                        </div>
                    </div>

                    <hr class="document-divider">

                    <!-- Employee Information Section -->
                    <div class="document-section">
                        <h3 class="doc-section-title"><i class="zmdi zmdi-account"></i> Employee Information</h3>
                        
                        <div class="employee-profile-card">
                            <div class="profile-photo-container">
                                @if($request->employee && $request->employee->profile_photo)
                                    <img src="{{ asset('storage/' . $request->employee->profile_photo) }}" alt="Profile Photo" class="profile-photo">
                                @else
                                    <div class="profile-photo-placeholder">
                                        {{ $request->employee ? strtoupper(substr($request->employee->name, 0, 1)) : 'E' }}
                                    </div>
                                @endif
                            </div>
                            <div class="profile-details">
                                <div class="detail-row">
                                    <span class="detail-label">Full Name:</span>
                                    <span class="detail-value highlight">{{ $request->employee->name ?? 'N/A' }}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Position:</span>
                                    <span class="detail-value">{{ $request->employee->position ?? 'Employee' }}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Department:</span>
                                    <span class="detail-value">{{ $request->employee->department ?? 'N/A' }}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Company:</span>
                                    <span class="detail-value">{{ $request->employee->company_name ?? 'N/A' }}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Email:</span>
                                    <span class="detail-value">{{ $request->employee->email ?? 'N/A' }}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Phone:</span>
                                    <span class="detail-value">{{ $request->employee->phone ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="document-divider">

                    <!-- Request Details Section -->
                    <div class="document-section">
                        <h3 class="doc-section-title"><i class="zmdi zmdi-file-text"></i> Request Details</h3>
                        
                        <div class="request-details-grid">
                            <div class="detail-card">
                                <div class="detail-icon">
                                    <i class="zmdi zmdi-pin"></i>
                                </div>
                                <div class="detail-content">
                                    <span class="detail-label">From Location</span>
                                    <span class="detail-value">{{ $request->start_location ?? 'N/A' }}</span>
                                </div>
                            </div>

                            <div class="detail-card">
                                <div class="detail-icon">
                                    <i class="zmdi zmdi-pin-drop"></i>
                                </div>
                                <div class="detail-content">
                                    <span class="detail-label">To Location (Destination)</span>
                                    <span class="detail-value">{{ $request->end_location ?? $request->destination ?? 'N/A' }}</span>
                                </div>
                            </div>

                            <div class="detail-card">
                                <div class="detail-icon">
                                    <i class="zmdi zmdi-calendar"></i>
                                </div>
                                <div class="detail-content">
                                    <span class="detail-label">Start Date & Time</span>
                                    <span class="detail-value">{{ $request->start_at ? \Carbon\Carbon::parse($request->start_at)->format('M d, Y h:i A') : 'N/A' }}</span>
                                </div>
                            </div>

                            <div class="detail-card">
                                <div class="detail-icon">
                                    <i class="zmdi zmdi-calendar-check"></i>
                                </div>
                                <div class="detail-content">
                                    <span class="detail-label">End Date & Time</span>
                                    <span class="detail-value">{{ $request->end_at ? \Carbon\Carbon::parse($request->end_at)->format('M d, Y h:i A') : 'N/A' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="purpose-section">
                            <div class="purpose-label">
                                <i class="zmdi zmdi-comment-text"></i> Purpose of Request:
                            </div>
                            <div class="purpose-content">
                                {{ $request->purpose ?? 'No purpose specified' }}
                            </div>
                        </div>

                        @if($request->notes)
                        <div class="notes-section">
                            <div class="notes-label">
                                <i class="zmdi zmdi-comment-more"></i> Additional Notes:
                            </div>
                            <div class="notes-content">
                                {{ $request->notes }}
                            </div>
                        </div>
                        @endif
                    </div>

                    <hr class="document-divider">

                    </div>
 
                    @if($connection)
                    <hr class="document-divider">
                    <!-- Assigned Driver & Vehicle Details -->
                    <div class="document-section">
                        <h3 class="doc-section-title"><i class="zmdi zmdi-assignment-account text-primary"></i> Assigned Resource Details</h3>
                        <div class="driver-card-premium" style="background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%); border: 1px solid #e2e8f0; border-radius: 20px; padding: 30px; box-shadow: 0 10px 25px rgba(0,0,0,0.03);">
                            <div class="d-flex align-items-center">
                                <div class="driver-photo-rim" style="width: 100px; height: 100px; border-radius: 50%; border: 4px solid #facc15; overflow: hidden; margin-right: 25px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                                    @if($connection->driver_photo)
                                        <img src="{{ asset('storage/'.$connection->driver_photo) }}" style="width: 100%; height: 100%; object-fit: cover;">
                                    @else
                                        <div style="width: 100%; height: 100%; background: #f1f5f9; display: flex; align-items: center; justify-content: center; color: #94a3b8;">
                                            <i class="zmdi zmdi-account" style="font-size: 50px;"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-grow-1">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label class="small text-muted text-uppercase d-block font-weight-bold mb-1" style="letter-spacing: 0.5px;">Driver Name</label>
                                            <div class="font-weight-bold" style="font-size: 18px; color: #1e293b;">{{ $connection->driver_name }}</div>
                                        </div>
                                        <div class="col-md-4 border-left border-right px-4">
                                            <label class="small text-muted text-uppercase d-block font-weight-bold mb-1" style="letter-spacing: 0.5px;">Driver Phone</label>
                                            <div class="font-weight-bold" style="font-size: 18px; color: #3b82f6;">
                                                <i class="zmdi zmdi-phone-in-talk"></i> {{ $connection->driver_phone }}
                                            </div>
                                        </div>
                                        <div class="col-md-4 px-4">
                                            <label class="small text-muted text-uppercase d-block font-weight-bold mb-1" style="letter-spacing: 0.5px;">Vehicle Assigned</label>
                                            <div class="font-weight-bold" style="font-size: 18px; color: #1e293b;">{{ $connection->car_name }}</div>
                                            <div class="mt-2">
                                                <span class="badge badge-warning text-dark px-3 py-1 font-weight-bold" style="font-size: 13px; border-radius: 8px;">
                                                    <i class="zmdi zmdi-directions-car"></i> {{ $connection->car_code }}
                                                </span>
                                                <small class="text-muted ml-1">{{ ucfirst($connection->car_type) }}</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
 
                    <!-- Status Section -->
                    <div class="document-section">
                        <h3 class="doc-section-title"><i class="zmdi zmdi-info"></i> Current Status</h3>
                        
                        <div class="status-display">
                            @if($request->dept_head_status == 'approved')
                                <span class="status-badge status-approved">
                                    <i class="zmdi zmdi-check-circle"></i> Approved by Department Head
                                </span>
                                <p class="status-info">Approved on: {{ $request->dept_head_approved_at ?? 'N/A' }}</p>
                            @elseif($request->dept_head_status == 'rejected')
                                <span class="status-badge status-rejected">
                                    <i class="zmdi zmdi-close-circle"></i> Rejected by Department Head
                                </span>
                                @if($request->dept_head_rejection_reason)
                                <p class="status-info"><strong>Reason:</strong> {{ $request->dept_head_rejection_reason }}</p>
                                @endif
                            @else
                                <span class="status-badge status-pending">
                                    <i class="zmdi zmdi-time"></i> Pending Review
                                </span>
                                <p class="status-info">This request is awaiting your review.</p>
                            @endif
                        </div>
                    </div>

                    <!-- Action Buttons (only for pending requests) -->
                    @if(!$request->dept_head_status || $request->dept_head_status == 'pending')
                    <hr class="document-divider">
                    
                    <div class="document-actions">
                        <form action="{{ route('department.request.approve', $request->id) }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-premium btn-lg">
                                <i class="zmdi zmdi-check"></i> {{ __('message.approve_request') }}
                            </button>
                        </form>
                        
                        <button type="button" class="btn btn-danger btn-round btn-lg ml-3" data-toggle="modal" data-target="#rejectModal">
                            <i class="zmdi zmdi-close"></i> {{ __('message.reject_request') }}
                        </button>
                    </div>
                    @endif

                    <!-- Document Footer -->
                    <div class="document-footer">
                        <p>This document is an official vehicle request form. Please review all information carefully before approval.</p>
                        <p class="print-date">Generated on: {{ now()->format('M d, Y h:i A') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1" role="dialog" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #0f172a, #334155); color: #fff; border-bottom: 2px solid #facc15;">
                <h5 class="modal-title" id="rejectModalLabel" style="color: #fff !important; font-weight: 700; text-transform: uppercase;">
                    <i class="zmdi zmdi-alert-triangle"></i> {{ __('message.reject_request') }}
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #fff;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('department.request.reject', $request->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="reject-warning">
                        <i class="zmdi zmdi-info-outline"></i>
                        <p>You are about to reject the vehicle request from <strong>{{ $request->employee->name ?? 'Employee' }}</strong>. Please provide a reason for rejection.</p>
                    </div>
                    <div class="form-group">
                        <label for="rejection_reason" class="required-label">Reason for Rejection <span class="text-danger">*</span></label>
                        <textarea 
                            class="form-control" 
                            id="rejection_reason" 
                            name="rejection_reason" 
                            rows="4" 
                            required 
                            placeholder="Please explain why this request is being rejected..."
                        ></textarea>
                        <small class="form-text text-muted">This reason will be visible to the employee.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-round btn-simple" data-dismiss="modal">
                        <i class="zmdi zmdi-close"></i> {{ __('message.cancel') }}
                    </button>
                    <button type="submit" class="btn btn-danger btn-round">
                        <i class="zmdi zmdi-close-circle"></i> {{ __('message.reject_now') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
