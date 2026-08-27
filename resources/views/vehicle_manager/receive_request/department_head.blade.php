@extends('layouts.vehicle_manager')

@section('title', 'Dept Head Requests')

@section('content')

    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Dept Head Requests</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.dashboard') }}"><i class="zmdi zmdi-home"></i> Dashboard</a></li>
                    <li class="breadcrumb-item active">Operational Pool Requests</li>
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
                            <div class="header-icon"><i class="fas fa-city"></i></div>
                            <div>
                                <strong>Pool Requests</strong> List
                                <small>Review and assign resources to department-level vehicle pool requests</small>
                            </div>
                        </h2>
                    </div>

                    <!-- Column-Specific Filters -->
                    <div class="body pb-2">
                        <form method="GET" action="{{ route('vehicle_manager.requests.department_head') }}" id="filterForm">
                            <div class="row">
                                <div class="col-md mb-2">
                                    <label class="font-weight-bold small text-muted">DEPT HEAD</label>
                                    <input type="text" name="head" class="form-control form-control-sm" placeholder="Name..." value="{{ request('head') }}">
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
                                    @if(request()->hasAny(['head', 'status', 'start_date', 'end_date', 'search', 'location']))
                                        <a href="{{ route('vehicle_manager.requests.department_head') }}" class="btn btn-secondary btn-sm ml-1" style="border-radius: 6px;" title="Clear Filters"><i class="fas fa-redo"></i></a>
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
                                        <th style="width: 15%;">Dept Head</th>
                                        <th style="width: 15%;">Purpose</th>
                                        <th style="width: 15%;">Start Time</th>
                                        <th style="width: 20%;">Assignment</th>
                                        <th style="width: 15%;">Status</th>
                                        <th style="width: 15%;" class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($requests as $req)
                                    <tr>
                                        <td>{{ $loop->iteration + ($requests->currentPage() - 1) * $requests->perPage() }}</td>
                                        <td><strong>{{ $req->departmentHead->name ?? 'N/A' }}</strong></td>
                                        <td>{{ Str::limit($req->purpose, 40) }}</td>
                                        <td>
                                            <span class="small">
                                                <i class="fas fa-calendar-alt mr-1"></i> {{ $req->start_at ? \App\Helpers\EthiopianDateHelper::toEthiopian($req->start_at) : 'N/A' }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($req->driver || $req->vehicle)
                                                <div class="small">
                                                    <div><i class="fas fa-id-card-alt mr-1"></i> <strong>{{ $req->driver->name ?? 'N/A' }}</strong></div>
                                                    <div><i class="fas fa-car mr-1"></i> {{ $req->vehicle->plate_number ?? 'N/A' }}</div>
                                                </div>
                                            @else
                                                <span class="text-muted small">Not assigned</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($req->status == 'approved' || $req->status == 'completed')
                                                <span class="status-pill-admin spa-approved">
                                                    <i class="fas fa-check-circle mr-1"></i> {{ ucfirst($req->status) }}
                                                </span>
                                            @elseif($req->status == 'rejected')
                                                <span class="status-pill-admin spa-rejected">
                                                    <i class="fas fa-times-circle mr-1"></i> Rejected
                                                </span>
                                            @else
                                                <span class="status-pill-admin spa-pending">
                                                    <i class="fas fa-clock mr-1"></i> Pending
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center" style="gap: 5px;">
                                                {{-- View Details (All Statuses) --}}
                                                <a href="{{ route('vehicle_manager.status.show', ['type' => 'vehicle', 'id' => $req->id]) }}" class="btn-action-admin btn-admin-view" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>

                                                @if($req->status == 'pending')
                                                    {{-- Approve --}}
                                                    <a href="{{ route('vehicle_manager.requests.assign', $req->id) }}" class="btn-action-admin btn-admin-success" title="Approve/Assign">
                                                        <i class="fas fa-check"></i>
                                                    </a>
                                                    {{-- Reject --}}
                                                    <button type="button" class="btn-action-admin btn-admin-danger" title="Reject" onclick="handleReject({{ $req->id }})">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                    <form id="rejectForm{{ $req->id }}" action="{{ route('vehicle_manager.requests.reject', $req->id) }}" method="POST" style="display:none;">
                                                        @csrf
                                                        <input type="hidden" name="rejection_reason" id="rejectionReason{{ $req->id }}">
                                                    </form>
                                                @elseif($req->status == 'rejected')
                                                    {{-- Rejection Reason --}}
                                                    <button type="button" class="btn-action-admin btn-admin-edit" title="Rejection Reason" onclick="showReason('{{ addslashes($req->admin_rejection_reason) }}')">
                                                        <i class="fas fa-info-circle"></i>
                                                    </button>
                                                @endif

                                                {{-- Delete (All Statuses) --}}
                                                <form action="{{ route('vehicle_manager.requests.destroy', $req->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this request?');" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-action-admin btn-admin-danger" title="Delete">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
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

    <!-- Reject Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger">Confirm Rejection</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Rejection Reason <span class="text-danger">*</span></label>
                        <textarea id="modalRejectionReason" class="form-control" rows="4" required placeholder="Why are you rejecting this request?"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-round btn-simple" data-dismiss="modal">CANCEL</button>
                    <button type="button" class="btn btn-danger btn-round" onclick="submitReject()">CONFIRM REJECTION</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentRejectId = null;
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

        function handleReject(id) {
            currentRejectId = id;
            $('#rejectModal').modal('show');
        }

        function submitReject() {
            if (!currentRejectId) return;
            
            const reason = document.getElementById('modalRejectionReason').value;
            if (!reason.trim()) {
                alert('Please enter a rejection reason.');
                return;
            }

            document.getElementById('rejectionReason' + currentRejectId).value = reason;
            document.getElementById('rejectForm' + currentRejectId).submit();
        }

        function showReason(reason) {
            document.getElementById('rejectionReasonText').innerText = reason || 'No reason provided.';
            $('#reasonModal').modal('show');
        }
    </script>
</section>
@endsection
