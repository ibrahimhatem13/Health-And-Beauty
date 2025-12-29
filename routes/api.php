<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\UserAuthController;
use App\Http\Controllers\Api\Auth\AdminAuthController;
use App\Http\Controllers\Api\Episodes\Admin\AdminCategoryController;
use App\Http\Controllers\Api\Episodes\Admin\AdminVideoController;
use App\Http\Controllers\Api\Episodes\Admin\PresenterController;
use App\Http\Controllers\Api\Episodes\User\CategoryController;
use App\Http\Controllers\Api\Episodes\User\LikeController;
use App\Http\Controllers\Api\Episodes\User\ProgressController;
use App\Http\Controllers\Api\Episodes\User\RatingController;
use App\Http\Controllers\Api\Episodes\User\VideoController;
use App\Http\Controllers\Api\Home\Admin\AdminBannerController;
use App\Http\Controllers\Api\Home\Admin\AdminShortVideoController;
use App\Http\Controllers\Api\Home\Admin\AdminTipController;
use App\Http\Controllers\Api\Home\User\HomeController;
use App\Http\Controllers\Api\Home\User\BannerController;
use App\Http\Controllers\Api\Home\User\ShortVideoController;
use App\Http\Controllers\Api\Home\User\TipController;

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

    // Home
    Route::get('/home', [HomeController::class, 'index']);
    Route::get('/home/search', [HomeController::class, 'search']);

    // Banners
    Route::get('/banners', [BannerController::class, 'index']);
    Route::get('/banners/{id}', [BannerController::class, 'show']);

    //  SHORT VIDEOS
    Route::get('/short-videos', [ShortVideoController::class, 'index']);
    Route::get('/short-videos/{id}', [ShortVideoController::class, 'show']);
    Route::post('/short-videos/{id}/react', [ShortVideoController::class, 'toggleReaction']);
    Route::post('/short-videos/{id}/comment', [ShortVideoController::class, 'addComment']);
    Route::get('/short-videos/{id}/comments', [ShortVideoController::class, 'getComments']);
    Route::delete('/short-videos/comments/{id}', [ShortVideoController::class, 'deleteComment']);

    // TIPS
    Route::get('/tips', [TipController::class, 'index']);
    Route::get('/tips/{id}', [TipController::class, 'show']);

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
        Route::get('/categories', [AdminCategoryController::class, 'index']);
        Route::post('/categories', [AdminCategoryController::class, 'store']);
        Route::get('/categories/{id}', [AdminCategoryController::class, 'show']);
        Route::post('/categories/{id}', [AdminCategoryController::class, 'update']);
        Route::delete('/categories/{id}', [AdminCategoryController::class, 'destroy']);

        // Videos CRUD
        Route::get('/videos', [AdminVideoController::class, 'index']);
        Route::post('/videos', [AdminVideoController::class, 'store']);
        Route::get('/videos/{id}', [AdminVideoController::class, 'show']);
        Route::match(['put', 'post'], '/videos/{id}', [AdminVideoController::class, 'update']);
        Route::delete('/videos/{id}', [AdminVideoController::class, 'destroy']);

        // Presenters CRUD
        Route::get('/presenters', [PresenterController::class, 'index']);
        Route::post('/presenters', [PresenterController::class, 'store']);
        Route::get('/presenters/{id}', [PresenterController::class, 'show']);
        Route::match(['put', 'post'], '/presenters/{id}', [PresenterController::class, 'update']);
        Route::delete('/presenters/{id}', [PresenterController::class, 'destroy']);

        // Banners CRUD 
        Route::get('/banners', [AdminBannerController::class, 'index']);
        Route::post('/banners', [AdminBannerController::class, 'store']);
        Route::get('/banners/{id}', [AdminBannerController::class, 'show']);
        Route::match(['put', 'post'], '/banners/{id}', [AdminBannerController::class, 'update']);
        Route::delete('/banners/{id}', [AdminBannerController::class, 'destroy']);

        // Tips CRUD 
        Route::get('/tips', [AdminTipController::class, 'index']);
        Route::post('/tips', [AdminTipController::class, 'store']);
        Route::get('/tips/{id}', [AdminTipController::class, 'show']);
        Route::match(['put', 'post'], '/tips/{id}', [AdminTipController::class, 'update']);
        Route::delete('/tips/{id}', [AdminTipController::class, 'destroy']);

        // Short Videos CRUD 
        Route::get('/short-videos', [AdminShortVideoController::class, 'index']);
        Route::post('/short-videos', [AdminShortVideoController::class, 'store']);
        Route::get('/short-videos/{id}', [AdminShortVideoController::class, 'show']);
        Route::match(['put', 'post'], '/short-videos/{id}', [AdminShortVideoController::class, 'update']);
        Route::delete('/short-videos/{id}', [AdminShortVideoController::class, 'destroy']);
    });
});
