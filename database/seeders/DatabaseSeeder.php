<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Re-create your Admin Account (Role removed to fix the error)
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('Admin@1987'),
            // DO NOT add 'role' here if it's missing in your database
        ]);

        // 2. Re-create your Venues
        Venue::create([
            'name' => 'Sharada Kalyana Mantapa',
            'address' => 'Udupi',
            'capacity' => 500,
            'price' => 50000,
        ]);

        Venue::create([
            'name' => 'Manipal Country Inn',
            'address' => 'Manipal',
            'capacity' => 200,
            'price' => 35000,
        ]);
    }
}