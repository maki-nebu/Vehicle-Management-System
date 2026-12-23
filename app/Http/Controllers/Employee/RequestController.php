<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EmployeeRequest;
use App\Models\Notification;
use App\Models\DepartmentHead;
use App\Models\Car;
use App\Models\Driver;
use Illuminate\Support\Facades\Auth;
use PDF;

class RequestController extends Controller
{
    public function index(Request $request)
    {
        // Mark status update notifications as read
        Notification::where('user_id', Auth::guard('employee')->id())
            ->where('user_type', 'App\Models\Employee')
            ->where('type', 'request_status_update')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $query = EmployeeRequest::where('employee_id', Auth::guard('employee')->id());

        // Filtering by Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtering by Location (Start or End)
        if ($request->filled('location')) {
            $loc = $request->location;
            $query->where(function($q) use ($loc) {
                $q->where('start_location', 'like', "%{$loc}%")
                  ->orWhere('end_location', 'like', "%{$loc}%");
            });
        }

        // Filtering by Date
        if ($request->filled('date')) {
            $query->whereDate('start_at', $request->date);
        }

        // Global search (if any)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('start_location', 'like', "%{$search}%")
                  ->orWhere('end_location', 'like', "%{$search}%")
                  ->orWhere('purpose', 'like', "%{$search}%");
            });
        }

        $requests = $query->latest()->paginate(10);

        return view('employee.requests', compact('requests'));
    }

    public function availableCars(Request $request)
    {
        $user = Auth::guard('employee')->user();
        $query = Car::where('company_name', $user->company_name)
            ->where('is_active', true)
            ->where('is_available', true)
            ->whereIn('maintenance_status', ['none', 'scheduled']);

        // Advanced Filtering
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

        return view('employee.available_cars', compact('cars'));
    }

    public function create()
    {
        $user = Auth::guard('employee')->user();
        
        $latestRequest = EmployeeRequest::where('employee_id', $user->id)
            ->latest()
            ->first();

        $hasPending = $latestRequest && in_array($latestRequest->status, ['pending', 'Pending']);

        $requests = EmployeeRequest::where('employee_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $departments = \App\Models\Department::where('company_name', $user->company_name)->get();

        return view('employee.create_request', compact('requests', 'departments', 'hasPending'));
    }

    public function store(Request $request)
    {
        // Check for existing pending request
        $latestRequest = EmployeeRequest::where('employee_id', Auth::guard('employee')->id())
            ->latest()
            ->first();

        $hasPending = $latestRequest && in_array($latestRequest->status, ['pending', 'Pending']);

        if ($hasPending) {
            return redirect()->back()->with('error', 'You already have a pending request. Please wait for a response before submitting another.');
        }

        $request->validate([
            'start_location' => 'required|string|max:255',
            'end_location' => 'required|string|max:255',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'purpose' => 'required|string',
            'passenger_name' => 'required|string|max:1000',
            'vehicle_id' => 'nullable|exists:cars,id',
            'calendar_mode' => 'required|string|in:gc,ec',
            'start_at_ec' => 'nullable|string',
            'end_at_ec' => 'nullable|string',
            'is_urgent' => 'nullable|boolean',
        ]);

        $data = [
            'start_location' => $request->start_location,
            'end_location' => $request->end_location,
            'start_at' => $request->start_time,
            'end_at' => $request->end_time,
            'purpose' => $request->purpose,
            'passenger_name' => $request->passenger_name,
            'vehicle_id' => $request->vehicle_id,
            'employee_id' => Auth::guard('employee')->id(),
            'status' => 'pending',
            'calendar_mode' => $request->calendar_mode,
            'start_at_ec' => $request->start_at_ec,
            'end_at_ec' => $request->end_at_ec,
            'is_urgent' => $request->has('is_urgent') ? 1 : 0,
        ];

        // If urgent, we might want to flag dept_head_status as 'bypassed' or similar, 
        // to avoid confusion or blocking. For now, we'll rely on the 'is_urgent' flag in the Admin query.
        // But if we want it to SKIP dept head in logic, we should be careful.
        
        $vehicleRequest = EmployeeRequest::create($data);

        $employee = Auth::guard('employee')->user();
        
        if ($vehicleRequest->is_urgent) {
            // Logic for Urgent Request: Notifies Department Heads (FYI) AND potentially Admin.
            // For now, we keep notifying Department Heads so they know.
            // Admin will see it in their queue due to the query update.
        }

        if (!$vehicleRequest->is_urgent) {
            $departmentHeads = DepartmentHead::where('company_name', $employee->company_name)->get();
            
            foreach ($departmentHeads as $deptHead) {
                Notification::create([
                    'user_id' => $deptHead->id,
                    'user_type' => 'App\Models\DepartmentHead',
                    'type' => 'new_employee_request',
                    'message' => "New vehicle request from {$employee->name}",
                    'link' => route('department.requests'),
                    'is_read' => false,
                ]);
            }
        }

        // Notify Vehicle Managers if Urgent
        if ($vehicleRequest->is_urgent) {
            $vehicleManagers = \App\Models\VehicleManager::where('company_name', $employee->company_name)->get();
            foreach ($vehicleManagers as $vm) {
                Notification::create([
                    'user_id' => $vm->id,
                    'user_type' => 'App\Models\VehicleManager',
                    'type' => 'urgent_employee_request',
                    'message' => "[URGENT] New bypass request from {$employee->name}",
                    'link' => route('vehicle_manager.requests.employee'),
                    'is_read' => false,
                ]);
            }
        }

        // Always notify Super Admins about new requests
        $superAdmins = \App\Models\SuperAdmin::all();
        foreach ($superAdmins as $superAdmin) {
            $urgentLabel = $vehicleRequest->is_urgent ? '[URGENT] ' : '';
            \App\Helpers\NotificationHelper::create(
                $superAdmin->id,
                'App\Models\SuperAdmin',
                'request',
                $urgentLabel . "New vehicle request from {$employee->name} at {$employee->company_name}. From: {$request->start_location} to {$request->end_location}",
                route('super_admin.requests.index'),
                $urgentLabel . 'Vehicle Request Submitted',
                [
                    'employee_name' => $employee->name,
                    'company_name' => $employee->company_name,
                    'start_location' => $request->start_location,
                    'end_location' => $request->end_location,
                    'is_urgent' => $vehicleRequest->is_urgent
                ]
            );
        }

        return redirect()->route('employee.requests')->with('success', 'Request submitted successfully.');
    }

    public function show($id)
    {
        $request = EmployeeRequest::findOrFail($id);
        if ($request->employee_id !== Auth::guard('employee')->id()) {
            abort(403);
        }

        $connection = \App\Models\DataConnection::where('request_id', $id)
            ->where('request_type', 'employee')
            ->first();

        return view('employee.request_show', compact('request', 'connection'));
    }

    public function edit($id)
    {
        $request = EmployeeRequest::findOrFail($id);
        if ($request->employee_id !== Auth::guard('employee')->id()) abort(403);
        
        if ($request->status !== 'pending') {
            return redirect()->back()->with('error', 'Only pending requests can be edited.');
        }

        $user = Auth::guard('employee')->user();
        $cars = Car::where('company_name', $user->company_name)
            ->where('is_active', true)
            ->get();

        return view('employee.edit_request', compact('request', 'cars'));
    }

    public function update(Request $httpRequest, $id)
    {
        $request = EmployeeRequest::findOrFail($id);
        if ($request->employee_id !== Auth::guard('employee')->id()) abort(403);
        if ($request->status !== 'pending') {
            return redirect()->back()->with('error', 'Only pending requests can be updated.');
        }

        $httpRequest->validate([
            'start_location' => 'required|string|max:255',
            'end_location' => 'required|string|max:255',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'purpose' => 'required|string',
            'passenger_name' => 'required|string|max:1000',
            'calendar_mode' => 'required|string|in:gc,ec',
            'vehicle_id' => 'nullable|exists:cars,id',
        ]);

        $request->update([
            'start_location' => $httpRequest->start_location,
            'end_location' => $httpRequest->end_location,
            'start_at' => $httpRequest->start_time,
            'end_at' => $httpRequest->end_time,
            'purpose' => $httpRequest->purpose,
            'passenger_name' => $httpRequest->passenger_name,
            'calendar_mode' => $httpRequest->calendar_mode,
            'start_at_ec' => $httpRequest->start_at_ec,
            'end_at_ec' => $httpRequest->end_at_ec,
            'vehicle_id' => $httpRequest->vehicle_id,
        ]);

        return redirect()->route('employee.requests')->with('success', 'Request updated successfully.');
    }

    public function destroy($id)
    {
        $request = EmployeeRequest::findOrFail($id);
        if ($request->employee_id !== Auth::guard('employee')->id()) abort(403);
        
        $request->delete();
        return redirect()->route('employee.requests')->with('success', 'Request deleted successfully.');
    }

    public function downloadPdf($id)
    {
        $request = EmployeeRequest::findOrFail($id);
        if ($request->employee_id !== Auth::guard('employee')->id()) abort(403);

        $pdf = PDF::loadView('employee.pdf_request', compact('request'));
        return $pdf->download('request_' . $request->id . '.pdf');
    }

    public function export(Request $request, $type)
    {
        $query = EmployeeRequest::where('employee_id', Auth::guard('employee')->id());

        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('location')) {
            $loc = $request->location;
            $query->where(function($q) use ($loc) {
                $q->where('start_location', 'like', "%{$loc}%")->orWhere('end_location', 'like', "%{$loc}%");
            });
        }
        if ($request->filled('date')) $query->whereDate('start_at', $request->date);

        $data = $query->latest()->get();

        if ($type == 'pdf') {
            $pdf = PDF::loadView('employee.export_requests_pdf', compact('data'));
            return $pdf->download('my_requests.pdf');
        }

        if ($type == 'csv') {
            $headers = [
                "Content-type"        => "text/csv",
                "Content-Disposition" => "attachment; filename=my_requests.csv",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0"
            ];
            $columns = ['ID', 'Start Location', 'End Location', 'Start Date', 'Purpose', 'Status'];
            $callback = function() use($data, $columns) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $columns);
                foreach ($data as $row) {
                    fputcsv($file, [$row->id, $row->start_location, $row->end_location, $row->start_at, $row->purpose, $row->status]);
                }
                fclose($file);
            };
            return response()->stream($callback, 200, $headers);
        }

        if ($type == 'html') {
             return view('employee.export_requests_html', compact('data'));
        }

        if ($type == 'excel') {
            $headers = [
                "Content-type"        => "application/vnd.ms-excel",
                "Content-Disposition" => "attachment; filename=my_requests.xls",
            ];
            // Simple approach: CSV as Excel
            $callback = function() use($data) {
                $file = fopen('php://output', 'w');
                fputcsv($file, ['ID', 'Start Location', 'End Location', 'Start Date', 'Purpose', 'Status']);
                foreach ($data as $row) {
                    fputcsv($file, [$row->id, $row->start_location, $row->end_location, $row->start_at, $row->purpose, $row->status]);
                }
                fclose($file);
            };
            return response()->stream($callback, 200, $headers);
        }

        return redirect()->back();
    }
    public function getEmployeesByDepartment(Request $request)
    {
        $departments = $request->input('departments');
        // Ensure $departments is an array
        if (!is_array($departments)) {
            $departments = [$departments];
        }

        $user = Auth::guard('employee')->user();
        
        $employees = \App\Models\Employee::where('company_name', $user->company_name)
            ->whereIn('department', $departments)
            ->select('id', 'name', 'email', 'department')
            ->get();
            
        return response()->json($employees);
    }
    public function reports(Request $request)
    {
        $employeeId = Auth::guard('employee')->id();
        
        $query = EmployeeRequest::where('employee_id', $employeeId);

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
            'total' => EmployeeRequest::where('employee_id', $employeeId)->count(),
            'approved' => EmployeeRequest::where('employee_id', $employeeId)->where('status', 'approved')->count(),
            'completed' => EmployeeRequest::where('employee_id', $employeeId)->where('status', 'completed')->count(),
            'filtered_count' => $requests->count(),
        ];

        return view('employee.reports.index', compact('requests', 'stats'));
    }
}
