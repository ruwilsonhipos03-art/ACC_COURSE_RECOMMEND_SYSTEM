<?php

namespace Database\Seeders;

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
        // Admin
        User::create([
            'first_name' => 'Admin',
            'middle_name' => 'Middle',
            'last_name' => 'Last',
            'extension_name' => 'Ext',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'), // 👈 default password
            'role' => 'admin',
        ]);

        // Student
        User::create([
            'first_name' => 'Student',
            'middle_name' => 'Middle',
            'last_name' => 'Last',
            'extension_name' => 'Ext',
            'username' => 'student',
            'email' => 'student@example.com',
            'password' => Hash::make('student123'),
            'role' => 'student',
        ]);

        // Instructor
        User::create([
            'first_name' => 'Instructor',
            'middle_name' => 'Middle',
            'last_name' => 'Last',
            'extension_name' => 'Ext',
            'username' => 'instructor',
            'email' => 'instructor@example.com',
            'password' => Hash::make('instructor123'),
            'role' => 'instructor',
        ]);
    }
}
