<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Department; 

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    Department::insert([
        ['department' => 'Computer Science'],
        ['department' => 'Mathematics'],
        ['department' => 'Physics'],
        ['department' => 'Chemistry'],
        ['department' => 'Biology'],
        ['department' => 'arts'],
        ['department' => 'social sciences'],
        ['department' => 'Islamic studies'],
        ['department' => 'English'],
        ['department' => 'urdu'],
        
    ]);
}

}
