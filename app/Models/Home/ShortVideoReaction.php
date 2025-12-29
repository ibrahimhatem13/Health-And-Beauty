<?php

namespace App\Models\Home;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShortVideoReaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'short_video_id',
        'type',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function shortVideo()
    {
        return $this->belongsTo(ShortVideo::class);
    }
}