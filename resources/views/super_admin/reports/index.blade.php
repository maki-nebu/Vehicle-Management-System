@extends('layouts.super')

@section('title', __('Admin Reports'))

@section('content')
<div class="content">
    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>{{ __('Admin Reports') }}</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('super_admin.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Reports') }}</li>
                </ul>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12 d-flex align-items-center justify-content-md-end mt-3 mt-md-0">
                <a href="{{ route('super_admin.reports.create') }}" class="btn btn-warning btn-round">
                    <i class="zmdi zmdi-plus"></i> Generate System Report
                </a>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row clearfix">
            <!-- Iterate over companies and display them as cards -->
            @forelse($companies as $company)
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="card project_widget">
                        @if($company->pending > 0)
                            <div class="card-badge">{{ $company->pending }}</div>
                        @endif
                        <div class="pw_icon">
                            <i class="zmdi zmdi-file-text"></i>
                        </div>
                        <div class="pw_content">
                            <div class="pw_header">
                                <h6>{{ $company->company_name }}</h6>
                                <small class="text-muted">Reports Submitted</small>
                            </div>
                            <div class="pw_meta mb-3">
                                <div class="d-flex justify-content-between text-center mt-2">
                                    <div title="Total Reports">
                                        <i class="zmdi zmdi-layers text-muted"></i>
                                        <span class="d-block font-weight-bold">{{ $company->total }}</span>
                                    </div>
                                    <div title="Pending Replies">
                                        <i class="zmdi zmdi-alert-circle-o text-danger"></i>
                                        <span class="d-block font-weight-bold text-danger">{{ $company->pending }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="pw_meta">
                                <a href="{{ route('super_admin.reports.show', $company->company_name) }}" class="btn btn-premium btn-sm">View Reports</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card">
                        <div class="body text-center">
                            <h5>No bureau reports found.</h5>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="row mt-5">
            <div class="col-12">
                <h4 class="mb-4" style="font-weight: 700;">My Generated System Reports</h4>
            </div>
            
            <div class="col-12">
                <div class="card">
                    <div class="body">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>Reference No</th>
                                        <th>Title</th>
                                        <th>Generated Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($myReports ?? [] as $rep)
                                        <tr>
                                            <td><strong>#{{ $rep->reference_no }}</strong></td>
                                            <td>{{ $rep->title }}</td>
                                            <td>{{ $rep->created_at->format('M d, Y h:i A') }}</td>
                                            <td>
                                                <a href="{{ route('super_admin.reports.show_saved', $rep->id) }}" class="btn btn-sm btn-info btn-round">
                                                    <i class="zmdi zmdi-eye"></i> View
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-4 text-muted">You haven't generated any system reports yet.</td>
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
</div>
@endsection

@push('css')
<style>
    .project_widget {
        border: none;
        border-radius: 15px;
        transition: all 0.3s ease;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        display: flex;
        flex-direction: column;
        align-items: center;
        padding-top: 30px;
        border-top: 5px solid #ff9800; /* Reports Color */
    }
    
    .project_widget:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    }

    .pw_icon {
        width: 80px;
        height: 80px;
        background: #fff8e1; /* Light Orange */
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .pw_icon i {
        font-size: 32px;
        color: #ff9800;
    }

    .project_widget:hover .pw_icon {
        background: #ff9800;
        transform: scale(1.1);
    }

    .project_widget:hover .pw_icon i {
        color: #fff;
    }

    .pw_content {
        padding: 25px;
        text-align: center;
        width: 100%;
    }

    .pw_header h6 {
        font-size: 18px;
        font-weight: 700;
        color: #333;
        margin-bottom: 8px;
        text-transform: capitalize;
    }

    .pw_meta .btn {
        padding: 10px 25px;
        border-radius: 30px;
        font-weight: 600;
        border: 2px solid #ff9800;
        color: #ff9800;
        transition: all 0.3s;
    }

    .pw_meta .btn:hover {
        background: #ff9800;
        color: #fff;
    }

    .card-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: #ef4444;
        color: white;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: 700;
        box-shadow: 0 4px 10px rgba(239, 68, 68, 0.4);
        animation: pulse-red-badge 2s infinite;
        z-index: 10;
    }

    @keyframes pulse-red-badge {
        0% {
            transform: scale(0.95);
            box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7);
        }
        70% {
            transform: scale(1);
            box-shadow: 0 0 0 10px rgba(239, 68, 68, 0);
        }
        100% {
            transform: scale(0.95);
            box-shadow: 0 0 0 0 rgba(239, 68, 68, 0);
        }
    }
</style>
@endpush
