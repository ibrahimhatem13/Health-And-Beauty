<?php

namespace App\Models\Home;

use App\Models\Episodes\Video;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'image',
        'order',
    ];

    // علاقة مع الفيديوهات
    public function videos()
    {
        return $this->hasMany(Video::class)->orderBy('order');
    }
}
