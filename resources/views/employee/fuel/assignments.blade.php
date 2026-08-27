@extends('layouts.employee')

@section('title', __('message.fuel_assignments') ?? 'Fuel Assignments')

@section('css')
<style>
    /* Spacing Fix */
    .block-header { padding: 0 !important; margin-bottom: 20px !important; }
    .container-fluid { padding-top: 0 !important; }

    /* Admin/Premium Aesthetic Styles */
    .header-icon {
        width: 45px; height: 45px;
        background: linear-gradient(135deg, #0f172a 0%, #334155 100%);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        margin-right: 15px;
        box-shadow: 0 4px 15px rgba(15, 23, 42, 0.2);
    }
    .header-icon i { font-size: 24px; color: #facc15; }

    .table-custom thead th {
        background: #0f172a !important; color: #facc15 !important;
        text-transform: uppercase; font-size: 11px; letter-spacing: 1px;
        border: none !important; padding: 15px !important;
    }
    .table-custom tbody tr:hover { background: #f8fafc; }
    .table-custom td {
        vertical-align: middle; padding: 15px;
        border-top: 1px solid #f1f5f9; color: #1e293b;
    }

    .badge-status-pending { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; }
    .badge-status-in-progress { background: #dbeafe; color: #1e40af; border: 1px solid #93c5fd; }
    .badge-status-resolved { background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }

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
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="block-header" style="background: transparent; box-shadow: none; border: none; padding: 0; margin-bottom: 20px;">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2 class="mb-0 font-weight-bold" style="color: #000000 !important; font-size: 24px;">{{ __('message.fuel_assignments') ?? 'Fuel Assignments' }}</h2>
                <ul class="breadcrumb" style="background: transparent; padding: 0; margin: 5px 0 0 0;">
                    <li class="breadcrumb-item"><a href="{{ route('employee.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('message.fuel_assignments') }}</li>
                </ul>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    @if($assignments->count() > 0)
    <div class="card premium-card mt-3">
        <div class="premium-header">
            <div class="d-flex align-items-center">
                <div class="header-icon"><i class="zmdi zmdi-assignment-o"></i></div>
                <div>
                    <h5 class="mb-0 font-weight-bold" style="color: #0f172a;">{{ __('message.pending_assignments') ?? 'Pending Assignments' }}</h5>
                    <small class="text-muted">Fuel assignments assigned to you for fulfillment</small>
                </div>
            </div>
        </div>

        <div class="body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-custom mb-0">
                    <thead>
                        <tr>
                            <th width="50">#</th>
                            <th>{{ __('message.car') }}</th>
                            <th>{{ __('message.driver') }}</th>
                            <th>{{ __('message.liters') }}</th>
                            <th>{{ __('message.status') }}</th>
                            <th>{{ __('message.date') }}</th>
                            <th class="text-center">{{ __('message.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($assignments as $assignment)
                        <tr>
                            <td><strong>{{ $assignments->firstItem() + $loop->index }}</strong></td>
                            <td>
                                <div class="font-weight-bold text-dark">{{ $assignment->car->name ?? 'N/A' }}</div>
                                <small class="text-muted text-uppercase" style="font-size: 10px; font-weight: 700;">{{ $assignment->car->plate_number ?? 'N/A' }}</small>
                            </td>
                            <td>
                                <div class="font-weight-bold text-dark">{{ $assignment->driver->name ?? 'N/A' }}</div>
                            </td>
                            <td>
                                <span class="badge badge-info">{{ $assignment->liters_requested }} L</span>
                            </td>
                            <td>
                                @if($assignment->status == 'approved')
                                    <span class="badge badge-warning">{{ __('message.pending') }}</span>
                                @elseif($assignment->status == 'accepted')
                                    <span class="badge badge-primary">{{ __('message.accepted') }}</span>
                                @elseif($assignment->status == 'completed')
                                    <span class="badge badge-success">{{ __('message.completed') }}</span>
                                @else
                                    <span class="badge badge-danger">{{ ucfirst($assignment->status) }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="text-dark font-weight-bold" style="font-size: 13px;">
                                    {{ $assignment->created_at->format('M d, Y') }}
                                </div>
                                <small class="text-muted">{{ $assignment->created_at->format('h:i A') }}</small>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center align-items-center">
                                    @if($assignment->status == 'approved')
                                        <form action="{{ route('employee.fuel.accept', $assignment->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn-action btn-action-accept" title="Accept Assignment">
                                                <i class="zmdi zmdi-check"></i>
                                            </button>
                                        </form>
                                    @elseif($assignment->status == 'accepted')
                                        <button type="button" class="btn-action btn-action-complete" data-toggle="modal" data-target="#completeModal{{ $assignment->id }}" title="Complete Delivery">
                                            <i class="zmdi zmdi-assignment-check mr-1"></i> FULFILL
                                        </button>
                                    @endif

                                    <button type="button" class="btn-action btn-action-view" data-toggle="modal" data-target="#detailModal{{ $assignment->id }}" title="View Detail"
                                        data-receipt="{{ $assignment->receipt_path ? asset('storage/' . $assignment->receipt_path) : '' }}">
                                        <i class="zmdi zmdi-eye"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            @if($assignments->hasPages())
            <div class="pagination-wrapper p-4 border-top">
                {{ $assignments->appends(request()->query())->links() }}
            </div>
            @endif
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
                            <div class="col-5 font-weight-bold text-muted small uppercase">Driver:</div>
                            <div class="col-7 font-weight-bold text-dark">{{ $assignment->driver->name ?? 'N/A' }}</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-5 font-weight-bold text-muted small uppercase">Vehicle:</div>
                            <div class="col-7 font-weight-bold text-dark">{{ $assignment->car->name ?? 'N/A' }} ({{ $assignment->car->plate_number ?? 'N/A' }})</div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-5 font-weight-bold text-muted small uppercase">Liters:</div>
                            <div class="col-7"><span class="badge badge-warning px-3 py-2">{{ $assignment->liters_requested }} Liters</span></div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-5 font-weight-bold text-muted small uppercase">Reason:</div>
                            <div class="col-7 text-dark">{{ $assignment->reason ?? 'No reason provided' }}</div>
                        </div>
                        @if($assignment->receipt_path)
                        <div class="mt-3 pt-3 border-top">
                            <div class="font-weight-bold text-muted small uppercase mb-2">Fuel Receipt:</div>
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
                <form action="{{ route('employee.fuel.complete', $assignment->id) }}" method="POST" enctype="multipart/form-data" class="modal-content" style="border-radius: 20px; border: none;">
                    @csrf
                    <div class="modal-header bg-success text-white p-4">
                        <h5 class="modal-title font-weight-bold">Fulfill Fuel Request #{{ $assignment->id }}</h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="form-group mb-3">
                            <label class="font-weight-bold">Liters Given <span class="text-danger">*</span></label>
                            <input type="number" name="liters_given" step="0.1" class="form-control" value="{{ $assignment->liters_requested }}" required>
                        </div>
                        <div class="form-group mb-0">
                            <label class="font-weight-bold">Upload Receipt <span class="text-danger">*</span></label>
                            <input type="file" name="receipt" class="form-control" accept="image/*" required>
                            <small class="text-muted">Please upload a clear image of the fuel receipt.</small>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4">
                        <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success px-4">Complete Fulfillment</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    @else
    <div class="card premium-card mt-3">
        <div class="body text-center py-5">
            <div class="mb-4">
                <i class="zmdi zmdi-check-circle text-muted" style="font-size: 80px; opacity: 0.2;"></i>
            </div>
            <h3 style="color: #1a1a1a; font-weight: 700;">No Pending Assignments</h3>
            <p class="text-muted">You have no pending fuel assignments to fulfill at the moment.</p>
        </div>
    </div>
    @endif
</div>
@endsection
