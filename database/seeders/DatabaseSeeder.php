<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Already seeded? Skip, so running this twice never creates
        // duplicate students or overwrites real data.
        if (DB::table('students')->exists()) {
            return;
        }

        $this->call([
            StudentSeeder::class,
            OrganizationSeeder::class,
            CharitySeeder::class,
            ContributorSeeder::class,
        ]);
    }
}
