<?php

namespace App\Models\FashionAndEleganceCategory;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FashionShortVideoReaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'fashion_short_video_id',
        'type',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function shortVideo()
    {
        return $this->belongsTo(FashionShortVideo::class);
    }
}
