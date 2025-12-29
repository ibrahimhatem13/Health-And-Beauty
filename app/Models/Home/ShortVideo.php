<?php

namespace App\Models\Home;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShortVideo extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'thumbnail',
        'video_url',
        'duration',
        'views_count',
        'reactions_count',
        'comments_count',
        'is_active',
        'order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Scope للفيديوهات النشطة فقط
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    
    /**
     * علاقة مع الريأكشنز
     */
    public function reactions()
    {
        return $this->hasMany(ShortVideoReaction::class);
    }

    /**
     * علاقة مع التعليقات
     */
    public function comments()
    {
        return $this->hasMany(ShortVideoComment::class);
    }

    /**
     * تحقق من نوع ريأكت اليوزر
     */
    public function userReaction($userId)
    {
        return $this->reactions()->where('user_id', $userId)->first()?->type;
    }
}