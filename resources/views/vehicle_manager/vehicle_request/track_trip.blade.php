@extends('layouts.vehicle_manager')

@section('title', 'Track Trip')

@section('content')

    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Track Trip</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.dashboard') }}"><i class="zmdi zmdi-home"></i> Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.active_trips') }}">Active Trips</a></li>
                    <li class="breadcrumb-item active">Track</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row clearfix">
            <div class="col-lg-8 col-md-12">
                <div class="card">
                    <div class="header">
                        <h2><strong>Trip</strong> Details</h2>
                    </div>
                    <div class="body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Requestor:</strong> {{ $request->employee->name ?? 'N/A' }}</p>
                                <p><strong>Driver:</strong> {{ $request->driver->name ?? 'N/A' }}</p>
                                <p><strong>Vehicle:</strong> {{ $request->vehicle->plate_number ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>From:</strong> {{ $request->start_location }}</p>
                                <p><strong>To:</strong> {{ $request->end_location }}</p>
                                <p><strong>Status:</strong> <span class="badge badge-info">{{ ucfirst($request->trip_status) }}</span></p>
                            </div>
                        </div>

                        <hr>

                        @if($request->trip_status == 'scheduled')
                            <form action="{{ route('vehicle_manager.start_trip', $request->id) }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label>Initial Fuel Level (Liters/Percentage)</label>
                                    <input type="text" name="initial_fuel" class="form-control" required placeholder="e.g. 50L">
                                </div>
                                <button type="submit" class="btn btn-success btn-lg btn-block">START TRIP</button>
                            </form>
                        @elseif($request->trip_status == 'started')
                            <div class="text-center m-b-20">
                                <h3>Trip In Progress</h3>
                                <h1 id="timer" class="display-4 text-success">00:00:00</h1>
                                <p>Started at: {{ $request->trip_start_time }}</p>
                            </div>

                            <form action="{{ route('vehicle_manager.end_trip', $request->id) }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label>Fuel Consumed / Waste (Liters)</label>
                                    <input type="text" name="fuel_waste" class="form-control" required placeholder="e.g. 5L">
                                </div>
                                <button type="submit" class="btn btn-danger btn-lg btn-block">FINISH TRIP</button>
                            </form>
                        @else
                            <div class="alert alert-success">
                                <strong>Trip Completed!</strong>
                                <p>Fuel Waste: {{ $request->fuel_waste }}</p>
                                <p>Duration: {{ \Carbon\Carbon::parse($request->trip_start_time)->diffForHumans(\Carbon\Carbon::parse($request->trip_end_time), true) }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('javascript')
<script>
    @if($request->trip_status == 'started' && $request->trip_start_time)
        // Simple timer logic
        const startTime = new Date("{{ $request->trip_start_time }}").getTime();
        
        setInterval(function() {
            const now = new Date().getTime();
            const distance = now - startTime;
            
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);
            
            document.getElementById("timer").innerHTML = 
                (hours < 10 ? "0" + hours : hours) + ":" + 
                (minutes < 10 ? "0" + minutes : minutes) + ":" + 
                (seconds < 10 ? "0" + seconds : seconds);
        }, 1000);
    @endif
</script>
@endsection
