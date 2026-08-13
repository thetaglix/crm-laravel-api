<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed default Super Admin
        User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('123456'),
                'email_verified_at' => now(),
            ]
        );

        // Seed Developer / User Account
        User::firstOrCreate(
            ['email' => 'mhaneef05@gmail.com'],
            [
                'name' => 'Developer',
                'password' => Hash::make('123456'),
                'email_verified_at' => now(),
            ]
        );

        // Seed some extra users using factory if needed
        if (User::count() < 7) {
            User::factory(5)->create();
        }
    }
}
