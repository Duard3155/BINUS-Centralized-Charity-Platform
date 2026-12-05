<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CharitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('charities')->insert([
            [
                'organization_id' => 1,
                'charity_name' => 'Flood Relief Donation',
                'charity_type' => 'Disaster Relief',
                'charity_website' => 'https://www.floodrelief-binus.example.org',
                'charity_desc' => 'Collecting funds to support families affected by floods.',
                'charity_date_start' => '2026-12-01',
                'charity_date_end' => '2026-12-20',
                'charity_hero' => 'charities/flood-relief.jpg',
                'charity_target_fund' => 10000000,
                'charity_total_fund' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'organization_id' => 1,
                'charity_name' => 'Free Education Program',
                'charity_type' => 'Education',
                'charity_website' => 'https://www.freeeducation-binus.example.org',
                'charity_desc' => 'Providing school supplies for underprivileged students.',
                'charity_date_start' => '2026-12-15',
                'charity_date_end' => '2026-12-30',
                'charity_hero' => 'charities/education.jpg',
                'charity_target_fund' => 5000000,
                'charity_total_fund' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'organization_id' => 2,
                'charity_name' => 'Plant a Thousand Trees',
                'charity_type' => 'Environment',
                'charity_website' => 'https://www.plantathousandtrees.example.org',
                'charity_desc' => 'Raising funds for tree planting and environmental conservation.',
                'charity_date_start' => '2026-12-20',
                'charity_date_end' => '2027-01-20',
                'charity_hero' => 'charities/tree-planting.jpg',
                'charity_target_fund' => 7500000,
                'charity_total_fund' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'organization_id' => 2,
                'charity_name' => 'Ocean Cleanup Project',
                'charity_type' => 'Environment',
                'charity_website' => 'https://www.oceancleanup-greenearth.example.org',
                'charity_desc' => 'Supporting beach cleanup and ocean waste reduction.',
                'charity_date_start' => '2027-01-10',
                'charity_date_end' => '2027-02-14',
                'charity_hero' => 'charities/ocean-cleanup.jpg',
                'charity_target_fund' => 8000000,
                'charity_total_fund' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'organization_id' => 3,
                'charity_name' => 'Children Food Program',
                'charity_type' => 'Social Welfare',
                'charity_website' => 'https://www.childrenfood-hope.example.org',
                'charity_desc' => 'Providing nutritious meals for children in need.',
                'charity_date_start' => '2027-01-20',
                'charity_date_end' => '2027-03-20',
                'charity_hero' => 'charities/food-program.jpg',
                'charity_target_fund' => 6000000,
                'charity_total_fund' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
