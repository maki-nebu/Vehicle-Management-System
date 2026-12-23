@extends('layouts.vehicle_manager')

@section('title', 'Add Service Record')

@section('breadcrumb')
    <a href="{{ route('vehicle_manager.service.index') }}" class="bc-link">Service Records</a>
    <i class="fas fa-chevron-right bc-sep"></i>
    <span class="bc-active">Add Service</span>
@endsection

@section('content')
<div class="container-fluid" style="padding: 25px;">
    <div class="card" style="border-radius: 12px; border: none; box-shadow: 0 2px 12px rgba(0,0,0,0.08);">
        <div class="card-body" style="padding: 30px;">
            <h4 style="margin-bottom: 25px; color: #1e293b; font-weight: 700;">Add New Service Record</h4>
            
            <form action="{{ route('vehicle_manager.service.store') }}" method="POST">
                @csrf
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Vehicle Number *</label>
                        <input type="text" name="vehicle_number" class="form-control" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Service Type *</label>
                        <input type="text" name="service_type" class="form-control" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date *</label>
                        <input type="date" name="date" class="form-control" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Cost (Rs.) *</label>
                        <input type="number" name="cost" class="form-control" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mechanic *</label>
                        <input type="text" name="mechanic" class="form-control" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            <option value="Scheduled">Scheduled</option>
                            <option value="Completed">Completed</option>
                        </select>
                    </div>
                    
                    <div class="col-12 mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Service Record
                    </button>
                    <a href="{{ route('vehicle_manager.service.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
