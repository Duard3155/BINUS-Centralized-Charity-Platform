<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContributorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('contributors')->insert([
            [
                'student_id' => 1,
                'charity_id' => 1,
                'contributed_fund' => 500000,
                'payment_status' => 'paid',
                'payment_method' => 'Bank Transfer',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'student_id' => 2,
                'charity_id' => 1,
                'contributed_fund' => 250000,
                'payment_status' => 'paid',
                'payment_method' => 'E-Wallet',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'student_id' => 3,
                'charity_id' => 1,
                'contributed_fund' => 100000,
                'payment_status' => 'pending',
                'payment_method' => 'Bank Transfer',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'student_id' => 1,
                'charity_id' => 2,
                'contributed_fund' => 1000000,
                'payment_status' => 'paid',
                'payment_method' => 'E-Wallet',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'student_id' => 4,
                'charity_id' => 2,
                'contributed_fund' => 500000,
                'payment_status' => 'paid',
                'payment_method' => 'Bank Transfer',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'student_id' => 5,
                'charity_id' => 3,
                'contributed_fund' => 300000,
                'payment_status' => 'paid',
                'payment_method' => 'E-Wallet',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'student_id' => 2,
                'charity_id' => 4,
                'contributed_fund' => 750000,
                'payment_status' => 'paid',
                'payment_method' => 'Bank Transfer',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'student_id' => 3,
                'charity_id' => 5,
                'contributed_fund' => 200000,
                'payment_status' => 'paid',
                'payment_method' => 'E-Wallet',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $charities = DB::table('charities')->get();

        foreach ($charities as $charity) {
            $total = DB::table('contributors')
                ->where('charity_id', $charity->charity_id)
                ->where('payment_status', 'paid')
                ->sum('contributed_fund');

            DB::table('charities')
                ->where('charity_id', $charity->charity_id)
                ->update([
                    'charity_total_fund' => $total,
                    'updated_at' => now(),
                ]);
        }
            }
}
