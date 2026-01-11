<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'username' => 'Admin',
            'email' => 'admin@example.com',
            'city_id' => 1,
            'password' => Hash::make('123456'),
            'role' => 'admin',
        ]);

        // إنشاء مستخدم تجريبي
        User::create([
            'username' => 'ibrahim',
            'email' => 'ibrahimhatem135@gmail.com',
            'city_id' => 1,
            'password' => Hash::make('123456'),
            'role' => 'user',
        ]);

        // إنشاء مرضى
        for ($i = 1; $i <= 5; $i++) {
            User::create([
                'username' => "مريض $i",
                'email' => "patient$i@example.com",
                'city_id' => rand(1, 10),
                'phone' => '0100000000' . $i,
                'password' => Hash::make('123456'),
                'role' => 'user',
            ]);
        }
    }
}
