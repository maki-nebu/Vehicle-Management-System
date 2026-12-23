<?php

namespace App\Http\Controllers\VehicleManager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        // Sample service requests - replace with actual database query
        $requests = [
            (object)[
                'id' => 1,
                'driver_name' => 'Ahmed Ali',
                'vehicle_number' => 'ABC-1234',
                'service_type' => 'Oil Change',
                'request_date' => '2024-01-20',
                'current_km' => '12500',
                'last_service_km' => '12000',
                'km_since_service' => 500,
                'urgency' => 'High',
                'reason' => 'Service due after 500km',
                'status' => 'Pending',
                'notes' => 'Engine oil change needed',
            ],
            (object)[
                'id' => 2,
                'driver_name' => 'Mohammed Hassan',
                'vehicle_number' => 'ABC-1234',
                'service_type' => 'Brake Check',
                'request_date' => '2024-01-15',
                'current_km' => '12300',
                'last_service_km' => '12000',
                'km_since_service' => 300,
                'urgency' => 'Medium',
                'reason' => 'Unusual brake noise',
                'status' => 'Approved',
                'approved_date' => '2024-01-16',
                'scheduled_date' => '2024-01-22',
                'notes' => 'Brake pads inspection required',
            ],
            (object)[
                'id' => 3,
                'driver_name' => 'Sarah Johnson',
                'vehicle_number' => 'XYZ-5678',
                'service_type' => 'General Maintenance',
                'request_date' => '2024-01-18',
                'current_km' => '15600',
                'last_service_km' => '15000',
                'km_since_service' => 600,
                'urgency' => 'High',
                'reason' => 'Scheduled maintenance overdue',
                'status' => 'Pending',
                'notes' => 'Full service required',
            ],
        ];
        
        // Sample completed services
        $completed = [
            (object)[
                'id' => 1,
                'vehicle_number' => 'ABC-1234',
                'service_type' => 'General Maintenance',
                'date' => '2024-01-05',
                'km' => '12000',
                'cost' => '5000',
                'mechanic' => 'John Doe',
                'status' => 'Completed',
                'notes' => 'Full service completed',
            ],
            (object)[
                'id' => 2,
                'vehicle_number' => 'XYZ-5678',
                'service_type' => 'Tire Change',
                'date' => '2023-12-20',
                'km' => '15000',
                'cost' => '8000',
                'mechanic' => 'Mike Smith',
                'status' => 'Completed',
                'notes' => 'All four tires replaced',
            ],
        ];
        
        return view('vehicle_manager.service.index', compact('requests', 'completed'));
    }


    public function approve($id)
    {
        // Approve service request
        return redirect()->route('vehicle_manager.service.index')
            ->with('success', 'Service request approved successfully');
    }

    public function reject(Request $request, $id)
    {
        // Reject service request
        $request->validate([
            'rejection_reason' => 'required|string',
        ]);

        return redirect()->route('vehicle_manager.service.index')
            ->with('success', 'Service request rejected');
    }

    public function schedule(Request $request, $id)
    {
        // Schedule approved service
        $request->validate([
            'scheduled_date' => 'required|date',
            'mechanic' => 'required|string',
        ]);

        return redirect()->route('vehicle_manager.service.index')
            ->with('success', 'Service scheduled successfully');
    }

    public function complete(Request $request, $id)
    {
        // Mark service as completed
        $request->validate([
            'completion_date' => 'required|date',
            'actual_cost' => 'required|numeric',
            'work_done' => 'required|string',
        ]);

        return redirect()->route('vehicle_manager.service.index')
            ->with('success', 'Service marked as completed');
    }

    public function create()
    {
        return view('vehicle_manager.service.create');
    }

    public function store(Request $request)
    {
        // Validate and store service record
        $request->validate([
            'vehicle_number' => 'required|string',
            'service_type' => 'required|string',
            'date' => 'required|date',
            'cost' => 'required|numeric',
            'mechanic' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        // Store logic here
        
        return redirect()->route('vehicle_manager.service.index')
            ->with('success', 'Service record created successfully');
    }

    public function show($id)
    {
        // Show single service record
        return view('vehicle_manager.service.show', compact('id'));
    }

    public function edit($id)
    {
        // Show edit form
        return view('vehicle_manager.service.edit', compact('id'));
    }

    public function update(Request $request, $id)
    {
        // Update service record
        return redirect()->route('vehicle_manager.service.index')
            ->with('success', 'Service record updated successfully');
    }

    public function destroy($id)
    {
        // Delete service record
        return redirect()->route('vehicle_manager.service.index')
            ->with('success', 'Service record deleted successfully');
    }
}
