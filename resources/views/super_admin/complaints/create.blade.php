@extends('layouts.super')

@section('title', __('message.new_message'))

@section('content')

<div class="block-header">
    <div class="row">
        <div class="col-lg-7 col-md-6 col-sm-12">
            <h2>{{ __('message.select_company_to_message') }}</h2>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('super_admin.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('super_admin.complaints.index') }}">{{ __('message.complaints') }}</a></li>
                <li class="breadcrumb-item active">{{ __('message.new_message') }}</li>
            </ul>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row clearfix">
        <div class="col-lg-12">
            <div class="card">
                <div class="body">
                    <ul class="list-unstyled mb-0">
                        @forelse($admins as $admin)
                        <li class="mb-3">
                            <a href="{{ route('super_admin.complaints.chat', $admin->id) }}" style="display: block; text-decoration: none; color: inherit;">
                                <div class="media d-flex align-items-center" style="background: #fff; border: 1px solid #e1e1e1; border-radius: 30px; padding: 15px 25px; transition: all 0.3s ease; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
                                    <div class="icon-circle mr-4" style="width: 50px; height: 50px; background: #e3f2fd; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                        <i class="zmdi zmdi-city-alt" style="font-size: 25px; color: #1565c0;"></i>
                                    </div>
                                    <div class="media-body">
                                        <h5 class="mb-1 text-primary">{{ $admin->company_name }}</h5>
                                        <p class="mb-0 text-muted"><i class="zmdi zmdi-account mr-1"></i> {{ $admin->name }}</p>
                                    </div>
                                    <div class="action-btn">
                                        <span class="btn btn-premium btn-round btn-sm"><i class="zmdi zmdi-arrow-right"></i> {{ __('message.chat') }}</span>
                                    </div>
                                </div>
                            </a>
                        </li>
                        @empty
                        <li class="col-12 text-center">
                            <div class="card bg-transparent shadow-none">
                                <div class="body">
                                    <h6>{{ __('message.no_companies_found') }}</h6>
                                </div>
                            </div>
                        </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


