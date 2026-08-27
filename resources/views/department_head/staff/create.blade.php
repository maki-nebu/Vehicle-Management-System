@extends('layouts.department_head')

@section('title', 'Add Staff Member')

@section('content')

    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Add Staff Member</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('department.dashboard') }}"><i class="zmdi zmdi-home"></i> Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('department.staff.index') }}">Staff</a></li>
                    <li class="breadcrumb-item active">Add Member</li>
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
                                <strong>Add New</strong> Staff Member
                                <small>Provide system access to a new department assistant</small>
                            </div>
                        </h2>
                    </div>
                    <div class="body">
                        <form action="{{ route('department.staff.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <h5 class="section-title">Staff Details</h5>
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
                                        <input type="email" name="email" id="email" class="form-control check-unique @error('email') is-invalid @enderror" placeholder="Enter email address" value="{{ old('email') }}" required>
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
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label for="role_id">Assign Role *</label>
                                        <select name="role_id" id="role_id" class="form-control custom-select @error('role_id') is-invalid @enderror" required>
                                            <option value="">Select a role...</option>
                                            @foreach($roles as $role)
                                                <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('role_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label for="phone">{{ __('message.phone') }}</label>
                                        <input type="text" name="phone" id="phone" class="form-control check-unique" placeholder="e.g. +251..." value="{{ old('phone') }}">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label for="address">{{ __('message.address') }}</label>
                                        <input type="text" name="address" id="address" class="form-control" placeholder="Enter address" value="{{ old('address') }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label for="profile_photo">{{ __('message.profile_photo') }}</label>
                                        <input type="file" name="profile_photo" id="profile_photo" class="form-control" accept="image/*">
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-premium">
                                    <i class="zmdi zmdi-account-add"></i> {{ __('message.register_staff') }}
                                </button>
                                <a href="{{ route('department.staff.index') }}" class="btn btn-default btn-round btn-simple">{{ __('message.cancel') }}</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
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

@section('javascript')
    @include('layouts.partials.unique_check_script')
@endsection
