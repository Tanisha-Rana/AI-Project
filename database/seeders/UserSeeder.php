<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Regular Seeker
        User::create([
            'name' => 'John Doe',
            'email' => 'john@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'seeker',
        ]);

        // Recruiter
        User::create([
            'name' => 'Jane Recruiter',
            'email' => 'jane@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'recruiter',
        ]);

        User::factory()->count(100)->create([
            'role' => 'seeker'
        ]);
    }
}
