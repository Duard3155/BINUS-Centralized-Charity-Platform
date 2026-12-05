<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ResetSampleDataSeeder extends Seeder
{
    public function run(): void
    {
        // truncate (not delete) so the ids start again from 1,
        // because the other seeders expect organization/student ids 1, 2, 3...
        Schema::disableForeignKeyConstraints();

        DB::table('contributors')->truncate();
        DB::table('charities')->truncate();
        DB::table('organizations')->truncate();
        DB::table('students')->truncate();

        Schema::enableForeignKeyConstraints();
    }
}

// do this if you want to delete seeded data in your local phpmyadmin
// run this
// php artisan db:seed --class=ResetSampleDataSeeder
// then seed again with
// php artisan db:seed
