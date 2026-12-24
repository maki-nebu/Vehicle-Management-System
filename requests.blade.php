@extends('layouts.department_head')

@section('title', __('message.employee_requests'))

@section('css')
<style>
    .page-wrapper-soft {
        padding: 30px;
        background: #f9fafc;
        min-height: 100vh;
        font-family: 'Outfit', sans-serif;
    }

    .page-header-soft {
        margin-bottom: 35px;
    }

    .page-header-soft h2 {
        font-size: 28px;
        font-weight: 700;
        color: #1e293b;
    }

    /* Soft UI Table Card */
    .soft-table-card {
        background: #fff;
        border-radius: 32px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.02);
        overflow: hidden;
        border: 1px solid rgba(0,0,0,0.01);
    }

    .soft-table-header {
        padding: 25px 35px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .table-soft thead th {
        background: #f8fafc;
        border: none;
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 1px;
        padding: 20px 25px;
    }

    .table-soft tbody td {
        padding: 20px 25px;
        vertical-align: middle;
        border-top: 1px solid #f1f5f9;
        font-weight: 500;
        color: #475569;
        font-size: 14px;
    }

    .table-soft tbody tr:hover {
        background: #fafbfc;
    }

    /* Status Pills Soft */
    .pill-soft {
        padding: 8px 16px;
        border-radius: 14px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .pill-pending { background: #fff7ed; color: #f97316; }
    .pill-approved { background: #f0fdf4; color: #16a34a; }
    .pill-rejected { background: #fef2f2; color: #dc2626; }
    .pill-urgent   { background: #fff1f2; color: #be123c; border: 1px solid #fb7185; }

    /* Action Buttons Soft */
    .btn-soft-action {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
        border: none;
        margin: 0 3px;
    }

    .btn-soft-view { background: #eff6ff; color: #3b82f6; }
    .btn-soft-view:hover { background: #3b82f6; color: #fff; transform: translateY(-3px); }
    .btn-soft-delete { background: #fef2f2; color: #ef4444; }
    .btn-soft-delete:hover { background: #ef4444; color: #fff; transform: translateY(-3px); }

    /* Filter Bar Soft */
    .soft-filter-bar {
        background: #fff;
        padding: 20px 30px;
        border-radius: 24px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.02);
        margin-bottom: 30px;
        display: flex;
        align-items: flex-end;
        gap: 20px;
        border: 1px solid rgba(0,0,0,0.01);
    }

    .soft-input-group { flex: 1; }
    .soft-label {
        font-size: 11px;
        font-weight: 800;
        color: #94a3b8;
        text-transform: uppercase;
        margin-bottom: 10px;
        display: block;
        letter-spacing: 0.5px;
    }

    .soft-control {
        width: 100%;
        height: 48px;
        background: #f8fafc;
        border: 1px solid #f1f5f9;
        border-radius: 14px;
        padding: 10px 18px;
        font-size: 14px;
        font-weight: 500;
        color: #1e293b;
        transition: all 0.3s;
    }

    .soft-control:focus {
        background: #fff;
        border-color: #facc15;
        box-shadow: 0 0 0 4px rgba(250, 204, 21, 0.1);
        outline: none;
    }

    .btn-soft-filter {
        height: 48px;
        padding: 0 25px;
        border-radius: 14px;
        background: #1e293b;
        color: #fff;
        font-weight: 700;
        border: none;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s;
    }

    .btn-soft-filter:hover {
        background: #0f172a;
        transform: translateY(-2px);
    }

    .btn-soft-clear {
        height: 48px;
        width: 48px;
        border-radius: 14px;
        background: #f1f5f9;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        text-decoration: none !important;
    }

    .btn-soft-clear:hover { background: #e2e8f0; color: #1e293b; }

    .avatar-soft-cell {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        margin-right: 12px;
        background: #f8fafc;
        object-fit: cover;
    }
</style>
@stop

@section('content')
<div class="page-wrapper-soft">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="page-header-soft d-flex justify-content-between align-items-center">
            <div>
                <h2>{{ __('message.employee_requests') }}</h2>
                <p class="text-muted mb-0">Manage and process mobility requirements for your department personnel.</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                {{-- Export Options --}}
                <div class="dropdown mr-2">
                    <button class="btn btn-premium dropdown-toggle btn-round" type="button" id="exportDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-download"></i> {{ __('message.export') ?? 'Export' }}
                    </button>
                    <div class="dropdown-menu dropdown-menu-right shadow-lg border-0" aria-labelledby="exportDropdown" style="border-radius: 12px; min-width: 200px;">
                        <a class="dropdown-item py-3" href="{{ route('department.requests.export', ['company_name' => $company_name ?? auth()->guard('department_head')->user()->company_name, 'type' => 'excel']) }}">
                            <i class="fas fa-file-excel text-success mr-3"></i> {{ __('message.excel_format') ?? 'Excel Format' }}
                        </a>
                        <a class="dropdown-item py-3" href="{{ route('department.requests.export', ['company_name' => $company_name ?? auth()->guard('department_head')->user()->company_name, 'type' => 'pdf']) }}">
                            <i class="fas fa-file-pdf text-danger mr-3"></i> {{ __('message.pdf_format') ?? 'PDF Format' }}
                        </a>
                        <a class="dropdown-item py-3" href="{{ route('department.requests.export', ['company_name' => $company_name ?? auth()->guard('department_head')->user()->company_name, 'type' => 'csv']) }}">
                            <i class="fas fa-file-csv text-info mr-3"></i> {{ __('message.csv_format') ?? 'CSV Format' }}
                        </a>
                        <a class="dropdown-item py-3" href="{{ route('department.requests.export', ['company_name' => $company_name ?? auth()->guard('department_head')->user()->company_name, 'type' => 'html']) }}">
                            <i class="fas fa-print text-primary mr-3"></i> {{ __('message.print_format') ?? 'Print Format' }}
                        </a>
                    </div>
                </div>
            </div>
        </div>

        @include('layouts.msg')

        <!-- Filter Bar -->
        <div class="soft-filter-bar">
            <form action="{{ route('department.requests') }}" method="GET" class="d-flex w-100 align-items-end gap-3" style="flex-wrap: nowrap;">
                <div class="soft-input-group">
                    <label class="soft-label">{{ __('message.date') }}</label>
                    <input type="date" name="date" value="{{ request('date') }}" class="soft-control">
                </div>
                <div class="soft-input-group">
                    <label class="soft-label">{{ __('message.status') }}</label>
                    <select name="status" class="soft-control">
                        <option value="">{{ __('message.all_statuses') }}</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ __('message.pending') }}</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>{{ __('message.approved') }}</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>{{ __('message.rejected') }}</option>
                    </select>
                </div>
                <div class="soft-input-group" style="flex: 1.5;">
                    <label class="soft-label">{{ __('message.search_keyword') }}</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="soft-control" placeholder="Search name, purpose, destination...">
                </div>
                <button type="submit" class="btn-soft-filter">
                    <i class="fas fa-filter"></i> {{ __('message.filter') }}
                </button>
                <a href="{{ route('department.requests') }}" class="btn-soft-clear">
                    <i class="fas fa-undo-alt"></i>
                </a>
            </form>
        </div>

        <!-- Table Card -->
        <div class="soft-table-card">
            <div class="soft-table-header">
                <h5 class="mb-0 font-weight-bold" style="color: #1e293b;">Request Stream</h5>
                <span class="badge badge-light px-3 py-2" style="border-radius: 10px; color: #64748b;">{{ $requests->total() }} Total Requests</span>
            </div>
            <div class="table-responsive">
                <table class="table table-soft mb-0">
                    <thead>
                        <tr>
                            <th width="60">#</th>
                            <th>{{ __('message.passenger_name') }}</th>
                            <th>{{ __('message.route_details') }}</th>
                            <th>{{ __('message.date_time') }}</th>
                            <th>{{ __('message.status') }}</th> 
                            <th class="text-center" width="160">{{ __('message.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $request)
                        <tr>
                            <td><span class="font-weight-bold text-muted">#{{ $requests->firstItem() + $loop->index }}</span></td>
                            <td>
                                <div>
                                    <div class="font-weight-bold text-dark">{{ $request->employee->name ?? 'Unknown' }}</div>
                                    <small class="text-muted">{{ $request->employee->position ?? 'Staff' }}</small>
                                </div>
                            </td>
                            <td>
                                <div class="text-dark font-weight-bold">{{ $request->end_location ?? $request->destination }}</div>
                                <small class="text-muted">{{ $request->start_location }}</small>
                            </td>
                            <td>
                                <div class="text-dark font-weight-bold">
                                    @if($request->calendar_mode == 'ec' && $request->start_at_ec)
                                        {{ $request->start_at_ec }}
                                    @else
                                        {{ \Carbon\Carbon::parse($request->start_at)->format('d M Y') }}
                                    @endif
                                </div>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($request->start_at)->format('h:i A') }}</small>
                            </td>
                            <td>
                                @if($request->is_urgent)
                                    <span class="pill-soft pill-urgent"><i class="fas fa-bolt"></i> {{ __('message.direct_to_vm') }}</span>
                                @elseif($request->dept_head_status == 'approved')
                                    <span class="pill-soft pill-approved"><i class="fas fa-check-circle"></i> {{ __('message.approved') }}</span>
                                @elseif($request->dept_head_status == 'rejected')
                                    <span class="pill-soft pill-rejected"><i class="fas fa-times-circle"></i> {{ __('message.rejected') }}</span>
                                @else
                                    <span class="pill-soft pill-pending"><i class="fas fa-clock"></i> {{ __('message.pending') }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn-soft-action btn-soft-view view-request-btn" data-id="{{ $request->id }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <form action="{{ route('department.request.destroy', $request->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Archive this request?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-soft-action btn-soft-delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" style="width: 80px; opacity: 0.1;" class="mb-3">
                                <h6 class="text-muted">No operational requests found.</h6>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($requests->hasPages())
            <div class="px-4 py-4 border-top">
                {{ $requests->appends(request()->query())->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Modern Modals --}}
@foreach($requests as $request)
    <div class="modal fade" id="viewModal{{ $request->id }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius: 32px; border: none; overflow: hidden;">
                <div class="modal-header p-4 border-0" style="background: #1e293b;">
                    <h5 class="modal-title font-weight-bold" style="color: #fff;"><i class="fas fa-info-circle mr-2" style="color: #facc15;"></i> Request Intelligence</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body p-4">
                    <!-- Status Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <span class="soft-label">Current Status</span>
                            @if($request->dept_head_status == 'approved')
                                <div class="font-weight-bold text-success" style="font-size: 18px;">APPROVED</div>
                            @elseif($request->dept_head_status == 'rejected')
                                <div class="font-weight-bold text-danger" style="font-size: 18px;">REJECTED</div>
                            @else
                                <div class="font-weight-bold text-warning" style="font-size: 18px;">PENDING REVIEW</div>
                            @endif
                        </div>
                        <div class="text-right">
                            <span class="soft-label">Logged On</span>
                            <div class="font-weight-bold">{{ \Carbon\Carbon::parse($request->created_at)->format('d M Y') }}</div>
                        </div>
                    </div>

                    <!-- Detail Map -->
                    <div class="p-4 rounded-lg mb-4" style="background: #f8fafc; border: 1px solid #f1f5f9; border-radius: 20px;">
                        <div class="mb-3">
                            <span class="soft-label" style="font-size: 9px;">Trip Mission</span>
                            <div class="font-weight-bold text-dark">{{ $request->purpose }}</div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <span class="soft-label" style="font-size: 9px;">Origin Point</span>
                                <div class="font-weight-bold">{{ $request->start_location }}</div>
                            </div>
                            <div class="col-6 text-right">
                                <span class="soft-label" style="font-size: 9px;">Target Point</span>
                                <div class="font-weight-bold">{{ $request->end_location ?? $request->destination }}</div>
                            </div>
                        </div>
                    </div>

                    @if(!$request->dept_head_status || $request->dept_head_status == 'pending')
                    <div class="row gutter-xs mt-4">
                        <div class="col-6">
                            <form action="{{ route('department.request.approve', $request->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-block py-3 font-weight-bold" style="background: #22c55e; color: #fff; border-radius: 16px;">
                                    <i class="fas fa-check mr-2"></i> APPROVE
                                </button>
                            </form>
                        </div>
                        <div class="col-6">
                            <button type="button" class="btn btn-block py-3 font-weight-bold" style="background: #ef4444; color: #fff; border-radius: 16px;"
                                    onclick="$('#viewModal{{ $request->id }}').modal('hide'); setTimeout(() => { $('#rejectModal{{ $request->id }}').modal('show'); }, 300);">
                                <i class="fas fa-times mr-2"></i> REJECT
                            </button>
                        </div>
                    </div>
                    @endif

                    @if($request->dept_head_status == 'rejected')
                    <div class="alert mt-3 py-3" style="background: #fef2f2; border: 1px solid #fee2e2; border-radius: 16px;">
                        <span class="soft-label" style="color: #ef4444;">Feedback</span>
                        <p class="mb-0 font-weight-bold" style="color: #991b1b;">{{ $request->dept_head_rejection_reason ?? 'No feedback provided.' }}</p>
                    </div>
                    @endif
                </div>
                <div class="modal-footer p-4 border-0">
                    <a href="{{ route('department.request.pdf', $request->id) }}" class="btn btn-block py-3" style="background: #facc15; color: #1e293b; border-radius: 16px; font-weight: 800;">
                        <i class="fas fa-file-pdf mr-2"></i> EXPORT INTELLIGENCE
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if(!$request->dept_head_status || $request->dept_head_status == 'pending')
    <div class="modal fade" id="rejectModal{{ $request->id }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius: 32px; border: none;">
                <div class="modal-header p-4 border-0 bg-danger">
                    <h5 class="modal-title font-weight-bold text-white">Rejection Protocol</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <form action="{{ route('department.request.reject', $request->id) }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <label class="soft-label">Explanation Required</label>
                        <textarea name="rejection_reason" class="soft-control" rows="4" placeholder="Detail the reason for rejecting this mobility request..." required style="height: auto;"></textarea>
                    </div>
                    <div class="modal-footer p-4 border-0">
                        <button type="button" class="btn btn-light round py-3 px-4 mr-auto" onclick="$('#rejectModal{{ $request->id }}').modal('hide'); $('#viewModal{{ $request->id }}').modal('show');">BACK</button>
                        <button type="submit" class="btn font-weight-bold py-3 px-5 text-white" style="background: #ef4444; border-radius: 16px;">CONFIRM REJECTION</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
@endforeach

<script>
document.addEventListener('DOMContentLoaded', function() {
    $('.view-request-btn').on('click', function() {
        const requestId = $(this).data('id');
        $('#viewModal' + requestId).modal('show');
    });

    const filterInput = document.getElementById('page-quick-filter');
    if (filterInput) {
        filterInput.addEventListener('keyup', function() {
            const value = this.value.toLowerCase();
            const tableRows = document.querySelectorAll('.table-soft tbody tr');
            tableRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.indexOf(value) > -1 ? '' : 'none';
            });
        });
    }
});
</script>
@endsection
