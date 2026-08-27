@extends('layouts.super')

@section('title', $admin->company_name . ' - ' . __('message.information'))

@section('content')
<div class="content">
    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>{{ $admin->company_name }}</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('super_admin.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('super_admin.information.index') }}">{{ __('message.information') }}</a></li>
                    <li class="breadcrumb-item active">{{ $admin->company_name }}</li>
                </ul>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12 d-flex align-items-center justify-content-md-end mt-3 mt-md-0">
                <div class="dropdown mr-2">
                    <button class="btn btn-premium-amber dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="background-color: #facc15; color: #0f172a; font-weight: 700;">
                        <i class="zmdi zmdi-download"></i> {{ __('message.export') }}
                    </button>
                    <div class="dropdown-menu dropdown-menu-right shadow border-0" style="min-width: 200px; border-radius: 12px;">
                        <h6 class="dropdown-header text-uppercase small font-weight-bold text-muted">{{ __('Export CSV') }}</h6>
                        <a class="dropdown-item" href="{{ route('super_admin.information.export', ['companyName' => $companyName, 'type' => 'employees']) }}">
                            <i class="zmdi zmdi-accounts mr-2 text-primary"></i> Employees
                        </a>
                        <a class="dropdown-item" href="{{ route('super_admin.information.export', ['companyName' => $companyName, 'type' => 'drivers']) }}">
                            <i class="zmdi zmdi-steering mr-2 text-success"></i> Drivers
                        </a>
                        <a class="dropdown-item" href="{{ route('super_admin.information.export', ['companyName' => $companyName, 'type' => 'heads']) }}">
                            <i class="zmdi zmdi-account mr-2 text-warning"></i> Dept Heads
                        </a>
                        <a class="dropdown-item" href="{{ route('super_admin.information.export', ['companyName' => $companyName, 'type' => 'directors']) }}">
                            <i class="zmdi zmdi-accounts-list mr-2 text-info"></i> Directors
                        </a>
                        <a class="dropdown-item" href="{{ route('super_admin.information.export', ['companyName' => $companyName, 'type' => 'vehicles']) }}">
                            <i class="zmdi zmdi-car mr-2 text-secondary"></i> Vehicles
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="{{ route('super_admin.information.print', $companyName) }}" target="_blank">
                            <i class="zmdi zmdi-print mr-2 text-dark"></i> {{ __('message.print_view') ?? 'Print View' }}
                        </a>
                    </div>
                </div>

                <a href="{{ route('super_admin.information.index') }}" class="btn btn-premium">
                    <i class="zmdi zmdi-arrow-left"></i> {{ __('message.back') }}
                </a>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <!-- Stats Widgets -->
        <div class="row clearfix">
            <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="card info-box-2">
                    <div class="body">
                        <div class="icon col-12">
                            <div class="icon-circle bg-amber"><i class="zmdi zmdi-account"></i></div>
                        </div>
                        <div class="content col-12">
                            <div class="text">Dept. Heads</div>
                            <div class="number">{{ $departmentHeads->count() }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="card info-box-2">
                    <div class="body">
                        <div class="icon col-12">
                            <div class="icon-circle bg-purple"><i class="zmdi zmdi-accounts-list"></i></div>
                        </div>
                        <div class="content col-12">
                            <div class="text">Directors</div>
                            <div class="number">{{ $directors->count() }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="card info-box-2">
                    <div class="body">
                        <div class="icon col-12">
                            <div class="icon-circle bg-blue"><i class="zmdi zmdi-accounts"></i></div>
                        </div>
                        <div class="content col-12">
                            <div class="text">Employees</div>
                            <div class="number">{{ $employees->count() }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="card info-box-2">
                    <div class="body">
                        <div class="icon col-12">
                            <div class="icon-circle bg-green"><i class="zmdi zmdi-car"></i></div>
                        </div>
                        <div class="content col-12">
                            <div class="text">Vehicles</div>
                            <div class="number">{{ $cars->count() }}</div>
                        </div>
                    </div>
                </div>
            </div>
             <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="card info-box-2">
                    <div class="body">
                        <div class="icon col-12">
                            <div class="icon-circle bg-grey"><i class="zmdi zmdi-steering"></i></div>
                        </div>
                        <div class="content col-12">
                            <div class="text">Drivers</div>
                            <div class="number">{{ $drivers->count() }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('css')
<style type="text/css" media="print">
    @page { size: landscape; }
    body, .content { background: #fff !important; margin: 0; padding: 0; }
    .sidebar, .navbar, .block-header .breadcrumb, .btn, .btn-group, .block-header .btn { display: none !important; }
    .card { box-shadow: none !important; border: 1px solid #ddd !important; }
    .nav-tabs { display: flex !important; margin-bottom: 20px; }
    .nav-link { border: 1px solid #ddd; padding: 5px 10px; margin-right: 5px; color: #000; font-weight: bold; }
    .tab-content { padding-top: 10px; }
    .tab-pane { display: block !important; opacity: 1 !important; visibility: visible !important; margin-bottom: 30px; }
    .tab-pane h4::before { content: attr(id); text-transform: capitalize; font-size: 1.2em; border-bottom: 2px solid #333; display: block; margin-bottom: 10px;}
    .table-responsive { overflow: visible !important; }
</style>
<style>
    /* Premium Styling Override for Info Cards */
    .info-box-2 {
        background: #fff !important;
        color: #333 !important;
        border: 1px solid #f0f0f0 !important;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05) !important;
        transform: translateY(0);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    /* Hover Effect */
    .info-box-2:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
        border-color: #e0e0e0 !important;
    }

    /* Text Colors - Strictly Black/Dark */
    .info-box-2 .content .text {
        color: #555 !important;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 10px;
    }

    .info-box-2 .content .number {
        color: #000 !important;
        font-weight: 800;
        font-size: 36px;
    }

    /* Icon styling on white background */
    .info-box-2 .icon-circle {
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        width: 70px;
        height: 70px;
        font-size: 28px;
        color: #fff !important;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
    }

    /* Specific Icon Backgrounds */
    .info-box-2 .bg-amber { background: linear-gradient(45deg, #FFB64D, #ffcb80) !important; }
    .info-box-2 .bg-purple { background: linear-gradient(45deg, #9368e9, #943bea) !important; }
    .info-box-2 .bg-blue { background: linear-gradient(45deg, #4099ff, #73b4ff) !important; }
    .info-box-2 .bg-green { background: linear-gradient(45deg, #2ed8b6, #59e0c5) !important; }
    .info-box-2 .bg-grey { background: linear-gradient(45deg, #6c757d, #adb5bd) !important; }
    
    .info-box-2 .div {
        cursor: pointer;
    }
</style>
<script>
    // Optional: Auto-expand all tabs for printing if needed, but CSS display:block handles it mostly
</script>
@endpush
