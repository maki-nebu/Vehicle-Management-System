@extends('layouts.vehicle_manager')

@section('title', 'Vehicle Maintenance Records')

@section('breadcrumb')
    <span class="bc-active">Maintenance Records</span>
@endsection

@section('css')
<style>
    .maintenance-card {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border-left: 4px solid #3b82f6;
        transition: all 0.3s ease;
    }
    
    .maintenance-card:hover {
        box-shadow: 0 4px 16px rgba(0,0,0,0.12);
        transform: translateY(-2px);
    }
    
    .status-badge {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .status-completed {
        background: #dcfce7;
        color: #16a34a;
    }
    
    .status-in-progress {
        background: #fef3c7;
        color: #f59e0b;
    }
    
    .status-scheduled {
        background: #dbeafe;
        color: #3b82f6;
    }
</style>
@endsection

@section('content')
<div class="container-fluid" style="padding: 25px;">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 style="margin: 0; color: #1e293b; font-weight: 700;">Vehicle Maintenance Records</h3>
        <a href="{{ route('vehicle_manager.maintenance.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Maintenance Record
        </a>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="text-center" style="padding: 60px 20px;">
                <i class="fas fa-tools" style="font-size: 60px; color: #cbd5e1; margin-bottom: 20px;"></i>
                <h4 style="color: #64748b; margin-bottom: 10px;">Maintenance records will appear here</h4>
                <p style="color: #94a3b8;">Click "Add Maintenance Record" to get started</p>
            </div>
        </div>
    </div>
</div>
@endsection
