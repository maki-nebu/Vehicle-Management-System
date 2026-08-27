@extends('layouts.department_head')

@section('title', 'Edit Employee')

@section('content')

    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Edit Employee</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('department.dashboard') }}"><i class="zmdi zmdi-home"></i> Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('department.employees.index') }}">Employees</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ul>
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
                            <div class="header-icon"><i class="zmdi zmdi-edit"></i></div>
                            <div>
                                <strong>Edit</strong> Employee
                                <small>Update details for {{ $employee->name }}</small>
                            </div>
                        </h2>
                    </div>
                    <div class="body">
                        <form action="{{ route('department.employees.update', $employee->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <h5 class="section-title">Employee Details</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label for="name">{{ __('message.full_name') }} *</label>
                                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" placeholder="Enter full name" value="{{ old('name', $employee->name) }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label for="email">{{ __('message.email') }} *</label>
                                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" placeholder="Enter email address" value="{{ old('email', $employee->email) }}" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label for="password">{{ __('message.password') }}</label>
                                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Leave blank to keep current password">
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label for="password_confirmation">{{ __('message.confirm_password') }}</label>
                                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Repeat new password">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group mb-4">
                                        <label for="position">Position</label>
                                        <input type="text" name="position" id="position" class="form-control" placeholder="e.g. Senior Developer" value="{{ old('position', $employee->position) }}">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label for="phone">{{ __('message.phone') }}</label>
                                        <input type="text" name="phone" id="phone" class="form-control" placeholder="e.g. +251..." value="{{ old('phone', $employee->phone) }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label for="address">{{ __('message.address') }}</label>
                                        <input type="text" name="address" id="address" class="form-control" placeholder="Enter address" value="{{ old('address', $employee->address) }}">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label for="profile_photo">{{ __('message.profile_photo') }}</label>
                                        <div class="d-flex align-items-center">
                                            @if($employee->profile_photo)
                                                <img src="{{ asset('storage/' . $employee->profile_photo) }}" alt="" class="rounded mr-3" style="width: 50px; height: 50px; object-fit: cover;">
                                            @endif
                                            <input type="file" name="profile_photo" id="profile_photo" class="form-control" accept="image/*">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 d-flex align-items-center">
                                    <div class="checkbox">
                                        <input id="is_fuel_manager" name="is_fuel_manager" type="checkbox" value="1" {{ old('is_fuel_manager', $employee->is_fuel_manager) ? 'checked' : '' }}>
                                        <label for="is_fuel_manager" class="font-weight-bold" style="color: #0f172a;">
                                            {{ __('message.related_to_fuel') ?? 'Related to Fuel' }}
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-premium">
                                    <i class="zmdi zmdi-check-circle"></i> {{ __('message.update_employee') }}
                                </button>
                                <a href="{{ route('department.employees.index') }}" class="btn btn-default btn-round btn-simple">{{ __('message.cancel') }}</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')
<style>
    .section-title {
        margin-top: 10px;
        margin-bottom: 25px;
        padding-bottom: 10px;
        border-bottom: 2px solid #facc15;
        font-weight: 700;
        color: #0f172a;
        text-transform: uppercase;
    }
</style>
@endsection
