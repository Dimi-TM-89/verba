<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Course: "Database seeders" > UserSeeder.
 * updateOrCreate() looks the user up by e-mail first, so running the seeder twice
 * never creates duplicates. The password is hashed automatically by the 'hashed' cast.
 * markEmailAsVerified(): email_verified_at is not fillable, and the dashboard and
 * settings pages use the 'verified' middleware, so seeded accounts are marked as verified.
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        // A teacher (admin) and a pupil to log in with
        $users = [
            ['email' => 'leerkracht@verba.test', 'name' => 'Magistra Julia', 'admin' => true, 'password' => 'admin1234'],
            ['email' => 'leerling@verba.test', 'name' => 'Marcus Leerling', 'admin' => false, 'password' => 'user1234'],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(['email' => $user['email']], $user)->markEmailAsVerified();
        }

        // 30 extra pupils, every 6th one is deactivated (to test the ActiveUser middleware and the admin filters)
        for ($i = 1; $i <= 30; $i++) {
            User::updateOrCreate(
                ['email' => "leerling_$i@mailinator.com"],
                [
                    'name' => "Leerling $i",
                    'password' => "leerling$i",
                    'active' => ($i % 6 !== 0),
                ]
            )->markEmailAsVerified();
        }
    }
}
