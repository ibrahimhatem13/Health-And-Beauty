<?php

namespace Database\Seeders\Home;

use App\Models\Home\ShortVideo;
use Illuminate\Database\Seeder;

class ShortVideoSeeder extends Seeder
{
    public function run(): void
    {
        ShortVideo::create([
            'title' => 'نصائح للبشرة',
            'thumbnail' => 'short_videos/thumb1.jpg',
            'video_url' => 'short_videos/video1.mp4',
            'duration' => 30,
            'views_count' => 125908,
            'reactions_count' => 5000,
            'comments_count' => 100,
            'is_active' => true,
            'order' => 1,
        ]);

        ShortVideo::create([
            'title' => 'تمارين صباحية',
            'thumbnail' => 'short_videos/thumb2.jpg',
            'video_url' => 'short_videos/video2.mp4',
            'duration' => 45,
            'views_count' => 98000,
            'reactions_count' => 4200,
            'comments_count' => 80,
            'is_active' => true,
            'order' => 2,
        ]);

        ShortVideo::create([
            'title' => 'وصفات صحية',
            'thumbnail' => 'short_videos/thumb3.jpg',
            'video_url' => 'short_videos/video3.mp4',
            'duration' => 60,
            'views_count' => 87000,
            'reactions_count' => 3800,
            'comments_count' => 70,
            'is_active' => true,
            'order' => 3,
        ]);
    }
}