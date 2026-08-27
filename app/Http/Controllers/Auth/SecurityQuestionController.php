<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\SuperAdmin;
use App\Models\Admin;
use App\Models\DepartmentHead;
use App\Models\Director;
use App\Models\Employee;
use App\Models\Driver;
use App\Models\VehicleManager;
use App\Models\FuelActor;

use App\Models\User;
use App\Http\Controllers\UserController;

class SecurityQuestionController extends Controller
{
    private function getModels()
    {
        return [
            'super_admin' => SuperAdmin::class,
            'admin' => Admin::class,
            'department_head' => DepartmentHead::class,
            'director' => Director::class,
            'employee' => Employee::class,
            'driver' => Driver::class,
            'vehicle_manager' => VehicleManager::class,
            'fuel_actor' => FuelActor::class,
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
            'employee' => 'employee.dashboard',
            'driver' => 'driver.dashboard',
            'vehicle_manager' => 'vehicle_manager.dashboard',
            'fuel_actor' => 'fuel_actor.dashboard',
            'web' => 'home',
        ];
        return $routes[$guard] ?? 'login';
    }

    // Step 0: Show Recovery Method Choice (NEW)
    public function showRecoveryChoice($company_name = null)
    {
        \Log::info('showRecoveryChoice called', ['company_name' => $company_name, 'url' => request()->url()]);
        
        $setting = (new UserController)->getSettingContext($company_name);
        
        // Detect company context from URL if needed
        if (!$company_name) {
            $segments = request()->segments();
            if (count($segments) === 2 && $segments[1] === 'forgot-password') {
                $company_name = $segments[0];
                $setting = (new UserController)->getSettingContext($company_name);
            }
        }
        
        $is_company_site = (bool)$company_name;
        
        \Log::info('Rendering password_recovery_choice', ['is_company_site' => $is_company_site, 'company_name' => $company_name]);
        
        return view('auth.password_recovery_choice', compact('company_name', 'setting', 'is_company_site'));
    }

    // Step 1: Show Email Form OR Choice
    public function showIdentifyForm($company_name = null)
    {
        $setting = (new UserController)->getSettingContext($company_name);
        
        // IMPORTANT: Detect company context from URL if parameter is null
        // This handles the case where the global route matches a company URL
        if (!$company_name) {
            $uri = request()->path(); // e.g., "itdb/identify"
            $segments = request()->segments(); // e.g., ["itdb", "identify"]
            
            // If we have 2 segments and the second is "identify", first segment is company name
            if (count($segments) === 2 && $segments[1] === 'identify') {
                $company_name = $segments[0];
                $setting = (new UserController)->getSettingContext($company_name);
            }
        }
        
        $is_company_site = (bool)$company_name;
        
        // Check if user wants to use security questions instead (via query parameter)
        $method = request()->query('method'); // ?method=questions or ?method=email
        
        if (!$method) {
            // Show choice page
            return view('auth.password_recovery_choice', compact('company_name', 'setting', 'is_company_site'));
        }
        
        if ($method === 'questions') {
            // Redirect to security questions
            return redirect()->route($company_name ? 'company.security.questions' : 'security.questions', ['company_name' => $company_name]);
        }
        
        // Default: Show email form (method=email or no preference)
        $view = $is_company_site ? 'auth.security_question.identify_company' : 'auth.security_question.identify_super';
        
        return view($view, compact('company_name', 'setting', 'is_company_site'));
    }

    // Step 2: Find User and Send Verification Code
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
            return back()->with('error', 'Email not found in our records.');
        }

        if (!$user->security_question || !$user->security_answer) {
            return back()->with('error', 'This account has not set up a security question. Please contact support.');
        }

        // Generate 6-digit verification code
        $verificationCode = rand(100000, 999999);
        
        // Store in session with timestamp (valid for 10 minutes)
        session([
            'temp_recovery_email' => $email,
            'temp_recovery_guard' => $guard,
            'temp_recovery_company' => $company_name,
            'verification_code' => $verificationCode,
            'code_expires_at' => now()->addMinutes(10)
        ]);

        // Send verification code via email
        $emailSent = false;
        try {
            \Mail::raw("Your password recovery verification code is: $verificationCode\n\nThis code will expire in 10 minutes.", function($message) use ($email) {
                $message->to($email)
                        ->subject('Password Recovery Verification Code');
            });
            $emailSent = true;
        } catch (\Exception $e) {
            // Email failed - store error for debugging
            \Log::error('Failed to send verification email: ' . $e->getMessage());
        }

        // Redirect to code verification form
        // In development, show the code if email failed
        if (!$emailSent && config('app.debug')) {
            session()->flash('debug_code', $verificationCode);
            return redirect()->route($company_name ? 'company.security.verify-code.form' : 'security.verify-code.form', ['company_name' => $company_name])
                            ->with('success', 'Verification code generated (Email sending failed - code shown below for testing)');
        }
        
        return redirect()->route($company_name ? 'company.security.verify-code.form' : 'security.verify-code.form', ['company_name' => $company_name])
                        ->with('success', 'Verification code sent to your email.');
    }

    // Step 2.5: Show Code Verification Form (NEW)
    public function showVerifyCodeForm($company_name = null)
    {
        $email = session('temp_recovery_email');
        
        if (!$email || !session('verification_code')) {
            return redirect()->route($company_name ? 'company.security.identify' : 'security.identify', ['company_name' => $company_name]);
        }

        $setting = (new UserController)->getSettingContext($company_name);
        $is_company_site = (bool)$company_name;
        
        return view('auth.security_question.verify_code', compact('email', 'company_name', 'setting', 'is_company_site'));
    }

    // Step 3: Verify Code (NEW)
    public function verifyCode(Request $request, $company_name = null)
    {
        $request->validate([
            'verification_code' => 'required|numeric|digits:6',
        ]);

        $email = session('temp_recovery_email');
        $storedCode = session('verification_code');
        $expiresAt = session('code_expires_at');

        if (!$email || !$storedCode) {
            return redirect()->route($company_name ? 'company.security.identify' : 'security.identify', ['company_name' => $company_name])
                           ->with('error', 'Session expired. Please start again.');
        }

        // Check if code expired
        if (now()->greaterThan($expiresAt)) {
            session()->forget(['verification_code', 'code_expires_at']);
            return back()->with('error', 'Verification code has expired. Please request a new one.');
        }

        // Verify code
        if ($request->verification_code != $storedCode) {
            return back()->with('error', 'Invalid verification code. Please try again.');
        }

        // Code verified - clear it and proceed to security question
        session()->forget(['verification_code', 'code_expires_at']);
        session(['code_verified' => true]);

        return redirect()->route($company_name ? 'company.security.verify.form' : 'security.verify.form', ['company_name' => $company_name]);
    }

    // Step 4: Show Security Question Form
    public function showVerifyForm($company_name = null)
    {
        $email = session('temp_recovery_email');
        $guard = session('temp_recovery_guard');
        $codeVerified = session('code_verified');

        // Check if email code was verified
        if (!$codeVerified) {
            return redirect()->route($company_name ? 'company.security.identify' : 'security.identify', ['company_name' => $company_name])
                           ->with('error', 'Please verify your email first.');
        }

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

    // Step 5: Verify Security Question Answer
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

    // Step 4: Show Reset Form
    public function showResetForm($company_name = null)
    {
        if (!session('reset_email') || !session('verified_at')) {
            return redirect()->route($company_name ? 'company.security.identify' : 'security.identify', ['company_name' => $company_name]);
        }
        $setting = (new UserController)->getSettingContext($company_name);
        $is_company_site = (bool)$company_name;
        return view('auth.security_question.reset', compact('company_name', 'setting', 'is_company_site'));
    }

    // NEW: Show Security Questions Form (for 3-question recovery)
    public function showSecurityQuestionsForm($company_name = null)
    {
        $setting = (new UserController)->getSettingContext($company_name);
        $is_company_site = (bool)$company_name;
        
        // Check if we already have the user's email in session (after entering email)
        $email = session('temp_recovery_email_3q');
        $user = null;
        
        if ($email) {
            // Fetch user and their security questions
            $guard = session('temp_recovery_guard_3q');
            $models = $this->getModels();
            
            if (isset($models[$guard])) {
                $user = $models[$guard]::where('email', $email)->first();
            }
        }
        
        return view('auth.security_question.questions_form', compact('company_name', 'setting', 'is_company_site', 'user', 'email'));
    }

    // NEW: Verify Security Questions (for 3-question recovery)
    public function verifySecurityQuestions(Request $request, $company_name = null)
    {
        // If no email in session, we need to identify user first
        if (!session('temp_recovery_email_3q')) {
            $request->validate(['email' => 'required|email']);
            
            $email = $request->email;
            $user = null;
            $guard = '';

            foreach ($this->getModels() as $checkGuard => $modelClass) {
                $found = $modelClass::where('email', $email)->first();
                if ($found) {
                    // If company_name is provided, ensure user belongs to that company (except for super_admin)
                    if ($company_name && $checkGuard !== 'super_admin') {
                        if (strtolower($found->company_name ?? '') !== strtolower($company_name)) {
                            continue;
                        }
                    }
                    $user = $found;
                    $guard = $checkGuard;
                    break;
                }
            }

            if (!$user) {
                return back()->with('error', 'Email not found in our records.');
            }

            // Check if user has security questions set up
            if (!$user->security_question_1 || !$user->security_answer_1 ||
                !$user->security_question_2 || !$user->security_answer_2 ||
                !$user->security_question_3 || !$user->security_answer_3) {
                return back()->with('error', 'This account has not set up security questions. Please use email recovery or contact support.');
            }

            // Store in session and redirect back to show the questions
            session([
                'temp_recovery_email_3q' => $email,
                'temp_recovery_guard_3q' => $guard,
                'temp_recovery_company_3q' => $company_name
            ]);
            
            return back()->with('success', 'Please answer your 3 security questions below.');
        }
        
        // User already identified, now verify the 3 answers
        $request->validate([
            'answer_1' => 'required',
            'answer_2' => 'required',
            'answer_3' => 'required',
        ]);

        $email = session('temp_recovery_email_3q');
        $guard = session('temp_recovery_guard_3q');

        if (!$email || !$guard) {
            return redirect()->route($company_name ? 'company.security.questions' : 'security.questions', ['company_name' => $company_name])
                           ->with('error', 'Session expired. Please start again.');
        }

        $models = $this->getModels();
        $user = $models[$guard]::where('email', $email)->firstOrFail();

        // Check all 3 answers
        $answer1Correct = Hash::check($request->answer_1, $user->security_answer_1);
        $answer2Correct = Hash::check($request->answer_2, $user->security_answer_2);
        $answer3Correct = Hash::check($request->answer_3, $user->security_answer_3);

        if (!$answer1Correct || !$answer2Correct || !$answer3Correct) {
            return back()->with('error', 'One or more answers are incorrect. Please try again.');
        }

        // All answers correct!
        // Clear temp session and set verified session
        session()->forget(['temp_recovery_email_3q', 'temp_recovery_guard_3q', 'temp_recovery_company_3q']);
        
        session([
            'reset_email' => $user->email, 
            'reset_guard' => $guard,
            'verified_at' => now(),
            'reset_company' => $company_name
        ]);
        
        return redirect()->route($company_name ? 'company.security.reset.form' : 'security.reset.form', ['company_name' => $company_name])
                        ->with('success', 'Security questions verified successfully!');
    }

    // Step 5: Reset Password
    public function reset(Request $request, $company_name = null)
    {
        $request->validate([
            'password' => 'required|min:8|confirmed',
        ]);

        $email = session('reset_email');
        $guard = session('reset_guard');

        if (!$email || !$guard) {
            return redirect()->route($company_name ? 'company.security.identify' : 'security.identify', ['company_name' => $company_name])->with('error', 'Session expired.');
        }

        $models = $this->getModels();
        $user = $models[$guard]::where('email', $email)->firstOrFail();
        
        $user->update([
            'password' => Hash::make($request->password)
        ]);

        // Clear session
        session()->forget(['reset_email', 'reset_guard', 'verified_at', 'reset_company']);

        // Auto login
        Auth::guard($guard)->login($user);

        $routeParams = $company_name ? ['company_name' => $company_name] : [];
        return redirect()->route($this->getDashboardRoute($guard), $routeParams)->with('success', 'Password reset successfully.');
    }
}
