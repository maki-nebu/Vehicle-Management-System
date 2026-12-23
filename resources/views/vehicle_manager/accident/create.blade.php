@extends('layouts.vehicle_manager')

@section('title', 'Report Accident')

@section('breadcrumb')
    <a href="{{ route('vehicle_manager.accident.index') }}" class="bc-link">Accident Information</a>
    <i class="fas fa-chevron-right bc-sep"></i>
    <span class="bc-active">Report Accident</span>
@endsection

@section('content')
<div class="container-fluid" style="padding: 25px;">
    <div class="card" style="border-radius: 12px; border: none; box-shadow: 0 2px 12px rgba(0,0,0,0.08);">
        <div class="card-body" style="padding: 30px;">
            <h4 style="margin-bottom: 25px; color: #1e293b; font-weight: 700;">Report New Accident</h4>
            
            <form action="{{ route('vehicle_manager.accident.store') }}" method="POST">
                @csrf
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Vehicle Number *</label>
                        <input type="text" name="vehicle_number" class="form-control" required>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Date *</label>
                        <input type="date" name="date" class="form-control" required>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Time *</label>
                        <input type="time" name="time" class="form-control" required>
                    </div>
                    
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Location *</label>
                        <input type="text" name="location" class="form-control" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Severity *</label>
                        <select name="severity" class="form-control" required>
                            <option value="">Select Severity</option>
                            <option value="Minor">Minor</option>
                            <option value="Major">Major</option>
                            <option value="Critical">Critical</option>
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Police Report Filed?</label>
                        <select name="police_report" class="form-control">
                            <option value="No">No</option>
                            <option value="Yes">Yes</option>
                        </select>
                    </div>
                    
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Report Number</label>
                        <input type="text" name="report_number" class="form-control">
                    </div>
                    
                    <div class="col-12 mb-3">
                        <label class="form-label">Description *</label>
                        <textarea name="description" class="form-control" rows="3" required></textarea>
                    </div>
                    
                    <div class="col-12 mb-3">
                        <label class="form-label">Damages</label>
                        <textarea name="damages" class="form-control" rows="2"></textarea>
                    </div>
                    
                    <div class="col-12 mb-3">
                        <label class="form-label">Injuries</label>
                        <textarea name="injuries" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                
                <div class="mt-4">
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-save"></i> Submit Accident Report
                    </button>
                    <a href="{{ route('vehicle_manager.accident.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
