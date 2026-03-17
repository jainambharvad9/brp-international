<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a default admin user
        User::firstOrCreate(
            ['email' => 'admin@brpinternational.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('admin@123'),
            ]
        );

        // Create a test user
        User::firstOrCreate(
            ['email' => 'test@brpinternational.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('test@123'),
            ]
        );
    }
}