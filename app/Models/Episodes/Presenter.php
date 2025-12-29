<?php

namespace App\Models\Episodes;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Presenter extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'title',
        'image',
        'bio',
    ];

    // علاقة مع الفيديوهات (كمقدم)
    public function videos()
    {
        return $this->hasMany(Video::class);
    }

    // علاقة مع الفيديوهات (كضيف)
    public function guestVideos()
    {
        return $this->belongsToMany(Video::class, 'video_guests')
                    ->withTimestamps()
                    ->orderBy('order');
    }
}