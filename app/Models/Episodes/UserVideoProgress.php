<?php

namespace App\Models\Episodes;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserVideoProgress extends Model
{
    use HasFactory;

    protected $table = 'user_video_progress';

    protected $fillable = [
        'user_id',
        'video_id',
        'watched_duration',
        'completed',
        'last_watched_at',
    ];

    protected $casts = [
        'completed' => 'boolean',
        'last_watched_at' => 'datetime',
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
