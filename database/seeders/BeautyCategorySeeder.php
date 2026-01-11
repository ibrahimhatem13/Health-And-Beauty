<?php

namespace Database\Seeders;

use App\Models\BeautyAndCareCategory\BeautyBanner;
use App\Models\BeautyAndCareCategory\BeautySubcategory;
use App\Models\BeautyAndCareCategory\Brand;
use App\Models\BeautyAndCareCategory\BeautyProduct;
use App\Models\BeautyAndCareCategory\ProductImage;
use App\Models\BeautyAndCareCategory\ReviewVideo;
use App\Models\Home\Category;
use Illuminate\Database\Seeder;

class BeautyCategorySeeder extends Seeder
{
    public function run(): void
    {
        // Ensure Beauty & Care category exists
        $beautyCategory = Category::find(2) ?? Category::create([
            'name' => 'الجمال والعناية',
            'slug' => 'al-jamal-wal3inaya',
            'image' => 'categories/beauty.jpg',
            'order' => 2,
        ]);

        /**
         * Review Videos
         */
        ReviewVideo::create([
            'title' => 'مراجعة منتج للبشرة',
            'thumbnail' => 'review_videos/thumb1.jpg',
            'video_url' => 'review_videos/video1.mp4',
            'duration' => 30,
            'views_count' => 125908,
            'reactions_count' => 5000,
            'comments_count' => 100,
            'is_active' => true,
            'order' => 1,
        ]);

        ReviewVideo::create([
            'title' => ' مراجعة منتج للشعر',
            'thumbnail' => 'review_videos/thumb2.jpg',
            'video_url' => 'review_videos/video2.mp4',
            'duration' => 45,
            'views_count' => 98000,
            'reactions_count' => 4200,
            'comments_count' => 80,
            'is_active' => true,
            'order' => 2,
        ]);

        // Banners
        BeautyBanner::create([
            'title' => 'تألقي بجمال أكبر وموفري المزيد',
            'description' => 'من الخصومات',
            'image' => 'banners/banner1.jpg', // ضع صورة تجريبية
            'link' => '/offers',
            'is_active' => true,
            'order' => 1,
        ]);
        BeautyBanner::create([
            'title' => 'عروض حصرية على منتجات العناية',
            'description' => 'خصومات تصل إلى',
            'image' => 'banners/banner2.jpg',
            'link' => '/shop',
            'is_active' => true,
            'order' => 2,
        ]);

        /**
         * Brands
         */
        $loreal = Brand::create([
            'name' => 'لوريال (L\'Oréal)',
            'slug' => 'loreal',
            'description' => 'إحدى أكبر العلامات في مجال التجميل والعناية.',
            'logo' => 'beauty/brands/loreal.jpg',
            'country' => 'فرنسا',
            'rating' => 4.7,
            'is_active' => true,
        ]);

        $givenchy = Brand::create([
            'name' => 'جيفنشي (Givenchy)',
            'slug' => 'givenchy',
            'description' => 'ماركة فاخرة للعناية بالبشرة والميك أب.',
            'logo' => 'beauty/brands/givenchy.jpg',
            'country' => 'فرنسا',
            'rating' => 4.8,
            'is_active' => true,
        ]);

        $mac = Brand::create([
            'name' => 'ماك (MAC Cosmetics)',
            'slug' => 'mac-cosmetics',
            'description' => 'متخصصة في مستحضرات التجميل الاحترافية.',
            'logo' => 'beauty/brands/mac.jpg',
            'country' => 'الولايات المتحدة',
            'rating' => 4.6,
            'is_active' => true,
        ]);

        /**
         * Subcategories
         */
        $skin = BeautySubcategory::create([
            'category_id' => $beautyCategory->id,
            'name' => 'العناية بالبشرة',
            'slug' => 'skin-care',
            'image' => 'beauty/subcategories/skin-care.jpg',
            'order' => 1,
            'is_active' => true,
        ]);

        $hair = BeautySubcategory::create([
            'category_id' => $beautyCategory->id,
            'name' => 'العناية بالشعر',
            'slug' => 'hair-care',
            'image' => 'beauty/subcategories/hair-care.jpg',
            'order' => 2,
            'is_active' => true,
        ]);

        $makeup = BeautySubcategory::create([
            'category_id' => $beautyCategory->id,
            'name' => 'الميك اب',
            'slug' => 'makeup',
            'image' => 'beauty/subcategories/makeup.jpg',
            'order' => 3,
            'is_active' => true,
        ]);

        /**
         * Helper to create products + images
         */
        $createProduct = function ($data, $images) {
            $product = BeautyProduct::create($data);

            foreach ($images as $index => $img) {
                ProductImage::create([
                    'beauty_product_id' => $product->id,
                    'image_path' => $img,
                    'is_primary' => $index === 0,
                    'order' => $index,
                ]);
            }

            return $product;
        };

        /**
         * Skin Care Products
         */
        $createProduct([
            'brand_id' => $givenchy->id,
            'category_id' => $beautyCategory->id,
            'beauty_subcategory_id' => $skin->id,
            'name' => 'كريم ترطيب ليلي للبشرة الحساسة',
            'slug' => 'night-cream-sensitive',
            'description' => 'ترطيب عميق وتهدئة للبشرة أثناء النوم.',
            'price' => 260,
            'discount_price' => 230,
            'discount_percentage' => 12,
            'rating' => 4.6,
            'reviews_count' => 140,
            'is_new' => true,
            'is_active' => true,
        ], [
            'beauty/products/skin-cream-1.jpg',
            'beauty/products/skin-cream-2.jpg'
        ]);

        $createProduct([
            'brand_id' => $loreal->id,
            'category_id' => $beautyCategory->id,
            'beauty_subcategory_id' => $skin->id,
            'name' => 'سيروم فيتامين C لتفتيح البشرة',
            'slug' => 'vitamin-c-serum',
            'description' => 'يساعد على توحيد لون البشرة وتقليل العلامات الداكنة.',
            'price' => 300,
            'rating' => 4.9,
            'reviews_count' => 250,
            'is_new' => false,
            'is_active' => true,
        ], [
            'beauty/products/serum-1.jpg',
            'beauty/products/serum-2.jpg'
        ]);

        /**
         * Hair Products
         */
        $createProduct([
            'brand_id' => $loreal->id,
            'category_id' => $beautyCategory->id,
            'beauty_subcategory_id' => $hair->id,
            'name' => 'شامبو إصلاح التلف',
            'slug' => 'repair-shampoo',
            'description' => 'يعالج التلف ويمنح الشعر نعومة ولمعان.',
            'price' => 160,
            'discount_price' => 145,
            'discount_percentage' => 9,
            'rating' => 4.4,
            'reviews_count' => 200,
            'is_new' => true,
            'is_active' => true,
        ], [
            'beauty/products/shampoo-1.jpg'
        ]);

        $createProduct([
            'brand_id' => $mac->id,
            'category_id' => $beautyCategory->id,
            'beauty_subcategory_id' => $hair->id,
            'name' => 'بلسم مرطب للشعر الجاف',
            'slug' => 'moisture-conditioner',
            'description' => 'يعطي ترطيبًا مكثفًا ويقلل من التشابك.',
            'price' => 140,
            'rating' => 4.3,
            'reviews_count' => 175,
            'is_new' => false,
            'is_active' => true,
        ], [
            'beauty/products/conditioner-1.jpg'
        ]);

        /**
         * Makeup Products
         */
        $createProduct([
            'brand_id' => $mac->id,
            'category_id' => $beautyCategory->id,
            'beauty_subcategory_id' => $makeup->id,
            'name' => 'فاونديشن كامل التغطية',
            'slug' => 'full-coverage-foundation',
            'description' => 'تغطية تدوم طوال اليوم مع مظهر طبيعي.',
            'price' => 350,
            'discount_price' => 299,
            'discount_percentage' => 15,
            'rating' => 4.8,
            'reviews_count' => 310,
            'is_new' => true,
            'is_active' => true,
        ], [
            'beauty/products/foundation-1.jpg',
            'beauty/products/foundation-2.jpg'
        ]);

        $createProduct([
            'brand_id' => $givenchy->id,
            'category_id' => $beautyCategory->id,
            'beauty_subcategory_id' => $makeup->id,
            'name' => 'روج مطفي طويل الثبات',
            'slug' => 'matte-lipstick',
            'description' => 'لون مكثف يدوم لساعات دون تلطخ.',
            'price' => 180,
            'rating' => 4.7,
            'reviews_count' => 190,
            'is_new' => false,
            'is_active' => true,
        ], [
            'beauty/products/lipstick-1.jpg'
        ]);
    }
}
