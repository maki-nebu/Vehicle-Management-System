@extends('layouts.super')

@section('title', __('message.request_details'))

@section('content')
<div class="block-header">
    <div class="row">
        <div class="col-lg-7 col-md-6 col-sm-12">
            <h2>{{ __('message.request_details') }}</h2>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('super_admin.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ __('message.home') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('super_admin.requests.index') }}">{{ __('message.company_requests') }}</a></li>
                <li class="breadcrumb-item active">{{ __('message.details') }}</li>
            </ul>
        </div>
        <div class="col-lg-5 col-md-6 col-sm-12 d-flex align-items-center justify-content-md-end mt-3 mt-md-0">
            <div class="dropdown">
                <button class="btn btn-premium-amber dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="background-color: #facc15; color: #0f172a; font-weight: 700;">
                    <i class="zmdi zmdi-download"></i> {{ __('message.export') }}
                </button>
                <div class="dropdown-menu dropdown-menu-right" style="min-width: 180px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); border-radius: 8px; border: none;">
                    <a class="dropdown-item" href="{{ route('super_admin.requests.export', ['id' => $request->id, 'type' => 'pdf']) }}">
                        <i class="zmdi zmdi-collection-pdf mr-2" style="color: #ef4444;"></i> Download PDF
                    </a>
                    <a class="dropdown-item" href="{{ route('super_admin.requests.export', ['id' => $request->id, 'type' => 'doc']) }}">
                        <i class="zmdi zmdi-file-text mr-2" style="color: #3b82f6;"></i> Download Word
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="{{ route('super_admin.requests.export', ['id' => $request->id, 'type' => 'html']) }}" target="_blank">
                        <i class="zmdi zmdi-code mr-2" style="color: #6366f1;"></i> HTML View
                    </a>
                    <a class="dropdown-item" href="{{ route('super_admin.requests.export', ['id' => $request->id, 'type' => 'print']) }}" target="_blank">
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
                    <h4 class="mb-3">{{ __('message.company_information') }}</h4>
                    <div class="row">
                        <div class="col-md-4 text-center">
                             @if($request->auth_document)
                                <div class="card border-0 shadow-sm align-items-center justify-content-center p-3">
                                    <i class="zmdi zmdi-collection-pdf text-danger" style="font-size: 48px;"></i>
                                    <p class="mt-2 text-muted font-weight-bold">{{ __('Auth Document') }}</p>
                                    <a href="{{ route('request.view_doc', $request->auth_document) }}" target="_blank" class="btn btn-primary btn-sm btn-round">
                                        <i class="zmdi zmdi-eye"></i> {{ __('View PDF') }}
                                    </a>
                                </div>
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center mx-auto rounded" style="width: 150px; height: 150px; border: 2px dashed #e0e0e0;">
                                    <span class="text-muted small">{{ __('message.no_document') }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-8">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th style="width: 30%">{{ __('message.company_name') }}</th>
                                        <td>{{ $request->company_name }}</td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('message.admin_name') }}</th>
                                        <td>{{ $request->admin_name }}</td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('message.email') }}</th>
                                        <td>{{ $request->company_email }}</td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('message.status') }}</th>
                                        <td>
                                            @if($request->status === 'Approved')
                                                <span class="badge badge-success">Approved</span>
                                            @elseif($request->status === 'Rejected')
                                                <span class="badge badge-danger">Rejected</span>
                                            @elseif($request->status === 'Completed')
                                                <span class="badge badge-primary">Completed</span>
                                            @else
                                                <span class="badge badge-warning">Pending</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('message.request_date') }}</th>
                                        <td>{{ $request->created_at->format('d M Y, h:i A') }}</td>
                                    </tr>
                                    @if($request->status === 'Rejected' && $request->rejection_reason)
                                    <tr>
                                        <th>{{ __('message.rejection_reason') }}</th>
                                        <td class="text-danger">{{ $request->rejection_reason }}</td>
                                    </tr>
                                    @endif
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
