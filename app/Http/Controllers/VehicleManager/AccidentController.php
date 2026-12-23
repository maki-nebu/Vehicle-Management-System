<?php

namespace App\Http\Controllers\VehicleManager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AccidentController extends Controller
{
    public function index()
    {
        // Sample accident records - replace with actual database query
        $accidents = [
            (object)[
                'id' => 1,
                'vehicle_number' => 'ABC-1234',
                'date' => '2024-01-20',
                'time' => '14:30',
                'location' => 'Main Street, City Center',
                'severity' => 'Minor',
                'description' => 'Rear-end collision at traffic light',
                'damages' => 'Rear bumper damage',
                'injuries' => 'None',
                'police_report' => 'Yes',
                'report_number' => 'PR-2024-001',
                'status' => 'Under Investigation',
            ],
            (object)[
                'id' => 2,
                'vehicle_number' => 'ABC-1234',
                'date' => '2024-01-05',
                'time' => '09:15',
                'location' => 'Highway 101, Mile Marker 45',
                'severity' => 'Major',
                'description' => 'Side collision with another vehicle',
                'damages' => 'Left side door and fender',
                'injuries' => 'Driver minor injuries',
                'police_report' => 'Yes',
                'report_number' => 'PR-2024-002',
                'status' => 'Resolved',
            ],
        ];
        
        return view('vehicle_manager.accident.index', compact('accidents'));
    }

    public function create()
    {
        return view('vehicle_manager.accident.create');
    }

    public function store(Request $request)
    {
        // Validate and store accident record
        $request->validate([
            'vehicle_number' => 'required|string',
            'date' => 'required|date',
            'time' => 'required',
            'location' => 'required|string',
            'severity' => 'required|string',
            'description' => 'required|string',
            'damages' => 'nullable|string',
            'injuries' => 'nullable|string',
            'police_report' => 'nullable|string',
            'report_number' => 'nullable|string',
        ]);

        // Store logic here
        
        return redirect()->route('vehicle_manager.accident.index')
            ->with('success', 'Accident record created successfully');
    }

    public function show($id)
    {
        // Show single accident record
        return view('vehicle_manager.accident.show', compact('id'));
    }

    public function edit($id)
    {
        // Show edit form
        return view('vehicle_manager.accident.edit', compact('id'));
    }

    public function update(Request $request, $id)
    {
        // Update accident record
        return redirect()->route('vehicle_manager.accident.index')
            ->with('success', 'Accident record updated successfully');
    }

    public function destroy($id)
    {
        // Delete accident record
        return redirect()->route('vehicle_manager.accident.index')
            ->with('success', 'Accident record deleted successfully');
    }
}
