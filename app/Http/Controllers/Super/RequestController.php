<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CompanyRequest;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use App\Models\User; // Assuming User model is used for admins, or Admin model if separate
use App\Models\Admin; // Based on user request context, likely creating an Admin for the bureau
use App\Models\Bureau; // Assuming Bureau model exists
use App\Models\Log;
use App\Models\Setting;
use App\Models\SuperAdmin;
use Illuminate\Support\Str;

class RequestController extends Controller
{
    /**
     * Display all company requests
     */
    public function index(Request $request)
    {
        $query = CompanyRequest::orderBy('created_at', 'desc');

        if ($request->filled('name')) {
            $query->where('admin_name', 'like', "%{$request->name}%");
        }

        if ($request->filled('email')) {
            $query->where('company_email', 'like', "%{$request->email}%");
        }

        if ($request->filled('company')) {
            $query->where('company_name', 'like', "%{$request->company}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $requests = $query->paginate(10)->appends($request->except('page'));

        $companyNames = $requests->pluck('company_name')->filter()->unique()->values()->all();
        $companyLogos = $this->getHeaderLogosForCompanies($companyNames);

        return view('super_admin.requests.index', compact('requests', 'companyLogos'));
    }

    /**
     * Show single request details
     */
    public function show($id)
    {
        $request = CompanyRequest::findOrFail($id);
        $logsMap = $this->getLogsForCompanies([$request->company_name]);
        $logs = $logsMap[$request->company_name] ?? [];
        $companyLogos = $this->getHeaderLogosForCompanies([$request->company_name]);
        $companyLogo = $companyLogos[strtolower($request->company_name)] ?? null;

        return view('super_admin.requests.show', compact('request', 'logs', 'companyLogo'));
    }

    /**
     * Fetch company header logos from settings table keyed by lowercase company_name
     */
    private function getHeaderLogosForCompanies(array $companyNames): array
    {
        if (empty($companyNames)) {
            return [];
        }

        $lowerNames = array_map('strtolower', $companyNames);
        $settings = Setting::whereIn(\DB::raw('LOWER(company_name)'), $lowerNames)->get();

        $logos = [];
        foreach ($settings as $setting) {
            $logoFile = $setting->logo_transparent ?: $setting->logo_white;
            if ($logoFile && file_exists(public_path('uploads/Setting/' . $logoFile))) {
                $logos[strtolower($setting->company_name)] = asset('uploads/Setting/' . $logoFile);
            }
        }

        return $logos;
    }

    /**
     * Fetch formatted activity logs keyed by company_name
     */
    private function getLogsForCompanies(array $companyNames): array
    {
        if (empty($companyNames)) {
            return [];
        }

        $superAdminNames = SuperAdmin::pluck('name', 'id');
        $rawLogs = Log::where(function ($q) use ($companyNames) {
            foreach ($companyNames as $name) {
                $q->orWhere('action', 'like', '%: ' . $name);
            }
        })->orderBy('id', 'desc')->get();

        $grouped = [];
        foreach ($companyNames as $name) {
            $grouped[$name] = [];
        }

        foreach ($rawLogs as $log) {
            foreach ($companyNames as $name) {
                if (Str::endsWith(strtolower($log->action), ': ' . strtolower($name))) {
                    $actor = $log->user_id
                        ? ($superAdminNames[$log->user_id] ?? 'Super Admin')
                        : 'Public / Bureau Applicant';
                    $grouped[$name][] = [
                        'id' => $log->id,
                        'action' => $log->action,
                        'actor' => $actor,
                        'date' => $log->created_at ? $log->created_at->format('d M Y, h:i A') : '-',
                        'relative' => $log->created_at ? $log->created_at->diffForHumans() : '',
                    ];
                }
            }
        }

        return $grouped;
    }

    /**
     * Approve a company request
     */
    public function approve($id)
    {
        $companyRequest = CompanyRequest::findOrFail($id);
        
        \Log::info('Before update - Status: ' . $companyRequest->status);
        
        // Update status to Approved
        $companyRequest->status = 'Approved';
        $saved = $companyRequest->save();
        
        \Log::info('After update - Status: ' . $companyRequest->status);
        \Log::info('Save result: ' . ($saved ? 'true' : 'false'));
        
        // Refresh from database to verify
        $companyRequest->refresh();
        \Log::info('After refresh - Status: ' . $companyRequest->status);

        \App\Models\Log::create([
            'action' => "Approved Request: " . $companyRequest->company_name,
            'user_id' => \Illuminate\Support\Facades\Auth::guard('super_admin')->id(),
        ]);

        // Redirect to account creation form directly
        return redirect()->route('super_admin.requests.complete', $id)
            ->with('success', 'Request approved! Please set the password to complete account creation and notify the admin.');
    }

    /**
     * Reject a company request
     */
    public function reject(Request $request, $id)
    {
        $companyRequest = CompanyRequest::findOrFail($id);
        $companyRequest->status = 'Rejected';
        // Save rejection reason if provided
        if ($request->has('rejection_reason')) {
            $companyRequest->rejection_reason = $request->input('rejection_reason');
        }
        $companyRequest->save();

        $reason = $request->input('rejection_reason', 'No reason provided.');

        try {
            Mail::send('emails.request_rejected', ['request' => $companyRequest, 'reason' => $reason], function ($message) use ($companyRequest) {
                $message->to($companyRequest->company_email)
                        ->subject('Vehicle Management System - Request Rejected');
            });
            $msg = 'Company request rejected and email sent successfully.';
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Rejection email failed: ' . $e->getMessage());
            $msg = 'Company request rejected, but email could not be sent: ' . $e->getMessage();
        }

        \App\Models\Log::create([
            'action' => "Rejected Request: " . $companyRequest->company_name,
            'user_id' => \Illuminate\Support\Facades\Auth::guard('super_admin')->id(),
        ]);

        return redirect()->route('super_admin.requests.index')
            ->with('success', $msg);
    }

    /**
     * Delete a company request
     */
    public function destroy($id)
    {
        $request = CompanyRequest::findOrFail($id);
        $companyName = $request->company_name;
        $request->delete();

        \App\Models\Log::create([
            'action' => "Deleted Request: " . $companyName,
            'user_id' => \Illuminate\Support\Facades\Auth::guard('super_admin')->id(),
        ]);

        return redirect()->route('super_admin.requests.index')
            ->with('success', 'Company request deleted successfully.');
    }

    public function bulkDestroy(Request $request)
    {
        $ids = array_filter((array) $request->input('ids', []));
        if (empty($ids)) {
            return redirect()->route('super_admin.requests.index')
                ->with('error', 'No requests selected.');
        }

        $items = CompanyRequest::whereIn('id', $ids)->get();
        $count = $items->count();
        foreach ($items as $item) {
            $item->delete();
        }

        \App\Models\Log::create([
            'action' => "Bulk Deleted {$count} Bureau Request(s)",
            'user_id' => \Illuminate\Support\Facades\Auth::guard('super_admin')->id(),
        ]);

        return redirect()->route('super_admin.requests.index')
            ->with('success', "{$count} bureau request(s) deleted successfully.");
    }

    public function bulkExport(Request $request)
    {
        $ids = array_filter(explode(',', (string) $request->query('ids', '')));
        if (empty($ids)) {
            return redirect()->route('super_admin.requests.index')
                ->with('error', 'No requests selected for download.');
        }

        $items = CompanyRequest::whereIn('id', $ids)->orderBy('created_at', 'desc')->get();
        $type = $request->query('type', 'pdf');

        if ($type === 'pdf') {
            if ($items->count() === 1) {
                $requestData = $items->first();
                $pdf = \PDF::loadView('super_admin.requests.pdf', ['request' => $requestData]);
                return $pdf->download('request_details_' . $requestData->id . '.pdf');
            }

            $rows = '';
            foreach ($items as $i => $item) {
                $rows .= '<tr>
                    <td>' . ($i + 1) . '</td>
                    <td>' . e($item->admin_name) . '</td>
                    <td>' . e($item->company_email) . '</td>
                    <td>' . e($item->company_name) . '</td>
                    <td>' . e($item->status) . '</td>
                    <td>' . $item->created_at->format('d M Y') . '</td>
                </tr>';
            }

            $html = '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Selected Bureau Requests</title>
                <style>
                    body { font-family: sans-serif; font-size: 12px; color: #0f172a; }
                    h2 { text-align: center; margin-bottom: 4px; }
                    p.sub { text-align: center; color: #64748b; margin-top: 0; margin-bottom: 18px; font-size: 11px; }
                    table { width: 100%; border-collapse: collapse; }
                    th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
                    th { background: #1e293b; color: #facc15; font-size: 11px; text-transform: uppercase; }
                    tr:nth-child(even) { background: #f8fafc; }
                </style></head><body>
                <h2>Vehicle Management System</h2>
                <p class="sub">Selected Bureau Registration Requests (' . $items->count() . ' records)</p>
                <table><thead><tr><th>#</th><th>Admin Name</th><th>Email</th><th>Bureau</th><th>Status</th><th>Created Date</th></tr></thead>
                <tbody>' . $rows . '</tbody></table></body></html>';

            $pdf = \PDF::loadHTML($html);
            return $pdf->download('selected_bureau_requests_' . now()->format('Ymd_His') . '.pdf');
        }

        if ($type === 'csv') {
            $filename = 'selected_bureau_requests_' . now()->format('Ymd_His') . '.csv';
            $headers = [
                'Content-type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=$filename",
            ];
            return response()->stream(function () use ($items) {
                $handle = fopen('php://output', 'w');
                fputcsv($handle, ['#', 'Admin Name', 'Email', 'Bureau', 'Status', 'Created Date']);
                foreach ($items as $i => $item) {
                    fputcsv($handle, [
                        $i + 1,
                        $item->admin_name,
                        $item->company_email,
                        $item->company_name,
                        $item->status,
                        $item->created_at->format('d M Y'),
                    ]);
                }
                fclose($handle);
            }, 200, $headers);
        }

        return redirect()->back()->with('error', 'Invalid export format.');
    }

    /**
     * Show account creation form for approved request
     */
    public function complete($id)
    {
        $request = CompanyRequest::findOrFail($id);
        // Only allow completion if status is Approved
        if ($request->status !== 'Approved') {
            return redirect()->route('super_admin.requests.index')
                ->with('error', 'Request must be approved before completion.');
        }
        return view('super_admin.requests.create_account', compact('request'));
    }

    /**
     * Store the new account and send email
     */
    public function storeAccount(Request $request, $id)
    {
        $companyRequest = CompanyRequest::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email', // Check uniqueness in admins table
            'password' => 'required|string|min:6',
        ]);

        // 1. Create the Admin/User Account
        $admin = new Admin();
        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->password = Hash::make($request->password);
        $admin->company_name = $companyRequest->company_name;
        $admin->save();

        // Assign 'admin' role to ensure full permissions
        try {
            \App\Services\AdminAccessService::grantFullAccess($admin);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to assign full admin access: ' . $e->getMessage());
        }

        // Each bureau gets its own public site record so another bureau's name and colors are not reused.
        \App\Models\Setting::firstOrCreate(
            ['company_name' => $companyRequest->company_name],
            [
                'siteTitle' => $companyRequest->company_name,
                'SiteMoto' => 'Vehicle Management Portal',
                'sitedescription' => '',
                'primary_color' => '#1a1a2e',
                'secondary_color' => '#f59e0b',
                'header_color' => '#1a1a2e',
                'footer_color' => '#1a1a2e',
                'font_color' => '#334155',
            ]
        );

        // 2. Create or Update Bureau Record
        $bureau = Bureau::firstOrCreate(
            ['name' => $companyRequest->company_name],
            ['address' => 'Assigned during registration']
        );

        // 3. Mark Request as Completed
        $companyRequest->status = 'Completed';
        $companyRequest->save();

        // 4. Send Email (Always) - Send to Bureau who submitted the request
        $password = $request->password;
        $customMessage = $request->input('message', 'Welcome to the Vehicle Management System! Your bureau account has been successfully created.');
        
        // Send email to the bureau's email (who submitted the request)
        $bureauEmail = $companyRequest->company_email;
        
        \Illuminate\Support\Facades\Log::info('=== STARTING EMAIL PROCESS ===');
        \Illuminate\Support\Facades\Log::info('Sending account email to: ' . $bureauEmail);
        \Illuminate\Support\Facades\Log::info('Bureau Name: ' . $companyRequest->company_name);

        try {
            // Email data for bureau notification
            $emailData = [
                'request' => $companyRequest, 
                'password' => $password, 
                'welcomeMessage' => $customMessage
            ];
            
            \Illuminate\Support\Facades\Log::info('Email data prepared for bureau notification');

            // Send the email to BUREAU EMAIL (who submitted the request)
            $fromAddress = config('mail.from.address');
            $fromName = config('mail.from.name');
            \Illuminate\Support\Facades\Mail::send('emails.account_created', $emailData, function ($message) use ($bureauEmail, $fromAddress, $fromName) {
                $message->to($bureauEmail)
                        ->subject('Vehicle Management System - Your Bureau Account is Ready!');
                if ($fromAddress) {
                    $message->from($fromAddress, $fromName ?: config('app.name'));
                }
            });

            \Illuminate\Support\Facades\Log::info('✅ Email sent successfully to Bureau: ' . $bureauEmail);
            $emailSent = true;
            $message_text = 'Bureau account created and login credentials sent to ' . $bureauEmail . '.';

        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('❌ Email sending failed: ' . $e->getMessage());
            \Illuminate\Support\Facades\Log::error('Error file: ' . $e->getFile() . ':' . $e->getLine());

            $emailSent = false;
            $message_text = 'Bureau account created, but the notification email to ' . $bureauEmail . ' could not be delivered: ' . $e->getMessage();
        }

        \App\Models\Log::create([
            'action' => "Created Account for: " . $companyRequest->company_name . ($emailSent ? ' (Email Sent)' : ' (Email Failed)'),
            'user_id' => \Illuminate\Support\Facades\Auth::guard('super_admin')->id(),
        ]);

        return redirect()->route('super_admin.requests.index')
            ->with($emailSent ? 'success' : 'error', $message_text);
    }
    /**
     * Export company request details in multiple formats
     */
    public function export(Request $request, $id)
    {
        $requestData = CompanyRequest::findOrFail($id);
        $type = $request->query('type', 'pdf');

        // PDF Export
        if ($type == 'pdf') {
            $pdf = \PDF::loadView('super_admin.requests.pdf', ['request' => $requestData]);
            return $pdf->download('request_details_' . $requestData->id . '.pdf');
        }

        // Word Export (Simple HTML wrapper)
        if ($type == 'doc') {
             $filename = "request_details_" . $requestData->id . ".doc";
             $headers = [
                 "Content-type"        => "application/msword",
                 "Content-Disposition" => "attachment; filename=$filename",
                 "Pragma"              => "no-cache",
                 "Expires"             => "0"
             ];
             return response()->stream(function() use ($requestData) {
                 echo view('super_admin.requests.pdf', ['request' => $requestData])->render();
             }, 200, $headers);
        }

        // HTML View (No Auto Print)
        if ($type == 'html') {
             return view('super_admin.requests.pdf', ['request' => $requestData])->with('print', false);
        }

        // Print View (Auto Print)
        if ($type == 'print') {
            return view('super_admin.requests.pdf', ['request' => $requestData])->with('print', true);
        }

        return redirect()->back()->with('error', 'Invalid export type selected.');
    }
}
