<?php

namespace Database\Seeders\Episodes;

use App\Models\Episodes\Video;
use Illuminate\Database\Seeder;

class VideoSeeder extends Seeder
{
    public function run(): void
    {
        $videos = [
            [
                'category_id' => 1,
                'presenter_id' => 1,
                'title' => 'أفضل أنواع الطعام التي تحتوي علي بروتينات',
                'episode_number' => 1,
                'description' => 'في هذه الحلقة نتحدث عن أهم مصادر البروتين الطبيعية',
                'video_url' => 'videos/sample1.mp4',
                'duration' => 600,
                'views_count' => 125908,
                'order' => 1,
            ],
            [
                'category_id' => 1,
                'presenter_id' => 1,
                'title' => 'الحلقة الثانية: التغذية الصحية',
                'episode_number' => 2,
                'description' => 'أهمية الغذاء الصحي والمتوازن',
                'video_url' => 'videos/sample2.mp4',
                'duration' => 720,
                'views_count' => 98000,
                'order' => 2,
            ],
            [
                'category_id' => 1,
                'presenter_id' => 1,
                'title' => 'الحلقة الثالثة: الفيتامينات الأساسية',
                'episode_number' => 3,
                'description' => 'أهمية الفيتامينات لجسم الإنسان',
                'video_url' => 'videos/sample3.mp4',
                'duration' => 540,
                'views_count' => 87000,
                'order' => 3,
            ],
            [
                'category_id' => 2,
                'presenter_id' => 2,
                'title' => 'أساسيات اللياقة البدنية',
                'episode_number' => 1,
                'description' => 'تمارين أساسية للمبتدئين',
                'video_url' => 'videos/sample4.mp4',
                'duration' => 900,
                'views_count' => 150000,
                'order' => 1,
            ],
        ];

        foreach ($videos as $video) {
            Video::create($video);
        }

        // إضافة ضيوف لبعض الفيديوهات
        $video1 = Video::find(1);
        if ($video1) {
            $video1->guests()->attach([2]); // أحمد ياسر ضيف في الفيديو الأول
        }

        $video2 = Video::find(2);
        if ($video2) {
            $video2->guests()->attach([2]); // محمد علي ضيف في الفيديو الثاني
        }
    }
}