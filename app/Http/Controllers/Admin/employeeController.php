<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Bureau;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:manage_employees,admin');
    }

    public function index()
    {
        $employees = Employee::with('bureau')
            ->where('company_name', auth()->user()->company_name)
            ->latest()->get();
        return view('admin.employee.index', compact('employees'));
    }

    public function create()
    {
        $bureaus = Bureau::all();
        return view('admin.employee.create', compact('bureaus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'bureau_id' => 'required|exists:bureaus,id',
            'position' => 'nullable|string',
        ]);

        $data = $request->all();
        $data['company_name'] = auth()->user()->company_name;
        $data['is_fuel_manager'] = $request->has('is_fuel_manager') ? 1 : 0;
        Employee::create($data);

        return redirect()->route('employee.index')->with('success', 'Employee created successfully.');
    }

    public function edit(Employee $employee)
    {
        $bureaus = Bureau::all();
        return view('admin.employee.edit', compact('employee', 'bureaus'));
    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $employee->id,
            'bureau_id' => 'required|exists:bureaus,id',
            'position' => 'nullable|string',
        ]);

        $data = $request->all();
        $data['is_fuel_manager'] = $request->has('is_fuel_manager') ? 1 : 0;
        $employee->update($data);

        return redirect()->route('employee.index')->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return back()->with('success', 'Employee deleted successfully.');
    }
}
