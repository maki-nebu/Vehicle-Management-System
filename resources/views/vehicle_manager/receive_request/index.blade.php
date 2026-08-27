@extends('layouts.vehicle_manager')

@section('title', 'Receive Requests')

@section('content')

    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>All Receive Requests</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.dashboard') }}"><i class="zmdi zmdi-home"></i> Dashboard</a></li>
                    <li class="breadcrumb-item active">Receive Requests</li>
                </ul>
                <button class="btn btn-primary btn-icon mobile_menu" type="button"><i class="zmdi zmdi-sort-amount-desc"></i></button>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12">
                <button class="btn btn-primary btn-icon float-right right_icon_toggle_btn" type="button"><i class="zmdi zmdi-arrow-right"></i></button>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            <div class="header-icon"><i class="zmdi zmdi-assignment-o"></i></div>
                            <div>
                                <strong>Request</strong> Repository
                                <small>Consolidated list of all personnel transport requests</small>
                            </div>
                        </h2>
                    </div>
                    <!-- Column-Specific Filters -->
                    <div class="body pb-2">
                        <form method="GET" action="{{ route('vehicle_manager.requests.index') }}" id="filterForm">
                            <div class="row">
                                <div class="col-md-3">
                                    <label class="font-weight-bold small text-muted">GLOBAL SEARCH</label>
                                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Name, Purpose, Route..." value="{{ request('search') }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="font-weight-bold small text-muted">LOCATION</label>
                                    <input type="text" name="location" class="form-control form-control-sm" placeholder="Origin/Dest..." value="{{ request('location') }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="font-weight-bold small text-muted">STATUS</label>
                                    <select name="status" class="form-control form-control-sm">
                                        <option value="">All Status</option>
                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="font-weight-bold small text-muted">SPECIFIC DATE</label>
                                    <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}">
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary btn-sm btn-block" style="border-radius: 6px;"><i class="fas fa-search"></i> Filter</button>
                                    @if(request()->hasAny(['search', 'status', 'date', 'location']))
                                        <a href="{{ route('vehicle_manager.requests.index') }}" class="btn btn-secondary btn-sm ml-1" style="border-radius: 6px;" title="Clear Filters"><i class="fas fa-redo"></i></a>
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
                                        <th>#</th>
                                        <th>Requestor</th>
                                        <th>Purpose</th>
                                        <th>Route</th>
                                        <th>Start Time</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($requests as $req)
                                    <tr>
                                        <td>{{ $loop->iteration + ($requests->currentPage() - 1) * $requests->perPage() }}</td>
                                        <td>
                                            <strong>
                                                {{ $req->employee->name ?? '' }}
                                                {{ $req->departmentHead->name ?? '' }}
                                            </strong>
                                        </td>
                                        <td>{{ Str::limit($req->purpose, 30) }}</td>
                                        <td>
                                            <div class="small">
                                                <span>{{ $req->start_location }}</span><br>
                                                <i class="fas fa-arrow-down text-muted"></i> <span>{{ $req->end_location ?? $req->destination }}</span>
                                            </div>
                                        </td>
                                        <td>{{ $req->start_at }}</td>
                                        <td>
                                            @if($req->status == 'approved')
                                                <span class="status-pill-admin spa-approved">Approved</span>
                                            @elseif($req->status == 'rejected')
                                                <span class="status-pill-admin spa-rejected">Rejected</span>
                                            @else
                                                <span class="status-pill-admin spa-pending">Pending</span>
                                            @endif
                                        </td>
                                        <td class="d-flex align-items-center" style="gap: 5px;">
                                            @if($req->status == 'pending')
                                                <a href="{{ route('requests.approve.form', $req->id) }}" class="btn-action-admin btn-admin-success" title="Approve">
                                                    <i class="fas fa-check"></i>
                                                </a>
                                            @endif
                                            <a href="{{ route('vehicle_manager.status.show', ['type' => 'vehicle', 'id' => $req->id]) }}" class="btn-action-admin btn-admin-view" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            {{ $requests->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('javascript')
<script src="/Smart/Admin/assets/js/pages/tables/jquery-datatable.js"></script>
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
</script>
@endsection
