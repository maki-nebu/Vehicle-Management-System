@extends('layouts.vehicle_manager')

@section('title', 'Active Trips')

@section('content')

    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Active Trips</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.dashboard') }}"><i class="zmdi zmdi-home"></i> Dashboard</a></li>
                    <li class="breadcrumb-item active">Active Trips</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row clearfix">
            @forelse($requests as $req)
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card widget_2">
                    <div class="body">
                        <h6>{{ $req->employee->name ?? 'Unknown' }}</h6>
                        <p class="m-b-0"><strong>Driver:</strong> {{ $req->driver->name ?? 'N/A' }}</p>
                        <p class="m-b-0"><strong>Vehicle:</strong> {{ $req->vehicle->plate_number ?? 'N/A' }}</p>
                        <p class="m-b-0"><strong>Route:</strong> {{ $req->start_location }} <i class="zmdi zmdi-arrow-right"></i> {{ $req->end_location }}</p>
                        
                        <div class="progress m-t-15 m-b-15" style="height: 5px;">
                            <div class="progress-bar {{ $req->trip_status == 'started' ? 'l-green' : 'l-amber' }}" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width: 100%;"></div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge {{ $req->trip_status == 'started' ? 'badge-success' : 'badge-warning' }}">
                                {{ ucfirst($req->trip_status) }}
                            </span>
                            <a href="{{ route('vehicle_manager.track_trip', $req->id) }}" class="btn btn-primary btn-sm">Manage Trip</a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="card">
                    <div class="body text-center">
                        <h5>No active trips found.</h5>
                    </div>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
