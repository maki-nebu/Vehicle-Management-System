<?php

namespace App\Http\Controllers\VehicleManager;

use App\Http\Controllers\Controller;
use App\Models\FuelCardPickup;
use App\Models\Director;
use App\Models\DepartmentHead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FuelCardPickupController extends Controller
{
    public function __construct()
    {
        // Explicitly check for permission on 'vehicle_manager' guard
        $this->middleware('permission:manage_fuel_cards,vehicle_manager');
    }

    /**
     * Display a listing of pending fuel card pickup requests
     */
    public function index(Request $request)
    {
        $company_name = auth()->user()->company_name ?? null;
        $query = FuelCardPickup::with(['director', 'admin', 'departmentHead', 'vehicleManager']);

        if ($company_name) {
            $query->where('company_name', $company_name);
        } else {
            $query->where('id', 0);
        }

        // Status Filter
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Vehicle Manager Filter (Fuel Manager)
        if ($request->has('vehicle_manager_id') && $request->vehicle_manager_id) {
            $query->where('vehicle_manager_id', $request->vehicle_manager_id);
        }

        // Date Filters
        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Search Filter
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('submitter_name', 'like', "%{$search}%");
            });
        }

        $requests = $query->latest()->paginate(15)->appends($request->all());
        
        // Fetch vehicle managers for filtering
        $vehicleManagers = \App\Models\VehicleManager::where('company_name', $company_name)->get();

        return view('vehicle_manager.fuel_cards.index', compact('requests', 'vehicleManagers'));
    }

    /**
     * Display a listing of approved/rejected fuel card pickup requests
     */
    public function history(Request $request)
    {
        $company_name = auth()->user()->company_name ?? null;
        $query = FuelCardPickup::whereIn('status', ['approved', 'rejected'])
            ->with(['director', 'admin', 'departmentHead', 'vehicleManager']);


        if ($company_name) {
            $query->where('company_name', $company_name);
        } else {
            $query->where('id', 0);
        }

        // Status Filter
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Date Filters
        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Search Filter
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('submitter_name', 'like', "%{$search}%");
            });
        }

        $requests = $query->latest()->paginate(15)->appends($request->all());

        return view('vehicle_manager.fuel_cards.history', compact('requests'));
    }

    /**
     * Show the form for creating a new fuel card pickup request
     */
    public function create()
    {
        $user = auth()->user();
        $company_name = $user->company_name ?? null;
        
        $directors = [];
        $departmentHeads = [];
        
        if ($company_name) {
            $directors = Director::where('company_name', $company_name)->get();
            $departmentHeads = DepartmentHead::where('company_name', $company_name)->get();
        }
        
        return view('vehicle_manager.fuel_cards.create', compact('directors', 'departmentHeads'));
    }

    /**
     * Store a newly created fuel card pickup request
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:fuel_card_pickups,code',
            'card_amount' => 'required|numeric|min:0',
            'director_id' => 'required|exists:directors,id',
            'department_head_id' => 'nullable|exists:department_heads,id',
        ]);

        $validated['received_confirmation'] = true; // Default to true as it's handled internally

        $validated['submitter_name'] = Auth::user()->name;
        $validated['company_name'] = Auth::user()->company_name ?? 'N/A';
        $validated['vehicle_manager_id'] = Auth::id(); // This controller is only for vehicle managers
        $validated['status'] = 'pending';


        $fuelCard = FuelCardPickup::create($validated);

        // Notify the assigned director
        if ($fuelCard->director) {
            $fuelCard->director->notify(new \App\Notifications\FuelCardRequestNotification($fuelCard));
        }

        return redirect()->route('vehicle_manager.fuel_cards.index')
            ->with('success', 'Fuel card pickup request sent to director successfully!');
    }

    /**
     * Display the specified fuel card pickup request
     */
    public function show(FuelCardPickup $fuelCard)
    {
        $fuelCard->load(['director', 'admin', 'departmentHead', 'vehicleManager']);

        return view('vehicle_manager.fuel_cards.show', compact('fuelCard'));
    }

    /**
     * Download the specified fuel card pickup request as PDF
     */
    public function downloadPdf(FuelCardPickup $fuelCard)
    {
        $fuelCard->load(['director', 'admin', 'departmentHead', 'vehicleManager']);

        
        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('vehicle_manager.fuel_cards.pdf', compact('fuelCard'));
            return $pdf->download('fuel_card_request_' . $fuelCard->code . '.pdf');
        } else {
            return redirect()->back()->with('error', 'PDF library is missing.');
        }
    }

    /**
     * Remove the specified fuel card pickup request
     */
    public function destroy(FuelCardPickup $fuelCard)
    {
        $fuelCard->delete();

        return redirect()->route('vehicle_manager.fuel_cards.index')
            ->with('success', 'Fuel card pickup request deleted successfully!');
    }
}
