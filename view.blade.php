@extends('layouts.admin')

@section('title', 'Verify & Assign Request')

@section('content')
<section class="content">
    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Verify Request</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="zmdi zmdi-home"></i> Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('requests.department_head') }}">Requests</a></li>
                    <li class="breadcrumb-item active">Verify</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row clearfix">
            <!-- Request Details -->
            <div class="col-lg-4 col-md-12">
                <div class="card profile-header">
                    <div class="body text-center">
                        <div class="profile-image"> 
                            @if($request->departmentHead)
                                @if($request->departmentHead->profile_photo)
                                    <img src="{{ asset('storage/' . $request->departmentHead->profile_photo) }}" class="rounded-circle" alt="profile-image" style="width: 120px; height: 120px; object-fit: cover;">
                                @else
                                    <img src="{{ asset('assets/images/user.png') }}" class="rounded-circle" alt="profile-image" style="width: 120px;">
                                @endif
                                <div>
                                    <h4 class="m-b-0"><strong>{{ $request->departmentHead->name }}</strong></h4>
                                    <span class="job_post">{{ $request->departmentHead->department ?? 'Department Head' }}</span>
                                    <p class="m-t-10">{{ $request->departmentHead->company_name ?? '' }}</p>
                                </div>
                            @elseif($request->employee)
                                <img src="{{ asset('assets/images/user.png') }}" class="rounded-circle" alt="profile-image" style="width: 120px;">
                                <div>
                                    <h4 class="m-b-0"><strong>{{ $request->employee->name }}</strong></h4>
                                    <span class="job_post">Employee</span>
                                    <p class="m-t-10">{{ $request->employee->email ?? '' }}</p>
                                </div>
                            @else
                                <img src="{{ asset('assets/images/user.png') }}" class="rounded-circle" alt="profile-image" style="width: 120px;">
                                <div>
                                    <h4 class="m-b-0"><strong>Unknown</strong></h4>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="header">
                        <h2><strong>Request</strong> Details</h2>
                    </div>
                    <div class="body">
                        <small class="text-muted">Purpose</small>
                        <p>{{ $request->purpose }}</p>
                        <hr>
                        <small class="text-muted">Destination</small>
                        <p>{{ $request->destination }}</p>
                        <hr>
                        <small class="text-muted">Date & Time</small>
                        <p>{{ $request->start_date }} at {{ $request->start_time }}</p>
                        <hr>
                        <small class="text-muted">Passengers</small>
                        <p>{{ $request->passengers }}</p>
                    </div>
                </div>
            </div>

           v>
                                
                     
                            <div class="row clearfix">
                                <div class="col-sm-12 mt-4">
                                    <button type="submit" class="btn btn-primary btn-round">Accept & Approved</button>
                                    <a href="{{ route('department_head.requests') }}" class="btn btn-default btn-round btn-simple">Cancel</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
