<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::updateOrCreate(
            ['email' => 'admin@codegnan.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        // Instructor
        User::updateOrCreate(
            ['email' => 'instructor@codegnan.com'],
            [
                'name' => 'Instructor',
                'password' => Hash::make('instructor123'),
                'role' => 'instructor',
            ]
        );
    }
}
