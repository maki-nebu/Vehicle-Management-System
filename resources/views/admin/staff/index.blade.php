@extends('layouts.admin')

@section('title', 'Manage Staff')

@section('content')
    <div class="container-fluid" style="padding-top: 10px;">
        @include('layouts.msg')
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            <div class="header-icon"><i class="fas fa-users-cog"></i></div>
                            <div>
                                <strong>Staff</strong> Directory
                                <small>Manage administrative assistants and their system access</small>
                            </div>
                        </h2>
                        <ul class="header-dropdown">
                            <li>
                                <a href="{{ route('admin.staff.create') }}" class="btn btn-primary text-white" style="border-radius: 6px; font-weight: 600;"><i class="fas fa-plus mr-1"></i> Add New Staff</a>
                            </li>
                        </ul>
                    </div>

                    <!-- Column-Specific Filters -->
                    <div class="body pb-2">
                        <form method="GET" action="{{ route('admin.staff.index') }}" id="filterForm">
                            <div class="row">
                                <div class="col-md-3">
                                    <label class="font-weight-bold small text-muted">NAME</label>
                                    <input type="text" name="name" class="form-control form-control-sm" placeholder="Filter by name..." value="{{ request('name') }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="font-weight-bold small text-muted">EMAIL</label>
                                    <input type="text" name="email" class="form-control form-control-sm" placeholder="Filter by email..." value="{{ request('email') }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="font-weight-bold small text-muted">ROLE</label>
                                    <select name="role" class="form-control form-control-sm">
                                        <option value="">All Roles</option>
                                        @foreach($roles as $role)
                                            <option value="{{ $role->id }}" {{ request('role') == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary btn-sm px-3" style="border-radius: 6px;"><i class="fas fa-search mr-1"></i> Filter</button>
                                    @if(request()->hasAny(['name', 'email', 'role']))
                                        <a href="{{ route('admin.staff.index') }}" class="btn btn-secondary btn-sm ml-1" style="border-radius: 6px;" title="Clear Filters"><i class="fas fa-redo"></i></a>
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
                                        <th style="width: 25%;">Staff Member</th>
                                        <th style="width: 25%;">Email Address</th>
                                        <th style="width: 20%;">Roles</th>
                                        <th style="width: 15%;">Joined Date</th>
                                        <th style="width: 10%;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($staff as $member)
                                    <tr>
                                        <td>{{ $loop->iteration + ($staff->currentPage() - 1) * $staff->perPage() }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avtar-pic" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8); line-height: 35px; width: 35px; height: 35px; border-radius: 10px; color: #fff; text-align: center;">
                                                    @if($member->profile_photo)
                                                        <img src="{{ asset('storage/' . $member->profile_photo) }}" alt="" style="width: 100%; height: 100%; border-radius: 10px; object-fit: cover;">
                                                    @else
                                                        <span class="font-weight-bold">{{ strtoupper(substr($member->name, 0, 1)) }}</span>
                                                    @endif
                                                </div>
                                                <div class="ml-3">
                                                    <p class="mb-0 font-weight-bold" style="color: #334155;">{{ $member->name }}</p>
                                                    <span class="text-muted small">ID: #{{ $member->id }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="text-muted"><i class="far fa-envelope mr-1"></i> {{ $member->email }}</span>
                                        </td>
                                        <td>
                                            @foreach($member->roles as $role)
                                                <span class="badge badge-pill badge-soft-primary px-2" style="background: rgba(59, 130, 246, 0.1); color: #2563eb; font-size: 10px;">{{ $role->name }}</span>
                                            @endforeach
                                            @if($member->roles->isEmpty())
                                                <span class="text-muted small">No Role Assigned</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="text-muted small font-weight-bold"><i class="far fa-calendar-alt mr-1"></i> {{ $member->created_at->format('M d, Y') }}</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center" style="gap: 5px;">
                                                <a href="{{ route('admin.staff.edit', $member->id) }}" class="btn-action-admin btn-admin-edit" title="Edit Staff">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.staff.destroy', $member->id) }}" method="POST" class="m-0" onsubmit="return confirm('Are you sure you want to delete this staff member?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-action-admin btn-admin-danger" title="Delete Staff">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                    
                                    @if($staff->isEmpty())
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <div class="text-muted opacity-50">
                                                <i class="fas fa-user-shield fa-3x mb-3"></i>
                                                <p class="font-weight-bold mb-0">No assistant accounts found.</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-center mt-3">
                            {{ $staff->links() }}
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
