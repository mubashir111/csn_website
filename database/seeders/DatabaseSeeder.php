<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Check if admin already exists to avoid duplicates
        if (!User::where('email', 'admin@csn.com')->exists()) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@csn.com',
                'password' => Hash::make('password'),
            ]);
        }
    }
}
