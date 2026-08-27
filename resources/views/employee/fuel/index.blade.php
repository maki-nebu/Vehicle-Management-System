@extends('layouts.employee')

@section('title', __('message.my_fuel_requests'))

@section('css')
<style>
    /* Premium Header Styles */
    .header-icon {
        width: 45px; height: 45px;
        background: linear-gradient(135deg, #0f172a 0%, #334155 100%);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        margin-right: 15px;
        box-shadow: 0 4px 15px rgba(15, 23, 42, 0.2);
    }
    .header-icon i { font-size: 24px; color: #facc15; }

    /* Table & Card Refinement */
    .premium-card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    .premium-header {
        background: #0f172a;
        padding: 25px 30px;
        border-bottom: 1px solid #1e293b;
    }
    .table-custom thead th {
        background: #ffffff !important;
        color: #000000 !important;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 1px;
        padding: 15px !important;
        border-bottom: 2px solid #f1f5f9 !important;
    }
    .table-custom tbody tr:hover {
        background: #f8fafc;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }

    /* Action Buttons */
    .btn-action {
        width: 35px; height: 35px;
        display: inline-flex; align-items: center; justify-content: center;
        border-radius: 10px; font-size: 16px;
        transition: all 0.2s; border: 1px solid transparent;
        margin: 0 2px;
    }
    .btn-action-view { background: #eff6ff; color: #3b82f6; border-color: #dbeafe; }
    .btn-action-view:hover { background: #3b82f6; color: #fff; }
    .btn-action-edit { background: #fffbeb; color: #d97706; border-color: #fef3c7; }
    .btn-action-edit:hover { background: #d97706; color: #fff; }
    .btn-action-delete { background: #fef2f2; color: #dc2626; border-color: #fee2e2; }
    .btn-action-delete:hover { background: #dc2626; color: #fff; }

    /* Pills & Status */
    .status-pill {
        padding: 5px 12px; border-radius: 30px; font-size: 11px; font-weight: 700;
        text-transform: uppercase; display: inline-flex; align-items: center; gap: 5px;
    }
    .status-approved { background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }
    .status-rejected { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
    .status-pending { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; }

    /* Filter Bar Minimal */
    .filter-card {
        background: #fff;
        padding: 25px;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
        margin-bottom: 25px;
        border: 1px solid #f1f5f9;
        display: flex;
        align-items: flex-end;
        gap: 15px;
        flex-wrap: nowrap;
    }

    .filter-field {
        flex: 1;
        min-width: 0;
    }

    .filter-field label {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 10px;
        display: block;
        letter-spacing: 0.5px;
    }

    .filter-control {
        width: 100%;
        height: 48px;
        padding: 10px 18px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        font-size: 14px;
        color: #1e293b;
        background-color: #fff;
        transition: all 0.2s;
    }

    .filter-control:focus {
        border-color: #f59e0b;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
        outline: none;
    }

    .btn-filter {
        height: 48px;
        padding: 0 30px;
        border-radius: 12px;
        background: linear-gradient(135deg, #facc15 0%, #f59e0b 100%);
        color: #0f172a !important;
        font-weight: 800;
        font-size: 14px;
        border: none;
        display: flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2);
        transition: all 0.3s;
        cursor: pointer;
    }
    .btn-filter:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(245, 158, 11, 0.3);
    }

    .btn-create {
        height: 48px;
        padding: 0 30px;
        border-radius: 12px;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: #fff !important;
        font-weight: 800;
        font-size: 14px;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        transition: all 0.3s;
        text-decoration: none !important;
    }
    .btn-create:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(16, 185, 129, 0.4);
        color: #fff !important;
    }
</style>
@endsection

@section('content')
<div class="block-header">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h2 class="mb-0 font-weight-bold" style="color: #1a1a1a; font-size: 24px;">{{ __('message.my_fuel_requests') }}</h2>
            <ul class="breadcrumb" style="background: transparent; padding: 0; margin-top: 5px;">
                <li class="breadcrumb-item"><a href="{{ route('employee.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                <li class="breadcrumb-item active">{{ __('message.fuel_requests') }}</li>
            </ul>
        </div>
        <div class="col-md-6 text-right">
            <a href="{{ route('employee.fuel.create') }}" class="btn-create">
                <i class="zmdi zmdi-plus"></i> {{ __('message.request_fuel') }}
            </a>
        </div>
    </div>
</div>

<div class="container-fluid" style="padding: 0 !important;">
    @if(session('success'))
        <div class="alert alert-success">
            <i class="zmdi zmdi-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <div class="card premium-card">
        <div class="premium-header">
            <div>
                <h5 class="mb-0 font-weight-bold" style="color: #facc15;">{{ __('message.fuel_requests') }} {{ __('message.history') }}</h5>
                <small style="color: #fff;">View and manage your fuel requests</small>
            </div>
        </div>

        <div class="body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-custom mb-0">
                    <thead>
                        <tr>
                            <th width="50">#</th>
                            <th>{{ __('message.car') }}</th>
                            <th>{{ __('message.liters') }}</th>
                            <th>{{ __('message.reason') }}</th>
                            <th>{{ __('message.status') }}</th>
                            <th>{{ __('message.date') }}</th>
                            <th class="text-center" width="150">{{ __('message.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($fuelRequests as $request)
                        <tr>
                            <td><strong>{{ $fuelRequests->firstItem() + $loop->index }}</strong></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="header-icon" style="width: 35px; height: 35px; margin-right: 10px; background: #f1f5f9; border: 1px solid #e2e8f0;">
                                        <i class="zmdi zmdi-car text-dark" style="font-size: 18px;"></i>
                                    </div>
                                    <div>
                                        @if($request->car)
                                            <div class="font-weight-bold text-dark">{{ $request->car->name }}</div>
                                            <small class="text-muted text-uppercase" style="font-size: 9px; font-weight: 700;">{{ $request->car->plate_number }}</small>
                                        @else
                                            <div class="text-muted">N/A</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td><strong class="text-dark">{{ $request->liters_requested }} L</strong></td>
                            <td>
                                <div class="text-muted" title="{{ $request->reason }}" style="font-size: 12px; max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    {{ $request->reason }}
                                </div>
                            </td>
                            <td>
                                @if($request->status == 'approved')
                                    <span class="status-pill status-approved"><i class="zmdi zmdi-check-circle"></i> {{ __('message.approved') }}</span>
                                @elseif($request->status == 'rejected')
                                    <span class="status-pill status-rejected"><i class="zmdi zmdi-close-circle"></i> {{ __('message.rejected') }}</span>
                                @else
                                    <span class="status-pill status-pending"><i class="zmdi zmdi-time"></i> {{ __('message.pending') }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="text-dark font-weight-bold" style="font-size: 13px;">
                                    {{ $request->created_at->format('M d, Y') }}
                                </div>
                                <small class="text-muted">
                                    {{ $request->created_at->format('h:i A') }}
                                </small>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center">
                                    @if($request->status == 'pending')
                                    <a href="{{ route('employee.fuel.edit', $request->id) }}" class="btn-action btn-action-edit" title="{{ __('message.edit') }}">
                                        <i class="zmdi zmdi-edit"></i>
                                    </a>
                                    <form action="{{ route('employee.fuel.destroy', $request->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this fuel request?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-action-delete" title="{{ __('message.delete') }}">
                                            <i class="zmdi zmdi-delete"></i>
                                        </button>
                                    </form>
                                    @endif
                                    <a href="{{ route('employee.fuel.pdf', $request->id) }}" class="btn-action btn-action-view" title="{{ __('message.pdf') }}">
                                        <i class="zmdi zmdi-collection-pdf"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="zmdi zmdi-gas-station text-muted mb-3" style="font-size: 64px; opacity: 0.1;"></i>
                                <h6 class="text-muted">{{ __('message.no_records') }}</h6>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($fuelRequests->hasPages())
            <div class="pagination-wrapper p-4 border-top">
                {{ $fuelRequests->appends(request()->query())->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
