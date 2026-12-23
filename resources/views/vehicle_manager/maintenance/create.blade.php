@extends('layouts.vehicle_manager')

@section('title', 'Vehicle Maintenance Record')

@section('breadcrumb')
    <a href="{{ route('vehicle_manager.maintenance.index') }}" class="bc-link">Maintenance Records</a>
    <i class="fas fa-chevron-right bc-sep"></i>
    <span class="bc-active">Add Maintenance Record</span>
@endsection

@section('css')
<style>
    .form-section {
        background: #fff;
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    
    .section-header {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .section-icon {
        width: 40px;
        height: 40px;
        background: #dbeafe;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
    }
    
    .section-icon i {
        color: #3b82f6;
        font-size: 20px;
    }
    
    .section-title {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }
    
    .form-label {
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
    }
    
    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #d1d5db;
        padding: 10px 15px;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    .cost-input-group {
        display: flex;
        align-items: center;
    }
    
    .cost-input-group .input-group-text {
        background: #f3f4f6;
        border: 1px solid #d1d5db;
        border-right: none;
        border-radius: 8px 0 0 8px;
        font-weight: 600;
        color: #374151;
    }
    
    .cost-input-group .form-control {
        border-radius: 0 8px 8px 0;
    }
    
    .total-cost-box {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        padding: 20px;
        border-radius: 12px;
        text-align: center;
    }
    
    .total-cost-label {
        font-size: 14px;
        font-weight: 500;
        opacity: 0.9;
        margin-bottom: 8px;
    }
    
    .total-cost-value {
        font-size: 32px;
        font-weight: 700;
    }
    
    .btn-submit {
        padding: 12px 32px;
        font-size: 16px;
        font-weight: 600;
        border-radius: 8px;
    }
    
    .disclaimer-box {
        background: #fef3c7;
        border: 2px solid #fbbf24;
        border-radius: 12px;
        padding: 16px;
        margin-top: 20px;
    }
    
    .disclaimer-box i {
        color: #f59e0b;
        font-size: 20px;
    }
</style>
@endsection

@section('content')
<div class="container-fluid" style="padding: 25px;">
    <!-- Header Card -->
    <div class="form-section" style="background: linear-gradient(135deg, #1e293b 0%, #334155 100%);">
        <div class="text-center text-white">
            <i class="fas fa-landmark" style="font-size: 40px; margin-bottom: 15px;"></i>
            <h3 style="font-weight: 700; margin-bottom: 5px;">Government Vehicle</h3>
            <p style="font-size: 16px; opacity: 0.9; margin: 0;">Management System</p>
        </div>
    </div>

    <form action="{{ route('vehicle_manager.maintenance.store') }}" method="POST" enctype="multipart/form-data" id="maintenanceForm">
        @csrf
        
        <!-- A. Vehicle Information -->
        <div class="form-section">
            <div class="section-header">
                <div class="section-icon">
                    <i class="fas fa-car"></i>
                </div>
                <h4 class="section-title">A. Vehicle Information</h4>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Vehicle Plate Number *</label>
                    <input type="text" name="vehicle_plate" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Vehicle Model *</label>
                    <input type="text" name="vehicle_model" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Current Mileage (km) *</label>
                    <input type="number" name="current_mileage" class="form-control" required>
                </div>
            </div>
        </div>

        <!-- B. Maintenance Details -->
        <div class="form-section">
            <div class="section-header">
                <div class="section-icon">
                    <i class="fas fa-tools"></i>
                </div>
                <h4 class="section-title">B. Maintenance Details</h4>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Maintenance Type *</label>
                    <select name="maintenance_type" class="form-select" required>
                        <option value="">Select maintenance type</option>
                        <option value="Preventive Maintenance">Preventive Maintenance</option>
                        <option value="Corrective Maintenance">Corrective Maintenance</option>
                        <option value="Emergency Repair">Emergency Repair</option>
                        <option value="Scheduled Service">Scheduled Service</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Maintenance Category *</label>
                    <select name="maintenance_category" class="form-select" required>
                        <option value="">Select category</option>
                        <option value="Engine">Engine</option>
                        <option value="Transmission">Transmission</option>
                        <option value="Brakes">Brakes</option>
                        <option value="Electrical">Electrical</option>
                        <option value="Suspension">Suspension</option>
                        <option value="Tires">Tires</option>
                        <option value="Body Work">Body Work</option>
                        <option value="Air Conditioning">Air Conditioning</option>
                        <option value="General Service">General Service</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Problem / Work Description *</label>
                <textarea name="work_description" class="form-control" rows="4" placeholder="Describe the maintenance work performed in detail..." required></textarea>
            </div>
        </div>

        <!-- C. Maintenance Cost -->
        <div class="form-section">
            <div class="section-header">
                <div class="section-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <h4 class="section-title">C. Maintenance Cost</h4>
            </div>
            
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label class="form-label">Garage / Service Provider *</label>
                    <input type="text" name="service_provider" class="form-control" required>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Spare Parts Cost (ETB) *</label>
                    <div class="input-group cost-input-group">
                        <span class="input-group-text">ETB</span>
                        <input type="number" step="0.01" name="spare_parts_cost" id="sparePartsCost" class="form-control" required value="0">
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Labour Cost (ETB) *</label>
                    <div class="input-group cost-input-group">
                        <span class="input-group-text">ETB</span>
                        <input type="number" step="0.01" name="labour_cost" id="labourCost" class="form-control" required value="0">
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Other Expenses (ETB)</label>
                    <div class="input-group cost-input-group">
                        <span class="input-group-text">ETB</span>
                        <input type="number" step="0.01" name="other_expenses" id="otherExpenses" class="form-control" value="0">
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-12">
                    <div class="total-cost-box">
                        <div class="total-cost-label">Total Maintenance Cost</div>
                        <div class="total-cost-value">ETB <span id="totalCost">0.00</span></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- D. Maintenance Dates -->
        <div class="form-section">
            <div class="section-header">
                <div class="section-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <h4 class="section-title">D. Maintenance Dates</h4>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Service Start Date *</label>
                    <input type="date" name="service_start_date" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Completion Date *</label>
                    <input type="date" name="completion_date" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Next Maintenance Date</label>
                    <input type="date" name="next_maintenance_date" class="form-control">
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label class="form-label">Maintenance Status *</label>
                    <select name="maintenance_status" class="form-select" required>
                        <option value="">Select status</option>
                        <option value="Completed">Completed</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Scheduled">Scheduled</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- E. Documents -->
        <div class="form-section">
            <div class="section-header">
                <div class="section-icon">
                    <i class="fas fa-file-upload"></i>
                </div>
                <h4 class="section-title">E. Documents</h4>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Upload invoice, receipt or service document</label>
                <input type="file" name="documents[]" class="form-control" multiple accept=".pdf,.jpg,.jpeg,.png">
                <small class="text-muted">You can select multiple files. Accepted formats: PDF, JPG, PNG</small>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="form-section">
            <div class="d-flex justify-content-between align-items-center">
                <a href="{{ route('vehicle_manager.maintenance.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
                <button type="submit" class="btn btn-primary btn-submit">
                    <i class="fas fa-save"></i> Save Maintenance Record
                </button>
            </div>
            
            <div class="disclaimer-box">
                <div class="d-flex align-items-start">
                    <i class="fas fa-exclamation-triangle me-3"></i>
                    <div>
                        <strong>Important:</strong> A completed maintenance record should update the vehicle's maintenance history. 
                        A vehicle must only return to <strong>Available</strong> status after an authorized person confirms it is safe to operate.
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Calculate total cost
    function calculateTotal() {
        const sparePartsCost = parseFloat(document.getElementById('sparePartsCost').value) || 0;
        const labourCost = parseFloat(document.getElementById('labourCost').value) || 0;
        const otherExpenses = parseFloat(document.getElementById('otherExpenses').value) || 0;
        
        const total = sparePartsCost + labourCost + otherExpenses;
        document.getElementById('totalCost').textContent = total.toFixed(2);
    }
    
    // Add event listeners to cost inputs
    document.getElementById('sparePartsCost').addEventListener('input', calculateTotal);
    document.getElementById('labourCost').addEventListener('input', calculateTotal);
    document.getElementById('otherExpenses').addEventListener('input', calculateTotal);
    
    // Initial calculation
    calculateTotal();
});
</script>
@endsection
