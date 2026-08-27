@extends('layouts.super')

@section('title', __('Create Bureau Account'))

@section('content')

        <h2>{{ __('Create Bureau Account') }}</h2>

        <div class="card mx-auto" style="max-width: 600px;">
            <div class="body">
                <form method="POST" action="{{ route('super_admin.requests.storeAccount', ['id' => $request->id]) }}">
                    @csrf

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                  <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <!-- Bureau Name -->
                    <div class="form-group">
                        <label>{{ __('Bureau Name') }}</label>
                        <input type="text" class="form-control" value="{{ $request->company_name }}" readonly style="background-color: #f5f5f5;">
                    </div>

                    <!-- Admin Name -->
                    <div class="form-group">
                        <label>{{ __('Admin Name') }}</label>
                        <input type="text" name="name" class="form-control" value="{{ $request->admin_name }}" required>
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label>{{ __('Email (Login ID)') }}</label>
                        <input type="email" class="form-control" value="{{ $request->company_email }}" readonly style="background-color: #f5f5f5;">
                        <input type="hidden" name="email" value="{{ $request->company_email }}">
                    </div>

                    <!-- Password (visible to super admin) -->
                    <div class="form-group">
                        <label>{{ __('Password') }}</label>
                        <input type="text" name="password" class="form-control" value="{{ old('password', Illuminate\Support\Str::random(10)) }}" required>
                        <small class="text-muted">{{ __('This password will be sent to the admin via email') }}</small>
                    </div>

                    <!-- Buttons -->
                    <button type="submit" name="action" value="create" class="btn btn-primary" style="position: relative; z-index: 999; cursor: pointer;">
                        <i class="fas fa-user-plus"></i> {{ __('Create Account') }}
                    </button>

                    <button type="submit" name="action" value="create_and_send" class="btn btn-success" style="position: relative; z-index: 999; cursor: pointer;">
                        <i class="fas fa-envelope"></i> {{ __('Create & Send Email') }}
                    </button>

                    <a href="{{ route('super_admin.requests.index') }}" class="btn btn-secondary" style="position: relative; z-index: 999; cursor: pointer;">{{ __('Cancel') }}</a>

                </form>
            </div>
        </div>



<style>
.overlay { display: none !important; }
</style>
@endsection
