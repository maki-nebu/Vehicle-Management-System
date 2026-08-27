@extends('layouts.driver')

@section('title', 'Saved Performance Log')

@section('content')
    <div class="block-header no-print">
        <div class="row align-items-center">
            <div class="col-md-6 col-sm-12">
                <h2 class="mb-0 font-weight-bold" style="color: #1a1a1a; font-size: 24px;">Saved Performance Log</h2>
                <ul class="breadcrumb" style="background: transparent; padding: 0; margin-top: 5px;">
                    <li class="breadcrumb-item"><a href="{{ route('driver.dashboard') }}"><i class="zmdi zmdi-home"></i> Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('driver.reports.index') }}">Reports</a></li>
                    <li class="breadcrumb-item active">#{{ $report->reference_no }}</li>
                </ul>
            </div>
            <div class="col-md-6 text-right">
                <button type="button" onclick="window.print()" class="btn btn-outline-dark btn-round mr-2"><i class="zmdi zmdi-print"></i> Print</button>
                <a href="{{ route('driver.reports.index') }}" class="btn btn-secondary btn-round ml-2">Back to List</a>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-12">
                <div class="paper-sheet shadow-lg" id="print-area" style="background: #fff; padding: 20mm; border-radius: 8px; position: relative; min-height: 297mm; color: #000 !important;">
                    <div class="report-header d-flex justify-content-between mb-4">
                        <div class="logo-area">
                            <h1 class="company-name" style="font-size: 24px; font-weight: 700; text-transform: uppercase;">{{ __('message.vehicle_management_system') }}</h1>
                            <p class="department-name" style="font-size: 16px; color: #333;">Personal Driver Performance Log</p>
                        </div>
                        <div class="report-meta text-right">
                            <h2 style="font-size: 18px; font-weight: 600; margin-bottom: 5px;">{{ $report->title }}</h2>
                            <p style="margin: 0;">Date: {{ $report->created_at->format('F d, Y') }}</p>
                            <p style="margin: 0;">Ref: #{{ $report->reference_no }}</p>
                        </div>
                    </div>

                    <hr style="border-top: 2px solid #000; margin-bottom: 30px;">

                    <div class="report-summary mb-5">
                        <div class="row">
                            <div class="col-4 text-center border-right">
                                <h5 class="mb-0">{{ $report->stats['total_trips'] ?? 0 }}</h5>
                                <p class="small text-muted text-uppercase font-weight-bold">Total Trips</p>
                            </div>
                            <div class="col-4 text-center border-right">
                                <h5 class="mb-0">{{ $report->stats['completed'] ?? 0 }}</h5>
                                <p class="small text-muted text-uppercase font-weight-bold">Completed</p>
                            </div>
                            <div class="col-4 text-center">
                                <h5 class="mb-0">{{ number_format($report->stats['total_fuel'] ?? 0, 2) }} L</h5>
                                <p class="small text-muted text-uppercase font-weight-bold">Fuel Consumed</p>
                            </div>
                        </div>
                    </div>

                    @if($report->admin_remarks)
                        <div class="remarks-box mb-5 p-3" style="border: 1px solid #000; border-radius: 4px;">
                            <h5 style="font-size: 13px; font-weight: 800; text-transform: uppercase;">Driver Remarks</h5>
                            <p style="margin: 0; font-family: serif;">{{ $report->admin_remarks }}</p>
                        </div>
                    @endif

                    <div class="mt-5 text-center" style="border-top: 1px dashed #ccc; padding-top: 20px;">
                        <p class="text-muted small">This document reflects the system data for the specified period. It is intended for internal tracking and performance review.</p>
                    </div>

                    <div class="report-footer mt-5 pt-5 text-center">
                        <p style="margin-bottom: 60px;">__________________________</p>
                        <p class="font-weight-bold">{{ Auth::guard('driver')->user()->name }}</p>
                        <p class="small">Fleet Driver</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
