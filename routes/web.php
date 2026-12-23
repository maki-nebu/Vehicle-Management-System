<?php


use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileMediaController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\VehicleRequestController;
use App\Http\Controllers\Admin\DirectorController;
use App\Http\Controllers\Admin\DepartmentHeadController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\VehicleManager\DriverController;
use App\Http\Controllers\Admin\employeeController as EmployeeController;

use App\Http\Controllers\VehicleManager\CarController;
use App\Http\Controllers\VehicleManager\FuelRequestController;
use App\Http\Controllers\VehicleManager\ReceiveRequestController;
use App\Http\Controllers\VehicleManager\StatusController;
use App\Http\Controllers\VehicleManager\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Super\RequestController as SuperRequestController;
use App\Http\Controllers\Employee\DashboardController;
use App\Http\Controllers\Employee\RequestController as Request;
use App\Http\Controllers\Employee\ProfileController;
use App\Http\Controllers\Employee\FuelRequestController as EmployeeFuelRequestController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Director\DirectorDashboardController;
use App\Http\Controllers\Director\FuelCardApprovalController;
use App\Http\Controllers\Driver\DriverDashboardController;
use App\Http\Controllers\Driver\ComplaintController as DriverComplaintController;
use App\Http\Controllers\DepartmentHead\DepartmentHeadDashboardController;
use App\Http\Controllers\DepartmentHead\ComplaintController as DeptComplaintController;
use App\Http\Controllers\DepartmentHead\EmployeeController as DeptEmployeeController;
use App\Http\Controllers\DepartmentHead\RoleController as DeptRoleController;
use App\Http\Controllers\DepartmentHead\StaffController as DeptStaffController;

use App\Http\Controllers\Auth\SecurityQuestionController;
use App\Http\Controllers\Super\AdminController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\MyComplaintController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\VerificationController;
use App\Http\Controllers\VehicleManager\FuelCardPickupController;
use App\Http\Controllers\Admin\ComplaintController as AdminComplaintController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\VehicleManagerController;
use App\Http\Controllers\VehicleManager\VehicleManagerDashboardController;
use App\Http\Controllers\VehicleManager\DirectorCarAssignmentController;

// Profile photos are stored in public/uploads and storage/app/public.
// This route serves them when the storage link is missing on another computer.
Route::get('/storage/{path}', [ProfileMediaController::class, 'show'])
    ->where('path', '.*')
    ->name('profile.media');

// ========================================
// GLOBAL & AUTH ROUTES
// ========================================

// Localization
Route::get('/localization/{lang}', function ($lang) {
    if (!in_array($lang, \App\Services\JsonTranslation::supportedLocales(), true)) {
        abort(400, 'Invalid locale');
    }
    session(['locale' => $lang]);
    session(['lang_code' => $lang]);
    app()->setLocale($lang);
    return redirect()->back()->withCookie(cookie('vms_locale', $lang, 60 * 24 * 365, '/'));
});
Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

// Authentication / Home
Route::get('/', [UserController::class, 'home'])->name('root.home');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('do.login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Password Reset Routes
Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

// Security Question Password Reset (Company Context)
Route::prefix('{company_name}')->group(function() {
    Route::get('/identify', [SecurityQuestionController::class, 'showIdentifyForm'])->name('company.security.identify');
    Route::post('/identify', [SecurityQuestionController::class, 'identify'])->name('company.security.identify.submit');
    Route::get('/verify-question', [SecurityQuestionController::class, 'showVerifyForm'])->name('company.security.verify.form');
    Route::post('/verify-question', [SecurityQuestionController::class, 'verify'])->name('company.security.verify.submit');
    Route::get('/reset-password-question', [SecurityQuestionController::class, 'showResetForm'])->name('company.security.reset.form');
    Route::post('/reset-password-question', [SecurityQuestionController::class, 'reset'])->name('company.security.reset.submit');
});

// Security Question Password Reset (Global/Admin Context)
Route::get('/identify', [SecurityQuestionController::class, 'showIdentifyForm'])->name('security.identify');
Route::post('/identify', [SecurityQuestionController::class, 'identify'])->name('security.identify.submit');
Route::get('/verify-question', [SecurityQuestionController::class, 'showVerifyForm'])->name('security.verify.form');
Route::post('/verify-question', [SecurityQuestionController::class, 'verify'])->name('security.verify.submit');
Route::get('/reset-password-question', [SecurityQuestionController::class, 'showResetForm'])->name('security.reset.form');
Route::post('/reset-password-question', [SecurityQuestionController::class, 'reset'])->name('security.reset.submit');

// Generic Logged-in User Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [UserController::class, 'profile'])->name('user.profile');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('user.profile.update');
    Route::post('/profile/security', [UserController::class, 'updateSecurity'])->name('user.profile.security.update');
    Route::post('/profile/security', [UserController::class, 'updateSecurity'])->name('user.profile.security.update');
});

// Notification Redirect (Locked behind session)
Route::middleware(['auth:super_admin,admin,director,driver,department_head,vehicle_manager,fuel_actor,employee'])
    ->group(function () {
        Route::get('/notifications', [App\Http\Controllers\NotificationRedirectController::class, 'index'])
            ->name('notifications.inbox');
        Route::post('/notifications/read-all', [App\Http\Controllers\NotificationRedirectController::class, 'markAllRead'])
            ->name('notifications.inbox.read_all');
        Route::get('/notification/open/{id}', [App\Http\Controllers\NotificationRedirectController::class, 'open'])
            ->name('notification.open');
    });

// ========================================
// SUPER ADMIN ROUTES
// ========================================
Route::prefix('super-admin')
    ->name('super_admin.')
    ->middleware(['auth:super_admin'])
    ->group(function () {

        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/admins', [AdminController::class, 'index'])->name('admins.index');
        Route::get('/admins/create', [AdminController::class, 'create'])->name('admins.create');
        Route::post('/admins', [AdminController::class, 'store'])->name('admins.store');
        Route::post('/admins/bulk-destroy', [AdminController::class, 'bulkDestroy'])->name('admins.bulk_destroy');
        Route::get('/admins/bulk-export', [AdminController::class, 'bulkExport'])->name('admins.bulk_export');
        Route::get('/admins/{admin}/edit', [AdminController::class, 'edit'])->name('admins.edit');
        Route::put('/admins/{admin}', [AdminController::class, 'update'])->name('admins.update');
        Route::delete('/admins/{admin}', [AdminController::class, 'destroy'])->name('admins.destroy');
        Route::get('/admins/{admin}', [AdminController::class, 'show'])->name('admins.show');
        Route::get('/admins/{admin}/export', [AdminController::class, 'export'])->name('admins.export');
        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
        Route::post('/settings/profile', [AdminController::class, 'updateProfile'])->name('settings.profile.update');
        Route::put('/settings/password', [AdminController::class, 'updatePassword'])->name('settings.password.update');
        Route::post('/profile/security', [\App\Http\Controllers\Super\ProfileController::class, 'updateSecurity'])->name('profile.security.update');

        Route::get('/company-requests', [SuperRequestController::class, 'index'])->name('requests.index');
        Route::post('/company-requests/bulk-destroy', [SuperRequestController::class, 'bulkDestroy'])->name('requests.bulk_destroy');
        Route::get('/company-requests/bulk-export', [SuperRequestController::class, 'bulkExport'])->name('requests.bulk_export');
        Route::post('/company-requests/{id}/approve', [SuperRequestController::class, 'approve'])->name('requests.approve');
        Route::post('/company-requests/{id}/reject', [SuperRequestController::class, 'reject'])->name('requests.reject');
        Route::get('/company-requests/{id}/complete', [SuperRequestController::class, 'complete'])->name('requests.complete');
        Route::post('/company-requests/{id}/store-account', [SuperRequestController::class, 'storeAccount'])->name('requests.storeAccount');
        Route::get('/company-requests/{id}', [SuperRequestController::class, 'show'])->name('requests.show');
        Route::get('/company-requests/{id}/export', [SuperRequestController::class, 'export'])->name('requests.export');
        Route::delete('/company-requests/{id}', [SuperRequestController::class, 'destroy'])->name('requests.destroy');

        // Reports
        Route::get('/reports', [\App\Http\Controllers\Super\ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/new', [\App\Http\Controllers\Super\ReportController::class, 'create'])->name('reports.create');
        Route::post('/reports/generate', [\App\Http\Controllers\Super\ReportController::class, 'generate'])->name('reports.generate');
        Route::post('/reports/download-preview', [\App\Http\Controllers\Super\ReportController::class, 'downloadPreview'])->name('reports.download_preview');
        Route::post('/reports/store', [\App\Http\Controllers\Super\ReportController::class, 'store'])->name('reports.store');
        Route::post('/reports/saved/bulk-destroy', [\App\Http\Controllers\Super\ReportController::class, 'bulkDestroySaved'])->name('reports.saved.bulk_destroy');
        Route::get('/reports/saved/bulk-export', [\App\Http\Controllers\Super\ReportController::class, 'bulkExportSaved'])->name('reports.saved.bulk_export');
        Route::get('/reports/saved/{id}', [\App\Http\Controllers\Super\ReportController::class, 'showSaved'])->name('reports.show_saved');
        Route::get('/reports/saved/{id}/download', [\App\Http\Controllers\Super\ReportController::class, 'downloadSaved'])->name('reports.download_saved');
        Route::delete('/reports/saved/{id}', [\App\Http\Controllers\Super\ReportController::class, 'destroySaved'])->name('reports.saved.destroy');
        Route::post('/reports/bulk-destroy', [\App\Http\Controllers\Super\ReportController::class, 'bulkDestroy'])->name('reports.bulk_destroy');
        Route::get('/reports/bulk-export', [\App\Http\Controllers\Super\ReportController::class, 'bulkExportSelected'])->name('reports.bulk_export');
        Route::delete('/reports/{id}', [\App\Http\Controllers\Super\ReportController::class, 'destroy'])->name('reports.destroy');
        Route::get('/reports/{company_name}', [\App\Http\Controllers\Super\ReportController::class, 'show'])->name('reports.show');
        Route::get('/reports/{company_name}/export_list', [\App\Http\Controllers\Super\ReportController::class, 'exportList'])->name('reports.export_list');
        Route::get('/reports/view/{id}', [\App\Http\Controllers\Super\ReportController::class, 'detail'])->name('reports.detail');
        Route::post('/reports/{id}/reply', [\App\Http\Controllers\Super\ReportController::class, 'reply'])->name('reports.reply');
        Route::get('/reports/{id}/export', [\App\Http\Controllers\Super\ReportController::class, 'export'])->name('reports.export');

        // Complaints
        Route::get('/complaints', [\App\Http\Controllers\Super\ComplaintController::class, 'index'])->name('complaints.index');
        Route::get('/complaints/create', [\App\Http\Controllers\Super\ComplaintController::class, 'create'])->name('complaints.create');
        Route::get('/complaints/chat/{admin_id}', [\App\Http\Controllers\Super\ComplaintController::class, 'chat'])->name('complaints.chat');
        Route::get('/complaints/export/{type}', [\App\Http\Controllers\Super\ComplaintController::class, 'exportList'])->name('complaints.export_list');
        Route::get('/complaints/{id}/export', [\App\Http\Controllers\Super\ComplaintController::class, 'exportDetail'])->name('complaints.export_detail');
        Route::post('/complaints/bulk-destroy', [\App\Http\Controllers\Super\ComplaintController::class, 'bulkDestroy'])->name('complaints.bulk_destroy');
        Route::get('/complaints/bulk-export', [\App\Http\Controllers\Super\ComplaintController::class, 'bulkExport'])->name('complaints.bulk_export');
        Route::post('/complaints', [\App\Http\Controllers\Super\ComplaintController::class, 'store'])->name('complaints.store');
        Route::put('/complaints/{id}', [\App\Http\Controllers\Super\ComplaintController::class, 'update'])->name('complaints.update');
        Route::delete('/complaints/{id}', [\App\Http\Controllers\Super\ComplaintController::class, 'destroy'])->name('complaints.destroy');
        Route::get('/complaints/{id}', [\App\Http\Controllers\Super\ComplaintController::class, 'show'])->name('complaints.show');
        Route::post('/complaints/{id}/reply', [\App\Http\Controllers\Super\ComplaintController::class, 'reply'])->name('complaints.reply');
        Route::post('/complaints/{id}/resolve', [\App\Http\Controllers\Super\ComplaintController::class, 'resolve'])->name('complaints.resolve');

        // Direct Chat with Bureau Admins
        Route::get('/chat', [\App\Http\Controllers\Super\ComplaintController::class, 'create'])->name('chat.index');

        // Information
        Route::get('/information', [\App\Http\Controllers\Super\InformationController::class, 'index'])->name('information.index');
        Route::get('/information/{companyName}', [\App\Http\Controllers\Super\InformationController::class, 'show'])->name('information.show');
        Route::get('/information/{companyName}/live', [\App\Http\Controllers\Super\InformationController::class, 'live'])->name('information.live');
        Route::get('/information/{companyName}/export/{type}', [\App\Http\Controllers\Super\InformationController::class, 'export'])->name('information.export');
        Route::get('/information/{companyName}/print', [\App\Http\Controllers\Super\InformationController::class, 'print'])->name('information.print');

        // Global Site Settings
        Route::get('/site-settings', [\App\Http\Controllers\Super\SettingController::class, 'index'])->name('site_settings.index');
        Route::post('/site-settings', [\App\Http\Controllers\Super\SettingController::class, 'update'])->name('site_settings.update');
        
        // Upload Diagnostic Test
        Route::get('/test-upload', [\App\Http\Controllers\Super\SettingController::class, 'testUploadPage'])->name('test.upload.page');
        Route::post('/test-upload', [\App\Http\Controllers\Super\SettingController::class, 'testUploadProcess'])->name('test.upload.process');

        // Access Control (Super Admin)
        Route::resource('roles', \App\Http\Controllers\Super\RoleController::class);
        Route::resource('staff', \App\Http\Controllers\Super\StaffController::class);

        // Notifications
        Route::get('/notifications', [\App\Http\Controllers\Super\NotificationController::class, 'index'])->name('notifications.index');
        Route::get('/notifications/{id}/read', [\App\Http\Controllers\Super\NotificationController::class, 'markAsRead'])->name('notifications.read');
        Route::get('/notifications/mark-all-read', [\App\Http\Controllers\Super\NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');
        
        // Notification API routes for real-time updates
        Route::get('/notifications/api/unread', [\App\Http\Controllers\Super\NotificationController::class, 'getUnreadNotifications'])->name('notifications.api.unread');
        Route::get('/notifications/api/check', [\App\Http\Controllers\Super\NotificationController::class, 'checkNewNotifications'])->name('notifications.api.check');

        // Trip Status (Global/Super Admin Context)
        Route::get('/status/overdue-check', [StatusController::class, 'checkOverdueTrips'])->name('status.overdue-check');
        Route::post('/status/accept', [StatusController::class, 'acceptTrip'])->name('status.accept');
});

// ========================================
// SUPER ADMIN PORTAL HOME (Super Admin Only)
// ========================================
Route::middleware(['auth:super_admin'])->get('/home', [UserController::class, 'home'])->name('home');
Route::get('/about', [UserController::class, 'about'])->name('about');
Route::get('/contact', [UserController::class, 'contact'])->name('contact');

// Login is already defined at line 67 as 'login'

// ========================================
// COMPANY SPECIFIC ROUTES (Prefixed by Company Name)
// ========================================
Route::prefix('{company_name}')->middleware(['company_context'])->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('company.logout');


    // DIRECTOR ROUTES
    Route::middleware(['auth:director'])->prefix('director')->name('director.')->group(function () {
        Route::get('/dashboard', [DirectorDashboardController::class, 'index'])->name('dashboard');
        Route::get('/assignments', [DirectorDashboardController::class, 'assignments'])->name('assignments');
        Route::get('/assignments/export/{type}', [DirectorDashboardController::class, 'exportAssignments'])->name('assignments.export');
        Route::post('/assignments/{id}/accept', [DirectorDashboardController::class, 'accept'])->name('accept');
        Route::get('/history', [DirectorDashboardController::class, 'history'])->name('history');
        Route::get('/history/export/{type}', [DirectorDashboardController::class, 'exportHistory'])->name('history.export');
        Route::get('reports', [\App\Http\Controllers\Director\ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/create', [\App\Http\Controllers\Director\ReportController::class, 'create'])->name('reports.create');
        Route::post('reports/generate', [\App\Http\Controllers\Director\ReportController::class, 'generate'])->name('reports.generate');
        Route::post('reports/store', [\App\Http\Controllers\Director\ReportController::class, 'store'])->name('reports.store');
        Route::get('/reports/old', [DirectorDashboardController::class, 'reports'])->name('reports');
        Route::get('reports/{id}', [\App\Http\Controllers\Director\ReportController::class, 'show'])->name('reports.show');
        Route::post('reports/{id}/submit', [\App\Http\Controllers\Director\ReportController::class, 'submit'])->name('reports.submit');
        Route::get('/profile', [DirectorDashboardController::class, 'profile'])->name('profile');
        Route::put('/profile', [DirectorDashboardController::class, 'updateProfile'])->name('profile.update');
        Route::post('/profile/security', [DirectorDashboardController::class, 'updateSecurity'])->name('profile.security.update');
        
        // Complaints
        Route::get('/complaints', [\App\Http\Controllers\Director\ComplaintController::class, 'index'])->name('complaints.index');
        Route::post('/complaints', [\App\Http\Controllers\Director\ComplaintController::class, 'store'])->name('complaints.store');
        Route::get('/complaints/export/{type}', [\App\Http\Controllers\Director\ComplaintController::class, 'exportList'])->name('complaints.export_list');
        Route::get('/complaints/{id}', [\App\Http\Controllers\Director\ComplaintController::class, 'show'])->name('complaints.show');
        Route::get('/complaints/{id}/export', [\App\Http\Controllers\Director\ComplaintController::class, 'exportDetail'])->name('complaints.export_detail');
        Route::delete('/complaints/{id}', [\App\Http\Controllers\Director\ComplaintController::class, 'destroy'])->name('complaints.destroy');
        Route::post('/complaints/{id}/reply', [\App\Http\Controllers\Director\ComplaintController::class, 'reply'])->name('complaints.reply');

        // Fuel Card Approvals
        Route::prefix('fuel-cards')->name('fuel-cards.')->group(function () {
            Route::get('/', [FuelCardApprovalController::class, 'index'])->name('index');
            Route::get('/history', [FuelCardApprovalController::class, 'history'])->name('history');
            Route::get('/export/{type}', [FuelCardApprovalController::class, 'export'])->name('export');
            Route::get('/{fuelCard}', [FuelCardApprovalController::class, 'show'])->name('show');
            Route::get('/{fuelCard}/pdf', [FuelCardApprovalController::class, 'downloadPdf'])->name('pdf');
            Route::post('/{fuelCard}/approve', [FuelCardApprovalController::class, 'approve'])->name('approve');
            Route::post('/{fuelCard}/reject', [FuelCardApprovalController::class, 'reject'])->name('reject');
        });
    });

    // DRIVER ROUTES
    Route::middleware(['auth:driver'])->prefix('driver')->name('driver.')->group(function () {
        Route::get('/dashboard', [DriverDashboardController::class, 'index'])->name('dashboard');
        Route::get('/assigned-work', [DriverDashboardController::class, 'assignedWork'])->name('assigned_work');
        Route::get('/assigned-work/export/{type}', [DriverDashboardController::class, 'exportAssignedWork'])->name('assigned_work.export');
        Route::get('/trips', [DriverDashboardController::class, 'trips'])->name('trips');
        Route::get('/trips/export', [DriverDashboardController::class, 'exportTrips'])->name('trips.export');
        Route::get('reports', [\App\Http\Controllers\Driver\ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/create', [\App\Http\Controllers\Driver\ReportController::class, 'create'])->name('reports.create');
        Route::post('reports/generate', [\App\Http\Controllers\Driver\ReportController::class, 'generate'])->name('reports.generate');
        Route::post('reports/store', [\App\Http\Controllers\Driver\ReportController::class, 'store'])->name('reports.store');
        Route::get('/reports/old', [DriverDashboardController::class, 'reports'])->name('reports');
        Route::get('reports/{id}', [\App\Http\Controllers\Driver\ReportController::class, 'show'])->name('reports.show');
        Route::delete('/trips/{id}', [DriverDashboardController::class, 'destroyTrip'])->name('trips.destroy');
        Route::get('/trips/{id}/pdf', [DriverDashboardController::class, 'tripPdf'])->name('trips.pdf');
        Route::post('/trip/{id}/start/{type?}', [DriverDashboardController::class, 'startTrip'])->name('trip.start');
        Route::post('/trip/{id}/end/{type?}', [DriverDashboardController::class, 'endTrip'])->name('trip.end');
        
        // Fuel Requests
        Route::get('/fuel/create', [DriverDashboardController::class, 'fuelRequestCreate'])->name('fuel.create');
        Route::post('/fuel/store', [DriverDashboardController::class, 'fuelRequestStore'])->name('fuel.store');
        Route::get('/fuel/history', [DriverDashboardController::class, 'fuelRequestIndex'])->name('fuel.index');
        Route::get('/fuel/export/{type}', [DriverDashboardController::class, 'fuelRequestExport'])->name('fuel.export');
        Route::get('/fuel/{id}/edit', [DriverDashboardController::class, 'fuelRequestEdit'])->name('fuel.edit');
        Route::put('/fuel/{id}', [DriverDashboardController::class, 'fuelRequestUpdate'])->name('fuel.update');
        Route::delete('/fuel/{id}', [DriverDashboardController::class, 'fuelRequestDestroy'])->name('fuel.destroy');
        Route::post('/fuel/{id}/receipt', [DriverDashboardController::class, 'fuelRequestUploadReceipt'])->name('fuel.upload');
        Route::get('/fuel/{id}/pdf', [DriverDashboardController::class, 'fuelRequestPdf'])->name('fuel.pdf');
        
        Route::get('/profile', [DriverDashboardController::class, 'profile'])->name('profile');
        Route::put('/profile', [DriverDashboardController::class, 'updateProfile'])->name('profile.update');
        Route::post('/profile/security', [DriverDashboardController::class, 'updateSecurity'])->name('profile.security.update');
        
        // Complaints
        Route::get('/complaints', [DriverComplaintController::class, 'index'])->name('complaints.index');
        Route::get('/complaints/create', [DriverComplaintController::class, 'create'])->name('complaints.create');
        Route::post('/complaints', [DriverComplaintController::class, 'store'])->name('complaints.store');
        Route::get('/complaints/export/{type}', [DriverComplaintController::class, 'exportList'])->name('complaints.export_list');
        Route::get('/complaints/{id}', [DriverComplaintController::class, 'show'])->name('complaints.show');
        Route::get('/complaints/{id}/export', [DriverComplaintController::class, 'exportDetail'])->name('complaints.export_detail');
        Route::post('/complaints/{id}/reply', [DriverComplaintController::class, 'reply'])->name('complaints.reply');
        Route::delete('/complaints/{id}', [DriverComplaintController::class, 'destroy'])->name('complaints.destroy');
    });

    // DEPARTMENT HEAD ROUTES
    Route::middleware(['auth:department_head'])->prefix('department')->name('department.')->group(function () {
        Route::get('/dashboard', [DepartmentHeadDashboardController::class, 'index'])->name('dashboard'); 
        Route::get('/profile', [DepartmentHeadDashboardController::class, 'profile'])->name('profile');
        Route::put('/profile', [DepartmentHeadDashboardController::class, 'updateProfile'])->name('profile.update');
        Route::post('/profile/security', [DepartmentHeadDashboardController::class, 'updateSecurity'])->name('profile.security.update');
        
        Route::get('/requests', [DepartmentHeadDashboardController::class, 'viewRequests'])->name('requests');
        Route::get('/requests/export/{type}', [DepartmentHeadDashboardController::class, 'exportRequests'])->name('requests.export');
        Route::get('/requests/{id}/view', [DepartmentHeadDashboardController::class, 'showRequest'])->name('request.view');
        Route::get('/requests/{id}/pdf', [DepartmentHeadDashboardController::class, 'downloadSingleRequestPdf'])->name('request.pdf');
        Route::get('/requests/{id}/edit', [DepartmentHeadDashboardController::class, 'editEmployeeRequest'])->name('request.edit');
        Route::put('/requests/{id}', [DepartmentHeadDashboardController::class, 'updateEmployeeRequest'])->name('request.update');
        Route::delete('/requests/{id}', [DepartmentHeadDashboardController::class, 'destroyEmployeeRequest'])->name('request.destroy');
        Route::post('/requests/{id}/approve', [DepartmentHeadDashboardController::class, 'approveRequest'])->name('request.approve');
        Route::post('/requests/{id}/reject', [DepartmentHeadDashboardController::class, 'rejectRequest'])->name('request.reject');

        Route::get('/get-employees-by-department', [DepartmentHeadDashboardController::class, 'getEmployeesByDepartment'])->name('get_employees_by_department');
        
        Route::get('/my-requests', [DepartmentHeadDashboardController::class, 'myRequests'])->name('my_requests');
        Route::get('/my-requests/export/{type}', [DepartmentHeadDashboardController::class, 'exportMyRequests'])->name('my_requests.export');
        Route::get('/my-requests/{id}/edit', [DepartmentHeadDashboardController::class, 'editMyRequest'])->name('my_request.edit');
        Route::put('/my-requests/{id}', [DepartmentHeadDashboardController::class, 'updateMyRequest'])->name('my_request.update');
        Route::delete('/my-requests/{id}', [DepartmentHeadDashboardController::class, 'destroyMyRequest'])->name('my_request.destroy');
        Route::get('/my-requests/{id}/pdf', [DepartmentHeadDashboardController::class, 'downloadMyPersonalRequestPdf'])->name('my_request.pdf');
        Route::get('/request/new', [DepartmentHeadDashboardController::class, 'createRequest'])->name('request.create');
        Route::post('/request/store', [DepartmentHeadDashboardController::class, 'storeRequest'])->name('request.store');
        
        Route::get('/available-cars', [DepartmentHeadDashboardController::class, 'availableCars'])->name('available_cars');
        Route::get('reports', [\App\Http\Controllers\DepartmentHead\ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/create', [\App\Http\Controllers\DepartmentHead\ReportController::class, 'create'])->name('reports.create');
        Route::post('reports/generate', [\App\Http\Controllers\DepartmentHead\ReportController::class, 'generate'])->name('reports.generate');
        Route::post('reports/store', [\App\Http\Controllers\DepartmentHead\ReportController::class, 'store'])->name('reports.store');
        Route::get('/reports/old', [DepartmentHeadDashboardController::class, 'reports'])->name('reports');
        Route::get('/reports/export', [DepartmentHeadDashboardController::class, 'exportReports'])->name('reports.export');
        Route::get('reports/{id}', [\App\Http\Controllers\DepartmentHead\ReportController::class, 'show'])->name('reports.show');
        Route::post('reports/{id}/submit', [\App\Http\Controllers\DepartmentHead\ReportController::class, 'submit'])->name('reports.submit');
        Route::post('/reports/send', [DepartmentHeadDashboardController::class, 'sendReportToAdmin'])->name('reports.send');
        
        // Employee & Staff Management
        Route::get('/employees/{id}/pdf', [DeptEmployeeController::class, 'downloadEmployeePdf'])->name('employees.pdf');
        Route::get('/employees/export/list/{type}', [DeptEmployeeController::class, 'exportList'])->name('employees.export_list');
        Route::resource('employees', DeptEmployeeController::class);
        Route::get('/roles/export/list/{type}', [DeptRoleController::class, 'exportList'])->name('roles.export_list');
        Route::resource('roles', DeptRoleController::class);
        Route::resource('staff', DeptStaffController::class);

        // Complaints
        Route::get('/complaints', [DeptComplaintController::class, 'index'])->name('complaints.index');
        Route::get('/complaints/create', [DeptComplaintController::class, 'create'])->name('complaints.create');
        Route::post('/complaints', [DeptComplaintController::class, 'store'])->name('complaints.store');
        Route::get('/complaints/export/{type}', [DeptComplaintController::class, 'exportList'])->name('complaints.export_list');
        Route::get('/complaints/{id}', [DeptComplaintController::class, 'show'])->name('complaints.show');
        Route::get('/complaints/{id}/edit', [DeptComplaintController::class, 'edit'])->name('complaints.edit');
        Route::put('/complaints/{id}', [DeptComplaintController::class, 'update'])->name('complaints.update');
        Route::delete('/complaints/{id}', [DeptComplaintController::class, 'destroy'])->name('complaints.destroy');
        Route::get('/complaints/{id}/export', [DeptComplaintController::class, 'exportDetail'])->name('complaints.export_detail');
        Route::post('/complaints/{id}/reply', [DeptComplaintController::class, 'reply'])->name('complaints.reply');
    });



    // VEHICLE MANAGER ROUTES
    // Vehicle Manager Dashboard & Profile (Strictly Vehicle Manager)
    Route::middleware(['auth:vehicle_manager'])->prefix('vehicle-manager')->name('vehicle_manager.')->group(function () {
        Route::get('/dashboard', [VehicleManagerDashboardController::class, 'index'])->name('dashboard');
        
        Route::get('/available', [VehicleManagerDashboardController::class, 'available'])->name('available.index');
        Route::get('/available/export/{type}', [VehicleManagerDashboardController::class, 'exportAvailable'])->name('available.export');
        
        // Live Driver Tracking
        Route::get('/live-tracking', function () {
            return view('vehicle_manager.live_tracking');
        })->name('live_tracking');
        
        Route::get('/mission-control', [VehicleManagerDashboardController::class, 'missionControl'])->name('mission_control');
        Route::get('/mission-control/live-locations', [VehicleManagerDashboardController::class, 'liveLocations'])->name('mission_control.live_locations');
        Route::get('/profile', [VehicleManagerDashboardController::class, 'profile'])->name('profile');
        Route::put('/profile', [VehicleManagerDashboardController::class, 'updateProfile'])->name('profile.update');
        Route::post('/profile/security', [VehicleManagerDashboardController::class, 'updateSecurity'])->name('profile.security.update');
        
        // Service Records
        Route::get('/service', [\App\Http\Controllers\VehicleManager\ServiceController::class, 'index'])->name('service.index');
        Route::get('/service/create', [\App\Http\Controllers\VehicleManager\ServiceController::class, 'create'])->name('service.create');
        Route::post('/service', [\App\Http\Controllers\VehicleManager\ServiceController::class, 'store'])->name('service.store');
        Route::get('/service/{id}', [\App\Http\Controllers\VehicleManager\ServiceController::class, 'show'])->name('service.show');
        Route::get('/service/{id}/edit', [\App\Http\Controllers\VehicleManager\ServiceController::class, 'edit'])->name('service.edit');
        Route::put('/service/{id}', [\App\Http\Controllers\VehicleManager\ServiceController::class, 'update'])->name('service.update');
        Route::delete('/service/{id}', [\App\Http\Controllers\VehicleManager\ServiceController::class, 'destroy'])->name('service.destroy');
        Route::post('/service/{id}/approve', [\App\Http\Controllers\VehicleManager\ServiceController::class, 'approve'])->name('service.approve');
        Route::post('/service/{id}/reject', [\App\Http\Controllers\VehicleManager\ServiceController::class, 'reject'])->name('service.reject');
        Route::post('/service/{id}/schedule', [\App\Http\Controllers\VehicleManager\ServiceController::class, 'schedule'])->name('service.schedule');
        Route::post('/service/{id}/complete', [\App\Http\Controllers\VehicleManager\ServiceController::class, 'complete'])->name('service.complete');
        
        // Accident Information
        Route::get('/accident', [\App\Http\Controllers\VehicleManager\AccidentController::class, 'index'])->name('accident.index');
        Route::get('/accident/create', [\App\Http\Controllers\VehicleManager\AccidentController::class, 'create'])->name('accident.create');
        Route::post('/accident', [\App\Http\Controllers\VehicleManager\AccidentController::class, 'store'])->name('accident.store');
        Route::get('/accident/{id}', [\App\Http\Controllers\VehicleManager\AccidentController::class, 'show'])->name('accident.show');
        Route::get('/accident/{id}/edit', [\App\Http\Controllers\VehicleManager\AccidentController::class, 'edit'])->name('accident.edit');
        Route::put('/accident/{id}', [\App\Http\Controllers\VehicleManager\AccidentController::class, 'update'])->name('accident.update');
        Route::delete('/accident/{id}', [\App\Http\Controllers\VehicleManager\AccidentController::class, 'destroy'])->name('accident.destroy');
        
        // Maintenance Records
        Route::get('/maintenance', [\App\Http\Controllers\VehicleManager\MaintenanceController::class, 'index'])->name('maintenance.index');
        Route::get('/maintenance/create', [\App\Http\Controllers\VehicleManager\MaintenanceController::class, 'create'])->name('maintenance.create');
        Route::post('/maintenance', [\App\Http\Controllers\VehicleManager\MaintenanceController::class, 'store'])->name('maintenance.store');
        Route::get('/maintenance/{id}', [\App\Http\Controllers\VehicleManager\MaintenanceController::class, 'show'])->name('maintenance.show');
        Route::get('/maintenance/{id}/edit', [\App\Http\Controllers\VehicleManager\MaintenanceController::class, 'edit'])->name('maintenance.edit');
        Route::put('/maintenance/{id}', [\App\Http\Controllers\VehicleManager\MaintenanceController::class, 'update'])->name('maintenance.update');
        Route::delete('/maintenance/{id}', [\App\Http\Controllers\VehicleManager\MaintenanceController::class, 'destroy'])->name('maintenance.destroy');
    });

    // Vehicle Manager Settings (Shared with Admin)
    Route::middleware(['auth:vehicle_manager,admin'])->prefix('vehicle-manager')->name('vehicle_manager.')->group(function () {
        // Settings (Moved from Admin)
        Route::get('/settings', [SettingController::class, 'index'])->name('setting.index');
        Route::get('/settings/general', [SettingController::class, 'showGeneral'])->name('setting.general');
        Route::get('/settings/english', [SettingController::class, 'showEnglish'])->name('setting.english');
        Route::get('/settings/amharic', [SettingController::class, 'showAmharic'])->name('setting.amharic');
        Route::get('/settings/contact', [SettingController::class, 'showContact'])->name('setting.contact');
        Route::get('/settings/home', [SettingController::class, 'showHome'])->name('setting.home');
        
        Route::get('/debug-perms', function() {
            $user = auth()->user();
            if (!$user) return "No user logged in via auth() helper";
            
            // AUTO-FIX LOGIC
            $permissions = [
                'manage_drivers',
                'manage_cars',
                'manage_fuel_actors',
                'manage_fuel_requests',
                'manage_vehicle_requests',
                'view_trip_status',
                'view_reports',
                'manage_fuel_cards',
                'manage_complaints',
            ];
            
            echo "<h1>Permission Fixer & Debugger</h1>";
            
            foreach ($permissions as $perm) {
                try {
                    // 1. Create Permission
                    \Spatie\Permission\Models\Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'vehicle_manager']);
                    echo "Checked/Created permission: $perm <br>";
                } catch (\Exception $e) {
                     echo "Error creating $perm: " . $e->getMessage() . "<br>";
                }
            }
            
            // 2. Create Role
            $role = \Spatie\Permission\Models\Role::firstOrCreate([
                'name' => 'Vehicle Manager',
                'guard_name' => 'vehicle_manager'
            ]);
            echo "Checked/Created Role: Vehicle Manager<br>";
            
            // 3. Assign Permissions to Role
            $role->syncPermissions($permissions);
            echo "Synced permissions to Role<br>";
            
            // 4. Assign Role to User
            if (!$user->hasRole('Vehicle Manager')) {
                $user->assignRole($role);
                echo "<b>Assigned 'Vehicle Manager' role to user!</b><br>";
            } else {
                echo "User already has 'Vehicle Manager' role.<br>";
            }
            
            // CLEAR CACHE
            app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
            echo "Permissions cache cleared.<br>";
            
            echo "<hr>";
            
            echo "<h1>User Status Now</h1>";
            echo "Class: " . get_class($user) . "<br>";
            
            echo "<h2>Permissions Check</h2>";
            try {
                echo "Has 'manage_cars'? " . ($user->hasPermissionTo('manage_cars', 'vehicle_manager') ? '<b style="color:green">YES</b>' : '<b style="color:red">NO</b>') . "<br>";
            } catch (\Exception $e) {
                echo "Error: " . $e->getMessage();
            }
            
            echo "<h2>All Permissions</h2>";
            foreach($user->getAllPermissions() as $perm) {
                echo $perm->name . " (" . $perm->guard_name . ")<br>";
            }
            
            return "<br><a href='" . route('vehicle_manager.dashboard') . "'>Return to Dashboard</a>";
        });


        Route::post('/settings/general/save', [SettingController::class, 'general'])->name('set.settings');
        Route::post('/settings/contact/save', [SettingController::class, 'contact'])->name('set.contactsettings');
        Route::post('/settings/en/save', [SettingController::class, 'setEn'])->name('seten.settings');
        Route::post('/settings/am/save', [SettingController::class, 'setAm'])->name('setam.settings');
        Route::post('/settings/or/save', [SettingController::class, 'setOr'])->name('setor.settings');
        Route::post('/settings/visibility/save', [SettingController::class, 'homesetting'])->name('visibility.settings');
        Route::post('/settings/head/save', [SettingController::class, 'setHeadMessage'])->name('setmessage.settings');


        // --- MIGRATED FROM ADMIN ---
        // NOTE: These routes are now under 'vehicle_manager' name prefix.

        // Driver
        Route::resource('driver', DriverController::class);

        // Cars
        Route::get('cars/{car}/requests-pdf', [CarController::class, 'downloadRequestsPdf'])->name('cars.requests.pdf');
        Route::resource('cars', CarController::class);

        // Fuel Actor


        // Content Manager (Keep strictly admin managed? Or self-manage?) 
        // Route::resource('content_manager', ContentManagerController::class); // Usually admin manages managers

        // Fuel Request
        Route::get('fuel_request/{id}/pdf', [FuelRequestController::class, 'downloadPdf'])->name('fuel_request.pdf');
        Route::put('fuel/request', [FuelRequestController::class, 'update'])->name('fuel.request.update.fallback');
        Route::get('fuel/request', [FuelRequestController::class, 'index'])->name('fuel.request');

        Route::resource('fuel_request', FuelRequestController::class);


        // Receive Requests
        Route::get('requests/department-head', [ReceiveRequestController::class, 'departmentHead'])->name('requests.department_head');
        Route::get('requests/employee', [ReceiveRequestController::class, 'employee'])->name('requests.employee');
        
        // Request Actions (Assign/Reject)
        Route::get('requests/{id}/assign', [ReceiveRequestController::class, 'assign'])->name('requests.assign');
        Route::post('requests/{id}/assign', [ReceiveRequestController::class, 'storeAssignment'])->name('requests.store_assignment');
        // Duplicate line removed
        Route::post('requests/{id}/reject', [ReceiveRequestController::class, 'reject'])->name('requests.reject');
        Route::delete('requests/{id}/delete', [ReceiveRequestController::class, 'destroy'])->name('requests.destroy');

        // Employee Request Actions
        Route::get('requests/employee/{id}/assign', [ReceiveRequestController::class, 'assignEmployee'])->name('requests.employee.assign');
        Route::post('requests/employee/{id}/assign', [ReceiveRequestController::class, 'storeAssignmentEmployee'])->name('requests.employee.store_assignment');
        Route::post('requests/employee/{id}/reject', [ReceiveRequestController::class, 'rejectEmployee'])->name('requests.employee.reject');

        // Director/Vehicle Requests (If needed)
        Route::get('/requests', [VehicleRequestController::class, 'index'])->name('requests.index');
        Route::get('/requests/{id}/approve', [VehicleRequestController::class, 'showApproveForm'])->name('requests.approve.form');
        Route::post('/requests/{id}/approve', [VehicleRequestController::class, 'approve'])->name('requests.approve.submit');
        Route::post('/requests/{request}/reject', [VehicleRequestController::class, 'reject'])->name('requests.vehicle.reject');
        Route::get('/requests/{request}/complete', [VehicleRequestController::class, 'complete'])->name('requests.complete');

        // Status
        Route::get('status', [StatusController::class, 'index'])->name('status.index');
        Route::get('status/fetch', [StatusController::class, 'fetchActiveTrips'])->name('status.fetch');
        Route::get('status/overdue-check', [StatusController::class, 'checkOverdueTrips'])->name('status.overdue-check');
        Route::post('status/accept', [StatusController::class, 'acceptTrip'])->name('status.accept');
        Route::get('status/{type}/{id}/details', [StatusController::class, 'showDetails'])->name('status.show');
        Route::get('status/{type}/{id}/pdf', [StatusController::class, 'downloadPdf'])->name('status.pdf');
        Route::get('status/{type}/{id}/print', [StatusController::class, 'printDetails'])->name('status.print');
        Route::get('status/{type}/{id}/html', [StatusController::class, 'downloadHtml'])->name('status.html');
        Route::post('status', [StatusController::class, 'store'])->name('status.store');
        Route::put('status/{status}', [StatusController::class, 'update'])->name('status.update');
        Route::delete('status/{status}', [StatusController::class, 'destroy'])->name('status.destroy');

        // Reports
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/create', [ReportController::class, 'create'])->name('reports.create');
        Route::post('reports/generate', [ReportController::class, 'generate'])->name('reports.generate');
        Route::post('reports/store', [ReportController::class, 'store'])->name('reports.store');
        Route::get('reports/export', [ReportController::class, 'export'])->name('reports.export');
        Route::get('reports/{id}', [ReportController::class, 'show'])->name('reports.show');
        Route::post('reports/{id}/submit', [ReportController::class, 'submit'])->name('reports.submit');
        Route::get('reports/{id}/attachment/download', [ReportController::class, 'downloadAttachment'])->name('reports.download_attachment');

        // Fuel Card Pickup Requests
        Route::prefix('fuel-cards')->name('fuel_cards.')->group(function () {
            Route::get('/', [FuelCardPickupController::class, 'index'])->name('index');
            Route::get('/history', [FuelCardPickupController::class, 'history'])->name('history');
            Route::get('/create', [FuelCardPickupController::class, 'create'])->name('create');
            Route::post('/', [FuelCardPickupController::class, 'store'])->name('store');
            Route::get('/{fuelCard}', [FuelCardPickupController::class, 'show'])->name('show');
            Route::get('/{fuelCard}/pdf', [FuelCardPickupController::class, 'downloadPdf'])->name('pdf');
            Route::delete('/{fuelCard}', [FuelCardPickupController::class, 'destroy'])->name('destroy');
        });

        // Notifications
        Route::get('/notifications', [App\Http\Controllers\VehicleManager\NotificationController::class, 'index'])->name('notifications.index');
        Route::get('/notifications/{id}/read', [App\Http\Controllers\VehicleManager\NotificationController::class, 'markAsRead'])->name('notifications.read');
        Route::get('/notifications/mark-all-read', [App\Http\Controllers\VehicleManager\NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');

        // Complaints (Full Management)
        Route::get('complaints/export/{type}', [App\Http\Controllers\VehicleManager\ComplaintController::class, 'exportList'])->name('complaints.export_list');
        Route::get('complaints', [App\Http\Controllers\VehicleManager\ComplaintController::class, 'index'])->name('complaints.index');
        Route::post('complaints', [App\Http\Controllers\VehicleManager\ComplaintController::class, 'store'])->name('complaints.store');
        Route::get('complaints/{id}', [App\Http\Controllers\VehicleManager\ComplaintController::class, 'show'])->name('complaints.show');
        Route::post('complaints/{id}/reply', [App\Http\Controllers\VehicleManager\ComplaintController::class, 'reply'])->name('complaints.reply');
        Route::get('complaints/{id}/status', [App\Http\Controllers\VehicleManager\ComplaintController::class, 'updateStatus'])->name('complaints.status');
        Route::get('complaints/{id}/export', [App\Http\Controllers\VehicleManager\ComplaintController::class, 'exportDetail'])->name('complaints.export_detail');
        Route::delete('complaints/{id}', [App\Http\Controllers\VehicleManager\ComplaintController::class, 'destroy'])->name('complaints.destroy');

        // Director Car Assignment
        Route::get('director', [DirectorCarAssignmentController::class, 'index'])->name('director.index');
        Route::post('director/{id}/assign', [DirectorCarAssignmentController::class, 'assign'])->name('director.assign');
        Route::post('director/{id}/release', [DirectorCarAssignmentController::class, 'release'])->name('director.release');
    });

    // FUEL ACTOR ROUTES
    Route::middleware(['auth:fuel_actor'])->prefix('fuel-actor')->name('fuel.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\FuelActor\FuelActorDashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', [\App\Http\Controllers\FuelActor\FuelActorDashboardController::class, 'profile'])->name('profile');
        Route::get('/assignments', [\App\Http\Controllers\FuelActor\FuelActorDashboardController::class, 'assignments'])->name('assignments');
        Route::get('/history', [\App\Http\Controllers\FuelActor\FuelActorDashboardController::class, 'history'])->name('history');
        Route::get('reports', [\App\Http\Controllers\FuelActor\ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/create', [\App\Http\Controllers\FuelActor\ReportController::class, 'create'])->name('reports.create');
        Route::post('reports/generate', [\App\Http\Controllers\FuelActor\ReportController::class, 'generate'])->name('reports.generate');
        Route::post('reports/store', [\App\Http\Controllers\FuelActor\ReportController::class, 'store'])->name('reports.store');
        Route::get('/reports/old', [\App\Http\Controllers\FuelActor\FuelActorDashboardController::class, 'reports'])->name('reports');
        Route::get('reports/{id}', [\App\Http\Controllers\FuelActor\ReportController::class, 'show'])->name('reports.show');
        Route::post('reports/{id}/submit', [\App\Http\Controllers\FuelActor\ReportController::class, 'submit'])->name('reports.submit');

        // Complaints
        Route::get('/complaints', [\App\Http\Controllers\FuelActor\ComplaintController::class, 'index'])->name('complaints');
        Route::get('/complaints/export/{type}', [\App\Http\Controllers\FuelActor\ComplaintController::class, 'exportList'])->name('complaints.export_list');
        Route::get('/complaints/{id}', [\App\Http\Controllers\FuelActor\ComplaintController::class, 'show'])->name('complaints.show');
        Route::get('/complaints/{id}/export', [\App\Http\Controllers\FuelActor\ComplaintController::class, 'exportDetail'])->name('complaints.export_detail');
        Route::post('/complaints', [\App\Http\Controllers\FuelActor\ComplaintController::class, 'store'])->name('complaints.store');
    });

    // EMPLOYEE ROUTES
    Route::middleware(['auth:employee'])->prefix('employee')->name('employee.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/requests', [Request::class, 'index'])->name('requests');
        Route::get('/requests/create', [Request::class, 'create'])->name('requests.create');
        Route::post('/requests', [Request::class, 'store'])->name('requests.store');
        Route::get('/requests/export/{type}', [Request::class, 'export'])->name('requests.export');
        Route::get('/requests/{id}/pdf', [Request::class, 'downloadPdf'])->name('requests.pdf');
        Route::get('/requests/{request}', [Request::class, 'show'])->name('requests.show');
        Route::get('/requests/{id}/edit', [Request::class, 'edit'])->name('requests.edit');
        Route::put('/requests/{id}', [Request::class, 'update'])->name('requests.update');
        Route::delete('/requests/{id}', [Request::class, 'destroy'])->name('requests.destroy');
        Route::get('/available-cars', [Request::class, 'availableCars'])->name('available_cars');
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::post('/profile/security', [ProfileController::class, 'updateSecurity'])->name('profile.security.update');
        Route::get('/get-employees-by-department', [Request::class, 'getEmployeesByDepartment'])->name('get_employees_by_department');
        Route::get('reports', [\App\Http\Controllers\Employee\ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/create', [\App\Http\Controllers\Employee\ReportController::class, 'create'])->name('reports.create');
        Route::post('reports/generate', [\App\Http\Controllers\Employee\ReportController::class, 'generate'])->name('reports.generate');
        Route::post('reports/store', [\App\Http\Controllers\Employee\ReportController::class, 'store'])->name('reports.store');
        Route::get('/reports/old', [Request::class, 'reports'])->name('reports');
        Route::get('reports/{id}', [\App\Http\Controllers\Employee\ReportController::class, 'show'])->name('reports.show');

        // Fuel Management (Fulfillment)
        Route::prefix('fuel')->name('fuel.')->group(function () {
            Route::get('/assignments', [EmployeeFuelRequestController::class, 'assignments'])->name('assignments');
            Route::post('/{id}/accept', [EmployeeFuelRequestController::class, 'accept'])->name('accept');
            Route::post('/{id}/complete', [EmployeeFuelRequestController::class, 'complete'])->name('complete');
        });

        // Complaints
        Route::get('/complaints', [App\Http\Controllers\Employee\ComplaintController::class, 'index'])->name('complaints.index');
        Route::get('/complaints/create', [App\Http\Controllers\Employee\ComplaintController::class, 'create'])->name('complaints.create');
        Route::post('/complaints', [App\Http\Controllers\Employee\ComplaintController::class, 'store'])->name('complaints.store');
        Route::get('/complaints/export/{type}', [App\Http\Controllers\Employee\ComplaintController::class, 'exportList'])->name('complaints.export_list');
        Route::get('/complaints/{id}', [App\Http\Controllers\Employee\ComplaintController::class, 'show'])->name('complaints.show');
        Route::get('/complaints/{id}/edit', [App\Http\Controllers\Employee\ComplaintController::class, 'edit'])->name('complaints.edit');
        Route::put('/complaints/{id}', [App\Http\Controllers\Employee\ComplaintController::class, 'update'])->name('complaints.update');
        Route::delete('/complaints/{id}', [App\Http\Controllers\Employee\ComplaintController::class, 'destroy'])->name('complaints.destroy');
        Route::get('/complaints/{id}/export', [App\Http\Controllers\Employee\ComplaintController::class, 'exportDetail'])->name('complaints.export_detail');
    });

    // ADMIN ROUTES (Company Context)
    Route::prefix('admin')->group(function () {
        Route::get('/home', [UserController::class, 'home'])->name('admin.home');
        Route::get('/about', [UserController::class, 'about'])->name('admin.about');
        Route::get('/contact', [UserController::class, 'contact'])->name('admin.contact');
        Route::get('/login', [AuthController::class, 'showLogin'])->name('admin.login');
        
        // Admin Dashboard
        Route::middleware(['auth:admin,super_admin'])->get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
        Route::middleware(['auth:admin,super_admin'])->post('/inactivity-response', [AdminDashboardController::class, 'respondInactivity'])->name('admin.inactivity.respond');

        // ADMIN MANAGEMENT ROUTES
        Route::middleware(['auth:admin,super_admin'])->name('admin.')->group(function () {
            
            // Director
            Route::post('director/check-uniqueness', [DirectorController::class, 'checkUniqueness'])->name('director.check-uniqueness');
            Route::post('director/{id}/assign-car', [DirectorController::class, 'assignCar'])->name('director.assignCar');
            Route::resource('director', DirectorController::class);
    
            // Department Head
            Route::resource('department_head', DepartmentHeadController::class);
    
            // Department
            Route::resource('department', DepartmentController::class);
    
            // Vehicle Manager Management
            Route::resource('vehicle_manager', VehicleManagerController::class);
    

    
            // Profile
            Route::get('/profile', [AdminProfileController::class, 'index'])->name('profile.index');
            Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
            Route::post('/profile/security', [AdminProfileController::class, 'updateSecurity'])->name('security.update');
    
            // Complaints
            Route::get('complaints', [AdminComplaintController::class, 'index'])->name('complaints.index');
            Route::get('complaints/{id}', [AdminComplaintController::class, 'show'])->name('complaints.show');
            Route::post('complaints/{id}/reply', [AdminComplaintController::class, 'reply'])->name('complaints.reply');
            Route::get('complaints/{id}/status', [AdminComplaintController::class, 'updateStatus'])->name('complaints.status');
            
            Route::get('complaints/{id}/export', [AdminComplaintController::class, 'export'])->name('complaints.export');
            Route::delete('complaints/{id}', [AdminComplaintController::class, 'destroy'])->name('complaints.destroy');
            
            // My Complaints (To Super Admin)
            Route::get('/my-complaints', [MyComplaintController::class, 'index'])->name('my_complaints.index');
            Route::post('/my-complaints', [MyComplaintController::class, 'store'])->name('my_complaints.store');
    
            // Notifications
            Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
            Route::get('/notifications/{id}/read', [AdminNotificationController::class, 'markAsRead'])->name('notifications.read');
            Route::get('/notifications/mark-all-read', [AdminNotificationController::class, 'markAllRead'])->name('notifications.markAllRead');
            
            // Website Management (Aliased from VehicleManager for Admin Context)
            Route::get('/settings', [SettingController::class, 'index'])->name('setting.index');
            Route::get('/settings/general', [SettingController::class, 'showGeneral'])->name('setting.general');
            Route::get('/settings/english', [SettingController::class, 'showEnglish'])->name('setting.english');
            Route::get('/settings/amharic', [SettingController::class, 'showAmharic'])->name('setting.amharic');
            Route::get('/settings/contact', [SettingController::class, 'showContact'])->name('setting.contact');
            Route::get('/settings/home', [SettingController::class, 'showHome'])->name('setting.home');
            
            Route::post('/settings/general/save', [SettingController::class, 'general'])->name('set.settings');
            Route::post('/settings/contact/save', [SettingController::class, 'contact'])->name('set.contactsettings');
            Route::post('/settings/en/save', [SettingController::class, 'setEn'])->name('seten.settings');
            Route::post('/settings/am/save', [SettingController::class, 'setAm'])->name('setam.settings');
            Route::post('/settings/or/save', [SettingController::class, 'setOr'])->name('setor.settings');
            Route::post('/settings/visibility/save', [SettingController::class, 'homesetting'])->name('visibility.settings');
            Route::post('/settings/head/save', [SettingController::class, 'setHeadMessage'])->name('setmessage.settings');
    
            // Reports (Shared with Vehicle Manager)
            Route::get('reports', [\App\Http\Controllers\VehicleManager\ReportController::class, 'index'])->name('reports.index');
            Route::get('reports/create', [\App\Http\Controllers\VehicleManager\ReportController::class, 'create'])->name('reports.create');
            Route::post('reports/generate', [\App\Http\Controllers\VehicleManager\ReportController::class, 'generate'])->name('reports.generate');
            Route::post('reports/store', [\App\Http\Controllers\VehicleManager\ReportController::class, 'store'])->name('reports.store');
            Route::get('reports/export', [\App\Http\Controllers\VehicleManager\ReportController::class, 'export'])->name('reports.export');
            Route::get('reports/{id}', [\App\Http\Controllers\VehicleManager\ReportController::class, 'show'])->name('reports.show');
            Route::post('reports/{id}/submit', [\App\Http\Controllers\VehicleManager\ReportController::class, 'submit'])->name('reports.submit');
            Route::get('reports/{id}/attachment/download', [\App\Http\Controllers\VehicleManager\ReportController::class, 'downloadAttachment'])->name('reports.download_attachment');

            // Verification (Ajax)
            Route::post('/verify-unique', [VerificationController::class, 'check'])->name('verify_unique');
    

    
            // Roles and Staff Management
            Route::middleware('permission:manage_roles,admin')->group(function () {
                Route::resource('roles', RoleController::class);
            });
            
            Route::middleware('permission:manage_staff,admin')->group(function () {
                Route::resource('staff', StaffController::class);
            });
        });
    });
});



// ========================================
// COMPANY PUBLIC ROUTES
// ========================================
Route::middleware(['company_context'])->group(function () {
    Route::get('/{company_name}/about', [UserController::class, 'about'])->name('company.about');
    Route::get('/{company_name}/contact', [UserController::class, 'contact'])->name('company.contact');
    Route::get('/{company_name}/login', [AuthController::class, 'showLogin'])->name('company.login');
    Route::post('/{company_name}/login', [AuthController::class, 'login'])->name('company.login.submit');
    Route::post('/{company_name}/logout', [AuthController::class, 'logout'])->name('company.logout');
});

// Catch-all Company Home Route
Route::get('/{company_name?}', [UserController::class, 'home'])->middleware(['company_context'])->name('company.home');


// ========================================
// FALLBACKS & HANDLERS
// ========================================


// Request form (Global Only)
Route::get('/admin/request', [\App\Http\Controllers\RequestController::class, 'create'])->name('request.form');
Route::post('/admin/request', [\App\Http\Controllers\RequestController::class, 'store'])->name('request.store');
Route::post('/admin/request/check-name', [\App\Http\Controllers\RequestController::class, 'checkCompanyName'])->name('request.check_name');
Route::post('/admin/request/check-email', [\App\Http\Controllers\RequestController::class, 'checkEmail'])->name('request.check_email');
Route::get('/request/doc/{filename}', [\App\Http\Controllers\RequestController::class, 'viewAuthDoc'])->name('request.view_doc');

// ========================================
// DEBUG ROUTES
// ========================================
// Debug Routes (Locked behind Super Admin session for security)
Route::middleware(['auth:super_admin'])->group(function () {
    Route::get('/debug-photo', function () {
        return \App\Models\DepartmentHead::all()->map(function($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'photo_path' => $user->profile_photo,
                'url' => $user->profile_photo ? asset('storage/' . $user->profile_photo) : null,
            ];
        });
    });

    Route::get('/debug-vm-auth', function () {
        $guard = 'vehicle_manager';
        $user = auth()->guard($guard)->user();
        
        echo "<h1>Debug Vehicle Manager Auth</h1>";
        
        if ($user) {
            echo "<p style='color:green'>User is logged in!</p>";
            echo "<ul>";
            echo "<li>ID: " . $user->id . "</li>";
            echo "<li>Name: " . $user->name . "</li>";
            echo "<li>Email: " . $user->email . "</li>";
            echo "<li>Guard: " . $guard . "</li>";
            echo "</ul>";
            
            echo "<h2>Assigned Roles</h2>";
            $roles = $user->getRoleNames(); // Returns a collection
            if ($roles->count() > 0) {
                echo "<ul>";
                foreach ($roles as $r) {
                    echo "<li>" . $r . "</li>";
                }
                echo "</ul>";
            } else {
                echo "<p style='color:red'>No roles assigned!</p>";
            }

            echo "<h2>Direct Permissions</h2>";
            $perms = $user->getAllPermissions();
            if ($perms->count() > 0) {
                echo "<ul>";
                foreach ($perms as $p) {
                    echo "<li>" . $p->name . " (Guard: " . $p->guard_name . ")</li>";
                }
                echo "</ul>";
            } else {
                echo "<p style='color:red'>No permissions found!</p>";
            }
            
        } else {
            echo "<p style='color:red'>User is NOT logged in via 'vehicle_manager' guard.</p>";
            echo "<p>Checking 'admin' guard...</p>";
            if (auth()->guard('admin')->check()) {
                echo "<p>User IS logged in as ADMIN.</p>";
            }
        }
        
        echo "<hr>";
        echo "<a href='/vehicle-manager/dashboard'>Back to Dashboard</a>";
    });
});




