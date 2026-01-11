<?php

namespace Database\Seeders;

use App\Models\Home\City;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cities = [
            'الرياض',
            'جدة',
            'مكة المكرمة',
            'المدينة المنورة',
            'الدمام',
            'الهفوف',
            'الخبر',
            'الطائف',
            'بريدة',
            'تبوك'
        ];

        foreach ($cities as $cityName) {
            City::create(['name' => $cityName]);
        }
    }
}