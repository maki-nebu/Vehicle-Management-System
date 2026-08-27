@extends('layouts.driver')

@section('title', __('message.reports'))

@section('content')
    <div class="block-header no-print">
        <div class="row align-items-center">
            <div class="col-md-6 col-sm-12">
                <h2 class="mb-0 font-weight-bold" style="color: #1a1a1a; font-size: 24px;">{{ __('message.reports') }}</h2>
                <ul class="breadcrumb" style="background: transparent; padding: 0; margin-top: 5px;">
                    <li class="breadcrumb-item"><a href="{{ route('driver.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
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
            <form action="{{ route('driver.reports') }}" method="GET" class="d-flex w-100 align-items-end gap-3" style="flex-wrap: wrap;">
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
                    <select name="trip_status" class="filter-control">
                        <option value="">{{ __('message.all_statuses') ?? 'All Statuses' }}</option>
                        <option value="started" {{ request('trip_status') == 'started' ? 'selected' : '' }}>{{ __('message.started') ?? 'Started' }}</option>
                        <option value="completed" {{ request('trip_status') == 'completed' ? 'selected' : '' }}>{{ __('message.completed') ?? 'Completed' }}</option>
                    </select>
                </div>

                <button type="submit" class="btn-filter">
                    <i class="zmdi zmdi-filter-list"></i> {{ __('message.filter') }}
                </button>

                <a href="{{ route('driver.reports') }}" class="btn-clear-filter" title="Clear All">
                    <i class="zmdi zmdi-close"></i>
                </a>
                
                <div class="ml-auto d-flex gap-2">
                    <a href="{{ route('driver.trips.export', array_merge(request()->query(), ['type' => 'csv'])) }}" class="btn btn-outline-success btn-round">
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
                    <div class="report-header">
                        <div class="logo-area">
                            <h1 class="company-name" style="color: #000;">{{ __('message.vehicle_management_system') }}</h1>
                            <p class="department-name" style="color: #333;">{{ __('message.driver_personal_report') ?? 'Driver Log Report' }}</p>
                        </div>
                        <div class="report-meta">
                            <h2 style="color: #000;">{{ __('message.mission_and_trips_summary') ?? 'Mission Summary' }}</h2>
                            <p>{{ __('message.generated_on') }}: {{ date('F d, Y') }}</p>
                            <p>{{ __('message.generated_by') }}: {{ Auth::guard('driver')->user()->name }}</p>
                        </div>
                    </div>

                    <hr class="header-divider" style="border-top: 2px solid #000;">

                    <!-- Summary Statistics Section -->
                    <div class="report-summary mb-4">
                        <h4 class="summary-title" style="color: #000; border-bottom: 1px solid #000;">{{ __('message.driver_summary') ?? 'Driver Summary' }}</h4>
                        <table class="summary-table">
                            <tbody>
                                <tr>
                                    <td class="label">{{ __('message.total_trips') }}:</td>
                                    <td class="value">{{ $stats['total_trips'] }}</td>
                                    <td class="label">{{ __('message.completed_trips') }}:</td>
                                    <td class="value text-success">{{ $stats['completed'] }}</td>
                                </tr>
                                <tr>
                                    <td class="label">{{ __('message.total_fuel_used') ?? 'Total Fuel Consumed' }}:</td>
                                    <td class="value">{{ $stats['total_fuel'] }} L</td>
                                    <td class="label">{{ __('message.filtered_missions') ?? 'Filtered Missions' }}:</td>
                                    <td class="value">{{ $stats['filtered_count'] }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="section-title mt-4 mb-2" style="color: #000; border-bottom: 2px solid #000;">{{ __('message.trip_details') ?? 'Trip Details' }}</div>

                    <!-- Report Body -->
                    <div class="report-body">
                        <table class="report-table">
                            <thead>
                                <tr style="border-bottom: 2px solid #000;">
                                    <th style="color: #000;">{{ __('message.id') }}</th>
                                    <th style="color: #000;">{{ __('message.vehicle') }}</th>
                                    <th style="color: #000;">{{ __('message.mission') }}</th>
                                    <th style="color: #000;">{{ __('message.duration') }}</th>
                                    <th style="color: #000;">{{ __('message.date') }}</th>
                                    <th style="color: #000;">{{ __('message.status') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($trips as $trip)
                                <tr style="border-bottom: 1px solid #eee;">
                                    <td class="col-id">#{{ $trip->id }}</td>
                                    <td>{{ $trip->vehicle->name ?? 'N/A' }}</td>
                                    <td>
                                        <div class="route-line">{{ $trip->destination }}</div>
                                        <div class="route-line small">{{ __('message.purpose') }}: {{ Str::limit($trip->purpose, 30) }}</div>
                                    </td>
                                    <td>
                                        @if($trip->trip_start_time && $trip->trip_end_time)
                                            @php
                                                $s = \Carbon\Carbon::parse($trip->trip_start_time);
                                                $e = \Carbon\Carbon::parse($trip->trip_end_time);
                                                $duration = $e->diffInHours($s) . 'h ' . ($e->diffInMinutes($s) % 60) . 'm';
                                            @endphp
                                            {{ $duration }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="col-date">
                                        {{ $trip->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="col-status">
                                        @if($trip->trip_status == 'completed' || $trip->trip_status == 'finished')
                                            <span class="status-text success">{{ __('message.completed') }}</span>
                                        @elseif($trip->trip_status == 'started')
                                            <span class="status-text warning">{{ __('message.started') }}</span>
                                        @else
                                            <span class="status-text warning">{{ ucfirst($trip->trip_status ?? 'Pending') }}</span>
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
                        <div class="page-number">{{ __('message.driver_log_certification') ?? 'Certified Driver Log' }}</div>
                        <div class="signature-area mt-4" style="text-align: right;">
                            <p style="margin-bottom: 40px;">{{ __('message.driver_signature') ?? 'Driver Signature' }}</p>
                            <div style="border-top: 1px solid #000; display: inline-block; width: 200px;"></div>
                        </div>
                    </div>

                </div>
                <!-- End Paper Sheet -->

            </div>
        </div>
    </div>

<style>
/* Shared Premium Styles */
.paper-sheet {
    background: #ffffff;
    width: 100%;
    min-height: 297mm;
    margin: 0 auto 30px auto;
    padding: 20mm;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    position: relative;
    border-radius: 8px;
}

.paper-sheet * {
    color: #000 !important;
}

.report-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 20px;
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
}

.filter-control {
    width: 100%;
    height: 48px;
    padding: 10px 18px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    font-size: 14px;
}

.btn-filter {
    height: 48px;
    padding: 0 30px;
    border-radius: 12px;
    background: linear-gradient(135deg, #48bb78 0%, #38a169 100%); /* Green for Driver */
    color: #fff !important;
    font-weight: 800;
    font-size: 14px;
    border: none;
    box-shadow: 0 4px 12px rgba(72, 187, 120, 0.2);
}

/* Print Styles */
@media print {
    body * { visibility: hidden; }
    #print-area, #print-area * { visibility: visible; }
    #print-area { position: absolute; left: 0; top: 0; width: 100%; margin: 0; padding: 15mm; box-shadow: none; border: none; }
    .no-print { display: none !important; }
}
</style>
@endsection
