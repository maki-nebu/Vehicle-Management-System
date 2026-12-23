@extends('layouts.vehicle_manager')

@section('title', 'Accident Information')

@section('breadcrumb')
    <span class="bc-active">Accident Information</span>
@endsection

@section('css')
<style>
    .accident-card {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
    }
    
    .accident-card:hover {
        box-shadow: 0 4px 16px rgba(0,0,0,0.12);
        transform: translateY(-2px);
    }
    
    .accident-card.severity-minor {
        border-left: 4px solid #f59e0b;
    }
    
    .accident-card.severity-major {
        border-left: 4px solid #ef4444;
    }
    
    .accident-card.severity-critical {
        border-left: 4px solid #991b1b;
    }
    
    .accident-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 15px;
    }
    
    .severity-badge {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    
    .severity-minor {
        background: #fef3c7;
        color: #f59e0b;
    }
    
    .severity-major {
        background: #fee2e2;
        color: #ef4444;
    }
    
    .severity-critical {
        background: #fecaca;
        color: #991b1b;
    }
    
    .status-badge {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        margin-left: 10px;
    }
    
    .status-resolved {
        background: #dcfce7;
        color: #16a34a;
    }
    
    .status-under-investigation {
        background: #fef3c7;
        color: #f59e0b;
    }
    
    .accident-info {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-top: 15px;
    }
    
    .info-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        color: #64748b;
    }
    
    .info-item i {
        color: #ef4444;
        width: 20px;
    }
    
    .description-text {
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px solid #e2e8f0;
        color: #1e293b;
        font-size: 14px;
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
        <h3 style="margin: 0; color: #1e293b; font-weight: 700;">Accident Information</h3>
        <a href="{{ route('vehicle_manager.accident.create') }}" class="btn btn-danger">
            <i class="fas fa-plus"></i> Report Accident
        </a>
    </div>

    @if(count($accidents) > 0)
        @foreach($accidents as $accident)
        <div class="accident-card severity-{{ strtolower($accident->severity) }}">
            <div class="accident-header">
                <div>
                    <div style="margin-bottom: 10px;">
                        <span class="severity-badge severity-{{ strtolower($accident->severity) }}">
                            <i class="fas fa-exclamation-triangle"></i>
                            {{ $accident->severity }} Accident
                        </span>
                        <span class="status-badge status-{{ strtolower(str_replace(' ', '-', $accident->status)) }}">
                            {{ $accident->status }}
                        </span>
                    </div>
                    <h5 style="margin: 0; color: #1e293b; font-weight: 600;">
                        <i class="fas fa-car"></i> {{ $accident->vehicle_number }}
                    </h5>
                </div>
            </div>
            
            <p class="description-text">
                <strong>Incident:</strong> {{ $accident->description }}
            </p>
            
            <div class="accident-info">
                <div class="info-item">
                    <i class="fas fa-calendar"></i>
                    <span>{{ $accident->date }}</span>
                </div>
                <div class="info-item">
                    <i class="fas fa-clock"></i>
                    <span>{{ $accident->time }}</span>
                </div>
                <div class="info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>{{ $accident->location }}</span>
                </div>
                @if($accident->police_report == 'Yes')
                <div class="info-item">
                    <i class="fas fa-file-alt"></i>
                    <span>Report: {{ $accident->report_number }}</span>
                </div>
                @endif
            </div>
            
            <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #e2e8f0;">
                <div class="row">
                    <div class="col-md-6">
                        <p style="margin: 5px 0; color: #64748b; font-size: 14px;">
                            <strong>Damages:</strong> {{ $accident->damages }}
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p style="margin: 5px 0; color: #64748b; font-size: 14px;">
                            <strong>Injuries:</strong> {{ $accident->injuries }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    @else
        <div class="text-center" style="padding: 60px 20px;">
            <i class="fas fa-shield-alt" style="font-size: 60px; color: #cbd5e1; margin-bottom: 20px;"></i>
            <h4 style="color: #64748b; margin-bottom: 10px;">No Accident Records</h4>
            <p style="color: #94a3b8;">Keep driving safely!</p>
        </div>
    @endif
</div>
@endsection
