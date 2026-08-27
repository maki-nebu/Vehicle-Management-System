<?php

namespace App\Http\Controllers\FuelActor;

use App\Http\Controllers\Controller;
use App\Models\FuelRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FuelActorDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::guard('fuel_actor')->user();
        
        $stats = [
            'pending' => FuelRequest::where('fuel_actor_id', $user->id)->where('status', 'pending')->count(),
            'accepted' => FuelRequest::where('fuel_actor_id', $user->id)->where('status', 'accepted')->count(),
            'completed' => FuelRequest::where('fuel_actor_id', $user->id)->where('status', 'completed')->count(),
            'total' => FuelRequest::where('fuel_actor_id', $user->id)->count(),
        ];
        
        return view('fuel_actor.dashboard', compact('user', 'stats'));
    }

    public function assignments()
    {
        $user = Auth::guard('fuel_actor')->user();
        $assignments = FuelRequest::where('fuel_actor_id', $user->id)
            ->with(['driver', 'car'])
            ->latest()
            ->paginate(10);
            
        return view('fuel_actor.assignments', compact('assignments'));
    }

    public function history()
    {
        $user = Auth::guard('fuel_actor')->user();
        $history = FuelRequest::where('fuel_actor_id', $user->id)
            ->where('status', 'completed')
            ->latest()
            ->paginate(10);
            
        return view('fuel_actor.history', compact('history'));
    }

    public function profile()
    {
        $user = Auth::guard('fuel_actor')->user();
        return view('fuel_actor.profile', compact('user'));
    }

    public function reports(Request $request)
    {
        $user = Auth::guard('fuel_actor')->user();
        
        $query = FuelRequest::where('fuel_actor_id', $user->id)
            ->with(['driver', 'car']);

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $requests = $query->latest()->get();

        $stats = [
            'total' => FuelRequest::where('fuel_actor_id', $user->id)->count(),
            'pending' => FuelRequest::where('fuel_actor_id', $user->id)->where('status', 'pending')->count(),
            'accepted' => FuelRequest::where('fuel_actor_id', $user->id)->where('status', 'accepted')->count(),
            'completed' => FuelRequest::where('fuel_actor_id', $user->id)->where('status', 'completed')->count(),
            'filtered_count' => $requests->count(),
        ];

        return view('fuel_actor.reports.index', compact('requests', 'stats'));
    }

    public function exportReports(Request $request)
    {
        $user = Auth::guard('fuel_actor')->user();
        $query = FuelRequest::where('fuel_actor_id', $user->id)
            ->with(['driver', 'car']);

        if ($request->filled('date_from')) $query->whereDate('created_at', '>=', $request->date_from);
        if ($request->filled('date_to')) $query->whereDate('created_at', '<=', $request->date_to);
        if ($request->filled('status')) $query->where('status', $request->status);

        $data = $query->latest()->get();
        $type = $request->get('type', 'csv');

        $filename = 'fuel_report_' . date('Ymd');
        
        if ($type == 'csv' || $type == 'excel') {
             $headers = [
                "Content-type"        => "text/csv",
                "Content-Disposition" => "attachment; filename=$filename.csv",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0"
            ];
            $columns = ['ID', 'Driver', 'Vehicle', 'Liters', 'Status', 'Date'];

            $callback = function() use($data, $columns) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $columns);
                foreach ($data as $row) {
                    fputcsv($file, [
                        $row->id, 
                        $row->driver->name ?? 'N/A', 
                        $row->car->name ?? 'N/A', 
                        $row->liters_requested, 
                        $row->status, 
                        $row->created_at->format('Y-m-d')
                    ]);
                }
                fclose($file);
            };
            return response()->stream($callback, 200, $headers);
        }
        
        return redirect()->back()->with('error', 'Unsupported export format.');
    }
}
