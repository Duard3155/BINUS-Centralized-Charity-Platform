<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrganizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('organizations')->insert([
            [
                'organization_name' => 'BINUS Care',
                'organization_logo' => 'organizations/binus-care.png',
                'organization_desc' => 'Supporting communities through education and social activities.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'organization_name' => 'Green Earth Foundation',
                'organization_logo' => 'organizations/green-earth.png',
                'organization_desc' => 'Promoting environmental awareness and sustainability.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'organization_name' => 'Hope for Children',
                'organization_logo' => 'organizations/hope-children.png',
                'organization_desc' => 'Providing support and resources for underprivileged children.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
