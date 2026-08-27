<?php

namespace App\Http\Controllers\DepartmentHead;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EmployeeRequest;
use App\Models\VehicleRequest;
use App\Models\DepartmentHead;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DepartmentHeadDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view_all_requests,department_head')->only(['viewRequests', 'showRequest']);
        $this->middleware('permission:approve_requests,department_head')->only(['approveRequest']);
        $this->middleware('permission:reject_requests,department_head')->only(['rejectRequest']);
        $this->middleware('permission:view_department_reports,department_head')->only(['reports', 'exportReports']);
        $this->middleware('permission:create_vehicle_req,department_head')->only(['createRequest', 'storeRequest']);
    }

    public function index()
    {
        $user = Auth::guard('department_head')->user();
        $dept = $user->department;

        $pendingCount = EmployeeRequest::whereHas('employee', function($q) use ($dept) {
                $q->where('department', $dept);
            })->where(function($q) {
                $q->where('dept_head_status', 'pending')->orWhereNull('dept_head_status');
            })->count();
            
        $totalCount = EmployeeRequest::whereHas('employee', function($q) use ($dept) {
                $q->where('department', $dept);
            })->count();
            
        $approvedCount = EmployeeRequest::whereHas('employee', function($q) use ($dept) {
                $q->where('department', $dept);
            })->where('dept_head_status', 'approved')->count();
            
        $rejectedCount = EmployeeRequest::whereHas('employee', function($q) use ($dept) {
                $q->where('department', $dept);
            })->where('dept_head_status', 'rejected')->count();

        $recentRequests = EmployeeRequest::whereHas('employee', function($q) use ($dept) {
                $q->where('department', $dept);
            })->with('employee')
            ->latest()
            ->take(5)
            ->get();

        // Fetch Performance Trends (Department Requests Last 6 Months)
        $performanceTrends = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            
            $baseQuery = EmployeeRequest::whereHas('employee', function($q) use ($dept) {
                $q->where('department', $dept);
            })
            ->whereMonth('created_at', $month->month)
            ->whereYear('created_at', $month->year);

            $performanceTrends[] = [
                'month' => $month->format('M'),
                'approved' => (clone $baseQuery)->where('dept_head_status', 'approved')->count(),
                'pending' => (clone $baseQuery)->where(function($q) {
                    $q->where('dept_head_status', 'pending')->orWhereNull('dept_head_status');
                })->count(),
                'rejected' => (clone $baseQuery)->where('dept_head_status', 'rejected')->count(),
            ];
        }

        return view('department_head.dashboard', compact(
            'user',
            'pendingCount', 
            'totalCount', 
            'approvedCount', 
            'rejectedCount', 
            'recentRequests',
            'performanceTrends'
        ));
    }

    // Show profile
    public function profile()
    {
        $user = Auth::guard('department_head')->user();
        return view('department_head.profile', compact('user'));
    }

    // Update profile
    public function updateProfile(Request $request)
    {
        $user = Auth::guard('department_head')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:department_head,email,' . $user->id,
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            // Delete old photo if exists
            if ($user->profile_photo) {
                Storage::disk('public')->delete($user->profile_photo);
            }

            // Store new photo
            $path = $request->file('profile_photo')->store('profiles/department_heads', 'public');
            $data['profile_photo'] = $path;
        }

        // Update password if provided
        if ($request->filled('password')) {
            $request->validate([
                'password' => 'min:6|confirmed',
            ]);
            $data['password'] = bcrypt($request->password);
        }

        $user->update($data);

        return redirect()->route('department.profile')->with('success', 'Profile updated successfully!');
    }

    public function updateSecurity(Request $request)
    {
        $request->validate([
            'security_question' => 'required|string',
            'security_answer' => 'required|string',
        ]);

        $user = Auth::guard('department_head')->user();
        $user->update([
            'security_question' => $request->security_question,
            'security_answer' => \Illuminate\Support\Facades\Hash::make($request->security_answer),
        ]);

        return back()->with('success', 'Security question updated successfully.');
    }

    // View employee requests
    public function viewRequests(Request $request)
    {
        // Mark all employee request notifications as read
        Notification::where('user_id', Auth::guard('department_head')->id())
            ->where('type', 'new_employee_request')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $user = Auth::guard('department_head')->user();
        $dept = $user->department;

        $query = EmployeeRequest::whereHas('employee', function($q) use ($dept) {
                $q->where('department', $dept);
            })->with(['employee', 'driver', 'vehicle'])
            ->whereNotNull('employee_id');

        // Filter by status if provided in query string
        if ($request->filled('status')) {
            $query->where('dept_head_status', $request->status);
        }

        if ($request->filled('date')) {
            $query->whereDate('start_at', $request->date);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('purpose', 'like', "%{$search}%")
                  ->orWhere('destination', 'like', "%{$search}%")
                  ->orWhere('start_location', 'like', "%{$search}%")
                  ->orWhereHas('employee', function($eq) use ($search) {
                      $eq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $requests = $query->latest()->paginate(15);

        return view('department_head.requests', compact('requests'));
    }

    public function exportRequests(Request $request, $type)
    {
        $user = Auth::guard('department_head')->user();
        $dept = $user->department;

        $query = EmployeeRequest::whereHas('employee', function($q) use ($dept) {
                $q->where('department', $dept);
            })->with(['employee', 'driver', 'vehicle'])
            ->whereNotNull('employee_id');

        if ($request->filled('status')) $query->where('dept_head_status', $request->status);
        if ($request->filled('date')) $query->whereDate('start_at', $request->date);
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('purpose', 'like', "%{$search}%")
                  ->orWhere('destination', 'like', "%{$search}%")
                  ->orWhere('start_location', 'like', "%{$search}%")
                  ->orWhereHas('employee', function($eq) use ($search) {
                      $eq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $data = $query->latest()->get();

        if ($type == 'pdf') {
            $pdf = \PDF::loadView('department_head.requests_export_pdf', compact('data'));
            return $pdf->download('employee_requests.pdf');
        }

        if ($type == 'csv' || $type == 'excel') {
            $filename = "employee_requests." . ($type == 'excel' ? 'xls' : 'csv');
            $headers = [
                "Content-type"        => "text/csv",
                "Content-Disposition" => "attachment; filename=$filename",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0"
            ];
            $columns = ['ID', 'Employee', 'From', 'To', 'Purpose', 'Status', 'Date'];
            $callback = function() use($data, $columns) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $columns);
                foreach ($data as $row) {
                    fputcsv($file, [
                        $row->id, 
                        $row->employee->name ?? 'N/A', 
                        $row->start_location, 
                        $row->destination ?? $row->end_location, 
                        $row->purpose, 
                        $row->dept_head_status ?? 'pending', 
                        \Carbon\Carbon::parse($row->start_at)->format('Y-m-d H:i')
                    ]);
                }
                fclose($file);
            };
            return response()->stream($callback, 200, $headers);
        }

        if ($type == 'html') {
            return view('department_head.requests_export_pdf', compact('data', 'type'));
        }

        return redirect()->back();
    }

    public function downloadSingleRequestPdf($id)
    {
        $user = Auth::guard('department_head')->user();
        $dept = $user->department;

        $request = EmployeeRequest::whereHas('employee', function($q) use ($dept) {
                $q->where('department', $dept);
            })->with(['employee', 'driver', 'vehicle'])
            ->findOrFail($id);

        $pdf = \PDF::loadView('department_head.single_request_pdf', compact('request'));
        return $pdf->download('request_#'.$request->id.'.pdf');
    }

    // Approve request
    public function approveRequest($id)
    {
        $user = Auth::guard('department_head')->user();
        $dept = $user->department;

        $request = EmployeeRequest::whereHas('employee', function($q) use ($dept) {
                $q->where('department', $dept);
            })->findOrFail($id);
        
        $request->update([
            'dept_head_status' => 'approved',
            'status' => 'pending', // Ensure global status is pending for Vehicle Manager
            'dept_head_approved_at' => now(),
            'dept_head_id' => Auth::guard('department_head')->id(),
        ]);

        // Notify Vehicle Managers
        $vehicleManagers = \App\Models\VehicleManager::where('company_name', $user->company_name)->get();
        foreach ($vehicleManagers as $vm) {
            \App\Models\Notification::create([
                'user_id' => $vm->id,
                'user_type' => 'App\Models\VehicleManager',
                'type' => 'approved_employee_request',
                'message' => "Department Head approved a request from " . ($request->employee->name ?? 'Staff'),
                'link' => route('vehicle_manager.requests.employee'),
                'is_read' => false,
            ]);
        }

        return redirect()->back()->with('success', 'Request approved successfully!');
    }
    
    // AJAX: Get Employees by Department
    public function getEmployeesByDepartment(Request $request)
    {
        $department = $request->input('department');
        $user = Auth::guard('department_head')->user();
        
        $employees = \App\Models\Employee::where('company_name', $user->company_name)
            ->where('department', $department)
            ->select('id', 'name', 'email')
            ->get();
            
        return response()->json($employees);
    }

    // Show detailed request view
    public function showRequest($id)
    {
        $user = Auth::guard('department_head')->user();
        $dept = $user->department;

        $request = EmployeeRequest::whereHas('employee', function($q) use ($dept) {
                $q->where('department', $dept);
            })->with(['employee', 'driver', 'vehicle'])
            ->findOrFail($id);

        $connection = \App\Models\DataConnection::where('request_id', $id)
            ->where('request_type', 'employee')
            ->first();

        return view('department_head.view_request', compact('request', 'connection'));
    }

    // Reject request
    public function rejectRequest(Request $req, $id)
    {
        $user = Auth::guard('department_head')->user();
        $dept = $user->department;

        $request = EmployeeRequest::whereHas('employee', function($q) use ($dept) {
                $q->where('department', $dept);
            })->findOrFail($id);
        
        $req->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $request->update([
            'dept_head_status' => 'rejected',
            'status' => 'rejected', // Globally reject the request
            'dept_head_rejected_at' => now(),
            'dept_head_id' => Auth::guard('department_head')->id(),
            'dept_head_rejection_reason' => $req->rejection_reason,
        ]);

        return redirect()->route('department.requests')->with('success', 'Request rejected!');
    }

    // Edit employee request
    public function editEmployeeRequest($id)
    {
        $user = Auth::guard('department_head')->user();
        $dept = $user->department;

        $request = EmployeeRequest::whereHas('employee', function($q) use ($dept) {
                $q->where('department', $dept);
            })->findOrFail($id);

        $cars = \App\Models\Car::where('company_name', $user->company_name)
            ->where('is_active', true)
            ->get();

        return view('department_head.edit_employee_request', compact('request', 'cars'));
    }

    // Update employee request
    public function updateEmployeeRequest(Request $req, $id)
    {
        $user = Auth::guard('department_head')->user();
        $dept = $user->department;

        $request = EmployeeRequest::whereHas('employee', function($q) use ($dept) {
                $q->where('department', $dept);
            })->findOrFail($id);

        $req->validate([
            'destination' => 'required|string|max:255',
            'start_location' => 'required|string|max:255',
            'purpose' => 'required|string',
            'passenger_name' => 'required|string|max:1000',
            'vehicle_id' => 'nullable|exists:cars,id',
        ]);

        $request->update([
            'end_location' => $req->destination,
            'start_location' => $req->start_location,
            'purpose' => $req->purpose,
            'passenger_name' => $req->passenger_name,
            'vehicle_id' => $req->vehicle_id,
        ]);

        return redirect()->route('department.requests')->with('success', 'Employee request updated successfully!');
    }

    // Destroy employee request
    public function destroyEmployeeRequest($id)
    {
        $user = Auth::guard('department_head')->user();
        $dept = $user->department;

        $request = EmployeeRequest::whereHas('employee', function($q) use ($dept) {
                $q->where('department', $dept);
            })->findOrFail($id);

        $request->delete();

        return redirect()->route('department.requests')->with('success', 'Employee request deleted successfully!');
    }
    // Show available cars (renamed logically to Status in sidebar)
    public function availableCars(Request $request)
    {
        $user = Auth::guard('department_head')->user();
        $query = \App\Models\Car::where('company_name', $user->company_name)
            ->where('is_active', true)
            ->where('is_available', true)
            ->whereIn('maintenance_status', ['none', 'scheduled']);

        // Advanced Filtering for Cars
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('plate_number', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%");
            });
        }

        if ($request->filled('plate')) {
            $query->where('plate_number', 'like', "%{$request->plate}%");
        }

        if ($request->filled('type')) {
            $query->where('type', 'like', "%{$request->type}%");
        }

        if ($request->filled('capacity')) {
            $query->where('capacity', '>=', $request->capacity);
        }

        $cars = $query->latest()->paginate(12)->appends($request->all());
            
        return view('department_head.available_cars', compact('cars', 'user'));
    }

    public function createRequest()
    {
        $user = Auth::guard('department_head')->user();
        
        $latestRequest = VehicleRequest::where('department_head_id', $user->id)
            ->latest()
            ->first();

        $hasPending = $latestRequest && in_array($latestRequest->status, ['pending', 'Pending']);

        $departments = \App\Models\Department::where('company_name', $user->company_name)->get();
        return view('department_head.create_request', compact('departments', 'hasPending'));
    }

    // Store new request
    public function storeRequest(Request $request)
    {
        // Check for existing pending request
        $latestRequest = VehicleRequest::where('department_head_id', Auth::guard('department_head')->id())
            ->latest()
            ->first();

        $hasPending = $latestRequest && in_array($latestRequest->status, ['pending', 'Pending']);

        if ($hasPending) {
            return redirect()->back()->with('error', 'You already have a pending request. Please wait for a response before submitting another.');
        }

        $request->validate([
            'destination' => 'required|string|max:255',
            'start_location' => 'required|string|max:255',
            'start_time' => 'required', // Uses start_time for compatibility with JS
            'end_time' => 'required|after_or_equal:start_time',
            'purpose' => 'required|string',
            'passenger_name' => 'required|string|max:1000',
            'vehicle_id' => 'nullable|exists:cars,id',
            'calendar_mode' => 'required|string|in:gc,ec',
            'start_at_ec' => 'nullable|string',
            'end_at_ec' => 'nullable|string',
        ]);

        $vehicleRequest = VehicleRequest::create([
            'department_head_id' => Auth::guard('department_head')->id(),
            'end_location' => $request->destination,
            'start_location' => $request->start_location,
            'start_at' => $request->start_time,
            'end_at' => $request->end_time,
            'purpose' => $request->purpose,
            'passenger_name' => $request->passenger_name,
            'vehicle_id' => $request->vehicle_id, 
            'status' => 'pending', 
            'calendar_mode' => $request->calendar_mode,
            'start_at_ec' => $request->start_at_ec,
            'end_at_ec' => $request->end_at_ec,
        ]);

        // Create notification for super admins about new vehicle request
        \App\Helpers\NotificationManager::createVehicleRequestNotification($vehicleRequest);

        $user = Auth::guard('department_head')->user();

        // Notify Vehicle Managers
        $vehicleManagers = \App\Models\VehicleManager::where('company_name', $user->company_name)->get();
        foreach ($vehicleManagers as $vm) {
            \App\Models\Notification::create([
                'user_id' => $vm->id,
                'user_type' => 'App\Models\VehicleManager',
                'type' => 'new_vehicle_request',
                'message' => "New vehicle request from Department Head: " . $user->name,
                'link' => route('vehicle_manager.requests.department_head'),
                'is_read' => false,
            ]);
        }

        return redirect()->route('department.my_requests')->with('success', 'Request submitted successfully!');
    }

    // View my own requests
    public function myRequests(Request $request)
    {
        // Mark status update notifications as read
        Notification::where('user_id', Auth::guard('department_head')->id())
            ->where('type', 'request_status_update')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $query = VehicleRequest::with(['vehicle', 'driver'])
            ->where('department_head_id', Auth::guard('department_head')->id());

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date')) {
            $query->whereDate('start_at', $request->date);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('purpose', 'like', "%{$search}%")
                  ->orWhere('end_location', 'like', "%{$search}%")
                  ->orWhere('start_location', 'like', "%{$search}%");
            });
        }

        $requests = $query->latest()->paginate(15);
        
        foreach($requests as $req) {
            $req->connection = \App\Models\DataConnection::where('request_id', $req->id)
                ->where('request_type', 'vehicle')
                ->first();
        }

        return view('department_head.my_requests', compact('requests'));
    }

    public function exportMyRequests(Request $request, $type)
    {
        $query = VehicleRequest::with(['vehicle', 'driver'])
            ->where('department_head_id', Auth::guard('department_head')->id());

        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('date')) $query->whereDate('start_at', $request->date);
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('purpose', 'like', "%{$search}%")
                  ->orWhere('end_location', 'like', "%{$search}%")
                  ->orWhere('start_location', 'like', "%{$search}%");
            });
        }

        $data = $query->latest()->get();

        if ($type == 'pdf') {
            $pdf = \PDF::loadView('department_head.my_requests_export_pdf', compact('data'));
            return $pdf->download('my_vehicle_requests.pdf');
        }

        if ($type == 'csv' || $type == 'excel') {
            $filename = "my_vehicle_requests." . ($type == 'excel' ? 'xls' : 'csv');
            $headers = [
                "Content-type"        => "text/csv",
                "Content-Disposition" => "attachment; filename=$filename",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0"
            ];
            $columns = ['ID', 'From', 'To', 'Purpose', 'Status', 'Date'];
            $callback = function() use($data, $columns) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $columns);
                foreach ($data as $row) {
                    fputcsv($file, [
                        $row->id, 
                        $row->start_location, 
                        $row->end_location ?? $row->destination, 
                        $row->purpose, 
                        $row->status, 
                        \Carbon\Carbon::parse($row->start_at)->format('Y-m-d H:i')
                    ]);
                }
                fclose($file);
            };
            return response()->stream($callback, 200, $headers);
        }

        if ($type == 'html') {
            return view('department_head.my_requests_export_pdf', compact('data', 'type'));
        }

        return redirect()->back();
    }

    public function editMyRequest($id)
    {
        $user = Auth::guard('department_head')->user();
        $request = VehicleRequest::where('department_head_id', $user->id)
            ->findOrFail($id);
            
        $cars = \App\Models\Car::where('company_name', $user->company_name)
            ->where('is_active', true)
            ->get(); // Fetch all active cars, not just available, in case the one assigned is now busy or they want to keep the current one

        return view('department_head.edit_my_request', compact('request', 'cars'));
    }

    public function updateMyRequest(Request $req, $id)
    {
        $request = VehicleRequest::where('department_head_id', Auth::guard('department_head')->id())
            ->findOrFail($id);

        $req->validate([
            'destination' => 'required|string|max:255',
            'start_location' => 'required|string|max:255',
            'purpose' => 'required|string',
            'passenger_name' => 'required|string|max:255',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'calendar_mode' => 'required|in:gc,ec',
            'vehicle_id' => 'nullable|exists:cars,id',
        ]);

        $request->update([
            'end_location' => $req->destination,
            'start_location' => $req->start_location,
            'purpose' => $req->purpose,
            'passenger_name' => $req->passenger_name,
            'vehicle_id' => $req->vehicle_id,
            'start_at' => $req->start_time,
            'end_at' => $req->end_time,
            'calendar_mode' => $req->calendar_mode,
            'start_at_ec' => $req->start_at_ec,
            'end_at_ec' => $req->end_at_ec,
        ]);

        return redirect()->route('department.my_requests')->with('success', 'Request updated successfully!');
    }

    public function destroyMyRequest($id)
    {
        $request = VehicleRequest::where('department_head_id', Auth::guard('department_head')->id())
            ->findOrFail($id);

        $request->delete();

        return redirect()->route('department.my_requests')->with('success', 'Request deleted successfully!');
    }

    public function downloadMyPersonalRequestPdf($id)
    {
        $request = VehicleRequest::where('department_head_id', Auth::guard('department_head')->id())
            ->with(['driver', 'vehicle'])
            ->findOrFail($id);

        $pdf = \PDF::loadView('department_head.single_personal_request_pdf', compact('request'));
        return $pdf->download('my_request_#'.$request->id.'.pdf');
    }

    // Reports View
    public function reports(Request $request)
    {
        $user = Auth::guard('department_head')->user();
        
        // Get employees under this department
        $employees = \App\Models\Employee::where('department', $user->department)->get();
        $employeeIds = $employees->pluck('id');

        // Build query with filters
        $query = EmployeeRequest::with(['employee', 'driver'])
            ->whereIn('employee_id', $employeeIds);

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('start_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('start_at', '<=', $request->date_to);
        }

        // Filter by employee name
        if ($request->filled('employee_name')) {
            $query->whereHas('employee', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->employee_name . '%');
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'pending') {
                $query->where(function($q) {
                    $q->whereNull('dept_head_status')
                      ->orWhere('dept_head_status', 'pending');
                });
            } else {
                $query->where('dept_head_status', $request->status);
            }
        }

        $requests = $query->latest()->get();

        // Calculate Stats
        $stats = [
            'total_employees' => $employees->count(),
            'total_requests' => $requests->count(),
            'approved' => $requests->where('dept_head_status', 'approved')->count(),
            'rejected' => $requests->where('dept_head_status', 'rejected')->count(),
            'pending' => $requests->filter(function($req) {
                return $req->dept_head_status == 'pending' || $req->dept_head_status == null;
            })->count(),
            'head_name' => $user->name,
            'department_name' => $user->department,
        ];

        return view('department_head.reports.index', compact('requests', 'stats', 'employees'));
    }

    // Export Reports
    public function exportReports(Request $request) 
    {
        $user = Auth::guard('department_head')->user();
        $dept = $user->department;

        // Get employees under this department
        $employees = \App\Models\Employee::where('department', $dept)->get();
        $employeeIds = $employees->pluck('id');

        // Build query with filters (same as reports method)
        $query = EmployeeRequest::with(['employee'])
            ->whereIn('employee_id', $employeeIds)
            ->whereNotNull('employee_id');

        // Apply filters
        if ($request->filled('date_from')) {
            $query->whereDate('start_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('start_at', '<=', $request->date_to);
        }
        if ($request->filled('employee_name')) {
            $query->whereHas('employee', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->employee_name . '%');
            });
        }
        if ($request->filled('status')) {
            if ($request->status === 'pending') {
                $query->where(function($q) {
                    $q->whereNull('dept_head_status')
                      ->orWhere('dept_head_status', 'pending');
                });
            } else {
                $query->where('dept_head_status', $request->status);
            }
        }

        $requests = $query->latest()->get();

        // Check export type
        $type = $request->get('type', 'csv');

        if ($type === 'pdf') {
            // Calculate stats for PDF
            $stats = [
                'total_employees' => $employees->count(),
                'total_requests' => $requests->count(),
                'approved' => $requests->where('dept_head_status', 'approved')->count(),
                'rejected' => $requests->where('dept_head_status', 'rejected')->count(),
                'pending' => $requests->filter(function($req) {
                    return $req->dept_head_status == 'pending' || $req->dept_head_status == null;
                })->count(),
                'head_name' => $user->name,
                'department_name' => $dept,
            ];

            $pdf = \PDF::loadView('department_head.reports.report_pdf', compact('requests', 'stats'));
            return $pdf->download('department_report_'.date('Y-m-d').'.pdf');
        }

        // CSV Export
        $filename = "department_requests_" . date('Y-m-d') . ".csv";

        $handle = fopen('php://memory', 'w+');
        
        // Add BOM for Excel UTF-8 compatibility
        fputs($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

        // Header
        fputcsv($handle, ['ID', 'Employee Name', 'Route', 'Date', 'Purpose', 'Status', 'Processed Date']);

        foreach($requests as $req) {
            fputcsv($handle, [
                $req->id,
                $req->employee->name ?? 'Unknown',
                ($req->start_location ?? 'N/A') . ' to ' . ($req->end_location ?? $req->destination ?? 'N/A'),
                $req->start_at,
                $req->purpose,
                ucfirst($req->dept_head_status ?? 'pending'),
                $req->dept_head_approved_at ?? $req->dept_head_rejected_at ?? '-'
            ]);
        }

        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);

        return response($content)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', "attachment; filename=\"$filename\"");
    }

    // Send Report to Admin
    public function sendReportToAdmin(Request $request)
    {
        $user = Auth::guard('department_head')->user();
        $dept = $user->department;

        // Get employees under this department
        $employees = \App\Models\Employee::where('department', $dept)->get();
        $employeeIds = $employees->pluck('id');

        // Parse filters from hidden input
        $filters = json_decode($request->filters, true) ?? [];

        // Build query with filters
        $query = EmployeeRequest::with(['employee'])
            ->whereIn('employee_id', $employeeIds)
            ->whereNotNull('employee_id');

        // Apply filters
        if (isset($filters['date_from']) && $filters['date_from']) {
            $query->whereDate('start_at', '>=', $filters['date_from']);
        }
        if (isset($filters['date_to']) && $filters['date_to']) {
            $query->whereDate('start_at', '<=', $filters['date_to']);
        }
        if (isset($filters['employee_name']) && $filters['employee_name']) {
            $query->whereHas('employee', function($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['employee_name'] . '%');
            });
        }
        if (isset($filters['status']) && $filters['status']) {
            if ($filters['status'] === 'pending') {
                $query->where(function($q) {
                    $q->whereNull('dept_head_status')
                      ->orWhere('dept_head_status', 'pending');
                });
            } else {
                $query->where('dept_head_status', $filters['status']);
            }
        }

        $requests = $query->latest()->get();

        // Calculate stats
        $stats = [
            'total_employees' => $employees->count(),
            'total_requests' => $requests->count(),
            'approved' => $requests->where('dept_head_status', 'approved')->count(),
            'rejected' => $requests->where('dept_head_status', 'rejected')->count(),
            'pending' => $requests->filter(function($req) {
                return $req->dept_head_status == 'pending' || $req->dept_head_status == null;
            })->count(),
            'head_name' => $user->name,
            'department_name' => $dept,
        ];

        // Generate PDF
        $pdf = \PDF::loadView('department_head.reports.report_pdf', compact('requests', 'stats'));
        $pdfContent = $pdf->output();

        // Save PDF to storage
        $pdfFileName = 'reports/department_report_' . $user->id . '_' . time() . '.pdf';
        \Storage::disk('public')->put($pdfFileName, $pdfContent);

        // Save report to database
        $sentReport = \App\Models\SentReport::create([
            'department_head_id' => $user->id,
            'department_head_name' => $user->name,
            'department' => $dept,
            'company_name' => $user->company_name,
            'message' => $request->message,
            'filters' => $filters,
            'stats' => $stats,
            'pdf_path' => $pdfFileName,
            'total_requests' => $stats['total_requests'],
            'approved_count' => $stats['approved'],
            'rejected_count' => $stats['rejected'],
            'pending_count' => $stats['pending'],
            'is_read' => false,
        ]);

        // Get all admins from the same company
        $admins = \App\Models\Admin::where('company_name', $user->company_name)->get();

        if ($admins->isEmpty()) {
            return redirect()->route('department.reports')->with('warning', 'Report saved, but no administrators found to email.');
        }

        // Send email to each admin
        $sentCount = 0;
        foreach ($admins as $admin) {
            try {
                \Mail::send('emails.report_notification', [
                    'admin_name' => $admin->name,
                    'dept_head_name' => $user->name,
                    'department' => $dept,
                    'custom_message' => $request->message,
                    'stats' => $stats,
                    'report_id' => $sentReport->id,
                ], function($mail) use ($admin, $pdfContent, $dept) {
                    $mail->to($admin->email)
                         ->subject('Department Report from ' . $dept)
                         ->attachData($pdfContent, 'department_report_'.date('Y-m-d').'.pdf', [
                             'mime' => 'application/pdf',
                         ]);
                });
                
                $sentCount++;
                // Prevent rate limiting (Mailtrap/SMTP) - Increased to 3s
                sleep(3);
            } catch (\Exception $e) {
                // Log error or continue. 
                // We don't want to crash the whole request if one email fails due to rate limit.
                \Log::error("Failed to send report email to {$admin->email}: " . $e->getMessage());
            }
        }

        if ($sentCount == 0) {
             return redirect()->route('department.reports')->with('warning', 'Report saved, but failed to send emails due to server limits.');
        }

        return redirect()->route('department.reports')->with('success', 'Report sent to admin successfully!');
    }
}
