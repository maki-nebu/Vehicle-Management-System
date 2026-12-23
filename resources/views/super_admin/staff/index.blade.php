@extends('layouts.super')

@section('title', 'Manage System Staff')

@section('breadcrumb')
    <span class="bc-active">Manage System Staff</span>
@endsection

@section('css')
<style>
    .avtar-pic {
        width: 40px;
        height: 40px;
        line-height: 40px;
        border-radius: 50%;
        font-weight: 700;
        color: #fff;
        text-align: center;
        flex-shrink: 0;
    }
</style>
@endsection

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
                                <strong>Manage</strong> Staff
                                <small>Manage super admin assistants and their roles</small>
                            </div>
                        </h2>
                        <a href="{{ route('super_admin.staff.create') }}" class="btn btn-premium btn-sm">
                            <i class="fas fa-user-plus"></i> Add New Staff
                        </a>
                    </div>

                    <div class="body pb-2">
                        <form method="GET" action="{{ route('super_admin.staff.index') }}">
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <label class="font-weight-bold small text-muted">SEARCH</label>
                                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Name or Email..." value="{{ request('search') }}">
                                </div>
                                <div class="col-md-3 mb-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary btn-sm btn-block" style="border-radius: 6px;">
                                        <i class="fas fa-search"></i> FILTER
                                    </button>
                                    @if(request()->has('search') && request('search'))
                                        <a href="{{ route('super_admin.staff.index') }}" class="btn btn-secondary btn-sm ml-1" style="border-radius: 6px;" title="Clear Filters">
                                            <i class="fas fa-redo"></i>
                                        </a>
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
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Roles</th>
                                        <th>Joined Date</th>
                                        <th style="width: 15%;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($staff as $member)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avtar-pic" style="background: {{ ['#6366f1', '#ec4899', '#f59e0b', '#10b981', '#ef4444'][$loop->index % 5] }};">
                                                    <span>{{ strtoupper(substr($member->name, 0, 1)) }}</span>
                                                </div>
                                                <div class="ml-3">
                                                    <p class="mb-0 font-weight-bold text-dark">{{ $member->name }}</p>
                                                    @if(Auth::guard('super_admin')->id() == $member->id)
                                                        <span class="badge badge-success badge-pill" style="font-size: 9px;">YOU</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $member->email }}</td>
                                        <td>
                                            @foreach($member->roles as $role)
                                                <span class="status-pill-admin spa-info">{{ $role->name }}</span>
                                            @endforeach
                                        </td>
                                        <td>{{ $member->created_at->format('M d, Y') }}</td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center" style="gap: 5px;">
                                                <a href="{{ route('super_admin.staff.edit', $member->id) }}" class="btn-action-admin btn-admin-edit" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>

                                                @if(Auth::guard('super_admin')->id() != $member->id)
                                                <form action="{{ route('super_admin.staff.destroy', $member->id) }}" method="POST" class="m-0" onsubmit="return confirm('Delete this staff member?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-action-admin btn-admin-danger" title="Delete">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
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
