<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TeacherDetail;

class UpdateTeacherStatusSeeder extends Seeder
{
    public function run(): void
    {
        // Update all teachers where status is NULL
        TeacherDetail::whereNull('status')->update(['status' => 'under_review']);
    }
}
