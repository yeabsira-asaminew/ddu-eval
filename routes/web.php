<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AttendanceSettingController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [UserController::class, 'showLogin'])->name('show.login');
Route::post('/', [UserController::class, 'login'])->name('login');

Route::middleware('auth')->group(function(){
    Route::get('users/create',[UserController::class,'create'])->name('users.create');
    Route::post('users',[UserController::class,'store'])->name('users.store');
    Route::get('employees/search',[UserController::class,'searchEmployees'])->name('employees.search');

    Route::get('profile/edit',[UserController::class,'edit'])->name('profile.edit');
    Route::post('profile/update',[UserController::class,'update'])->name('profile.update');
});

Route::get('/forgot-password', [UserController::class, 'showForgotForm'])->name('password.request');
Route::post('/forgot-password', [UserController::class, 'sendResetLink'])->name('password.email');

Route::post('/logout', [UserController::class, 'logout'])->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::resource('employees', EmployeeController::class);

Route::get('employees/restore/{id}', [EmployeeController::class, 'restore'])->name('employees.restore');
Route::delete('employees/force-delete/{id}', [EmployeeController::class, 'forceDelete'])->name('employees.force-delete');

Route::match(['get', 'post'], '/employees/{id}/generate-qr', [EmployeeController::class, 'generateQrCode'])->name('employees.generateQr');


Route::get('/attendance/scan', [AttendanceController::class, 'scan'])->name('attendance.scan');
Route::post('/attendance/process-scan', [AttendanceController::class, 'processScan'])->name('attendance.process-scan');
Route::get('/attendance/report', [AttendanceController::class, 'report'])->name('attendance.report');

Route::get('/employees/{id}', [EmployeeController::class, 'show'])->name('employees.show');
Route::post('/employees/{id}/attendance-summary', [EmployeeController::class, 'fetchAttendanceSummary'])->name('employees.attendance.summary');

Route::get('/attendance/scan', [AttendanceController::class, 'scan'])->name('attendance.scan');
Route::post('/attendance/store', [AttendanceController::class, 'store'])->name('attendance.store');

Route::get('/attendance/settings', [AttendanceSettingController::class, 'index'])->name('attendance.settings');
Route::post('/attendance/settings', [AttendanceSettingController::class, 'update'])->name('attendance.settings.update');

Route::resource('departments', DepartmentController::class);


Route::resource('notifications', NotificationController::class);

Route::post('notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])
     ->name('notifications.markAllAsRead');



Route::prefix('leave')->group(function () {
    Route::get('/create', [LeaveController::class, 'create'])->name('leave.create');
    Route::post('/store', [LeaveController::class, 'store'])->name('leave.store');
    Route::get('/{id}', [LeaveController::class, 'show'])->name('leave.show');
    Route::post('/{id}/approve', [LeaveController::class, 'approve'])->name('leave.approve');
    Route::post('/{id}/reject', [LeaveController::class, 'reject'])->name('leave.reject');
});