@extends('layouts.super')

@section('title', __('message.admin_details'))

@section('content')
<div class="block-header">
    <div class="row">
        <div class="col-lg-7 col-md-6 col-sm-12">
            <h2>{{ __('Admin Details') }}</h2>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('super_admin.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('super_admin.admins.index') }}">{{ __('message.manage_admins') }}</a></li>
                <li class="breadcrumb-item active">{{ __('message.details') }}</li>
            </ul>
        </div>
        <div class="col-lg-5 col-md-6 col-sm-12 d-flex align-items-center justify-content-md-end mt-3 mt-md-0">
            <div class="dropdown">
                <button class="btn btn-premium-amber dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="background-color: #facc15; color: #0f172a; font-weight: 700;">
                    <i class="zmdi zmdi-download"></i> {{ __('message.export') }}
                </button>
                <div class="dropdown-menu dropdown-menu-right" style="min-width: 180px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); border-radius: 8px; border: none;">
                    <a class="dropdown-item" href="{{ route('super_admin.admins.export', ['admin' => $admin->id, 'type' => 'pdf']) }}">
                        <i class="zmdi zmdi-collection-pdf mr-2" style="color: #ef4444;"></i> Download PDF
                    </a>
                    <a class="dropdown-item" href="{{ route('super_admin.admins.export', ['admin' => $admin->id, 'type' => 'doc']) }}">
                        <i class="zmdi zmdi-file-text mr-2" style="color: #3b82f6;"></i> Download Word
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="{{ route('super_admin.admins.export', ['admin' => $admin->id, 'type' => 'html']) }}" target="_blank">
                        <i class="zmdi zmdi-code mr-2" style="color: #6366f1;"></i> HTML View
                    </a>
                    <a class="dropdown-item" href="{{ route('super_admin.admins.export', ['admin' => $admin->id, 'type' => 'print']) }}" target="_blank">
                        <i class="zmdi zmdi-print mr-2" style="color: #10b981;"></i> Print View
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row clearfix">
        <div class="col-lg-12">
            <div class="card">
                <div class="body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            @if($admin->profile_photo)
                                <img src="{{ asset('storage/' . $admin->profile_photo) }}" alt="{{ $admin->name }}" class="img-fluid rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                            @else
                                <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center mx-auto" style="width: 150px; height: 150px; color: white; font-size: 48px;">
                                    {{ strtoupper(substr($admin->name, 0, 1)) }}
                                </div>
                            @endif
                            <h4 class="mt-3">{{ $admin->name }}</h4>
                            <p class="text-muted">{{ __('message.admin') }}</p>
                        </div>
                        <div class="col-md-8">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th style="width: 30%">{{ __('message.name') }}</th>
                                        <td>{{ $admin->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('message.email') }}</th>
                                        <td>{{ $admin->email }}</td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('message.company') }}</th>
                                        <td>{{ $admin->company_name ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('message.created_at') }}</th>
                                        <td>{{ $admin->created_at->format('d M Y, h:i A') }}</td>
                                    </tr>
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
