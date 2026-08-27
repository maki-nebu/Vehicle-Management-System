@extends('layouts.vehicle_manager')

@section('title', 'Trip Details')

@section('content')

    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Trip Details</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.dashboard') }}"><i class="zmdi zmdi-home"></i> Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.status.index') }}">Status</a></li>
                    <li class="breadcrumb-item active">Details</li>
                </ul>
                <button class="btn btn-primary btn-icon mobile_menu" type="button"><i class="zmdi zmdi-sort-amount-desc"></i></button>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12 text-right">

                <a href="{{ route('vehicle_manager.status.pdf', ['type' => $type, 'id' => $trip->id]) }}" class="btn btn-primary btn-round px-4 mr-1 shadow-sm">
                    <i class="fas fa-file-pdf mr-1"></i> DOWNLOAD PDF
                </a>
                <a href="{{ route('vehicle_manager.status.index') }}" class="btn btn-default btn-round btn-simple">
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
                                @php
                                    $requester = $trip->departmentHead ?? $trip->employee;
                                    $reqName = $requester->name ?? 'N/A';
                                    $reqDept = $requester->department ?? $trip->employee->department ?? 'N/A';
                                    $reqPhoto = $requester->profile_photo ?? null;
                                @endphp
                                @if($requester)
                                    <div class="d-flex align-items-center">
                                        @if($reqPhoto)
                                            @php
                                                $rIsUrl = Str::startsWith($reqPhoto, ['http', 'https', 'data:']);
                                                $rImgSrc = $rIsUrl ? $reqPhoto : asset('storage/' . $reqPhoto);
                                            @endphp
                                            <img src="{{ $rImgSrc }}" class="rounded-circle mr-3" style="width: 50px; height: 50px; object-fit: cover; border: 2px solid #eee;">
                                        @else
                                            <div class="rounded-circle mr-3 bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; border: 2px solid #eee;">
                                                <i class="zmdi zmdi-account text-muted"></i>
                                            </div>
                                        @endif
                                        <p class="mb-0">
                                            <strong>Name:</strong> {{ $reqName }}<br>
                                            <strong>Dept:</strong> {{ $reqDept }}<br>
                                            <strong>Purpose:</strong> {{ $trip->purpose }}
                                        </p>
                                    </div>
                                @else
                                    <p>N/A</p>
                                @endif
                            </div>

                            <!-- Driver Info -->
                            <div class="col-md-4">
                                <h5 class="section-title">Driver</h5>
                                @if($trip->driver)
                                    <div class="d-flex align-items-center">
                                        @if($trip->driver->profile_photo)
                                            @php
                                                $dPhoto = $trip->driver->profile_photo;
                                                $isUrl = Str::startsWith($dPhoto, ['http', 'https', 'data:']);
                                                $imgSrc = $isUrl ? $dPhoto : asset('storage/' . $dPhoto);
                                            @endphp
                                            <img src="{{ $imgSrc }}" class="rounded-circle mr-3" style="width: 50px; height: 50px; object-fit: cover; border: 2px solid #eee;">
                                        @else
                                            <div class="rounded-circle mr-3 bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; border: 2px solid #eee;">
                                                <i class="zmdi zmdi-account text-muted"></i>
                                            </div>
                                        @endif
                                        <p class="mb-0">
                                            <strong>Name:</strong> {{ $trip->driver->name }}<br>
                                            <strong>Phone:</strong> {{ $trip->driver->phone ?? ($trip->driver->phone_numbers[0] ?? 'N/A') }}
                                        </p>
                                    </div>
                                @else
                                    <p class="text-warning">Unassigned</p>
                                @endif
                            </div>

                            <!-- Vehicle Info -->
                            <div class="col-md-4">
                                <h5 class="section-title">Vehicle</h5>
                                @if($trip->vehicle)
                                    <div class="d-flex align-items-center">
                                        @if($trip->vehicle->image)
                                            <img src="{{ asset('uploads/Car/' . $trip->vehicle->image) }}" class="rounded-circle mr-3" style="width: 50px; height: 50px; object-fit: cover; border: 2px solid #eee;">
                                        @else
                                            <div class="rounded-circle mr-3 bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; border: 2px solid #eee;">
                                                <i class="zmdi zmdi-car text-muted"></i>
                                            </div>
                                        @endif
                                        <p class="mb-0">
                                            <strong>Plate:</strong> {{ $trip->vehicle->plate_number ?? 'N/A' }} 
                                            @if($trip->vehicle->plate_code) 
                                                <span class="badge badge-secondary ml-1">Code: {{ $trip->vehicle->plate_code }}</span>
                                            @endif
                                            <br>
                                            <strong>Model:</strong> {{ $trip->vehicle->name ?? 'N/A' }}
                                        </p>
                                    </div>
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


                    </div>
                    <div class="footer text-right p-3">
                         <small class="text-muted">System Generated Report</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <style>
        .card {
            border: none;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08); /* Deeper shadow */
            border-radius: 16px; /* More rounded */
            overflow: hidden;
            background: #fff;
        }
        .card .header {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%) !important; /* Slate Dark */
            color: #fff !important;
            padding: 25px 30px !important;
            border-bottom: 4px solid #d97706; /* Gold/Amber accent */
        }
        .card .header h2 {
            color: #fff !important;
            display: flex;
            align-items: center;
            margin: 0;
            font-size: 22px;
            font-weight: 700;
        }
        .header-icon {
            background: rgba(255,255,255,0.15);
            color: #fbbf24; /* Gold text */
            border-radius: 12px; /* Soft square */
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            font-size: 24px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .card .header small {
            color: #cbd5e1 !important; /* Lighter text for secondary info */
            font-weight: 400;
            margin-top: 5px;
            display: block;
            font-size: 13px;
        }
        .card .body {
            padding: 30px !important;
        }
        
        /* Section Titles */
        .section-title {
            color: #1e293b;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        .section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e2e8f0;
            margin-left: 15px;
        }
        .section-title::before {
            content: '';
            display: inline-block;
            width: 6px;
            height: 6px;
            background: #d97706;
            border-radius: 50%;
            margin-right: 10px;
        }

        /* Info Text */
        .card .body p strong {
            color: #475569;
            min-width: 100px;
            display: inline-block;
        }
        .card .body p {
            color: #64748b;
            line-height: 1.8;
            font-size: 15px;
        }

        /* Passenger Cards */
        .passenger-card {
            background: #ffffff !important;
            border: 1px solid #f1f5f9 !important;
            border-left: 4px solid #3b82f6 !important; /* Blue accent */
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            padding: 15px 20px !important;
            border-radius: 8px !important;
        }
        .passenger-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            border-color: #3b82f6 !important;
        }
        
        /* Table Styling */
        .table-custom {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 0 0 1px #e2e8f0;
        }
        .table thead th {
            background-color: #f8fafc;
            color: #334155;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e2e8f0;
            padding: 15px;
        }
        .table tbody td {
            vertical-align: middle;
            color: #475569;
            padding: 15px;
            border-bottom: 1px solid #f1f5f9;
        }
        .table-responsive {
            border-radius: 12px;
        }

        /* Badges */
        .badge {
            padding: 6px 12px;
            font-weight: 600;
            border-radius: 6px;
            font-size: 80%;
        }
        .badge-info { background: #e0f2fe; color: #0284c7; }
        .badge-success { background: #dcfce7; color: #16a34a; }
    </style>
</section>
@endsection
