@extends('layouts.fuel_actor')

@section('title', 'Fuel Assignments')

@section('css')
<style>
    /* Styling for Premium Action Buttons */
    .btn-action {
        width: 35px; height: 35px; padding: 0;
        display: inline-flex; align-items: center; justify-content: center;
        border-radius: 10px !important; font-size: 16px;
        transition: all 0.2s; text-decoration: none !important; border: none;
        cursor: pointer;
    }
    .btn-action-view { background: #eff6ff; color: #3b82f6; border: 1px solid #dbeafe; }
    .btn-action-view:hover { background: #3b82f6; color: #fff; }
    
    .btn-action-accept { color: #059669; background: #ecfdf5; border: 1px solid #d1fae5; }
    .btn-action-accept:hover { background: #059669; color: #fff; }
    
    .btn-action-complete { 
        background: #ecfdf5; color: #059669; border: 1px solid #d1fae5;
        width: auto; padding: 0 15px; 
        font-weight: 700; font-size: 11px; height: 35px;
        border-radius: 10px;
        text-transform: uppercase;
        display: inline-flex; align-items: center;
    }
    .btn-action-complete:hover { background: #059669; color: #fff; }

    .premium-card { border-radius: 15px; border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.05); background: #fff; overflow: hidden; }
    .premium-header { background: #fff; padding: 20px 25px; border-bottom: 1px solid #f1f5f9; }
    
    .table-custom thead th {
        background: #0f172a !important; color: #facc15 !important;
        text-transform: uppercase; font-size: 11px; letter-spacing: 1px;
        border: none !important; padding: 15px !important;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="block-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2 class="mb-0 font-weight-bold" style="color: #000 !important; font-size: 24px;">Fuel Assignments</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('fuel.dashboard') }}"><i class="zmdi zmdi-home"></i> Home</a></li>
                    <li class="breadcrumb-item active">Fuel Assignments</li>
                </ul>
            </div>
        </div>
    </div>

    @include('layouts.msg')

    @if($assignments->count() > 0)
    <div class="card premium-card mt-3">
        <div class="premium-header">
            <div class="d-flex align-items-center">
                <div class="header-icon mr-3" style="width: 40px; height: 40px; background: #fffbeb; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                    <i class="zmdi zmdi-assignment-o text-warning" style="font-size: 20px;"></i>
                </div>
                <div>
                    <h5 class="mb-0 font-weight-bold" style="color: #0f172a;">Active Assignments</h5>
                    <small class="text-muted">Requests assigned to you for refueling</small>
                </div>
            </div>
        </div>

        <div class="body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-custom mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Vehicle</th>
                            <th>Driver</th>
                            <th>Expected Liters</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($assignments as $assignment)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="font-weight-bold text-dark">{{ $assignment->car->name ?? 'N/A' }}</div>
                                <small class="text-muted">{{ $assignment->car->plate_number ?? 'N/A' }}</small>
                            </td>
                            <td>{{ $assignment->driver->name ?? 'N/A' }}</td>
                            <td><span class="badge badge-info">{{ $assignment->liters_requested }} L</span></td>
                            <td>
                                @if($assignment->status == 'approved' || $assignment->status == 'pending')
                                    <span class="badge badge-warning">Pending</span>
                                @elseif($assignment->status == 'accepted')
                                    <span class="badge badge-primary">Accepted</span>
                                @elseif($assignment->status == 'completed')
                                    <span class="badge badge-success">Completed</span>
                                @else
                                    <span class="badge badge-danger">{{ ucfirst($assignment->status) }}</span>
                                @endif
                            </td>
                            <td>{{ $assignment->created_at->format('M d, Y') }}</td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <button type="button" class="btn-action btn-action-view mr-1" data-toggle="modal" data-target="#detailModal{{ $assignment->id }}" title="View Detail">
                                        <i class="zmdi zmdi-eye"></i>
                                    </button>
                                    
                                    @if($assignment->status == 'approved' || $assignment->status == 'pending')
                                        <form action="{{ route('fuel.accept', $assignment->id) }}" method="POST" class="d-inline mr-1">
                                            @csrf
                                            <button type="submit" class="btn-action btn-action-accept" title="Accept Assignment">
                                                <i class="zmdi zmdi-check"></i>
                                            </button>
                                        </form>
                                    @elseif($assignment->status == 'accepted')
                                        <button type="button" class="btn-action btn-action-complete" data-toggle="modal" data-target="#completeModal{{ $assignment->id }}" title="Complete Fulfillment">
                                            <i class="zmdi zmdi-assignment-check mr-1"></i> FULFILL
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-3">
                {{ $assignments->links() }}
            </div>
        </div>
    </div>

    @foreach($assignments as $assignment)
        <!-- Detail Modal -->
        <div class="modal fade" id="detailModal{{ $assignment->id }}" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="border-radius: 20px; border: none;">
                    <div class="modal-header bg-dark text-white p-4">
                        <h5 class="modal-title font-weight-bold">Assignment Detail #{{ $assignment->id }}</h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row mb-3">
                            <div class="col-5 font-weight-bold text-muted small">DRIVER:</div>
                            <div class="col-7 font-weight-bold text-dark">{{ $assignment->driver->name ?? 'N/A' }}</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-5 font-weight-bold text-muted small">VEHICLE:</div>
                            <div class="col-7 font-weight-bold text-dark">{{ $assignment->car->name ?? 'N/A' }} ({{ $assignment->car->plate_number ?? 'N/A' }})</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-5 font-weight-bold text-muted small">LITERS:</div>
                            <div class="col-7 font-weight-bold text-primary">{{ $assignment->liters_requested }} L</div>
                        </div>
                        
                        @if($assignment->receipt_path)
                        <div class="mt-4 pt-3 border-top">
                            <div class="font-weight-bold text-muted small mb-2">UPLOADED RECEIPT:</div>
                            <div class="text-center p-2 bg-light rounded">
                                <img src="{{ asset('storage/' . $assignment->receipt_path) }}" class="img-fluid rounded shadow-sm" style="max-height: 300px; border: 1px solid #ddd;" alt="Receipt">
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Complete Modal -->
        <div class="modal fade" id="completeModal{{ $assignment->id }}" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <form action="{{ route('fuel.complete', $assignment->id) }}" method="POST" enctype="multipart/form-data" class="modal-content" style="border-radius: 20px; border: none;">
                    @csrf
                    <div class="modal-header bg-success text-white p-4">
                        <h5 class="modal-title font-weight-bold">Fulfill Assignment #{{ $assignment->id }}</h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="form-group mb-3">
                            <label class="font-weight-bold">Actual Liters Given <span class="text-danger">*</span></label>
                            <input type="number" name="liters_given" step="0.1" class="form-control" value="{{ $assignment->liters_requested }}" required>
                        </div>
                        <div class="form-group mb-0">
                            <label class="font-weight-bold">Upload Receipt <span class="text-danger">*</span></label>
                            <input type="file" name="receipt" class="form-control" accept="image/*" required>
                            <small class="text-muted">Please upload a photo of the physical receipt.</small>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4">
                        <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success px-4 font-weight-bold">Complete Fulfillment</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    @else
    <div class="card premium-card mt-3">
        <div class="body text-center py-5">
            <i class="zmdi zmdi-assignment-check text-muted mb-3" style="font-size: 80px; opacity: 0.2;"></i>
            <h3 style="color: #1a1a2e; font-weight: 700;">No Pending Assignments</h3>
            <p class="text-muted">You have fulfilled all assigned fuel requests.</p>
        </div>
    </div>
    @endif
</div>
@endsection