@extends('layouts.director')

@section('title', __('message.reports'))

@section('content')
    <div class="block-header no-print">
        <div class="row align-items-center">
            <div class="col-md-6 col-sm-12">
                <h2 class="mb-0 font-weight-bold" style="color: #1a1a1a; font-size: 24px;">{{ __('message.reports') }}</h2>
                <ul class="breadcrumb" style="background: transparent; padding: 0; margin-top: 5px;">
                    <li class="breadcrumb-item"><a href="{{ route('director.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('message.reports') }}</li>
                </ul>
            </div>
            <div class="col-md-6 col-sm-12">
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <!-- Filter Bar (No Print) -->
        <div class="filter-card no-print mb-4">
            <form action="{{ route('director.reports') }}" method="GET" class="d-flex w-100 align-items-end gap-3" style="flex-wrap: wrap;">
                <div class="filter-field">
                    <label>{{ __('message.date_from') ?? 'Date From' }}</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="filter-control">
                </div>
                
                <div class="filter-field">
                    <label>{{ __('message.date_to') ?? 'Date To' }}</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="filter-control">
                </div>

                <div class="filter-field">
                    <label>{{ __('message.status') ?? 'Status' }}</label>
                    <select name="status" class="filter-control">
                        <option value="">{{ __('message.all_statuses') ?? 'All Statuses' }}</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ __('message.pending') ?? 'Pending' }}</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>{{ __('message.approved') ?? 'Approved' }}</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>{{ __('message.completed') ?? 'Completed' }}</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>{{ __('message.rejected') ?? 'Rejected' }}</option>
                    </select>
                </div>

                <button type="submit" class="btn-filter">
                    <i class="zmdi zmdi-filter-list"></i> {{ __('message.filter') }}
                </button>

                <a href="{{ route('director.reports') }}" class="btn-clear-filter" title="Clear All">
                    <i class="zmdi zmdi-close"></i>
                </a>
                
                <div class="ml-auto d-flex gap-2">
                    <a href="{{ route('director.reports.export', array_merge(request()->query(), ['type' => 'csv'])) }}" class="btn btn-outline-success btn-round">
                        <i class="zmdi zmdi-file-text"></i> CSV
                    </a>
                    <button type="button" onclick="window.print()" class="btn btn-outline-primary btn-round">
                        <i class="zmdi zmdi-print"></i> Print
                    </button>
                </div>
            </form>
        </div>

        <div class="row clearfix justify-content-center">
            <div class="col-lg-10 col-md-12">
                
                <!-- Paper Format Container -->
                <div class="paper-sheet" id="print-area">
                    
                    <!-- Report Header -->
                    <div class="report-header text-dark">
                        <div class="logo-area">
                            <h1 class="company-name" style="color: #000;">{{ __('message.vehicle_management_system') }}</h1>
                            <p class="department-name" style="color: #333;">{{ __('message.director_office_report') ?? 'Director Office' }}</p>
                        </div>
                        <div class="report-meta">
                            <h2 style="color: #000;">{{ __('message.vehicle_assignment_report') ?? 'Vehicle Assignment Report' }}</h2>
                            <p>{{ __('message.generated_on') }}: {{ date('F d, Y') }}</p>
                            <p>{{ __('message.generated_by') }}: {{ Auth::guard('director')->user()->director_name }}</p>
                        </div>
                    </div>

                    <hr class="header-divider" style="border-top: 2px solid #000;">

                    <!-- Summary Statistics Section -->
                    <div class="report-summary mb-4">
                        <h4 class="summary-title" style="color: #000; border-bottom: 1px solid #000;">{{ __('message.director_summary') ?? 'Director Summary' }}</h4>
                        <table class="summary-table">
                            <tbody>
                                <tr>
                                    <td class="label">{{ __('message.total_assignments') }}:</td>
                                    <td class="value">{{ $stats['total_assignments'] }}</td>
                                    <td class="label">{{ __('message.completed_trips') }}:</td>
                                    <td class="value">{{ $stats['total_completed'] }}</td>
                                </tr>
                                <tr>
                                    <td class="label">{{ __('message.accepted') }}:</td>
                                    <td class="value text-success">{{ $stats['total_accepted'] }}</td>
                                    <td class="label">{{ __('message.pending') }}:</td>
                                    <td class="value text-warning">{{ $stats['total_pending'] }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="section-title mt-4 mb-2" style="color: #000; border-bottom: 2px solid #000;">{{ __('message.assignment_details') ?? 'Assignment Details' }}</div>

                    <!-- Report Body -->
                    <div class="report-body">
                        <table class="report-table">
                            <thead>
                                <tr style="border-bottom: 2px solid #000;">
                                    <th style="color: #000;">{{ __('message.id') }}</th>
                                    <th style="color: #000;">{{ __('message.vehicle') }}</th>
                                    <th style="color: #000;">{{ __('message.driver') }}</th>
                                    <th style="color: #000;">{{ __('message.destination') }}</th>
                                    <th style="color: #000;">{{ __('message.date') }}</th>
                                    <th style="color: #000;">{{ __('message.status') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($requests as $request)
                                <tr style="border-bottom: 1px solid #eee;">
                                    <td class="col-id">#{{ $request->id }}</td>
                                    <td>{{ $request->vehicle->name ?? 'N/A' }} ({{ $request->vehicle->plate_number ?? 'N/A' }})</td>
                                    <td>{{ $request->driver->name ?? 'N/A' }}</td>
                                    <td>{{ $request->destination }}</td>
                                    <td class="col-date">
                                        {{ $request->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="col-status">
                                        @if($request->status == 'completed')
                                            <span class="status-text success">{{ __('message.completed') }}</span>
                                        @elseif($request->status == 'rejected')
                                            <span class="status-text danger">{{ __('message.rejected') }}</span>
                                        @else
                                            <span class="status-text warning">{{ ucfirst($request->status) }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">{{ __('message.no_data_found') }}</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Report Footer -->
                    <div class="report-footer" style="color: #666; border-top: 1px solid #ccc;">
                        <div class="page-number">{{ __('message.official_document_director') ?? 'Official Director Document' }}</div>
                        <div class="signature-area mt-4" style="text-align: right;">
                            <p style="margin-bottom: 40px;">{{ __('message.authorized_signature') ?? 'Authorized Signature' }}</p>
                            <div style="border-top: 1px solid #000; display: inline-block; width: 200px;"></div>
                        </div>
                    </div>

                </div>
                <!-- End Paper Sheet -->

            </div>
        </div>
    </div>

<style>
/* Reuse Department Head Styles but ensure visibility for light/print */
.paper-sheet {
    background: #ffffff;
    width: 100%;
    min-height: 297mm;
    margin: 0 auto 30px auto;
    padding: 20mm;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    position: relative;
    border-radius: 8px;
    color: #000 !important;
}

.paper-sheet * {
    color: #000 !important;
}

.report-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 20px;
}

.company-name {
    font-size: 24px;
    font-weight: 700;
    margin: 0;
    text-transform: uppercase;
}

.report-meta {
    text-align: right;
}

.report-meta h2 {
    font-size: 18px;
    font-weight: 600;
    margin: 0 0 10px;
}

.report-table {
    width: 100%;
    border-collapse: collapse;
}

.report-table th {
    text-align: left;
    background: #f8f9fa;
    font-weight: 700;
    text-transform: uppercase;
    font-size: 12px;
    padding: 10px 15px;
}

.report-table td {
    padding: 12px 15px;
    font-size: 14px;
    vertical-align: top;
}

.status-text {
    font-weight: bold;
    font-size: 12px;
    text-transform: uppercase;
}

.status-text.success { color: #2e7d32 !important; }
.status-text.danger { color: #c62828 !important; }
.status-text.warning { color: #f57f17 !important; }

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

.filter-field {
    flex: 1;
    min-width: 0;
}

.filter-field label {
    font-size: 11px;
    font-weight: 800;
    color: #64748b;
    text-transform: uppercase;
    margin-bottom: 10px;
    display: block;
    letter-spacing: 0.5px;
}

.filter-control {
    width: 100%;
    height: 48px;
    padding: 10px 18px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    font-size: 14px;
    color: #1e293b;
    background-color: #fff;
    transition: all 0.2s;
}

.btn-filter {
    height: 48px;
    padding: 0 30px;
    border-radius: 12px;
    background: linear-gradient(135deg, #facc15 0%, #f59e0b 100%);
    color: #0f172a !important;
    font-weight: 800;
    font-size: 14px;
    border: none;
    display: flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2);
    transition: all 0.3s;
    cursor: pointer;
}

.btn-clear-filter {
    height: 48px;
    width: 48px;
    border-radius: 12px;
    background: #8e8e93;
    color: #fff !important;
    display: flex;
    align-items: center;
    justify-content: center;
    border: none;
    transition: all 0.2s;
    text-decoration: none !important;
}

.summary-table {
    width: 100%;
    margin-bottom: 15px;
}

.summary-table td {
    padding: 5px 10px;
    font-size: 14px;
}

.summary-table .label {
    font-weight: 600;
    width: 150px;
}

.summary-table .value {
    font-weight: 600;
}

/* Print Styles */
@media print {
    body * { visibility: hidden; }
    #print-area, #print-area * { visibility: visible; }
    #print-area { position: absolute; left: 0; top: 0; width: 100%; margin: 0; padding: 15mm; box-shadow: none; border: none; }
    .no-print { display: none !important; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Quick Search Filter (Client-side)
    const filterInput = document.getElementById('page-quick-filter');
    if (filterInput) {
        filterInput.addEventListener('keyup', function() {
            const value = this.value.toLowerCase();
            const tableRows = document.querySelectorAll('.report-table tbody tr');
            
            tableRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.indexOf(value) > -1 ? '' : 'none';
            });
        });
    }
});
</script>
@endsection
