<?php

namespace App\Models;

use App\Models\Episodes\UserVideoProgress;
use App\Models\Episodes\UserVideoRating;
use App\Models\Episodes\Video;
use App\Models\FitnessCategory\FitnessClub;
use App\Models\FitnessCategory\FitnessUserExerciseLog;
use App\Models\FitnessCategory\FitnessUserPlan;
use App\Models\Home\City;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, HasApiTokens, Notifiable;

    protected $fillable = [
        'username',
        'email',
        'city_id',
        'password',
        'phone',
        'role',
        'email_verified_at',
        'phone_verified_at',
        'otp',
        'otp_expires_at',
        'email_verified',
        'provider',
        'google_id',
        'provider_token',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'provider_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'password' => 'hashed',
            'email_verified' => 'boolean',
            'otp_expires_at' => 'datetime',
        ];
    }

    // علاقة مع تقدم المشاهدة
    public function videoProgress()
    {
        return $this->hasMany(UserVideoProgress::class);
    }

    // علاقة مع اللايكات
    public function likedVideos()
    {
        return $this->belongsToMany(Video::class, 'user_video_likes')
            ->withTimestamps();
    }

    // علاقة مع التقييمات
    public function ratedVideos()
    {
        return $this->hasMany(UserVideoRating::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }


    // Method جديدة للـ Social Login
    public static function findOrCreateSocialUser($provider, $socialUser)
    {
        // شيك لو اليوزر موجود بنفس الـ provider_id
        $user = self::where('provider', $provider)
            ->where('provider_id', $socialUser->id)
            ->first();

        if ($user) {
            return $user;
        }

        // شيك لو اليوزر موجود بنفس الـ email
        $user = self::where('email', $socialUser->email)->first();

        if ($user) {
            // ربط الحساب الموجود بالـ Social Provider
            $user->update([
                'provider' => $provider,
                'provider_id' => $socialUser->id,
                'provider_token' => $socialUser->token,
                'avatar' => $socialUser->avatar ?? $user->avatar,
            ]);

            return $user;
        }

        // إنشاء يوزر جديد
        return self::create([
            'name' => $socialUser->name ?? $socialUser->nickname ?? 'User',
            'email' => $socialUser->email,
            'provider' => $provider,
            'provider_id' => $socialUser->id,
            'provider_token' => $socialUser->token,
            'avatar' => $socialUser->avatar,
            'email_verified_at' => now(), // تلقائياً verified
        ]);
    }

    // Fitness Category Relationships
    public function favoriteClubs()
    {
        return $this->belongsToMany(FitnessClub::class, 'fitness_user_favorite_clubs', 'user_id', 'club_id')
            ->withTimestamps();
    }

    public function plans()
    {
        return $this->hasMany(FitnessUserPlan::class);
    }

    public function exerciseLogs()
    {
        return $this->hasMany(FitnessUserExerciseLog::class);
    }
}
