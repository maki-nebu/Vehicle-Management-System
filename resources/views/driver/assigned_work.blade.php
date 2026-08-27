@extends('layouts.driver')

@section('title', __('message.assigned_work') ?? 'Assigned Work')

@section('content')
<div class="container-fluid" style="padding-top: 10px;">
    @include('layouts.msg')

    <div class="row clearfix">
        <div class="col-lg-12">
            <div class="card">
                <div class="header" style="display: flex; justify-content: space-between; align-items: center;">
                    <h2>
                        <div class="header-icon"><i class="zmdi zmdi-assignment-check"></i></div>
                        <div>
                            <strong>{{ __('message.assigned_trips') }}</strong>
                            <small>Manage your active missions and pending trip assignments</small>
                        </div>
                    </h2>
                    
                    <div class="header-dropdown">
                        <div class="btn-group">
                            <button type="button" class="btn btn-outline-warning btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="border-radius: 6px;">
                                <i class="zmdi zmdi-download mr-1"></i> {{ __('message.export_data') }}
                            </button>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item" href="{{ route('driver.assigned_work.export', ['type' => 'excel'] + request()->all()) }}">
                                    <i class="fas fa-file-excel mr-2 text-success"></i> {{ __('message.excel') ?? 'Excel Spreadsheet' }}
                                </a>
                                <a class="dropdown-item" href="{{ route('driver.assigned_work.export', ['type' => 'csv'] + request()->all()) }}">
                                    <i class="fas fa-file-csv mr-2 text-info"></i> {{ __('message.csv') ?? 'CSV Format' }}
                                </a>
                                <a class="dropdown-item" href="{{ route('driver.assigned_work.export', ['type' => 'pdf'] + request()->all()) }}">
                                    <i class="fas fa-file-pdf mr-2 text-danger"></i> {{ __('message.pdf') ?? 'PDF Document' }}
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{ route('driver.assigned_work.export', ['type' => 'print'] + request()->all()) }}" target="_blank">
                                    <i class="fas fa-print mr-2 text-dark"></i> Print Now
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="body p-4">
                    @if($requests->count() > 0)
                        <div class="row">
                            @foreach($requests as $req)
                            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                                <div class="card h-100" style="border: 1px solid #f1f5f9; box-shadow: 0 5px 20px rgba(0,0,0,0.03); border-radius: 12px; position:relative; overflow:hidden;">
                                    <div style="position: absolute; top: 0; left: 0; width: 4px; height: 100%; background: #facc15;"></div>
                                    <div class="body">
                                        
                                        <!-- Requester Info -->
                                        <div class="d-flex align-items-center pb-3 mb-3 border-bottom">
                                            <div style="width: 50px; height: 50px; border-radius: 50%; overflow: hidden; border: 2px solid #f1f5f9; flex-shrink: 0; margin-right: 15px;">
                                                @if($req->departmentHead && $req->departmentHead->profile_photo)
                                                    <img src="{{ asset('storage/' . $req->departmentHead->profile_photo) }}" alt="Profile" style="width:100%; height:100%; object-fit:cover;">
                                                @elseif($req->employee && $req->employee->profile_photo)
                                                    <img src="{{ asset('storage/' . $req->employee->profile_photo) }}" alt="Profile" style="width:100%; height:100%; object-fit:cover;">
                                                @else
                                                    <img src="{{ asset('images/default-user.png') }}" alt="User" style="width:100%; height:100%; object-fit:cover;">
                                                @endif
                                            </div>
                                            <div>
                                                <h6 class="mb-1 font-weight-bold">{{ $req->departmentHead->name ?? ($req->employee->name ?? 'N/A') }}</h6>
                                                <span class="status-pill-admin spa-info" style="font-size: 9px;">
                                                    {{ $req->departmentHead ? __('message.dept_head') : __('message.employee') }}
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Trip Details -->
                                        <div class="mb-3">
                                            <div class="d-flex mb-2">
                                                <div style="width: 20px;" class="text-danger"><i class="zmdi zmdi-pin"></i></div>
                                                <div class="small"><strong>{{ __('message.from') }}:</strong> {{ $req->start_location }}</div>
                                            </div>
                                            <div class="d-flex mb-2">
                                                <div style="width: 20px;" class="text-info"><i class="zmdi zmdi-navigation"></i></div>
                                                <div class="small"><strong>{{ __('message.to') }}:</strong> {{ $req->end_location }}</div>
                                            </div>
                                            <div class="d-flex mb-2">
                                                <div style="width: 20px;" class="text-warning"><i class="zmdi zmdi-calendar"></i></div>
                                                <div class="small"><strong>{{ __('message.date') }}:</strong> {{ $req->start_at ? \Carbon\Carbon::parse($req->start_at)->format('M d, Y') : 'N/A' }}</div>
                                            </div>
                                            <div class="d-flex">
                                                <div style="width: 20px;" class="text-success"><i class="zmdi zmdi-info-outline"></i></div>
                                                <div class="small"><strong>{{ __('message.purpose') }}:</strong> {{ Str::limit($req->purpose, 50) }}</div>
                                            </div>
                                        </div>

                                        <!-- Vehicle Info -->
                                        @if($req->vehicle)
                                        <div class="p-2 mb-3 bg-light rounded d-flex align-items-center">
                                            <i class="zmdi zmdi-car-taxi text-primary mr-2" style="font-size: 20px;"></i> 
                                            <div>
                                                <div class="font-weight-bold small">{{ $req->vehicle->name ?? 'N/A' }}</div>
                                                <div class="text-muted" style="font-size: 10px; font-weight: bold;">{{ $req->vehicle->plate_number ?? 'N/A' }}</div>
                                            </div>
                                        </div>
                                        @endif

                                        <!-- Actions -->
                                        <div class="mt-auto">
                                            @if($req->trip_status == 'started')
                                                <div class="mb-3">
                                                    <div class="timer-display p-2 text-center text-white" style="background:#0f172a; border-radius: 8px; font-family: monospace; font-size: 16px; font-weight: bold;" data-start-time="{{ \Carbon\Carbon::parse($req->trip_start_time)->toIso8601String() }}">
                                                        <i class="zmdi zmdi-time-restore mr-2 text-warning"></i> <span class="time-text">00:00:00</span>
                                                    </div>
                                                </div>
                                                <button onclick="handleTripAction('{{ route('driver.trip.end', ['id' => $req->id, 'type' => $req->request_type]) }}', 'end')" class="btn btn-danger btn-block font-weight-bold" style="border-radius: 8px;">
                                                    <i class="zmdi zmdi-stop mr-1"></i> {{ __('message.end_trip') }}
                                                </button>
                                            @else
                                                <div class="row">
                                                    <div class="col-6 pr-1">
                                                        <button onclick="handleTripAction('{{ route('driver.trip.start', ['id' => $req->id, 'type' => $req->request_type]) }}', 'start')" class="btn btn-success btn-block font-weight-bold" style="border-radius: 8px;">
                                                            <i class="zmdi zmdi-play mr-1"></i> START
                                                        </button>
                                                    </div>
                                                    <div class="col-6 pl-1">
                                                        @if(isset($req->connection))
                                                            <button type="button" class="btn btn-outline-dark btn-block font-weight-bold" style="border-radius: 8px;" data-toggle="modal" data-target="#employeeCard{{ $req->id }}">
                                                                <i class="zmdi zmdi-account-box"></i> CARD
                                                            </button>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                        
                                        @if(isset($req->connection))
                                            <!-- Employee Info Modal -->
                                            <div class="modal fade" id="employeeCard{{ $req->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered" role="document" style="z-index: 1055;">
                                                    <div class="modal-content" style="border-radius: 15px; border: none; overflow:hidden;">
                                                        <div class="modal-header bg-dark text-white p-4 text-center d-block position-relative">
                                                            <button type="button" class="close text-white position-absolute" style="top: 15px; right: 15px;" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                            <div class="mx-auto mb-3" style="width: 100px; height: 100px; border-radius: 50%; border: 4px solid #facc15; overflow: hidden; background: #fff;">
                                                                @if($req->connection->employee_photo)
                                                                    <img src="{{ asset('storage/'.$req->connection->employee_photo) }}" style="width: 100%; height: 100%; object-fit: cover;">
                                                                @else
                                                                    <i class="zmdi zmdi-account text-muted" style="font-size: 60px; margin-top: 15px;"></i>
                                                                @endif
                                                            </div>
                                                            <h4 class="text-white font-weight-bold mb-1">{{ $req->connection->employee_name }}</h4>
                                                            <span class="badge badge-warning px-3 py-1 font-weight-bold" style="border-radius: 20px;">
                                                                {{ strtoupper($req->connection->department) }}
                                                            </span>
                                                        </div>
                                                        <div class="modal-body p-4 bg-light">
                                                            <div class="row text-center mb-0">
                                                                <div class="col-6 border-right">
                                                                    <label class="small text-muted text-uppercase d-block font-weight-bold mb-1">Phone Number</label>
                                                                    <a href="tel:{{ $req->connection->employee_phone }}" class="font-weight-bold text-primary" style="font-size: 16px;">
                                                                        <i class="zmdi zmdi-phone"></i> {{ $req->connection->employee_phone }}
                                                                    </a>
                                                                </div>
                                                                <div class="col-6">
                                                                    <label class="small text-muted text-uppercase d-block font-weight-bold mb-1">Car Info</label>
                                                                    <div class="font-weight-bold text-dark" style="font-size: 16px;">
                                                                        <i class="zmdi zmdi-car"></i> {{ $req->connection->car_name }}
                                                                    </div>
                                                                    <small class="text-muted">{{ $req->connection->car_code }}</small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="zmdi zmdi-assignment-o text-muted" style="font-size: 80px; opacity: 0.2;"></i>
                            </div>
                            <h4 class="text-muted">{{ __('message.no_records') }}</h4>
                            <p class="text-muted">You don't have any assigned trips at the moment.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts Section -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function handleTripAction(url, type) {
        if (type === 'start') {
            Swal.fire({
                title: "{{ __('message.before_starting') }}",
                text: "{{ __('message.enter_fuel_liters') }}",
                icon: 'info',
                input: 'number',
                inputAttributes: { min: 0, step: 0.1, placeholder: "{{ __('message.liters') }}" },
                showCancelButton: true,
                confirmButtonText: "{{ __('message.start_trip') }}",
                confirmButtonColor: '#10b981',
                inputValidator: (value) => {
                    if (!value || value < 0) return "{{ __('message.valid_fuel_msg') }}";
                }
            }).then((result) => {
                if (result.isConfirmed) processTripAction(url, { initial_fuel: result.value });
            });
        } else {
            Swal.fire({
                title: "{{ __('message.end_trip_confirm') }}",
                text: "{{ __('message.end_trip_ask') }}",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6c757d',
                confirmButtonText: "{{ __('message.yes_end_it') }}"
            }).then((result) => {
                if (result.isConfirmed) processTripAction(url, {});
            });
        }
    }

    function processTripAction(url, bodyData) {
        Swal.fire({ title: "{{ __('message.processing') }}", allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });

        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(bodyData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({ title: "{{ __('message.success') }}", text: data.message, icon: 'success', timer: 1500, showConfirmButton: false })
                .then(() => { location.reload(); });
            } else {
                Swal.fire('Error', data.message || 'Operation failed', 'error');
            }
        })
        .catch(error => { Swal.fire('Error', 'Server error occurred', 'error'); });
    }

    document.addEventListener('DOMContentLoaded', function() {
        function updateTimers() {
            document.querySelectorAll('.timer-display').forEach(timer => {
                const start = new Date(timer.dataset.startTime);
                const diff = Math.floor((new Date() - start) / 1000);
                if (diff > 0) {
                    const h = Math.floor(diff / 3600).toString().padStart(2, '0');
                    const m = Math.floor((diff % 3600) / 60).toString().padStart(2, '0');
                    const s = (diff % 60).toString().padStart(2, '0');
                    timer.querySelector('.time-text').textContent = `${h}:${m}:${s}`;
                }
            });
        }
        setInterval(updateTimers, 1000);
        updateTimers();

        // Ensure X button works for modals
        $('.modal .close').on('click', function() {
            $(this).closest('.modal').modal('hide');
        });
    });
</script>
@endsection
