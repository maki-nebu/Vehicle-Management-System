@extends('layouts.director')

@section('title', 'Fuel Card History')

@section('content')
<style>
    :root {
        --emp-primary: #3b82f6;
        --emp-bg: #f8fafc;
        --emp-text-main: #1e293b;
        --emp-text-muted: #64748b;
    }

    .requests-page-container {
        padding: 20px 0;
        background: transparent !important;
    }

    .page-header-minimal {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .page-title-minimal h2 {
        font-size: 28px;
        font-weight: 800;
        color: var(--emp-text-main);
        margin: 0;
        letter-spacing: -0.5px;
    }

    /* Simplified Header (Removed dark card background) */
    .block-header {
        padding: 20px 30px !important;
        margin-bottom: 25px !important;
        border-left: 5px solid #facc15 !important;
        position: relative;
        background: #0f172a !important; /* Premium Dark Slate/Black */
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .block-header h2 {
        color: #ffffff !important;
        font-weight: 800 !important;
        font-size: 24px !important;
    }

    .block-header .breadcrumb-item a {
        color: rgba(255,255,255,0.7) !important;
    }

    .block-header .breadcrumb-item.active {
        color: #facc15 !important;
    }

    /* Filter Bar Styles */
    .filter-card {
        background: #fff;
        padding: 25px;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
        margin-bottom: 25px;
        border: 1px solid #f1f5f9;
        display: flex;
        align-items: flex-end;
        gap: 15px;
        flex-wrap: nowrap;
    }

    .filter-field { flex: 1; min-width: 0; }
    .filter-field label {
        font-size: 11px; font-weight: 800; color: #64748b;
        text-transform: uppercase; margin-bottom: 10px; display: block;
        letter-spacing: 0.5px;
    }

    .filter-control {
        width: 100%; height: 48px; padding: 10px 18px;
        border-radius: 12px; border: 1px solid #e2e8f0;
        font-size: 14px; color: #1e293b; background-color: #fff;
        transition: all 0.2s;
    }

    .filter-control:focus {
        border-color: #f59e0b;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
        outline: none;
    }

    .btn-filter {
        height: 48px; padding: 0 30px; border-radius: 12px;
        background: linear-gradient(135deg, #facc15 0%, #f59e0b 100%);
        color: #0f172a !important; font-weight: 800; font-size: 14px;
        border: none; display: flex; align-items: center; gap: 8px;
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2);
        transition: all 0.3s; cursor: pointer;
    }

    .btn-filter:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(245, 158, 11, 0.3);
    }

    .btn-clear-filter {
        height: 48px; width: 48px; border-radius: 12px;
        background: #8e8e93; color: #fff !important;
        display: flex; align-items: center; justify-content: center;
        border: none; transition: all 0.2s; text-decoration: none !important;
    }

    /* Export Buttons Area */
    .export-actions {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .btn-export {
        padding: 10px 20px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: #0f172a;
        color: #fff !important;
        text-decoration: none !important;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.2);
        border: 1px solid #1e293b;
    }

    .btn-export i {
        font-size: 18px;
        color: #facc15;
    }

    .btn-export:hover {
        transform: translateY(-3px);
        background: #1e293b;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3);
        border-color: #facc15;
    }

    /* Table Overhaul */
    .table-responsive-minimal {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #f1f5f9;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }

    .table-minimal {
        width: 100%;
        border-collapse: collapse;
    }

    .table-minimal thead tr {
        background: linear-gradient(135deg, #0f172a, #334155) !important;
    }

    .table-minimal th {
        background: transparent !important;
        padding: 16px 20px;
        font-size: 13px;
        font-weight: 700;
        color: #facc15 !important;
        text-transform: uppercase;
        text-align: left;
        border: none !important;
        letter-spacing: 1px;
    }

    .table-minimal td {
        padding: 18px 20px;
        font-size: 14px;
        color: var(--emp-text-main);
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .table-minimal tr:last-child td {
        border-bottom: none;
    }
    
    .table-minimal tr:hover td {
        background: #f8fafc;
    }

    /* Status Badges */
    .badge-status {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .status-approved { background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }
    .status-rejected { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

    /* Action Buttons */
    .action-group {
        display: flex;
        gap: 8px;
    }

    .btn-action {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        transition: all 0.2s;
        border: 1px solid #e2e8f0;
        background: #fff;
        font-size: 16px;
        text-decoration: none !important;
        position: relative;
        z-index: 10;
        cursor: pointer !important;
    }
    
    .btn-view { color: #3b82f6; }
    .btn-pdf { color: #fbbf24; }

    .btn-action:hover {
        background: #f8fafc;
        transform: translateY(-2px);
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    }
</style>

<div class="requests-page-container container-fluid">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 12px; margin-bottom: 25px;">
        <i class="zmdi zmdi-check-circle mr-2"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 12px; margin-bottom: 25px;">
        <i class="zmdi zmdi-alert-circle mr-2"></i> {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    <!-- Page Header -->
    <div class="block-header">
        <div class="row align-items-center">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>{{ __('message.fuel_card_history') }}</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('director.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('director.fuel-cards.index') }}">{{ __('message.fuel_card_requests') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('message.history') }}</li>
                </ul>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12 text-right">
                <a href="{{ route('director.fuel-cards.index') }}" class="btn btn-outline-dark btn-round px-4">
                    <i class="zmdi zmdi-arrow-left mr-2"></i> {{ __('message.back_to_requests') }}
                </a>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="filter-card">
        <form action="{{ route('director.fuel-cards.history') }}" method="GET" class="d-flex w-100 align-items-end gap-3" style="flex-wrap: nowrap;">
            <div class="filter-field">
                <label>STATUS</label>
                <select name="status" class="filter-control">
                    <option value="">All Statuses</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            
            <div class="filter-field">
                <label>DATE</label>
                <input type="date" name="date" value="{{ request('date') }}" class="filter-control">
            </div>

            <div class="filter-field">
                <label>SEARCH KEYWORD</label>
                <input type="text" name="search" value="{{ request('search') }}" class="filter-control" placeholder="Search by company, code...">
            </div>

            <button type="submit" class="btn-filter">
                <i class="zmdi zmdi-filter-list"></i> Filter
            </button>

            <a href="{{ route('director.fuel-cards.history') }}" class="btn-clear-filter" title="Clear All">
                <i class="zmdi zmdi-close"></i>
            </a>
        </form>
    </div>

    <!-- Export Buttons Area -->
    <div class="d-flex align-items-center mb-4" style="position: relative; z-index: 1050;">
        <div class="btn-group">
            <button type="button" class="btn btn-warning btn-round dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="color: #fff; font-weight: bold;">
                <i class="zmdi zmdi-download"></i> EXPORT OPTIONS
            </button>
            <div class="dropdown-menu">
                <a class="dropdown-item" href="{{ route('director.fuel-cards.export', ['type' => 'excel'] + request()->all()) }}">
                    <i class="zmdi zmdi-file-text mr-2"></i> Excel
                </a>
                <a class="dropdown-item" href="{{ route('director.fuel-cards.export', ['type' => 'csv'] + request()->all()) }}">
                    <i class="zmdi zmdi-format-valign-bottom mr-2"></i> CSV
                </a>
                <a class="dropdown-item" href="{{ route('director.fuel-cards.export', ['type' => 'pdf'] + request()->all()) }}">
                    <i class="zmdi zmdi-collection-pdf mr-2 text-danger"></i> PDF
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="#" onclick="window.print(); return false;">
                    <i class="zmdi zmdi-print mr-2 text-success"></i> Print View
                </a>
            </div>
        </div>
    </div>

    <!-- Requests Table -->
    <div class="table-responsive-minimal">
        <table class="table-minimal">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('message.code') }}</th>
                    <th>{{ __('message.company_name') }}</th>
                    <th>{{ __('message.card_amount') }}</th>
                    <th>{{ __('message.created_by') }}</th>
                    <th>{{ __('message.status') }}</th>
                    <th>{{ __('message.created_date') }}</th>
                    <th>{{ __('message.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $request)
                <tr>
                    <td style="font-weight: 700; color: var(--emp-text-muted);">{{ $loop->iteration }}</td>
                    <td>
                        <span style="font-weight: 600; color: #0f172a; background: #f1f5f9; padding: 4px 8px; border-radius: 4px;">{{ $request->code }}</span>
                    </td>
                    <td>{{ $request->company_name ?? 'N/A' }}</td>
                    <td>
                        <strong style="color: #0f172a;">{{ number_format($request->card_amount, 2) }}</strong> {{ __('message.birr') }}
                    </td>
                    <td>{{ $request->admin->name ?? 'N/A' }}</td>
                    <td>
                        @if($request->status === 'approved')
                            <span class="badge-status status-approved">{{ __('message.approved') }}</span>
                        @else
                            <span class="badge-status status-rejected">{{ __('message.rejected') }}</span>
                        @endif
                    </td>
                    <td>{{ $request->created_at->format('d M Y') }}</td>
                    <td>
                        <div class="action-group">
                            <a href="{{ route('director.fuel-cards.show', $request->id) }}" class="btn-action btn-view" title="{{ __('message.view') }}">
                                <i class="zmdi zmdi-eye"></i>
                            </a>
                            <a href="{{ route('director.fuel-cards.pdf', $request->id) }}" class="btn-action btn-pdf" title="PDF">
                                <i class="zmdi zmdi-file-text"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 50px;">
                        <i class="zmdi zmdi-inbox" style="font-size: 48px; color: #cbd5e1; display: block; margin-bottom: 10px;"></i>
                        <p style="color: var(--emp-text-muted);">{{ __('message.no_records') }}</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div style="margin-top: 25px;">
        {{ $requests->links() }}
    </div>

</div>
@endsection

@section('javascript')
<script src="/Smart/Admin/assets/bundles/datatablescripts.bundle.js"></script>
<script src="/Smart/Admin/assets/plugins/jquery-datatable/buttons/dataTables.buttons.min.js"></script>
<script src="/Smart/Admin/assets/plugins/jquery-datatable/buttons/buttons.bootstrap4.min.js"></script>
<script src="/Smart/Admin/assets/plugins/jquery-datatable/buttons/buttons.colVis.min.js"></script>
<script src="/Smart/Admin/assets/plugins/jquery-datatable/buttons/buttons.flash.min.js"></script>
<script src="/Smart/Admin/assets/plugins/jquery-datatable/buttons/buttons.html5.min.js"></script>
<script src="/Smart/Admin/assets/plugins/jquery-datatable/buttons/buttons.print.min.js"></script>
<script src="/Smart/Admin/assets/plugins/jquery-datatable/buttons/buttons.print.min.js"></script>
<script src="/Smart/Admin/assets/js/pages/tables/jquery-datatable.js"></script>
@endsection
