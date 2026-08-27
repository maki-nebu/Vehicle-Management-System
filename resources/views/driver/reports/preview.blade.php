@extends('layouts.driver')

@section('title', 'Driver Report Preview')

@section('content')
    <div class="block-header no-print">
        <div class="row align-items-center">
            <div class="col-md-6 col-sm-12">
                <h2 class="mb-0 font-weight-bold" style="color: #1a1a1a; font-size: 24px;">Driver Report Preview</h2>
                <ul class="breadcrumb" style="background: transparent; padding: 0; margin-top: 5px;">
                    <li class="breadcrumb-item"><a href="{{ route('driver.dashboard') }}"><i class="zmdi zmdi-home"></i> Home</a></li>
                    <li class="breadcrumb-item active">Preview</li>
                </ul>
            </div>
            <div class="col-md-6 text-right">
                <button type="button" onclick="window.print()" class="btn btn-outline-dark btn-round mr-2"><i class="zmdi zmdi-print"></i> Print</button>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <form action="{{ route('driver.reports.store') }}" method="POST">
            @csrf
            <input type="hidden" name="reference_no" value="{{ $reference_no }}">
            <input type="hidden" name="start_date" value="{{ $start }}">
            <input type="hidden" name="end_date" value="{{ $end }}">
            <input type="hidden" name="filters" value="{{ json_encode($filters) }}">
            <input type="hidden" name="stats" value="{{ json_encode($stats) }}">
            <input type="hidden" name="report_type" value="{{ $type }}">

            <div class="row justify-content-center">
                <div class="col-lg-10 col-md-12">
                    <div class="paper-sheet shadow-lg" id="print-area" style="background: #fff; padding: 20mm; border-radius: 8px; position: relative; min-height: 297mm; color: #000 !important;">
                        <div class="report-header d-flex justify-content-between mb-4">
                            <div class="logo-area">
                                <h1 class="company-name" style="font-size: 24px; font-weight: 700; text-transform: uppercase;">{{ __('message.vehicle_management_system') }}</h1>
                                <p class="department-name" style="font-size: 16px; color: #333;">Personal Driver Performance Log</p>
                            </div>
                            <div class="report-meta text-right">
                                <h2 style="font-size: 18px; font-weight: 600; margin-bottom: 5px;">Performance Report</h2>
                                <p style="margin: 0;">Driver: {{ Auth::guard('driver')->user()->name }}</p>
                                <p style="margin: 0;">Ref: #{{ $reference_no }}</p>
                                <p style="margin: 0;">Period: {{ ($start && $end) ? $start . ' - ' . $end : 'All Time' }}</p>
                            </div>
                        </div>

                        <hr style="border-top: 2px solid #000; margin-bottom: 30px;">

                        <div class="report-summary mb-5">
                            <h4 class="summary-title" style="font-weight: 700; border-bottom: 1px solid #000; padding-bottom: 5px; margin-bottom: 15px;">Executive Summary</h4>
                            <div class="row">
                                <div class="col-4 text-center border-right">
                                    <h5 class="mb-0">{{ $stats['total_trips'] }}</h5>
                                    <p class="small text-muted text-uppercase">Total Trips</p>
                                </div>
                                <div class="col-4 text-center border-right">
                                    <h5 class="mb-0">{{ $stats['completed'] }}</h5>
                                    <p class="small text-muted text-uppercase">Completed</p>
                                </div>
                                <div class="col-4 text-center">
                                    <h5 class="mb-0">{{ number_format($stats['total_fuel'], 2) }} L</h5>
                                    <p class="small text-muted text-uppercase">Fuel Consumed</p>
                                </div>
                            </div>
                        </div>

                        <div class="section-title mb-3" style="font-weight: 700; border-bottom: 2px solid #000;">Trip Log History</div>
                        <table class="table table-bordered report-table" style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr class="bg-light">
                                    <th>Trip ID</th>
                                    <th>Vehicle</th>
                                    <th>Plate</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($trips as $trip)
                                    <tr>
                                        <td>#{{ $trip->id }}</td>
                                        <td>{{ $trip->vehicle->name ?? 'N/A' }}</td>
                                        <td>{{ $trip->vehicle->plate_number ?? 'N/A' }}</td>
                                        <td>{{ $trip->start_at ? $trip->start_at->format('Y-m-d') : 'N/A' }}</td>
                                        <td>{{ $trip->trip_status == 'finished' ? 'Completed' : ucfirst($trip->trip_status) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center">No trips found for this period.</td></tr>
                                @endforelse
                            </tbody>
                        </table>

                        <div class="remarks-section mt-5 no-print">
                            <h4 style="font-size: 16px; font-weight: 700; border-bottom: 1px solid #ddd; padding-bottom: 5px;">Driver's Personal Remarks</h4>
                            <div class="form-group">
                                <textarea name="admin_remarks" class="form-control border-dark" rows="3" placeholder="Enter any personal notes or issues encountered during this period..."></textarea>
                            </div>
                        </div>

                        <div class="report-footer mt-5 pt-5">
                            <div class="row text-center">
                                <div class="col-md-6 offset-md-3">
                                    <p style="margin-bottom: 60px;">__________________________</p>
                                    <p class="font-weight-bold">{{ Auth::guard('driver')->user()->name }}</p>
                                    <p class="small">Fleet Driver Signature</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4 mb-5 no-print">
                        <div class="col-12 text-center">
                            <a href="{{ route('driver.reports.create') }}" class="btn btn-outline-secondary btn-round mr-2">Back</a>
                            <button type="submit" class="btn btn-dark btn-round btn-lg shadow-lg px-5">Save Performance Log</button>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>

    <style>
    @media print {
        body * { visibility: hidden; }
        #print-area, #print-area * { visibility: visible; }
        #print-area { position: absolute; left: 0; top: 0; width: 100%; margin: 0; padding: 10mm; box-shadow: none !important; }
        .no-print { display: none !important; }
    }
    .paper-sheet * { color: #000 !important; }
    </style>
@endsection
