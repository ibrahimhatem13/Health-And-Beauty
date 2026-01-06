<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\Auth\UserAuthController;
use App\Http\Controllers\Api\Auth\AdminAuthController;
use App\Http\Controllers\Api\Auth\SocialAuthController;
use App\Http\Controllers\API\Auth\SocialController;
use App\Http\Controllers\Api\BeautyAndCareCategory\Admin\AdminBeautyProductController;
use App\Http\Controllers\Api\BeautyAndCareCategory\Admin\AdminBeautySubcategoryController;
use App\Http\Controllers\Api\BeautyAndCareCategory\Admin\AdminBrandController;
use App\Http\Controllers\Api\BeautyAndCareCategory\Admin\AdminReviewVideoController;
use App\Http\Controllers\Api\BeautyAndCareCategory\Admin\AdminBeautyBannerController;
use App\Http\Controllers\Api\BeautyAndCareCategory\User\BeautyBannerController;
use App\Http\Controllers\Api\BeautyAndCareCategory\User\BeautyBrandController;
use App\Http\Controllers\Api\BeautyAndCareCategory\User\BeautyController;
use App\Http\Controllers\Api\BeautyAndCareCategory\User\BeautyProductController;
use App\Http\Controllers\Api\BeautyAndCareCategory\User\BeautyRatingController;
use App\Http\Controllers\Api\BeautyAndCareCategory\User\ReviewVideoController;
use App\Http\Controllers\Api\Episodes\Admin\AdminCategoryController;
use App\Http\Controllers\Api\Episodes\Admin\AdminVideoController;
use App\Http\Controllers\Api\Episodes\Admin\PresenterController;
use App\Http\Controllers\Api\Episodes\User\CategoryController;
use App\Http\Controllers\Api\Episodes\User\LikeController;
use App\Http\Controllers\Api\Episodes\User\ProgressController;
use App\Http\Controllers\Api\Episodes\User\RatingController;
use App\Http\Controllers\Api\Episodes\User\VideoController;
use App\Http\Controllers\Api\GeneralHealthCategory\Admin\AdminAppointmentController;
use App\Http\Controllers\Api\GeneralHealthCategory\Admin\AdminDoctorController;
use App\Http\Controllers\Api\GeneralHealthCategory\Admin\AdminHospitalController;
use App\Http\Controllers\Api\GeneralHealthCategory\Admin\AdminPaymentController;
use App\Http\Controllers\Api\Home\Admin\AdminBannerController;
use App\Http\Controllers\Api\Home\Admin\AdminShortVideoController;
use App\Http\Controllers\Api\Home\Admin\AdminTipController;
use App\Http\Controllers\Api\Home\User\HomeController;
use App\Http\Controllers\Api\Home\User\CityController;
use App\Http\Controllers\Api\Home\User\BannerController;
use App\Http\Controllers\Api\Home\User\ShortVideoController;
use App\Http\Controllers\Api\Home\User\TipController;
use App\Http\Controllers\Api\GeneralHealthCategory\Admin\AdminSpecialtyController;
use App\Http\Controllers\Api\GeneralHealthCategory\Admin\AdminStatisticsController;
use App\Http\Controllers\Api\GeneralHealthCategory\User\DoctorController;
use App\Http\Controllers\Api\GeneralHealthCategory\User\AppointmentController;
use App\Http\Controllers\Api\GeneralHealthCategory\User\SpecialtyController;
use App\Http\Controllers\Api\GeneralHealthCategory\User\HospitalController;
use App\Http\Controllers\Api\GeneralHealthCategory\User\RatingHospitalAndDoctorController;
use App\Http\Controllers\Api\MockPaymentController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\PaymobController;

/*
|-----------------------------------
| User Authentication
|-----------------------------------
*/

Route::post('/register', [UserAuthController::class, 'register']);
// Route::post('/verify-email', [UserAuthController::class, 'verifyEmail']);
// Route::post('resend-otp', [UserAuthController::class, 'resendOtp']);
Route::post('/login', [UserAuthController::class, 'login']);
// Route::post('/auth/google', [SocialAuthController::class, 'googleLogin']);
// Route::post('/auth/apple', [SocialAuthController::class, 'appleLogin']);
// Route::post('/auth/google/verify', [SocialAuthController::class, 'verifyIdToken']);
// Route::get('/auth/google/redirect', [SocialAuthController::class, 'redirectToGoogle']);
// Route::get('/auth/google/callback', [SocialAuthController::class, 'handleGoogleCallback']);
Route::get('google/url', [SocialController::class, 'googleUrl']);
Route::get('google/callback', [SocialController::class, 'googleCallback']);
Route::post('google/login', [SocialController::class, 'googleLogin']);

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
    // Route::put('/profile', [UserAuthController::class, 'updateProfile']);
    Route::match(['put', 'post'], '/profile', [UserAuthController::class, 'updateProfile']);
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

    ////////////////////// General Health Category /////////////////////////////
    // Specialties
    Route::get('specialties', [SpecialtyController::class, 'index']);
    Route::get('specialties/{id}', [SpecialtyController::class, 'show']);
    // Hospitals
    Route::get('hospitals', [HospitalController::class, 'index']);
    Route::get('hospitals/type/hospitals', [HospitalController::class, 'hospitals']);
    Route::get('hospitals/type/clinics', [HospitalController::class, 'clinics']);
    Route::get('hospitals/{id}', [HospitalController::class, 'show']);
    Route::get('hospitals/{id}/favorite', [HospitalController::class, 'toggleFavorite']);
    Route::get('hospitals/{id}/ratings', [RatingHospitalAndDoctorController::class, 'hospitalRatings']);
    // Doctors
    Route::get('doctors', [DoctorController::class, 'index']);
    Route::get('doctors/{id}', [DoctorController::class, 'show']);
    Route::get('doctors/{id}/schedules', [DoctorController::class, 'schedules']);
    Route::get('doctors/{id}/ratings', [RatingHospitalAndDoctorController::class, 'doctorRatings']);
    // Cities
    Route::get('cities', [CityController::class, 'index']);
    // Appointments
    Route::prefix('appointments')->group(function () {
        Route::get('/', [AppointmentController::class, 'index']);
        Route::post('/', [AppointmentController::class, 'store']);
        Route::get('{id}', [AppointmentController::class, 'show']);
        Route::put('{id}', [AppointmentController::class, 'update']);
        Route::delete('{id}', [AppointmentController::class, 'destroy']);
        Route::post('{id}/cancel', [AppointmentController::class, 'cancel']);
    });
    // Ratings
    Route::post('ratings', [RatingHospitalAndDoctorController::class, 'store']);

    ////////////////////// Beaty And Care Category /////////////////////////////
    // Beauty & Care 
    Route::prefix('beauty')->group(function () {
        // Banners
        Route::get('/banners', [BeautyBannerController::class, 'index']);
        Route::get('/banners/{id}', [BeautyBannerController::class, 'show']);
        //  REVIEW VIDEOS
        Route::get('/review-videos', [ReviewVideoController::class, 'index']);
        Route::get('/review-videos/{id}', [ReviewVideoController::class, 'show']);
        Route::post('/review-videos/{id}/react', [ReviewVideoController::class, 'toggleReaction']);
        Route::post('/review-videos/{id}/comment', [ReviewVideoController::class, 'addComment']);
        Route::get('/review-videos/{id}/comments', [ReviewVideoController::class, 'getComments']);
        Route::delete('/review-videos/comment/{id}', [ReviewVideoController::class, 'deleteComment']);
        // Subcategories
        Route::get('subcategories', [BeautyController::class, 'subcategories']);
        Route::get('subcategories/{id}', [BeautyController::class, 'subcategoryDetails']);
        Route::get('subcategories/{id}/products', [BeautyController::class, 'subcategoryProducts']);
        // Brands
        Route::get('brands', [BeautyBrandController::class, 'index']);
        Route::get('brands/{id}', [BeautyBrandController::class, 'show']);
        Route::get('brands/{id}/products', [BeautyBrandController::class, 'products']);
        // Products
        Route::get('products', [BeautyProductController::class, 'index']);
        Route::get('products/new', [BeautyProductController::class, 'newProducts']);
        Route::get('products/{id}', [BeautyProductController::class, 'show']);
        // Ratings
        Route::post('ratings', [BeautyRatingController::class, 'store']);
        Route::put('ratings/{id}', [BeautyRatingController::class, 'update']);
        Route::get('ratings/product/{id}', [BeautyRatingController::class, 'productRatings']);
        Route::get('ratings/brand/{id}', [BeautyRatingController::class, 'brandRatings']);
        Route::delete('ratings/{id}', [BeautyRatingController::class, 'destroy']);
        Route::get('ratings/user-rating', [BeautyRatingController::class, 'getUserRating']);
    });

    // Payments
    Route::prefix('payments')->group(function () {
        // Mock Payment (بدون Paymob)
        Route::post('/mock', [MockPaymentController::class, 'mockPayment']);
        // // Paymob Callback 
        // Route::post('/callback', [PaymentController::class, 'callback']);
        // Route::post('/initiate', [PaymentController::class, 'initiate']);
        // Route::post('/', [PaymentController::class, 'process']);
        // Route::get('{id}/status', [PaymentController::class, 'checkStatus']);
        // Route::get('{id}', [PaymentController::class, 'show']);
        // Route::get('/', [PaymentController::class, 'index']);
    });

    //////////////////////Epoisdes///////////////////////////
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
        ////////////////////// Home ///////////////////////////
        // Categories CRUD
        Route::get('/categories', [AdminCategoryController::class, 'index']);
        Route::post('/categories', [AdminCategoryController::class, 'store']);
        Route::get('/categories/{id}', [AdminCategoryController::class, 'show']);
        Route::post('/categories/{id}', [AdminCategoryController::class, 'update']);
        Route::delete('/categories/{id}', [AdminCategoryController::class, 'destroy']);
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

        //////////////////////Epoisdes///////////////////////////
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

        //////////////////////General Health Category///////////////////////////
        // Statistics
        Route::get('/statistics', [AdminStatisticsController::class, 'index']);
        // Specialties Management
        Route::prefix('specialties')->group(function () {
            Route::get('/', [AdminSpecialtyController::class, 'index']);
            Route::post('/', [AdminSpecialtyController::class, 'store']);
            Route::get('{id}', [AdminSpecialtyController::class, 'show']);
            Route::match(['put', 'post'], '{id}', [AdminSpecialtyController::class, 'update']);
            Route::delete('{id}', [AdminSpecialtyController::class, 'destroy']);
        });
        // Hospitals Management
        Route::prefix('hospitals')->group(function () {
            Route::get('/', [AdminHospitalController::class, 'index']);
            Route::post('/', [AdminHospitalController::class, 'store']);
            Route::get('{id}', [AdminHospitalController::class, 'show']);
            Route::match(['put', 'post'], '{id}', [AdminHospitalController::class, 'update']);
            Route::delete('{id}', [AdminHospitalController::class, 'destroy']);
        });
        // Doctors Management
        Route::prefix('doctors')->group(function () {
            Route::get('/', [AdminDoctorController::class, 'index']);
            Route::post('/', [AdminDoctorController::class, 'store']);
            Route::get('{id}', [AdminDoctorController::class, 'show']);
            Route::match(['put', 'post'], '{id}', [AdminDoctorController::class, 'update']);
            Route::delete('{id}', [AdminDoctorController::class, 'destroy']);
            // Doctor Schedule
            // Route::post('{id}/schedule', [AdminDoctorController::class, 'storeSchedule']);
            Route::post('{id}/schedule', [AdminDoctorController::class, 'updateSchedule']);
            Route::get('{id}/schedule', [AdminDoctorController::class, 'getSchedule']);
            // Route::put('{id}/schedule/{scheduleId}', [AdminDoctorController::class, 'updateScheduleItem']);
            // Route::delete('{id}/schedule/{scheduleId}', [AdminDoctorController::class, 'destroySchedule']);
        });
        // Appointments Management
        Route::prefix('appointments')->group(function () {
            Route::get('/', [AdminAppointmentController::class, 'index']);
            Route::get('{id}', [AdminAppointmentController::class, 'show']);
            Route::put('{id}/status', [AdminAppointmentController::class, 'updateStatus']);
            Route::delete('{id}', [AdminAppointmentController::class, 'destroy']);
        });

        ////////////////////// Beaty And Care Category For admin /////////////////////////////
        // Beauty & Care
        Route::prefix('beauty')->group(function () {
            // Banners CRUD
            Route::get('/banners', [AdminBeautyBannerController::class, 'index']);
            Route::post('/banners', [AdminBeautyBannerController::class, 'store']);
            Route::get('/banners/{id}', [AdminBeautyBannerController::class, 'show']);
            Route::match(['put', 'post'], '/banners/{id}', [AdminBeautyBannerController::class, 'update']);
            Route::delete('/banners/{id}', [AdminBeautyBannerController::class, 'destroy']);
            // Short Videos CRUD 
            Route::get('/review-videos', [AdminReviewVideoController::class, 'index']);
            Route::post('/review-videos', [AdminReviewVideoController::class, 'store']);
            Route::get('/review-videos/{id}', [AdminReviewVideoController::class, 'show']);
            Route::match(['put', 'post'], '/review-videos/{id}', [AdminReviewVideoController::class, 'update']);
            Route::delete('/review-videos/{id}', [AdminReviewVideoController::class, 'destroy']);
            // Subcategories CRUD
            Route::get('/subcategories', [AdminBeautySubcategoryController::class, 'index']);
            Route::post('/subcategories', [AdminBeautySubcategoryController::class, 'store']);
            Route::get('/subcategories/{id}', [AdminBeautySubcategoryController::class, 'show']);
            Route::match(['put', 'post'], '/subcategories/{id}', [AdminBeautySubcategoryController::class, 'update']);
            Route::delete('/subcategories/{id}', [AdminBeautySubcategoryController::class, 'destroy']);
            // Brands CRUD
            Route::get('/brands', [AdminBrandController::class, 'index']);
            Route::post('/brands', [AdminBrandController::class, 'store']);
            Route::get('/brands/{id}', [AdminBrandController::class, 'show']);
            Route::match(['put', 'post'], '/brands/{id}', [AdminBrandController::class, 'update']);
            Route::delete('/brands/{id}', [AdminBrandController::class, 'destroy']);
            // Products CRUD
            Route::get('/products', [AdminBeautyProductController::class, 'index']);
            Route::post('/products', [AdminBeautyProductController::class, 'store']);
            Route::get('/products/{id}', [AdminBeautyProductController::class, 'show']);
            Route::match(['put', 'post'], '/products/{id}', [AdminBeautyProductController::class, 'update']);
            Route::delete('/products/{id}', [AdminBeautyProductController::class, 'destroy']);
        });

        // Payments Management
        Route::prefix('payments')->group(function () {
            Route::get('statistics', [AdminPaymentController::class, 'statistics']);
            Route::get('/', [AdminPaymentController::class, 'index']);
            Route::get('{id}', [AdminPaymentController::class, 'show']);
        });
    });
});
