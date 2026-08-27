<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:manage_departments,admin');
    }

    /**
     * Display a listing of departments.
     */
    public function index(Request $request)
    {
        $query = Department::withCount('employees')
            ->with('departmentHead')
            ->where('company_name', auth()->user()->company_name);

        // Filter by name
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        // Filter by department head
        if ($request->filled('head')) {
            $query->whereHas('departmentHead', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->head . '%');
            });
        }

        // Date filters
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $departments = $query->latest()
            ->paginate(15)
            ->appends($request->all());
        
        return view('admin.department.index', compact('departments'));
    }

    /**
     * Show the form for creating a new department.
     */
    public function create()
    {
        $heads = \App\Models\DepartmentHead::where('company_name', auth()->user()->company_name)->get();
        return view('admin.department.create', compact('heads'));
    }

    /**
     * Store a newly created department.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('departments')->where(function ($query) {
                    return $query->where('company_name', auth()->user()->company_name);
                }),
            ],
            'description' => 'nullable|string',
        ]);

        // ✅ Automatically attach company name from logged-in admin
        $validated['company_name'] = auth()->user()->company_name;

        $department = Department::create($validated);

        // ✅ Assign Department Head if selected
        if ($request->filled('department_head_id')) {
            \App\Models\DepartmentHead::where('id', $request->department_head_id)
                ->update(['department_id' => $department->id, 'department' => $department->name]);
        }

        return redirect()->route('admin.department.index')
            ->with('success', 'Department created successfully.');
    }

    /**
     * Show the form for editing the specified department.
     */
    public function edit(Department $department)
    {
        $heads = \App\Models\DepartmentHead::where('company_name', auth()->user()->company_name)->get();
        return view('admin.department.edit', compact('department', 'heads'));
    }

    /**
     * Update the specified department.
     */
    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('departments')->ignore($department->id)->where(function ($query) {
                    return $query->where('company_name', auth()->user()->company_name);
                }),
            ],
            'description' => 'nullable|string',
        ]);

        // ✅ Keep company name unchanged (security)
        $validated['company_name'] = $department->company_name;

        $department->update($validated);

        // ✅ Handle Department Head assignment
        if ($request->filled('department_head_id')) {
            // Clear existing head for this department
            \App\Models\DepartmentHead::where('department_id', $department->id)->update(['department_id' => null]);
            
            // Set new head
            \App\Models\DepartmentHead::where('id', $request->department_head_id)
                ->update(['department_id' => $department->id, 'department' => $department->name]);
        } else {
            // If explicitly set to empty, clear
            \App\Models\DepartmentHead::where('department_id', $department->id)->update(['department_id' => null]);
        }

        return redirect()->route('admin.department.index')
            ->with('success', 'Department updated successfully.');
    }

    /**
     * Remove the specified department.
     */
    public function destroy(Department $department)
    {
        // ✅ Check if department has a department head assigned
        if ($department->isAssigned()) {
            return redirect()->route('admin.department.index')
                ->with('error', 'Cannot delete department with assigned department head.');
        }

        // ✅ Check if department has employees
        if ($department->employees()->count() > 0) {
            return redirect()->route('admin.department.index')
                ->with('error', 'Cannot delete department with employees.');
        }

        $department->delete();

        return redirect()->route('admin.department.index')
            ->with('success', 'Department deleted successfully.');
    }
}
