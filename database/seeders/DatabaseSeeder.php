<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
//    public function run(): void
//     {
//         $this->call([
//             BoySeeder::class,
//             BookSeeder::class,
//             DataSeeder::class,
//             StudentSeeder::class,
//             ContactSeeder::class
//         ]);
//     }

public function run(): void
{
    $this->call([
        DegreesTableSeeder::class,
        DepartmentSeeder::class,
        RoleSeeder::class, 
        UpdateTeacherStatusSeeder::class,
        UpdateStudentStatusSeeder::class,
        SchoolClassesSeeder::class, // just add it here
    ]);
}

}
