<?php

namespace Database\Seeders\Home;

use App\Models\Home\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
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
}