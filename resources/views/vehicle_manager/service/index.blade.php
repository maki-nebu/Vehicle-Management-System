@extends('layouts.vehicle_manager')

@section('title', 'Service & Maintenance')

@section('breadcrumb')
    <span class="bc-active">Service & Maintenance</span>
@endsection

@section('css')
<style>
    .nav-tabs-custom {
        border-bottom: 2px solid #e2e8f0;
        margin-bottom: 25px;
    }
    
    .nav-tabs-custom .nav-link {
        border: none;
        color: #64748b;
        font-weight: 600;
        padding: 12px 24px;
        position: relative;
    }
    
    .nav-tabs-custom .nav-link.active {
        color: #1e293b;
        background: transparent;
    }
    
    .nav-tabs-custom .nav-link.active::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        right: 0;
        height: 2px;
        background: #3498db;
    }
    
    .request-card {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
    }
    
    .request-card.pending {
        border-left: 4px solid #f59e0b;
    }
    
    .request-card.approved {
        border-left: 4px solid #10b981;
    }
    
    .request-card.rejected {
        border-left: 4px solid #ef4444;
    }
    
    .request-card:hover {
        box-shadow: 0 4px 16px rgba(0,0,0,0.12);
        transform: translateY(-2px);
    }
    
    .urgency-badge {
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    
    .urgency-high {
        background: #fee2e2;
        color: #ef4444;
    }
    
    .urgency-medium {
        background: #fef3c7;
        color: #f59e0b;
    }
    
    .urgency-low {
        background: #dcfce7;
        color: #16a34a;
    }
    
    .status-badge {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .status-pending {
        background: #fef3c7;
        color: #f59e0b;
    }
    
    .status-approved {
        background: #dcfce7;
        color: #16a34a;
    }
    
    .status-rejected {
        background: #fee2e2;
        color: #ef4444;
    }
    
    .status-completed {
        background: #dbeafe;
        color: #3b82f6;
    }
    
    .km-warning {
        background: #fef3c7;
        padding: 8px 12px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 600;
        color: #f59e0b;
    }
    
    .km-danger {
        background: #fee2e2;
        color: #ef4444;
    }
    
    .action-buttons {
        display: flex;
        gap: 10px;
        margin-top: 15px;
    }
    
    .btn-action {
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .btn-approve {
        background: #10b981;
        color: white;
    }
    
    .btn-approve:hover {
        background: #059669;
    }
    
    .btn-reject {
        background: #ef4444;
        color: white;
    }
    
    .btn-reject:hover {
        background: #dc2626;
    }
    
    .btn-schedule {
        background: #3b82f6;
        color: white;
    }
    
    .btn-schedule:hover {
        background: #2563eb;
    }
</style>
@endsection

@section('content')
<div class="container-fluid" style="padding: 25px;">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 style="margin: 0; color: #1e293b; font-weight: 700;">Service & Maintenance</h3>
    </div>

    <!-- Tabs -->
    <ul class="nav nav-tabs nav-tabs-custom" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" data-toggle="tab" href="#requests">
                Service Requests 
                @if(collect($requests)->where('status', 'Pending')->count() > 0)
                    <span class="badge badge-warning ml-2">{{ collect($requests)->where('status', 'Pending')->count() }}</span>
                @endif
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#completed">Completed Services</a>
        </li>
    </ul>

    <div class="tab-content">
        <!-- Service Requests Tab -->
        <div class="tab-pane fade show active" id="requests">
            @if(count($requests) > 0)
                @foreach($requests as $request)
                <div class="request-card {{ strtolower($request->status) }}">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h4 style="margin: 0 0 8px 0; color: #1e293b; font-weight: 700;">
                                {{ $request->service_type }}
                            </h4>
                            <div style="font-size: 14px; color: #64748b;">
                                <i class="fas fa-user"></i> {{ $request->driver_name }}
                                <span class="mx-2">|</span>
                                <i class="fas fa-car"></i> {{ $request->vehicle_number }}
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="status-badge status-{{ strtolower($request->status) }}">
                                {{ $request->status }}
                            </span>
                            <div class="mt-2">
                                <span class="urgency-badge urgency-{{ strtolower($request->urgency) }}">
                                    <i class="fas fa-exclamation-circle"></i>
                                    {{ $request->urgency }} Priority
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <strong style="color: #1e293b;">Reason:</strong>
                        <p style="margin: 5px 0 0 0; color: #64748b;">{{ $request->reason }}</p>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <small style="color: #64748b; display: block;">Request Date</small>
                            <strong style="color: #1e293b;">{{ $request->request_date }}</strong>
                        </div>
                        <div class="col-md-4">
                            <small style="color: #64748b; display: block;">Current KM</small>
                            <strong style="color: #1e293b;">{{ number_format($request->current_km) }} km</strong>
                        </div>
                        <div class="col-md-4">
                            <small style="color: #64748b; display: block;">KM Since Last Service</small>
                            <span class="km-warning {{ $request->km_since_service >= 500 ? 'km-danger' : '' }}">
                                <i class="fas fa-tachometer-alt"></i>
                                {{ $request->km_since_service }} km
                            </span>
                        </div>
                    </div>
                    
                    @if($request->notes)
                    <div style="padding: 12px; background: #f8fafc; border-radius: 8px; margin-bottom: 15px;">
                        <small style="color: #64748b;"><i class="fas fa-sticky-note"></i> Notes:</small>
                        <p style="margin: 5px 0 0 0; color: #1e293b;">{{ $request->notes }}</p>
                    </div>
                    @endif
                    
                    @if($request->status == 'Pending')
                    <div class="action-buttons">
                        <form action="{{ route('vehicle_manager.service.approve', $request->id) }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn-action btn-approve">
                                <i class="fas fa-check"></i> Approve Request
                            </button>
                        </form>
                        <button type="button" class="btn-action btn-reject" onclick="showRejectModal({{ $request->id }})">
                            <i class="fas fa-times"></i> Reject
                        </button>
                        <button type="button" class="btn-action btn-schedule" onclick="showScheduleModal({{ $request->id }})">
                            <i class="fas fa-calendar-alt"></i> Schedule Service
                        </button>
                    </div>
                    @elseif($request->status == 'Approved')
                    <div style="padding: 12px; background: #dcfce7; border-radius: 8px; color: #16a34a;">
                        <i class="fas fa-check-circle"></i>
                        <strong>Approved on {{ $request->approved_date }}</strong>
                        @if(isset($request->scheduled_date))
                            - Scheduled for <strong>{{ $request->scheduled_date }}</strong>
                        @endif
                    </div>
                    @endif
                </div>
                @endforeach
            @else
                <div class="text-center" style="padding: 60px 20px;">
                    <i class="fas fa-inbox" style="font-size: 60px; color: #cbd5e1; margin-bottom: 20px;"></i>
                    <h4 style="color: #64748b; margin-bottom: 10px;">No Service Requests</h4>
                    <p style="color: #94a3b8;">Service requests from drivers will appear here</p>
                </div>
            @endif
        </div>

        <!-- Completed Services Tab -->
        <div class="tab-pane fade" id="completed">
            @if(count($completed) > 0)
                @foreach($completed as $service)
                <div class="request-card" style="border-left: 4px solid #3b82f6;">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h4 style="margin: 0 0 8px 0; color: #1e293b; font-weight: 700;">
                                {{ $service->service_type }}
                            </h4>
                            <div style="font-size: 14px; color: #64748b;">
                                <i class="fas fa-car"></i> {{ $service->vehicle_number }}
                                <span class="mx-2">|</span>
                                <i class="fas fa-user-cog"></i> {{ $service->mechanic }}
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="status-badge status-completed">{{ $service->status }}</span>
                            <div class="mt-2" style="font-size: 18px; font-weight: 700; color: #10b981;">
                                Rs. {{ number_format($service->cost) }}
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <small style="color: #64748b; display: block;">Service Date</small>
                            <strong style="color: #1e293b;">{{ $service->date }}</strong>
                        </div>
                        <div class="col-md-6">
                            <small style="color: #64748b; display: block;">Vehicle KM</small>
                            <strong style="color: #1e293b;">{{ number_format($service->km) }} km</strong>
                        </div>
                    </div>
                    
                    @if($service->notes)
                    <div style="margin-top: 15px; padding: 12px; background: #f8fafc; border-radius: 8px;">
                        <small style="color: #64748b;"><i class="fas fa-sticky-note"></i> Work Done:</small>
                        <p style="margin: 5px 0 0 0; color: #1e293b;">{{ $service->notes }}</p>
                    </div>
                    @endif
                </div>
                @endforeach
            @else
                <div class="text-center" style="padding: 60px 20px;">
                    <i class="fas fa-history" style="font-size: 60px; color: #cbd5e1; margin-bottom: 20px;"></i>
                    <h4 style="color: #64748b; margin-bottom: 10px;">No Completed Services</h4>
                    <p style="color: #94a3b8;">Completed service records will appear here</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="rejectForm" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Reject Service Request</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Rejection Reason *</label>
                        <textarea name="rejection_reason" class="form-control" rows="4" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reject Request</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Schedule Modal -->
<div class="modal fade" id="scheduleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="scheduleForm" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Schedule Service</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Scheduled Date *</label>
                        <input type="date" name="scheduled_date" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Mechanic *</label>
                        <input type="text" name="mechanic" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Schedule Service</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function showRejectModal(requestId) {
    document.getElementById('rejectForm').action = '{{ url("vehicle-manager/service") }}/' + requestId + '/reject';
    $('#rejectModal').modal('show');
}

function showScheduleModal(requestId) {
    document.getElementById('scheduleForm').action = '{{ url("vehicle-manager/service") }}/' + requestId + '/schedule';
    $('#scheduleModal').modal('show');
}
</script>
@endsection
