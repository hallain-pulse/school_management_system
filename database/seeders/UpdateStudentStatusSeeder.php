<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StudentAdmission;

class UpdateStudentStatusSeeder extends Seeder
{
    public function run(): void
    {
        // Set all null statuses to under_review
        StudentAdmission::whereNull('status')->update(['status' => 'under_review']);
    }
}
