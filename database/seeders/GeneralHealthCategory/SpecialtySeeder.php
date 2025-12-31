<?php

namespace Database\Seeders\GeneralHealthCategory;

use App\Models\GeneralHealthCategory\Specialty;
use Illuminate\Database\Seeder;

class SpecialtySeeder extends Seeder
{
    public function run(): void
    {
        $specialties = [
            ['name' => 'طب الأسنان', 'image' => 'tooth-image.png'],
            ['name' => 'طب القلب', 'image' => 'heart-image.png'],
            ['name' => 'طب العيون', 'image' => 'eye-image.png'],
            ['name' => 'طب الأطفال', 'image' => 'child-image.png'],
            ['name' => 'طب الأعصاب', 'image' => 'brain-image.png'],
            ['name' => 'الأمراض المعدية', 'image' => 'virus-image.png'],
        ];

        foreach ($specialties as $spec) {
            Specialty::create($spec);
        }
    }
}