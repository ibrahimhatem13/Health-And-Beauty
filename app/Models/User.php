<?php

namespace App\Models;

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
        'password',
        'phone',
        'role',
        'email_verified_at',
        'phone_verified_at',
        'otp',
        'otp_expires_at',
        'email_verified',
    ];

    protected $hidden = [
        'password',
        'remember_token',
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
}
