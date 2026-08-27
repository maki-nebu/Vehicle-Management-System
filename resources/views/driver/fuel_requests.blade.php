@extends('layouts.driver')

@section('title', __('message.my_fuel_requests'))

@section('content')
    <div class="block-header" style="background: transparent; box-shadow: none; border: none; padding: 0; margin-bottom: 20px;">
        <div class="row align-items-center">
            <div class="col-md-6 col-sm-12">
                <h2 class="mb-0 font-weight-bold" style="color: #000 !important; font-size: 24px;">{{ __('message.my_fuel_requests') ?? 'My Fuel Requests' }}</h2>
                <ul class="breadcrumb" style="background: transparent; padding: 0; margin-top: 5px;">
                    <li class="breadcrumb-item"><a href="{{ route('driver.dashboard') }}" style="color: #000 !important; font-weight: 500;"><i class="zmdi zmdi-home" style="color: #000 !important;"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item active" style="color: #000 !important; font-weight: 600;">{{ __('message.my_fuel_requests') ?? 'My Fuel Requests' }}</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        @include('layouts.msg')

    <div class="row clearfix">
        <div class="col-lg-12">
            <div class="card">
                <div class="header" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%) !important; border-bottom: 3px solid #facc15 !important;">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <div class="d-flex align-items-center">
                            <div class="header-icon mr-3" style="background: rgba(250, 204, 21, 0.1); width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <i class="zmdi zmdi-gas-station" style="color: #facc15; font-size: 24px;"></i>
                            </div>
                            <div>
                                <h2 class="mb-0" style="color: #ffffff !important; font-weight: 700; text-transform: uppercase; font-size: 18px; letter-spacing: 0.5px;">{{ __('message.my_fuel_requests') }}</h2>
                                <p class="mb-0 mt-1" style="color: rgba(255,255,255,0.6) !important; font-size: 12px;">{{ __('message.view_track_fuel') }}</p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ route('driver.fuel.create') }}" class="btn btn-primary btn-sm" style="border-radius: 10px; padding: 10px 18px; font-weight: 700; background: #3b82f6 !important; border: none !important;">
                                <i class="zmdi zmdi-plus"></i> {{ __('message.request_fuel') }}
                            </a>
                            <div class="btn-group ml-2">
                                <button type="button" class="btn btn-warning btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="border-radius: 10px; padding: 10px 18px; font-weight: 700; background: #facc15 !important; border: none !important; color: #000 !important;">
                                    <i class="zmdi zmdi-download mr-1"></i> {{ __('message.export_data') }}
                                </button>
                                <div class="dropdown-menu dropdown-menu-right" style="border-radius: 12px; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
                                    <a class="dropdown-item" href="{{ route('driver.fuel.export', ['type' => 'excel'] + request()->all()) }}">
                                        <i class="fas fa-file-excel mr-2 text-success"></i> {{ __('message.excel') ?? 'Excel Spreadsheet' }}
                                    </a>
                                    <a class="dropdown-item" href="{{ route('driver.fuel.export', ['type' => 'csv'] + request()->all()) }}">
                                        <i class="fas fa-file-csv mr-2 text-info"></i> {{ __('message.csv') ?? 'CSV Format' }}
                                    </a>
                                    <a class="dropdown-item" href="{{ route('driver.fuel.export', ['type' => 'pdf'] + request()->all()) }}">
                                        <i class="fas fa-file-pdf mr-2 text-danger"></i> {{ __('message.pdf') ?? 'PDF Document' }}
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="{{ route('driver.fuel.export', ['type' => 'print'] + request()->all()) }}" target="_blank">
                                        <i class="fas fa-print mr-2 text-dark"></i> Print Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="body pb-3" style="background: #fcfcfc;">
                    <form action="{{ route('driver.fuel.index') }}" method="GET" id="filterForm">
                        <div class="row align-items-end">
                            <div class="col-md-3">
                                <label class="filter-label" style="font-weight: 800; font-size: 11px; color: #64748b; text-transform: uppercase; margin-bottom: 8px; display: block;">{{ __('message.status') }}</label>
                                <select name="status" class="form-control" style="height: 45px; border-radius: 10px; border: 1px solid #e2e8f0; font-weight: 600;">
                                    <option value="">{{ __('message.all_statuses') }}</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ __('message.pending') }}</option>
                                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>{{ __('message.approved') }}</option>
                                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>{{ __('message.rejected') }}</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="filter-label" style="font-weight: 800; font-size: 11px; color: #64748b; text-transform: uppercase; margin-bottom: 8px; display: block;">{{ __('message.date') }}</label>
                                <input type="date" name="date" value="{{ request('date') }}" class="form-control" style="height: 45px; border-radius: 10px; border: 1px solid #e2e8f0;">
                            </div>
                            <div class="col-md-4">
                                <label class="filter-label" style="font-weight: 800; font-size: 11px; color: #64748b; text-transform: uppercase; margin-bottom: 8px; display: block;">{{ __('message.search_keyword') ?? 'Search Keyword' }}</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" style="background: #fff; border: 1px solid #e2e8f0; border-right: none; border-radius: 10px 0 0 10px;"><i class="zmdi zmdi-search"></i></span>
                                    </div>
                                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search by car, reason..." style="height: 45px; border-radius: 0 10px 10px 0; border: 1px solid #e2e8f0; border-left: none;">
                                </div>
                            </div>
                            <div class="col-md-2 d-flex">
                                <button type="submit" class="btn btn-warning" style="height: 45px; border-radius: 10px; flex: 1; font-weight: 700; background: #facc15 !important; border: none; color: #000 !important; box-shadow: 0 4px 12px rgba(250, 204, 21, 0.2);">
                                    <i class="zmdi zmdi-filter-list"></i> {{ __('message.filter') }}
                                </button>
                                @if(request()->hasAny(['status', 'date', 'search']))
                                    <a href="{{ route('driver.fuel.index') }}" class="btn btn-light ml-2 d-flex align-items-center justify-content-center" style="height: 45px; width: 45px; border-radius: 10px; border: 1px solid #e2e8f0; background: #fff;" title="Clear Filters">
                                        <i class="zmdi zmdi-refresh"></i>
                                    </a>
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
                                    <th style="width: 10%;">{{ __('message.liters') }}</th>
                                    <th style="width: 20%;">{{ __('message.reason') }}</th>
                                    <th style="width: 15%;">{{ __('message.fuel_actor') ?? 'Fuel Actor' }}</th>
                                    <th style="width: 10%;">{{ __('message.status') }}</th>
                                    <th style="width: 10%;">{{ __('message.date') }}</th>
                                    <th style="width: 10%;">{{ __('message.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $fuelRequests = \App\Models\FuelRequest::with(['car', 'fuelActorEmployee'])->where('driver_id', Auth::guard('driver')->id())
                                        ->when(request('status'), function($q) { $q->where('status', request('status')); })
                                        ->when(request('date'), function($q) { $q->whereDate('created_at', request('date')); })
                                        ->when(request('search'), function($q) {
                                            $q->where(function($query) {
                                                $query->where('reason', 'like', '%'.request('search').'%')
                                                      ->orWhereHas('car', function($carQuery) {
                                                          $carQuery->where('name', 'like', '%'.request('search').'%')
                                                                   ->orWhere('plate_number', 'like', '%'.request('search').'%');
                                                      });
                                            });
                                        })
                                        ->latest()
                                        ->paginate(10);
                                @endphp

                                @forelse($fuelRequests as $request)
                                <tr>
                                    <td><strong>{{ $fuelRequests->firstItem() + $loop->index }}</strong></td>
                                    <td>
                                        @if($request->car)
                                            <strong>{{ $request->car->name }}</strong><br>
                                            <small class="text-muted">{{ $request->car->plate_number }}</small>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td><strong>{{ $request->liters_requested }} L</strong></td>
                                    <td>
                                        <div class="text-muted" title="{{ $request->reason }}" style="font-size: 13px; max-width: 250px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                            {{ $request->reason ?: 'N/A' }}
                                        </div>
                                    </td>
                                    <td>
                                        @if($request->fuelActorEmployee)
                                            <strong>{{ $request->fuelActorEmployee->name }}</strong><br>
                                            <small class="text-muted"><i class="zmdi zmdi-phone mr-1"></i>{{ $request->fuelActorEmployee->phone ?? 'N/A' }}</small>
                                        @else
                                            <span class="text-muted small">Not Assigned</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($request->status == 'approved')
                                            <span class="status-pill-admin spa-approved"><i class="zmdi zmdi-check-circle"></i> {{ __('message.approved') }}</span>
                                        @elseif($request->status == 'accepted')
                                            <span class="status-pill-admin spa-info"><i class="zmdi zmdi-check-circle"></i> {{ __('message.accepted') }}</span>
                                        @elseif($request->status == 'completed')
                                            <span class="status-pill-admin spa-primary"><i class="zmdi zmdi-check-circle"></i> {{ __('message.completed') }}</span>
                                        @elseif($request->status == 'rejected')
                                            <span class="status-pill-admin spa-danger"><i class="zmdi zmdi-close-circle"></i> {{ __('message.rejected') }}</span>
                                        @else
                                            <span class="status-pill-admin spa-pending"><i class="zmdi zmdi-time"></i> {{ __('message.pending') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ $request->created_at->format('M d, Y') }}</strong><br>
                                        <small class="text-muted">{{ $request->created_at->format('h:i A') }}</small>
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center" style="gap: 5px;">
                                            <button type="button" class="btn-action-admin btn-admin-view" data-toggle="modal" data-target="#viewModal{{ $request->id }}" title="{{ __('message.details') }}">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            
                                            @if($request->status == 'pending')
                                            <a href="{{ route('driver.fuel.edit', $request->id) }}" class="btn-action-admin btn-admin-edit" title="{{ __('message.edit') }}">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @endif
                                            
                                            @if(in_array($request->status, ['approved', 'accepted']))
                                            <button type="button" class="btn-action-admin btn-admin-success upload-receipt-btn" data-toggle="modal" data-target="#uploadReceiptModal{{ $request->id }}" title="{{ __('message.upload_receipt') ?? 'Upload Receipt' }}">
                                                <i class="fas fa-camera"></i>
                                            </button>
                                            @endif
                                            
                                            <form action="{{ route('driver.fuel.destroy', $request->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this fuel request?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action-admin btn-admin-danger" title="{{ __('message.delete') }}">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <i class="zmdi zmdi-gas-station text-muted mb-3" style="font-size: 64px; opacity: 0.1;"></i>
                                        <h6 class="text-muted">{{ __('message.no_records') }}</h6>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center mt-3">
                        {{ $fuelRequests->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modals for fuel requests --}}
@foreach($fuelRequests as $request)
    <div class="modal fade" id="viewModal{{ $request->id }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0" style="border-radius: 15px;">
                <div class="modal-header bg-dark text-white p-4" style="border-radius: 15px 15px 0 0;">
                    <h5 class="modal-title font-weight-bold" style="color: #fff !important;"><i class="zmdi zmdi-info-outline mr-2" style="color: #facc15;"></i> {{ __('message.request_details') }} #{{ $request->id }}</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <div class="row mb-4">
                        <div class="col-6">
                            <label class="small font-weight-bold text-uppercase text-muted">{{ __('message.status') }}</label>
                            <div>
                                @if($request->status == 'approved')
                                    <span class="badge badge-success px-3 py-2" style="border-radius: 20px;">APPROVED</span>
                                @elseif($request->status == 'accepted')
                                    <span class="badge badge-info px-3 py-2" style="border-radius: 20px;">ACCEPTED</span>
                                @elseif($request->status == 'completed')
                                    <span class="badge badge-primary px-3 py-2" style="border-radius: 20px;">COMPLETED</span>
                                @elseif($request->status == 'rejected')
                                    <span class="badge badge-danger px-3 py-2" style="border-radius: 20px;">REJECTED</span>
                                @else
                                    <span class="badge badge-warning px-3 py-2" style="border-radius: 20px;">PENDING</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-6 text-right">
                            <label class="small font-weight-bold text-uppercase text-muted">{{ __('message.date') }}</label>
                            <div class="font-weight-bold text-dark">{{ $request->created_at->format('M d, Y') }}</div>
                        </div>
                    </div>

                    <div class="bg-light p-3 rounded mb-4" style="border-left: 4px solid #0f172a;">
                        <div class="row">
                            <div class="col-12 mb-2">
                                <small class="text-muted d-block text-uppercase font-weight-bold">{{ __('message.car') }}</small>
                                <div class="text-dark"><strong>{{ $request->car->name ?? 'N/A' }}</strong> - {{ $request->car->plate_number ?? 'N/A' }}</div>
                            </div>
                            <div class="col-6 mb-2">
                                <small class="text-muted d-block text-uppercase font-weight-bold">{{ __('message.liters') }}</small>
                                <div class="text-dark"><strong>{{ $request->liters_requested }} L</strong></div>
                            </div>
                            <div class="col-6 mb-2">
                                <small class="text-muted d-block text-uppercase font-weight-bold">{{ __('message.fuel_actor') ?? 'Fuel Actor' }}</small>
                                <div class="text-dark"><strong>{{ $request->fuelActorEmployee->name ?? 'Not Assigned' }}</strong></div>
                            </div>
                            <div class="col-12">
                                <small class="text-muted d-block text-uppercase font-weight-bold">{{ __('message.reason') }}</small>
                                <div class="text-dark">
                                    @if($request->reason)
                                        {{ $request->reason }}
                                    @else
                                        <span class="text-muted italic">N/A</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($request->status == 'rejected' && $request->rejection_reason)
                    <div class="alert alert-danger mb-0" style="border-radius: 12px;">
                        <h6 class="font-weight-bold mb-1"><i class="zmdi zmdi-alert-circle"></i> Rejection Reason</h6>
                        <p class="mb-0 small">{{ $request->rejection_reason }}</p>
                    </div>
                    @endif

                    @if($request->receipt_path)
                    <div class="mt-4 pt-3 border-top">
                        <label class="small font-weight-bold text-uppercase text-muted d-block mb-2">{{ __('message.receipt') ?? 'FUEL RECEIPT' }}</label>
                        <div class="text-center p-2 bg-light rounded shadow-inner">
                            <img src="{{ asset('storage/' . $request->receipt_path) }}" class="img-fluid rounded shadow-sm" style="max-height: 300px; border: 1px solid #ddd;" alt="Receipt">
                        </div>
                    </div>
                    @endif
                </div>
                <div class="modal-footer border-0 p-3 pt-0">
                    <div class="w-100 px-3 pb-3">
                        <a href="{{ route('driver.fuel.pdf', $request->id) }}" class="btn btn-primary btn-round btn-block mb-2 text-white" onclick="$(this).closest('.modal').modal('hide');">
                            <i class="zmdi zmdi-collection-pdf"></i> DOWNLOAD PDF REPORT
                        </a>
                        @if($request->status == 'pending')
                        <a href="{{ route('driver.fuel.edit', $request->id) }}" class="btn btn-warning btn-round btn-block mb-2 text-dark font-weight-bold">
                            <i class="zmdi zmdi-edit"></i> EDIT REQUEST DETAILS
                        </a>
                        @endif
                        <button type="button" class="btn btn-secondary btn-round btn-block" data-dismiss="modal">{{ __('message.close') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach

@foreach($fuelRequests as $request)
    @if(in_array($request->status, ['approved', 'accepted']))
    <div class="modal fade" id="uploadReceiptModal{{ $request->id }}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0" style="border-radius: 15px;">
                <div class="modal-header bg-success text-white p-4" style="border-radius: 15px 15px 0 0;">
                    <h5 class="modal-title font-weight-bold" style="color: #fff !important;"><i class="zmdi zmdi-camera mr-2"></i> {{ __('message.upload_receipt') ?? 'Upload Fuel Receipt' }}</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('driver.fuel.upload', $request->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4 text-center">
                        <p class="text-muted mb-4">Please upload a clear photo of the fuel receipt for <strong>{{ $request->liters_requested }} L</strong>.</p>
                        
                        <div class="upload-zone p-5 rounded bg-light" id="drop-zone-{{ $request->id }}" style="border: 2px dashed #cbd5e1; cursor: pointer;" onclick="document.getElementById('receipt-input-{{ $request->id }}').click();">
                            <i class="zmdi zmdi-cloud-upload text-muted mb-2" style="font-size: 48px;"></i>
                            <h6 class="font-weight-bold text-dark mb-0">Click to select image</h6>
                            <small class="text-muted">JPG, PNG or WEBP (Max 5MB)</small>
                            <input type="file" name="receipt" id="receipt-input-{{ $request->id }}" class="d-none" accept="image/*" required onchange="previewImage(this, {{ $request->id }})">
                        </div>

                        <div id="preview-container-{{ $request->id }}" class="mt-3 d-none">
                            <label class="small font-weight-bold text-uppercase text-muted d-block mb-2">Image Preview</label>
                            <img id="preview-image-{{ $request->id }}" src="#" class="img-fluid rounded shadow-sm" style="max-height: 200px; border: 1px solid #ddd;">
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-3 pt-0">
                        <button type="submit" class="btn btn-success btn-round btn-block font-weight-bold shadow-sm">
                            <i class="zmdi zmdi-check mr-1"></i> CONFIRM & UPLOAD RECEIPT
                        </button>
                        <button type="button" class="btn btn-secondary btn-round btn-block" data-dismiss="modal">{{ __('message.cancel') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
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

        // View modals
        $('.view-request-btn').on('click', function() {
            const requestId = $(this).data('id');
            $('#viewModal' + requestId).modal('show');
        });

        // Receipt match
        $('.upload-receipt-btn').on('click', function() {
            const requestId = $(this).data('id');
            $('#uploadReceiptModal' + requestId).modal('show');
        });

        // Image preview 
        window.previewImage = function(input, id) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#preview-image-' + id).attr('src', e.target.result);
                    $('#preview-container-' + id).removeClass('d-none');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    });
</script>
@endsection
