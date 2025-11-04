<?php

namespace Database\Seeders;
use App\Models\Data;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
           $data =['fsd','lhr','newyork'];
           foreach($data as $item){
        Data::create([
            'name' => $item
    ]);
    }
 }

}