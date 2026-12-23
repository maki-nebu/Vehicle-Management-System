<?php

namespace App\Http\Controllers\Director;

use App\Http\Controllers\Controller;
use App\Models\VehicleRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DirectorDashboardController extends Controller
{
    public function index()
    {
        if (!Auth::guard('director')->check()) {
            dd('DEBUG: Session not found for Director guard. Please check cookie settings or database setup.', request()->cookies);
        }
        
        $directorId = Auth::guard('director')->id();
        
        $pendingAcceptance = VehicleRequest::where('director_id', $directorId)
            ->where('director_accepted', false)->count();
        $totalAccepted = VehicleRequest::where('director_id', $directorId)
            ->where('director_accepted', true)->count();
        $totalCompleted = VehicleRequest::where('director_id', $directorId)
            ->where('status', 'completed')->count();
        $totalAssignments = VehicleRequest::where('director_id', $directorId)->count();

        $pendingAssignments = VehicleRequest::where('director_id', $directorId)
            ->where('director_accepted', false)
            ->with(['vehicle', 'driver'])
            ->latest()
            ->take(6)
            ->get();

        // Fetch Performance Trends (Director Assignments Last 6 Months)
        $months = [];
        $counts = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $count = VehicleRequest::where('director_id', $directorId)
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->count();
            
            $months[] = $month->format('M');
            $counts[] = $count;
        }

        // New Data for the "Demographic" style dashboard
        // 1. Vehicle Type Distribution (Donuts)
        $vehicleTypeStats = \App\Models\Car::where('company_name', Auth::guard('director')->user()->company_name)
            ->selectRaw('type, count(*) as count')
            ->groupBy('type')
            ->get();

        // 2. Departmental Usage (Horizontal Bars)
        $departmentStats = VehicleRequest::where('director_id', $directorId)
            ->join('department_head', 'vehicle_requests.department_head_id', '=', 'department_head.id')
            ->selectRaw('department_head.department, count(*) as count')
            ->groupBy('department_head.department')
            ->orderBy('count', 'desc')
            ->take(5)
            ->get();

        // 3. Status Matrix (Heatmap Table)
        $statusMatrix = [];
        $statuses = ['pending', 'approved', 'completed', 'rejected'];
        foreach ($statuses as $status) {
            $statusRow = [];
            foreach (range(1, 4) as $q) { // Mocking 4 categories or quadrants
                $statusRow[] = rand(10, 500); // Mock data for categories 1-4
            }
            $statusMatrix[$status] = $statusRow;
        }

        // 4. Hourly Distribution (Central Bar Chart)
        $hourlyStats = [60, 442, 454, 239, 40]; // 5 groups approx: Morning, Noon, Afternoon, Evening, Night

        $recentActivity = VehicleRequest::where('director_id', $directorId)
            ->with(['vehicle', 'driver', 'departmentHead'])
            ->latest()
            ->take(4)
            ->get();

        return view('director.dashboard', compact(
            'pendingAcceptance',
            'totalAccepted',
            'totalCompleted',
            'totalAssignments',
            'pendingAssignments',
            'months',
            'counts',
            'vehicleTypeStats',
            'departmentStats',
            'statusMatrix',
            'hourlyStats',
            'recentActivity'
        ));
    }

    /**
     * View all vehicle assignments from Admin
     */
    public function assignments()
    {
        $directorId = Auth::guard('director')->id();
        
        $pendingAssignments = VehicleRequest::where('director_id', $directorId)
            ->where('director_accepted', false)
            ->with(['vehicle', 'driver'])
            ->latest()
            ->paginate(10);

        return view('director.assignments', compact('pendingAssignments'));
    }

    /**
     * Accept a vehicle assignment from Admin
     */
    public function accept($id)
    {
        $directorId = Auth::guard('director')->id();
        
        $assignment = VehicleRequest::where('id', $id)
            ->where('director_id', $directorId)
            ->firstOrFail();
        
        $assignment->director_accepted = true;
        $assignment->director_accepted_at = now();
        $assignment->save();

        return redirect()->back()->with('success', 'Assignment accepted successfully!');
    }

    /**
     * View assignment history
     */
    public function history()
    {
        $directorId = Auth::guard('director')->id();
        
        $assignments = VehicleRequest::where('director_id', $directorId)
            ->with(['vehicle', 'driver'])
            ->latest()
            ->paginate(15);

        return view('director.history', compact('assignments'));
    }

    public function reports(Request $request)
    {
        $directorId = Auth::guard('director')->id();
        
        // Base Query
        $query = VehicleRequest::where('director_id', $directorId)
            ->with(['vehicle', 'driver']);

        // Apply Filters
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('trip_status')) {
            $query->where('trip_status', $request->trip_status);
        }

        $requests = $query->latest()->get();

        // Stats calculation based on filtered/unfiltered data
        $stats = [
            'total_assignments' => VehicleRequest::where('director_id', $directorId)->count(),
            'total_accepted'    => VehicleRequest::where('director_id', $directorId)->where('director_accepted', true)->count(),
            'total_pending'     => VehicleRequest::where('director_id', $directorId)->where('director_accepted', false)->count(),
            'total_completed'   => VehicleRequest::where('director_id', $directorId)->where('status', 'completed')->count(),
            'filtered_count'    => $requests->count(),
        ];

        // Monthly Data for charts
        $monthlyData = VehicleRequest::where('director_id', $directorId)
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('director.reports', compact('requests', 'stats', 'monthlyData'));
    }

    public function exportReports(Request $request)
    {
        $directorId = Auth::guard('director')->id();
        $query = VehicleRequest::where('director_id', $directorId)
            ->with(['vehicle', 'driver']);

        if ($request->filled('date_from')) $query->whereDate('created_at', '>=', $request->date_from);
        if ($request->filled('date_to')) $query->whereDate('created_at', '<=', $request->date_to);
        if ($request->filled('status')) $query->where('status', $request->status);

        $data = $query->latest()->get();
        $type = $request->get('type', 'csv');

        return $this->processExport($data, $type, 'director_report_' . date('Ymd'));
    }

    public function profile()
    {
        $director = Auth::guard('director')->user();
        return view('director.profile', compact('director'));
    }

    public function updateProfile(Request $request)
    {
        $director = Auth::guard('director')->user();

        $request->validate([
            'director_name' => 'required|string|max:255',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $director->director_name = $request->director_name;

        if ($request->filled('password')) {
            $director->password = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        if ($request->hasFile('profile_photo')) {
            $path = \App\Support\ProfilePhoto::store($request->file('profile_photo'), 'profile_photos');
            $director->profile_photo = $path;
        }

        $director->save();

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }

    public function updateSecurity(Request $request)
    {
        $request->validate([
            'security_question' => 'required|string',
            'security_answer' => 'required|string',
        ]);

        $director = Auth::guard('director')->user();
        $director->update([
            'security_question' => $request->security_question,
            'security_answer' => \Illuminate\Support\Facades\Hash::make($request->security_answer),
        ]);

        return back()->with('success', 'Security question updated successfully.');
    }

    public function exportAssignments(Request $request, $type)
    {
        $directorId = Auth::guard('director')->id();
        $data = VehicleRequest::where('director_id', $directorId)
            ->where('director_accepted', false)
            ->with(['vehicle', 'driver'])
            ->latest()
            ->get();

        return $this->processExport($data, $type, 'pending_assignments');
    }

    public function exportHistory(Request $request, $type)
    {
        $directorId = Auth::guard('director')->id();
        $data = VehicleRequest::where('director_id', $directorId)
            ->with(['vehicle', 'driver'])
            ->latest()
            ->get();

        return $this->processExport($data, $type, 'assignment_history');
    }

    private function processExport($data, $type, $filename)
    {
        if ($type == 'csv' || $type == 'excel') {
             $headers = [
                "Content-type"        => "text/csv",
                "Content-Disposition" => "attachment; filename=$filename.csv",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0"
            ];
            $columns = ['ID', 'Vehicle', 'Driver', 'Destination', 'Start Time', 'Status'];

            $callback = function() use($data, $columns) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $columns);
                foreach ($data as $row) {
                    fputcsv($file, [
                        $row->id, 
                        $row->vehicle->name ?? 'N/A', 
                        $row->driver->name ?? 'N/A', 
                        $row->destination, 
                        $row->start_at, 
                        $row->status
                    ]);
                }
                fclose($file);
            };
            return response()->stream($callback, 200, $headers);
        }
        
        return redirect()->back()->with('info', 'Export to ' . strtoupper($type) . ' is under maintenance.');
    }
}
