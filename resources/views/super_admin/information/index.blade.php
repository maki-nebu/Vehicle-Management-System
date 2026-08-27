@extends('layouts.super')

@section('title', __('message.company_information'))

@section('content')
<div class="content">
    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>{{ __('message.company_information') }}</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('super_admin.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('message.information') }}</li>
                </ul>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12 d-flex align-items-center justify-content-md-end mt-3 mt-md-0">
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row clearfix">
            <!-- Iterate over companies and display them as cards -->
            @forelse($companies as $company)
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="card project_widget">
                        <div class="pw_icon">
                            <i class="zmdi zmdi-city-alt"></i>
                        </div>
                        <div class="pw_content">
                            <div class="pw_header">
                                <h6>{{ $company->company_name }}</h6>
                                <small class="text-muted">{{ $company->admin_name }}</small>
                            </div>
                            <div class="pw_meta mb-3">
                                <div class="d-flex justify-content-between text-center mt-2">
                                    <div title="Dept Heads">
                                        <i class="zmdi zmdi-account text-muted"></i>
                                        <span class="d-block font-weight-bold">{{ $company->department_heads_count }}</span>
                                    </div>
                                    <div title="Directors">
                                        <i class="zmdi zmdi-accounts-list text-muted"></i>
                                        <span class="d-block font-weight-bold">{{ $company->directors_count }}</span>
                                    </div>
                                    <div title="Employees">
                                        <i class="zmdi zmdi-accounts text-muted"></i>
                                        <span class="d-block font-weight-bold">{{ $company->employees_count }}</span>
                                    </div>
                                    <div title="Drivers">
                                        <i class="zmdi zmdi-steering text-muted"></i>
                                        <span class="d-block font-weight-bold">{{ $company->drivers_count }}</span>
                                    </div>
                                    <div title="Cars">
                                        <i class="zmdi zmdi-car text-muted"></i>
                                        <span class="d-block font-weight-bold">{{ $company->cars_count }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="pw_meta">
                                <a href="{{ route('super_admin.information.show', $company->company_name) }}" class="btn btn-premium btn-sm">{{ __('message.view') }} {{ __('message.detail') }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card">
                        <div class="body text-center">
                            <h5>No bureaus registered yet.</h5>
                        </div>
                    </div>
                </div>
            @endforelse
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
        background: #E8DCCA; /* Nude / Beige Color */
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        display: flex;
        flex-direction: column;
        align-items: center;
        padding-top: 30px;
    }
    
    .project_widget:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    }

    .pw_icon {
        width: 80px;
        height: 80px;
        background: rgba(255,255,255,0.4); /* Semi-transparent white */
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .pw_icon i {
        font-size: 32px;
        color: #5D4037; /* Dark Brown/Earth tone */
    }

    .project_widget:hover .pw_icon {
        background: #fff;
        transform: scale(1.1);
    }

    .project_widget:hover .pw_icon i {
        color: #facc15;
    }

    .pw_content {
        padding: 25px;
        text-align: center;
        width: 100%;
    }

    .pw_header {
        margin-bottom: 20px;
    }

    .pw_header h6 {
        font-size: 18px;
        font-weight: 700;
        color: #3E2723; /* Very Dark Brown */
        margin-bottom: 8px;
        text-transform: capitalize;
    }

    .pw_header small {
        font-size: 13px;
        color: #5D4037;
        font-weight: 500;
        opacity: 0.8;
    }

    .pw_meta .btn {
        padding: 10px 25px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s;
    }
    
    .btn-simple {
        background: transparent;
        border: 2px solid #5D4037;
        color: #5D4037;
    }

    .btn-simple:hover {
        background: #3E2723;
        color: #fff;
        border-color: #3E2723;
    }
</style>
@endpush
