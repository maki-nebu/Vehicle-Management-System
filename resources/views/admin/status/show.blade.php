@extends('layouts.admin')

@section('title', 'Trip Details')

@section('content')
<section class="content">
    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Trip Details</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="zmdi zmdi-home"></i> Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.status.index') }}">Status</a></li>
                    <li class="breadcrumb-item active">Details</li>
                </ul>
                <button class="btn btn-primary btn-icon mobile_menu" type="button"><i class="zmdi zmdi-sort-amount-desc"></i></button>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12 text-right">
                <a href="{{ route('admin.status.pdf', ['type' => $type, 'id' => $trip->id]) }}" class="btn btn-primary btn-round">
                    <i class="zmdi zmdi-collection-pdf"></i> DOWNLOAD PDF
                </a>
                <a href="{{ route('admin.status.index') }}" class="btn btn-default btn-round btn-simple">
                     BACK
                </a>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            <div class="header-icon"><i class="zmdi zmdi-assignment-account"></i></div>
                            <div>
                                <strong>Trip</strong> Information
                                <small>Full operational record for Reference: {{ $type == 'vehicle' ? 'VREQ' : 'EREQ' }}-{{ $trip->id }}</small>
                            </div>
                        </h2>
                    </div>
                    <div class="body">
                        <div class="row">
                            <!-- Requester Info -->
                            <div class="col-md-4">
                                <h5 class="section-title">Requester</h5>
                                <p>
                                    <strong>Name:</strong> {{ $trip->departmentHead->name ?? $trip->employee->name ?? 'N/A' }}<br>
                                    <strong>Department:</strong> {{ $trip->departmentHead->department ?? $trip->employee->department ?? 'N/A' }}<br>
                                    <strong>Purpose:</strong> {{ $trip->purpose }}
                                </p>
                            </div>

                            <!-- Driver Info -->
                            <div class="col-md-4">
                                <h5 class="section-title">Driver</h5>
                                @if($trip->driver)
                                    <p>
                                        <strong>Name:</strong> {{ $trip->driver->name }}<br>
                                        <strong>Phone:</strong> {{ $trip->driver->phone ?? 'N/A' }}
                                    </p>
                                @else
                                    <p class="text-warning">Unassigned</p>
                                @endif
                            </div>

                            <!-- Vehicle Info -->
                            <div class="col-md-4">
                                <h5 class="section-title">Vehicle</h5>
                                @if($trip->vehicle)
                                    <p>
                                        <strong>Plate:</strong> {{ $trip->vehicle->plate_number ?? $trip->vehicle->plate ?? 'N/A' }}<br>
                                        <strong>Model:</strong> {{ $trip->vehicle->name ?? $trip->vehicle->type ?? $trip->vehicle->make ?? 'N/A' }}
                                    </p>
                                @else
                                    <p class="text-warning">Unassigned</p>
                                @endif
                            </div>
                        </div>

                        <!-- Passenger Details -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h5 class="section-title">Passengers</h5>
                                @if(!empty($trip->passenger_name))
                                    <div class="d-flex flex-wrap" style="gap: 15px;">
                                        @foreach(explode(',', $trip->passenger_name) as $passenger)
                                            @php
                                                $passenger = trim($passenger);
                                                $dept = 'N/A';
                                                $headName = 'N/A';
                                                $displayName = $passenger;

                                                // Check if format is "Department - Name"
                                                if(strpos($passenger, '-') !== false) {
                                                    $parts = explode('-', $passenger, 2);
                                                    $dept = trim($parts[0]);
                                                    $displayName = trim($parts[1]);
                                                } 
                                                // Check for "Name (Email)" format to look up details
                                                elseif (preg_match('/\((.*?)\)/', $passenger, $match)) {
                                                    $email = $match[1];
                                                    $emp = \App\Models\Employee::where('email', $email)->first();
                                                    if($emp) {
                                                        $dept = $emp->department; 
                                                    }
                                                }

                                                // Lookup Department Head if Dept is found
                                                if($dept !== 'N/A') {
                                                    $head = \App\Models\DepartmentHead::where('department', $dept)
                                                        ->where('company_name', $trip->departmentHead->company_name ?? $trip->employee->company_name ?? Auth::guard('admin')->user()->company_name)
                                                        ->first();
                                                    if($head) $headName = $head->name;
                                                }
                                            @endphp

                                            <div class="passenger-card" style="border: 1px solid #e1e8ed; border-radius: 8px; padding: 10px 15px; background: #fff; min-width: 200px;">
                                                <div style="font-weight: 600; color: #333; font-size: 14px;">
                                                    <i class="zmdi zmdi-account mr-1 text-primary"></i> {{ $displayName }}
                                                </div>
                                                <div style="font-size: 12px; color: #666; margin-top: 4px;">
                                                    <strong>Dept:</strong> <span class="text-info">{{ $dept }}</span>
                                                </div>
                                                <div style="font-size: 12px; color: #666;">
                                                    <strong>Head:</strong> {{ $headName }}
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-muted">No additional passengers listed.</p>
                                @endif
                            </div>
                        </div>

                        <hr>

                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h5 class="section-title">Journey Details</h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Checkpoints</th>
                                                <th>Location</th>
                                                <th>Time (Date & Time)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><span class="badge badge-info">Start</span></td>
                                                <td>{{ $trip->start_location }}</td>
                                                <td>
                                                    @if($trip->trip_start_time)
                                                        {{ \Carbon\Carbon::parse($trip->trip_start_time)->format('d M Y, h:i A') }}
                                                    @else
                                                        <span class="text-muted">Not Started</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><span class="badge badge-success">End</span></td>
                                                <td>{{ $trip->end_location }}</td>
                                                <td>
                                                    @if($trip->trip_end_time)
                                                        {{ \Carbon\Carbon::parse($trip->trip_end_time)->format('d M Y, h:i A') }}
                                                    @else
                                                        <span class="text-muted">In Progress</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th colspan="2" class="text-right">Duration:</th>
                                                <th>
                                                    @if($trip->trip_start_time && $trip->trip_end_time)
                                                        {{ \Carbon\Carbon::parse($trip->trip_end_time)->diff(\Carbon\Carbon::parse($trip->trip_start_time))->format('%H hours, %I minutes') }}
                                                    @else
                                                        -
                                                    @endif
                                                </th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h5 class="section-title">Fuel & Costs</h5>
                                <div class="row clearfix">
                                    <div class="col-md-6">
                                        <div class="card bg-light">
                                            <div class="body">
                                                <strong>Initial Fuel:</strong> {{ $trip->initial_fuel ?? '0' }} Liters<br>
                                                <strong>Fuel Consumed:</strong> {{ $trip->fuel_waste ?? '0' }} Liters<br>
                                                <strong>Notes:</strong> {{ $trip->notes ?? 'None' }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="footer text-right p-3">
                         <small class="text-muted">System Generated Report</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
