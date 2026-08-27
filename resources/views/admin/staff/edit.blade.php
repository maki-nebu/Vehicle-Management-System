@extends('layouts.admin')

@section('title', 'Edit Staff Member')

@section('content')
    <div class="container-fluid" style="padding-top: 10px;">
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            <div class="header-icon"><i class="zmdi zmdi-edit"></i></div>
                            <div>
                                <strong>Edit</strong> Staff Member
                                <small>Update assistant record: {{ $staff->name }}</small>
                            </div>
                        </h2>
                    </div>
            <div class="body">
                        <form action="{{ route('admin.staff.update', $staff->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <h5 class="section-title">Update Details</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-4">
                                <label for="name">Full Name</label>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" placeholder="Enter full name" value="{{ old('name', $staff->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-4">
                                <label for="email">Email Address</label>
                                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" placeholder="Enter email address" value="{{ old('email', $staff->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-4">
                                <label for="password">Password (Leave blank to keep current)</label>
                                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimum 8 characters">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-4">
                                <label for="password_confirmation">Confirm Password</label>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Repeat password">
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-4">
                        <label for="role_id">Assign Role</label>
                        <select name="role_id" id="role_id" class="form-control custom-select @error('role_id') is-invalid @enderror" required>
                            <option value="">Select a role...</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}" {{ old('role_id', $staffRoleId) == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                            @endforeach
                        </select>
                        @error('role_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-premium">
                            <i class="zmdi zmdi-check"></i> Save Staff Updates
                        </button>
                        <a href="{{ route('admin.staff.index') }}" class="btn btn-default btn-round btn-simple ml-2">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('css')
<style>
    /* Premium Form Styling */
    .card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }
    .card .header {
        padding: 30px;
        background: #f8fafc;
        border-bottom: 1px solid #edf2f7;
    }
    .card .body {
        padding: 40px;
    }
    .header-icon {
        float: left;
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #6366f1, #4338ca);
        color: #fff;
        text-align: center;
        line-height: 50px;
        border-radius: 12px;
        margin-right: 20px;
        font-size: 24px;
        box-shadow: 0 8px 20px rgba(99, 102, 241, 0.3);
    }
    .section-title {
        margin-top: 20px;
        margin-bottom: 35px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f1f5f9;
        font-weight: 800;
        color: #1e293b;
        text-transform: uppercase;
        font-size: 14px;
        letter-spacing: 1.5px;
        position: relative;
    }
    .section-title::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: -2px;
        width: 80px;
        height: 2px;
        background: #6366f1;
    }
    .form-group label {
        font-weight: 700;
        color: #475569;
        font-size: 13px;
        margin-bottom: 10px;
        display: block;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .form-control {
        border-radius: 12px;
        padding: 12px 18px;
        height: auto;
        border: 1px solid #e2e8f0;
        background-color: #f8fafc;
        font-size: 15px;
        color: #1e293b;
        transition: all 0.2s ease;
    }
    .form-control:focus {
        background-color: #fff;
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        color: #000;
    }
    .custom-select {
        height: auto !important;
        padding: 12px 18px !important;
        border-radius: 12px !important;
        background-color: #f8fafc !important;
        cursor: pointer;
    }
    .btn-premium {
        background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%);
        color: white;
        border: none;
        padding: 14px 28px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2);
    }
    .btn-premium:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 25px rgba(99, 102, 241, 0.3);
        color: #fff;
    }
    .btn-simple {
        border-radius: 12px;
        padding: 14px 28px;
        font-weight: 700;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 1px;
        border: 2px solid #e2e8f0;
        color: #64748b;
        transition: all 0.3s ease;
    }
    .btn-simple:hover {
        background: #f1f5f9;
        color: #1e293b;
    }
    .invalid-feedback {
        font-weight: 600;
        font-size: 12px;
        margin-top: 8px;
    }
</style>
@endsection
