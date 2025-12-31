<?php

namespace Database\Seeders\Home;

use App\Models\Home\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        Banner::create([
            'title' => 'تألقي بجمال أكبر وموفري المزيد',
            'description' => 'من الخصومات',
            'image' => 'banners/banner1.jpg', // ضع صورة تجريبية
            'link' => '/offers',
            'is_active' => true,
            'order' => 1,
        ]);

        Banner::create([
            'title' => 'عروض حصرية على منتجات العناية',
            'description' => 'خصومات تصل إلى',
            'image' => 'banners/banner2.jpg',
            'link' => '/shop',
            'is_active' => true,
            'order' => 2,
        ]);
        Banner::create([
            'title' => 'عروض حصرية على منتجات العناية',
            'description' => 'خصومات تصل إلى',
            'image' => 'banners/banner3.jpg',
            'link' => '/shop',
            'is_active' => true,
            'order' => 3,
        ]);
        Banner::create([
            'title' => 'عروض حصرية على منتجات العناية',
            'description' => 'خصومات تصل إلى',
            'image' => 'banners/banner4.jpg',
            'link' => '/shop',
            'is_active' => true,
            'order' => 4,
        ]);
    }
}