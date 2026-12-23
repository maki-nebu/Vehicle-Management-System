<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\SuperAdmin;
use App\Models\Admin;
use App\Models\DepartmentHead;
use App\Models\Director;
use App\Models\Employee;
use App\Models\Driver;
use App\Models\FuelActor;
use App\Models\User;
use App\Http\Controllers\UserController;
use App\Notifications\PasswordResetNotification;

class SecurityQuestionController extends Controller
{
    private function getModels()
    {
        return [
            'super_admin' => SuperAdmin::class,
            'admin' => Admin::class,
            'department_head' => DepartmentHead::class,
            'director' => Director::class,
            'vehicle_manager' => \App\Models\VehicleManager::class,
            'fuel_actor' => FuelActor::class,
            'employee' => Employee::class,
            'driver' => Driver::class,

            'web' => User::class,
        ];
    }

    private function getDashboardRoute($guard)
    {
        $routes = [
            'super_admin' => 'super_admin.dashboard',
            'admin' => 'admin.dashboard',
            'department_head' => 'department.dashboard',
            'director' => 'director.dashboard',
            'vehicle_manager' => 'vehicle_manager.dashboard',
            'fuel_actor' => 'fuel_actor.dashboard',
            'employee' => 'employee.dashboard',
            'driver' => 'driver.dashboard',

            'web' => 'home',
        ];
        return $routes[$guard] ?? 'login';
    }

    // Step 1: Show Email Form
    public function showIdentifyForm($company_name = null)
    {
        $setting = (new UserController)->getSettingContext($company_name);
        $is_company_site = (bool)$company_name;
        return view('auth.security_question.identify', compact('company_name', 'setting', 'is_company_site'));
    }

    // Step 2: Find User and Send Reset Email
    public function identify(Request $request, $company_name = null)
    {
        $request->validate(['email' => 'required|email']);
        $email = $request->email;
        $user = null;
        $guard = '';

        foreach ($this->getModels() as $checkGuard => $modelClass) {
            $found = $modelClass::where('email', $email)->first();
            if ($found) {
                // If company_name is provided, ensure user belongs to that company (except for super_admin)
                if ($company_name && $checkGuard !== 'super_admin') {
                    if (strtolower($found->company_name) !== strtolower($company_name)) {
                        continue;
                    }
                }
                $user = $found;
                $guard = $checkGuard;
                break;
            }
        }

        if (!$user) {
            // Return success message even if user not found (security best practice)
            return back()->with('success', __('message.reset_link_sent'));
        }

        // Delete any existing tokens for this email
        DB::table('password_reset_tokens')
            ->where('email', $email)
            ->where('guard', $guard)
            ->delete();

        // Generate reset token
        $token = Str::random(64);

        // Store token in database
        DB::table('password_reset_tokens')->insert([
            'email' => $email,
            'token' => Hash::make($token),
            'guard' => $guard,
            'company_name' => $company_name,
            'created_at' => now(),
        ]);

        // Generate reset URL
        $resetRoute = $company_name 
            ? route('company.security.reset.form', ['company_name' => $company_name, 'token' => $token, 'email' => $email])
            : route('security.reset.form', ['token' => $token, 'email' => $email]);

        // Send email notification
        try {
            $user->notify(new PasswordResetNotification($resetRoute, $email));
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Password reset email failed: ' . $e->getMessage());
            return back()->with('error', __('message.email_send_failed'));
        }

        return back()->with('success', __('message.reset_link_sent'));
    }

    // Step 2.5: Show Question Form (GET)
    public function showVerifyForm($company_name = null)
    {
        $email = session('temp_recovery_email');
        $guard = session('temp_recovery_guard');

        if (!$email || !$guard) {
            return redirect()->route($company_name ? 'company.security.identify' : 'security.identify', ['company_name' => $company_name]);
        }

        $models = $this->getModels();
        if (!isset($models[$guard])) {
            return redirect()->route($company_name ? 'company.security.identify' : 'security.identify', ['company_name' => $company_name]);
        }

        $user = $models[$guard]::where('email', $email)->first();

        if (!$user) {
            return redirect()->route($company_name ? 'company.security.identify' : 'security.identify', ['company_name' => $company_name]);
        }

        $setting = (new UserController)->getSettingContext($company_name);
        $is_company_site = (bool)$company_name;
        return view('auth.security_question.verify', compact('user', 'guard', 'email', 'company_name', 'setting', 'is_company_site'));
    }

    // Step 3: Verify Answer
    public function verify(Request $request, $company_name = null)
    {
        $request->validate([
            'security_answer' => 'required',
        ]);

        $email = session('temp_recovery_email');
        $guard = session('temp_recovery_guard');

        if (!$email || !$guard) {
             return redirect()->route($company_name ? 'company.security.identify' : 'security.identify', ['company_name' => $company_name])->with('error', 'Session expired.');
        }

        $models = $this->getModels();
        $user = $models[$guard]::where('email', $email)->firstOrFail();

        if (Hash::check($request->security_answer, $user->security_answer)) {
            // Answer correct. 
            // Clear temp session and set verified session
            session()->forget(['temp_recovery_email', 'temp_recovery_guard']);
            
            session([
                'reset_email' => $user->email, 
                'reset_guard' => $guard,
                'verified_at' => now(),
                'reset_company' => $company_name
            ]);
            return redirect()->route($company_name ? 'company.security.reset.form' : 'security.reset.form', ['company_name' => $company_name]);
        }

        return back()->with('error', 'Incorrect answer.');
    }

    // Step 4: Show Reset Form (with token verification)
    public function showResetForm(Request $request, $company_name = null)
    {
        $token = $request->token ?? $request->route('token');
        $email = $request->email ?? $request->query('email');

        if (!$token || !$email) {
            return redirect()->route($company_name ? 'company.security.identify' : 'security.identify', ['company_name' => $company_name])
                ->with('error', __('message.invalid_reset_link'));
        }

        // Verify token exists and is not expired (60 minutes)
        $resetRecord = DB::table('password_reset_tokens')
            ->where('email', $email)
            ->where('created_at', '>', now()->subMinutes(60))
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$resetRecord) {
            return redirect()->route($company_name ? 'company.security.identify' : 'security.identify', ['company_name' => $company_name])
                ->with('error', __('message.expired_reset_link'));
        }

        // Verify token matches
        $tokenValid = false;
        if (Hash::check($token, $resetRecord->token)) {
            $tokenValid = true;
        }

        if (!$tokenValid) {
            return redirect()->route($company_name ? 'company.security.identify' : 'security.identify', ['company_name' => $company_name])
                ->with('error', __('message.invalid_reset_link'));
        }

        $setting = (new UserController)->getSettingContext($company_name);
        $is_company_site = (bool)$company_name;
        
        return view('auth.security_question.reset', compact('company_name', 'setting', 'is_company_site', 'token', 'email'));
    }

    // Step 5: Reset Password (with token verification)
    public function reset(Request $request, $company_name = null)
    {
        $request->validate([
            'password' => 'required|min:8|confirmed',
            'token' => 'required',
            'email' => 'required|email',
        ]);

        $email = $request->email;
        $token = $request->token;

        // Verify token exists and is not expired
        $resetRecord = DB::table('password_reset_tokens')
            ->where('email', $email)
            ->where('created_at', '>', now()->subMinutes(60))
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$resetRecord) {
            return back()->with('error', __('message.expired_reset_link'));
        }

        // Verify token matches
        if (!Hash::check($token, $resetRecord->token)) {
            return back()->with('error', __('message.invalid_reset_link'));
        }

        $guard = $resetRecord->guard;
        $models = $this->getModels();
        
        if (!isset($models[$guard])) {
            return back()->with('error', __('message.invalid_reset_link'));
        }

        $user = $models[$guard]::where('email', $email)->first();

        if (!$user) {
            return back()->with('error', __('message.user_not_found'));
        }
        
        // Update password
        $user->update([
            'password' => Hash::make($request->password)
        ]);

        // Delete the used token
        DB::table('password_reset_tokens')
            ->where('email', $email)
            ->where('guard', $guard)
            ->delete();

        // Auto login
        Auth::guard($guard)->login($user);

        $routeParams = $company_name ? ['company_name' => $company_name] : [];
        return redirect()->route($this->getDashboardRoute($guard), $routeParams)
            ->with('success', __('message.password_reset_success'));
    }
}
