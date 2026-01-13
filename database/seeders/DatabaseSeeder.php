<?php

namespace Database\Seeders;

use Database\Seeders\CitySeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call([
            CitySeeder::class,
            UserSeeder::class,
            GeneralHealthCategorySeeder::class,
            HomeSeeder::class,
            BeautyCategorySeeder::class,
            FitnessCategorySeeder::class,
            EpisodeSeeder::class,
        ]);
    }
}
