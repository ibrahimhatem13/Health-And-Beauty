<?php

namespace Database\Seeders\Home;

use App\Models\Home\City;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cities = [
            'القاهرة', 'الجيزة', 'الإسكندرية', 'الشرقية', 'الدقهلية',
            'القليوبية', 'البحيرة', 'المنوفية', 'كفر الشيخ', 'الغربية'
        ];

        $cityModels = [];
        foreach ($cities as $cityName) {
            $cityModels[] = City::create(['name' => $cityName]);
        }
    }
}
