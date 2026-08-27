@extends('layouts.employee')

@section('title', 'My Requests')

@section('content')

    <div class="block-header" style="background: transparent; box-shadow: none; border: none; padding: 0; margin-bottom: 20px;">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2 style="color: #000000 !important;">My Requests</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('employee.dashboard') }}"><i class="zmdi zmdi-home"></i> Home</a></li>
                    <li class="breadcrumb-item active">My Requests</li>
                </ul>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12 d-flex align-items-center justify-content-md-end mt-3 mt-md-0">
                {{-- Export Options --}}
                <div class="dropdown mr-2">
                    <button class="btn btn-premium dropdown-toggle btn-round" type="button" id="exportDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-download"></i> {{ __('message.export') ?? 'Export' }}
                    </button>
                    <div class="dropdown-menu dropdown-menu-right shadow-lg border-0" aria-labelledby="exportDropdown" style="border-radius: 12px;">
                        <a class="dropdown-item py-2" href="{{ route('employee.requests.export', ['company_name' => $company_name ?? auth()->guard('employee')->user()->company_name, 'type' => 'excel']) }}">
                            <i class="fas fa-file-excel text-success mr-2"></i> {{ __('message.excel_format') ?? 'Excel Format' }}
                        </a>
                        <a class="dropdown-item py-2" href="{{ route('employee.requests.export', ['company_name' => $company_name ?? auth()->guard('employee')->user()->company_name, 'type' => 'pdf']) }}">
                            <i class="fas fa-file-pdf text-danger mr-2"></i> {{ __('message.pdf_format') ?? 'PDF Format' }}
                        </a>
                        <a class="dropdown-item py-2" href="{{ route('employee.requests.export', ['company_name' => $company_name ?? auth()->guard('employee')->user()->company_name, 'type' => 'csv']) }}">
                            <i class="fas fa-file-csv text-info mr-2"></i> {{ __('message.csv_format') ?? 'CSV Format' }}
                        </a>
                        <a class="dropdown-item py-2" href="{{ route('employee.requests.export', ['company_name' => $company_name ?? auth()->guard('employee')->user()->company_name, 'type' => 'html']) }}">
                            <i class="fas fa-print text-primary mr-2"></i> {{ __('message.print_format') ?? 'Print Format' }}
                        </a>
                    </div>
                </div>

                <a href="{{ route('employee.requests.create', ['company_name' => $company_name ?? auth()->guard('employee')->user()->company_name]) }}" class="btn btn-premium btn-round" title="New Request">
                    <i class="zmdi zmdi-plus"></i> {{ __('message.create_request') ?? 'Create Request' }}
                </a>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        @include('layouts.msg')

        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2><strong>My</strong> Vehicle Requests</h2>
                    </div>
                    <div class="body">
                        <div class="table-responsive">
                            <table class="table table-hover table-custom">
                                <thead class="premium-thead">
                                    <tr>
                                        <th>ID</th>
                                        <th>Destination</th>
                                        <th>Date & Time</th>
                                        <th>Purpose</th>
                                        <th>Status</th>
                                        <th>Assigned Driver/Car</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($employee_requests as $request)
                                    <tr>
                                        <td><strong>{{ $request->employee_id }}</strong></td>
                                        <td>
                                            <i class="zmdi zmdi-pin"></i> {{ $request->destination ?? 'N/A' }}
                                        </td>
                                        <td>
                                            <i class="zmdi zmdi-calendar"></i> {{ $request->start_date ? \Carbon\Carbon::parse($request->start_date)->format('M d, Y') : 'N/A' }}
                                            <br>
                                            <small><i class="zmdi zmdi-time"></i> {{ $request->start_time ?? 'N/A' }}</small>
                                        </td>
                                        <td>
                                            <span class="purpose-badge">{{ $request->purpose ?? 'N/A' }}</span>
                                        </td>
                                        <td>
                                            @if($request->status == 'approved')
                                                <span class="badge badge-success">
                                                    <i class="zmdi zmdi-check"></i> Approved
                                                </span>
                                            @elseif($request->status == 'rejected')
                                                <span class="badge badge-danger">
                                                    <i class="zmdi zmdi-close"></i> Rejected
                                                </span>
                                            @else
                                                <span class="badge badge-warning">
                                                    <i class="zmdi zmdi-time"></i> Pending
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($request->status == 'approved' && $request->driver && $request->car)
                                                <small class="text-muted">Driver:</small> <strong>{{ $request->driver->name }}</strong><br>
                                                <small class="text-muted">Car:</small> {{ $request->car->name }}
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-premium btn-round" data-toggle="modal" data-target="#viewModal{{ $request->id }}">
                                                <i class="zmdi zmdi-eye"></i> {{ __('message.view') }}
                                            </button>

                                            <div class="modal fade" id="viewModal{{ $request->id }}" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header" style="background: linear-gradient(135deg, #0f172a, #334155); color: #fff; border-bottom: 2px solid #facc15;">
                                                            <h5 class="modal-title" style="color: #fff !important; font-weight: 700; text-transform: uppercase;">{{ __('message.request_details') }} #{{ $request->id }}</h5>
                                                            <button type="button" class="close" data-dismiss="modal" style="color: #fff;">&times;</button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="detail-container mb-3" style="background: #f8fafc; padding: 15px; border-radius: 8px; border-left: 4px solid #0f172a;">
                                                                <p class="mb-2"><strong>Destination:</strong> {{ $request->destination }}</p>
                                                                <p class="mb-2"><strong>Start Location:</strong> {{ $request->start_location ?? 'N/A' }}</p>
                                                                <p class="mb-2"><strong>Purpose:</strong> {{ $request->purpose }}</p>
                                                                <p class="mb-2"><strong>Start Date & Time:</strong> {{ $request->start_date }} {{ $request->start_time }}</p>
                                                                <p class="mb-0"><strong>Status:</strong> 
                                                                    @if($request->status == 'approved')
                                                                        <span class="badge badge-success">{{ __('message.approved') }}</span>
                                                                    @elseif($request->status == 'rejected')
                                                                        <span class="badge badge-danger">{{ __('message.rejected') }}</span>
                                                                    @else
                                                                        <span class="badge badge-warning">{{ __('message.pending') }}</span>
                                                                    @endif
                                                                </p>
                                                            </div>
                                                            @if($request->status == 'approved')
                                                                <hr>
                                                                <h6 style="color: #0f172a; font-weight: 700; text-transform: uppercase;">Trip Details</h6>
                                                                <div class="p-2" style="background: #ecfdf5; border-radius: 8px;">
                                                                    <p class="mb-1"><strong>Driver:</strong> {{ $request->driver->name ?? 'N/A' }}</p>
                                                                    <p class="mb-1"><strong>Car:</strong> {{ $request->car->name ?? 'N/A' }} ({{ $request->car->plate_number ?? 'N/A' }})</p>
                                                                    @if($request->notes)
                                                                        <p class="mb-0"><strong>Notes:</strong> {{ $request->notes }}</p>
                                                                    @endif
                                                                </div>
                                                            @elseif($request->status == 'rejected' && $request->rejection_reason)
                                                                <div class="p-2" style="background: #fef2f2; border-radius: 8px; border-left: 4px solid #ef4444;">
                                                                    <p class="mb-0"><strong>Rejection Reason:</strong><br>{{ $request->rejection_reason }}</p>
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-default btn-round btn-simple" data-dismiss="modal">{{ __('message.close') }}</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center">
                                            <div class="no-data">
                                                <i class="zmdi zmdi-inbox"></i>
                                                <p>You haven't made any requests yet.</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if(isset($requests) && method_exists($requests, 'links'))
                        <div class="mt-3">
                            {{ $requests->links() }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .table-custom {
        font-size: 14px;
    }

    .premium-thead {
        background: linear-gradient(135deg, #0f172a, #334155) !important;
        color: #facc15 !important;
    }

    .premium-thead th {
        border: none !important;
        padding: 15px 10px !important;
        font-weight: 700 !important;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 1px;
    }

    /* Premium Card Header */
    .card .header {
        background: linear-gradient(135deg, #0f172a, #334155) !important;
        padding: 20px !important;
        border-radius: 12px 12px 0 0 !important;
        margin-bottom: 0 !important;
        border-bottom: 2px solid #facc15 !important;
    }
    .card .header h2 strong, .card .header h2 {
        color: #fff !important;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.5px;
    }

    .table-custom tbody tr:hover {
        background: #f8fafc;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .purpose-badge {
        background: #f1f5f9;
        color: #334155;
        padding: 5px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
        border: 1px solid #e2e8f0;
    }

    .badge {
        padding: 8px 16px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .badge-success { background: #d1fae5; color: #047857; border: 1px solid #6ee7b7; }
    .badge-danger { background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }
    .badge-warning { background: #fef3c7; color: #b45309; border: 1px solid #fcd34d; }

    .no-data {
        padding: 60px 20px;
        text-align: center;
        color: #64748b;
    }

    .no-data i {
        font-size: 64px;
        opacity: 0.3;
        margin-bottom: 15px;
        color: #0f172a;
    }

    .no-data p {
        font-size: 16px;
        font-weight: 600;
    }
</style>
@endsection