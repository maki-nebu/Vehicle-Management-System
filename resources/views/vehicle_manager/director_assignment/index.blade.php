@extends('layouts.vehicle_manager')

@section('title', 'Director Car Assignment')

@section('content')

    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Director Car Assignment</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.dashboard') }}</a></li>
                    <li class="breadcrumb-item active">Director Car Assignment</li>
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
                            <div class="header-icon"><i class="fas fa-user-tie"></i></div>
                            <div>
                                <strong>Director</strong> Assignments
                                <small>Manage dedicated vehicles and drivers for company directors</small>
                            </div>
                        </h2>
                    </div>

                    <div class="body pb-2">
                        <form method="GET" action="{{ route('vehicle_manager.director.index') }}" id="filterForm">
                            <div class="row">
                                <div class="col-md-4">
                                    <label class="font-weight-bold small text-muted">DIRECTOR NAME</label>
                                    <input type="text" name="name" class="form-control form-control-sm" placeholder="Search name..." value="{{ request('name') }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="font-weight-bold small text-muted">ASSIGNMENT STATUS</label>
                                    <select name="status" class="form-control form-control-sm">
                                        <option value="">All Directors</option>
                                        <option value="assigned" {{ request('status') == 'assigned' ? 'selected' : '' }}>Assigned</option>
                                        <option value="not_assigned" {{ request('status') == 'not_assigned' ? 'selected' : '' }}>Not Assigned</option>
                                    </select>
                                </div>
                                <div class="col-md-4 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary btn-sm btn-round px-4 mb-0"><i class="fas fa-search mr-1"></i> Filter</button>
                                    @if(request()->hasAny(['name', 'status']))
                                        <a href="{{ route('vehicle_manager.director.index') }}" class="btn btn-secondary btn-sm btn-round px-4 ml-2 mb-0"><i class="fas fa-redo mr-1"></i> Reset</a>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover js-exportable">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">#</th>
                                        <th style="width: 25%;">Director Info</th>
                                        <th style="width: 20%;">Assigned Car</th>
                                        <th style="width: 15%;">Plate Number</th>
                                        <th style="width: 20%;">Assigned Driver</th>
                                        <th style="width: 15%; text-align: center;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($directors as $director)
                                    <tr>
                                        <td>{{ $loop->iteration + ($directors->currentPage() - 1) * $directors->perPage() }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm">
                                                    @if($director->profile_photo)
                                                        <img src="{{ asset('storage/' . $director->profile_photo) }}" alt="Photo" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                                                    @else
                                                        <div class="rounded-circle bg-soft-primary d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; font-weight: 700; color: #3b82f6;">
                                                            {{ strtoupper(substr($director->director_name, 0, 1)) }}
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="ml-3">
                                                    <p class="mb-0 font-weight-bold text-dark">{{ $director->director_name }}</p>
                                                    <small class="text-muted">{{ $director->director_work }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if($director->car_name)
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-car text-primary mr-2"></i>
                                                    <span class="font-weight-bold">{{ $director->car_name }}</span>
                                                </div>
                                            @else
                                                <span class="text-muted small italic">No car assigned</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($director->plate_number)
                                                <div class="plate-mini">
                                                    <span class="plate-text">{{ $director->plate_number }}</span>
                                                </div>
                                            @else
                                                <span class="text-muted">---</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($director->driver_name)
                                                <div class="d-flex align-items-center">
                                                    <div class="driver-init bg-soft-info mr-2">
                                                        <i class="fas fa-user-steering" style="font-size: 10px;"></i>
                                                    </div>
                                                    <span class="font-weight-bold" style="font-size: 13px;">{{ $director->driver_name }}</span>
                                                </div>
                                            @else
                                                <span class="text-muted small">---</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($director->plate_number)
                                                <div class="btn-group">
                                                    <button type="button" class="btn btn-sm btn-info btn-assign" 
                                                        data-toggle="modal" data-target="#assignModal"
                                                        data-id="{{ $director->id }}"
                                                        data-name="{{ $director->director_name }}"
                                                        title="Reassign Car">
                                                        <i class="fas fa-sync-alt"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-danger ml-1" 
                                                        onclick="if(confirm('Are you sure you want to release the car from this director?')) { document.getElementById('release-form-{{ $director->id }}').submit(); }"
                                                        title="Release Car">
                                                        <i class="fas fa-unlink"></i>
                                                    </button>
                                                </div>
                                                <form id="release-form-{{ $director->id }}" action="{{ route('vehicle_manager.director.release', $director->id) }}" method="POST" style="display: none;">
                                                    @csrf
                                                </form>
                                            @else
                                                <button type="button" class="btn btn-warning btn-sm btn-round px-3 btn-assign font-weight-bold" 
                                                    data-toggle="modal" data-target="#assignModal"
                                                    data-id="{{ $director->id }}"
                                                    data-name="{{ $director->director_name }}">
                                                    <i class="fas fa-plus-circle mr-1"></i> ASSIGN
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <img src="https://img.icons8.com/isometric/512/empty-box.png" style="width: 100px; opacity: 0.5;">
                                            <p class="text-muted mt-3">No directors found for your company.</p>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-center mt-3">
                            {{ $directors->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Assignment Modal -->
    <div class="modal fade" id="assignModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius: 15px; border: none; box-shadow: 0 15px 35px rgba(0,0,0,0.2);">
                <div class="modal-header bg-primary text-white" style="border-radius: 15px 15px 0 0;">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-car mr-2"></i> Assign Resources to Director</h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <form id="assignForm" method="POST" action="">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="text-center mb-4">
                            <p class="text-muted mb-1">Assigning resources to:</p>
                            <h4 id="director-name-display" class="font-weight-bold text-dark"></h4>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">SELECT DRIVER *</label>
                            <select name="driver_id" id="driver_select" class="form-control custom-select-premium" required>
                                <option value="">-- Choose Driver --</option>
                                @foreach($allDrivers as $driver)
                                    @php
                                        // Available OR has a car (Team)
                                        $hasCar = !empty($driver->assigned_car_id);
                                        $isSelectable = $driver->available || $hasCar;
                                        $assignedCarId = $driver->assigned_car_id ?? '';
                                    @endphp
                                    <option value="{{ $driver->id }}"
                                            data-car="{{ $assignedCarId }}"
                                            class="driver-option {{ $isSelectable ? 'selectable' : 'hidden-option' }}"
                                            style="{{ $isSelectable ? '' : 'display:none;' }}">
                                        {{ $driver->name }} {{ $hasCar ? '[Has Car]' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mt-3">
                            <label class="font-weight-bold">SELECT CAR *</label>
                            <select name="car_id" id="car_select" class="form-control custom-select-premium" required>
                                <option value="">-- Choose Car --</option>
                                @foreach($allCars as $car)
                                    @php
                                        // Available OR has a driver (Team)
                                        $hasDriver = !empty($car->driver);
                                        $isSelectable = $car->is_available || $hasDriver; 
                                        $assignedDriverId = $car->driver ? $car->driver->id : '';
                                    @endphp
                                    <option value="{{ $car->id }}" 
                                            data-driver="{{ $assignedDriverId }}"
                                            class="car-option {{ $isSelectable ? 'selectable' : 'hidden-option' }}"
                                            style="{{ $isSelectable ? '' : 'display:none;' }}">
                                        {{ $car->name }} ({{ $car->plate_number }}) {{ $hasDriver ? '[Has Driver]' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="alert alert-info mt-3 py-2 px-3 mb-0" style="border-radius: 10px; font-size: 13px;">
                            <i class="fas fa-info-circle mr-1"></i> Selecting a driver will automatically pick their assigned car, and vice versa.
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0">
                        <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4 btn-round">Confirm Assignment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .header-icon {
            width: 45px;
            height: 45px;
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-right: 15px;
        }
        .bg-soft-primary { background-color: #e0f2fe; }
        .bg-soft-info { background-color: #e0f7fa; }
        .plate-mini {
            background: #1e293b;
            color: white;
            padding: 2px 8px;
            border-radius: 4px;
            font-family: 'Oswald', sans-serif;
            font-weight: 700;
            font-size: 12px;
            display: inline-block;
            letter-spacing: 0.5px;
        }
        .driver-init {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #00838f;
        }
        .custom-select-premium {
            height: 45px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            font-weight: 600;
        }
        .btn-round { border-radius: 30px !important; }
        .italic { font-style: italic; }
    </style>

@endsection

@section('javascript')
    <script>
        $(document).ready(function() {
            // --- INSTANT SEARCH LOGIC ---
            const filterForm = document.getElementById('filterForm');
            if(filterForm) {
                let formTimeout = null;
                const inputs = filterForm.querySelectorAll('input, select');
                inputs.forEach(input => {
                    if(input.type === 'text') {
                        input.addEventListener('input', function() {
                             clearTimeout(formTimeout);
                             formTimeout = setTimeout(() => {
                                 filterForm.submit();
                             }, 700);
                        });
                    } else {
                        input.addEventListener('change', function() {
                            filterForm.submit();
                        });
                    }
                });
            }

            // --- LINKED SELECTION LOGIC (Robust) ---
            let isAutoSelecting = false;

            $('.btn-assign').on('click', function() {
                var id = $(this).data('id');
                var name = $(this).data('name');
                var currentPlate = $(this).closest('tr').find('.plate-text').text().trim();
                var currentDriver = $(this).closest('tr').find('.font-weight-bold[style*="font-size: 13px"]').text().trim();

                $('#director-name-display').text(name);
                var url = '{{ route("vehicle_manager.director.assign", ":id") }}';
                url = url.replace(':id', id);
                $('#assignForm').attr('action', url);

                // Reset selects
                $('#car_select').val('');
                $('#driver_select').val('');

                // Hide all options first
                $('.car-option, .driver-option').hide().removeClass('force-show');

                // Show only naturally available ones
                $('.car-option.selectable, .driver-option.selectable').show();

                // If choosing a director who ALREADY has resources, we must show them in the list so they can be re-selected/kept
                if (currentPlate) {
                    $('.car-option').each(function() {
                        if ($(this).text().includes(currentPlate)) {
                            $(this).show().addClass('force-show');
                            $('#car_select').val($(this).val());
                            // Trigger change to auto-select linked driver if any
                            // But we need to handle this carefully to not override if currentDriver differs?
                            // Actually, let's just show it. The auto-select logic below will handle the rest if user changes it.
                        }
                    });
                }

                if (currentDriver) {
                    $('.driver-option').each(function() {
                        if ($(this).text().trim() === currentDriver) {
                            $(this).show().addClass('force-show');
                            $('#driver_select').val($(this).val());
                        }
                    });
                }

                // Initial compatibility check if values set
                checkCompatibility();
            });

            $('#car_select').on('change', function() {
                if (isAutoSelecting) return;
                isAutoSelecting = true;
                
                const carOption = $(this).find('option:selected');
                const linkedDriverId = carOption.data('driver');

                if (linkedDriverId) {
                    const driverOption = $('#driver_select option[value="' + linkedDriverId + '"]');
                    if (driverOption.length > 0) {
                         driverOption.show().addClass('force-show');
                         $('#driver_select').val(linkedDriverId);
                    }
                }
                
                checkCompatibility();
                isAutoSelecting = false;
            });

            $('#driver_select').on('change', function() {
                if (isAutoSelecting) return;
                isAutoSelecting = true;
                
                const driverOption = $(this).find('option:selected');
                const linkedCarId = driverOption.data('car');
                
                if (linkedCarId) {
                    const carOption = $('#car_select option[value="' + linkedCarId + '"]');
                    if (carOption.length > 0) {
                        carOption.show().addClass('force-show');
                        $('#car_select').val(linkedCarId);
                    }
                }

                checkCompatibility();
                isAutoSelecting = false;
            });

            function checkCompatibility() {
                // Placeholder for any future compatibility logic (similar to request assignment)
                // Currently Director assignment doesn't enforce strict Stage/Category rules in UI,
                // but we could add visual feedback here if needed.
                // For now, it just ensures linked options are visible.
                
                // If a car is selected, ensure its driver is visible
                const carVal = $('#car_select').val();
                if(carVal) {
                     const carOpt = $('#car_select option[value="'+carVal+'"]');
                     const dId = carOpt.data('driver');
                     if(dId) $('#driver_select option[value="'+dId+'"]').show().addClass('force-show');
                }

                // If a driver is selected, ensure its car is visible
                const drvVal = $('#driver_select').val();
                if(drvVal) {
                     const drvOpt = $('#driver_select option[value="'+drvVal+'"]');
                     const cId = drvOpt.data('car');
                     if(cId) $('#car_select option[value="'+cId+'"]').show().addClass('force-show');
                }
            }
        });
    </script>
@endsection
