@extends('layouts.department_head')

@section('title', 'Edit Staff Member')

@section('content')

    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Edit Staff Member</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('department.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('department.staff.index') }}">Staff</a></li>
                    <li class="breadcrumb-item active">Edit Member</li>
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
                                <strong>Edit</strong> Staff ({{ $staff->name }})
                                <small>Update administrative access and details for this assistant</small>
                            </div>
                        </h2>
                    </div>
                    <div class="body">
                        <form action="{{ route('department.staff.update', $staff->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            
                            <h5 class="section-title">Staff Details</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label for="name">{{ __('message.full_name') }} *</label>
                                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $staff->name) }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label for="email">{{ __('message.email') }} *</label>
                                        <input type="email" name="email" id="email" class="form-control check-unique @error('email') is-invalid @enderror" value="{{ old('email', $staff->email) }}" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label for="password">{{ __('message.password') }} (Leave blank to keep current)</label>
                                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimum 6 characters">
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label for="password_confirmation">{{ __('message.confirm_password') }}</label>
                                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Repeat password">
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
                                                <option value="{{ $role->id }}" {{ (old('role_id', $staffRoleId) == $role->id) ? 'selected' : '' }}>
                                                    {{ $role->name }}
                                                </option>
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
                                        <input type="text" name="phone" id="phone" class="form-control check-unique" value="{{ old('phone', $staff->phone) }}" placeholder="e.g. +251...">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label for="address">{{ __('message.address') }}</label>
                                        <input type="text" name="address" id="address" class="form-control" value="{{ old('address', $staff->address) }}" placeholder="Enter address">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label for="profile_photo">{{ __('message.profile_photo') }}</label>
                                        <input type="file" name="profile_photo" id="profile_photo" class="form-control" accept="image/*">
                                        @if($staff->profile_photo)
                                            <div class="mt-2 text-muted small">
                                                <i class="zmdi zmdi-image"></i> Current Photo: 
                                                <img src="{{ asset('storage/' . $staff->profile_photo) }}" alt="Profile" class="rounded ml-2" style="width: 40px; height: 40px; object-fit: cover; border: 1px solid #ddd;">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-premium">
                                    <i class="zmdi zmdi-check-circle"></i> {{ __('message.update_staff') }}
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
