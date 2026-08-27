<?php

namespace App\Http\Controllers\Director;

use App\Http\Controllers\Controller;
use App\Models\FuelCardPickup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FuelCardApprovalController extends Controller
{
    /**
     * Display pending fuel card pickup requests for this director
     */
    /**
     * Display pending fuel card pickup requests for this director
     */
    public function index()
    {
        $directorId = Auth::guard('director')->id();
        
        $pendingRequests = FuelCardPickup::where('director_id', $directorId)
            ->where('status', 'pending')
            ->with('admin')
            ->latest()
            ->paginate(15);

        return view('director.fuel_cards.index', compact('pendingRequests'));
    }

    /**
     * Display fuel card request history (Approved/Rejected)
     */
    public function history(Request $request)
    {
        $directorId = Auth::guard('director')->id();
        
        $query = FuelCardPickup::where('director_id', $directorId)
            ->whereIn('status', ['approved', 'rejected'])
            ->with(['admin']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        // Search by company name or code
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('company_name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $requests = $query->latest()->paginate(15);

        return view('director.fuel_cards.history', compact('requests'));
    }

    /**
     * Show the fuel card pickup request details
     */
    public function show(FuelCardPickup $fuelCard)
    {
        // Ensure this director is assigned to this request
        if ($fuelCard->director_id !== Auth::guard('director')->id()) {
            abort(403, 'Unauthorized access');
        }

        $fuelCard->load('admin');
        return view('director.fuel_cards.show', compact('fuelCard'));
    }

    /**
     * Approve the fuel card pickup request
     */
    public function approve(Request $request, FuelCardPickup $fuelCard)
    {
        // Ensure this director is assigned to this request
        if ($fuelCard->director_id !== Auth::guard('director')->id()) {
            abort(403, 'Unauthorized access');
        }

        $validated = $request->validate([
            'notes' => 'nullable|string|max:1000',
        ]);

        $fuelCard->update([
            'status' => 'approved',
            'director_notes' => $validated['notes'] ?? null,
            'approved_at' => now(),
        ]);

        return redirect()->route('director.fuel-cards.index')
            ->with('success', 'Fuel card pickup request approved successfully!');
    }

    /**
     * Download the fuel card pickup request details as PDF
     */
    public function downloadPdf(FuelCardPickup $fuelCard)
    {
        // Ensure this director is assigned to this request
        if ($fuelCard->director_id !== Auth::guard('director')->id()) {
            abort(403, 'Unauthorized access');
        }

        $fuelCard->load(['admin', 'director']);
        
        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('super_admin.fuel_cards.pdf', compact('fuelCard'));
            return $pdf->download('fuel_card_request_' . $fuelCard->code . '.pdf');
        } else {
            return redirect()->back()->with('error', 'PDF library is missing.');
        }
    }

    /**
     * Reject the fuel card pickup request
     */
    public function reject(Request $request, FuelCardPickup $fuelCard)
    {
        // Ensure this director is assigned to this request
        if ($fuelCard->director_id !== Auth::guard('director')->id()) {
            abort(403, 'Unauthorized access');
        }

        $validated = $request->validate([
            'notes' => 'required|string|max:1000',
        ]);

        $fuelCard->update([
            'status' => 'rejected',
            'director_notes' => $validated['notes'],
        ]);

        return redirect()->route('director.fuel-cards.index')
            ->with('success', 'Fuel card pickup request rejected.');
    }

    public function export(Request $request, $type)
    {
        $directorId = Auth::guard('director')->id();
        $query = FuelCardPickup::where('director_id', $directorId);

        if ($request->status == 'pending') {
            $query->where('status', 'pending');
        } elseif ($request->status == 'history') {
            $query->whereIn('status', ['approved', 'rejected']);
        }

        $data = $query->with('admin')->latest()->get();

        if ($type == 'csv' || $type == 'excel') {
             $headers = [
                "Content-type"        => "text/csv",
                "Content-Disposition" => "attachment; filename=fuel_cards_{$request->status}.csv",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0"
            ];
            $columns = ['ID', 'Code', 'Submitter', 'Company', 'Amount', 'Status', 'Date'];

            $callback = function() use($data, $columns) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $columns);
                foreach ($data as $row) {
                    fputcsv($file, [
                        $row->id, 
                        $row->code, 
                        $row->submitter_name, 
                        $row->company_name ?? 'N/A', 
                        $row->card_amount,
                        $row->status,
                        $row->created_at
                    ]);
                }
                fclose($file);
            };
            return response()->stream($callback, 200, $headers);
        }
        
        return redirect()->back()->with('info', 'Export to ' . strtoupper($type) . ' is under maintenance.');
    }
}
