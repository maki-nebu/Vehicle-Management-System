<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DepartmentHead;
use App\Rules\UniqueGlobalActor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class DepartmentHeadController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:manage_department_heads,admin');
    }

    public function index(Request $request)
    {
        $query = DepartmentHead::where('company_name', Auth::guard('admin')->user()->company_name)->latest();

        // Column-specific filters
        if ($request->has('name') && $request->name) {
            $query->where('name', 'like', "%{$request->name}%");
        }

        if ($request->has('email') && $request->email) {
            $query->where('email', 'like', "%{$request->email}%");
        }

        if ($request->has('department') && $request->department) {
            $query->where('department', 'like', "%{$request->department}%");
        }

        if ($request->has('phone') && $request->phone) {
            $query->whereJsonContains('phone_numbers', $request->phone);
        }

        // Date filters
        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Show all department heads without filtering by role type

        $heads = $query->paginate(10)->appends($request->except('page'));
        return view('admin.department_head.index', compact('heads'));
    }

    public function create()
    {
        $departments = \App\Models\Department::where('company_name', Auth::guard('admin')->user()->company_name)->get();
        return view('admin.department_head.create', compact('departments'));
    }

    public function store(Request $request)
    {
        // Construct phone numbers
        $phones = [];
        if ($request->has('phone_digits')) {
            foreach ($request->phone_digits as $key => $digit) {
                $prefix = $request->phone_prefix[$key] ?? '9';
                $phones[] = '+251 ' . $prefix . $digit;
            }
        }
        $request->merge(['phone_numbers' => $phones]);

        $request->validate([
            'name'           => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s\/\.]+$/'],
            'email'          => ['required', 'email', new UniqueGlobalActor('email')],
            'password'       => 'required|string|min:8',
            'gender'         => 'required|in:Male,Female',
            'department_id'  => 'required|exists:departments,id|unique:department_head,department_id',
            'phone_numbers'  => 'required|array|min:1',
            'phone_numbers.*' => ['required', 'regex:/^\+251\s(9|7)\d{8}$/', 'distinct', new UniqueGlobalActor('phone_numbers')],
            'profile_photo'  => 'nullable|image|max:2048',
        ], [
            'name.regex' => 'The name cannot contain numbers.',
            'phone_numbers.*.regex' => 'Phone numbers must be valid (+251 9... or +251 7... and 8 digits).',
            'department_id.unique' => 'This department already has an assigned head.',
        ]);

        $dept = \App\Models\Department::find($request->department_id);
        
        $data = [
            'name'           => $request->name,
            'email'          => $request->email,
            'password'       => Hash::make($request->password),
            'gender'         => $request->gender,
            'phone_numbers'  => $phones,
            'department_id'  => $request->department_id,
            'department'     => $dept ? $dept->name : null,
            'company_name'   => Auth::guard('admin')->user()->company_name,
        ];

        if ($request->hasFile('profile_photo')) {
            $data['profile_photo'] = \App\Support\ProfilePhoto::store($request->file('profile_photo'), 'department_heads');
        }

        $head = DepartmentHead::create($data);
        
        // Auto-assign role based on type or default to Primary
        $roleName = request('type') === 'staff' ? 'Department Head Staff' : 'Primary Department Head';
        $role = Role::where('name', $roleName)->where('guard_name', 'department_head')->first();
        
        if ($role) {
            $head->assignRole($role);
        }

        $notice = \App\Services\AccountNotifier::registered(
            $request->email,
            $request->name,
            $request->password,
            'Department Head',
            $data['company_name'] ?? null
        );

        return redirect()->route('admin.department_head.index')->with('success', 'Department head added successfully!' . $notice);
    }

    public function edit($id)
    {
        $head = DepartmentHead::findOrFail($id);
        $departments = \App\Models\Department::where('company_name', Auth::guard('admin')->user()->company_name)->get();
        return view('admin.department_head.edit', compact('head', 'departments'));
    }

    public function update(Request $request, $id)
    {
        $head = DepartmentHead::findOrFail($id);

        // Construct phone numbers
        $phones = [];
        if ($request->has('phone_digits')) {
            foreach ($request->phone_digits as $key => $digit) {
                $prefix = $request->phone_prefix[$key] ?? '9';
                $phones[] = '+251 ' . $prefix . $digit;
            }
        }
        $request->merge(['phone_numbers' => $phones]);

        $request->validate([
            'name'           => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s\/\.]+$/'],
            'email'          => ['required', 'email', new UniqueGlobalActor('email', $id, 'department_head')],
            'password'       => 'nullable|min:8',
            'gender'         => 'nullable|in:Male,Female',
            'department_id'  => 'required|exists:departments,id|unique:department_head,department_id,' . $id,
            'phone_numbers'  => 'required|array|min:1',
            'phone_numbers.*' => ['required', 'regex:/^\+251\s(9|7)\d{8}$/', 'distinct', new UniqueGlobalActor('phone_numbers', $id, 'department_head')],
            'profile_photo'  => 'nullable|image|max:2048',
        ], [
            'department_id.unique' => 'This department already has an assigned head.',
        ]);

        $dept = \App\Models\Department::find($request->department_id);

        $data = [
            'name'           => $request->name,
            'email'          => $request->email,
            'gender'         => $request->gender,
            'phone_numbers'  => $phones,
            'department_id'  => $request->department_id,
            'department'     => $dept ? $dept->name : null,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('profile_photo')) {
            if ($head->profile_photo) {
                \App\Support\ProfilePhoto::delete($head->profile_photo);
            }
            $data['profile_photo'] = \App\Support\ProfilePhoto::store($request->file('profile_photo'), 'department_heads');
        }

        $head->update($data);

        return redirect()->route('admin.department_head.index')->with('success', 'Department head updated successfully!');
    }

    public function destroy($id)
    {
        DepartmentHead::destroy($id);
        return back()->with('success', 'Department head deleted successfully!');
    }
}
