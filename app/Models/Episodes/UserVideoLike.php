<?php

namespace App\Models\Episodes;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserVideoLike extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'video_id',
    ];

    // علاقة مع الـ User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // علاقة مع الـ Video
    public function video()
    {
        return $this->belongsTo(Video::class);
    }
}
