<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\App;


use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AttendanceSettingController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\ScannerController;



Route::get('/login', [UserController::class, 'showLogin'])->name('show.login');
Route::post('/login', [UserController::class, 'login'])->name('login');

Route::middleware('auth')->group(function () {
    Route::get('users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('users', [UserController::class, 'store'])->name('users.store');
    Route::get('employees/search', [UserController::class, 'searchEmployees'])->name('employees.search');

    Route::get('profile/edit', [UserController::class, 'edit'])->name('profile.edit');
    Route::post('profile/update', [UserController::class, 'update'])->name('profile.update');
});


Route::get('/employees/search', [EmployeeController::class, 'search'])->name('employees.search');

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

// Departments Routes

Route::resource('departments', DepartmentController::class);

// Option 2: Individual routes
Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');
Route::get('/departments/create', [DepartmentController::class, 'create'])->name('departments.create');
Route::post('/departments', [DepartmentController::class, 'store'])->name('departments.store');
Route::get('/departments/{department}/edit', [DepartmentController::class, 'edit'])->name('departments.edit');
Route::put('/departments/{department}', [DepartmentController::class, 'update'])->name('departments.update');
Route::delete('/departments/{department}', [DepartmentController::class, 'destroy'])->name('departments.destroy');

Route::resource('notifications', NotificationController::class);

Route::post('notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])
    ->name('notifications.markAllAsRead');


// Language switcher route
Route::get('/lang/{locale}', [LanguageController::class, 'switch'])->name('language.switch');

// Fallback route for root
Route::get('/scanner', function () {
    return redirect()->route('scanner.index');
});



// Scanner routes
Route::get('/scanner', [ScannerController::class, 'index'])->name('scanner.index');
Route::post('/scanner/decode', [ScannerController::class, 'decode'])->name('scanner.decode');


// Feedback Report Routes FIRST
Route::get('/feedback/report', [FeedbackController::class, 'showReportForm'])
    ->name('feedback.reportform');
Route::post('/feedback/generate-report', [FeedbackController::class, 'generateReport'])
    ->name('feedback.generatereport');

// Other feedback routes
Route::get('/feedback/form/{encrypted_code}', [FeedbackController::class, 'index'])
    ->name('feedback.index');
Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
Route::get('/feedback/{id}', [FeedbackController::class, 'show'])->name('feedback.show');


Route::post('/feedback/generate-employee-report', [EmployeeController::class, 'generateReport'])->name('feedback.generateemployeereport');















use App\Http\Controllers\SurveyTemplateController;
use App\Http\Controllers\ResponseController;

use App\Http\Controllers\TeacherController;

// Public routes
Route::get('/', function () {
    return view('welcome');
});

// Survey Templates Management
Route::resource('survey-templates', SurveyTemplateController::class);
Route::post('survey-templates/{surveyTemplate}/assign-teachers', [SurveyTemplateController::class, 'assignTeachers'])
    ->name('survey-templates.assign-teachers');

// Sections AJAX routes
Route::post('survey-templates/{surveyTemplate}/sections', [SurveyTemplateController::class, 'storeSection'])
    ->name('sections.store');
Route::put('sections/{section}', [SurveyTemplateController::class, 'updateSection'])
    ->name('sections.update');
Route::delete('sections/{section}', [SurveyTemplateController::class, 'deleteSection'])
    ->name('sections.destroy');

// Questions AJAX routes
Route::post('sections/{section}/questions', [SurveyTemplateController::class, 'storeQuestion'])
    ->name('questions.store');
Route::put('questions/{question}', [SurveyTemplateController::class, 'updateQuestion'])
    ->name('questions.update');
Route::delete('questions/{question}', [SurveyTemplateController::class, 'deleteQuestion'])
    ->name('questions.destroy');

// Options AJAX routes
Route::post('questions/{question}/options', [SurveyTemplateController::class, 'storeOption'])
    ->name('options.store');
Route::put('options/{option}', [SurveyTemplateController::class, 'updateOption'])
    ->name('options.update');
Route::delete('options/{option}', [SurveyTemplateController::class, 'deleteOption'])
    ->name('options.destroy');

// Teachers Management
Route::resource('teachers', TeacherController::class);

// Survey Response Routes
Route::prefix('responses')->name('responses.')->group(function () {
    Route::get('/', [ResponseController::class, 'index'])->name('index');
    Route::get('/create/{teacher}/{template}', [ResponseController::class, 'create'])->name('create');
    Route::post('/store/{teacher}/{template}', [ResponseController::class, 'store'])->name('store');
    Route::get('/thankyou', function () {
        return view('responses.thankyou');
    })->name('thankyou');
    Route::get('/{response}', [ResponseController::class, 'show'])->name('show');
    
    Route::get('/teacher/{teacher}', [ResponseController::class, 'byTeacher'])->name('by-teacher');
    Route::get('/template/{surveyTemplate}', [ResponseController::class, 'byTemplate'])->name('by-template');
});

// Admin Analytics Routes
Route::get('/template/{surveyTemplate}/analytics', [DashboardController::class, 'templateAnalytics'])->name('template-analytics');
Route::get('/question/{question}/analytics', [DashboardController::class, 'questionAnalytics'])->name('question-analytics');
Route::get('/teacher/{teacher}/analytics', [DashboardController::class, 'teacherAnalytics'])->name('teacher-analytics');


// Teacher Survey Links (Public)
Route::get('/survey/{teacher}/{template}', function ($teacherId, $templateId) {
    return redirect()->route('responses.create', ['teacher' => $teacherId, 'template' => $templateId]);
})->name('survey.link');