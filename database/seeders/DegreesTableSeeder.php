<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DegreesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $degrees = [
            ['degrees' => 'B.Sc. Computer Science (CS)'],
            ['degrees' => 'B.Sc. Electrical Engineering'],
            ['degrees' => 'B.Sc. Mechanical Engineering'],
            ['degrees' => 'MBBS (Bachelor of Medicine & Bachelor of Surgery)'],
            ['degrees' => 'BDS (Bachelor of Dental Surgery)'],
            ['degrees' => 'LLB (Bachelor of Laws)'],
            ['degrees' => 'B.Com (Bachelor of Commerce)'],
            ['degrees' => 'BBA (Bachelor of Business Administration)'],
            ['degrees' => 'BS Economics'],
            ['degrees' => 'BS Education'],
        ];

        DB::table('degrees')->insert($degrees);
    }
}
