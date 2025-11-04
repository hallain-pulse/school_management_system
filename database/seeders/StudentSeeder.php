<?php

namespace Database\Seeders;

use App\Models\student;
use Illuminate\Support\Facades\File;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = File::get(path:'database/json/studentOne.json');

        $student = 'json_decode($json)';

        $students = collect(json_decode($json));

        $students->each(function($student){
            student::create([
                'name'=> $student->name,
                'age' => $student->age
            ]);
        });
    }
}
