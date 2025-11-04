<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\File;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Boy;
class BoySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = File::get(path:'database/json/students.json');
        $second =collect(json_decode($json));

        $second->each(function($effort){
            Boy::create([
                'name' => $effort->name,
                'email' => $effort->email,
                'age' => $effort->age,
                'city' => $effort->city
            ]);

        });
    }
}
