<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // this is just draft data for now, can be changed to autogenerate code if needed later on
        DB::table('students')->insert([
            [
                'student_name' => 'John Doe',
                'student_profile' => 'profiles/john.jpg',
                'student_email' => 'john@binus.ac.id',
                'password' => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'student_name' => 'Jane Smith',
                'student_profile' => 'profiles/jane.jpg',
                'student_email' => 'jane@binus.ac.id',
                'password' => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'student_name' => 'Michael Tan',
                'student_profile' => 'profiles/michael.jpg',
                'student_email' => 'michael@binus.ac.id',
                'password' => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'student_name' => 'Sarah Wilson',
                'student_profile' => 'profiles/sarah.jpg',
                'student_email' => 'sarah@binus.ac.id',
                'password' => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'student_name' => 'David Lee',
                'student_profile' => 'profiles/david.jpg',
                'student_email' => 'david@binus.ac.id',
                'password' => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
