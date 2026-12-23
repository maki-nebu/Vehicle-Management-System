<?php

namespace App\Http\Controllers\VehicleManager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function index()
    {
        // Sample maintenance records - replace with actual database query
        $maintenances = [
            // Will be populated from database
        ];
        
        return view('vehicle_manager.maintenance.index', compact('maintenances'));
    }

    public function create()
    {
        return view('vehicle_manager.maintenance.create');
    }

    public function store(Request $request)
    {
        // Validate maintenance record
        $request->validate([
            'vehicle_plate' => 'required|string',
            'vehicle_model' => 'required|string',
            'current_mileage' => 'required|numeric',
            'maintenance_type' => 'required|string',
            'maintenance_category' => 'required|string',
            'work_description' => 'required|string',
            'service_provider' => 'required|string',
            'spare_parts_cost' => 'required|numeric',
            'labour_cost' => 'required|numeric',
            'other_expenses' => 'nullable|numeric',
            'service_start_date' => 'required|date',
            'completion_date' => 'required|date',
            'next_maintenance_date' => 'nullable|date',
            'maintenance_status' => 'required|string',
            'documents.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        // Store logic here - save to database
        // Handle file uploads
        
        return redirect()->route('vehicle_manager.maintenance.index')
            ->with('success', 'Maintenance record saved successfully');
    }

    public function show($id)
    {
        // Show single maintenance record
        return view('vehicle_manager.maintenance.show', compact('id'));
    }

    public function edit($id)
    {
        // Show edit form
        return view('vehicle_manager.maintenance.edit', compact('id'));
    }

    public function update(Request $request, $id)
    {
        // Update maintenance record
        return redirect()->route('vehicle_manager.maintenance.index')
            ->with('success', 'Maintenance record updated successfully');
    }

    public function destroy($id)
    {
        // Delete maintenance record
        return redirect()->route('vehicle_manager.maintenance.index')
            ->with('success', 'Maintenance record deleted successfully');
    }
}
