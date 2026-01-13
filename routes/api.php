<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\Auth\UserAuthController;
use App\Http\Controllers\Api\Auth\AdminAuthController;
use App\Http\Controllers\API\Auth\SocialController;
use App\Http\Controllers\Api\BeautyAndCareCategory\Admin\AdminBeautyProductController;
use App\Http\Controllers\Api\BeautyAndCareCategory\Admin\AdminBeautySubcategoryController;
use App\Http\Controllers\Api\BeautyAndCareCategory\Admin\AdminBeautyBrandController;
use App\Http\Controllers\Api\BeautyAndCareCategory\Admin\AdminBeautyReviewVideoController;
use App\Http\Controllers\Api\BeautyAndCareCategory\Admin\AdminBeautyBannerController;
use App\Http\Controllers\Api\BeautyAndCareCategory\User\BeautyBannerController;
use App\Http\Controllers\Api\BeautyAndCareCategory\User\BeautyBrandController;
use App\Http\Controllers\Api\BeautyAndCareCategory\User\BeautyProductController;
use App\Http\Controllers\Api\BeautyAndCareCategory\User\BeautyRatingController;
use App\Http\Controllers\Api\BeautyAndCareCategory\User\BeautySubcategoryController;
use App\Http\Controllers\Api\BeautyAndCareCategory\User\BeautyReviewVideoController;
use App\Http\Controllers\Api\Episodes\Admin\AdminVideoController;
use App\Http\Controllers\Api\Episodes\Admin\AdminPresenterController;
use App\Http\Controllers\Api\Episodes\User\CategoryController;
use App\Http\Controllers\Api\Episodes\User\LikeController;
use App\Http\Controllers\Api\Episodes\User\ProgressController;
use App\Http\Controllers\Api\Episodes\User\RatingController;
use App\Http\Controllers\Api\Episodes\User\VideoController;
use App\Http\Controllers\Api\FashionAndEleganceCategory\User\FashionProductController;
use App\Http\Controllers\Api\FashionAndEleganceCategory\User\FashionRatingController;
use App\Http\Controllers\Api\FashionAndEleganceCategory\Admin\AdminFashionBannerController;
use App\Http\Controllers\Api\FashionAndEleganceCategory\Admin\AdminFashionBrandController;
use App\Http\Controllers\Api\FashionAndEleganceCategory\Admin\AdminFashionProductController;
use App\Http\Controllers\Api\FashionAndEleganceCategory\Admin\AdminFashionShortVideoController;
use App\Http\Controllers\Api\FashionAndEleganceCategory\Admin\AdminFashionSubcategoryController;
use App\Http\Controllers\Api\FashionAndEleganceCategory\User\FashionBannerController;
use App\Http\Controllers\Api\FashionAndEleganceCategory\User\FashionBrandController;
use App\Http\Controllers\Api\FashionAndEleganceCategory\User\FashionShortVideoController;
use App\Http\Controllers\Api\FashionAndEleganceCategory\User\FashionSubcategoryController;
use App\Http\Controllers\Api\FitnessCategory\Admin\AdminFitnessClubController;
use App\Http\Controllers\Api\FitnessCategory\Admin\AdminFitnessExerciseCategoryController;
use App\Http\Controllers\Api\FitnessCategory\Admin\AdminFitnessExerciseController;
use App\Http\Controllers\Api\FitnessCategory\Admin\AdminFitnessMealCategoryController;
use App\Http\Controllers\Api\FitnessCategory\Admin\AdminFitnessMealController;
use App\Http\Controllers\Api\FitnessCategory\Admin\AdminFitnessPlanController;
use App\Http\Controllers\Api\FitnessCategory\Admin\AdminFitnessPlanWeekController;
use App\Http\Controllers\Api\FitnessCategory\Admin\AdminFitnessPlanWeekExerciseController;
use App\Http\Controllers\Api\FitnessCategory\User\FitnessClubController;
use App\Http\Controllers\Api\FitnessCategory\User\FitnessExerciseController;
use App\Http\Controllers\Api\FitnessCategory\User\FitnessMealController;
use App\Http\Controllers\Api\FitnessCategory\User\FitnessPlanController;
use App\Http\Controllers\Api\FitnessCategory\User\FitnessUserExerciseLogController;
use App\Http\Controllers\Api\GeneralHealthCategory\Admin\AdminAppointmentController;
use App\Http\Controllers\Api\GeneralHealthCategory\Admin\AdminDoctorController;
use App\Http\Controllers\Api\GeneralHealthCategory\Admin\AdminHospitalController;
use App\Http\Controllers\Api\GeneralHealthCategory\Admin\AdminPaymentController;
use App\Http\Controllers\Api\Home\Admin\AdminCategoryController;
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


/*
|-----------------------------------
| User Authentication
|-----------------------------------
*/

Route::post('/register', [UserAuthController::class, 'register']);
// Route::post('/verify-email', [UserAuthController::class, 'verifyEmail']);
// Route::post('resend-otp', [UserAuthController::class, 'resendOtp']);
Route::post('/login', [UserAuthController::class, 'login']);
// Google login
Route::prefix('google')->group(function () {
    Route::get('/url', [SocialController::class, 'googleUrl']);
    Route::get('/callback', [SocialController::class, 'googleCallback']);
    Route::post('/login', [SocialController::class, 'googleLogin']);
});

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

// Route::match(['GET', 'POST'], 'payment/callback', [PaymentController::class, 'callBack']);
Route::post('payment/callback', [PaymentController::class, 'callBack']);

Route::get('payment/payment-success', [PaymentController::class, 'success'])->name('payment.success');
Route::get('payment/payment-failed', [PaymentController::class, 'failed'])->name('payment.failed');

Route::middleware('auth:sanctum')->group(function () {
    // User Profile
    Route::prefix('profile')->group(function () {
        Route::get('/', [UserAuthController::class, 'profile']);
        Route::match(['put', 'post'], '/', [UserAuthController::class, 'updateProfile']);
    });
    Route::post('/logout', [UserAuthController::class, 'logout']);
    Route::delete('/delete-account', [UserAuthController::class, 'deleteAccount']);

    ////////////////////// Home ///////////////////////////
    // Home
    Route::prefix('home')->group(function () {
        Route::get('/', [HomeController::class, 'index']);
        Route::get('/search', [HomeController::class, 'search']);
    });
    // Banners
    Route::prefix('banners')->group(function () {
        Route::get('/', [BannerController::class, 'index']);
        Route::get('/{id}', [BannerController::class, 'show']);
    });
    //  SHORT VIDEOS
    Route::prefix('short-videos')->group(function () {
        Route::get('', [ShortVideoController::class, 'index']);
        Route::get('/{id}', [ShortVideoController::class, 'show']);
        Route::post('/{id}/react', [ShortVideoController::class, 'toggleReaction']);
        Route::post('/{id}/comment', [ShortVideoController::class, 'addComment']);
        Route::get('/{id}/comments', [ShortVideoController::class, 'getComments']);
        Route::delete('/comments/{id}', [ShortVideoController::class, 'deleteComment']);
    });
    // TIPS
    Route::prefix('tips')->group(function () {
        Route::get('/', [TipController::class, 'index']);
        Route::get('/{id}', [TipController::class, 'show']);
    });

    ////////////////////// General Health Category /////////////////////////////
    // Specialties
    Route::prefix('specialties')->group(function () {
        Route::get('/', [SpecialtyController::class, 'index']);
        Route::get('/{id}', [SpecialtyController::class, 'show']);
    });
    // Hospitals
    Route::prefix('hospitals')->group(function () {
        Route::get('/', [HospitalController::class, 'index']);
        Route::get('/type/hospitals', [HospitalController::class, 'hospitals']);
        Route::get('/type/clinics', [HospitalController::class, 'clinics']);
        Route::get('/{id}', [HospitalController::class, 'show']);
        Route::get('/{id}/favorite', [HospitalController::class, 'toggleFavorite']);
        Route::get('/{id}/ratings', [RatingHospitalAndDoctorController::class, 'hospitalRatings']);
    });
    // Doctors
    Route::prefix('doctors')->group(function () {
        Route::get('/', [DoctorController::class, 'index']);
        Route::get('/{id}', [DoctorController::class, 'show']);
        Route::get('/{id}/schedules', [DoctorController::class, 'schedules']);
        Route::get('/{id}/ratings', [RatingHospitalAndDoctorController::class, 'doctorRatings']);
    });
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
    // Payments
    Route::prefix('payment')->group(function () {
        // Mock Payment (بدون Paymob)
        Route::post('/mock', [MockPaymentController::class, 'mockPayment']);
        // // Paymob 
        Route::post('/process', [PaymentController::class, 'paymentProcess']);
        Route::get('/', [PaymentController::class, 'index']);
        Route::get('{id}', [PaymentController::class, 'show']);
        Route::get('{id}/status', [PaymentController::class, 'checkStatus']);
    });
    // Route::prefix('payments')->group(function () {
    //     // // Paymob 
    //     Route::post('/process', [PaymentController2::class, 'paymentProcess']);
    //     Route::get('/', [PaymentController2::class, 'index']);
    //     Route::get('{id}', [PaymentController2::class, 'show']);
    //     Route::get('{id}/status', [PaymentController2::class, 'checkStatus']);
    //     Route::match(['GET', 'POST'], '/callback', [PaymentController2::class, 'callBack']);
    //     Route::get('payment-success', [PaymentController2::class, 'success'])->name('payment.success');
    //     Route::get('payment-failed', [PaymentController2::class, 'failed'])->name('payment.failed');
    // });

    ////////////////////// Beaty And Care Category /////////////////////////////
    // Beauty & Care 
    Route::prefix('beauty')->group(function () {
        // Banners
        Route::prefix('banners')->group(function () {
            Route::get('/', [BeautyBannerController::class, 'index']);
            Route::get('/{id}', [BeautyBannerController::class, 'show']);
        });
        //  REVIEW VIDEOS
        Route::prefix('review-videos')->group(function () {
            Route::get('/', [BeautyReviewVideoController::class, 'index']);
            Route::get('/{id}', [BeautyReviewVideoController::class, 'show']);
            Route::post('/{id}/react', [BeautyReviewVideoController::class, 'toggleReaction']);
            Route::post('/{id}/comment', [BeautyReviewVideoController::class, 'addComment']);
            Route::get('/{id}/comments', [BeautyReviewVideoController::class, 'getComments']);
            Route::delete('/comment/{id}', [BeautyReviewVideoController::class, 'deleteComment']);
        });
        // Subcategories
        Route::prefix('subcategories')->group(function () {
            Route::get('/', [BeautySubcategoryController::class, 'subcategories']);
            Route::get('/{id}', [BeautySubcategoryController::class, 'subcategoryDetails']);
            Route::get('/{id}/products', [BeautySubcategoryController::class, 'subcategoryProducts']);
        });
        // Brands
        Route::prefix('brands')->group(function () {
            Route::get('/', [BeautyBrandController::class, 'index']);
            Route::get('/{id}', [BeautyBrandController::class, 'show']);
            Route::get('/{id}/products', [BeautyBrandController::class, 'products']);
        });
        // Products
        Route::prefix('products')->group(function () {
            Route::get('/', [BeautyProductController::class, 'index']);
            Route::get('/new', [BeautyProductController::class, 'newProducts']);
            Route::get('/top-rated', [BeautyProductController::class, 'topRated']);
            Route::get('/{id}', [BeautyProductController::class, 'show']);
        });
        // Ratings
        Route::prefix('ratings')->group(function () {
            Route::post('/', [BeautyRatingController::class, 'store']);
            Route::put('/{id}', [BeautyRatingController::class, 'update']);
            Route::get('/product/{id}', [BeautyRatingController::class, 'productRatings']);
            Route::get('/brand/{id}', [BeautyRatingController::class, 'brandRatings']);
            Route::delete('/{id}', [BeautyRatingController::class, 'destroy']);
            Route::get('/user-rating', [BeautyRatingController::class, 'getUserRating']);
            Route::get('/ratings-breakdown', [BeautyRatingController::class, 'getRatingsBreakdown']);
        });
    });

    ////////////////////// Fashion And Elegance Category ///////////////////////////////
    Route::prefix('fashion')->group(function () {
        // Banners
        Route::prefix('banners')->group(function () {
            Route::get('/', [FashionBannerController::class, 'index']);
            Route::get('/{id}', [FashionBannerController::class, 'show']);
        });
        // Short Videos
        Route::prefix('short-videos')->group(function () {
            Route::get('/', [FashionShortVideoController::class, 'index']);
            Route::get('/{id}', [FashionShortVideoController::class, 'show']);
            Route::post('/{id}/react', [FashionShortVideoController::class, 'toggleReaction']);
            Route::post('/{id}/comment', [FashionShortVideoController::class, 'addComment']);
            Route::get('/{id}/comments', [FashionShortVideoController::class, 'getComments']);
            Route::delete('/comment/{id}', [FashionShortVideoController::class, 'deleteComment']);
        });
        // Subcategories
        Route::prefix('subcategories')->group(function () {
            Route::get('/', [FashionSubcategoryController::class, 'subcategories']);
            Route::get('/{id}', [FashionSubcategoryController::class, 'subcategoryDetails']);
            Route::get('/{id}/products', [FashionSubcategoryController::class, 'subcategoryProducts']);
        });
        // Brands
        Route::prefix('brands')->group(function () {
            Route::get('/', [FashionBrandController::class, 'index']);
            Route::get('/{id}', [FashionBrandController::class, 'show']);
            Route::get('/{id}/products', [FashionBrandController::class, 'products']);
        });
        // Products
        Route::prefix('products')->group(function () {
            Route::get('/', [FashionProductController::class, 'index']);
            Route::get('/new', [FashionProductController::class, 'newProducts']);
            Route::get('/top-rated', [FashionProductController::class, 'topRated']);
            Route::get('/{id}', [FashionProductController::class, 'show']);
        });
        // Ratings
        Route::prefix('ratings')->group(function () {
            Route::post('/', [FashionRatingController::class, 'store']);
            Route::put('/{id}', [FashionRatingController::class, 'update']);
            Route::get('/product/{id}', [FashionRatingController::class, 'productRatings']);
            Route::get('/brand/{id}', [FashionRatingController::class, 'brandRatings']);
            Route::delete('/{id}', [FashionRatingController::class, 'destroy']);
            Route::get('/user-rating', [FashionRatingController::class, 'getUserRating']);
            Route::get('/ratings-breakdown', [FashionRatingController::class, 'getRatingsBreakdown']);
        });
    });

    ////////////////////// Fitnesss Category ///////////////////////////////
    Route::prefix('fitness')->group(function () {
        // Clubs
        Route::prefix('clubs')->group(function () {
            Route::get('/', [FitnessClubController::class, 'index']);
            Route::get('my-favorite-clubs', [FitnessClubController::class, 'favorites']);
            Route::get('/{club}', [FitnessClubController::class, 'show']);
            Route::post('/{club}/toggle-favorite', [FitnessClubController::class, 'toggleFavorite']);
        });
        // Exercises
        Route::prefix('exercises')->group(function () {
            Route::get('/', [FitnessExerciseController::class, 'index']);
            Route::post('/start-watching', [FitnessExerciseController::class, 'startWatching']);
            Route::patch('/video-views/{view}/progress', [FitnessExerciseController::class, 'updateProgress']);
            Route::post('/complete-watching', [FitnessExerciseController::class, 'completeWatching']);
            Route::post('/video-status', [FitnessExerciseController::class, 'getVideoStatus']); // جديد
            Route::get('/{exercise}', [FitnessExerciseController::class, 'show']);
        });
        // Plans
        Route::prefix('plans')->group(function () {
            Route::get('/', [FitnessPlanController::class, 'index']);
            Route::get('my-plans', [FitnessPlanController::class, 'myPlans']);
            Route::get('/{plan}', [FitnessPlanController::class, 'show']);
            Route::post('/{plan}/subscribe', [FitnessPlanController::class, 'subscribe']);
            Route::get('my-plans/{userPlan}/progress', [FitnessPlanController::class, 'getPlanProgress']);
            Route::patch('my-plans/{userPlan}/status', [FitnessPlanController::class, 'updatePlanStatus']);
            Route::patch('my-plans/{userPlan}/week', [FitnessPlanController::class, 'updateCurrentWeek']);
        });
        // Meals
        Route::prefix('meals')->group(function () {
            Route::get('/', [FitnessMealController::class, 'index']);
            Route::get('/{meal}', [FitnessMealController::class, 'show']);
        });
        // Exercise Logs
        Route::apiResource('exercise-logs', FitnessUserExerciseLogController::class);
    });

    //////////////////////Epoisdes///////////////////////////
    Route::prefix('epoisdes')->group(function () {
        // Categories
        Route::prefix('categories')->group(function () {
            Route::get('/', [CategoryController::class, 'index']);
            Route::get('/categories-with-videos', [CategoryController::class, 'categoriesWithVideos']);
            Route::get('/{id}', [CategoryController::class, 'show']);
            Route::get('/{id}/videos', [CategoryController::class, 'videos']);
        });
        // Videos
        Route::prefix('videos')->group(function () {
            Route::get('', [VideoController::class, 'index']);
            Route::get('/continue-watching', [VideoController::class, 'continueWatching']);
            Route::get('/{id}', [VideoController::class, 'show']);
            // Progress
            Route::post('/{id}/progress', [ProgressController::class, 'updateProgress']);
            Route::get('/{id}/progress', [ProgressController::class, 'getProgress']);
            // Like
            Route::post('/{id}/like', [LikeController::class, 'toggleLike']);
            // Rating
            Route::post('/{id}/rate', [RatingController::class, 'rateVideo']);
            Route::get('/{id}/rating', [RatingController::class, 'getUserRating']);
        });
    });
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
        Route::prefix('home')->group(function (){
            // Categories CRUD
            Route::apiResource('categories', AdminCategoryController::class);
            // Banners CRUD 
            Route::apiResource('banners', AdminBannerController::class);
            // Tips CRUD 
            Route::apiResource('tips', AdminTipController::class);
            // Short Videos CRUD 
            Route::apiResource('short-videos', AdminShortVideoController::class);
        });
        // Route::prefix('categories')->group(function () {
        //     Route::get('/', [AdminCategoryController::class, 'index']);
        //     Route::post('/', [AdminCategoryController::class, 'store']);
        //     Route::get('{id}', [AdminCategoryController::class, 'show']);
        //     Route::match(['put', 'post'], '{id}', [AdminCategoryController::class, 'update']);
        //     Route::delete('{id}', [AdminCategoryController::class, 'destroy']);
        // });
        // Route::prefix('banners')->group(function () {
        //     Route::get('/', [AdminBannerController::class, 'index']);
        //     Route::post('/', [AdminBannerController::class, 'store']);
        //     Route::get('{id}', [AdminBannerController::class, 'show']);
        //     Route::match(['put', 'post'], '{id}', [AdminBannerController::class, 'update']);
        //     Route::delete('{id}', [AdminBannerController::class, 'destroy']);
        // });
        // Route::prefix('tips')->group(function () {
        //     Route::get('/', [AdminTipController::class, 'index']);
        //     Route::post('/', [AdminTipController::class, 'store']);
        //     Route::get('{id}', [AdminTipController::class, 'show']);
        //     Route::match(['put', 'post'], '{id}', [AdminTipController::class, 'update']);
        //     Route::delete('{id}', [AdminTipController::class, 'destroy']);
        // });
        // Route::prefix('short-videos')->group(function () {
        //     Route::get('/', [AdminShortVideoController::class, 'index']);
        //     Route::post('/', [AdminShortVideoController::class, 'store']);
        //     Route::get('{id}', [AdminShortVideoController::class, 'show']);
        //     Route::match(['put', 'post'], '{id}', [AdminShortVideoController::class, 'update']);
        //     Route::delete('{id}', [AdminShortVideoController::class, 'destroy']);
        // });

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
        // Payments Management
        Route::prefix('payment')->group(function () {
            Route::get('statistics', [AdminPaymentController::class, 'statistics']);
            Route::get('/', [AdminPaymentController::class, 'index']);
            Route::get('{id}', [AdminPaymentController::class, 'show']);
        });
        ////////////////////// Beaty And Care Category For admin /////////////////////////////
        // Beauty & Care
        Route::prefix('beauty')->group(function () {
            // Banners CRUD
            Route::prefix('banners')->group(function () {
                Route::get('/', [AdminBeautyBannerController::class, 'index']);
                Route::post('/', [AdminBeautyBannerController::class, 'store']);
                Route::get('/{id}', [AdminBeautyBannerController::class, 'show']);
                Route::match(['put', 'post'], '/{id}', [AdminBeautyBannerController::class, 'update']);
                Route::delete('/{id}', [AdminBeautyBannerController::class, 'destroy']);
            });
            // Short Videos CRUD 
            Route::prefix('review-videos')->group(function () {
                Route::get('/', [AdminBeautyReviewVideoController::class, 'index']);
                Route::post('/', [AdminBeautyReviewVideoController::class, 'store']);
                Route::get('/{id}', [AdminBeautyReviewVideoController::class, 'show']);
                Route::match(['put', 'post'], '/{id}', [AdminBeautyReviewVideoController::class, 'update']);
                Route::delete('/{id}', [AdminBeautyReviewVideoController::class, 'destroy']);
            });
            // Subcategories CRUD
            Route::prefix('subcategories')->group(function () {
                Route::get('/', [AdminBeautySubcategoryController::class, 'index']);
                Route::post('/', [AdminBeautySubcategoryController::class, 'store']);
                Route::get('/{id}', [AdminBeautySubcategoryController::class, 'show']);
                Route::match(['put', 'post'], '/{id}', [AdminBeautySubcategoryController::class, 'update']);
                Route::delete('/{id}', [AdminBeautySubcategoryController::class, 'destroy']);
            });
            // Brands CRUD
            Route::prefix('brands')->group(function () {
                Route::get('/', [AdminBeautyBrandController::class, 'index']);
                Route::post('/', [AdminBeautyBrandController::class, 'store']);
                Route::get('/{id}', [AdminBeautyBrandController::class, 'show']);
                Route::match(['put', 'post'], '/{id}', [AdminBeautyBrandController::class, 'update']);
                Route::delete('/{id}', [AdminBeautyBrandController::class, 'destroy']);
            });
            // Products CRUD
            Route::prefix('products')->group(function () {
                Route::get('/', [AdminBeautyProductController::class, 'index']);
                Route::post('/', [AdminBeautyProductController::class, 'store']);
                Route::get('/{id}', [AdminBeautyProductController::class, 'show']);
                Route::match(['put', 'post'], '/{id}', [AdminBeautyProductController::class, 'update']);
                Route::delete('/{id}', [AdminBeautyProductController::class, 'destroy']);
            });
        });

        ////////////////////// Fashion And Elegance Category For admin /////////////////////////////
        Route::prefix('fashion')->group(function () {
            // Banners CRUD
            Route::prefix('banners')->group(function () {
                Route::get('/', [AdminFashionBannerController::class, 'index']);
                Route::post('/', [AdminFashionBannerController::class, 'store']);
                Route::get('/{id}', [AdminFashionBannerController::class, 'show']);
                Route::match(['put', 'post'], '/{id}', [AdminFashionBannerController::class, 'update']);
                Route::delete('/{id}', [AdminFashionBannerController::class, 'destroy']);
            });
            // Short Videos CRUD 
            Route::prefix('short-videos')->group(function () {
                Route::get('/', [AdminFashionShortVideoController::class, 'index']);
                Route::post('/', [AdminFashionShortVideoController::class, 'store']);
                Route::get('/{id}', [AdminFashionShortVideoController::class, 'show']);
                Route::match(['put', 'post'], '/{id}', [AdminFashionShortVideoController::class, 'update']);
                Route::delete('/{id}', [AdminFashionShortVideoController::class, 'destroy']);
            });
            // Subcategories CRUD
            Route::prefix('subcategories')->group(function () {
                Route::get('/', [AdminFashionSubcategoryController::class, 'index']);
                Route::post('/', [AdminFashionSubcategoryController::class, 'store']);
                Route::get('/{id}', [AdminFashionSubcategoryController::class, 'show']);
                Route::match(['put', 'post'], '/{id}', [AdminFashionSubcategoryController::class, 'update']);
                Route::delete('/{id}', [AdminFashionSubcategoryController::class, 'destroy']);
            });
            // Brands CRUD
            Route::prefix('brands')->group(function () {
                Route::get('/', [AdminFashionBrandController::class, 'index']);
                Route::post('/', [AdminFashionBrandController::class, 'store']);
                Route::get('/{id}', [AdminFashionBrandController::class, 'show']);
                Route::match(['put', 'post'], '/{id}', [AdminFashionBrandController::class, 'update']);
                Route::delete('/{id}', [AdminFashionBrandController::class, 'destroy']);
            });
            // Products CRUD
            Route::prefix('products')->group(function () {
                Route::get('/', [AdminFashionProductController::class, 'index']);
                Route::post('/', [AdminFashionProductController::class, 'store']);
                Route::get('/{id}', [AdminFashionProductController::class, 'show']);
                Route::match(['put', 'post'], '/{id}', [AdminFashionProductController::class, 'update']);
                Route::delete('/{id}', [AdminFashionProductController::class, 'destroy']);
            });
        });

        ////////////////////// Fitness Category For admin /////////////////////////////
        Route::prefix('fitness')->group(function () {
            // Clubs
            Route::apiResource('clubs', AdminFitnessClubController::class);
            // Exercise Categories
            Route::apiResource('exercise-categories', AdminFitnessExerciseCategoryController::class);
            // Exercises
            Route::apiResource('exercises', AdminFitnessExerciseController::class);
            // Plans
            Route::apiResource('plans', AdminFitnessPlanController::class);
            // Plan Weeks
            Route::apiResource('plan-weeks', AdminFitnessPlanWeekController::class);
            // Plan Week Exercises
            Route::prefix('plan-week-exercises')->group(function () {
                Route::post('/bulk', [AdminFitnessPlanWeekExerciseController::class, 'bulkStore']);
                Route::delete('/day', [AdminFitnessPlanWeekExerciseController::class, 'destroyDay']);
                Route::post('/reorder', [AdminFitnessPlanWeekExerciseController::class, 'reorder']);
                Route::post('/copy-day', [AdminFitnessPlanWeekExerciseController::class, 'copyDay']);
            });
            Route::apiResource('plan-week-exercises', AdminFitnessPlanWeekExerciseController::class);
                // ->parameters(['plan-week-exercises' => 'planWeekExercise']);
            // Meal Categories
            Route::apiResource('meal-categories', AdminFitnessMealCategoryController::class);
            // Meals
            Route::apiResource('meals', AdminFitnessMealController::class);
        });

        //////////////////////Epoisdes///////////////////////////
        Route::prefix('episodes')->group(function (){
            // Videos CRUD
            Route::apiResource('videos', AdminVideoController::class);
            // Presenters CRUD
            Route::apiResource('presenters', AdminPresenterController::class);
        });
        // Route::prefix('presenters')->group(function () {
    });
});
