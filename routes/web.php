<?php

use App\Http\Controllers\AuthenticationController;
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

Route::middleware(['admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard-main', fn() => view('admin.dashboard'))->name('admin.dashboard');
});

Route::middleware(['user'])->group(function () {
    Route::get('/main', fn() => view('user.dashboard'))->name('user.dashboard');
});
