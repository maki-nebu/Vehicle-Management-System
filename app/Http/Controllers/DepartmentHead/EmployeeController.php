<?php

namespace App\Http\Controllers\DepartmentHead;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Rules\UniqueGlobalActor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Response;

class EmployeeController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:manage_employees,department_head');
    }

    /**

     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::guard('department_head')->user();
        
        $employees = Employee::where('company_name', $user->company_name)
                             ->where('department', $user->department)
                             ->paginate(10);

        return view('department_head.employees.index', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::guard('department_head')->user();
        $companyName = $user->company_name;
        $roles = Role::where('guard_name', 'employee')->get();
        return view('department_head.employees.create', compact('companyName', 'roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', new UniqueGlobalActor('email')],
            'password' => 'required|string|min:6|confirmed',
            'phone' => ['nullable', 'string', 'max:20', new UniqueGlobalActor('phone')],
            'address' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'profile_photo' => 'nullable|file|max:5120',
            'is_fuel_manager' => 'nullable|boolean',
        ]);

        $user = Auth::guard('department_head')->user();

        $data = $request->except(['profile_photo', 'password_confirmation']);
        $data['password'] = Hash::make($request->password);
        $data['company_name'] = $user->company_name;
        $data['department'] = $user->department;
        $data['bureau_name'] = $user->company_name;
        $data['is_fuel_manager'] = $request->has('is_fuel_manager') ? true : false;

        if ($request->hasFile('profile_photo')) {
            $path = \App\Support\ProfilePhoto::store($request->file('profile_photo'), 'profile_photos');
            $data['profile_photo'] = $path;
        }

        $employee = Employee::create($data);

        // Assign default 'Employee' role if it exists
        $employeeRole = Role::where('name', 'Employee')->where('guard_name', 'employee')->first();
        if ($employeeRole) {
            $employee->assignRole($employeeRole);
        }

        $notice = \App\Services\AccountNotifier::registered(
            $request->email,
            $request->name,
            $request->password,
            'Employee',
            $data['company_name'] ?? null
        );

        return redirect()->route('department.employees.index')->with('success', 'Employee registered successfully.' . $notice);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $employee = Employee::findOrFail($id);
        $user = Auth::guard('department_head')->user();
        $companyName = $user->company_name;
        $roles = Role::where('guard_name', 'employee')->get();
        $employeeRoleId = $employee->roles->first() ? $employee->roles->first()->id : null;
        
        return view('department_head.employees.edit', compact('employee', 'companyName', 'roles', 'employeeRoleId'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $employee = Employee::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'profile_photo' => 'nullable|file|max:5120',
            'is_fuel_manager' => 'nullable|boolean',
        ]);

        $data = $request->except(['password', 'password_confirmation', 'profile_photo']);
        $data['is_fuel_manager'] = $request->has('is_fuel_manager') ? true : false;

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'string|min:6|confirmed',
            ]);
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('profile_photo')) {
            // Delete old photo if exists
            if ($employee->profile_photo) {
                \App\Support\ProfilePhoto::delete($employee->profile_photo);
            }
            $path = \App\Support\ProfilePhoto::store($request->file('profile_photo'), 'profile_photos');
            $data['profile_photo'] = $path;
        }

        $employee->update($data);

        return redirect()->route('department.employees.index')->with('success', 'Employee updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $employee = Employee::findOrFail($id);
        if ($employee->profile_photo) {
            \App\Support\ProfilePhoto::delete($employee->profile_photo);
        }
        $employee->delete();

        return redirect()->route('department.employees.index')->with('success', 'Employee deleted successfully.');
    }

    /**
     * Download employee PDF.
     */
    public function downloadEmployeePdf($id)
    {
        $user = Auth::guard('department_head')->user();
        $employee = Employee::where('company_name', $user->company_name)
                           ->where('department', $user->department)
                           ->with('roles')
                           ->findOrFail($id);

        $pdf = \PDF::loadView('department_head.employees.employee_pdf', compact('employee'));
        return $pdf->download('employee_'.$employee->name.'.pdf');
    }

    /**
     * Export employees list.
     */
    public function exportList(Request $request, $type)
    {
        $user = Auth::guard('department_head')->user();
        
        $query = Employee::where('company_name', $user->company_name)
                         ->where('department', $user->department);

        // Optionally add filtering here if needed

        $data = $query->latest()->get();

        if ($type == 'pdf') {
            $pdf = \PDF::loadView('department_head.employees.export_pdf', compact('data'));
            return $pdf->download('employees_list.pdf');
        }

        if ($type == 'csv' || $type == 'excel') {
            $filename = "employees_list." . ($type == 'excel' ? 'xls' : 'csv');
            $headers = [
                "Content-type"        => "text/csv",
                "Content-Disposition" => "attachment; filename=$filename",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0"
            ];
            $columns = ['ID', 'Name', 'Email', 'Position', 'Phone', 'Created At'];
            $callback = function() use($data, $columns) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $columns);
                foreach ($data as $row) {
                    fputcsv($file, [
                        $row->id, 
                        $row->name, 
                        $row->email, 
                        $row->position, 
                        $row->phone,
                        \Carbon\Carbon::parse($row->created_at)->format('Y-m-d H:i')
                    ]);
                }
                fclose($file);
            };
            return response()->stream($callback, 200, $headers);
        }

        if ($type == 'html') {
            return view('department_head.employees.export_pdf', compact('data', 'type'));
        }

        return redirect()->back();
    }
}
