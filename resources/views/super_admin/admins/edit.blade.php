@extends('layouts.super')

@section('title', __('message.edit_admin'))

@section('content')

    <div class="admins-page">
        <div class="block-header">
            <div class="row">
                <div class="col-lg-7 col-md-6 col-sm-12">
                    <h2>{{ __('message.edit_admin') }}</h2>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('super_admin.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('super_admin.admins.index') }}">{{ __('message.manage_admins') }}</a></li>
                        <li class="breadcrumb-item active">{{ __('message.edit') }}</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <div class="row clearfix justify-content-center">
                <div class="col-lg-8 col-md-12">
                    <div class="card admins-card">
                        <div class="header">
                            <h2><strong>Edit</strong> Details</h2>
                        </div>
                        <div class="body">
                            <form action="{{ route('super_admin.admins.update', $admin->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="row clearfix mb-4 text-center">
                                    <div class="col-12">
                                        <div class="profile-photo-preview mb-3">
                                            <img id="admin_photo_preview" src="{{ $admin->profile_photo ? asset('storage/' . $admin->profile_photo) : 'https://ui-avatars.com/api/?name=' . urlencode($admin->name) . '&background=facc15&color=1e293b&size=128' }}" 
                                                 class="rounded-circle shadow-sm" border="5" style="width: 120px; height: 120px; object-fit: cover; border: 4px solid #facc15;">
                                        </div>
                                        <label for="profile_photo" class="btn btn-sm btn-outline-warning btn-round">
                                            <i class="zmdi zmdi-camera"></i> {{ __('message.change_photo') ?? 'Change Photo' }}
                                        </label>
                                        <input type="file" name="profile_photo" id="profile_photo" class="d-none" accept="image/*" onchange="previewFile(this)">
                                        @error('profile_photo')<p class="text-danger small">{{ $message }}</p>@enderror
                                    </div>
                                </div>
                                <div class="row clearfix">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Full Name</label>
                                            <input type="text" name="name" class="form-control" value="{{ old('name', $admin->name) }}" readonly style="background-color: #f8fafc; cursor: not-allowed; border-color: #e2e8f0; color: #64748b; font-weight: 600;">
                                            @error('name')<small class="text-danger">{{ $message }}</small>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Email Address</label>
                                            <input type="email" name="email" class="form-control" value="{{ old('email', $admin->email) }}" required>
                                            @error('email')<small class="text-danger">{{ $message }}</small>@enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row clearfix">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>{{ __('message.company_name') }}</label>
                                            <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $admin->company_name) }}" readonly style="background-color: #f8fafc; cursor: not-allowed; border-color: #e2e8f0; color: #64748b; font-weight: 600;">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Password</label>
                                            <input type="password" name="password" class="form-control" placeholder="New password">
                                            @error('password')<small class="text-danger">{{ $message }}</small>@enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row clearfix mt-3">
                                    <div class="col-sm-12">
                                        <button type="submit" class="btn btn-premium">
                                            <i class="zmdi zmdi-save"></i> {{ __('message.update') }} {{ __('message.admin') }}
                                        </button>
                                        <a href="{{ route('super_admin.admins.index') }}" class="btn btn-default btn-round btn-simple">
                                            <i class="zmdi zmdi-close"></i> {{ __('message.cancel') }}
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('javascript')
    <script>
        function previewFile(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('admin_photo_preview').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection
