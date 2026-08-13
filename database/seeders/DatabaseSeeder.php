<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,

            // Meta Data
            IndustrySeeder::class,

            // Items
            SolutionSeeder::class,
            AppSeeder::class,
            ModuleSeeder::class,
        ]);
    }
}
