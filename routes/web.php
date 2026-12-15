<?php

use App\Http\Controllers\Admin\CampusMapController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Admin\RecurringIssueController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AccountStatusController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\StaffApprovalController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\StaffRegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Reporter\ReportController;
use App\Http\Controllers\Reporter\ReportInteractionController;
use App\Http\Controllers\Staff\TaskController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;



// Guests land on the login page; logged-in users land on their own dashboard.
Route::redirect('/', '/home');

// Login, reporter registration, password reset and email verification (laravel/ui).
Auth::routes(['verify' => true]);

// Staff self-registration (guests only). Staff stay "pending" until an admin approves.
Route::middleware('guest')->group(function () {
    Route::get('/register/staff', [StaffRegisterController::class, 'showRegistrationForm'])->name('staff.register.form');
    Route::post('/register/staff', [StaffRegisterController::class, 'register'])->name('staff.register');
});

// "Waiting for approval" / "Rejected" page. Only "auth": the account middleware sends people here.
Route::get('/account/status', [AccountStatusController::class, 'show'])
    ->middleware('auth')
    ->name('account.status');

// Sends each role to its own dashboard.
Route::get('/home', [HomeController::class, 'index'])
    ->middleware(['auth', 'account.usable'])
    ->name('home');

// ---- Role areas ----------------------------------------------------------
// Order matters: logged in -> account usable -> right role -> (reporters only) email verified.

Route::middleware(['auth', 'account.usable', 'role:reporter', 'verified'])
    ->prefix('reporter')->name('reporter.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'reporter'])->name('dashboard');

        // Duplicate check used by the form (limited so it cannot be hammered)
        Route::get('reports/similar', [ReportController::class, 'similar'])
            ->middleware('throttle:30,1')->name('reports.similar');

        // Reports: no edit or delete. A submitted report is a record.
        Route::resource('reports', ReportController::class)->only(['index', 'create', 'store', 'show']);

        Route::post('reports/{report}/comments', [ReportInteractionController::class, 'comment'])->name('reports.comments');
        Route::post('reports/{report}/feedback', [ReportInteractionController::class, 'feedback'])->name('reports.feedback');
    });

// Staff are approved by an administrator, so no email verification here.
Route::middleware(['auth', 'account.usable', 'role:staff'])
    ->prefix('staff')->name('staff.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'staff'])->name('dashboard');

        Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
        Route::get('/tasks/{report}', [TaskController::class, 'show'])->name('tasks.show');
        Route::post('/tasks/{report}/acknowledge', [TaskController::class, 'acknowledge'])->name('tasks.acknowledge');
        Route::post('/tasks/{report}/status', [TaskController::class, 'updateStatus'])->name('tasks.status');
        Route::post('/tasks/{report}/comments', [TaskController::class, 'comment'])->name('tasks.comments');
    });

Route::middleware(['auth', 'account.usable', 'role:admin'])
    ->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        Route::get('/map', [CampusMapController::class, 'index'])->name('map.index');
        Route::post('/map/place', [CampusMapController::class, 'place'])->name('map.place');
        Route::post('/map/upload', [CampusMapController::class, 'upload'])->name('map.upload');
        Route::post('/map/reset', [CampusMapController::class, 'reset'])->name('map.reset');

        Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('logs.index');
        Route::get('/recurring-issues', [RecurringIssueController::class, 'index'])->name('recurring.index');
        Route::get('/exports', [ExportController::class, 'index'])->name('exports.index');
        Route::get('/exports/csv', [ExportController::class, 'csv'])->name('exports.csv');
        Route::get('/exports/print', [ExportController::class, 'printable'])->name('exports.print');

        // Staff registrations: list, approve, reject
        Route::get('/staff-approvals', [StaffApprovalController::class, 'index'])->name('staff-approvals.index');
        Route::post('/staff-approvals/{user}/approve', [StaffApprovalController::class, 'approve'])->name('staff-approvals.approve');
        Route::post('/staff-approvals/{user}/reject', [StaffApprovalController::class, 'reject'])->name('staff-approvals.reject');

        // Users: list, deactivate / reactivate
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');

        // Categories and locations: no delete (deactivate instead, so old reports keep them)
        Route::resource('categories', CategoryController::class)->except(['show', 'destroy']);
        Route::resource('locations', LocationController::class)->except(['show', 'destroy']);

        // Reports: review, priority, status, assignment, comments (no delete, a report is a record)
        Route::resource('reports', AdminReportController::class)->only(['index', 'show']);
        Route::post('/reports/{report}/priority', [AdminReportController::class, 'updatePriority'])->name('reports.priority');
        Route::post('/reports/{report}/status', [AdminReportController::class, 'updateStatus'])->name('reports.status');
        Route::post('/reports/{report}/assign', [AdminReportController::class, 'assign'])->name('reports.assign');
        Route::post('/reports/{report}/comments', [AdminReportController::class, 'comment'])->name('reports.comments');
    });


// Notifications: every signed-in, usable account
Route::middleware(['auth', 'account.usable'])->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{id}/open', [NotificationController::class, 'open'])->name('notifications.open');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'password'])->name('profile.password');
});
