<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ResetSampleDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('contributors')->delete();
        DB::table('charities')->delete();
        DB::table('organizations')->delete();
        DB::table('students')->delete();
    }
}

// do this if you want to delete seeded data in your local phpmyadmin
// run this
// php artisan db:seed --class=ResetSampleDataSeeder