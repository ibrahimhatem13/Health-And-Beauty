<?php

namespace App\Models\BeautyAndCareCategory;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReviewVideoComment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'review_video_id',
        'comment',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviewVideo()
    {
        return $this->belongsTo(ReviewVideo::class);
    }
}
