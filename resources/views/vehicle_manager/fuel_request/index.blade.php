@extends('layouts.vehicle_manager')

@section('title', 'Fuel Requests')

@section('content')
<style>
    .ai-pulse {
        animation: pulse-red 2s infinite;
        box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7);
    }
    @keyframes pulse-red {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(220, 53, 69, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
    }
    .glass-card {
        background: rgba(255, 255, 255, 0.4);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    .bg-light-primary { background-color: rgba(54, 162, 235, 0.1); }
    .bg-light-danger { background-color: rgba(255, 99, 132, 0.1); }
</style>
<div class="block-header" style="background: transparent; box-shadow: none; padding: 0; margin-bottom: 20px; border-left: none;">
    <div class="row">
        <div class="col-lg-7 col-md-6 col-sm-12">
            <h2 style="color: #000 !important; font-weight: 800; font-size: 24px;">Fuel Requests</h2>
            <ul class="breadcrumb" style="background: transparent; padding: 0; margin: 0;">
                <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.dashboard') }}" style="color: #64748b;"><i class="fas fa-home"></i> {{ __('message.dashboard') }}</a></li>
                <li class="breadcrumb-item active" style="color: #000; font-weight: 600;">Fuel Requests</li>
            </ul>
        </div>
    </div>
</div>

<div class="container-fluid">
    @include('layouts.msg')
    
    <div class="row clearfix">
        <div class="col-lg-12">
            <div class="card">
                <div class="header">
                    <h2><strong>Fuel Requests</strong> Management</h2>
                </div>
                
                <div class="body pb-0">
                    <form method="GET" action="{{ route('vehicle_manager.fuel_request.index') }}" class="mb-4" id="fuelFilterForm">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group mb-0">
                                    <label class="small font-weight-bold">DRIVER NAME</label>
                                    <input type="text" name="driver" class="form-control" placeholder="Search driver..." value="{{ request('driver') }}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group mb-0">
                                    <label class="small font-weight-bold">PLATE NUMBER</label>
                                    <input type="text" name="car" class="form-control" placeholder="ABC-123" value="{{ request('car') }}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group mb-0">
                                    <label class="small font-weight-bold">STATUS</label>
                                    <select name="status" class="form-control">
                                        <option value="">All Statuses</option>
                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                        <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>Accepted</option>
                                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 d-flex align-items-end" style="gap: 5px;">
                                <button type="submit" class="btn btn-primary btn-block mb-0"><i class="fas fa-search mr-1"></i> Filter</button>
                                <a href="{{ route('vehicle_manager.fuel_request.index') }}" class="btn btn-light border mb-0"><i class="fas fa-redo"></i></a>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="body pt-0">
                    <div class="table-responsive">
                        <table class="table table-hover js-basic-example dataTable table-custom spacing5 mb-0" id="fuelTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Driver</th>
                                    <th>Vehicle</th>
                                    <th>Liters</th>
                                    <th>Fuel Manager</th>
                                    <th>Status</th>
                                    <th>AI Audit</th>
                                    <th>Requested At</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($fuel_requests as $request)
                                @php
                                    $status = strtolower($request->status);
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <span class="d-block font-weight-bold">{{ $request->driver->name ?? 'N/A' }}</span>
                                        <small class="text-muted">ID: {{ $request->driver->id_number ?? 'N/A' }}</small>
                                    </td>
                                    <td>
                                        <span class="badge badge-primary shadow-sm px-2">{{ $request->car->plate_number ?? 'N/A' }}</span>
                                        <small class="d-block text-muted mt-1">{{ $request->car->name ?? '' }}</small>
                                    </td>
                                    <td><span class="font-weight-bold">{{ $request->liters_requested }} L</span></td>
                                    <td>
                                        @if($request->fuelActorEmployee)
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-user-shield text-info mr-2"></i>
                                                <div>
                                                    <span class="d-block small font-weight-bold">{{ $request->fuelActorEmployee->name }}</span>
                                                    <small class="text-muted" style="font-size: 10px;">{{ $request->fuelActorEmployee->department }}</small>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted small">Not Assigned</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($status == 'approved' || $status == 'assigned')
                                            <span class="badge badge-info"><i class="fas fa-check-double mr-1"></i> Assigned</span>
                                        @elseif($status == 'accepted')
                                            <span class="badge badge-success"><i class="fas fa-hand-holding-water mr-1"></i> In Progress</span>
                                        @elseif($status == 'completed')
                                            <span class="badge badge-dark"><i class="fas fa-gas-pump mr-1"></i> Completed</span>
                                        @elseif($status == 'rejected')
                                            <span class="badge badge-danger"><i class="fas fa-times-circle mr-1"></i> Rejected</span>
                                        @else
                                            <span class="badge badge-warning"><i class="fas fa-clock mr-1"></i> Pending</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($request->is_anomaly)
                                            <span class="badge badge-danger ai-pulse shadow-sm" title="{{ $request->anomaly_details }}">
                                                <i class="fas fa-robot mr-1"></i> ANOMALY
                                            </span>
                                        @elseif($request->status == 'completed')
                                            <span class="badge badge-success shadow-sm" title="Consumption: {{ $request->consumption_rate }} KM/L" style="background-color: #dcfce7 !important; color: #16a34a !important; border: 1px solid #bdf0cc !important;">
                                                <i class="fas fa-robot mr-1"></i> OPTIMAL
                                            </span>
                                        @else
                                            <span class="text-muted small">---</span>
                                        @endif
                                    </td>
                                    <td>{{ $request->created_at->format('M d, Y h:i A') }}</td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <!-- View Button -->
                                            <button type="button" class="btn btn-sm btn-info view-btn" 
                                                title="View Details"
                                                data-id="{{ $request->id }}"
                                                data-driver="{{ $request->driver->name ?? 'N/A' }}"
                                                data-car="{{ $request->car->plate_number ?? 'N/A' }} ({{ $request->car->name ?? '' }})"
                                                data-liters="{{ $request->liters_requested }}"
                                                data-current="{{ $request->current_fuel_level ?? '0' }}"
                                                data-reason="{{ $request->reason }}"
                                                data-status="{{ $status }}"
                                                data-manager="{{ $request->fuelActorEmployee->name ?? '' }}"
                                                data-rejection="{{ $request->rejection_reason ?? '' }}"
                                                data-is-anomaly="{{ $request->is_anomaly }}"
                                                data-anomaly-details="{{ $request->anomaly_details }}"
                                                data-consumption="{{ $request->consumption_rate }}"
                                                data-receipt="{{ $request->receipt_path ? asset('storage/' . $request->receipt_path) : '' }}"
                                                data-date="{{ $request->created_at->format('M d, Y h:i A') }}">
                                                <i class="fas fa-eye"></i>
                                            </button>

                                            @if($status == 'pending')
                                                <!-- Accept Button -->
                                                <button type="button" class="btn btn-sm btn-success accept-btn" 
                                                    title="Assign & Approve"
                                                    data-id="{{ $request->id }}"
                                                    data-driver="{{ $request->driver->name ?? 'N/A' }}"
                                                    data-car="{{ $request->car->plate_number ?? 'N/A' }}"
                                                    data-liters="{{ $request->liters_requested }}">
                                                    <i class="fas fa-check"></i>
                                                </button>

                                                <!-- Reject Button -->
                                                <button type="button" class="btn btn-sm btn-danger reject-btn" 
                                                    title="Reject Request"
                                                    data-id="{{ $request->id }}"
                                                    data-driver="{{ $request->driver->name ?? 'N/A' }}">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            @endif

                                            <!-- PDF Download Button -->
                                            <a href="{{ route('vehicle_manager.fuel_request.pdf', $request->id) }}" class="btn btn-sm btn-success" title="Download PDF">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>

                                            <!-- Delete Button -->
                                            <button type="button" class="btn btn-sm btn-danger delete-fuel-btn shadow-sm" 
                                                title="Delete Record"
                                                data-id="{{ $request->id }}">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">No fuel requests found matching your filters.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-3">
                        {{ $fuel_requests->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ACCEPT MODAL -->
<div class="modal fade" id="acceptModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-gas-station mr-2"></i> Approve & Assign</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form id="globalAcceptForm" action="{{ route('vehicle_manager.fuel.request.update.fallback') }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" id="modal_accept_id">
                <input type="hidden" name="status" value="approved">
                
                <div class="modal-body p-4">
                    <div class="mb-4 text-center">
                        <small class="text-muted d-block uppercase font-weight-bold">APPROVING FOR</small>
                        <h4 class="mb-0 text-primary" id="modal_accept_driver">---</h4>
                        <span class="badge badge-light border" id="modal_accept_car">---</span>
                        <div class="mt-2 text-dark font-weight-bold">Requested: <span id="modal_accept_liters">---</span> L</div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Select Fuel Manager <span class="text-danger">*</span></label>
                        <select name="fuel_actor_employee_id" class="form-control" required>
                            <option value="">-- Choose Employee --</option>
                            @foreach($fuel_managers as $manager)
                                <option value="{{ $manager->id }}">{{ $manager->name }} ({{ $manager->department }})</option>
                            @endforeach
                        </select>
                        <small class="text-muted">Only employees marked as "Fuel Managers" are shown.</small>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success px-4">Assign & Approve</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- REJECT MODAL -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-times-circle mr-2"></i> Reject Request</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form id="globalRejectForm" action="{{ route('vehicle_manager.fuel.request.update.fallback') }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" id="modal_reject_id">
                <input type="hidden" name="status" value="rejected">
                
                <div class="modal-body p-4">
                    <p>Are you sure you want to reject fuel request for <strong class="text-danger" id="modal_reject_driver">---</strong>?</p>
                    
                    <div class="form-group mt-3">
                        <label class="font-weight-bold">Rejection Reason <span class="text-danger">*</span></label>
                        <textarea name="rejection_reason" class="form-control" rows="3" required placeholder="Explain why this request is being rejected..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger px-4">Confirm Rejection</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- VIEW MODAL -->
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-info-circle mr-2"></i> Request Details</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body p-4">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <small class="text-muted font-weight-bold">DRIVER</small>
                        <div class="p-2 bg-light rounded" id="view_driver">---</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <small class="text-muted font-weight-bold">VEHICLE</small>
                        <div class="p-2 bg-light rounded" id="view_car">---</div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <small class="text-muted font-weight-bold">LITERS REQUESTED</small>
                        <div class="p-2 bg-light rounded text-primary font-weight-bold"><span id="view_liters">---</span> L</div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <small class="text-muted font-weight-bold">CURRENT FUEL LEVEL</small>
                        <div class="p-2 bg-light rounded"><span id="view_current">---</span>%</div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <small class="text-muted font-weight-bold">REQUESTED DATE</small>
                        <div class="p-2 bg-light rounded" id="view_date">---</div>
                    </div>
                </div>

                <div class="mt-2">
                    <small class="text-muted font-weight-bold">REASON FOR REQUEST</small>
                    <div class="p-3 bg-light rounded border-left border-info" id="view_reason" style="font-style: italic;">---</div>
                </div>

                <div id="view_approved_section" style="display:none;" class="mt-4 pt-3 border-top">
                    <h6 class="text-success"><i class="fas fa-user-check mr-2"></i> Assigned Manager</h6>
                    <div class="p-2 rounded bg-light font-weight-bold text-dark" id="view_manager">---</div>
                </div>

                <div id="view_rejected_section" style="display:none;" class="mt-4 pt-3 border-top">
                    <h6 class="text-danger"><i class="fas fa-exclamation-triangle mr-2"></i> Rejection Reason</h6>
                    <div class="p-3 rounded bg-light-danger border-left border-danger text-danger" id="view_rejection">---</div>
                </div>

                <!-- AI Intelligence Section -->
                <div id="view_ai_section" style="display:none;" class="mt-4 pt-3 border-top glass-card">
                    <h6 class="text-primary font-weight-bold"><i class="fas fa-robot mr-2"></i> Smart Fleet AI Audit</h6>
                    <div class="p-3 rounded bg-light-primary border-left border-primary">
                        <div class="row">
                            <div class="col-md-6">
                                <small class="text-muted d-block">Efficiency Baseline</small>
                                <span class="font-weight-bold" id="view_ai_consumption">---</span> KM/L
                            </div>
                            <div class="col-md-6" id="view_anomaly_wrapper">
                                <small class="text-muted d-block uppercase">Security Alert</small>
                                <span class="badge badge-danger" id="view_ai_status">ANOMALY DETECTED</span>
                            </div>
                        </div>
                        <p class="mt-2 mb-0 small text-dark italic" id="view_ai_details"></p>
                    </div>
                </div>

                <!-- Receipt Image Section -->
                <div id="view_receipt_section" style="display:none;" class="mt-4 pt-3 border-top">
                    <h6 class="text-dark font-weight-bold"><i class="fas fa-image mr-2"></i> Fuel Receipt</h6>
                    <div class="p-2 bg-light rounded text-center">
                        <img id="view_receipt_img" src="" class="img-fluid rounded shadow-sm" style="max-height: 400px; border: 1px solid #ddd;" alt="Receipt">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <a href="#" id="view_pdf_link" class="btn btn-success"><i class="fas fa-file-pdf mr-1"></i> Download PDF</a>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- HIDDEN DELETE FORM -->
<form id="globalDeleteForm" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

@endsection

@section('javascript')
<script>
$(document).ready(function() {
    // Real-time Filtering & Live Search
    $('#fuelFilterForm input, #fuelFilterForm select').on('change', function() {
        $('#fuelFilterForm').submit();
    });

    $('#fuelFilterForm input[type="text"]').on('input', function() {
        var $form = $('#fuelFilterForm');
        clearTimeout($form.data('timer'));
        $form.data('timer', setTimeout(function() {
            $form.submit();
        }, 500));
    });

    // 1. Accept Modal Population
    $(document).on('click', '.accept-btn', function() {
        var btn = $(this);
        $('#modal_accept_id').val(btn.data('id'));
        $('#modal_accept_driver').text(btn.data('driver'));
        $('#modal_accept_car').text(btn.data('car'));
        $('#modal_accept_liters').text(btn.data('liters'));
        $('#acceptModal').modal('show');
    });

    // 2. Reject Modal Population
    $(document).on('click', '.reject-btn', function() {
        var btn = $(this);
        $('#modal_reject_id').val(btn.data('id'));
        $('#modal_reject_driver').text(btn.data('driver'));
        $('#rejectModal').modal('show');
    });

    // 3. View Modal Population
    $(document).on('click', '.view-btn', function() {
        var btn = $(this);
        $('#view_driver').text(btn.data('driver'));
        $('#view_car').text(btn.data('car'));
        $('#view_liters').text(btn.data('liters'));
        $('#view_current').text(btn.data('current'));
        $('#view_reason').text(btn.data('reason'));
        $('#view_date').text(btn.data('date'));
        
        var status = btn.data('status');
        $('#view_approved_section, #view_rejected_section').hide();
        
        // Update PDF Link
        var pdfUrl = "{{ route('vehicle_manager.fuel_request.pdf', ':id') }}";
        $('#view_pdf_link').attr('href', pdfUrl.replace(':id', btn.data('id')));

        if(status === 'approved' || status === 'assigned' || status === 'accepted' || status === 'completed') {
            $('#view_manager').text(btn.data('manager') || 'Assigned');
            $('#view_approved_section').show();
        } else if(status === 'rejected') {
            $('#view_rejection').text(btn.data('rejection'));
            $('#view_rejected_section').show();
        }

        // Handle Receipt
        var receipt = btn.data('receipt');
        if(receipt) {
            $('#view_receipt_img').attr('src', receipt);
            $('#view_receipt_section').show();
        } else {
            $('#view_receipt_section').hide();
        }
        
        // Handle AI Section
        var isAnomaly = btn.data('is-anomaly');
        if(btn.data('status') === 'completed') {
            $('#view_ai_consumption').text(btn.data('consumption') || 'N/A');
            $('#view_ai_details').text(btn.data('anomaly-details') || 'No anomalies detected for this trip. Consumption is within normal range.');
            
            if(isAnomaly) {
                $('#view_ai_status').text('ANOMALY DETECTED').removeClass('badge-success').addClass('badge-danger');
                $('#view_anomaly_wrapper').show();
            } else {
                $('#view_ai_status').text('NORMAL').removeClass('badge-danger').addClass('badge-success');
            }
            $('#view_ai_section').show();
        } else {
            $('#view_ai_section').hide();
        }
        
        $('#viewModal').modal('show');
    });

    // 4. Delete with confirmation
    $(document).on('click', '.delete-fuel-btn', function() {
        var id = $(this).data('id');
        if(confirm('Are you sure you want to delete this fuel request permanently?')) {
            var url = "{{ route('vehicle_manager.fuel_request.destroy', ':id') }}";
            url = url.replace(':id', id);
            $('#globalDeleteForm').attr('action', url).submit();
        }
    });
});
</script>
@endsection
