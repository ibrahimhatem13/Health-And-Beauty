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
            'password' => Hash::make('123456'),
            'role' => 'admin',
        ]);
        User::create([
            'username' => 'User1',
            'email' => 'user1@example.com',
            'password' => Hash::make('123456'),
            'role' => 'user',
        ]);
        User::create([
            'username' => 'ibrahim',
            'email' => 'ibrahimhatem135@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'user',
        ]);
    }
}
