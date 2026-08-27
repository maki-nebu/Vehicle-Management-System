@extends('layouts.director')

@section('title', 'Vehicle Assignments')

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

    /* Filter Bar Minimal */
    .filter-bar-minimal {
        background: #fff;
        padding: 20px;
        border-radius: 16px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        margin-bottom: 25px;
        border: 1px solid #f1f5f9;
        display: none; /* Hidden for assignments page as it is specifically for pending */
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
        background: #000 !important;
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
        cursor: pointer !important;
    }
    
    .btn-accept {
        background: linear-gradient(135deg, #0f172a, #334155);
        color: #fff;
        border: none;
        width: auto;
        padding: 0 15px;
        gap: 8px;
        font-weight: 600;
        font-size: 13px;
    }
    
    .btn-accept:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.2);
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
                <h2>{{ __('message.vehicle_assignments') }}</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('director.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('message.assignments') }}</li>
                </ul>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12 text-right">
                <a href="{{ route('director.history') }}" class="btn btn-outline-dark btn-round px-4">
                    <i class="zmdi zmdi-time-restore mr-2"></i> {{ __('message.history') }}
                </a>
            </div>
        </div>
    </div>

    <!-- Export Actions -->
    <div class="export-actions">
        <a href="{{ route('director.assignments.export', ['type' => 'excel']) }}" class="btn-export">
            <i class="zmdi zmdi-file-text"></i> EXCEL
        </a>
        <a href="{{ route('director.assignments.export', ['type' => 'csv']) }}" class="btn-export">
            <i class="zmdi zmdi-format-valign-bottom"></i> CSV
        </a>
        <a href="{{ route('director.assignments.export', ['type' => 'pdf']) }}" class="btn-export">
            <i class="zmdi zmdi-collection-pdf"></i> PDF
        </a>
        <a href="{{ route('director.assignments.export', ['type' => 'html']) }}" class="btn-export">
            <i class="zmdi zmdi-code"></i> HTML
        </a>
    </div>

    <!-- Requests Table -->
    <div class="table-responsive-minimal">
        <table class="table-minimal">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Vehicle</th>
                    <th>Driver</th>
                    <th>Route</th>
                    <th>Date & Time</th>
                    <th>Purpose</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendingAssignments as $index => $assignment)
                <tr>
                    <td style="font-weight: 700; color: var(--emp-text-muted);">{{ $pendingAssignments->firstItem() + $index }}</td>
                    <td>
                        <div style="font-weight: 600; color: #0f172a;">{{ $assignment->vehicle->name ?? 'N/A' }}</div>
                        <div style="font-size: 11px; padding: 2px 8px; background: #f1f5f9; border-radius: 4px; display: inline-block; margin-top: 4px;">{{ $assignment->vehicle->plate_number ?? 'N/A' }}</div>
                    </td>
                    <td>
                        <div style="font-weight: 600;">{{ $assignment->driver->name ?? 'N/A' }}</div>
                    </td>
                    <td>
                        <div style="font-weight: 600;">{{ $assignment->destination ?? 'N/A' }}</div>
                        <div style="font-size: 12px; color: var(--emp-text-muted);">
                            <i class="zmdi zmdi-long-arrow-right"></i> From: {{ $assignment->start_location ?? 'Not specified' }}
                        </div>
                    </td>
                    <td>
                        <div style="font-weight: 600;">
                            @if($assignment->calendar_mode == 'ec' && $assignment->start_at_ec)
                                {{ $assignment->start_at_ec }} (EC)
                            @else
                                {{ $assignment->start_at ? \Carbon\Carbon::parse($assignment->start_at)->format('M d, Y') : 'N/A' }}
                            @endif
                        </div>
                        <div style="font-size: 12px; color: var(--emp-text-muted);">
                            {{ $assignment->start_at ? \Carbon\Carbon::parse($assignment->start_at)->format('h:i A') : '' }}
                        </div>
                    </td>
                    <td>
                        <span style="background: #fffbeb; color: #d97706; padding: 4px 10px; border-radius: 6px; font-size: 13px; font-weight: 600;">
                            {{ Str::limit($assignment->purpose ?? 'N/A', 30) }}
                        </span>
                    </td>
                    <td>
                        <form action="{{ route('director.accept', $assignment->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-action btn-accept">
                                <i class="zmdi zmdi-check"></i> {{ __('message.accept') }}
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 50px;">
                        <i class="zmdi zmdi-inbox" style="font-size: 48px; color: #cbd5e1; display: block; margin-bottom: 10px;"></i>
                        <p style="color: var(--emp-text-muted);">{{ __('message.no_pending_assignments') ?? 'No pending assignments' }}</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div style="margin-top: 25px;">
        {{ $pendingAssignments->links() }}
    </div>

</div>
@endsection
