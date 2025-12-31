<?php

namespace Database\Seeders\GeneralHealthCategory;

use App\Models\GeneralHealthCategory\Doctor;
use App\Models\GeneralHealthCategory\Facility;
use App\Models\GeneralHealthCategory\Specialty;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $doctorsData = [
            [
                'name' => 'دكتور حاتم احمد',
                'specialty_id' => Specialty::where('name', 'طب القلب')->first()?->id,
                'facility_id' => Facility::where('name', 'like', '%الأمل%')->first()?->id,
                'rating' => 4.7,
                'reviews_count' => 5,
                'image_url' => 'https://example.com/doctor1.jpg',
                'bio' => 'أخصائي أمراض القلب والأوعية الدموية، خبرة 15 سنة',
            ],
            [
                'name' => 'دكتور محمد سالم',
                'specialty_id' => Specialty::where('name', 'طب الأسنان')->first()?->id,
                'facility_id' => Facility::where('type', 'clinic')->first()?->id,
                'rating' => 4.9,
                'reviews_count' => 12,
                'image_url' => 'https://example.com/doctor2.jpg',
                'bio' => 'طبيب أسنان تجميلي معتمد',
            ],
        ];

        foreach ($doctorsData as $data) {
            if ($data['specialty_id'] && $data['facility_id']) {
                Doctor::create($data);
            }
        }
    }
}