<?php

namespace Database\Seeders;

use App\Models\GeneralHealthCategory\Appointment;
use App\Models\GeneralHealthCategory\Doctor;
use App\Models\GeneralHealthCategory\DoctorSchedule;
use App\Models\GeneralHealthCategory\Hospital;
use App\Models\GeneralHealthCategory\Specialty;
use App\Models\Home\City;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\CitySeeder as SeedersCitySeeder;
use Database\Seeders\Episodes\PresenterSeeder;
use Database\Seeders\Episodes\VideoSeeder;
use Database\Seeders\GeneralHealthCategory\AppointmentSeeder;
use Database\Seeders\GeneralHealthCategory\DoctorSeeder;
use Database\Seeders\GeneralHealthCategory\FacilitySeeder;
use Database\Seeders\GeneralHealthCategory\SpecialtySeeder;
use Database\Seeders\Home\BannerSeeder;
use Database\Seeders\Home\CitySeeder;
use Database\Seeders\Home\CategorySeeder;
use Database\Seeders\Home\ShortVideoSeeder;
use Database\Seeders\Home\TipSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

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
            EpisodeSeeder::class,
            BeautyCategorySeeder::class,
            FitnessCategorySeeder::class,
        ]);
    }
}
