@extends('layouts.super')

@section('title', 'System Report Preview')

@section('content')
    <div class="block-header no-print">
        <div class="row align-items-center">
            <div class="col-md-6 col-sm-12">
                <h2 class="mb-0 font-weight-bold" style="color: #1a1a1a; font-size: 24px;">System Report Preview</h2>
                <ul class="breadcrumb" style="background: transparent; padding: 0; margin-top: 5px;">
                    <li class="breadcrumb-item"><a href="{{ route('super_admin.dashboard') }}"><i class="zmdi zmdi-home"></i> Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('super_admin.reports.index') }}">Reports</a></li>
                    <li class="breadcrumb-item active">Preview</li>
                </ul>
            </div>
            <div class="col-md-6 col-sm-12 text-right">
                <button type="button" onclick="window.print()" class="btn btn-outline-primary btn-round mr-2">
                    <i class="zmdi zmdi-print"></i> Print
                </button>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <form action="{{ route('super_admin.reports.store') }}" method="POST">
            @csrf
            <input type="hidden" name="reference_no" value="{{ $reference_no }}">
            <input type="hidden" name="start_date" value="{{ $start }}">
            <input type="hidden" name="end_date" value="{{ $end }}">
            <input type="hidden" name="filters" value="{{ json_encode($filters) }}">
            <input type="hidden" name="stats" value="{{ json_encode($stats) }}">
            <input type="hidden" name="report_type" value="{{ $type }}">

            <div class="row justify-content-center">
                <div class="col-lg-10 col-md-12">
                    
                    <!-- Paper Format Container -->
                    <div class="paper-sheet shadow-lg" id="print-area" style="background: #fff; padding: 20mm; border-radius: 8px; position: relative; min-height: 297mm; color: #000 !important;">
                        
                        <!-- Report Header -->
                        <div class="report-header d-flex justify-content-between mb-4">
                            <div class="logo-area">
                                <h1 class="company-name" style="font-size: 24px; font-weight: 700; text-transform: uppercase;">Vehicle Management System</h1>
                                <p class="department-name" style="font-size: 16px; color: #333;">System Authority</p>
                            </div>
                            <div class="report-meta text-right">
                                <h2 style="font-size: 18px; font-weight: 600; margin-bottom: 5px;">Global System Report</h2>
                                <p style="margin: 0;">Generated On: {{ date('F d, Y') }}</p>
                                <p style="margin: 0;">Reference: #{{ $reference_no }}</p>
                                <p style="margin: 0;">Period: {{ ($start && $end) ? $start . ' - ' . $end : 'All Time' }}</p>
                            </div>
                        </div>

                        <hr style="border-top: 2px solid #000; margin-bottom: 30px;">

                        <!-- Summary Statistics -->
                        <div class="report-summary mb-5">
                            <h4 class="summary-title" style="font-weight: 700; border-bottom: 1px solid #000; padding-bottom: 5px; margin-bottom: 15px;">Executive Summary</h4>
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-sm no-border">
                                        <tr>
                                            <td class="font-weight-bold" style="width: 200px;">Total Requests Logged:</td>
                                            <td>{{ $stats['total_requests'] ?? 0 }}</td>
                                        </tr>
                                        <tr>
                                            <td class="font-weight-bold">Completed Trips:</td>
                                            <td>{{ $stats['total_completed'] ?? 0 }}</td>
                                        </tr>
                                        <tr>
                                            <td class="font-weight-bold">Pending Requests:</td>
                                            <td>{{ $stats['total_pending'] ?? 0 }}</td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-sm no-border">
                                        <tr>
                                            <td class="font-weight-bold" style="width: 200px;">Total Bureaus Registered:</td>
                                            <td class="text-primary">{{ $stats['total_bureaus'] ?? 0 }}</td>
                                        </tr>
                                        <tr>
                                            <td class="font-weight-bold">Total Vehicles Monitored:</td>
                                            <td class="text-success">{{ $stats['total_vehicles'] ?? 0 }}</td>
                                        </tr>
                                        <tr>
                                            <td class="font-weight-bold">Total Active Drivers:</td>
                                            <td class="text-info">{{ $stats['total_drivers'] ?? 0 }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Data Table -->
                        <div class="section-title mb-3" style="font-weight: 700; border-bottom: 2px solid #000; padding-bottom: 5px;">Detailed System Requests</div>
                        <table class="table table-bordered report-table" style="width: 100%; border-collapse: collapse;">
                            <thead class="bg-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Bureau / Company</th>
                                    <th>Passenger</th>
                                    <th>Vehicle</th>
                                    <th>Driver</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($results as $res)
                                    <tr>
                                        <td>#{{ $res->id }}</td>
                                        <td>{{ $res->company_name ?? 'N/A' }}</td>
                                        <td>{{ $res->employee->name ?? 'N/A' }}</td>
                                        <td>{{ $res->vehicle->name ?? 'N/A' }}</td>
                                        <td>{{ $res->driver->name ?? 'N/A' }}</td>
                                        <td>{{ $res->created_at->format('Y-m-d') }}</td>
                                        <td>{{ ucfirst($res->status) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No system records found for the selected criteria.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <!-- Remarks Section (Input) -->
                        <div class="remarks-section mt-5 no-print">
                            <h4 style="font-size: 16px; font-weight: 700; border-bottom: 1px solid #ddd; padding-bottom: 5px;">Super Admin Remarks</h4>
                            <div class="form-group">
                                <textarea name="admin_remarks" class="form-control" rows="4" placeholder="Enter findings, anomalies, or directives based on this report..."></textarea>
                            </div>
                        </div>

                        <!-- Signatures -->
                        <div class="report-footer mt-5 pt-5">
                            <div class="row">
                                <div class="col-md-6 text-center">
                                    <p style="margin-bottom: 60px;">__________________________</p>
                                    <p class="font-weight-bold">{{ Auth::guard('super_admin')->user()->name }}</p>
                                    <p class="small">System Super Admin</p>
                                </div>
                                <div class="col-md-6 text-center">
                                    <p style="margin-bottom: 60px;">__________________________</p>
                                    <p class="font-weight-bold">VMS Central Authority</p>
                                    <p class="small">Seal / Approval</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Final Action Buttons -->
                    <div class="row mt-4 mb-5 no-print">
                        <div class="col-12 text-center">
                            <a href="{{ route('super_admin.reports.create') }}" class="btn btn-outline-secondary btn-round btn-lg px-4 mr-2">
                                <i class="zmdi zmdi-arrow-left"></i> Back
                            </a>
                            <button type="submit" class="btn btn-primary btn-round btn-lg shadow-lg px-5">
                                <i class="zmdi zmdi-cloud-upload mr-2"></i> Save & Archive Report
                            </button>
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
        .paper-sheet { border: none !important; }
    }
    .paper-sheet * { color: #000 !important; }
    .table-bordered td, .table-bordered th { border: 1px solid #000 !important; }
    </style>
@endsection
