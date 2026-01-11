<?php

namespace Database\Seeders;

use App\Models\Home\Banner;
use App\Models\Home\Category;
use App\Models\Home\ShortVideo;
use App\Models\Home\Tip;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class HomeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. إنشاء البانرات
        $this->createBanners();

        // 2. إنشاء الفئات
        $this->createCategories();

        // 3. إنشاء الفيديوهات القصيرة
        $this->createShortVideos();

        // 4. إنشاء النصائح
        $this->createTips();
    }

    private function createBanners(): void
    {
        
        $banners = [
            [
                'title' => 'تألقي بجمال أكبر وموفري المزيد',
                'description' => 'من الخصومات',
                'image' => 'banners/banner1.jpg',
                'link' => '/offers',
                'is_active' => true,
                'order' => 1,
            ],
            [
                'title' => 'عروض حصرية على منتجات العناية',
                'description' => 'خصومات تصل إلى',
                'image' => 'banners/banner2.jpg',
                'link' => '/shop',
                'is_active' => true,
                'order' => 2,
            ],
            [
                'title' => 'عروض حصرية على منتجات العناية',
                'description' => 'خصومات تصل إلى',
                'image' => 'banners/banner3.jpg',
                'link' => '/shop',
                'is_active' => true,
                'order' => 3,
            ],
            [
                'title' => 'عروض حصرية على منتجات العناية',
                'description' => 'خصومات تصل إلى',
                'image' => 'banners/banner4.jpg',
                'link' => '/shop',
                'is_active' => true,
                'order' => 4,
            ],
        ];

        foreach ($banners as $banner) {
            Banner::create($banner);
        }
    }

    private function createCategories(): void
    {
        $categories = [
            ['name' => 'الصحة والجمال', 'order' => 1],
            ['name' => 'الموضة واللياقة', 'order' => 2],
            ['name' => 'الجمال والعناية', 'order' => 3],
            ['name' => 'اللياقة البدنية', 'order' => 4],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'order' => $category['order'],
            ]);
        }
    }

    private function createShortVideos(): void
    {
        $videos = [
            [
                'title' => 'نصائح للبشرة',
                'thumbnail' => 'short_videos/thumb1.jpg',
                'video_url' => 'short_videos/video1.mp4',
                'duration' => 30,
                'views_count' => 125908,
                'reactions_count' => 5000,
                'comments_count' => 100,
                'is_active' => true,
                'order' => 1,
            ],
            [
                'title' => 'تمارين صباحية',
                'thumbnail' => 'short_videos/thumb2.jpg',
                'video_url' => 'short_videos/video2.mp4',
                'duration' => 45,
                'views_count' => 98000,
                'reactions_count' => 4200,
                'comments_count' => 80,
                'is_active' => true,
                'order' => 2,
            ],
            [
                'title' => 'وصفات صحية',
                'thumbnail' => 'short_videos/thumb3.jpg',
                'video_url' => 'short_videos/video3.mp4',
                'duration' => 60,
                'views_count' => 87000,
                'reactions_count' => 3800,
                'comments_count' => 70,
                'is_active' => true,
                'order' => 3,
            ],
        ];

        foreach ($videos as $video) {
            ShortVideo::create($video);
        }
    }

    private function createTips(): void
    {
        $tips = [
            [
                'title' => 'تناول الفواكه يومياً يساعد على نضارة البشرة',
                'description' => 'تعرف على أهم الفواكه التي تساعد على نضارة البشرة',
                'content' => 'تُعد نضارة البشرة حلماً تسعى إليه الكثير من النساء والرجال على حد سواء...',
                'image' => 'tips/tip1.jpg',
                'doctor_id' => 1,
                'is_active' => true,
                'order' => 1,
                'published_at' => now(),
            ],
            [
                'title' => 'ممارسة الرياضة يومياً تساعد على شباب دائم',
                'description' => 'أهمية ممارسة الرياضة للحفاظ على الصحة',
                'content' => 'تُعد ممارسة الرياضة من الأساس الصحي مع الأساس الغذائي الصحي...',
                'image' => 'tips/tip2.jpg',
                'doctor_id' => 2,
                'is_active' => true,
                'order' => 2,
                'published_at' => now()->subDays(1),
            ],
        ];

        foreach ($tips as $tip) {
            Tip::create($tip);
        }
    }
}