<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\Auth\UserAuthController;
use App\Http\Controllers\Api\Auth\AdminAuthController;
use App\Http\Controllers\Api\episodes\CategoryController;
use App\Http\Controllers\Api\episodes\LikeController;
use App\Http\Controllers\Api\episodes\PresenterController;
use App\Http\Controllers\Api\episodes\ProgressController;
use App\Http\Controllers\Api\episodes\RatingController;
use App\Http\Controllers\Api\episodes\VideoController;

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
    // User Profile
    Route::get('/profile', [UserAuthController::class, 'profile']);
    Route::post('/logout', [UserAuthController::class, 'logout']);
    Route::delete('/delete-account', [UserAuthController::class, 'deleteAccount']);

    // Categories
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories-with-videos', [CategoryController::class, 'categoriesWithVideos']);
    Route::get('/categories/{id}', [CategoryController::class, 'show']);
    Route::get('/categories/{id}/videos', [CategoryController::class, 'videos']);

    // Videos
    Route::get('/videos', [VideoController::class, 'index']);
    Route::get('/videos/continue-watching', [VideoController::class, 'continueWatching']);
    Route::get('/videos/{id}', [VideoController::class, 'show']);

    // Progress
    Route::post('/videos/{id}/progress', [ProgressController::class, 'updateProgress']);
    Route::get('/videos/{id}/progress', [ProgressController::class, 'getProgress']);

    // Like
    Route::post('/videos/{id}/like', [LikeController::class, 'toggleLike']);

    // Rating
    Route::post('/videos/{id}/rate', [RatingController::class, 'rateVideo']);
    Route::get('/videos/{id}/rating', [RatingController::class, 'getUserRating']);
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

        // Categories CRUD
        Route::post('/categories', [CategoryController::class, 'store']);
        Route::post('/categories/{id}', [CategoryController::class, 'update']);
        Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);

        // Videos CRUD
        Route::post('/videos', [VideoController::class, 'store']);
        Route::post('/videos/{id}', [VideoController::class, 'update']);
        Route::delete('/videos/{id}', [VideoController::class, 'destroy']);

        // Presenters CRUD
        Route::get('/presenters', [PresenterController::class, 'index']);
        Route::post('/presenters', [PresenterController::class, 'store']);
        Route::get('/presenters/{id}', [PresenterController::class, 'show']);
        Route::post('/presenters/{id}', [PresenterController::class, 'update']);
        Route::delete('/presenters/{id}', [PresenterController::class, 'destroy']);
    });
});
