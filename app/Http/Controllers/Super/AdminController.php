<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use App\Rules\UniqueGlobalActor;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

use App\Models\CompanyRequest;


class AdminController extends Controller
{
    // Super Admin dashboard
    public function dashboard()
    {
        $adminCount = Admin::count();
        $companyCount = Admin::distinct('company_name')->whereNotNull('company_name')->count('company_name');
        $requestCount = CompanyRequest::where('status', 'Pending')->count();
        $reportCount = \App\Models\Report::whereNull('reply')->count();

        // --- Analytics Data for Charts ---
        
        // 1. Bureau Trends (Last 6 Months)
        $bureauTrends = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $count = Admin::whereNotNull('company_name')
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->count();
            $bureauTrends[] = [
                'month' => $month->format('M'),
                'count' => $count
            ];
        }

        // 2. Request Trends (Last 7 Days)
        $requestTrends = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $count = CompanyRequest::whereDate('created_at', $date->toDateString())->count();
            $requestTrends[] = [
                'day' => $date->format('D'),
                'count' => $count
            ];
        }

        // 3. Request Status Distribution
        $statusDistribution = [
            'Pending' => CompanyRequest::where('status', 'Pending')->count(),
            'Approved' => CompanyRequest::where('status', 'Approved')->count(),
            'Rejected' => CompanyRequest::where('status', 'Rejected')->count(),
        ];

        // 4. Activity Logs for Sparklines (System Engagement Simulation)
        $engagementData = [];
        for ($i = 11; $i >= 0; $i--) {
            $engagementData[] = \App\Models\Log::whereDate('created_at', now()->subDays($i)->toDateString())->count();
        }

        // 5. AI Core Insights (Global across all companies)
        $totalFuelRequests = \App\Models\FuelRequest::count();
        $anomalyCount = \App\Models\FuelRequest::where('is_anomaly', 1)->count();
        $aiAnomalyRate = $totalFuelRequests > 0 ? round(($anomalyCount / $totalFuelRequests) * 100, 1) : 0;

        $globalFleetHealth = round(\App\Models\Car::avg('health_score') ?? 100, 1);
    $carAlerts = \App\Models\Car::whereIn('ai_status', ['warning', 'critical'])->count();
    $complaintAlerts = \App\Models\Complaint::where('ai_risk_score', '>', 7)->where('status', '!=', 'resolved')->count();
    $totalAlerts = $carAlerts + $complaintAlerts;

        // Top Bureau Risk (Simulated logic: find company with most warning cars)
        $topRiskBureau = \App\Models\Car::whereIn('ai_status', ['warning', 'critical'])
            ->select('company_name', \DB::raw('count(*) as count'))
            ->groupBy('company_name')
            ->orderBy('count', 'desc')
            ->first();

        $aiInsights = [
            'anomaly_rate' => $aiAnomalyRate,
            'fleet_health' => $globalFleetHealth,
            'total_alerts' => $totalAlerts,
            'top_risk' => $topRiskBureau ? $topRiskBureau->company_name : 'No Risks Detected'
        ];

        // --- End Analytics Data ---

        // Fetch Recent Activities from Logs (Strict ID ordering for reliability)
        $recentActivities = \App\Models\Log::orderBy('id', 'desc')
            ->take(6)
            ->get()
            ->map(function($item) {
                // Determine source type based on action text
                $source = 'System';
                if (Str::contains(strtolower($item->action), 'request')) $source = 'Request';
                elseif (Str::contains(strtolower($item->action), ['admin', 'account'])) $source = 'Registration';
                elseif (Str::contains(strtolower($item->action), ['settings', 'visibility', 'profile', 'password'])) $source = 'Security';

                // Try to find the user name if user_id exists
                $actor = 'Super Admin';
                if ($item->user_id) {
                    $u = \App\Models\SuperAdmin::find($item->user_id);
                    if ($u) $actor = $u->name;
                } elseif (is_null($item->user_id)) {
                    $actor = 'System';
                }

                return [
                    'activity' => $item->action,
                    'user' => $actor, 
                    'time' => $item->created_at,
                    'source' => $source
                ];
            });

        return view('super_admin.dashboard', compact(
            'adminCount', 
            'companyCount', 
            'requestCount', 
            'reportCount', 
            'recentActivities',
            'bureauTrends',
            'requestTrends',
            'statusDistribution',
            'engagementData',
            'aiInsights'
        ));
    }

    // Manage Admins list
    public function index()
    {
        $admins = Admin::latest()->paginate(10);
        return view('super_admin.admins.index', compact('admins'));
    }

    public function create()
    {
        return view('super_admin.admins.create');
    }

    public function store(Request $request)
    {
        \Log::info('Store method called', ['data' => $request->all()]);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', new UniqueGlobalActor('email')],
            'password' => 'required|min:8',
            'profile_photo' => 'nullable|image|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'company_name' => $request->company_name ?? null,
        ];

        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->store('profiles/admins', 'public');
            $data['profile_photo'] = $path;
            $data['image'] = $path;
        }

        $admin = Admin::create($data);
        
        \App\Models\Log::create([
            'action' => "Created Admin: " . $admin->name,
            'user_id' => Auth::guard('super_admin')->id(),
        ]);

        return redirect()->route('super_admin.admins.index')->with('success', 'Admin created successfully.');
    }

    public function edit(Admin $admin)
    {
        return view('super_admin.admins.edit', compact('admin'));
    }

    public function update(Request $request, Admin $admin)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', new UniqueGlobalActor('email', $admin->id, 'admins')],
            'profile_photo' => 'nullable|image|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'company_name' => $request->company_name ?? null,
        ];

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'min:8',
            ]);
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('profile_photo')) {
            // Delete old photo
            if ($admin->profile_photo) {
                Storage::disk('public')->delete($admin->profile_photo);
            }
            $path = $request->file('profile_photo')->store('profiles/admins', 'public');
            $data['profile_photo'] = $path;
            $data['image'] = $path;
        }

        $admin->update($data);

        \App\Models\Log::create([
            'action' => "Updated Admin: " . $admin->name,
            'user_id' => Auth::guard('super_admin')->id(),
        ]);

        return redirect()->route('super_admin.admins.index')->with('success', 'Admin updated successfully.');
    }

    public function destroy(Admin $admin)
    {
        $adminName = $admin->name;
        $admin->delete();

        \App\Models\Log::create([
            'action' => "Deleted Admin: " . $adminName,
            'user_id' => Auth::guard('super_admin')->id(),
        ]);

        return redirect()->route('super_admin.admins.index')->with('success', 'Admin deleted successfully.');
    }

    public function show(Admin $admin)
    {
        return view('super_admin.admins.show', compact('admin'));
    }

    public function export(Request $request, Admin $admin)
    {
        $type = $request->query('type', 'pdf');

        // PDF Export
        if ($type == 'pdf') {
            $pdf = \PDF::loadView('super_admin.admins.pdf', compact('admin'));
            return $pdf->download('admin_details_' . $admin->id . '.pdf');
        }

        // Word Export (Simple HTML wrapper)
        if ($type == 'doc') {
             $filename = "admin_details_" . $admin->id . ".doc";
             $headers = [
                 "Content-type"        => "application/msword",
                 "Content-Disposition" => "attachment; filename=$filename",
                 "Pragma"              => "no-cache",
                 "Expires"             => "0"
             ];
             return response()->stream(function() use ($admin) {
                 echo view('super_admin.admins.pdf', compact('admin'))->render();
             }, 200, $headers);
        }

        // HTML View (No Auto Print)
        if ($type == 'html') {
             return view('super_admin.admins.pdf', compact('admin'))->with('print', false);
        }

        // Print View (Auto Print)
        if ($type == 'print') {
            return view('super_admin.admins.pdf', compact('admin'))->with('print', true);
        }

        return redirect()->back()->with('error', 'Invalid export type selected.');
    }

    // Settings page
    public function settings()
    {
        $admin = Auth::guard('super_admin')->user();
        return view('super_admin.settings', compact('admin'));
    }

    public function updateProfile(Request $request)
    {
        $admin = Auth::guard('super_admin')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:super_admins,email,' . ($admin ? $admin->id : 0),
            'profile_photo' => 'nullable|image|max:5120',
        ]);

        // Update basic info
        $admin->name = $request->name;
        $admin->email = $request->email;

        if ($request->hasFile('profile_photo')) {
            $file = $request->file('profile_photo');

            // Store new photo
            $path = $file->store('profile_photos', 'public');
            
            // Delete old photos physical files
            if ($admin->profile_photo && Storage::disk('public')->exists($admin->profile_photo)) {
                Storage::disk('public')->delete($admin->profile_photo);
            }

            $admin->profile_photo = $path;
            // Also update 'image' field if it exists to keep in sync
            if (isset($admin->image)) {
                $admin->image = $path;
            }
        }

        $admin->save();

        \App\Models\Log::create([
            'action' => "Updated Profile: " . $admin->name,
            'user_id' => Auth::guard('super_admin')->id(),
        ]);

        return redirect()->route('super_admin.settings')->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        $admin = Auth::guard('super_admin')->user();

        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'The provided password does not match your current password.']);
        }

        $admin->update([
            'password' => Hash::make($request->password),
        ]);

        \App\Models\Log::create([
            'action' => "Changed Profile Password",
            'user_id' => Auth::guard('super_admin')->id(),
        ]);

        return redirect()->route('super_admin.settings')->with('success', 'Password updated successfully.');
    }
}
