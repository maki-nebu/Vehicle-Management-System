@extends('layouts.super')

@section('title', 'Manage System Staff')

@section('content')
<section class="content">
    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Manage System Staff</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('super_admin.dashboard') }}"><i class="fas fa-home"></i> {{ __('message.dashboard') }}</a></li>
                    <li class="breadcrumb-item active">Access Control</li>
                </ul>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12 text-right">
                <a href="{{ route('super_admin.staff.create') }}" class="btn btn-primary btn-round px-4 shadow-sm" style="font-weight: 600;">
                    <i class="fas fa-user-plus mr-1"></i> Add New Staff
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
                        <h2>
                            <div class="header-icon"><i class="fas fa-users-cog"></i></div>
                            <div>
                                <strong>Manage</strong> Staff
                                <small>Manage super admin assistants and their roles</small>
                            </div>
                        </h2>
                    </div>

                    <div class="body pb-2">
                        <form method="GET" action="{{ route('super_admin.staff.index') }}">
                            <div class="row">
                                <div class="col-md-3">
                                    <label class="font-weight-bold small text-muted">SEARCH</label>
                                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Name or Email..." value="{{ request('search') }}">
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary btn-sm px-3" style="border-radius: 6px;"><i class="fas fa-search mr-1"></i> Filter</button>
                                    @if(request()->has('search'))
                                        <a href="{{ route('super_admin.staff.index') }}" class="btn btn-secondary btn-sm ml-1" style="border-radius: 6px;"><i class="fas fa-redo"></i></a>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="body">
                        <div class="table-responsive">
                            <table class="table table-custom table-hover js-basic-example">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Roles</th>
                                        <th>Joined Date</th>
                                        <th>Actions</th>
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
                                                    <p class="mb-0 font-weight-bold">{{ $member->name }}</p>
                                                    @if(Auth::guard('super_admin')->id() == $member->id)
                                                        <span class="badge badge-success badge-pill" style="font-size: 9px;">YOU</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $member->email }}</td>
                                        <td>
                                            @foreach($member->roles as $role)
                                                <span class="badge badge-info">{{ $role->name }}</span>
                                            @endforeach
                                        </td>
                                        <td>{{ $member->created_at->format('M d, Y') }}</td>
                                        <td>
                                            <div class="d-flex align-items-center" style="gap: 5px;">
                                                <a href="{{ route('super_admin.staff.edit', $member->id) }}" class="btn btn-action btn-edit-role" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                
                                                @if(Auth::guard('super_admin')->id() != $member->id)
                                                <form action="{{ route('super_admin.staff.destroy', $member->id) }}" method="POST" class="m-0" onsubmit="return confirm('Delete this staff member?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-action btn-delete-role" title="Delete">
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
</section>
@endsection

@section('css')
<style>
    /* Reusing styles from role index or defining similar ones */
    .table-custom { border-collapse: separate; border-spacing: 0 10px; }
    .table-custom thead th { border: none; color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 11px; letter-spacing: 1px; padding-bottom: 20px; }
    .table-custom tbody tr { background: #fff; box-shadow: 0 2px 10px rgba(0,0,0,0.03); transition: all 0.3s; border-radius: 12px; }
    .table-custom tbody tr:hover { transform: translateY(-3px); box-shadow: 0 5px 20px rgba(0,0,0,0.08); z-index: 99; }
    .table-custom tbody td { padding: 20px 15px; border: none; vertical-align: middle; }
    .table-custom tbody td:first-child { border-radius: 12px 0 0 12px; }
    .table-custom tbody td:last-child { border-radius: 0 12px 12px 0; }
    .avtar-pic { width: 45px; height: 45px; line-height: 45px; border-radius: 12px; font-weight: 700; color: #fff; text-align: center; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    .btn-action { width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center; border-radius: 10px; border:none; }
    .btn-edit-role { background: rgba(99, 102, 241, 0.1); color: #4f46e5; }
    .btn-delete-role { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
    .header-icon { float: left; width: 45px; height: 45px; background: linear-gradient(135deg, #6366f1, #4338ca); color: #fff; text-align: center; line-height: 45px; border-radius: 14px; margin-right: 15px; font-size: 22px; }
</style>
@endsection
