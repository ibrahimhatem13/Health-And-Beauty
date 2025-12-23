<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\Auth\UserAuthController;
use App\Http\Controllers\Api\Auth\AdminAuthController;

/*
|-----------------------------------
| User Authentication
|-----------------------------------
*/
Route::post('/register', [UserAuthController::class, 'register']);
// Route::post('/verify-email', [UserAuthController::class, 'verifyEmail']);
// Route::post('resend-otp', [UserAuthController::class, 'resendOtp']);
Route::post('/login', [UserAuthController::class, 'login']);

/*
|-----------------------------------
| Password Reset (OTP)
|-----------------------------------
*/
Route::prefix('auth')->group(function () {
    Route::post('/forgot-password', [UserAuthController::class, 'forgotPassword']);
    Route::post('/verify-code', [UserAuthController::class, 'verifyCode']);
    Route::post('/reset-password', [UserAuthController::class, 'resetPassword']);
});

/*
|-----------------------------------
| Authenticated User Routes
|-----------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [UserAuthController::class, 'profile']);
    Route::post('/logout', [UserAuthController::class, 'logout']);
    Route::delete('/delete-account', [UserAuthController::class, 'deleteAccount']);
});

/*
|-----------------------------------
| Admin Authentication
|-----------------------------------
*/
Route::prefix('admin')->group(function () {
    // Admin Login
    Route::post('/login', [AdminAuthController::class, 'login']);

    // Admin Protected Routes
    Route::middleware(['auth:sanctum', 'admin'])->group(function () {
        Route::get('/dashboard', [AdminAuthController::class, 'dashboard']);
    });
});