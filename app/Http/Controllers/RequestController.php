<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CompanyRequest;
use App\Models\Admin;
use App\Models\Bureau;

class RequestController extends Controller
{
    // Show user form
    public function create()
    {
        return view('global.request');
    }

    // Store request
    public function store(Request $request)
    {
        // Trim inputs
        $request->merge([
            'company_name' => trim($request->company_name),
            'company_email' => trim($request->company_email),
        ]);

        $request->validate([
            'company_name' => [
                'required',
                'string',
                'max:255',
                'different:company_email',
                'unique:company_requests,company_name',
                function ($attribute, $value, $fail) {
                    if (Admin::where('company_name', $value)->exists() || Bureau::where('name', $value)->exists()) {
                        $fail('This company is already registered in our system.');
                    }
                },
            ],
            'company_email' => 'required|email:rfc,dns|unique:company_requests,company_email|unique:admins,email',
            'admin_name' => 'required|string|max:255|regex:/^[a-zA-Z\s]+$/',
            'auth_document' => 'required|mimes:pdf',
        ], [
            'admin_name.regex' => 'The admin name must only contain letters and spaces.',
            'company_name.different' => 'The company name cannot be the same as the email address.',
            'company_name.unique' => 'A request for this company name has already been submitted.',
            'auth_document.uploaded' => 'The file is too large. Please increase upload_max_filesize and post_max_size in your php.ini or server settings.',
        ]);

        // upload image
        $photoName = time() . '.' . $request->auth_document->extension();
        $request->auth_document->move(public_path('uploads/auth_photos'), $photoName);

        CompanyRequest::create([
            'company_name' => $request->company_name,
            'company_email' => $request->company_email,
            'admin_name' => $request->admin_name,
            'auth_document' => $photoName,
            'status' => 'Pending'
        ]);

        // Notify Super Admins about new company registration request
        $superAdmins = \App\Models\SuperAdmin::all();
        foreach ($superAdmins as $superAdmin) {
            \App\Helpers\NotificationHelper::create(
                $superAdmin->id,
                'App\Models\SuperAdmin',
                'bureau_request',
                "New bureau registration request from {$request->admin_name} for {$request->company_name}",
                route('super_admin.requests.index'),
                'Bureau Registration Request',
                [
                    'company_name' => $request->company_name,
                    'admin_name' => $request->admin_name,
                    'company_email' => $request->company_email
                ]
            );
        }

        \App\Models\Log::create([
            'action' => "New Company Request: " . $request->company_name,
            'user_id' => null, // Public action
        ]);

        return back()->with('success', __('message.request_submitted_success'));
    }

    // Admin view list
    public function index()
    {
        $requests = CompanyRequest::orderBy('created_at', 'desc')->paginate(10);
          return view('super_admin.requests.index', compact('requests'));
    }

    // Approve request
    public function approve($id)
    {
        $req = CompanyRequest::findOrFail($id);
        $req->status = 'Approved';
        $req->save();

        return back()->with('success', 'Request Approved!');
    }

    // Reject request
    public function reject($id)
    {
        $req = CompanyRequest::findOrFail($id);
        $req->status = 'Rejected';
        $req->save();

        return back()->with('success', 'Request Rejected!');
    }

    // AJAX check for company name
    public function checkCompanyName(Request $request)
    {
        $name = trim($request->company_name);
        
        $existsInRequests = CompanyRequest::where('company_name', $name)->exists();
        $existsInAdmins = Admin::where('company_name', $name)->exists();
        $existsInBureaus = Bureau::where('name', $name)->exists();
        
        return response()->json([
            'exists' => $existsInRequests || $existsInAdmins || $existsInBureaus,
            'reason' => $existsInRequests ? 'request_submitted' : 'already_registered'
        ]);
    }

    // AJAX check for company email
    public function checkEmail(Request $request)
    {
        $email = trim($request->company_email);
        
        $existsInRequests = CompanyRequest::where('company_email', $email)->exists();
        $existsInAdmins = Admin::where('email', $email)->exists();
        
        return response()->json([
            'exists' => $existsInRequests || $existsInAdmins,
            'reason' => $existsInRequests ? 'request_submitted' : 'already_registered'
        ]);
    }

    public function viewAuthDoc($filename)
    {
        $path = public_path('uploads/auth_photos/' . $filename);

        if (!file_exists($path)) {
            abort(404, 'File not found');
        }

        return response()->file($path);
    }
}
