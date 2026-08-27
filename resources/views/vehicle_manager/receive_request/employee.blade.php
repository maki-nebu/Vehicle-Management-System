@extends('layouts.vehicle_manager')

@section('title', 'Employee Requests')

@section('content')

    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Employee Requests</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.dashboard') }}"><i class="fas fa-home"></i> {{ __('message.dashboard') }}</a></li>
                    <li class="breadcrumb-item active">Staff Individual Requests</li>
                </ul>
                <button class="btn btn-primary btn-icon mobile_menu" type="button"><i class="zmdi zmdi-sort-amount-desc"></i></button>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            <div class="header-icon"><i class="fas fa-user-circle"></i></div>
                            <div>
                                <strong>Staff Missions</strong> List
                                <small>Review and assign resources to individual employee travel requests</small>
                            </div>
                        </h2>
                    </div>

                    <!-- Column-Specific Filters -->
                    <div class="body pb-2">
                        <form method="GET" action="{{ route('vehicle_manager.requests.employee') }}" id="filterForm">
                            <div class="row">
                                <div class="col-md mb-2">
                                    <label class="font-weight-bold small text-muted">EMPLOYEE</label>
                                    <input type="text" name="employee" class="form-control form-control-sm" placeholder="Name..." value="{{ request('employee') }}">
                                </div>
                                <div class="col-md mb-2">
                                    <label class="font-weight-bold small text-muted">SEARCH</label>
                                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Purpose, etc..." value="{{ request('search') }}">
                                </div>
                                <div class="col-md mb-2">
                                    <label class="font-weight-bold small text-muted">LOCATION</label>
                                    <input type="text" name="location" class="form-control form-control-sm" placeholder="Origin/Dest..." value="{{ request('location') }}">
                                </div>
                                <div class="col-md mb-2">
                                    <label class="font-weight-bold small text-muted">STATUS</label>
                                    <select name="status" class="form-control form-control-sm">
                                        <option value="">All Status</option>
                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                    </select>
                                </div>
                                <div class="col-md-auto mb-2">
                                    <label class="font-weight-bold small text-muted">DATE RANGE</label>
                                    <div class="d-flex" style="gap: 5px;">
                                        <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date') }}" title="Start Date">
                                        <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date') }}" title="End Date">
                                    </div>
                                </div>
                                <div class="col-md-auto mb-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary btn-sm" style="border-radius: 6px; padding-left: 15px; padding-right: 15px;"><i class="fas fa-search"></i> Filter</button>
                                    @if(request()->hasAny(['employee', 'status', 'start_date', 'end_date', 'search', 'location']))
                                        <a href="{{ route('vehicle_manager.requests.employee') }}" class="btn btn-secondary btn-sm ml-1" style="border-radius: 6px;" title="Clear Filters"><i class="fas fa-redo"></i></a>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">#</th>
                                        <th style="width: 15%;">Employee</th>
                                        <th style="min-width: 250px;">Route Details</th>
                                        <th style="width: 15%;">Date & Time</th>
                                        <th style="width: 10%;">Dept Status</th>
                                        <th style="width: 10%;">Admin Status</th>
                                        <th style="min-width: 180px;">{{ __('message.assign_vehicle') }}</th>
                                        <th style="width: 15%;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($requests as $req)
                                    <tr>
                                        <td>{{ $loop->iteration + ($requests->currentPage() - 1) * $requests->perPage() }}</td>
                                        <td>
                                            <div style="line-height: 1.2;">
                                                <span class="font-weight-bold">{{ $req->employee->name ?? 'N/A' }}</span><br>
                                                <small class="text-muted">{{ Str::limit($req->purpose, 20) }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="line-height: 1.4;">
                                                <div class="font-weight-bold" style="font-size: 14.5px; color: #1e293b;">
                                                    <i class="fas fa-map-marker-alt text-danger mr-1"></i> {{ $req->end_location ?? $req->destination }}
                                                </div>
                                                <div class="text-muted" style="font-size: 14px; margin-top: 4px; font-weight: 500;">
                                                    <i class="fas fa-long-arrow-alt-right mx-1"></i> From: {{ $req->start_location }}
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="line-height: 1.2;" class="small">
                                                <i class="fas fa-calendar-check mr-1"></i> {{ $req->start_at ? \App\Helpers\EthiopianDateHelper::toEthiopian($req->start_at) : 'N/A' }}<br>
                                                <span class="text-muted">To: {{ $req->end_at ? \App\Helpers\EthiopianDateHelper::toEthiopian($req->end_at) : 'N/A' }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            @if($req->is_urgent)
                                                <span class="status-pill-admin" style="background: #fff1f2; color: #e11d48; border: 1px dashed #fda4af; font-weight: 700; font-size: 10px;">DIRECT TO ADMIN</span>
                                            @elseif($req->dept_head_status == 'approved')
                                                <span class="status-pill-admin spa-approved">Approved</span>
                                            @elseif($req->dept_head_status == 'rejected')
                                                <span class="status-pill-admin spa-rejected">Rejected</span>
                                            @else
                                                <span class="status-pill-admin spa-pending">Pending</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($req->status == 'approved' || $req->status == 'completed')
                                                <span class="status-pill-admin spa-approved">
                                                    {{ ucfirst($req->status) }}
                                                </span>
                                            @elseif($req->status == 'rejected')
                                                <span class="status-pill-admin spa-rejected">
                                                    Rejected
                                                </span>
                                            @else
                                                <span class="status-pill-admin spa-pending">
                                                    Pending
                                                </span>
                                            @endif
                                        </td>
                                        <td style="padding: 24px 15px;">
                                            @if($req->driver || $req->vehicle)
                                                <div style="line-height: 1.4;">
                                                    @if($req->vehicle)
                                                        <div style="font-weight: 700; color: #0369a1; font-size: 14px;">
                                                            <i class="fas fa-car mr-1"></i> {{ $req->vehicle->name }}
                                                            <span class="badge badge-info ml-1" style="font-size: 10px;">{{ $req->vehicle->plate_number }}</span>
                                                        </div>
                                                    @endif
                                                    @if($req->driver)
                                                        <div style="font-weight: 600; color: #047857; font-size: 13px; margin-top: 4px;">
                                                            <i class="fas fa-id-card-alt mr-1"></i> {{ $req->driver->name }}
                                                        </div>
                                                    @endif
                                                </div>
                                            @else
                                                <span class="status-pill-admin" style="background: #fffbeb; color: #d97706; border: 1px dashed #fcd34d;">Not assigned</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center" style="gap: 5px;">
                                                @if($req->status == 'pending')
                                                    <a href="{{ route('vehicle_manager.requests.employee.assign', $req->id) }}" class="btn-action-admin btn-admin-success" title="Approve">
                                                        <i class="fas fa-check"></i>
                                                    </a>
                                                    <button type="button" class="btn-action-admin btn-admin-danger" title="Reject" data-toggle="modal" data-target="#rejectModal{{ $req->id }}">
                                                        <i class="fas fa-times"></i>
                                                    </button>

                                                    <!-- Reject Modal -->
                                                    <div class="modal fade" id="rejectModal{{ $req->id }}" tabindex="-1" role="dialog">
                                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                                            <div class="modal-content text-left">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title">Reject Request #{{ $req->id }}</h5>
                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                        <span aria-hidden="true">&times;</span>
                                                                    </button>
                                                                </div>
                                                                <form action="{{ route('vehicle_manager.requests.employee.reject', $req->id) }}" method="POST">
                                                                    @csrf
                                                                    <div class="modal-body">
                                                                        <div class="form-group">
                                                                            <label class="font-weight-bold">Rejection Reason <span class="text-danger">*</span></label>
                                                                            <textarea name="rejection_reason" class="form-control" rows="4" required placeholder="Why are you rejecting this request?"></textarea>
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-default btn-round btn-simple" data-dismiss="modal">CANCEL</button>
                                                                        <button type="submit" class="btn btn-danger btn-round text-white">CONFIRM REJECTION</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @elseif(in_array($req->status, ['approved', 'completed']))
                                                    <a href="{{ route('vehicle_manager.status.show', ['type' => 'employee', 'id' => $req->id]) }}" class="btn-action-admin btn-admin-view" title="View">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                @elseif($req->status == 'rejected')
                                                    <button type="button" class="btn-action-admin btn-admin-edit" title="Reason" onclick="showReason('{{ addslashes($req->admin_rejection_reason) }}')">
                                                        <i class="fas fa-info-circle"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-center mt-3">
                            {{ $requests->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Rejection Reason Modal -->
    <div class="modal fade" id="reasonModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Rejection Reason</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p id="rejectionReasonText" class="text-dark"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-round btn-simple" data-dismiss="modal">CLOSE</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let formTimeout = null;

        document.addEventListener('DOMContentLoaded', function() {
            const filterForm = document.getElementById('filterForm');
            if(filterForm) {
                const inputs = filterForm.querySelectorAll('input, select');
                inputs.forEach(input => {
                    if(input.type === 'text') {
                        input.addEventListener('input', function() {
                             clearTimeout(formTimeout);
                             formTimeout = setTimeout(() => {
                                 filterForm.submit();
                             }, 700);
                        });
                    } else {
                        input.addEventListener('change', function() {
                            filterForm.submit();
                        });
                    }
                });
            }
        });

        function showReason(reason) {
            document.getElementById('rejectionReasonText').innerText = reason || 'No reason provided.';
            $('#reasonModal').modal('show');
        }
    </script>
</section>
@endsection
