<?php

namespace App\Models\FashionAndEleganceCategory;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FashionShortVideo extends Model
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
        return $this->hasMany(FashionShortVideoReaction::class);
    }

    /**
     * علاقة مع التعليقات
     */
    public function comments()
    {
        return $this->hasMany(FashionShortVideoComment::class);
    }

    /**
     * تحقق من نوع ريأكت اليوزر
     */
    public function userReaction($userId)
    {
        return $this->reactions()->where('user_id', $userId)->first()?->type;
    }
}
