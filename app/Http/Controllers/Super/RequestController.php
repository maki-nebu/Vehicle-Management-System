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
use Illuminate\Support\Str;
use App\Helpers\NotificationManager;

class RequestController extends Controller
{
    /**
     * Display all company requests
     */
    public function index()
    {
        $requests = CompanyRequest::latest()->paginate(10);
        return view('super_admin.requests.index', compact('requests'));
    }

    /**
     * Show single request details
     */
    public function show($id)
    {
        $request = CompanyRequest::findOrFail($id);
        return view('super_admin.requests.show', compact('request'));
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

        // Create notification for bureau request approval
        NotificationManager::createBureauRequestNotification($companyRequest);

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
     * Store the new account and optionally send email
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
            $admin->assignRole('admin');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to assign admin role: ' . $e->getMessage());
            // Fallback: Directly Sync Core Permissions if role failed? 
            // For now, allow it to fail silently in UI but log it.
        }

        // 2. Create or Update Bureau Record
        $bureau = Bureau::firstOrCreate(
            ['name' => $companyRequest->company_name],
            ['address' => 'Assigned during registration']
        );

        // Create notification for new admin account creation
        NotificationManager::createAdminNotification($admin);

        // 3. Mark Request as Completed
        $companyRequest->status = 'Completed';
        $companyRequest->save();

        // 4. Send Email if requested
        // 4. Send Email if requested
        if ($request->action === 'create_and_send') {
            $password = $request->password;
            $customMessage = $request->input('message');
            
            \Illuminate\Support\Facades\Log::info('Creating account with message: ' . $customMessage);

            try {
                // Pass as 'welcomeMessage' to avoid any confusion
                Mail::send('emails.account_created', ['request' => $companyRequest, 'password' => $password, 'welcomeMessage' => $customMessage], function($message) use ($companyRequest) {
                    $message->to($companyRequest->company_email)
                            ->subject('Vehicle Management System - Bureau Account Created');
                });
                $message_text = 'Account created and email sent successfully.';
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Email sending failed: ' . $e->getMessage());
                return redirect()->route('super_admin.requests.index')
                    ->with('error', 'Account created, but email could not be sent. Error: ' . $e->getMessage());
            }
        } else {
            $message_text = 'Account created successfully (Email not requested).';
        }

        \App\Models\Log::create([
            'action' => "Created Account for: " . $companyRequest->company_name,
            'user_id' => \Illuminate\Support\Facades\Auth::guard('super_admin')->id(),
        ]);

        return redirect()->route('super_admin.requests.index')
            ->with('success', $message_text);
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
