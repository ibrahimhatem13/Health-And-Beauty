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


        // 1. إنشاء المدن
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


        $cityModels = [];
        foreach ($cities as $cityName) {
            $cityModels[] = City::create(['name' => $cityName]);
        }

        $admin = User::create([
            'username' => 'Admin',
            'email' => 'admin@example.com',
            'city_id' => 1,
            'password' => Hash::make('123456'),
            'role' => 'admin',
        ]);

        User::create([
            'username' => 'ibrahim',
            'email' => 'ibrahimhatem135@gmail.com',
            'city_id' => 1,
            'password' => Hash::make('123456'),
            'role' => 'user',
        ]);

        $users = [];
        for ($i = 1; $i <= 10; $i++) {
            $users[] = User::create([
                'username' => "مريض $i",
                'email' => "patient$i@example.com",
                'city_id' => rand(1, 10),
                'phone' => '0100000000' . $i,
                'password' => Hash::make('123456'),
                'role' => 'user',
            ]);
        }

        // 3. إنشاء التخصصات
        $specialties = [
            ['name' => 'باطنة', 'type' => 'hospital', 'image' => 'tooth-image.png'],
            ['name' => 'قلب', 'type' => 'hospital', 'image' => 'tooth-image.png'],
            ['name' => 'عظام', 'type' => 'hospital', 'image' => 'tooth-image.png'],
            ['name' => 'أطفال', 'type' => 'hospital', 'image' => 'tooth-image.png'],
            ['name' => 'نساء وتوليد', 'type' => 'hospital', 'image' => 'tooth-image.png'],
            ['name' => 'أسنان', 'type' => 'clinic', 'image' => 'tooth-image.png'],
            ['name' => 'جلدية', 'type' => 'clinic', 'image' => 'tooth-image.png'],
            ['name' => 'عيون', 'type' => 'clinic', 'image' => 'tooth-image.png'],
        ];

        $specialtyModels = [];
        foreach ($specialties as $specialty) {
            $specialtyModels[] = Specialty::create($specialty);
        }

        // 4. إنشاء المستشفيات والعيادات
        $hospitals = [];

        foreach ($specialtyModels as $specialty) {
            for ($i = 1; $i <= 3; $i++) {
                $type = $specialty->type === 'hospital' ? 'مستشفى' : 'عيادة';
                $hospitals[] = Hospital::create([
                    'specialty_id' => $specialty->id,
                    'city_id' => $cityModels[array_rand($cityModels)]->id,
                    'name' => "$type {$specialty->name} $i",
                    'type' => $specialty->type, // hospital or clinic
                    'description' => "وصف $type {$specialty->name} $i",
                    'address' => fake()->address(),
                    'phone' => '02' . fake()->numberBetween(10000000, 99999999),
                    'rating' => fake()->randomFloat(1, 3, 5),
                    'price_range' => fake()->randomElement(['1', '2', '3']),
                    'patients_count' => fake()->numberBetween(100, 5000),
                    'specialists_count' => fake()->numberBetween(5, 50),
                    'experience_years' => fake()->numberBetween(5, 30),
                ]);
            }
        }

        // 5. إنشاء الدكاترة
        $doctors = [];
        $titles = ['دكتور', 'أستاذ دكتور', 'دكتورة', 'أستاذة دكتورة'];

        foreach ($hospitals as $hospital) {
            for ($i = 1; $i <= rand(2, 5); $i++) {
                $doctors[] = Doctor::create([
                    'hospital_id' => $hospital->id,
                    'specialty_id' => $hospital->specialty_id,
                    'name' => fake('ar_SA')->name(),
                    'title' => $titles[array_rand($titles)],
                    'bio' => 'استشاري ' . Specialty::find($hospital->specialty_id)->name,
                    'rating' => fake()->randomFloat(1, 3.5, 5),
                    // 'price' => fake()->numberBetween(200, 800),
                ]);
            }
        }

        // 6. إنشاء جداول الدكاترة
        $doctorss = Doctor::all(); // جلب كل الدكاترة

        foreach ($doctorss as $doctor) {
            // اختر 5 أيام عشوائية من الأسبوع
            $days = collect(range(0, 6))->shuffle()->take(rand(3, 5));

            foreach ($days as $dayOffset) {
                // حساب تاريخ اليوم القادم لكل يوم من الأسبوع
                $date = Carbon::now()->startOfWeek()->addDays($dayOffset);

                // جدول أوقات من 9 صباحًا إلى 2 مساءً
                $hours = range(9, 14); // كل ساعة slot

                foreach ($hours as $hour) {
                    DoctorSchedule::create([
                        'doctor_id' => $doctor->id,
                        'date' => $date->format('Y-m-d'),
                        'time' => sprintf('%02d:00:00', $hour),
                        'is_available' => true,
                    ]);
                }
            }
        }

        // 7. إنشاء حجوزات
        $statuses = ['pending', 'confirmed', 'completed', 'cancelled'];

        for ($i = 0; $i < 50; $i++) {
            $doctor = $doctors[array_rand($doctors)];
            $user = $users[array_rand($users)];
            $status = $statuses[array_rand($statuses)];

            $appointment = Appointment::create([
                'user_id' => $user->id,
                'hospital_id' => $doctor->hospital_id,
                'specialty_id' => $doctor->specialty_id,
                'doctor_id' => $doctor->id,
                'doctor_schedule_id' => DoctorSchedule::where('doctor_id', $doctor->id)->inRandomOrder()->first()->id,
                'appointment_date' => now()->addDays(rand(-30, 30)),
                'appointment_time' => fake()->time('H:i'),
                'notes' => rand(0, 1) ? 'ملاحظات عن الحجز' : null,
                'status' => $status,
                'total_amount' => $doctor->price ?? 0,
            ]);

            // 8. إنشاء دفعات للحجوزات المؤكدة والمكتملة
            if (in_array($status, ['confirmed', 'completed'])) {
                Payment::create([
                    'appointment_id' => $appointment->id,
                    'user_id' => $user->id,
                    'amount' => $appointment->total_amount,
                    'payment_method' => fake()->randomElement(['card', 'cash', 'apple_pay']),
                    'transaction_id' => 'TXN-' . time() . rand(1000, 9999),
                    'card_last_four' => fake()->randomElement(['card']) === 'card' ? fake()->numberBetween(1000, 9999) : null,
                    'status' => 'completed',
                    'paid_at' => now(),
                ]);
            }
        }


        $this->call([
            // UserSeeder::class,
            // CitySeeder::class,
            BannerSeeder::class,
            TipSeeder::class,
            ShortVideoSeeder::class,
            CategorySeeder::class,
            PresenterSeeder::class,
            VideoSeeder::class,
            // HospitalSeeder::class,
            // SpecialtySeeder::class,
            // DoctorSeeder::class,
            // AppointmentSeeder::class,
        ]);
    }
}
