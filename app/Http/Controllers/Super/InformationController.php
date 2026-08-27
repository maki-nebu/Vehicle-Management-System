<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Driver;
use App\Models\Employee;
use App\Models\DepartmentHead;
use App\Models\Director;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InformationController extends Controller
{
    public function index()
    {
        // Get all companies (from admins table)
        $companies = Admin::select('company_name')->distinct()->whereNotNull('company_name')->get();

        // Add counts for each company
        foreach ($companies as $company) {
            $company->drivers_count = Driver::where('company_name', $company->company_name)->count();
            $company->employees_count = Employee::where('company_name', $company->company_name)->count();
            $company->department_heads_count = DepartmentHead::where('company_name', $company->company_name)->count();
            $company->directors_count = Director::where('company_name', $company->company_name)->count();
            // Estimating cars based on directors assigned cars as 'cars' table lacks company link
            $company->cars_count = Director::where('company_name', $company->company_name)
                                           ->whereNotNull('plate_number')
                                           ->count();
            
            // Try to find the admin image/info for the card
            $admin = Admin::where('company_name', $company->company_name)->first();
            $company->admin_name = $admin ? $admin->name : 'Unknown';
            $company->logo = $admin ? $admin->image : null;
        }

        return view('super_admin.information.index', compact('companies'));
    }

    public function show($companyName)
    {
        $companyName = urldecode($companyName); // Ensure it's decoded
        
        // Get company admin 
        $admin = Admin::where('company_name', $companyName)->first();
        
        if (!$admin) {
            return redirect()->route('super_admin.information.index')->with('error', 'Company not found');
        }

        $drivers = Driver::where('company_name', $companyName)->get();
        $employees = Employee::where('company_name', $companyName)->get();
        $departmentHeads = DepartmentHead::where('company_name', $companyName)->get();
        $directors = Director::where('company_name', $companyName)->get();
        
        // For cars, since there is no direct company link in the cars table, 
        // we will fetch distinct cars assigned to directors (as a proxy)
        // or just pass empty if we strictly need the cars table.
        // Let's pass the directors' car info as "cars" for now or an empty collection 
        // if the view expects a Car model structure.
        // Actually, let's look for cars in the cars table that match plates assigned to directors.
        $assignedPlates = $directors->pluck('plate_number')->filter();
        $cars = DB::table('cars')->whereIn('plate_number', $assignedPlates)->get();

        return view('super_admin.information.show', compact('admin', 'drivers', 'employees', 'cars', 'departmentHeads', 'directors', 'companyName'));
    }

    public function print($companyName)
    {
        $companyName = urldecode($companyName);
        $admin = Admin::where('company_name', $companyName)->first();
        
        if (!$admin) {
            return redirect()->back()->with('error', 'Company not found');
        }

        $drivers = Driver::where('company_name', $companyName)->get();
        $employees = Employee::where('company_name', $companyName)->get();
        $departmentHeads = DepartmentHead::where('company_name', $companyName)->get();
        $directors = Director::where('company_name', $companyName)->get();
        
        $assignedPlates = $directors->pluck('plate_number')->filter();
        $cars = DB::table('cars')->whereIn('plate_number', $assignedPlates)->get();

        return view('super_admin.information.print', compact('admin', 'drivers', 'employees', 'cars', 'departmentHeads', 'directors', 'companyName'));
    }

    public function export($companyName, $type)
    {
        $companyName = urldecode($companyName);
        $filename = $companyName . '_' . $type . '_' . date('Y-m-d') . '.csv';
        // Sanitize filename
        $filename = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $filename);
        
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => 'attachment; filename="' . $filename . '"',
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = [];
        $data = [];

        switch ($type) {
            case 'employees':
                $columns = ['Name', 'Position', 'Email', 'Department', 'Phone'];
                $data = Employee::where('company_name', $companyName)->select('name', 'position', 'email', 'department', 'phone')->get();
                break;
            case 'drivers':
                $columns = ['Name', 'License Number', 'Email', 'Phone', 'Available'];
                $data = Driver::where('company_name', $companyName)->select('name', 'license_number', 'email', 'phone', 'available')->get();
                break;
            case 'heads':
                $columns = ['Name', 'Department', 'Email'];
                $data = DepartmentHead::where('company_name', $companyName)->select('name', 'department', 'email')->get();
                break;
            case 'directors':
                $columns = ['Name', 'Work', 'Email', 'Assigned Car', 'Plate Number'];
                $data = Director::where('company_name', $companyName)->select('director_name', 'director_work', 'email', 'car_name', 'plate_number')->get();
                break;
            case 'vehicles':
                // Fetch vehicles based on director assignments for now as per show logic
                $directorPlates = Director::where('company_name', $companyName)->pluck('plate_number')->filter();
                $columns = ['Name', 'Type', 'Plate Number', 'Status'];
                $data = DB::table('cars')->whereIn('plate_number', $directorPlates)->select('name', 'type', 'plate_number', 'is_active')->get();
                break;
            default:
                return redirect()->back()->with('error', 'Invalid export type selected.');
        }

        $callback = function() use($data, $columns) {
            // Clear any previous output
            if (ob_get_level()) ob_end_clean();
            
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($data as $row) {
                // Determine row data based on object type to handle slight variations if needed
                if ($row instanceof Employee) {
                    fputcsv($file, [$row->name, $row->position, $row->email, $row->department, $row->phone]);
                } elseif ($row instanceof Driver) {
                    fputcsv($file, [$row->name, $row->license_number, $row->email, $row->phone, $row->available ? 'Yes' : 'No']);
                } elseif ($row instanceof DepartmentHead) {
                    fputcsv($file, [$row->name, $row->department, $row->email]);
                } elseif ($row instanceof Director) {
                    fputcsv($file, [$row->director_name, $row->director_work, $row->email, $row->car_name, $row->plate_number]);
                } else {
                    // Handle generic object (DB::table) or fallback
                    // (array)$row works fine for stdClass (DB::table results)
                    // For Models, toArray is better but we likely hit the specific cases above.
                    // If we somehow get a Model here down the line, use attributes.
                    if (method_exists($row, 'toArray')) {
                        // This might return all attributes, so be careful if you selected specific ones.
                        // With ->select(), attributes are only the selected ones.
                        fputcsv($file, array_values($row->toArray()));
                    } else {
                        fputcsv($file, (array)$row);
                    }
                }
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}

