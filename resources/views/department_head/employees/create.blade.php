@extends('layouts.department_head')

@section('title', 'Register Employee')

@section('content')

    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Register Employee</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('department.dashboard') }}"><i class="zmdi zmdi-home"></i> Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('department.employees.index') }}">Employees</a></li>
                    <li class="breadcrumb-item active">Register</li>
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
                            <div class="header-icon"><i class="zmdi zmdi-account-add"></i></div>
                            <div>
                                <strong>Register New</strong> Employee
                                <small>Add a new employee to your department</small>
                            </div>
                        </h2>
                    </div>
                    <div class="body">
                        <form action="{{ route('department.employees.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <h5 class="section-title">Employee Details</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label for="name">{{ __('message.full_name') }} *</label>
                                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" placeholder="Enter full name" value="{{ old('name') }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label for="email">{{ __('message.email') }} *</label>
                                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" placeholder="Enter email address" value="{{ old('email') }}" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label for="password">{{ __('message.password') }} *</label>
                                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimum 6 characters" required>
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label for="password_confirmation">{{ __('message.confirm_password') }} *</label>
                                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Repeat password" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group mb-4">
                                        <label for="position">Position</label>
                                        <input type="text" name="position" id="position" class="form-control" placeholder="e.g. Senior Developer" value="{{ old('position') }}">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label for="phone">{{ __('message.phone') }}</label>
                                        <input type="text" name="phone" id="phone" class="form-control" placeholder="e.g. +251..." value="{{ old('phone') }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label for="address">{{ __('message.address') }}</label>
                                        <input type="text" name="address" id="address" class="form-control" placeholder="Enter address" value="{{ old('address') }}">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label for="profile_photo">{{ __('message.profile_photo') }}</label>
                                        <input type="file" name="profile_photo" id="profile_photo" class="form-control" accept="image/*">
                                    </div>
                                </div>
                                <div class="col-md-6 d-flex align-items-center">
                                    <div class="checkbox">
                                        <input id="is_fuel_manager" name="is_fuel_manager" type="checkbox" value="1" {{ old('is_fuel_manager') ? 'checked' : '' }}>
                                        <label for="is_fuel_manager" class="font-weight-bold" style="color: #0f172a;">
                                            {{ __('message.related_to_fuel') ?? 'Related to Fuel' }}
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-premium">
                                    <i class="zmdi zmdi-account-add"></i> {{ __('message.register_employee') }}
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
