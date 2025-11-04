<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SchoolClass; // Your model for `classes` table

class SchoolClassesSeeder extends Seeder
{
    public function run(): void
    {
        $classes = [
            'Nursery', 'KG', '1st', '2nd', '3rd',
            '4th', '5th', '6th', '7th', '8th',
            '9th', '10th'
        ];

        foreach ($classes as $class) {
            SchoolClass::create(['name' => $class]);
        }
    }
}

