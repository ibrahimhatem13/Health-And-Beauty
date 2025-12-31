<?php

namespace App\Models\Episodes;

use App\Models\Home\Category;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'presenter_id',
        'title',
        'episode_number',
        'description',
        'video_url',
        'thumbnail',
        'duration',
        'views_count',
        'likes_count',
        'average_rating',
        'order',
    ];
    protected $guarded = [ 'video_url'];



    // علاقة مع الـ Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // علاقة مع الـ Presenter (مقدم الحلقة)
    public function presenter()
    {
        return $this->belongsTo(Presenter::class);
    }

    // علاقة مع الضيوف (Many to Many)
    public function guests()
    {
        return $this->belongsToMany(Presenter::class, 'video_guests')
                    ->withTimestamps()
                    ->orderBy('order');
    }

    // علاقة مع تقدم المشاهدة
    public function progress()
    {
        return $this->hasMany(UserVideoProgress::class);
    }

    // علاقة مع اللايكات
    public function likes()
    {
        return $this->hasMany(UserVideoLike::class);
    }

    // علاقة مع التقييمات
    public function ratings()
    {
        return $this->hasMany(UserVideoRating::class);
    }

    // تحقق لو اليوزر عمل لايك
    public function isLikedBy($userId)
    {
        return $this->likes()->where('user_id', $userId)->exists();
    }

    // جيب تقييم اليوزر
    public function userRating($userId)
    {
        return $this->ratings()->where('user_id', $userId)->first()?->rating;
    }

    // جيب تقدم المشاهدة لليوزر
    public function userProgress($userId)
    {
        return $this->progress()->where('user_id', $userId)->first();
    }
}