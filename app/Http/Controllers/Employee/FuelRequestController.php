<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\FuelRequest;
use App\Models\Car;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class FuelRequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:employee');
        // Custom middleware to check if fuel manager? Or just check in methods.
    }

    private function checkFuelManager()
    {
        if (!Auth::guard('employee')->user()->is_fuel_manager) {
            abort(403, 'Unauthorized action. This account is not authorized for fuel management.');
        }
    }

    public function assignments()
    {
        $this->checkFuelManager();
        $employeeId = Auth::guard('employee')->id();
        $assignments = FuelRequest::where('fuel_actor_employee_id', $employeeId)
            ->with(['driver', 'car'])
            ->latest()
            ->paginate(10);

        return view('employee.fuel.assignments', compact('assignments'));
    }

    public function accept($id)
    {
        $this->checkFuelManager();
        $employeeId = Auth::guard('employee')->id();
        $fuelRequest = FuelRequest::where('id', $id)
            ->where('fuel_actor_employee_id', $employeeId)
            ->where('status', 'approved')
            ->firstOrFail();

        $fuelRequest->status = 'accepted';
        $fuelRequest->fuel_actor_accepted_at = now();
        $fuelRequest->save();

        return back()->with('success', 'Request accepted. You can now fulfill it.');
    }

    public function complete(Request $request, $id)
    {
        $this->checkFuelManager();
        $employeeId = Auth::guard('employee')->id();
        $fuelRequest = FuelRequest::where('id', $id)
            ->where('fuel_actor_employee_id', $employeeId)
            ->where('status', 'accepted')
            ->firstOrFail();

        $request->validate([
            'liters_given' => 'required|numeric|min:0.1',
            'receipt' => 'required|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        if ($request->hasFile('receipt')) {
            $path = $request->file('receipt')->store('fuel_receipts', 'public');
            $fuelRequest->receipt_path = $path;
        }

        $fuelRequest->liters_given = $request->liters_given;
        $fuelRequest->fuel_given_date = now();
        $fuelRequest->status = 'completed';
        $fuelRequest->save();

        // AI Intelligence: Analyze for anomalies and update fleet health
        try {
            $engine = new \App\Services\SmartProcessing\SmartFleetEngine();
            $engine->analyzeFuelRequest($fuelRequest);
            $engine->updateCarFuelBaseline($fuelRequest->car);
            $engine->updateVehicleHealth($fuelRequest->car);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("AI Engine Error: " . $e->getMessage());
        }

        return back()->with('success', 'Fuel fulfillment completed successfully. AI analysis processed.');
    }
}
