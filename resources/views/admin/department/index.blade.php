@extends('layouts.admin')

@section('title', 'Departments')

@section('content')
    <div class="container-fluid" style="padding-top: 10px;">
        @include('layouts.msg')

        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            <div class="header-icon"><i class="zmdi zmdi-city-alt"></i></div>
                            <div>
                                <strong>Departments</strong> List
                                <small>Manage organization structure and divisions</small>
                            </div>
                        </h2>
                    </div>

                    <!-- Column-Specific Filters -->
                    <div class="body pb-2">
                        <form method="GET" action="{{ route('admin.department.index') }}" id="filterForm">
                            <div class="row">
                                <div class="col-md-3">
                                    <label class="font-weight-bold small text-muted">DEPARTMENT NAME</label>
                                    <input type="text" name="name" class="form-control form-control-sm" placeholder="Filter by name..." value="{{ request('name') }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="font-weight-bold small text-muted">DEPARTMENT HEAD</label>
                                    <input type="text" name="head" class="form-control form-control-sm" placeholder="Filter by head name..." value="{{ request('head') }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="font-weight-bold small text-muted">START DATE</label>
                                    <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date') }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="font-weight-bold small text-muted">END DATE</label>
                                    <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date') }}">
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary btn-sm btn-block" style="border-radius: 6px;"><i class="fas fa-search"></i> FILTER</button>
                                    @if(request()->hasAny(['name', 'head', 'start_date', 'end_date']))
                                        <a href="{{ route('admin.department.index') }}" class="btn btn-secondary btn-sm ml-1" style="border-radius: 6px;" title="Clear Filters"><i class="fas fa-redo"></i></a>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover js-exportable">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">#</th>
                                        <th style="width: 20%;">Name</th>
                                        <th style="width: 25%;">Description</th>
                                        <th style="width: 15%;">Department Head</th>
                                        <th style="width: 10%;">Employees</th>
                                        <th style="width: 10%;">Status</th>
                                        <th style="width: 15%;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($departments as $index => $department)
                                    <tr>
                                        <td>{{ $loop->iteration + ($departments->currentPage() - 1) * $departments->perPage() }}</td>
                                        <td><strong>{{ $department->name }}</strong></td>
                                        <td>{{ Str::limit($department->description ?? 'N/A', 50) }}</td>
                                        <td>
                                            @if($department->departmentHead)
                                                <span class="status-pill-admin spa-approved">
                                                    <i class="fas fa-user-tie mr-1"></i> {{ $department->departmentHead->name }}
                                                </span>
                                            @else
                                                <span class="status-pill-admin spa-pending">
                                                    <i class="fas fa-exclamation-circle mr-1"></i> Unassigned
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="status-pill-admin spa-info">
                                                <i class="fas fa-users mr-1"></i> {{ $department->employees_count }} 
                                            </span>
                                        </td>
                                        <td>
                                            @if($department->isAssigned())
                                                <span class="status-pill-admin spa-approved">
                                                    Active
                                                </span>
                                            @else
                                                <span class="status-pill-admin spa-info" style="background: #f1f5f9 !important; color: #64748b !important; border-color: #e2e8f0 !important;">
                                                    Available
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center" style="gap: 5px;">
                                                <a href="{{ route('admin.department.edit', $department->id) }}" class="btn-action-admin btn-admin-edit" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button" class="btn-action-admin btn-admin-danger" title="Delete" onclick="if(confirm('Are you sure you want to delete this department?')) { document.getElementById('delete-form-{{ $department->id }}').submit(); }">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                                <form id="delete-form-{{ $department->id }}" action="{{ route('admin.department.destroy', $department->id) }}" method="POST" style="display: none;">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-3">
                            {{ $departments->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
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
