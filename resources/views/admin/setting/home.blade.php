@extends(Auth::guard('vehicle_manager')->check() ? 'layouts.vehicle_manager' : 'layouts.admin')

@php
    $routePrefix = Auth::guard('vehicle_manager')->check() ? 'vehicle_manager' : 'admin';
@endphp
@section('css')
<style>
    .settings-card {
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    }
    .header-icon {
        float: left;
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #6366f1, #4338ca);
        color: #fff;
        text-align: center;
        line-height: 45px;
        border-radius: 14px;
        margin-right: 15px;
        font-size: 22px;
        box-shadow: 0 8px 15px rgba(99, 102, 241, 0.2);
    }
    /* Premium Switch Design */
    .premium-switch {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 26px;
    }
    .premium-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }
    .premium-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #cbd5e1;
        transition: .4s;
        border-radius: 34px;
    }
    .premium-slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    input:checked + .premium-slider {
        background-color: #6366f1;
    }
    input:checked + .premium-slider:before {
        transform: translateX(24px);
    }
    .visibility-table th {
        border-top: none !important;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 1px;
        color: #64748b;
        padding: 20px 25px !important;
    }
    .visibility-table td {
        padding: 18px 25px !important;
        vertical-align: middle !important;
        border-bottom: 1px solid #f1f5f9;
        font-weight: 500;
        color: #334155;
    }
    .visibility-table tr:last-child td {
        border-bottom: none;
    }
    .section-label {
        display: flex;
        align-items: center;
    }
    .section-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #f1f5f9;
        color: #6366f1;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
        font-size: 14px;
    }
</style>
@endsection

@section('content')    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Home Visibility</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route($routePrefix . '.dashboard') }}"><i class="zmdi zmdi-home"></i> Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route($routePrefix . '.setting.index') }}">Settings</a></li>
                    <li class="breadcrumb-item active">Home Visibility</li>
                </ul>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12 text-right">
                <a href="{{ route($routePrefix . '.setting.index') }}" class="btn btn-default btn-round btn-simple">
                    <i class="zmdi zmdi-arrow-left"></i> Back to Main
                </a>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card" style="box-shadow: none; border: none;">
                    <div class="header">
                        <h2>
                            <strong>Landing Page</strong> Controller
                            <small>Toggle visibility of various sections on the public frontend</small>
                        </h2>
                    </div>
                    <div class="body p-0">
                        @include('layouts.msg')
                        <form action="{{ route($routePrefix . '.visibility.settings') }}" method="POST">
                            @csrf
                            <div class="table-responsive">
                                <table class="table visibility-table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Landing Page Section</th>
                                            <th class="text-center">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $sections = [
                                                ['key' => 'home_counters', 'label' => 'Homepage Statistics Counters', 'icon' => 'zmdi-plus-circle'],
                                                ['key' => 'home_departments', 'label' => 'Organizational Departments', 'icon' => 'zmdi-city'],
                                                ['key' => 'home_directorates', 'label' => 'Directorates Grid', 'icon' => 'zmdi-assignment'],
                                                ['key' => 'home_head', 'label' => 'Executive Head Message', 'icon' => 'zmdi-account-circle'],
                                                ['key' => 'home_mission', 'label' => 'Vision & Mission Statements', 'icon' => 'zmdi-flag'],
                                                ['key' => 'home_address', 'label' => 'Footer Address & Office Map', 'icon' => 'zmdi-pin'],
                                            ];
                                        @endphp

                                        @foreach($sections as $sec)
                                        <tr>
                                            <td>
                                                <div class="section-label">
                                                    <div class="section-icon"><i class="zmdi {{ $sec['icon'] }}"></i></div>
                                                    {{ $sec['label'] }}
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <label class="premium-switch">
                                                    <input type="checkbox" name="{{ $sec['key'] }}" {{ $visible->{$sec['key']} == 1 ? 'checked' : '' }}>
                                                    <span class="premium-slider"></span>
                                                </label>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="p-4 border-top">
                                <button type="submit" class="btn btn-premium">
                                    <i class="zmdi zmdi-check-circle"></i> Save Visibility configuration
                                </button>
                                <a href="{{ route($routePrefix . '.setting.index') }}" class="btn btn-default btn-round btn-simple btn-lg ml-2">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
