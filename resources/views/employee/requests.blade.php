@extends('layouts.employee')

@section('title', __('message.my_requests'))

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
        background: #ffffff;
        padding: 25px 30px;
        border-bottom: 1px solid #e2e8f0;
    }
    .table-custom thead th {
        background: #0f172a !important;
        color: #facc15 !important;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 1px;
        padding: 15px !important;
        border: none !important;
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

    /* Tabs */
    .premium-tabs .nav-link {
        border: none; color: #64748b; font-weight: 600; padding: 12px 25px;
        border-bottom: 3px solid transparent; transition: all 0.3s;
    }
    .premium-tabs .nav-link.active {
        color: #0f172a; border-bottom-color: #facc15; background: transparent;
    }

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

    .btn-clear-filter {
        height: 48px;
        width: 48px;
        border-radius: 12px;
        background: #8e8e93;
        color: #fff !important;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        transition: all 0.2s;
        text-decoration: none !important;
    }
    .btn-clear-filter:hover { background: #636366; }

    /* Fix Dropdown Clipping */
    .dropdown-menu {
        z-index: 9999 !important;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    }
    .btn-group { position: relative !important; }
    
    /* Ensure content below doesn't cover dropdown */
    .premium-card {
        z-index: 1; 
        position: relative;
    }
    
    /* Spacing & Reset Global Header Styles */
    .block-header { 
        padding: 0 !important; 
        margin-bottom: 25px !important;
        background: transparent !important;
        box-shadow: none !important;
        border: none !important;
    }
    section.content { padding: 30px !important; overflow: visible !important; }

    /* Pagination Styling */
    .pagination-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 25px !important;
        border-top: 1px solid #f1f5f9;
    }
    .pagination-wrapper nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
    }
    /* Summary Text - "Showing 1 to 10 of..." */
    .pagination-wrapper p, 
    .pagination-wrapper .text-sm,
    .pagination-wrapper .text-gray-700 {
        font-size: 13px !important;
        color: #64748b !important;
        margin-bottom: 0 !important;
        font-weight: 500;
    }
    
    /* Buttons Container */
    .pagination {
        margin-bottom: 0;
        gap: 5px;
        display: flex;
    }
    
    /* Tailwind/Default Pagination Specifics */
    .pagination-wrapper span[aria-current="page"] > span,
    .pagination-wrapper a,
    .pagination-wrapper button {
        border-radius: 8px !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        padding: 8px 12px !important;
        border: 1px solid #e2e8f0 !important;
        background: #fff;
        color: #64748b;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 32px;
        height: 32px;
        transition: all 0.2s;
    }
    
    /* Hover State */
    .pagination-wrapper a:hover,
    .pagination-wrapper button:hover {
        background-color: #f8fafc !important;
        border-color: #cbd5e1 !important;
        color: #0f172a !important;
    }
    
    /* Active State */
    .pagination-wrapper span[aria-current="page"] > span,
    .page-item.active .page-link {
        background-color: #0f172a !important;
        color: #facc15 !important;
        border-color: #0f172a !important;
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.2);
    }

    /* Icons */
    .pagination-wrapper svg {
        width: 16px;
        height: 16px;
    }
</style>
@endsection
@section('content')
<div class="block-header">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h2 class="mb-0 font-weight-bold" style="color: #000000 !important; font-size: 24px;">{{ __('message.my_requests') }}</h2>
            <ul class="breadcrumb" style="background: transparent; padding: 0; margin-top: 5px;">
                <li class="breadcrumb-item">
                    <a href="{{ route('employee.dashboard') }}" style="color: #000000 !important; font-weight: 500;">
                        <i class="zmdi zmdi-home"></i> {{ __('message.home') }}
                    </a>
                </li>
                <li class="breadcrumb-item active" style="color: #000000 !important; font-weight: 600;">{{ __('message.my_requests') }}</li>
            </ul>
        </div>
        <div class="col-md-6 d-flex justify-content-end align-items-center">

            <a href="{{ route('employee.requests.create') }}" class="btn btn-primary ml-3" style="border-radius: 12px; padding: 12px 24px; font-weight: 600; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);">
                <i class="zmdi zmdi-plus"></i> {{ __('message.new_request') }}
            </a>
        </div>
    </div>
</div>

<div class="container-fluid" style="padding: 0 !important;">
    @include('layouts.msg')

    <!-- Filter Bar -->
    <div class="filter-card">
        <form id="filter-form" action="{{ route('employee.requests') }}" method="GET" class="d-flex w-100 align-items-end gap-3" style="flex-wrap: nowrap;">
            <div class="filter-field">
                <label>{{ __('message.date') }}</label>
                <input type="date" name="date" value="{{ request('date') }}" class="filter-control">
            </div>
            
            <div class="filter-field">
                <label>{{ __('message.status') }}</label>
                <select name="status" class="filter-control">
                    <option value="">{{ __('message.all_statuses') }}</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ __('message.pending') }}</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>{{ __('message.approved') }}</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>{{ __('message.rejected') }}</option>
                </select>
            </div>

            <div class="filter-field">
                <label>{{ __('message.search_keyword') }}</label>
                <input type="text" name="search" value="{{ request('search') }}" class="filter-control" placeholder="Search by purpose, destination...">
            </div>

            <button type="submit" class="btn-filter">
                <i class="zmdi zmdi-filter-list"></i> {{ __('message.filter') }}
            </button>

            <a href="{{ route('employee.requests') }}" class="btn-clear-filter" title="Clear All">
                <i class="zmdi zmdi-close"></i>
            </a>
        </form>
    </div>

    <!-- Export Buttons Area -->
    <div class="d-flex align-items-center mb-4" style="position: relative; z-index: 1050;">
        <div class="btn-group">
            <button type="button" class="btn btn-warning btn-round dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-boundary="viewport" style="color: #fff; font-weight: bold;">
                <i class="zmdi zmdi-download"></i> EXPORT OPTIONS
            </button>
            <div class="dropdown-menu">
                <a class="dropdown-item" href="{{ route('employee.requests.export', ['type' => 'excel'] + request()->all()) }}">
                    <i class="zmdi zmdi-file-text mr-2"></i> Excel
                </a>
                <a class="dropdown-item" href="{{ route('employee.requests.export', ['type' => 'csv'] + request()->all()) }}">
                    <i class="zmdi zmdi-format-valign-bottom mr-2"></i> CSV
                </a>
                <a class="dropdown-item" href="{{ route('employee.requests.export', ['type' => 'pdf'] + request()->all()) }}">
                    <i class="zmdi zmdi-collection-pdf mr-2"></i> PDF
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="#" onclick="window.print(); return false;">
                    <i class="zmdi zmdi-print mr-2"></i> Print
                </a>
            </div>
        </div>
    </div>

    <div class="card premium-card">
        <div class="premium-header">
            <div>
                <h5 class="mb-0 font-weight-bold text-dark">{{ __('message.my_request_history') ?? 'My Request History' }}</h5>
                <small class="text-muted">{{ __('message.manage_your_requests') ?? 'Manage your requests' }}</small>
            </div>
        </div>

        <div class="body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-custom mb-0">
                    <thead>
                        <tr>
                            <th width="50">#</th>
                            <th>{{ __('message.route_details') }}</th>
                            <th>{{ __('message.date_time') }}</th>
                            <th>{{ __('message.purpose') }}</th>
                            <th>{{ __('message.assign_vehicle') }}</th>
                            <th class="text-center">{{ __('message.status') }}</th>
                            <th class="text-center" width="150">{{ __('message.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $request)
                        <tr>
                            <td><strong>{{ $requests->firstItem() + $loop->index }}</strong></td>
                            <td>
                                <strong>{{ $request->end_location ?? $request->destination }}</strong><br>
                                <small class="text-muted">{{ __('message.from') }}: {{ $request->start_location }}</small>
                            </td>
                            <td>
                                @if($request->calendar_mode == 'ec')
                                    <span>{{ $request->start_at_ec }} (EC)</span><br>
                                @else
                                    <span>{{ \Carbon\Carbon::parse($request->start_at)->format('d M Y') }}</span><br>
                                @endif
                                <small class="text-muted">{{ \Carbon\Carbon::parse($request->start_at)->format('h:i A') }}</small>
                            </td>
                            <td>
                                <span title="{{ $request->purpose }}">{{ Str::limit($request->purpose, 20) }}</span>
                            </td>
                            <td>
                                @if($request->vehicle)
                                    <strong>{{ $request->vehicle->name }}</strong><br>
                                    <small>{{ $request->vehicle->plate_number }}</small>
                                @else
                                    <span class="text-warning small font-weight-bold">{{ __('message.not_assigned') }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($request->status == 'approved')
                                    <span class="badge badge-success">{{ __('message.approved') }}</span>
                                @elseif($request->status == 'rejected')
                                    <span class="badge badge-danger">{{ __('message.rejected') }}</span>
                                @else
                                    <span class="badge badge-warning">{{ __('message.pending') }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-info btn-round view-request-btn" data-id="{{ $request->id }}" title="{{ __('message.details') }}">
                                    <i class="zmdi zmdi-eye"></i>
                                </button>
                                
                                @if($request->status == 'pending')
                                    <a href="{{ route('employee.requests.edit', $request->id) }}" class="btn btn-sm btn-warning btn-round" title="{{ __('message.edit') }}">
                                        <i class="zmdi zmdi-edit"></i>
                                    </a>
                                @endif
                                
                                <form action="{{ route('employee.requests.destroy', $request->id) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ __('message.are_you_sure') }}');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger btn-round" title="{{ __('message.delete') }}">
                                        <i class="zmdi zmdi-delete"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="zmdi zmdi-inbox text-muted mb-3" style="font-size: 64px; opacity: 0.1;"></i>
                                <h6 class="text-muted">{{ __('message.no_records') }}</h6>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($requests->hasPages())
            <div class="pagination-wrapper p-4 border-top">
                {{ $requests->appends(request()->query())->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Modals for My Requests --}}
@foreach($requests as $request)
    <div class="modal fade" id="viewModal{{ $request->id }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content premium-card border-0">
                <div class="modal-header bg-dark text-white p-4">
                    <h5 class="modal-title font-weight-bold" style="color: #fff !important;"><i class="zmdi zmdi-info-outline mr-2" style="color: #facc15;"></i> {{ __('message.request_details') }} #{{ $request->id }}</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <div class="row mb-4">
                        <div class="col-6">
                            <label class="small font-weight-bold text-uppercase text-muted">{{ __('message.status') }}</label>
                            <div>
                                @if($request->status == 'approved')
                                    <span class="badge badge-success px-3 py-2" style="border-radius: 20px;">APPROVED</span>
                                @elseif($request->status == 'rejected')
                                    <span class="badge badge-danger px-3 py-2" style="border-radius: 20px;">REJECTED</span>
                                @else
                                    <span class="badge badge-warning px-3 py-2" style="border-radius: 20px;">PENDING</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-6 text-right">
                            <label class="small font-weight-bold text-uppercase text-muted">{{ __('message.date') }}</label>
                            <div class="font-weight-bold text-dark">{{ \Carbon\Carbon::parse($request->created_at)->format('m/d/Y') }}</div>
                        </div>
                    </div>

                    <div class="bg-light p-3 rounded-lg mb-4" style="border-left: 4px solid #facc15;">
                        <div class="row">
                            <div class="col-12 mb-2">
                                <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size: 9px;">Trip Purpose</small>
                                <div class="text-dark">{{ $request->purpose }}</div>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size: 9px;">Origin</small>
                                <div>{{ $request->start_location }}</div>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size: 9px;">Destination</small>
                                <div>{{ $request->end_location ?? $request->destination }}</div>
                            </div>
                        </div>
                    </div>

                    @if($request->status == 'rejected' && $request->admin_rejection_reason)
                    <div class="alert alert-danger mb-0" style="border-radius: 12px;">
                        <h6 class="font-weight-bold mb-1"><i class="zmdi zmdi-alert-circle"></i> Admin Feedback</h6>
                        <p class="mb-0 small">{{ $request->admin_rejection_reason }}</p>
                    </div>
                    @endif

                    @if($request->status == 'approved' && $request->connection)
                    <div class="mt-4">
                        <h6 class="font-weight-bold mb-3 text-primary"><i class="zmdi zmdi-assignment-account"></i> {{ __('message.assigned_driver_card') ?? 'ASSIGNED DRIVER CARD' }}</h6>
                        <div class="p-3 rounded-lg border" style="background: linear-gradient(135deg, #ffffff 0%, #f1f5f9 100%);">
                            <div class="d-flex align-items-center mb-3">
                                <div class="mr-3" style="width: 60px; height: 60px; border-radius: 50%; border: 3px solid #facc15; overflow: hidden; background: #fff;">
                                    @if($request->connection->driver_photo)
                                        <img src="{{ asset('storage/'.$request->connection->driver_photo) }}" style="width: 100%; height: 100%; object-fit: cover;">
                                    @else
                                        <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: #e2e8f0; color: #94a3b8;">
                                            <i class="zmdi zmdi-account" style="font-size: 30px;"></i>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <div class="font-weight-bold text-dark h6 mb-0">{{ $request->connection->driver_name }}</div>
                                    <a href="tel:{{ $request->connection->driver_phone }}" class="text-primary small font-weight-bold">
                                        <i class="zmdi zmdi-phone"></i> {{ $request->connection->driver_phone }}
                                    </a>
                                </div>
                            </div>
                            <div class="row no-gutters text-center border-top pt-3">
                                <div class="col-6 border-right">
                                    <small class="text-muted d-block text-uppercase" style="font-size: 9px; font-weight: 800;">Vehicle</small>
                                    <div class="font-weight-bold text-dark" style="font-size: 13px;">{{ $request->connection->car_name }}</div>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block text-uppercase" style="font-size: 9px; font-weight: 800;">Plate Code</small>
                                    <span class="badge badge-warning text-dark font-weight-bold">{{ $request->connection->car_code }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @elseif($request->status == 'approved' && $request->driver)
                    <div class="bg-primary text-white p-3 rounded-lg" style="background: linear-gradient(135deg, #0f172a 0%, #334155 100%) !important;">
                         <h6 class="font-weight-bold mb-2 small text-uppercase" style="color: #facc15;"><i class="zmdi zmdi-assignment-account"></i> Assignment Info</h6>
                         <div class="row">
                             <div class="col-6">
                                 <small class="text-white-50 d-block">Driver</small>
                                 <div class="font-weight-bold">{{ $request->driver->name }}</div>
                                 <small class="text-white-50" style="font-size: 10px;">{{ $request->driver->phone ?? '' }}</small>
                             </div>
                             <div class="col-6">
                                 <small class="text-white-50 d-block">Vehicle</small>
                                 <div class="font-weight-bold">{{ $request->vehicle->name ?? 'N/A' }}</div>
                                 <small class="badge badge-warning text-dark font-weight-bold" style="font-size: 10px;">{{ $request->vehicle->plate_number ?? '' }}</small>
                             </div>
                         </div>
                    </div>
                    @endif
                </div>
                <div class="modal-footer border-0 p-3 pt-0">
                    <div class="w-100 px-3 pb-3">
                        <a href="{{ route('employee.requests.pdf', $request->id) }}" class="btn btn-primary btn-round btn-block mb-2">
                             <i class="zmdi zmdi-collection-pdf"></i> {{ __('message.download_pdf') }}
                        </a>
                        @if($request->status == 'pending')
                        <a href="{{ route('employee.requests.edit', $request->id) }}" class="btn btn-warning btn-round btn-block mb-2 text-dark font-weight-bold">
                            <i class="zmdi zmdi-edit"></i> {{ __('message.edit_details') }}
                        </a>
                        @endif
                        <button type="button" class="btn btn-secondary btn-round btn-block" data-dismiss="modal">{{ __('message.close') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Manual trigger for view modals
    $('.view-request-btn').on('click', function() {
        const requestId = $(this).data('id');
        $('#viewModal' + requestId).modal('show');
    });

    // Ensure close buttons work properly
    $('[data-dismiss="modal"]').on('click', function() {
        $(this).closest('.modal').modal('hide');
    });

    // Ensure X button works
    $('.modal .close').on('click', function() {
        $(this).closest('.modal').modal('hide');
    });

    // Real-time Filtering
    const filterForm = document.getElementById('filter-form');
    if (filterForm) {
        const inputs = filterForm.querySelectorAll('input, select');
        let debounceTimer;

        inputs.forEach(input => {
            input.addEventListener('change', () => filterForm.submit());
            if (input.type === 'text' || input.type === 'search') {
                input.addEventListener('input', () => {
                    clearTimeout(debounceTimer);
                    debounceTimer = setTimeout(() => {
                        filterForm.submit();
                    }, 500);
                });
            }
        });
    }


});
</script>
@endsection
