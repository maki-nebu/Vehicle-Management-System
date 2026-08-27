@extends('layouts.employee')

@section('title', 'Request Report Preview')

@section('content')
    <div class="block-header no-print">
        <div class="row align-items-center">
            <div class="col-md-6 col-sm-12">
                <h2 class="mb-0 font-weight-bold" style="color: #1a1a1a; font-size: 24px;">Report Preview</h2>
                <ul class="breadcrumb" style="background: transparent; padding: 0; margin-top: 5px;">
                    <li class="breadcrumb-item"><a href="{{ route('employee.dashboard') }}"><i class="zmdi zmdi-home"></i> Home</a></li>
                    <li class="breadcrumb-item active">Preview</li>
                </ul>
            </div>
            <div class="col-md-6 text-right">
                <button type="button" onclick="window.print()" class="btn btn-outline-dark btn-round mr-2"><i class="zmdi zmdi-print"></i> Print</button>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <form action="{{ route('employee.reports.store') }}" method="POST">
            @csrf
            <input type="hidden" name="reference_no" value="{{ $reference_no }}">
            <input type="hidden" name="start_date" value="{{ $start }}">
            <input type="hidden" name="end_date" value="{{ $end }}">
            <input type="hidden" name="filters" value="{{ json_encode($filters) }}">
            <input type="hidden" name="stats" value="{{ json_encode($stats) }}">
            <input type="hidden" name="report_type" value="{{ $type }}">

            <div class="row justify-content-center">
                <div class="col-lg-10 col-md-12">
                    <div class="paper-sheet shadow-lg" id="print-area" style="background: #fff; padding: 20mm; border-radius: 4px; position: relative; min-height: 297mm; color: #000 !important;">
                        <div class="report-header d-flex justify-content-between mb-4">
                            <div class="logo-area">
                                <h1 class="company-name" style="font-size: 24px; font-weight: 700; text-transform: uppercase;">{{ __('message.vehicle_management_system') }}</h1>
                                <p class="department-name" style="font-size: 16px; color: #333;">Employee Personal Request History</p>
                            </div>
                            <div class="report-meta text-right">
                                <h2 style="font-size: 18px; font-weight: 600; margin-bottom: 5px;">Usage History Report</h2>
                                <p style="margin: 0;">Employee: {{ Auth::guard('employee')->user()->name }}</p>
                                <p style="margin: 0;">Ref: #{{ $reference_no }}</p>
                                <p style="margin: 0;">Period: {{ ($start && $end) ? $start . ' - ' . $end : 'All Time' }}</p>
                            </div>
                        </div>

                        <hr style="border-top: 2px solid #000; margin-bottom: 30px;">

                        <div class="report-summary mb-5">
                            <h4 class="summary-title" style="font-weight: 700; border-bottom: 1px solid #000; padding-bottom: 5px; margin-bottom: 15px;">Summary Overview</h4>
                            <div class="row">
                                <div class="col-4 text-center border-right">
                                    <h5 class="mb-0">{{ $stats['total'] }}</h5>
                                    <p class="small text-muted text-uppercase font-weight-bold">Total Requests</p>
                                </div>
                                <div class="col-4 text-center border-right">
                                    <h5 class="mb-0">{{ $stats['approved'] }}</h5>
                                    <p class="small text-muted text-uppercase font-weight-bold">Approved</p>
                                </div>
                                <div class="col-4 text-center">
                                    <h5 class="mb-0">{{ $stats['completed'] }}</h5>
                                    <p class="small text-muted text-uppercase font-weight-bold">Completed</p>
                                </div>
                            </div>
                        </div>

                        <div class="section-title mb-3" style="font-weight: 700; border-bottom: 2px solid #000;">Detailed History Records</div>
                        <table class="table table-bordered report-table" style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr class="bg-light">
                                    <th>ID</th>
                                    <th>Purpose</th>
                                    <th>Destination</th>
                                    <th>Date Requested</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($requests as $req)
                                    <tr>
                                        <td>#{{ $req->id }}</td>
                                        <td>{{ $req->reason ?? 'N/A' }}</td>
                                        <td>{{ $req->destination }}</td>
                                        <td>{{ $req->created_at->format('Y-m-d') }}</td>
                                        <td>{{ ucfirst($req->status) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center">No request history found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>

                        <div class="remarks-section mt-5 no-print">
                            <h4 style="font-size: 16px; font-weight: 700; border-bottom: 1px solid #ddd; padding-bottom: 5px;">Personal Notes / Remarks</h4>
                            <div class="form-group">
                                <textarea name="admin_remarks" class="form-control" rows="3" placeholder="Add any personal notes about your vehicle usage history..."></textarea>
                            </div>
                        </div>

                        <div class="report-footer mt-5 pt-5 text-center">
                            <p style="margin-bottom: 60px;">__________________________</p>
                            <p class="font-weight-bold">{{ Auth::guard('employee')->user()->name }}</p>
                            <p class="small">Employee Signature</p>
                        </div>
                    </div>

                    <div class="row mt-4 mb-5 no-print">
                        <div class="col-12 text-center">
                            <a href="{{ route('employee.reports.create') }}" class="btn btn-outline-secondary btn-round mr-2">Back</a>
                            <button type="submit" class="btn btn-primary btn-round btn-lg shadow-lg px-5">Archive History Report</button>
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
