@extends('layouts.fuel_actor')

@section('title', 'History')

@section('css')
<style>
    .btn-action {
        width: 35px; height: 35px; padding: 0;
        display: inline-flex; align-items: center; justify-content: center;
        border-radius: 10px !important; font-size: 16px;
        transition: all 0.2s; text-decoration: none !important; border: none;
        cursor: pointer;
    }
    .btn-action-view { background: #eff6ff; color: #3b82f6; border: 1px solid #dbeafe; }
    .btn-action-view:hover { background: #3b82f6; color: #fff; }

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
                <h2 class="mb-0 font-weight-bold" style="color: #000 !important; font-size: 24px;">Fulfillment History</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('fuel.dashboard') }}"><i class="zmdi zmdi-home"></i> Home</a></li>
                    <li class="breadcrumb-item active">History</li>
                </ul>
            </div>
        </div>
    </div>

    @if($history->count() > 0)
    <div class="card premium-card mt-3">
        <div class="premium-header">
            <div class="d-flex align-items-center">
                <div class="header-icon mr-3" style="width: 40px; height: 40px; background: #f0fdf4; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                    <i class="zmdi zmdi-time-restore text-success" style="font-size: 20px;"></i>
                </div>
                <div>
                    <h5 class="mb-0 font-weight-bold" style="color: #0f172a;">Past Fulfillments</h5>
                    <small class="text-muted">A record of all fuel requests you have processed</small>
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
                            <th>Liters Given</th>
                            <th>Total Price</th>
                            <th>Date Completed</th>
                            <th class="text-center">Receipt</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($history as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="font-weight-bold text-dark">{{ $item->car->name ?? 'N/A' }}</div>
                                <small class="text-muted">{{ $item->car->plate_number ?? 'N/A' }}</small>
                            </td>
                            <td>{{ $item->driver->name ?? 'N/A' }}</td>
                            <td><span class="badge badge-success">{{ $item->liters_given }} L</span></td>
                            <td><strong>{{ number_format($item->total_price, 2) }} ETB</strong></td>
                            <td>{{ $item->updated_at->format('M d, Y h:i A') }}</td>
                            <td class="text-center">
                                <button type="button" class="btn-action btn-action-view" data-toggle="modal" data-target="#receiptModal{{ $item->id }}">
                                    <i class="zmdi zmdi-image"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-3">
                {{ $history->links() }}
            </div>
        </div>
    </div>

    @foreach($history as $item)
        <div class="modal fade" id="receiptModal{{ $item->id }}" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="border-radius: 20px; border: none;">
                    <div class="modal-header bg-dark text-white p-4">
                        <h5 class="modal-title font-weight-bold">Fuel Receipt Detail</h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body p-4 text-center">
                        @if($item->receipt_path)
                            <img src="{{ asset('storage/' . $item->receipt_path) }}" class="img-fluid rounded shadow-sm" style="max-height: 500px; border: 1px solid #ddd;" alt="Receipt">
                            <div class="mt-3 text-left">
                                <div class="row">
                                    <div class="col-6 font-weight-bold text-muted small">LITERS GIVEN:</div>
                                    <div class="col-6 font-weight-bold text-dark text-right">{{ $item->liters_given }} L</div>
                                </div>
                                <div class="row mt-1">
                                    <div class="col-6 font-weight-bold text-muted small">TOTAL PRICE:</div>
                                    <div class="col-6 font-weight-bold text-success text-right">{{ number_format($item->total_price, 2) }} ETB</div>
                                </div>
                            </div>
                        @else
                            <div class="py-5 text-muted">
                                <i class="zmdi zmdi-image-o" style="font-size: 50px; opacity: 0.3;"></i>
                                <p class="mt-2">No receipt image found for this fulfillment.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    @else
    <div class="card premium-card mt-3">
        <div class="body text-center py-5">
            <i class="zmdi zmdi-time-restore text-muted mb-3" style="font-size: 80px; opacity: 0.2;"></i>
            <h3 style="color: #1a1a2e; font-weight: 700;">No History Found</h3>
            <p class="text-muted">You haven't completed any fuel assignments yet.</p>
        </div>
    </div>
    @endif
</div>
@endsection