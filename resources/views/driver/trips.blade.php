@extends('layouts.driver')

@section('title', __('message.trip_history') ?? 'Trip History')

@section('content')
    <div class="block-header" style="background: transparent; box-shadow: none; border: none; padding: 0; margin-bottom: 20px;">
        <div class="row align-items-center">
            <div class="col-md-6 col-sm-12">
                <h2 class="mb-0 font-weight-bold" style="color: #000 !important; font-size: 24px;">{{ __('message.trip_history') ?? 'Trip History' }}</h2>
                <ul class="breadcrumb" style="background: transparent; padding: 0; margin-top: 5px;">
                    <li class="breadcrumb-item"><a href="{{ route('driver.dashboard') }}" style="color: #000 !important; font-weight: 500;"><i class="zmdi zmdi-home" style="color: #000 !important;"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item active" style="color: #000 !important; font-weight: 600;">{{ __('message.trip_history') ?? 'Trip History' }}</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        @include('layouts.msg')

    <div class="row clearfix">
        <div class="col-lg-12">
            <div class="card">
                <div class="header" style="display: flex; justify-content: space-between; align-items: center;">
                    <h2>
                        <div class="header-icon"><i class="zmdi zmdi-time-restore"></i></div>
                        <div>
                            <strong>{{ __('message.trip_history') ?? 'Trip History' }}</strong>
                            <small>{{ __('message.view_all_trips') ?? 'View all your completed and ongoing trips' }}</small>
                        </div>
                    </h2>
                    
                    <div class="header-dropdown">
                        <div class="btn-group">
                            <button type="button" class="btn btn-outline-warning btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="border-radius: 6px;">
                                <i class="zmdi zmdi-download mr-1"></i> {{ __('message.export_data') }}
                            </button>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item" href="{{ route('driver.trips.export', ['type' => 'excel'] + request()->all()) }}">
                                    <i class="fas fa-file-excel mr-2 text-success"></i> {{ __('message.excel') ?? 'Excel Spreadsheet' }}
                                </a>
                                <a class="dropdown-item" href="{{ route('driver.trips.export', ['type' => 'csv'] + request()->all()) }}">
                                    <i class="fas fa-file-csv mr-2 text-info"></i> {{ __('message.csv') ?? 'CSV Format' }}
                                </a>
                                <a class="dropdown-item" href="{{ route('driver.trips.export', ['type' => 'pdf'] + request()->all()) }}">
                                    <i class="fas fa-file-pdf mr-2 text-danger"></i> {{ __('message.pdf') ?? 'PDF Document' }}
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{ route('driver.trips.export', ['type' => 'print'] + request()->all()) }}" target="_blank">
                                    <i class="fas fa-print mr-2 text-dark"></i> Print Now
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="body pb-2">
                    <form action="{{ route('driver.trips') }}" method="GET" id="filterForm">
                        <div class="row">
                            <div class="col-md-3">
                                <label class="font-weight-bold small text-muted">{{ __('message.status') }}</label>
                                <select name="status" class="form-control form-control-sm">
                                    <option value="">{{ __('message.all_statuses') }}</option>
                                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>{{ __('message.completed') }}</option>
                                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>{{ __('message.in_progress') }}</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ __('message.pending') }}</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="font-weight-bold small text-muted">{{ __('message.date') }}</label>
                                <input type="date" name="date" value="{{ request('date') }}" class="form-control form-control-sm">
                            </div>
                            <div class="col-md-4">
                                <label class="font-weight-bold small text-muted">{{ __('message.search_keyword') ?? 'Search' }}</label>
                                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search by vehicle...">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary btn-sm btn-block" style="border-radius: 6px;">
                                    <i class="fas fa-search"></i> {{ __('message.filter') }}
                                </button>
                                @if(request()->hasAny(['status', 'date', 'search']))
                                    <a href="{{ route('driver.trips') }}" class="btn btn-secondary btn-sm ml-1" style="border-radius: 6px;" title="Clear Filters">
                                        <i class="fas fa-redo"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>

                <div class="body">
                    @if($trips->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover js-exportable">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">#</th>
                                        <th style="width: 15%;">{{ __('message.date') }}</th>
                                        <th style="width: 10%;">Start Time</th>
                                        <th style="width: 10%;">End Time</th>
                                        <th style="width: 20%;">{{ __('message.vehicle') }}</th>
                                        <th style="width: 10%;">{{ __('message.status') }}</th>
                                        <th style="width: 10%;">Duration</th>
                                        <th style="width: 10%;">Fuel Used</th>
                                        <th style="width: 10%;">{{ __('message.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($trips as $trip)
                                        <tr>
                                            <td><strong>{{ $trips->firstItem() + $loop->index }}</strong></td>
                                            <td>
                                                <strong>{{ $trip->start_at ? \Carbon\Carbon::parse($trip->start_at)->format('M d, Y') : '-' }}</strong>
                                            </td>
                                            <td>
                                                @if($trip->trip_start_time)
                                                    <span class="text-info"><i class="zmdi zmdi-time"></i> {{ \Carbon\Carbon::parse($trip->trip_start_time)->format('h:i A') }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($trip->trip_end_time)
                                                    <span class="text-success"><i class="zmdi zmdi-time"></i> {{ \Carbon\Carbon::parse($trip->trip_end_time)->format('h:i A') }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <strong>{{ $trip->vehicle->name ?? 'N/A' }}</strong><br>
                                                <small class="text-muted">{{ $trip->vehicle->plate_number ?? '' }}</small>
                                            </td>
                                            <td>
                                                @if($trip->trip_status == 'finished')
                                                    <span class="status-pill-admin spa-approved"><i class="zmdi zmdi-check-circle"></i> Completed</span>
                                                @elseif($trip->trip_status == 'started')
                                                    <span class="status-pill-admin spa-info"><i class="zmdi zmdi-refresh"></i> In Progress</span>
                                                @else
                                                    <span class="status-pill-admin spa-pending"><i class="zmdi zmdi-time"></i> {{ $trip->trip_status ?? 'Pending' }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($trip->trip_start_time && $trip->trip_end_time)
                                                    @php
                                                        $start = \Carbon\Carbon::parse($trip->trip_start_time);
                                                        $end = \Carbon\Carbon::parse($trip->trip_end_time);
                                                        $diff = $end->diff($start);
                                                    @endphp
                                                    <strong>{{ $diff->h }}h {{ $diff->i }}m</strong>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($trip->fuel_waste)
                                                    <strong>{{ $trip->fuel_waste }} L</strong>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center align-items-center" style="gap: 5px;">
                                                    <button type="button" class="btn-action-admin btn-admin-view" data-toggle="modal" data-target="#tripModal{{ $trip->id }}" title="{{ __('message.details') }}">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    <form id="delete-form-{{ $trip->id }}" action="{{ route('driver.trips.destroy', $trip->id) }}" method="POST" style="display: none;">
                                                        @csrf
                                                        @method('DELETE')
                                                    </form>
                                                    <button type="button" class="btn-action-admin btn-admin-danger" title="{{ __('message.delete') }}" onclick="if(confirm('Are you sure you want to delete this trip?')) { document.getElementById('delete-form-{{ $trip->id }}').submit(); }">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-3">
                            {{ $trips->appends(request()->query())->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="zmdi zmdi-car text-muted mb-3" style="font-size: 64px; opacity: 0.1;"></i>
                            <h6 class="text-muted">{{ __('message.no_trips_found') ?? 'No trip history found.' }}</h6>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Trip Detail Modals -->
@foreach($trips as $trip)
    <div class="modal fade" id="tripModal{{ $trip->id }}" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content" style="border-radius: 15px; border: none;">
                <div class="modal-header" style="background: linear-gradient(135deg, #1e293b 0%, #334155 100%); color: #fff; border-radius: 15px 15px 0 0;">
                    <h5 class="modal-title font-weight-bold">
                        <i class="zmdi zmdi-car mr-2"></i> {{ __('message.trip_details') ?? 'Trip Details' }}
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">{{ __('message.vehicle') }}</label>
                            <p class="font-weight-bold">{{ $trip->vehicle->name ?? 'N/A' }} ({{ $trip->vehicle->plate_number ?? 'N/A' }})</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">{{ __('message.status') }}</label>
                            <p>
                                @if($trip->trip_status == 'finished' || $trip->trip_status == 'completed')
                                    <span class="status-pill-admin spa-approved">{{ __('message.completed') }}</span>
                                @elseif($trip->trip_status == 'started')
                                    <span class="status-pill-admin spa-info">{{ __('message.in_progress') }}</span>
                                @else
                                    <span class="status-pill-admin spa-pending">{{ __('message.pending') }}</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">{{ __('message.start_location') ?? 'Start Location' }}</label>
                            <p class="font-weight-bold">{{ $trip->start_location ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">{{ __('message.destination') }}</label>
                            <p class="font-weight-bold">{{ $trip->end_location ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">{{ __('message.start_time') }}</label>
                            <p class="font-weight-bold">
                                {{ $trip->trip_start_time ? \Carbon\Carbon::parse($trip->trip_start_time)->format('M d, Y h:i A') : '-' }}
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">{{ __('message.end_time') }}</label>
                            <p class="font-weight-bold">
                                {{ $trip->trip_end_time ? \Carbon\Carbon::parse($trip->trip_end_time)->format('M d, Y h:i A') : '-' }}
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">{{ __('message.duration') }}</label>
                            <p class="font-weight-bold">
                                @if($trip->trip_start_time && $trip->trip_end_time)
                                    @php
                                        $start = \Carbon\Carbon::parse($trip->trip_start_time);
                                        $end = \Carbon\Carbon::parse($trip->trip_end_time);
                                        $diff = $end->diff($start);
                                    @endphp
                                    {{ $diff->h }}h {{ $diff->i }}m
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">{{ __('message.fuel_used') }}</label>
                            <p class="font-weight-bold">{{ $trip->fuel_waste ? $trip->fuel_waste . ' L' : '-' }}</p>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="text-muted small">{{ __('message.purpose') }}</label>
                            <p class="font-weight-bold">{{ $trip->purpose ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-3 pt-0">
                    <div class="w-100 px-3 pb-3">
                        <a href="{{ route('driver.trips.pdf', $trip->id) }}" class="btn btn-primary btn-round btn-block mb-2" onclick="$(this).closest('.modal').modal('hide');">
                            <i class="zmdi zmdi-collection-pdf"></i> DOWNLOAD PDF REPORT
                        </a>
                        <button type="button" class="btn btn-secondary btn-round btn-block" data-dismiss="modal">{{ __('message.close') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach

@endsection

@section('javascript')
<script>
    let formTimeout = null;

    document.addEventListener('DOMContentLoaded', function() {
        const filterForm = document.getElementById('filterForm');
        if(filterForm) {
            const inputs = filterForm.querySelectorAll('input:not([type="hidden"]), select');
            inputs.forEach(input => {
                if(input.type === 'text' || input.type === 'date') {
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

        // Handle trip detail modal
        const viewTripBtns = document.querySelectorAll('.view-trip-btn');
        viewTripBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const tripId = this.getAttribute('data-id');
                $('#tripModal' + tripId).modal('show');
            });
        });
    });
</script>
@endsection
