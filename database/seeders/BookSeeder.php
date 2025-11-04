<?php

namespace Database\Seeders;
use App\Models\book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            [
                'book' => 'atomic habits',
                'due_date' => '1992-08-01',
                'city' => 'lhr'
            ],
    
            [
                'book' => 'regrets',
                'due_date' => '1995-08-06',
                'city' => 'lhr'
            ],
            
            [
                'book' => 'calling',
                'due_date' => '1997-06-01',
                'city' => 'fsd'
            ]
         ];

         foreach ($books as $book)
        Book::create($book);
            
    }
}
