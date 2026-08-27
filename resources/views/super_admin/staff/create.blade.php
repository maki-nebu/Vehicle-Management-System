@extends('layouts.super')

@section('title', 'Add Staff')

@section('content')
<div class="row clearfix">
    <div class="col-lg-12">
        <div class="card">
            <div class="header">
                <h2><strong>Add</strong> New Staff</h2>
            </div>
            <div class="body">
                <form action="{{ route('super_admin.staff.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Email Address" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
                        </div>
                    </div>

                    <div class="form-group mt-3">
                        <label>Assign Roles</label>
                        <div class="row">
                            @foreach($roles as $role)
                            <div class="col-md-3">
                                <div class="checkbox">
                                    <input id="role_{{ $role->id }}" type="checkbox" name="roles[]" value="{{ $role->id }}">
                                    <label for="role_{{ $role->id }}">{{ $role->name }}</label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-round mt-3">Create Staff</button>
                    <a href="{{ route('super_admin.staff.index') }}" class="btn btn-secondary btn-round mt-3">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
