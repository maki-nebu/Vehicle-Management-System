@extends('layouts.vehicle_manager')

@section('title', 'Fuel Card History')

@section('css')
<link rel="stylesheet" href="/Smart/Admin/assets/plugins/jquery-datatable/dataTables.bootstrap4.min.css" />
@stop

@section('content')

    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Fuel Card History</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('vehicle_manager.fuel_cards.index') }}">{{ __('message.fuel_card_requests') }}</a></li>
                    <li class="breadcrumb-item active">History</li>
                </ul>
                <button class="btn btn-primary btn-icon mobile_menu" type="button"><i class="zmdi zmdi-sort-amount-desc"></i></button>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12 text-right">
                <a href="{{ route('vehicle_manager.fuel_cards.index') }}" class="btn btn-default btn-round">
                    <i class="zmdi zmdi-arrow-left"></i> Back to Pending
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
                            <div class="header-icon"><i class="zmdi zmdi-time-restore"></i></div>
                            <div>
                                <strong>History</strong> (Approved & Rejected)
                                <small>Past fuel card pickup requests</small>
                            </div>
                        </h2>
                    </div>
                    <div class="body">
                        <!-- Filter Form -->
                        <div class="pb-2">
                            <form method="GET" action="{{ route('vehicle_manager.fuel_cards.history') }}">
                                <div class="row">
                                    <div class="col-md-3 mb-2">
                                        <label class="font-weight-bold small text-muted">START DATE</label>
                                        <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date') }}">
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label class="font-weight-bold small text-muted">END DATE</label>
                                        <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date') }}">
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <label class="font-weight-bold small text-muted">STATUS</label>
                                        <select name="status" class="form-control form-control-sm">
                                            <option value="">All Status</option>
                                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <label class="font-weight-bold small text-muted">SEARCH</label>
                                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Code/Name..." value="{{ request('search') }}">
                                    </div>
                                    <div class="col-md-2 mb-2 d-flex align-items-end">
                                        <button type="submit" class="btn btn-primary btn-sm btn-block shadow-sm" style="border-radius: 6px;"><i class="fas fa-search mr-1"></i> FILTER</button>
                                        @if(request()->hasAny(['start_date', 'end_date', 'status', 'search']))
                                            <a href="{{ route('vehicle_manager.fuel_cards.history') }}" class="btn btn-secondary btn-sm ml-1" style="border-radius: 6px;" title="Clear Filters"><i class="fas fa-redo"></i></a>
                                        @endif
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover dataTable js-exportable table-custom">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('message.code') }}</th>
                                        <th>{{ __('message.submitter_name') }}</th>
                                        <th>{{ __('message.company_name') }}</th>
                                        <th>{{ __('message.card_amount') }}</th>
                                        <th>{{ __('message.director') }}</th>
                                        <th>{{ __('message.status') }}</th>
                                        <th>{{ __('message.created_date') }}</th>
                                        <th>{{ __('message.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($requests as $request)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <span class="badge badge-info">{{ $request->code }}</span>
                                        </td>
                                        <td><strong>{{ $request->submitter_name }}</strong></td>
                                        <td>{{ $request->company_name ?? 'N/A' }}</td>
                                        <td>
                                            <strong>{{ number_format($request->card_amount, 2) }}</strong> {{ __('message.birr') }}
                                        </td>
                                        <td>
                                            @if($request->director)
                                                {{ $request->director->director_name }}
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($request->status === 'approved')
                                                <span class="badge badge-success">{{ __('message.approved') }}</span>
                                            @else
                                                <span class="badge badge-danger">{{ __('message.rejected') }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $request->created_at->format('d M Y') }}</td>
                                        <td>
                                            <a href="{{ route('vehicle_manager.fuel_cards.show', $request->id) }}" class="btn btn-info waves-effect waves-float btn-sm" title="{{ __('message.view') }}">
                                                <i class="zmdi zmdi-eye"></i>
                                            </a>
                                            <a href="{{ route('vehicle_manager.fuel_cards.pdf', $request->id) }}" class="btn btn-success waves-effect waves-float btn-sm" title="PDF">
                                                <i class="zmdi zmdi-file-text"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="9" class="text-center">No history found.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('javascript')
<script src="/Smart/Admin/assets/bundles/datatablescripts.bundle.js"></script>
<script src="/Smart/Admin/assets/plugins/jquery-datatable/buttons/dataTables.buttons.min.js"></script>
<script src="/Smart/Admin/assets/plugins/jquery-datatable/buttons/buttons.bootstrap4.min.js"></script>
<script src="/Smart/Admin/assets/plugins/jquery-datatable/buttons/buttons.colVis.min.js"></script>
<script src="/Smart/Admin/assets/plugins/jquery-datatable/buttons/buttons.flash.min.js"></script>
<script src="/Smart/Admin/assets/plugins/jquery-datatable/buttons/buttons.html5.min.js"></script>
<script src="/Smart/Admin/assets/plugins/jquery-datatable/buttons/buttons.print.min.js"></script>
<script src="/Smart/Admin/assets/js/pages/tables/jquery-datatable.js"></script>
@endsection
