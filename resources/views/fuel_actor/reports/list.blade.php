@extends('layouts.fuel_actor')

@section('title', __('message.reports'))

@section('content')
    <div class="block-header">
        <div class="row align-items-center">
            <div class="col-md-6 col-sm-12">
                <h2 class="mb-0 font-weight-bold" style="color: #1a1a1a; font-size: 24px;">{{ __('message.reports') }}</h2>
                <ul class="breadcrumb" style="background: transparent; padding: 0; margin-top: 5px;">
                    <li class="breadcrumb-item"><a href="{{ route('fuel.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('message.reports') }}</li>
                </ul>
            </div>
            <div class="col-md-6 col-sm-12 text-right">
                <a href="{{ route('fuel.reports.create') }}" class="btn btn-primary btn-round shadow-sm" style="min-width: 260px; height: 45px; display: inline-flex; align-items: center; justify-content: center; font-size: 15px; font-weight: 600;">
                    <i class="zmdi zmdi-plus mr-2"></i> Generate Fuel Report
                </a>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="zmdi zmdi-check-circle"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="card shadow-sm border-0" style="border-radius: 16px;">
            <div class="header pb-0">
                <h2><strong>Saved Fuel Reports</strong></h2>
            </div>
            <div class="body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 js-basic-example dataTable">
                        <thead>
                            <tr>
                                <th>Report Name</th>
                                <th>Reference No</th>
                                <th>Date Generated</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reports as $report)
                                <tr>
                                    <td><span class="font-weight-bold">{{ $report->title }}</span></td>
                                    <td>#{{ $report->reference_no }}</td>
                                    <td>{{ $report->created_at->format('M d, Y') }}</td>
                                    <td>
                                        @if($report->is_submitted)
                                            <span class="badge badge-success px-3 py-2" style="border-radius: 20px;">Submitted</span>
                                        @else
                                            <span class="badge badge-warning px-3 py-2" style="border-radius: 20px;">Draft</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('fuel.reports.show', $report->id) }}" 
                                           class="btn btn-action" title="View"
                                           style="background-color: #dcfce7; color: #16a34a; border: 1px solid #bbf7d0; border-radius: 8px; height: 34px; padding: 0 15px; display: inline-flex; justify-content: center; align-items: center; gap: 5px; text-decoration: none; font-weight: 600;" onmouseover="this.style.backgroundColor='#16a34a'; this.style.color='#fff';" onmouseout="this.style.backgroundColor='#dcfce7'; this.style.color='#16a34a';">
                                            <i class="zmdi zmdi-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No saved reports found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
