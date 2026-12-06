<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Course: "Database seeders" > registering seeders.
     * Order matters: parents before children (a word needs an existing caput_id).
     * Run with: php artisan migrate:fresh --seed
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CaputSeeder::class,  // must run before WordSeeder
            WordSeeder::class,
        ]);
    }
}
