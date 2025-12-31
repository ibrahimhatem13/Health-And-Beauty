<?php

namespace Database\Seeders;

use App\Models\GeneralHealthCategory\Hospital;
use Illuminate\Database\Seeder;

class HospitalSeeder extends Seeder
{
    public function run(): void
    {
        $hospitals = [
            [
                'name' => 'مستشفى الأمل والوفاء',
                'description' => 'مستشفى متعدد التخصصات بأحدث التقنيات',
                'address' => 'الرياض - السعودية',
                'type' => 'hospital',
                'rating' => 4.8,
                'reviews_count' => 127,
                'image_url' => 'https://example.com/hospital1.jpg',
            ],
            [
                'name' => 'مستشفى الوفاء الطبي',
                'description' => 'رعاية صحية متكاملة',
                'address' => 'جدة - السعودية',
                'type' => 'hospital',
                'rating' => 4.7,
                'reviews_count' => 89,
                'image_url' => 'https://example.com/hospital2.jpg',
            ],
        ];

        $clinics = [
            [
                'name' => 'عيادة الأسنان المتميزة',
                'description' => 'علاج وتجميل الأسنان',
                'address' => 'الرياض - حي الملك فهد',
                'type' => 'clinic',
                'rating' => 4.9,
                'reviews_count' => 210,
                'image_url' => 'https://example.com/clinic1.jpg',
            ],
        ];

        foreach (array_merge($hospitals, $clinics) as $fac) {
            Hospital::create($fac);
        }
    }
}