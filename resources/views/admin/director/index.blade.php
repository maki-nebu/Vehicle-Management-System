@extends('layouts.admin')

@section('title', 'Directors')

@section('content')
    <div class="container-fluid" style="padding-top: 10px;">
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card">
                    <div class="header">
                        <h2>
                            <div class="header-icon"><i class="zmdi zmdi-account-box"></i></div>
                            <div>
                                <strong>Director</strong> List
                                <small>Manage official personnel records and assignments</small>
                            </div>
                        </h2>
                    </div>
                    <!-- Column-Specific Filters -->
                    <div class="body pb-2">
                        <form method="GET" action="{{ route('admin.director.index') }}" id="filterForm">
                            <div class="row">
                                <div class="col-md-3 mb-2">
                                    <label class="font-weight-bold small text-muted">NAME</label>
                                    <input type="text" name="name" class="form-control form-control-sm" placeholder="Filter by name..." value="{{ request('name') }}">
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label class="font-weight-bold small text-muted">POSITION</label>
                                    <input type="text" name="position" class="form-control form-control-sm" placeholder="Filter by position..." value="{{ request('position') }}">
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label class="font-weight-bold small text-muted">EMAIL</label>
                                    <input type="text" name="email" class="form-control form-control-sm" placeholder="Filter by email..." value="{{ request('email') }}">
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label class="font-weight-bold small text-muted">PHONE</label>
                                    <input type="text" name="phone" class="form-control form-control-sm" placeholder="Filter by phone..." value="{{ request('phone') }}">
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label class="font-weight-bold small text-muted">CAR STATUS</label>
                                    <select name="status" class="form-control form-control-sm">
                                        <option value="">All</option>
                                        <option value="assigned" {{ request('status') == 'assigned' ? 'selected' : '' }}>Assigned</option>
                                        <option value="not_assigned" {{ request('status') == 'not_assigned' ? 'selected' : '' }}>Not Assigned</option>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label class="font-weight-bold small text-muted">START DATE</label>
                                    <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date') }}">
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label class="font-weight-bold small text-muted">END DATE</label>
                                    <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date') }}">
                                </div>
                                <div class="col-md-3 mb-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary btn-sm btn-block" style="border-radius: 6px;"><i class="fas fa-search"></i> FILTER</button>
                                    @if(request()->hasAny(['name', 'position', 'email', 'phone', 'status', 'start_date', 'end_date']))
                                        <a href="{{ route('admin.director.index') }}" class="btn btn-secondary btn-sm ml-1" style="border-radius: 6px;" title="Clear Filters"><i class="fas fa-redo"></i></a>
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
                                        <th style="width: 10%;">Photo</th>
                                        <th style="width: 15%;">Name</th>
                                        <th style="width: 15%;">Position</th>
                                        <th style="width: 15%;">Email</th>
                                        <th style="width: 10%;">Phone</th>
                                        <th style="width: 15%;">Car / Driver</th>
                                        <th style="width: 15%;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($directors as $index => $director)
                                    <tr>
                                        <td>{{ $loop->iteration + ($directors->currentPage() - 1) * $directors->perPage() }}</td>
                                        <td>
                                            <div style="width: 40px; height: 40px; border-radius: 50%; overflow: hidden; background: #e9ecef; display: flex; align-items: center; justify-content: center;">
                                                @if($director->profile_photo)
                                                    <img src="{{ asset('storage/' . $director->profile_photo) }}" alt="{{ $director->director_name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                                @else
                                                    <span style="font-weight: bold; color: #6c757d; font-size: 18px;">{{ strtoupper(substr($director->director_name, 0, 1)) }}</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>{{ $director->director_name }}</td>
                                        <td>{{ $director->director_work }}</td>
                                        <td>{{ $director->email }}</td>
                                        <td>
                                            @if($director->phone_numbers && count($director->phone_numbers) > 0)
                                                {{ $director->phone_numbers[0] }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            @if($director->car_name)
                                                <div class="mb-1">
                                                    <span class="status-pill-admin spa-approved">
                                                        <i class="fas fa-car mr-1"></i> {{ $director->car_name }} ({{ $director->plate_number }})
                                                    </span>
                                                </div>
                                            @else
                                                <span class="status-pill-admin spa-rejected">
                                                    <i class="fas fa-times-circle mr-1"></i> No Car
                                                </span>
                                            @endif
                                            
                                            @if($director->driver_name)
                                                <div class="mt-1">
                                                    <span class="status-pill-admin spa-info">
                                                        <i class="fas fa-user mr-1"></i> {{ $director->driver_name }}
                                                    </span>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center align-items-center" style="gap: 5px;">
                                                <!-- View Button -->
                                                <button type="button" class="btn-action-admin btn-admin-view view-director-btn" 
                                                    data-toggle="modal" data-target="#viewModal"
                                                    data-name="{{ $director->director_name }}"
                                                    data-work="{{ $director->director_work }}"
                                                    data-email="{{ $director->email }}"
                                                    data-gender="{{ $director->gender }}"
                                                    data-phones='@json($director->phone_numbers)'
                                                    data-joined="{{ $director->created_at->format('d M Y') }}"
                                                    data-photo="{{ $director->profile_photo ? asset('storage/' . $director->profile_photo) : '' }}"
                                                    data-car-name="{{ $director->car_name }}"
                                                    data-plate-number="{{ $director->plate_number }}"
                                                    data-car-type="{{ $director->car_type }}"
                                                    data-driver-name="{{ $director->driver_name }}"
                                                    title="View">
                                                    <i class="fas fa-eye"></i>
                                                </button>

                                                <!-- Assign Car Button -->
                                                <button type="button" class="btn-action-admin btn-admin-success assign-car-btn" 
                                                    data-toggle="modal" data-target="#assignCarModal"
                                                    data-id="{{ $director->id }}"
                                                    data-name="{{ $director->director_name }}"
                                                    title="Assign Car">
                                                    <i class="fas fa-car"></i>
                                                </button>

                                                <!-- Edit Button -->
                                                <a href="{{ route('admin.director.edit', $director->id) }}" class="btn-action-admin btn-admin-edit" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>

                                                <!-- Delete Button -->
                                                <button type="button" class="btn-action-admin btn-admin-danger" title="Delete" onclick="if(confirm('Are you sure you want to delete this director?')) { document.getElementById('delete-form-{{ $director->id }}').submit(); }">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                                <form id="delete-form-{{ $director->id }}" action="{{ route('admin.director.destroy', $director->id) }}" method="POST" style="display: none;">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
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

    <!-- Assign Car Modal -->
    <div class="modal fade" id="assignCarModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="assignModalLabel">Assign Car to Director</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form id="assignCarForm" method="POST" action="">
                    @csrf
                    <div class="modal-body">
                        <p>Assigning car for: <strong id="assignDirectorName"></strong></p>
                        
                        <div class="form-group">
                            <label for="car_id">Select Car <span class="text-danger">*</span></label>
                            <select class="form-control show-tick" name="car_id" required>
                                <option value="">-- Select Available Car --</option>
                                @foreach($availableCars as $car)
                                    <option value="{{ $car->id }}">
                                        {{ $car->name }} ({{ $car->plate_number }}) - {{ $car->type }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="driver_id">Select Driver (Optional)</label>
                            <select class="form-control show-tick" name="driver_id">
                                <option value="">-- No Driver (Self Driven) --</option>
                                @foreach($drivers as $driver)
                                    <option value="{{ $driver->id }}">
                                        {{ $driver->driver_name }} ({{ $driver->phone_number }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button onclick="this.form.submit()" type="submit" class="btn btn-primary">Assign Car</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Modal - Paper Format -->
    <div class="modal fade" id="viewModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document" style="max-width: 900px;">
            <div class="modal-content" style="border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.3);">
                <!-- Paper Document Style -->
                <div style="background: white; padding: 0;">
                    <!-- Header Section with Golden Band -->
                    <div style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); padding: 30px; border-bottom: 5px solid #f1c40f;">
                         <button type="button" class="btn btn-secondary" data-dismiss="modal" style="background-color: #95a5a6; border: none; padding: 8px 25px; font-weight: 600;">
                            <i class="zmdi zmdi-close mr-1"></i>
                        </button>
                        <div class="text-center">
                            <h2 style="color: #f1c40f; margin: 0; font-weight: bold; text-transform: uppercase; letter-spacing: 2px;">
                                <i class="zmdi zmdi-account-box mr-2"></i>Director Information
                            </h2>
                            <p style="color: #ecf0f1; margin-top: 5px; font-size: 14px;">Official Personnel Record</p>
                        </div>
                    </div>

                    <!-- Document Body -->
                    <div style="padding: 40px; background: #ffffff;">
                        <!-- Profile Section -->
                        <div class="row mb-4">
                            <div class="col-md-3 text-center">
                                <div style="border: 3px solid #f1c40f; padding: 5px; background: white; display: inline-block; width: 160px; height: 160px; overflow: hidden;">
                                    <img id="modal-photo" src="" alt="Profile" style="width: 100%; height: 100%; object-fit: cover; display: none;">
                                    <div id="modal-photo-placeholder" class="d-flex align-items-center justify-content-center" style="width: 100%; height: 100%; background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); color: #f1c40f; font-size: 4rem; display: none; font-weight: bold;">
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <small style="color: #7f8c8d; font-style: italic;">Official Photo</small>
                                </div>
                            </div>
                            <div class="col-md-9">
                                <!-- Name and Position -->
                                <div style="border-left: 4px solid #f1c40f; padding-left: 20px; margin-bottom: 25px;">
                                    <h3 id="modal-name-header" style="color: #1a1a2e; margin: 0; font-weight: bold; font-size: 28px;"></h3>
                                    <p style="margin: 5px 0 0 0;">
                                        <span style="background: #f1c40f; color: #1a1a2e; padding: 5px 15px; font-weight: bold; border-radius: 3px; font-size: 14px;" id="modal-work-header"></span>
                                    </p>
                                </div>

                                <!-- Quick Info Table -->
                                <table style="width: 100%; border-collapse: collapse; font-size: 15px;">
                                    <tr style="border-bottom: 1px solid #ecf0f1;">
                                        <td style="padding: 12px 0; width: 35%; color: #7f8c8d; font-weight: 600;">
                                            <i class="zmdi zmdi-male-female" style="color: #f1c40f; margin-right: 8px;"></i>Gender
                                        </td>
                                        <td id="modal-gender" style="padding: 12px 0; color: #2c3e50; font-weight: 500;"></td>
                                    </tr>
                                    <tr style="border-bottom: 1px solid #ecf0f1;">
                                        <td style="padding: 12px 0; color: #7f8c8d; font-weight: 600;">
                                            <i class="zmdi zmdi-email" style="color: #f1c40f; margin-right: 8px;"></i>Email Address
                                        </td>
                                        <td id="modal-email" style="padding: 12px 0; color: #2c3e50; font-weight: 500;"></td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 12px 0; color: #7f8c8d; font-weight: 600; vertical-align: top;">
                                            <i class="zmdi zmdi-calendar" style="color: #f1c40f; margin-right: 8px;"></i>Date Joined
                                        </td>
                                        <td id="modal-joined" style="padding: 12px 0; color: #2c3e50; font-weight: 500;"></td>
                                    </tr>
                                </table>
                            </div>
                            </div>
                        </div>

                        <!-- Vehicle & Assignment Section -->
                        <div style="border-top: 2px solid #f1c40f; padding-top: 25px; margin-top: 25px;">
                            <h5 style="color: #1a1a2e; font-weight: bold; margin-bottom: 20px; font-size: 18px;">
                                <i class="zmdi zmdi-car" style="color: #f1c40f; margin-right: 10px;"></i>Vehicle & Assignment
                            </h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div style="background: #f8f9fa; padding: 15px; border-left: 4px solid #2ecc71;">
                                        <p style="margin: 0 0 5px 0; color: #7f8c8d; font-weight: 600; font-size: 13px;">ASSIGNED VEHICLE</p>
                                        <h4 id="modal-car-name" style="color: #2c3e50; margin: 0; font-weight: bold;"></h4>
                                        <p style="margin: 5px 0 0 0; color: #34495e;">
                                            <span id="modal-plate-number" style="background: #e1e8ed; padding: 2px 8px; border-radius: 4px; font-weight: 600;"></span>
                                            <span id="modal-car-type" style="margin-left: 8px; font-style: italic;"></span>
                                        </p>
                                        <p id="modal-no-car" style="display: none; color: #e74c3c; font-style: italic; margin: 0;">No vehicle currently assigned.</p>
                                    </div>
                                </div>
                                <div class="col-md-6 mt-3 mt-md-0">
                                    <div style="background: #f8f9fa; padding: 15px; border-left: 4px solid #3498db;">
                                        <p style="margin: 0 0 5px 0; color: #7f8c8d; font-weight: 600; font-size: 13px;">ASSIGNED DRIVER</p>
                                        <h4 id="modal-driver-name" style="color: #2c3e50; margin: 0; font-weight: bold;"></h4>
                                        <p id="modal-no-driver" style="display: none; color: #95a5a6; font-style: italic; margin: 0;">Self-Driven / No Driver</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Information Section -->
                        <div style="border-top: 2px solid #f1c40f; padding-top: 25px; margin-top: 25px;">
                            <h5 style="color: #1a1a2e; font-weight: bold; margin-bottom: 20px; font-size: 18px;">
                                <i class="zmdi zmdi-phone" style="color: #f1c40f; margin-right: 10px;"></i>Contact Information
                            </h5>
                            <div style="background: #f8f9fa; padding: 20px; border-left: 4px solid #f1c40f;">
                                <p style="margin: 0 0 10px 0; color: #7f8c8d; font-weight: 600; font-size: 13px;">
                                    REGISTERED PHONE NUMBERS
                                </p>
                                <ul id="modal-phones" style="list-style: none; padding: 0; margin: 0;">
                                    <!-- Phones will be populated via JS -->
                                </ul>
                            </div>
                        </div>

                        <!-- Footer Note -->
                        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px dashed #bdc3c7; text-align: center;">
                            <p style="color: #95a5a6; font-size: 12px; margin: 0; font-style: italic;">
                                This document contains official information. Generated on <span id="modal-generated-date"></span>
                            </p>
                        </div>
                    </div>

                    <!-- Footer Actions -->
                    <div style="background: #ecf0f1; padding: 15px 40px; border-top: 1px solid #bdc3c7; text-align: right;">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" style="background-color: #95a5a6; border: none; padding: 8px 25px; font-weight: 600;">
                            <i class="zmdi zmdi-close mr-1"></i>Close
                        </button>
                        @include('admin.partials._modal_export', ['title' => 'Director_Information'])
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('javascript')
<script>
    let formTimeout = null;

    document.addEventListener('DOMContentLoaded', function() {
        const filterForm = document.getElementById('filterForm');
        if(filterForm) {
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
    });
</script>
<script>
    $(document).ready(function() {
        // DataTables is handled by the global export partial with paging:false

        // Event Delegation for View Button Click (works even if DataTable redraws rows)
        $(document).on('click', '.view-director-btn', function() {
            var button = $(this);
            var name = button.data('name');
            var work = button.data('work');
            var email = button.data('email');
            var gender = button.data('gender');
            var phones = button.data('phones'); // jQuery parses JSON automatically
            var joined = button.data('joined');
            var photo = button.data('photo');

            // Populate Name and Position
            $('#modal-name-header').text(name);
            $('#modal-work-header').text(work);

            // Populate Info Table
            $('#modal-email').text(email);
            $('#modal-gender').text(gender);
            $('#modal-joined').text(joined);

            // Populate Vehicle Info
            var carName = button.data('car-name');
            var plateNumber = button.data('plate-number');
            var carType = button.data('car-type');
            var driverName = button.data('driver-name');

            if (carName) {
                $('#modal-car-name').text(carName).show();
                $('#modal-plate-number').text(plateNumber).show();
                $('#modal-car-type').text(carType).show();
                $('#modal-no-car').hide();
            } else {
                $('#modal-car-name').hide();
                $('#modal-plate-number').hide();
                $('#modal-car-type').hide();
                $('#modal-no-car').show();
            }

            if (driverName) {
                $('#modal-driver-name').text(driverName).show();
                $('#modal-no-driver').hide();
            } else {
                $('#modal-driver-name').hide();
                $('#modal-no-driver').show();
            }

            // Generate current date for document footer
            var today = new Date();
            var dateStr = today.toLocaleDateString('en-US', { 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
            $('#modal-generated-date').text(dateStr);

            // Handle Phone Numbers
            var phonesList = $('#modal-phones');
            phonesList.empty();
            if (phones && phones.length > 0) {
                // Ensure phones is an array
                if (typeof phones === 'string') {
                     try { phones = JSON.parse(phones); } catch(e) {}
                }
                if (Array.isArray(phones)) {
                    phones.forEach(function(phone, index) {
                        phonesList.append('<li style="padding: 8px 0; border-bottom: 1px solid #e0e0e0; color: #2c3e50; font-weight: 500;"><i class="zmdi zmdi-phone" style="color: #f1c40f; margin-right: 10px;"></i>' + phone + '</li>');
                    });
                } else {
                     phonesList.append('<li style="padding: 8px 0; color: #2c3e50; font-weight: 500;"><i class="zmdi zmdi-phone" style="color: #f1c40f; margin-right: 10px;"></i>' + phones + '</li>');
                }
            } else {
                phonesList.append('<li style="padding: 8px 0; color: #95a5a6; font-style: italic;">No phone numbers registered</li>');
            }

            // Handle Profile Photo
            if (photo) {
                $('#modal-photo').attr('src', photo).show();
                $('#modal-photo-placeholder').hide();
            } else {
                $('#modal-photo').hide();
                $('#modal-photo-placeholder').text(name.charAt(0).toUpperCase()).show();
            }
        });

        // Event Delegation for Assign Car Button Click
        $(document).on('click', '.assign-car-btn', function() {
            var button = $(this);
            var id = button.data('id');
            var name = button.data('name');

            $('#assignDirectorName').text(name);
            
            // Set form action dynamically
            var actionUrl = "{{ route('admin.director.assignCar', ':id') }}";
            actionUrl = actionUrl.replace(':id', id);
            $('#assignCarForm').attr('action', actionUrl);
        });
    });
</script>
@endsection
