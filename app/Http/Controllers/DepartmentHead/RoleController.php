<?php

namespace App\Http\Controllers\DepartmentHead;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Auth;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:manage_employee_roles,department_head');
    }

    /**

     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::guard('department_head')->user();
        // Roles for 'department_head' guard
        $roles = Role::where('guard_name', 'department_head')->get();
        return view('department_head.roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $permissions = Permission::where('guard_name', 'department_head')->get();
        
        // Group permissions
        $groupedPermissions = $this->groupPermissions($permissions);
        
        return view('department_head.roles.create', compact('groupedPermissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name',
            'permissions' => 'required|array'
        ]);

        $role = Role::create([
            'name' => $request->name,
            'guard_name' => 'department_head'
        ]);

        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return redirect()->route('department.roles.index')->with('success', 'Role created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $role = Role::findOrFail($id);
        
        // Prevent editing default role if needed
        if ($role->name === 'Primary Department Head') {
            return redirect()->route('department.roles.index')->with('error', 'Primary role cannot be edited.');
        }

        $permissions = Permission::where('guard_name', 'department_head')->get();
        $rolePermissions = $role->permissions->pluck('id')->toArray();

        // Group permissions
        $groupedPermissions = $this->groupPermissions($permissions);

        return view('department_head.roles.edit', compact('role', 'groupedPermissions', 'rolePermissions'));
    }

    /**
     * Helper to group permissions
     */
    private function groupPermissions($permissions)
    {
        $groups = [
            'Request Management' => ['approve_requests', 'reject_requests', 'view_all_requests', 'create_vehicle_req'],
            'Complaint Management' => ['view_department_complaints', 'manage_department_complaints', 'reply_to_complaints'],
            'User Management' => ['manage_employee_roles', 'manage_employees', 'manage_staff'],
            'Reports & Dashboard' => ['view_department_dashboard', 'view_department_reports', 'view_available_cars'],
        ];

        $grouped = [];
        foreach ($groups as $groupName => $permissionNames) {
            $grouped[$groupName] = $permissions->filter(function($p) use ($permissionNames) {
                return in_array($p->name, $permissionNames);
            });
        }

        // Add any remaining permissions to 'Other'
        $assignedIds = collect($grouped)->flatten()->pluck('id')->toArray();
        $others = $permissions->filter(function($p) use ($assignedIds) {
            return !in_array($p->id, $assignedIds);
        });

        if ($others->count() > 0) {
            $grouped['Other'] = $others;
        }

        return $grouped;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $role = Role::findOrFail($id);

        if ($role->name === 'Primary Department Head') {
            return redirect()->route('department.roles.index')->with('error', 'Primary role cannot be modified.');
        }

        $request->validate([
            'name' => 'required|unique:roles,name,' . $id,
            'permissions' => 'required|array'
        ]);

        $role->update(['name' => $request->name]);

        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return redirect()->route('department.roles.index')->with('success', 'Role updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $role = Role::findOrFail($id);

        if ($role->name === 'Primary Department Head') {
            return redirect()->route('department.roles.index')->with('error', 'Primary role cannot be deleted.');
        }

        $role->delete();

        return redirect()->route('department.roles.index')->with('success', 'Role deleted successfully.');
    }

    /**
     * Export roles list.
     */
    public function exportList(Request $request, $type)
    {
        $roles = Role::where('guard_name', 'department_head')->get();

        if ($type == 'pdf') {
            // Need to create a view for exporting PDF for roles if not exists.
            $pdf = \PDF::loadView('department_head.roles.export_pdf', compact('roles'));
            return $pdf->download('roles_list.pdf');
        }

        if ($type == 'csv' || $type == 'excel') {
            $filename = "roles_list." . ($type == 'excel' ? 'xls' : 'csv');
            $headers = [
                "Content-type"        => "text/csv",
                "Content-Disposition" => "attachment; filename=$filename",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0"
            ];
            $columns = ['ID', 'Name', 'Guard', 'Created At'];
            $callback = function() use($roles, $columns) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $columns);
                foreach ($roles as $row) {
                    fputcsv($file, [
                        $row->id, 
                        $row->name, 
                        $row->guard_name, 
                        \Carbon\Carbon::parse($row->created_at)->format('Y-m-d H:i')
                    ]);
                }
                fclose($file);
            };
            return response()->stream($callback, 200, $headers);
        }

        if ($type == 'html') {
            return view('department_head.roles.export_pdf', compact('roles', 'type'));
        }

        return redirect()->back();
    }
}
