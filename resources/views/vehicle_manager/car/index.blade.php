@extends('layouts.vehicle_manager')

@section('title', __('message.cars'))

@section('content')

    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>{{ __('message.cars') }}</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('message.cars') }}</li>
                </ul>
                <button class="btn btn-primary btn-icon mobile_menu" type="button"><i class="zmdi zmdi-sort-amount-desc"></i></button>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12 text-right">
                <a href="{{ route('vehicle_manager.cars.create') }}" class="btn btn-primary btn-round">
                    <i class="zmdi zmdi-plus"></i> {{ __('message.add_new') }} {{ __('message.car') }}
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
                                <strong>{{ __('message.cars') }}</strong> List
                                <small>Overview of all registered vehicles and their current status</small>
                            </div>
                        </h2>
                    </div>
                    <!-- Column-Specific Filters -->
                    <div class="body pb-2">
                        <form method="GET" action="{{ route('vehicle_manager.cars.index') }}" id="filterForm">
                            <div class="row">
                                <div class="col-md-2">
                                    <label class="font-weight-bold small text-muted">CAR NAME</label>
                                    <input type="text" name="name" class="form-control form-control-sm" placeholder="Car name..." value="{{ request('name') }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="font-weight-bold small text-muted">PLATE NUMBER</label>
                                    <input type="text" name="plate" class="form-control form-control-sm" placeholder="Plate..." value="{{ request('plate') }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="font-weight-bold small text-muted">START DATE</label>
                                    <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date') }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="font-weight-bold small text-muted">END DATE</label>
                                    <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date') }}">
                                </div>
                                <div class="col-md-1">
                                    <label class="font-weight-bold small text-muted">TYPE</label>
                                    <input type="text" name="type" class="form-control form-control-sm" placeholder="Type..." value="{{ request('type') }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="font-weight-bold small text-muted">STATUS</label>
                                    <select name="status" class="form-control form-control-sm">
                                        <option value="">All</option>
                                        <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Available</option>
                                        <option value="in_use" {{ request('status') == 'in_use' ? 'selected' : '' }}>In Use</option>
                                        <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                    </select>
                                </div>
                                <div class="col-md-1 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary btn-sm btn-block" style="border-radius: 6px;"><i class="fas fa-search"></i></button>
                                    @if(request()->hasAny(['name', 'plate', 'type', 'start_date', 'end_date', 'status']))
                                        <a href="{{ route('vehicle_manager.cars.index') }}" class="btn btn-secondary btn-sm ml-1" style="border-radius: 6px;" title="Clear Filters"><i class="fas fa-redo"></i></a>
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
                                        <th style="width: 20%;">{{ __('message.car') }}</th>
                                        <th style="width: 15%;">Plate Details</th>
                                        <th style="width: 10%;">Type</th>
                                        <th style="width: 12%;">Requirements</th>
                                        <th style="width: 15%;">Assigned Driver</th>
                                        <th style="width: 13%;">{{ __('message.status') }}</th>
                                        <th style="width: 15%; text-align: center;">{{ __('message.actions') }}</th>


                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($cars as $car)
                                    <tr>
                                        <td>{{ $loop->iteration + ($cars->currentPage() - 1) * $cars->perPage() }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div style="width: 40px; height: 40px; border-radius: 10px; background: #f8fafc; color: #64748b; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                                                    <i class="fas fa-car"></i>
                                                </div>
                                                <div class="ml-3">
                                                    <p class="mb-0 font-weight-bold">{{ $car->name }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 4px 8px; display: inline-flex; align-items: center; gap: 6px;">
                                                @if($car->plate_country)
                                                    <span style="background: #1e293b; color: white; font-size: 10px; font-weight: 800; padding: 2px 4px; border-radius: 3px; text-transform: uppercase;">{{ $car->plate_country }}</span>
                                                @endif
                                                <span style="font-weight: 700; color: #1e293b; font-family: 'Oswald', sans-serif; letter-spacing: 1px;">{{ $car->plate_number }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge badge-pill" style="background-color: #dbeafe; color: #1e40af; font-size: 10px; padding: 4px 10px;">{{ $car->type }}</span>
                                        </td>
                                        <td>
                                            <div>
                                                <span class="d-block font-weight-bold" style="font-size: 12px;">{{ ucfirst($car->required_category) }}</span>
                                                <span class="text-muted small">Stage {{ $car->required_stage }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            @if($car->driver)
                                                <div class="d-flex align-items-center">
                                                    <div style="width: 32px; height: 32px; border-radius: 50%; background: #e0f2fe; color: #0369a1; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                                                        <i class="fas fa-user-tie"></i>
                                                    </div>
                                                    <div class="ml-2">
                                                        <p class="mb-0 font-weight-bold" style="font-size: 13px;">{{ $car->driver->name }}</p>
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-muted small">Not Assigned</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if($car->maintenance_status == 'in_progress')
                                                <span class="status-pill-admin spa-pending"><i class="fas fa-tools mr-1"></i> In Progress</span>
                                            @elseif($car->maintenance_status == 'scheduled')
                                                <span class="status-pill-admin spa-rejected"><i class="fas fa-calendar-check mr-1"></i> Maintenance</span>
                                            @elseif(!$car->is_available)
                                                <span class="status-pill-admin spa-rejected"><i class="fas fa-road mr-1"></i> {{ __('message.in_use') }}</span>
                                            @else
                                                <span class="status-pill-admin spa-approved"><i class="fas fa-check-circle mr-1"></i> {{ __('message.available') }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center align-items-center">

                                                <!-- View Button -->
                                                <button type="button" class="btn-action-admin btn-admin-view view-car-btn" 
                                                    data-toggle="modal" data-target="#carViewModal"
                                                    data-id="{{ $car->id }}"
                                                    data-name="{{ $car->name }}"
                                                    data-plate="{{ $car->plate_number }}"
                                                    data-country="{{ $car->plate_country }}"
                                                    data-type="{{ $car->type }}"
                                                    data-category="{{ $car->required_category }}"
                                                    data-stage="{{ $car->required_stage }}"
                                                    data-capacity="{{ $car->capacity }}"
                                                    data-fuel-capacity="{{ $car->fuel_capacity }}"
                                                    data-consumption="{{ $car->fuel_consumption }}"
                                                    data-fuel-type="{{ $car->fuel_type }}"
                                                    data-mileage="{{ $car->mileage }}"
                                                    data-driver="{{ $car->driver->name ?? 'N/A' }}"
                                                    data-status="{{ $car->maintenance_status }}"
                                                    data-available="{{ $car->is_available ? 'Available' : 'In Use' }}"
                                                    data-photo="{{ $car->image ? asset('uploads/Car/' . $car->image) : '' }}"
                                                    title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </button>

                                                <!-- Edit Button -->
                                                <a href="{{ route('vehicle_manager.cars.edit', $car->id) }}" class="btn-action-admin btn-admin-edit" title="Edit Car">
                                                    <i class="fas fa-edit"></i>
                                                </a>

                                                <!-- Delete Button -->
                                                <button type="button" class="btn-action-admin btn-admin-danger" title="Delete" onclick="if(confirm('{{ __('message.are_you_sure') }}')) { document.getElementById('delete-form-{{ $car->id }}').submit(); }">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                                <form id="delete-form-{{ $car->id }}" action="{{ route('vehicle_manager.cars.destroy', $car->id) }}" method="POST" style="display: none;">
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
                            {{ $cars->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Premium Car View Modal -->
    <div class="modal fade" id="carViewModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content overflow-hidden" style="border-radius: 20px; border: none; box-shadow: 0 25px 50px rgba(0,0,0,0.2);">
                <div class="modal-header-premium">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="modal-header-text">
                            <h2 class="mb-1">Vehicle Specification</h2>
                            <p class="mb-0 opacity-75">Full Technical details and Status Overview</p>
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
                                <div class="modal-profile-img-container" style="border-radius: 15px;">
                                    <img id="modal-car-photo" src="" alt="Car" style="display: none; width: 100%; height: 100%; object-fit: cover;">
                                    <div id="modal-car-photo-placeholder" style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: #1e293b; color: #fbbf24; font-size: 50px;">
                                        <i class="fas fa-car"></i>
                                    </div>
                                </div>
                                <h3 id="modal-car-name-header" class="mt-3 mb-1 font-weight-bold" style="color: #1e293b;"></h3>
                                <div id="modal-car-plate-badge" class="badge-pill-modern badge-soft-primary px-4 py-2 mt-2" style="font-family: 'Oswald', sans-serif;"></div>
                                
                                <div class="mt-5 pt-4 border-top">
                                    <p class="text-muted small mb-2 text-uppercase font-weight-bold">Assignment Status</p>
                                    <div class="phone-pill">
                                        <i class="fas fa-user-tie text-info"></i>
                                        <span id="modal-car-driver">---</span>
                                    </div>
                                    <div class="phone-pill mt-2">
                                        <i class="fas fa-info-circle text-warning"></i>
                                        <span id="modal-car-availability">---</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-7 p-5">
                                <h4 class="section-title-modern">Technical Specifications</h4>
                                <div class="qualification-row">
                                    <div class="qual-item">
                                        <span class="label">Vehicle Type</span>
                                        <p id="modal-car-type" class="value"></p>
                                    </div>
                                    <div class="qual-item">
                                        <span class="label">Passenger Capacity</span>
                                        <p id="modal-car-capacity" class="value"></p>
                                    </div>
                                </div>
                                <div class="qualification-row">
                                    <div class="qual-item">
                                        <span class="label">Fuel Capacity</span>
                                        <p id="modal-car-fuel" class="value"></p>
                                    </div>
                                    <div class="qual-item">
                                        <span class="label">Consumption (L/KM)</span>
                                        <p id="modal-car-consumption" class="value"></p>
                                    </div>
                                </div>
                                <div class="qualification-row">
                                    <div class="qual-item">
                                        <span class="label">Fuel Type</span>
                                        <p id="modal-car-fuel-type" class="value"></p>
                                    </div>
                                    <div class="qual-item">
                                        <!-- Spacer or next field -->
                                    </div>
                                </div>

                                <h4 class="section-title-modern mt-5">Driver Requirements</h4>
                                <div class="qualification-row">
                                    <div class="qual-item">
                                        <span class="label">Required License Category</span>
                                        <p id="modal-car-category" class="value"></p>
                                    </div>
                                    <div class="qual-item">
                                        <span class="label">Required Stage</span>
                                        <p id="modal-car-stage" class="value"></p>
                                    </div>
                                </div>
                                
                                <h4 class="section-title-modern mt-5">Historical Data</h4>
                                <div class="meta-row">
                                    <div class="meta-item">
                                        <i class="fas fa-tachometer-alt mr-2"></i> Current Mileage: <span id="modal-car-mileage"></span> KM
                                    </div>
                                    <div class="meta-item mt-2">
                                        <i class="fas fa-tools mr-2"></i> Maintenance Status: <span id="modal-car-status"></span>
                                    </div>
                                </div>
                                
                                <div class="modal-footer-actions mt-5 pt-4 border-top d-flex justify-content-end gap-2">
                                    <button type="button" class="btn-modern-secondary px-4 py-2" data-dismiss="modal">Close</button>
                                    <a id="modal-car-full-view" href="" class="btn-modern-primary px-4 py-2" style="text-decoration: none; color: white;">
                                        <i class="fas fa-external-link-alt mr-2"></i> View History
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .modal-header-premium {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            padding: 30px 40px;
            color: white;
            border-bottom: 5px solid #fbbf24;
        }
        .modal-close-btn { background: rgba(255, 255, 255, 0.1); border: none; color: white; width: 36px; height: 36px; border-radius: 10px; transition: all 0.2s; }
        .modal-close-btn:hover { background: #ef4444; transform: rotate(90deg); }
        .bg-light-gradient { background: linear-gradient(to bottom, #f8fafc, #f1f5f9); }
        .modal-profile-img-container { width: 140px; height: 140px; margin: 0 auto; border-radius: 25px; border: 4px solid white; box-shadow: 0 10px 25px rgba(0,0,0,0.1); overflow: hidden; background: #e2e8f0; }
        .section-title-modern { font-size: 14px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 25px; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px; }
        .qualification-row { display: flex; gap: 30px; margin-bottom: 25px; }
        .qual-item { flex: 1; }
        .qual-item .label { font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; }
        .qual-item .value { font-size: 16px; font-weight: 800; color: #3b82f6; margin: 4px 0 0 0; }
        .phone-pill { background: white; border: 1px solid #e2e8f0; padding: 8px 15px; border-radius: 10px; font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 10px; }
        .btn-modern-primary { background: #3b82f6; color: white; border: none; border-radius: 10px; font-weight: 700; transition: all 0.2s; display: inline-flex; align-items: center; }
        .btn-modern-primary:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(59, 130, 246, 0.3); }
        .btn-modern-secondary { background: #f1f5f9; color: #475569; border: none; border-radius: 10px; font-weight: 700; }
    </style>
</section>
@endsection

@section('javascript')
<script src="/Smart/Admin/assets/bundles/datatablescripts.bundle.js"></script>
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

        // Modal Population
        $(document).on('click', '.view-car-btn', function() {
            var btn = $(this);
            $('#modal-car-name-header').text(btn.data('name'));
            $('#modal-car-plate-badge').text(btn.data('plate'));
            $('#modal-car-type').text(btn.data('type'));
            $('#modal-car-capacity').text(btn.data('capacity') + ' Persons');
            $('#modal-car-fuel').text(btn.data('fuel-capacity') + ' Liters');
            $('#modal-car-consumption').text(btn.data('consumption'));
            $('#modal-car-fuel-type').text(btn.data('fuel-type'));
            $('#modal-car-category').text(btn.data('category').toUpperCase());
            $('#modal-car-stage').text('Stage ' + btn.data('stage'));
            $('#modal-car-mileage').text(btn.data('mileage'));
            $('#modal-car-status').text(btn.data('status').replace('_', ' ').toUpperCase());
            $('#modal-car-driver').text(btn.data('driver'));
            $('#modal-car-availability').text(btn.data('available'));
            
            var photo = btn.data('photo');
            if (photo) {
                $('#modal-car-photo').attr('src', photo).show();
                $('#modal-car-photo-placeholder').hide();
            } else {
                $('#modal-car-photo').hide();
                $('#modal-car-photo-placeholder').show();
            }

            // Full history link
            var id = btn.data('id');
            $('#modal-car-full-view').attr('href', "/vehicle-manager/cars/" + id);
        });
    });
</script>
@endsection
