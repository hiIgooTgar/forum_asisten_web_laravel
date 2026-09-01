<?php

use App\Http\Controllers\Admin\AdministratorController;
use App\Http\Controllers\Admin\ClassGroupController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FacultyController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

Route::middleware('guest')->prefix('auth')->group(function () {
    Route::get('/login', [AuthenticationController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthenticationController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthenticationController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthenticationController::class, 'register'])->name('register.post');

    Route::get('/forget-password', [AuthenticationController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forget-password', [AuthenticationController::class, 'sendResetLinkEmail'])->name('password.email');

    Route::get('/reset-password/{token}', [AuthenticationController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [AuthenticationController::class, 'resetPassword'])->name('password.update');

    Route::get('/verify-email', [AuthenticationController::class, 'showVerifyNotice'])->name('verification.notice');
    Route::post('/verify-email/resend', [AuthenticationController::class, 'resendVerificationEmail'])->name('verification.resend');
});

Route::get('/email/verify/{id}/{hash}', [AuthenticationController::class, 'verifyEmail'])
    ->middleware(['signed'])
    ->name('verification.verify');

Route::post('/logout', [AuthenticationController::class, 'logout'])->name('logout');

Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/data-administrators', [AdministratorController::class, 'index'])->name('data-administrators.index');
    Route::get('/data-administrators/create', [AdministratorController::class, 'create'])->name('data-administrators.create');
    Route::post('/data-administrators', [AdministratorController::class, 'store'])->name('data-administrators.store');
    Route::get('/data-administrators/export/pdf', [AdministratorController::class, 'exportPdf'])->name('data-administrators.export.pdf');
    Route::get('/data-administrators/export/excel', [AdministratorController::class, 'exportExcel'])->name('data-administrators.export.excel');
    Route::get('/data-administrators/{id}/edit', [AdministratorController::class, 'edit'])->name('data-administrators.edit');
    Route::put('/data-administrators/{id}', [AdministratorController::class, 'update'])->name('data-administrators.update');
    Route::delete('/data-administrators/{id}', [AdministratorController::class, 'destroy'])->name('data-administrators.destroy');

    Route::get('/faculties', [FacultyController::class, 'index'])->name('faculties.index');
    Route::get('/faculties/create', [FacultyController::class, 'create'])->name('faculties.create');
    Route::post('/faculties', [FacultyController::class, 'store'])->name('faculties.store');
    Route::get('/faculties/export/pdf', [FacultyController::class, 'exportPdf'])->name('faculties.export.pdf');
    Route::get('/faculties/export/excel', [FacultyController::class, 'exportExcel'])->name('faculties.export.excel');
    Route::get('/faculties/{id}/edit', [FacultyController::class, 'edit'])->name('faculties.edit');
    Route::put('/faculties/{id}', [FacultyController::class, 'update'])->name('faculties.update');
    Route::delete('/faculties/{id}', [FacultyController::class, 'destroy'])->name('faculties.destroy');

    Route::get('/study-programs', [StudyProgramController::class, 'index'])->name('study-programs.index');
    Route::get('/study-programs/create', [StudyProgramController::class, 'create'])->name('study-programs.create');
    Route::post('/study-programs', [StudyProgramController::class, 'store'])->name('study-programs.store');
    Route::get('/study-programs/export/pdf', [StudyProgramController::class, 'exportPdf'])->name('study-programs.export.pdf');
    Route::get('/study-programs/export/excel', [StudyProgramController::class, 'exportExcel'])->name('study-programs.export.excel');
    Route::get('/study-programs/{id}/edit', [StudyProgramController::class, 'edit'])->name('study-programs.edit');
    Route::put('/study-programs/{id}', [StudyProgramController::class, 'update'])->name('study-programs.update');
    Route::delete('/study-programs/{id}', [StudyProgramController::class, 'destroy'])->name('study-programs.destroy');

    Route::get('/class-groups', [ClassGroupController::class, 'index'])->name('class-groups.index');
    Route::get('/class-groups/create', [ClassGroupController::class, 'create'])->name('class-groups.create');
    Route::post('/class-groups', [ClassGroupController::class, 'store'])->name('class-groups.store');
    Route::get('/class-groups/export/pdf', [ClassGroupController::class, 'exportPdf'])->name('class-groups.export.pdf');
    Route::get('/class-groups/export/excel', [ClassGroupController::class, 'exportExcel'])->name('class-groups.export.excel');
    Route::get('/class-groups/{id}/edit', [ClassGroupController::class, 'edit'])->name('class-groups.edit');
    Route::put('/class-groups/{id}', [ClassGroupController::class, 'update'])->name('class-groups.update');
    Route::delete('/class-groups/{id}', [ClassGroupController::class, 'destroy'])->name('class-groups.destroy');

    Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create');
    Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
    Route::get('/courses/export/pdf', [CourseController::class, 'exportPdf'])->name('courses.export.pdf');
    Route::get('/courses/export/excel', [CourseController::class, 'exportExcel'])->name('courses.export.excel');
    Route::get('/courses/{id}/edit', [CourseController::class, 'edit'])->name('courses.edit');
    Route::put('/courses/{id}', [CourseController::class, 'update'])->name('courses.update');
    Route::delete('/courses/{id}', [CourseController::class, 'destroy'])->name('courses.destroy');
});

Route::middleware(['user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/course-recommendations', [UserDashboardController::class, 'getCourseRecommendations'])->name('dashboard.course-recommendations');
    Route::get('/profile/edit', function () {
        return view('user.profile.edit');
    })->name('profile.edit');

    Route::get('/documents', function () {
        return view('user.documents.index');
    })->name('documents.index');

    Route::post('/verification/request', function () {
        return redirect()->back()->with('success', 'Permohonan verifikasi telah dikirim');
    })->name('verification.request');
});

Route::middleware(['auth'])->get('/dashboard', function () {
    if (auth()->guard('administrator')->check()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('user.dashboard');
})->name('dashboard');
