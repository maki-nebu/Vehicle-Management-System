@extends('layouts.vehicle_manager')

@section('title', 'Drivers')

@section('content')

    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Drivers</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.dashboard') }}"><i class="zmdi zmdi-home"></i> Dashboard</a></li>
                    <li class="breadcrumb-item active">Drivers</li>
                </ul>
                <button class="btn btn-primary btn-icon mobile_menu" type="button"><i class="zmdi zmdi-sort-amount-desc"></i></button>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12 text-right">
                <a href="{{ route('vehicle_manager.driver.create') }}" class="btn btn-primary btn-round">
                    <i class="zmdi zmdi-plus"></i> Add New Driver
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
                            <div class="header-icon"><i class="zmdi zmdi-car"></i></div>
                            <div>
                                <strong>Driver</strong> List
                                <small>Manage organizational drivers, licenses, and assignments</small>
                            </div>
                        </h2>
                    </div>

                    <!-- Column-Specific Filters -->
                    <div class="body pb-2">
                        <form method="GET" action="{{ route('vehicle_manager.driver.index') }}" id="filterForm">
                            <div class="row">
                                <div class="col-md-2">
                                    <label class="font-weight-bold small text-muted">NAME</label>
                                    <input type="text" name="name" class="form-control form-control-sm" placeholder="Name..." value="{{ request('name') }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="font-weight-bold small text-muted">START DATE</label>
                                    <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date') }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="font-weight-bold small text-muted">END DATE</label>
                                    <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date') }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="font-weight-bold small text-muted">LICENSE</label>
                                    <input type="text" name="license" class="form-control form-control-sm" placeholder="License..." value="{{ request('license') }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="font-weight-bold small text-muted">STATUS</label>
                                    <select name="status" class="form-control form-control-sm">
                                        <option value="">All</option>
                                        <option value="assigned" {{ request('status') == 'assigned' ? 'selected' : '' }}>Busy</option>
                                        <option value="not_assigned" {{ request('status') == 'not_assigned' ? 'selected' : '' }}>Available</option>
                                    </select>
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary btn-sm btn-block" style="border-radius: 6px;"><i class="fas fa-search"></i> FILTER</button>
                                    @if(request()->hasAny(['name', 'start_date', 'end_date', 'license', 'status']))
                                        <a href="{{ route('vehicle_manager.driver.index') }}" class="btn btn-secondary btn-sm ml-1" style="border-radius: 6px;" title="Clear"><i class="fas fa-redo"></i></a>
                                    @endif
                                </div>

                            </div>
                        </form>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                        </div>
                    @endif

                    <div class="body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover js-exportable">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">#</th>
                                        <th style="width: 10%;">Photo</th>
                                        <th style="width: 15%;">Name</th>
                                        <th style="width: 15%;">Email</th>
                                        <th style="width: 12%;">Phone</th>
                                        <th style="width: 13%;">License</th>
                                        <th style="width: 15%;">Assigned Car</th>
                                        <th style="width: 10%;">Status</th>
                                        <th style="width: 20%; text-align: center;">Actions</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($drivers as $index => $driver)
                                    <tr>
                                        <td>{{ $loop->iteration + ($drivers->currentPage() - 1) * $drivers->perPage() }}</td>
                                        <td>
                                            @php
                                                $driverPhoto = $driver->profile_photo;
                                                $driverPhotoUrl = null;
                                                if ($driverPhoto) {
                                                    if (Str::startsWith($driverPhoto, ['img/', 'assets/', 'uploads/'])) {
                                                        $driverPhotoUrl = asset($driverPhoto);
                                                    } elseif (Str::startsWith($driverPhoto, 'storage/')) {
                                                        $driverPhotoUrl = asset($driverPhoto);
                                                    } else {
                                                        $driverPhotoUrl = asset('storage/' . $driverPhoto);
                                                    }
                                                }
                                            @endphp
                                            <div style="width: 40px; height: 40px; border-radius: 50%; overflow: hidden; background: #e9ecef; display: flex; align-items: center; justify-content: center;">
                                                @if($driverPhotoUrl)
                                                    <img src="{{ $driverPhotoUrl }}" alt="{{ $driver->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                                @else
                                                    <span style="font-weight: bold; color: #6c757d; font-size: 18px;">{{ strtoupper(substr($driver->name, 0, 1)) }}</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>{{ $driver->name }}</td>
                                        <td>{{ $driver->email }}</td>
                                        <td>
                                            @if($driver->phone_numbers && count($driver->phone_numbers) > 0)
                                                {{ $driver->phone_numbers[0] }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $driver->license_number }}</td>
                                        <td>
                                            @if($driver->assignedCar)
                                                <div style="font-size: 13px; font-weight: bold; color: #1e293b;">
                                                    {{ $driver->assignedCar->plate_number }}
                                                </div>
                                                <div style="font-size: 11px; color: #64748b;">
                                                    {{ $driver->assignedCar->name }}
                                                </div>
                                            @else
                                                <span class="text-muted small italic">Not Assigned</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($driver->available)
                                                <span class="status-pill-admin spa-approved"><i class="fas fa-check-circle mr-1"></i> Available</span>
                                            @else
                                                <span class="status-pill-admin spa-rejected"><i class="fas fa-road mr-1"></i> Busy</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center align-items-center">

                                                <!-- View Button -->
                                                <button type="button" class="btn-action-admin btn-admin-view view-driver-btn" 
                                                    data-toggle="modal" data-target="#viewModal"
                                                    data-name="{{ $driver->name }}"
                                                    data-email="{{ $driver->email }}"
                                                    data-gender="{{ $driver->gender }}"
                                                    data-license="{{ $driver->license_number }}"
                                                    data-stage="{{ $driver->license_stage }}"
                                                    data-category="{{ $driver->license_category }}"
                                                    data-phones='@json($driver->phone_numbers)'
                                                    data-joined="{{ $driver->created_at->format('d M Y') }}"
                                                    data-photo="{{ $driverPhotoUrl ?? '' }}"
                                                    data-car-plate="{{ $driver->assignedCar ? $driver->assignedCar->plate_number : '' }}"
                                                    data-car-name="{{ $driver->assignedCar ? $driver->assignedCar->name : '' }}"
                                                    data-car-type="{{ $driver->assignedCar ? $driver->assignedCar->type : '' }}"
                                                    title="View">
                                                    <i class="fas fa-eye"></i>
                                                </button>

                                                <!-- Edit Button -->
                                                <a href="{{ route('vehicle_manager.driver.edit', $driver->id) }}" class="btn-action-admin btn-admin-edit" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>

                                                <!-- Delete Button -->
                                                <button type="button" class="btn-action-admin btn-admin-danger" title="Delete" onclick="if(confirm('Are you sure you want to delete this driver?')) { document.getElementById('delete-form-{{ $driver->id }}').submit(); }">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                                <form id="delete-form-{{ $driver->id }}" action="{{ route('vehicle_manager.driver.destroy', $driver->id) }}" method="POST" style="display: none;">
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
                    <div class="modern-pagination-container mt-4">
                        {{ $drivers->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Premium View Modal -->
    <div class="modal fade" id="viewModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content overflow-hidden" style="border-radius: 20px; border: none; box-shadow: 0 25px 50px rgba(0,0,0,0.2);">
                <div class="modal-header-premium">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="modal-header-text">
                            <h2 class="mb-1">Personnel Detail</h2>
                            <p class="mb-0 opacity-75">Verified Organizational Personnel Record</p>
                        </div>
                        <button type="button" class="modal-close-btn" data-dismiss="modal">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                
                <div class="modal-body p-0">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-5 p-5 text-center bg-light-gradient">
                                <div class="modal-profile-img-container">
                                    <img id="modal-photo" src="" alt="Profile" style="display: none;">
                                    <div id="modal-photo-placeholder"></div>
                                </div>
                                <h3 id="modal-name-header" class="mt-3 mb-1 font-weight-bold" style="color: var(--admin-slate-900);"></h3>
                                <div class="badge-pill-modern badge-soft-primary px-4 py-2 mt-2">FLEET DRIVER</div>
                                
                                <div class="mt-5 pt-4 border-top">
                                    <p class="text-muted small mb-2 text-uppercase font-weight-bold">Registered Contacts</p>
                                    <div id="modal-phones-container" class="modern-phone-list"></div>
                                </div>
                            </div>
                            
                            <div class="col-md-7 p-5">
                                <h4 class="section-title-modern">Technical Qualifications</h4>
                                <div class="qualification-row">
                                    <div class="qual-item">
                                        <span class="label">License Number</span>
                                        <p id="modal-license" class="value"></p>
                                    </div>
                                    <div class="qual-item">
                                        <span class="label">License Stage</span>
                                        <p id="modal-stage" class="value"></p>
                                    </div>
                                </div>
                                <div class="qualification-row">
                                    <div class="qual-item">
                                        <span class="label">Core Category</span>
                                        <p id="modal-category" class="value"></p>
                                    </div>
                                    <div class="qual-item">
                                        <span class="label">Personnel Gender</span>
                                        <p id="modal-gender" class="value"></p>
                                    </div>
                                </div>

                                <!-- Vehicle Assignment Section -->
                                <div id="modal-car-section" style="display: none;">
                                    <h4 class="section-title-modern mt-5">Vehicle Assignment</h4>
                                    <div class="qualification-row">
                                        <div class="qual-item">
                                            <span class="label">Plate Number</span>
                                            <p id="modal-car-plate" class="value"></p>
                                        </div>
                                        <div class="qual-item">
                                            <span class="label">Vehicle Model</span>
                                            <p id="modal-car-name" class="value"></p>
                                        </div>
                                    </div>
                                    <div class="qualification-row">
                                        <div class="qual-item">
                                            <span class="label">Type</span>
                                            <p id="modal-car-type" class="value"></p>
                                        </div>
                                    </div>
                                </div>
                                
                                <h4 class="section-title-modern mt-5">System Metadata</h4>
                                <div class="meta-row">
                                    <div class="meta-item">
                                        <i class="far fa-envelope mr-2"></i> <span id="modal-email"></span>
                                    </div>
                                    <div class="meta-item mt-2">
                                        <i class="far fa-calendar-alt mr-2"></i> Joined: <span id="modal-joined"></span>
                                    </div>
                                </div>
                                
                                <div class="modal-footer-actions mt-5 pt-4 border-top d-flex justify-content-end gap-2">
                                    <button type="button" class="btn-modern-secondary px-4 py-2" data-dismiss="modal">Dismiss</button>
                                    <button type="button" class="btn-modern-primary px-4 py-2" onclick="window.print()">
                                        <i class="fas fa-print mr-2"></i> Print Record
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    /* Registry Styling */
    .driver-avatar-modern {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        font-weight: 800;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
    }
    .driver-avatar-modern img { width: 100%; height: 100%; object-fit: cover; }

    .status-indicator {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        padding: 6px 14px;
        border-radius: 50px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .status-indicator.available { background: rgba(16, 185, 129, 0.1); color: #10b981; }
    .status-indicator.busy { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
    
    .pulse {
        width: 8px;
        height: 8px;
        background: currentColor;
        border-radius: 50%;
        animation: pulse-ring 2s infinite;
    }
    @keyframes pulse-ring {
        0% { transform: scale(0.8); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
        100% { transform: scale(0.8); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }

    .modern-filter-select {
        border-radius: 8px;
        border: 1px solid var(--admin-slate-200);
        padding: 5px 12px;
        background-color: var(--admin-slate-50);
        font-weight: 600;
        color: var(--admin-slate-700);
    }

    /* Modal Styling */
    .modal-header-premium {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        padding: 30px 40px;
        color: white;
        border-bottom: 5px solid var(--accent-gold);
    }
    .modal-close-btn {
        background: rgba(255, 255, 255, 0.1);
        border: none;
        color: white;
        width: 36px;
        height: 36px;
        border-radius: 10px;
        transition: all 0.2s;
    }
    .modal-close-btn:hover { background: var(--admin-danger); transform: rotate(90deg); }

    .bg-light-gradient { background: linear-gradient(to bottom, #f8fafc, #f1f5f9); }
    
    .modal-profile-img-container {
        width: 140px;
        height: 140px;
        margin: 0 auto;
        border-radius: 25px;
        border: 4px solid white;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        overflow: hidden;
        background: var(--admin-slate-200);
    }
    .modal-profile-img-container img { width: 100%; height: 100%; object-fit: cover; }
    #modal-photo-placeholder {
        width: 100%; height: 100%;
        display: flex; align-items: center; justify-content: center;
        background: var(--admin-slate-900); color: var(--accent-gold);
        font-size: 60px; font-weight: 800;
    }

    .section-title-modern {
        font-size: 14px;
        font-weight: 800;
        color: var(--admin-slate-400);
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 25px;
        border-bottom: 1px solid var(--admin-slate-100);
        padding-bottom: 10px;
    }

    .qualification-row { display: flex; gap: 30px; margin-bottom: 25px; }
    .qual-item { flex: 1; }
    .qual-item .label { font-size: 11px; font-weight: 700; color: var(--admin-slate-500); text-transform: uppercase; }
    .qual-item .value { font-size: 16px; font-weight: 800; color: var(--admin-primary); margin: 4px 0 0 0; }

    .meta-item { font-size: 14px; color: var(--admin-slate-600); font-weight: 600; }
    
    .modern-phone-list { display: flex; flex-direction: column; gap: 10px; }
    .phone-pill {
        background: white;
        border: 1px solid var(--admin-slate-200);
        padding: 8px 15px;
        border-radius: 10px;
        font-weight: 700;
        color: var(--admin-slate-800);
        display: flex; align-items: center; gap: 10px;
    }

    .btn-modern-primary {
        background: var(--admin-primary); color: white; border: none;
        border-radius: 10px; font-weight: 700; transition: all 0.2s;
    }
    .btn-modern-primary:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(59, 130, 246, 0.3); }
    
    .btn-modern-secondary {
        background: var(--admin-slate-100); color: var(--admin-slate-700); border: none;
        border-radius: 10px; font-weight: 700;
    }

    .gap-2 { gap: 10px; }
</style>
@endsection

@section('javascript')
<script>
    document.addEventListener('DOMContentLoaded', function() {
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
    });

    $(document).ready(function() {

        $(document).on('click', '.view-driver-btn', function() {
            var button = $(this);
            var name = button.data('name');
            var email = button.data('email');
            var gender = button.data('gender');
            var license = button.data('license');
            var phones = button.data('phones');
            var joined = button.data('joined');
            var photo = button.data('photo');
            
            // Car Data
            var carPlate = button.data('car-plate');
            var carName = button.data('car-name');
            var carType = button.data('car-type');

            $('#modal-name-header').text(name);
            $('#modal-email').text(email);
            $('#modal-gender').text(gender || 'Not Specified');
            $('#modal-license').text(license || 'N/A');
            $('#modal-stage').text(button.data('stage') ? 'Stage ' + button.data('stage') : 'N/A');
            $('#modal-category').text(button.data('category') ? button.data('category').toUpperCase() : 'N/A');
            $('#modal-joined').text(joined);

            // Populate Car Details
            if (carPlate && carPlate !== '') {
                $('#modal-car-plate').text(carPlate);
                $('#modal-car-name').text(carName);
                $('#modal-car-type').text(carType);
                $('#modal-car-section').show(); // Show section
            } else {
                $('#modal-car-section').hide(); // Hide section if no car
            }

            var phonesContainer = $('#modal-phones-container');
            phonesContainer.empty();
            if (phones) {
                if (typeof phones === 'string') { try { phones = JSON.parse(phones); } catch(e) {} }
                if (Array.isArray(phones)) {
                    phones.forEach(function(phone) {
                        phonesContainer.append('<div class="phone-pill"><i class="fas fa-phone-alt text-success"></i>' + phone + '</div>');
                    });
                } else {
                    phonesContainer.append('<div class="phone-pill"><i class="fas fa-phone-alt text-success"></i>' + phones + '</div>');
                }
            } else {
                phonesContainer.append('<p class="text-muted small italic">No registered phone numbers</p>');
            }

            if (photo) {
                $('#modal-photo').attr('src', photo).show();
                $('#modal-photo-placeholder').hide();
            } else {
                $('#modal-photo').hide();
                $('#modal-photo-placeholder').text(name.charAt(0).toUpperCase()).show();
            }
        });
    });
</script>
@endsection